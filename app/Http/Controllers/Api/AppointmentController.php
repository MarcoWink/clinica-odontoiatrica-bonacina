<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /api/appointments - Lista appuntamenti con filtri data/tipo
     */
    public function index(Request $request)
    {
        try {
            $query = Appointment::with(['patient']);

            // Filter by date range
            if ($request->has('date_from')) {
                $query->where('appointment_date', '>=', $request->input('date_from'));
            }

            if ($request->has('date_to')) {
                $query->where('appointment_date', '<=', $request->input('date_to'));
            }

            // Filter by appointment type
            if ($request->has('appointment_type')) {
                $query->where('appointment_type', $request->input('appointment_type'));
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->input('status'));
            }

            // Filter by patient
            if ($request->has('patient_id')) {
                $query->where('patient_id', $request->input('patient_id'));
            }

            // Filter by today's appointments
            if ($request->boolean('today')) {
                $query->whereDate('appointment_date', today());
            }

            // Filter by upcoming appointments
            if ($request->boolean('upcoming')) {
                $query->where('appointment_date', '>=', today());
            }

            // Order by
            $orderBy = $request->input('order_by', 'appointment_date');
            $orderDirection = $request->input('order_direction', 'asc');
            $query->orderBy($orderBy, $orderDirection);

            if ($orderBy === 'appointment_date') {
                $query->orderBy('appointment_time', 'asc');
            }

            // Pagination
            $perPage = $request->input('per_page', 15);
            $appointments = $query->paginate($perPage);

            return ApiResponse::paginated(
                AppointmentResource::collection($appointments),
                'Appointments retrieved successfully'
            );

        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve appointments', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     * POST /api/appointments - Prenota appuntamento
     */
    public function store(StoreAppointmentRequest $request)
    {
        try {
            $appointment = Appointment::create($request->validated());
            $appointment->load('patient');

            return ApiResponse::created(
                new AppointmentResource($appointment),
                'Appointment created successfully'
            );

        } catch (\Exception $e) {
            return ApiResponse::error('Failed to create appointment', 500);
        }
    }

    /**
     * Display the specified resource.
     * GET /api/appointments/{id} - Dettagli appuntamento
     */
    public function show(Appointment $appointment)
    {
        try {
            $appointment->load(['patient', 'consentForms']);

            return ApiResponse::success(
                new AppointmentResource($appointment),
                'Appointment retrieved successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Appointment not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve appointment', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     * PUT /api/appointments/{id} - Modifica appuntamento
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        try {
            $appointment->update($request->validated());
            $appointment->load('patient');

            return ApiResponse::updated(
                new AppointmentResource($appointment),
                'Appointment updated successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Appointment not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to update appointment', 500);
        }
    }

    /**
     * Confirm an appointment.
     * POST /api/appointments/{id}/confirm - Conferma appuntamento
     */
    public function confirm(Appointment $appointment)
    {
        try {
            $appointment->update([
                'status' => 'confirmed',
                'confirmation_sent_at' => now()
            ]);

            $appointment->load('patient');

            return ApiResponse::success(
                new AppointmentResource($appointment),
                'Appointment confirmed successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Appointment not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to confirm appointment', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /api/appointments/{id} - Cancella appuntamento
     */
    public function destroy(Appointment $appointment)
    {
        try {
            // Update status to cancelled instead of deleting
            $appointment->update(['status' => 'cancelled']);

            return ApiResponse::success(
                new AppointmentResource($appointment),
                'Appointment cancelled successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Appointment not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to cancel appointment', 500);
        }
    }
}
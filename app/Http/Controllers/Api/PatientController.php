<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /api/patients - Lista pazienti con paginazione e ricerca
     */
    public function index(Request $request)
    {
        try {
            $query = Patient::query();

            // Search functionality
            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('surname', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('tax_code', 'like', "%{$search}%");
                });
            }

            // Filter by first visit status
            if ($request->has('first_visit_completed')) {
                $query->where('first_visit_completed', $request->boolean('first_visit_completed'));
            }

            // Order by
            $orderBy = $request->input('order_by', 'created_at');
            $orderDirection = $request->input('order_direction', 'desc');
            $query->orderBy($orderBy, $orderDirection);

            // Pagination
            $perPage = $request->input('per_page', 15);
            $patients = $query->paginate($perPage);

            return ApiResponse::paginated(
                PatientResource::collection($patients),
                'Patients retrieved successfully'
            );

        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve patients', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     * POST /api/patients - Crea nuovo paziente
     */
    public function store(StorePatientRequest $request)
    {
        try {
            $patient = Patient::create($request->validated());

            return ApiResponse::created(
                new PatientResource($patient),
                'Patient created successfully'
            );

        } catch (\Exception $e) {
            return ApiResponse::error('Failed to create patient', 500);
        }
    }

    /**
     * Display the specified resource.
     * GET /api/patients/{id} - Dettagli paziente
     */
    public function show(Patient $patient)
    {
        try {
            // Load relationships
            $patient->load(['appointments', 'consentForms']);

            return ApiResponse::success(
                new PatientResource($patient),
                'Patient retrieved successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Patient not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to retrieve patient', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     * PUT /api/patients/{id} - Aggiorna paziente
     */
    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        try {
            $patient->update($request->validated());

            return ApiResponse::updated(
                new PatientResource($patient),
                'Patient updated successfully'
            );

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Patient not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to update patient', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /api/patients/{id} - Elimina paziente (soft delete)
     */
    public function destroy(Patient $patient)
    {
        try {
            $patient->delete();

            return ApiResponse::deleted('Patient deleted successfully');

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound('Patient not found');
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to delete patient', 500);
        }
    }
}

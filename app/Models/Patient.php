<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'surname',
        'email',
        'phone',
        'date_of_birth',
        'address',
        'city',
        'postal_code',
        'tax_code',
        'medical_notes',
        'allergies',
        'first_visit_completed',
        'last_visit_date',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'last_visit_date' => 'date',
        'first_visit_completed' => 'boolean',
    ];

    // Relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function consentForms()
    {
        return $this->hasMany(ConsentForm::class);
    }

    public function communications()
    {
        return $this->hasMany(Communication::class);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->surname;
    }

    // Scopes
    public function scopeWithFirstVisitCompleted($query)
    {
        return $query->where('first_visit_completed', true);
    }

    public function scopeWithPendingFirstVisit($query)
    {
        return $query->where('first_visit_completed', false);
    }
}

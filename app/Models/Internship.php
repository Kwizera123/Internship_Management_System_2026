<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Internship extends Model
{
    protected $fillable = [
        'student_id',
        'internship_application_id',
        'organization_id', 
        'organization_name',
        'start_date',
        'end_date',
        'status',  
    ];

  public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function internshipApplication(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class);
    }
}

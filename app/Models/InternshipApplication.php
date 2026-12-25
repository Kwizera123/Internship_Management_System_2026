<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class InternshipApplication extends Model
{
        protected $fillable = [
        'student_id',
        'internship_opportunity_id',
        'cover_letter',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
{
    return [
        'submitted_at' => 'datetime',
    ];
}

        public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

     public function internshipOpportunity(): BelongsTo
    {
        return $this->belongsTo(InternshipOpportunity::class);
    }

    public function internship(): HasOne
    {
        return $this->hasOne(Internship::class);
    }
}

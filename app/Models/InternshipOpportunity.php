<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipOpportunity extends Model
{
        protected $fillable = [
        'organization_id',
        'title',
        'description',
        'location',
        'eligibility',
        'available_positions',
        'application_deadline',
        'approval_status',
        'publication_status',
        'submitted_at',
        ];

         protected function casts(): array
             {
                    return [
                        'application_deadline' => 'date',
                        'submitted_at' => 'datetime',
                    ];
        }

        public function organization(): BelongsTo
            {
                return $this->belongsTo(Organization::class);
            }

            public function applications(): HasMany
        {
            return $this->hasMany(InternshipApplication::class);
        }

      
}

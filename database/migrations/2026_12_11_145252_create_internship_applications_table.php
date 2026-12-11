<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                    ->constrained()
                    ->cascadeOnDelete();

            $table->foreignId('internship_opportunity_id')
                    ->constrained()
                    ->restrictOnDelete();

            $table->text('cover_letter');

            $table->string('status')->default('pending');

            $table->timestamp('submitted_at')->nullable();


            $table->unique(
                     ['student_id', 'internship_opportunity_id'],
                     'app_student_opportunity_unique'
            );

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};

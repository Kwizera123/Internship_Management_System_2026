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
        Schema::table('internships', function (Blueprint $table) {
        
        $table->foreignId('internship_application_id')
                ->nullable()
                ->unique()
                ->constrained('internship_applications')
                ->restrictOnDelete();

        $table->foreignId('organization_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();


             });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internships', function (Blueprint $table) {
        
        $table->dropForeign(['internship_application_id']);
        $table->dropUnique(['internship_application_id']);
        $table->dropColumn('internship_application_id');

        $table->dropForeign(['organization_id']);
        $table->dropColumn('organization_id'); 

        });
    }
};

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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();

        $table->foreignId('job_posting_id')
            ->constrained('job_postings')
            ->cascadeOnDelete();

        $table->foreignId('candidate_profile_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('status')->default('Enviada');
        $table->timestamps();

        $table->unique(['job_posting_id', 'candidate_profile_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('applications');
}
};

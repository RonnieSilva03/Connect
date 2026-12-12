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
    Schema::create('job_postings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('company_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->text('description');
        $table->text('requirements')->nullable();
        $table->string('location')->nullable();
        $table->string('work_mode')->default('Presencial');
        $table->decimal('salary', 10, 2)->nullable();
        $table->text('accessibility_resources')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('job_postings');
}
};

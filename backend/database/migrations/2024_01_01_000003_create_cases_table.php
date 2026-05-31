<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->string('title');
            $table->text('description');
            $table->foreignId('court_id')->constrained()->onDelete('cascade');
            $table->foreignId('assigned_judge_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('filed_by')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['filed', 'pending', 'in_progress', 'under_review', 'closed', 'appealed'])->default('filed');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->date('filing_date');
            $table->date('hearing_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};

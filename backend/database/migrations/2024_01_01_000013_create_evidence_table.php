<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('file_path')->nullable();
            $table->enum('type', ['document', 'photo', 'video', 'audio', 'physical', 'digital']);
            $table->foreignId('submitted_by')->constrained('users')->onDelete('cascade');
            $table->date('submission_date');
            $table->boolean('admitted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence');
    }
};

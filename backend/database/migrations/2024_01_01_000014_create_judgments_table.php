<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('judgments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->foreignId('judge_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->enum('verdict', ['favorable', 'unfavorable', 'dismissed', 'settled', 'pending_appeal']);
            $table->text('reasoning')->nullable();
            $table->string('case_law_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('judgments');
    }
};

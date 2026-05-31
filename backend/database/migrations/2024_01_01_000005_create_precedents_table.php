<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('precedents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('case_reference');
            $table->string('jurisdiction');
            $table->decimal('relevance_score', 5, 2)->default(0);
            $table->string('citation');
            $table->text('key_principles')->nullable();
            $table->year('year_decided');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('precedents');
    }
};

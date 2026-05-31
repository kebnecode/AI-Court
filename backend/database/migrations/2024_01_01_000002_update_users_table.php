<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'judge', 'lawyer', 'clerk', 'litigant'])->default('litigant');
            $table->enum('subscription_tier', ['free', 'basic', 'pro', 'enterprise'])->default('free');
            $table->foreignId('court_id')->nullable()->constrained()->onDelete('set null');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('bar_number')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['court_id']);
            $table->dropColumn(['role', 'subscription_tier', 'court_id', 'phone', 'address', 'bar_number', 'is_active']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Preserve existing legacy tables. Create only missing tables.
        if (Schema::hasTable('users') && Schema::hasTable('categories') && Schema::hasTable('tickets') && Schema::hasTable('ticket_history') && Schema::hasTable('activity_logs')) return;
        if (! Schema::hasTable('categories')) Schema::create('categories', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement();
            $table->string('category_name', 50)->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        if (! Schema::hasTable('users')) Schema::create('users', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement();
            $table->string('employee_id', 30)->unique(); $table->string('name', 100);
            $table->string('username', 50)->unique(); $table->string('password');
            $table->enum('role', ['admin','technician','employee'])->default('employee');
            $table->string('department', 100); $table->string('phone', 20)->nullable();
            $table->boolean('is_active')->default(true); $table->rememberToken(); $table->timestamps();
            $table->index(['role','is_active']);
        });
        Schema::create('tickets', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement(); $table->string('ticket_number',20)->unique();
            $table->char('tracking_token',32)->unique(); $table->string('reporter_name',100); $table->string('reporter_unit',100);
            $table->unsignedInteger('technician_id')->nullable(); $table->unsignedInteger('category_id');
            $table->string('title',150); $table->text('description'); $table->string('location',150);
            $table->string('attachment')->nullable(); $table->enum('priority',['low','medium','high','urgent'])->default('medium');
            $table->enum('status',['pending','in_progress','completed','rejected'])->default('pending');
            $table->text('rejection_reason')->nullable(); $table->text('resolution_notes')->nullable(); $table->timestamps(); $table->dateTime('completed_at')->nullable();
            $table->foreign('technician_id')->references('id')->on('users')->restrictOnDelete(); $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete();
            $table->index(['status']); $table->index(['technician_id','status']);
        });
        Schema::create('ticket_history', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement(); $table->unsignedInteger('ticket_id'); $table->unsignedInteger('user_id');
            $table->enum('old_status',['pending','in_progress','completed','rejected']); $table->enum('new_status',['pending','in_progress','completed','rejected']); $table->text('notes')->nullable(); $table->boolean('is_internal')->default(false); $table->timestamp('created_at')->useCurrent();
            $table->foreign('ticket_id')->references('id')->on('tickets')->restrictOnDelete(); $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete(); $table->index(['ticket_id','created_at']);
        });
        Schema::create('activity_logs', function (Blueprint $table) { $table->unsignedInteger('id')->autoIncrement(); $table->unsignedInteger('user_id')->nullable(); $table->string('action',50); $table->string('description')->nullable(); $table->ipAddress('ip_address')->nullable(); $table->timestamp('created_at')->useCurrent(); $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete(); $table->index(['action']); });
    }
    public function down(): void { Schema::dropIfExists('activity_logs'); Schema::dropIfExists('ticket_history'); Schema::dropIfExists('tickets'); Schema::dropIfExists('users'); Schema::dropIfExists('categories'); }
};

<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void {
 if (!Schema::hasColumn('users','username')) Schema::table('users',function(Blueprint $t){$t->string('employee_id',30)->nullable();$t->string('username',50)->nullable();$t->enum('role',['admin','technician','employee'])->default('employee');$t->string('department',100)->nullable();$t->string('phone',20)->nullable();$t->boolean('is_active')->default(true);});
 if(!Schema::hasTable('ticket_history')) Schema::create('ticket_history',function(Blueprint $t){$t->id();$t->unsignedInteger('ticket_id');$t->unsignedInteger('user_id');$t->string('old_status');$t->string('new_status');$t->text('notes')->nullable();$t->boolean('is_internal')->default(false);$t->timestamp('created_at')->useCurrent();});
 if(!Schema::hasTable('activity_logs')) Schema::create('activity_logs',function(Blueprint $t){$t->id();$t->unsignedInteger('user_id')->nullable();$t->string('action',50);$t->string('description')->nullable();$t->ipAddress('ip_address')->nullable();$t->timestamp('created_at')->useCurrent();});
 } public function down():void{} };

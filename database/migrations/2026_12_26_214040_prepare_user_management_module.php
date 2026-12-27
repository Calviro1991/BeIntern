<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('name');
            $table->string('code', 50)->nullable()->unique();
            $table->string('acronym', 50)->nullable();
            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('employee_number', 50)
                ->nullable()
                ->unique();

            $table->string('phone', 30)->nullable();
            $table->string('job_title')->nullable();
            $table->string('avatar')->nullable();

            $table->boolean('is_active')->default(true);

            $table->boolean('requires_initial_activation')
                ->default(false);

            $table->boolean('must_change_password')
                ->default(false);

            $table->timestamp('password_changed_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();

            $table->unsignedBigInteger('session_version')
                ->default(0);

            $table->softDeletes();
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->string('display_name')->nullable();
            $table->text('description')->nullable();
        });

        Schema::create('audit_logs', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('event');
            $table->string('module');

            $table->nullableMorphs('auditable');

            $table->text('description');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('url')->nullable();
            $table->string('method', 20)->nullable();
            $table->text('request_id')->nullable();

            $table->string('severity', 20)->default('info');

            $table->timestamp('created_at')->useCurrent();

            $table->index(['module', 'event']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');

        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn([
                'display_name',
                'description',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {

            $table->dropConstrainedForeignId('department_id');

            $table->dropUnique(['employee_number']);

            $table->dropColumn([
                'employee_number',
                'phone',
                'job_title',
                'avatar',
                'is_active',
                'requires_initial_activation',
                'must_change_password',
                'password_changed_at',
                'last_login_at',
                'last_login_ip',
                'session_version',
            ]);

            $table->dropSoftDeletes();
        });

        Schema::dropIfExists('departments');
    }
};

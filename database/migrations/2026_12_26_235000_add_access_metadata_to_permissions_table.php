<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['permissions', 'roles'] as $table) {

            if (! Schema::hasColumn($table, 'display_name')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('display_name')->nullable();
                });
            }

            if (! Schema::hasColumn($table, 'description')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->text('description')->nullable();
                });
            }
        }

        if (! Schema::hasColumn('permissions', 'module')) {
            Schema::table('permissions', function (Blueprint $table) {
                $table->string('module', 100)->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        // Preservar metadados que possam ter existido antes desta migration.
    }
};

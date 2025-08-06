<?php
// database/migrations/xxxx_add_timestamps_to_all_ci_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // All your CI tables that need timestamps
        $ciTables = [
            'admin',
            'cache',
            'cache_locks',
            'classes',
            'courses',
            'driver',
            'driverlogin',
            'failed_jobs',
            'geo_locations',
            'geo_locations_new',
            'jobs',
            'job_batches',
            'migrations',
            'party_details',
            'password_reset_tokens',
            'sample_book',
            'sample_books_new',
            'seller_forms',
            'sessions',
            'subjects',
            'ta_da_funds',
            'tracking_data',
            'track_distance',
            'users',
            'users_groups',
            'user_loggin_data'
        ];

        foreach ($ciTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Check if columns don't already exist
                    if (!Schema::hasColumn($tableName, 'created_at')) {
                        $table->timestamp('created_at')->nullable()->default(now());
                    }
                    if (!Schema::hasColumn($tableName, 'updated_at')) {
                        $table->timestamp('updated_at')->nullable()->default(now());
                    }
                });

                echo "Added timestamps to table: {$tableName}\n";
            } else {
                echo "Table {$tableName} does not exist, skipping...\n";
            }
        }
    }

    public function down()
    {
        $ciTables = [
            'admin',
            'cache',
            'cache_locks',
            'classes',
            'courses',
            'driver',
            'driverlogin',
            'failed_jobs',
            'geo_locations',
            'geo_locations_new',
            'jobs',
            'job_batches',
            'migrations',
            'party_details',
            'password_reset_tokens',
            'sample_book',
            'sample_books_new',
            'seller_forms',
            'sessions',
            'subjects',
            'ta_da_funds',
            'tracking_data',
            'track_distance',
            'users',
            'users_groups',
            'user_loggin_data'
        ];

        foreach ($ciTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'created_at')) {
                        $table->dropColumn('created_at');
                    }
                    if (Schema::hasColumn($tableName, 'updated_at')) {
                        $table->dropColumn('updated_at');
                    }
                });
            }
        }
    }
};

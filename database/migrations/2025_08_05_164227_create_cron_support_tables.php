<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Daily user reports table
        Schema::create('daily_user_reports', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->date('report_date');
            $table->integer('forms_submitted')->default(0);
            $table->decimal('distance_traveled', 10, 2)->default(0);
            $table->decimal('expense_amount', 10, 2)->default(0);
            $table->decimal('working_hours', 5, 2)->default(0);
            $table->integer('locations_visited')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'report_date']);
            $table->index(['report_date']);
        });

        // User statistics table
        Schema::create('user_statistics', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->integer('today_forms')->default(0);
            $table->integer('month_forms')->default(0);
            $table->integer('total_forms')->default(0);
            $table->decimal('month_expenses', 10, 2)->default(0);
            $table->decimal('total_expenses', 10, 2)->default(0);
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();

            $table->unique(['user_id']);
        });

        // Cron job logs table (fixed)
        Schema::create('cron_logs', function (Blueprint $table) {
            $table->id();
            $table->string('command', 100); // Limited to 100 chars
            $table->string('status', 100);  // Limited to 100 chars
            $table->text('output')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration')->nullable(); // seconds
            $table->timestamps();

            $table->index(['command', 'status'], 'cron_logs_command_status_index');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cron_logs');
        Schema::dropIfExists('user_statistics');
        Schema::dropIfExists('daily_user_reports');
    }
};

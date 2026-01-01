<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('type'); // sales, inventory, financial, customer, supplier, operational
            $table->string('category'); // daily_sales, weekly_sales, monthly_sales, etc.
            $table->string('icon')->default('fa-chart-bar');
            $table->json('default_filters')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('report_exports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('report_slug');
            $table->string('format'); // csv, pdf, excel
            $table->string('file_path')->nullable();
            $table->json('filters')->nullable();
            $table->enum('status', ['pending', 'ready', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_exports');
        Schema::dropIfExists('reports');
    }
};

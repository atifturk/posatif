<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                if (!Schema::hasColumn('expenses', 'reference_no')) {
                    $table->string('reference_no')->unique()->after('id');
                }
                if (!Schema::hasColumn('expenses', 'category_id')) {
                    $table->unsignedBigInteger('category_id')->nullable()->after('reference_no');
                }
                if (!Schema::hasColumn('expenses', 'account_id')) {
                    $table->unsignedBigInteger('account_id')->nullable()->after('category_id');
                }
                if (!Schema::hasColumn('expenses', 'amount')) {
                    $table->decimal('amount', 15, 2)->default(0)->after('account_id');
                }
                if (!Schema::hasColumn('expenses', 'description')) {
                    $table->text('description')->nullable()->after('amount');
                }
                if (!Schema::hasColumn('expenses', 'document')) {
                    $table->string('document')->nullable()->after('description');
                }
                if (!Schema::hasColumn('expenses', 'recorded_by')) {
                    $table->unsignedBigInteger('recorded_by')->after('document');
                }
                if (!Schema::hasColumn('expenses', 'expense_date')) {
                    $table->date('expense_date')->nullable()->after('recorded_by');
                }
            });

            // add foreign keys carefully
            if (!Schema::hasColumn('expenses', 'category_id') === false) {
                // category_id exists,add foreign if not exists
            }

            // add FK constraints (use raw SQL if necessary to avoid duplicate constraint names)
            try {
                Schema::table('expenses', function (Blueprint $table) {
                    $sm = Schema::getConnection()->getDoctrineSchemaManager();
                });
            } catch (\Throwable $e) {
                // ignore - constraint already exists or not supported
            }
        } else {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->string('reference_no')->unique();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->unsignedBigInteger('account_id')->nullable();
                $table->decimal('amount', 15, 2);
                $table->text('description')->nullable();
                $table->string('document')->nullable();
                $table->unsignedBigInteger('recorded_by');
                $table->date('expense_date');
                $table->timestamps();

                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
                $table->foreign('account_id')->references('id')->on('suppliers')->onDelete('set null');
                $table->foreign('recorded_by')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

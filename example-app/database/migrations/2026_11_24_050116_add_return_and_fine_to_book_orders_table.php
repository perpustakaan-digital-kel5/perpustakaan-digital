<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('book_orders', 'due_date')) {
                $table->dateTime('due_date')->nullable()->after('order_code');
            }
            if (!Schema::hasColumn('book_orders', 'returned_at')) {
                $table->dateTime('returned_at')->nullable()->after('due_date');
            }
            if (!Schema::hasColumn('book_orders', 'status')) {
                $table->string('status')->default('dipinjam')->after('returned_at');
            }
            if (!Schema::hasColumn('book_orders', 'fine_amount')) {
                $table->integer('fine_amount')->default(0)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('book_orders', function (Blueprint $table) {
            foreach (['due_date', 'returned_at', 'status', 'fine_amount'] as $column) {
                if (Schema::hasColumn('book_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
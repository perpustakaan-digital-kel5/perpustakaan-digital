<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'cover')) {
                $table->string('cover')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('books', 'file_pdf')) {
                $table->string('file_pdf')->nullable()->after('cover');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['cover', 'file_pdf']);
        });
    }
};
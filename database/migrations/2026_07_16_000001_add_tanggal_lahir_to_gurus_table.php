<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('gurus', 'tanggal_lahir')) {
            Schema::table('gurus', function (Blueprint $table): void {
                $table->date('tanggal_lahir')->nullable()->after('nama');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('gurus', 'tanggal_lahir')) {
            Schema::table('gurus', function (Blueprint $table): void {
                $table->dropColumn('tanggal_lahir');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensis', function (Blueprint $table): void {
            $table->decimal('latitude', 10, 7)->nullable()->after('waktu_presensi');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->unsignedInteger('jarak_meter')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table): void {
            $table->dropColumn(['latitude', 'longitude', 'jarak_meter']);
        });
    }
};

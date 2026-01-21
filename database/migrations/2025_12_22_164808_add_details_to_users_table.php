<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('nip')->nullable()->after('email');
        $table->string('nuptk')->nullable()->after('nip');
        $table->string('nik')->nullable()->after('nuptk');
        $table->string('tempat_lahir')->nullable()->after('nik');
        $table->string('gender')->nullable()->after('tempat_lahir'); // Laki-laki / Perempuan
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};

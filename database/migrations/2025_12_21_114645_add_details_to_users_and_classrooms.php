<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Update Tabel USERS (Cek dulu apakah kolom sudah ada?)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'tgl_lahir')) {
                $table->date('tgl_lahir')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('users', 'no_wa')) {
                $table->string('no_wa')->nullable()->after('tgl_lahir');
            }
        });

        // 2. Update Tabel CLASSROOMS (Cek dulu apakah kolom sudah ada?)
        Schema::table('classrooms', function (Blueprint $table) {
            if (!Schema::hasColumn('classrooms', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tgl_lahir')) {
                $table->dropColumn(['tgl_lahir', 'no_wa']);
            }
        });

        Schema::table('classrooms', function (Blueprint $table) {
            if (Schema::hasColumn('classrooms', 'teacher_id')) {
                $table->dropColumn('teacher_id');
            }
        });
    }
};
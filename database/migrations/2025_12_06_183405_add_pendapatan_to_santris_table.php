<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('santris', function (Blueprint $table) {

            // Rename kolom lama ke nama baru
            if (Schema::hasColumn('santris', 'penghasilan_ayah')) {
                $table->renameColumn('penghasilan_ayah', 'pendapatan_ayah');
            }

            if (Schema::hasColumn('santris', 'penghasilan_ibu')) {
                $table->renameColumn('penghasilan_ibu', 'pendapatan_ibu');
            }
        });
    }

    public function down()
    {
        Schema::table('santris', function (Blueprint $table) {

            // Kembalikan ke nama lama
            if (Schema::hasColumn('santris', 'pendapatan_ayah')) {
                $table->renameColumn('pendapatan_ayah', 'penghasilan_ayah');
            }

            if (Schema::hasColumn('santris', 'pendapatan_ibu')) {
                $table->renameColumn('pendapatan_ibu', 'penghasilan_ibu');
            }
        });
    }
};

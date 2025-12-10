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
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->enum('divisi', [
                'program',
                'berita',
                'teknik',
                'kmb',
                'promo',
                'umum',
                'tata_usaha',
                'pengembangan_usaha'
            ])->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropColumn('divisi');
        });
    }
};

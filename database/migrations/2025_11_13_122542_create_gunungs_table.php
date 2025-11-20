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
        Schema::table('gunungs', function (Blueprint $table) {
            $table->longText('estimasi_pendakian')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gunungs', function (Blueprint $table) {
        $table->dropColumn('estimasi_pendakian');
    });
    }
};

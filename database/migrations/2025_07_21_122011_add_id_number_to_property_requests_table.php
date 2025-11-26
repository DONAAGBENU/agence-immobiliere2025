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
    Schema::table('property_requests', function (Blueprint $table) {
        $table->string('id_number')->nullable();
    });
}

public function down()
{
    Schema::table('property_requests', function (Blueprint $table) {
        $table->dropColumn('id_number');
    });
}

};

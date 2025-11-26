<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('property_requests', function (Blueprint $table) {
        $table->string('contract_type')->nullable(); // exemple: 'long_term', 'short_term'
    });
}

public function down()
{
    Schema::table('property_requests', function (Blueprint $table) {
        $table->dropColumn('contract_type');
    });
}

   
};

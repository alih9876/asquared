<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableReDubaiLocations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('re_dubai_locations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('city');
            $table->string('city_ar');
            $table->string('community');
            $table->string('community_ar');
            $table->string('lat')->nullable();
            $table->string('longitude')->nullable();
            $table->string('subcommunity');
            $table->string('subcommunity_ar');
            
            $table->string('property');
            $table->string('property_ar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_re_dubai_locations');
    }
}

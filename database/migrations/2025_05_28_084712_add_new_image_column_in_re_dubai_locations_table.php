<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewImageColumnInReDubaiLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_dubai_locations', function (Blueprint $table) {
            $table->string('banner_image_updated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_dubai_locations', function (Blueprint $table) {
           $table->dropColumn('banner_image_updated');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTwoNewColumns2710InReProjectSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->tinyInteger('site_type')->default(0)->comments('0 => Project, 1 => Community');
            $table->Integer('dubai_location_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->dropColumn('site_type');
            $table->dropColumn('dubai_location_id');
        });
    }
}

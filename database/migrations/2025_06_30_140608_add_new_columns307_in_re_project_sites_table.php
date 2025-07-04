<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumns307InReProjectSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->string('properties_section_title')->nullable();
            $table->string('properties_section_description')->nullable();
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
            $table->dropColumn('properties_section_title');
            $table->dropColumn('properties_section_description');
        });
    }
}

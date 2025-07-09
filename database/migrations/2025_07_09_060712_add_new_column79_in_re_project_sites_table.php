<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumn79InReProjectSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->string('location_section_title')->nullable();
            $table->text('location_section_description')->nullable();
            $table->text('location_section_bullets')->nullable();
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
              $table->dropColumn('location_section_title');
               $table->dropColumn('location_section_description');
                $table->dropColumn('location_section_bullets');
        });
    }
}

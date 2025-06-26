<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add2twoNewColumnsInReProjectSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->string('heading');
            $table->text('sub_title');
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
             $table->dropColumn('heading');
              $table->dropColumn('sub_title');
        });
    }
}

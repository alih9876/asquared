<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewlyColumnsInReProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_projects', function (Blueprint $table) {
             $table->string('permit_number')->nullable();
            $table->string('living_type')->nullable();
             $table->string('Community')->nullable();
              $table->string('subcommunity')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_projects', function (Blueprint $table) {
             $table->dropColumn('permit_number');
            $table->dropColumn('living_type');
             $table->dropColumn('Community');
            $table->dropColumn('subcommunity');
        });
    }
}

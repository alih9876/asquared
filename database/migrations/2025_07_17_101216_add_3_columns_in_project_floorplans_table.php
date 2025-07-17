<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add3ColumnsInProjectFloorplansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_floor_plans', function (Blueprint $table) {
              $table->integer('price')->nullable();
              $table->integer('no_of_bedrooms')->nullable();
            $table->string('floor_plan_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_floor_plans', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('no_of_bedrooms');
             $table->dropColumn('floor_plan_url');
        });
    }
}

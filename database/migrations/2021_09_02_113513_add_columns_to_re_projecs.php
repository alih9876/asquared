<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToReProjecs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_projects', function (Blueprint $table) {
            $table->string('brochure')->nullable();
            $table->string('payment_plan')->nullable();
            $table->string('floor_plan')->nullable();
            $table->integer('agent_id')->nullable();
            $table->string('video')->nullable();
            $table->string('amenity_text')->nullable();
            $table->string('number_bedroom')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_projecs', function (Blueprint $table) {
            //
        });
    }
}

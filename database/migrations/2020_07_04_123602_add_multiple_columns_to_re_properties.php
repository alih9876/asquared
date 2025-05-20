<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMultipleColumnsToReProperties extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_properties', function (Blueprint $table) {
            //
            $table->integer('agent_id')->nullable();
            $table->string('ad_type')->nullable();
            $table->string('Unit_Type')->nullable();
            $table->string('Unit_Model')->nullable();
            $table->string('Primary_View')->nullable();
            $table->string('Unit_Builtup_Area')->nullable();
            $table->string('Community')->nullable();
            $table->string('Exclusive')->nullable();
            $table->integer('Cheques')->nullable();
            $table->string('Property_Name')->nullable();
            $table->string('Property_Ref_No')->nullable();
            $table->string('Unit_Reference_No')->nullable();
            $table->integer('No_of_Rooms')->nullable();
        });
       // DB::table('re_properties')->update(['agent_id' => 'approved']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_properties', function (Blueprint $table) {
            //
        });
    }
}

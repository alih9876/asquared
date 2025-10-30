<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeColumns2910InReProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_projects', function (Blueprint $table) {
            $table->string('listing_id',255)->nullable();
            $table->string('listing_state',255)->nullable();
            $table->string('listing_state_type',255)->nullable();
            $table->text('listing_state_reasons',255)->nullable();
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
            $table->dropColumn('listing_id');
            $table->dropColumn('listing_state');
            $table->dropColumn('listing_state_type');
            $table->dropColumn('listing_state_reasons');
        });
    }
}

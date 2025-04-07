<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToAgents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('about_me')->nullable();
            $table->string('featured_video1')->nullable();
            $table->string('featured_video2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agents', function (Blueprint $table) {
            //
            $table->drop('facebook');
            $table->drop('youtube');
            $table->drop('instagram');
            $table->drop('twitter');
            $table->drop('about_me');
            $table->drop('featured_video1');
            $table->drop('featured_video2');
        });
    }
}

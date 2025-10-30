<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePfListingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pf_listings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('project_id')->nullable();
            // $table->string('status')->nullable();
            $table->tinyInteger('status')->default(0); // true = success, false = failure
            $table->mediumText('request')->nullable();
            $table->mediumText('response')->nullable();
            $table->tinyInteger('created_on_pf')->default(0); // true = success, false = failure
            $table->tinyInteger('published_on_pf')->default(0); // true = success, false = failure
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pf_listings');
    }
}

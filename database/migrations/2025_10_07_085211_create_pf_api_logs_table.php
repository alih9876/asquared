<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePfApiLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pf_api_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('project_id')->nullable();
            // $table->string('status')->nullable();
            $table->boolean('status'); // true = success, false = failure
            $table->text('request')->nullable();
            $table->text('response')->nullable();
            $table->string('endpoint',255); // Optional: track which endpoint was called
            $table->string('method')->nullable(); // GET, POST, etc.
            $table->timestamps();

            // Index for faster queries
            // $table->index(['project_id', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pf_api_logs');
    }
}

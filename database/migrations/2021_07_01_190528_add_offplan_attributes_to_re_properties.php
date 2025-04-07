<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOffplanAttributesToReProperties extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_properties', function (Blueprint $table) {
            $table->string('video')->nullable();
            $table->string('floor_plans')->nullable();
            $table->string('milestone_payments')->nullable();
            $table->string('milestones_due')->nullable();
            $table->string('milestones')->nullable();
            $table->string('installment_details')->nullable();
            $table->string('installments')->nullable();
            $table->string('dld_waiver')->nullable();
            $table->string('bedroom_option')->nullable();
            $table->string('per_sqft')->nullable();
        });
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

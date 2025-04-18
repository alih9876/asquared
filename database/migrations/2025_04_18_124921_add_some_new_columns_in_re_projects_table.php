<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeNewColumnsInReProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_projects', function (Blueprint $table) {
            $table->integer('dubai_location_id')->nullable();
            $table->tinyInteger('is_dubai')->default(1);
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->string('bedroom_option')->nullable();
            $table->longText('installments')->nullable();
            $table->longText('installment_details')->nullable();
            $table->tinyInteger('xml_feed')->default(1);
            $table->tinyInteger('generic_feed')->default(1);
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
            $table->dropColumn('dubai_location_id');
            $table->dropColumn('is_dubai');
            $table->dropColumn('lat');
            $table->dropColumn('long');
            $table->dropColumn('bedroom_option');
            $table->dropColumn('installments');
            $table->dropColumn('installment_details');
            $table->dropColumn('xml_feed');
            $table->dropColumn('generic_feed');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFiveColumnsInReProjects extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_projects', function (Blueprint $table) {
            $table->string('qr_code')->nullable();
            $table->tinyInteger('new_launch')->default(0);
            $table->text('content_bayut')->nullable();
            $table->text('content_property_finder')->nullable();
            $table->text('content_dubizzle')->nullable();
            $table->text('faqs')->nullable();
            $table->text('floor_plan_details')->nullable();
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
            $table->dropColumn('qr_code');
            $table->dropColumn('new_launch');
            $table->dropColumn('content_bayut');
            $table->dropColumn('content_property_finder');
            $table->dropColumn('content_dubizzle');
            $table->dropColumn('faqs');
            $table->dropColumn('floor_plan_details');
        });
    }
}

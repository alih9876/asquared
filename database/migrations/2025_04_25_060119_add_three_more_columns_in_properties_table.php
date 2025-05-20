<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThreeMoreColumnsInPropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_properties', function (Blueprint $table) {
            $table->text('content_bayut')->nullable();
            $table->text('content_property_finder')->nullable();
            $table->text('content_dubizzle')->nullable();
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
            $table->dropColumn('content_bayut');
            $table->dropColumn('content_property_finder');
            $table->dropColumn('content_dubizzle');
        });
    }
}

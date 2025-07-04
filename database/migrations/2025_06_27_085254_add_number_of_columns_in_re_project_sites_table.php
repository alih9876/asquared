<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNumberOfColumnsInReProjectSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->integer('logo_type')->default(1);
            $table->string('logo_text')->nullable();
            $table->string('logo_image')->nullable();
            $table->string('secondary_title')->nullable();
            $table->text('secondary_description')->nullable();
            $table->string('secondary_image_one')->nullable();
            $table->string('secondary_image_two')->nullable();
            $table->string('secondary_image_three')->nullable();
            $table->string('secondary_image_four')->nullable();
            $table->text('secondary_bullet_points')->nullable();
            $table->string('amenities_title')->nullable();
            $table->text('amenities_description')->nullable();
            $table->text('amenities')->nullable();
            $table->string('community_features_title')->nullable();
            $table->text('community_features_description')->nullable();
            $table->text('community_features')->nullable();
            $table->string('tertiary_title')->nullable();
            $table->text('tertiary_description')->nullable();
            $table->text('tertiary_bullet_points')->nullable();
            $table->string('tertiary_banner_image')->nullable();
            $table->string('quarternary_title')->nullable();
            $table->text('quarternary_description')->nullable();
            $table->text('quarternary_bullet_points')->nullable();
            $table->text('images')->nullable();
            $table->text('faqs')->nullable();
            $table->text('footer_description')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->text('address')->nullable();
            $table->string('footer_line')->nullable();
            $table->string('header_banner_image')->nullable();
            $table->string('video')->nullable();
            
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('re_project_sites', function (Blueprint $table) {
            //
        });
    }
}

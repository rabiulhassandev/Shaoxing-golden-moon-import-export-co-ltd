<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            $table->string('company_name');
            $table->string('legal_name');
            $table->string('tagline')->nullable();

            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_heading');
            $table->text('hero_subheading')->nullable();

            $table->text('about_intro')->nullable();
            $table->string('about_heading')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();

            // Credibility figures shown on the homepage; demo values until confirmed.
            $table->unsignedSmallInteger('years_experience')->nullable();
            $table->unsignedSmallInteger('countries_served')->nullable();
            $table->string('annual_volume')->nullable();
            $table->unsignedInteger('clients_served')->nullable();

            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->nullable();
            $table->string('sales_email')->nullable();

            $table->string('linkedin_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('youtube_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

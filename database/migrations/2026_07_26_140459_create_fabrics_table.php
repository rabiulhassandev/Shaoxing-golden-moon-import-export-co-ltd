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
        Schema::create('fabrics', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pattern_id')->nullable()->constrained()->nullOnDelete();
            $table->string('weight_class')->index();

            $table->string('composition');
            $table->unsignedSmallInteger('weight_gsm');
            $table->unsignedSmallInteger('width_cm');
            $table->unsignedInteger('moq_meters');
            $table->unsignedSmallInteger('lead_time_min_days');
            $table->unsignedSmallInteger('lead_time_max_days');

            $table->string('short_description');
            $table->text('description');

            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();

            $table->timestamps();
            $table->softDeletes();

            // Catalog listing filters on active + category/pattern and orders by sort_order.
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fabrics');
    }
};

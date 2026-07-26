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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('type')->index();

            $table->string('full_name');
            $table->string('company_name');
            // Absent from the Stitch design; without it an inquiry cannot be answered.
            $table->string('email');
            $table->string('country_region');

            $table->foreignId('fabric_interest_id')->nullable()
                ->constrained('categories')->nullOnDelete();
            $table->boolean('is_custom_order')->default(false);

            $table->unsignedInteger('estimated_volume_meters')->nullable();
            $table->text('message');

            $table->string('status')->default('pending')->index();

            $table->timestamp('consented_at')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();

            $table->timestamps();

            // Admin dashboard filters by status and charts by created_at.
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};

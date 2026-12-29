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
        Schema::create('employee_services', function (Blueprint $table) {
            $table->id();
            // business_member_id foreign key
            $table->foreignId('business_membership_id')->constrained('business_memberships')->onDelete('cascade');
            // service_id foreign key
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->unique(['business_membership_id', 'service_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_services');
    }
};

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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_email')->index();
            $table->boolean('newsletter_opt_in')->default(false);
            $table->string('download_token', 64)->unique();
            $table->string('status', 20)->default('pending')->index(); // pending | paid | failed
            $table->unsignedInteger('total_cents');
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->string('stripe_event_id')->nullable()->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

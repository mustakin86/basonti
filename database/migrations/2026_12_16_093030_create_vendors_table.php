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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            // Store / Shop Identity
            $table->string('shop_name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();

            // Contact Information
            $table->string('contact_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();

            // Location / Address
            $table->string('Facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('google_plus')->nullable();
            $table->string('linkedin')->nullable();
            // Business & Legal Verification
            $table->string('business_type')->nullable(); // individual, company, partnership
            $table->string('registration_number')->nullable();
            $table->string('tax_id')->nullable(); // TIN / BIN / VAT / GST
            $table->string('nid_or_id_document')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();

            // Financial, Payout & Commission
            $table->decimal('commission_rate', 5, 2)->nullable(); // e.g. 10.50 (%)
            $table->decimal('balance', 12, 2)->default(0.00);
            $table->string('payout_method')->nullable(); // bank, bkash, nagad, stripe, paypal
            $table->string('bank_name')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('routing_number')->nullable();

            // Status & Moderation
            $table->string('status')->default('pending'); // pending, active, suspended, rejected
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
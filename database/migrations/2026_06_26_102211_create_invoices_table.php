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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Unique invoice number (INV-YYYY00001 etc.)
            $table->string('invoice_number')->unique();

            // Relationship
            $table->unsignedBigInteger('order_id');

            // Customer snapshot
            $table->string('customer_name');
            $table->string('customer_email');

            // Billing address
            $table->text('billing_address');

            // Amount details
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);

            // Status tracking
            $table->string('invoice_status')->default('generated');
            $table->string('payment_status')->default('pending');

            // Invoice generation time
            $table->timestamp('generated_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

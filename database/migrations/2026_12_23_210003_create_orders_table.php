<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 30);
            $table->string('customer_email', 150)->nullable();
            $table->string('delivery_address', 255);
            $table->string('delivery_city', 100);
            $table->text('delivery_notes')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('status', 30)->default(OrderStatus::Pending->value)->index();
            $table->string('payment_method', 30)->default(PaymentMethod::CashOnDelivery->value);
            $table->string('payment_status', 30)->default(PaymentStatus::Pending->value)->index();
            $table->boolean('requires_prescription_verification')->default(false);
            $table->string('prescription_path')->nullable();
            $table->timestamp('prescription_verified_at')->nullable();
            $table->timestamp('ordered_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

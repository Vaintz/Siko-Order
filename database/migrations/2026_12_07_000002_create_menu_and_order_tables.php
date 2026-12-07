<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('variants', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('base_price');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
        Schema::create('levels', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->unsignedInteger('extra_price')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
        Schema::create('toppings', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->unsignedInteger('extra_price')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->date('queue_date');
            $table->string('queue_number', 20);
            $table->uuid('order_token')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_source', 20)->default('web');
            $table->string('customer_name');
            $table->string('customer_wa', 30)->nullable();
            $table->string('customer_email')->nullable();
            $table->string('payment_method', 20);
            $table->string('payment_status', 30)->default('unpaid');
            $table->string('payment_proof')->nullable();
            $table->string('order_status', 30)->default('pending');
            $table->unsignedBigInteger('total_amount');
            $table->timestamp('receipt_sent_at')->nullable();
            $table->timestamps();
            $table->unique(['queue_date', 'queue_number']);
            $table->index(['order_status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
        });
        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained()->restrictOnDelete();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->json('toppings_json')->nullable();
            $table->unsignedSmallInteger('qty');
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('subtotal');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('toppings');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('variants');
    }
};

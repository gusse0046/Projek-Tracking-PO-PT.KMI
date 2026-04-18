<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('buyer_code', 50);
            $table->string('po_number', 100)->unique();
            $table->string('item_code', 100);
            $table->text('description')->nullable();
            $table->integer('qty')->default(0);
            $table->integer('qty_in_production')->default(0);
            $table->integer('qty_in_warehouse')->default(0);
            $table->integer('qty_shipped')->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->enum('status', ['IN_PRODUCTION', 'IN_WAREHOUSE', 'SHIPPED'])->default('IN_PRODUCTION');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('buyer_code')
                  ->references('buyer_code')
                  ->on('buyers')
                  ->onDelete('cascade');
            
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('purchase_orders')
                  ->onDelete('cascade');
            
            // Indexes
            $table->index('buyer_code');
            $table->index('po_number');
            $table->index('status');
            $table->index(['status', 'buyer_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
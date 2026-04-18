<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds new fields to properly handle Customer PO and Sales Order numbers
     */
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Add new fields for proper PO and SO tracking
            $table->string('customer_po', 100)->nullable()->after('buyer_code')
                  ->comment('Customer PO Number (BSTNK from SAP)');
            
            $table->string('so_number', 100)->nullable()->after('customer_po')
                  ->comment('Sales Order Number (VBELN from SAP)');
            
            $table->string('customer_code', 50)->nullable()->after('so_number')
                  ->comment('Customer Code (KUNNR from SAP)');
            
            $table->string('customer_name', 255)->nullable()->after('customer_code')
                  ->comment('Customer Name (NAME1 from SAP)');
            
            $table->date('order_date')->nullable()->after('customer_name')
                  ->comment('Order Date (AUDAT from SAP)');
            
            $table->date('delivery_date')->nullable()->after('order_date')
                  ->comment('Delivery Date (VDATU from SAP)');
            
            // Add indexes for better query performance
            $table->index('customer_po', 'idx_customer_po');
            $table->index('so_number', 'idx_so_number');
            $table->index(['customer_po', 'so_number'], 'idx_customer_po_so');
        });
        
        // Update existing data: copy po_number to customer_po for backward compatibility
        DB::statement('UPDATE purchase_orders SET customer_po = po_number WHERE customer_po IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex('idx_customer_po');
            $table->dropIndex('idx_so_number');
            $table->dropIndex('idx_customer_po_so');
            
            // Drop columns
            $table->dropColumn([
                'customer_po',
                'so_number',
                'customer_code',
                'customer_name',
                'order_date',
                'delivery_date',
            ]);
        });
    }
};
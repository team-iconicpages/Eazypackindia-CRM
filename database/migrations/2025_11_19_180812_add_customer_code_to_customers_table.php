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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('customer_code')->unique()->nullable()->after('id');
        });
        
        // Generate customer codes for existing customers
        \DB::statement('UPDATE customers SET customer_code = CONCAT("CUST", LPAD(id, 6, "0")) WHERE customer_code IS NULL');
        
        // Make it non-nullable after populating
        Schema::table('customers', function (Blueprint $table) {
            $table->string('customer_code')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('customer_code');
        });
    }
};

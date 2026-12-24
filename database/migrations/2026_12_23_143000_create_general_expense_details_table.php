<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('general_expense_details')) {
            Schema::create('general_expense_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('transaction_id')->unique();
                $table->string('bill_no')->nullable();
                $table->string('party_gst_no')->nullable();
                $table->string('party_name')->nullable();
                $table->string('city')->nullable();
                $table->string('particulars')->nullable();
                $table->string('hsn_code')->nullable();
                $table->decimal('base_amount', 22, 4)->default(0);
                $table->decimal('gst_rate', 8, 2)->default(0);
                $table->string('gst_type', 20)->default('cgst_sgst');
                $table->decimal('total_gst', 22, 4)->default(0);
                $table->decimal('cgst_amount', 22, 4)->default(0);
                $table->decimal('sgst_amount', 22, 4)->default(0);
                $table->decimal('igst_amount', 22, 4)->default(0);
                $table->decimal('cess_amount', 22, 4)->default(0);
                $table->decimal('vatav_amount', 22, 4)->default(0);
                $table->decimal('interest_amount', 22, 4)->default(0);
                $table->decimal('discount_amount', 22, 4)->default(0);
                $table->decimal('tds_amount', 22, 4)->default(0);
                $table->decimal('total_amount', 22, 4)->default(0);
                $table->string('payment_mode')->nullable();
                $table->date('payment_date')->nullable();
                $table->timestamps();

                $table->foreign('transaction_id')
                    ->references('id')
                    ->on('transactions')
                    ->onDelete('cascade');
            });
        }

        // Ensure "General Expenses" parent category exists for each business
        $businesses = DB::table('business')->pluck('id');
        foreach ($businesses as $bizId) {
            $exists = DB::table('expense_categories')
                ->where('business_id', $bizId)
                ->whereNull('parent_id')
                ->whereNull('deleted_at')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['general expenses'])
                ->exists();
            if (! $exists) {
                DB::table('expense_categories')->insert([
                    'name' => 'General Expenses',
                    'business_id' => $bizId,
                    'code' => 'GEN-EXP',
                    'parent_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('general_expense_details');
    }
};

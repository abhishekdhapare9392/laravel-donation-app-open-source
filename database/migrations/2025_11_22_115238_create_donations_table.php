<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no')->unique();
            $table->foreignId('org_id')->constrained('organizations');
            $table->foreignId('collected_by')->constrained('users');
            $table->string('donor_name');
            $table->string('donor_mobile')->nullable();
            $table->text('donor_address')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('payment_mode', ['Cash', 'UPI', 'Cheque', 'BankTransfer']);
            $table->json('payment_details')->nullable(); // For Cheque No, Bank Name, UTR, etc.
            $table->enum('status', ['Success', 'Pending', 'Failed'])->default('Success');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gift_cards', function (Blueprint $table) {
            $table->id();

            // Unique voucher code
            $table->string('code')->unique();

            // Foreign key to currencies table
            $table->foreignId('currency_id')->constrained('currencies')->cascadeOnDelete();

            // Value of the card in that currency
            $table->decimal('value', 12, 2);

            // How many times the card can be used
            $table->unsignedInteger('max_uses')->default(1);

            // Track how many times it's been used already
            $table->unsignedInteger('times_used')->default(0);

            // Voucher code length
            $table->unsignedInteger('code_length')->default(12);

            // Character type: alphabet, numeric, alphanumeric
            $table->enum('character_type', ['alpha', 'numeric', 'alphanumeric'])->default('alphanumeric');

            // If multiple giftcards were generated in a batch
            $table->string('batch_id')->nullable();

            // Expiration date (optional)
            $table->dateTime('last_used')->nullable();

            // Expiration date (optional)
            $table->dateTime('expires_at')->nullable();

            // Status: active, expired, disabled
            $table->enum('status', ['active', 'used', 'expired', 'disabled'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('gift_card_usages');
        Schema::dropIfExists('gift_cards');

        Schema::enableForeignKeyConstraints();
    }
};

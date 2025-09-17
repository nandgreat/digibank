<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\GiftCard;
use App\Models\UserWallet;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\GiftCardUsage;


class GiftCardService
{
    /**
     * Generate multiple gift cards at once.
     *
     * @param int $count - How many cards to generate
     * @param array $options - Options for generation
     * @return \Illuminate\Support\Collection
     */
    public function generateGiftCards(int $count, array $options = [])
    {
        $batchId = Str::uuid(); // Unique batch ID
        $cards = collect();

        $currencyId = 0;

        if (isset($options['currency'])) {
            $currency = Currency::where('code', strtoupper($options['currency']))->first();
            if (!$currency) {
                throw new \Exception("Invalid currency code: {$options['currency']}");
            }
            $currencyId = $currency->id;
        }

        Log::info("This is the curency Id is passed ");
        Log::info($currencyId);

        for ($i = 0; $i < $count; $i++) {
            $cards->push(GiftCard::create([
                'code'          => $this->generateCode(
                    $options['code_length'] ?? 12,
                    $options['character_type'] ?? 'alphanumeric'
                ),
                'currency_id'      => $currencyId,
                'value'         => $options['value'] ?? 0,
                'max_uses'      => $options['max_uses'] ?? 1,
                'times_used'    => 0,
                'code_length'   => $options['code_length'] ?? 12,
                'character_type' => $options['character_type'] ?? 'alphanumeric',
                'batch_id'      => $batchId,
                'expires_at'    => $options['expires_at'] ?? null,
                'status'        => 'active',
            ]));
        }

        return $cards;
    }

    /**
     * Generate a gift card code.
     */
    private function generateCode(int $length, string $type = 'alphanumeric'): string
    {
        switch ($type) {
            case 'alpha':
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                break;
            case 'numeric':
                $characters = '0123456789';
                break;
            default:
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        }

        return substr(str_shuffle(str_repeat($characters, ceil($length / strlen($characters)))), 0, $length);
    }

    /**
     * Redeem a gift card by code
     */

    public function redeem(string $code, $userId)
    {
        return DB::transaction(function () use ($code, $userId) {
            $giftCard = GiftCard::where('code', $code)->lockForUpdate()->first();

            if (!$giftCard) {
                throw ValidationException::withMessages(['giftcard' => 'Invalid gift card code.']);
            }

            if ($giftCard->status !== 'active') {
                throw ValidationException::withMessages(['giftcard' => 'This gift card is not active.']);
            }

            if ($giftCard->expires_at && now()->greaterThan($giftCard->expires_at)) {
                $giftCard->update(['status' => 'expired']);
                throw ValidationException::withMessages(['giftcard' => 'This gift card has expired.']);
            }

            if ($giftCard->times_used >= $giftCard->max_uses) {
                $giftCard->update(['status' => 'used']);
                throw ValidationException::withMessages(['giftcard' => 'This gift card has already been fully used.']);
            }

            // Credit wallet
            $wallet = UserWallet::firstOrCreate(
                ['user_id' => $userId, 'currency_id' => $giftCard->currency_id],
                ['balance' => 0]
            );

            $wallet->increment('balance', $giftCard->value);

            // Record usage
            GiftCardUsage::create([
                'gift_card_id' => $giftCard->id,
                'user_id'      => $userId,
                'amount'       => $giftCard->value,
                'used_at'      => now(),
            ]);

            // Update gift card usage
            $giftCard->increment('times_used');
            $giftCard->update(['last_used' => now()]);


            if ($giftCard->times_used >= $giftCard->max_uses) {
                $giftCard->update(['status' => 'used']);
            }

            return [
                'wallet'   => $wallet->fresh(),
                'giftcard' => $giftCard->fresh(),
            ];
        });
    }
}

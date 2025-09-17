<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class GiftCardExport implements FromCollection, WithHeadings
{
    protected $giftcards;

    public function __construct(Collection $giftcards)
    {
        $this->giftcards = $giftcards;
    }

    public function collection()
    {
        return $this->giftcards->map(function ($card) {
            return [
                'Code'        => $card->code,
                'Currency'    => $card->currency->code ?? '', // relationship
                'Value'       => $card->value,
                'Max Uses'    => $card->max_uses,
                'Times Used'  => $card->times_used,
                'Status'      => $card->status,
                'Expires At'  => $card->expires_at,
                'Created At'  => $card->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Code',
            'Currency',
            'Value',
            'Max Uses',
            'Times Used',
            'Status',
            'Expires At',
            'Created At',
        ];
    }
}

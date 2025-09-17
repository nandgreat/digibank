<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Services\GiftCardService;
use Illuminate\Http\Request;
use App\Models\GiftCard;
use Illuminate\Support\Facades\Log;

class GiftCardController extends Controller
{
    protected $giftCardService;

    public function __construct(GiftCardService $giftCardService)
    {
        $this->giftCardService = $giftCardService;
    }

    /**
     * Display paginated gift cards for web.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $giftcards = GiftCard::orderBy('created_at', 'desc')
            ->paginate($perPage);

        $title = __('All Gift cards');

        Log::info($giftcards);

        // return Blade view instead of JSON
        return view('backend.giftcard.index', compact('giftcards', 'title'));
    }

    /**
     * Show the form to generate gift cards.
     */
    public function create()
    {

        $currencies = Currency::all();

        return view('backend.giftcard.create', compact('currencies'));
    }

    /**
     * Generate new gift cards (form POST).
     */
    public function store(Request $request)
    {
        $request->validate([
            'count'          => 'required|integer|min:1',
            'value'          => 'required|numeric|min:1',
            'currency'       => 'required|string|max:10',
            'max_uses'       => 'nullable|integer|min:1',
            'code_length'    => 'nullable|integer|min:4|max:32',
            'character_type' => 'nullable|in:alpha,numeric,alphanumeric',
            'expires_at'     => 'nullable|date',
        ]);

        $cards = $this->giftCardService->generateGiftCards($request->count, $request->all());

        return redirect()
            ->route('admin.giftcard.index')
            ->with('success', count($cards) . ' gift cards generated successfully!');
    }

    /**
     * Redeem a gift card (form POST).
     */
    public function redeem(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        try {
            $result = $this->giftCardService->redeem($request->code, $request->user()->id);

            return redirect()->back()->with('notify', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Gift card redeemed successfully!',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::info($e->errors());

            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    /**
     * Redeem a gift card (form POST).
     */
    public function redeemPage(Request $request)
    {
        return view('frontend.default.giftcard.redeem');
    }

    public function show($id)
    {
        $giftcard = GiftCard::find($id);

        return view('backend.giftcard.show', compact('giftcard'));
    }
}

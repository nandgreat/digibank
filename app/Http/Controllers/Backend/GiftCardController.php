<?php

namespace App\Http\Controllers\Backend;

use App\Exports\GiftCardExport;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Services\GiftCardService;
use Illuminate\Http\Request;
use App\Models\GiftCard;
use DateTime;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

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
        $queries = $request->query();


        $query = GiftCard::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by currency
        if ($request->filled('currency')) {
            $query->where('currency_id', $request->get('currency'));
        }

        // Search by code
        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->get('search') . '%');
        }

        // // Date range filter
        // if ($request->filled('from_date') && $request->filled('to_date')) {
        //     $query->whereBetween('created_at', [
        //         $request->get('from_date'),
        //         $request->get('to_date')
        //     ]);
        // }

        // If user clicked "Export" button, return Excel instead of paginated view
        if ($request->get('export') === 'excel') {
            $giftcards = $query->orderBy('created_at', 'desc')->get();

            return Excel::download(new GiftCardExport($giftcards), 'giftcards_' . (new DateTime())->format('Y-m-d_H-i-s') . '.xlsx');
        }

        $giftcards = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->appends($request->query()); // keep query params in pagination links

        $currencies = Currency::all();
        $title = __('All Gift cards');

        return view('backend.giftcard.index', compact('giftcards', 'currencies', 'queries', 'title'));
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

            return redirect()
                ->back()
                ->with('success', 'Gift card redeemed successfully! Wallet funded.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function show($id)
    {
        $giftcard = GiftCard::with(['usages.user', 'currency'])->findOrFail($id);

        return view('backend.giftcard.show', [
            'giftcard' => $giftcard,
        ]);
    }
}

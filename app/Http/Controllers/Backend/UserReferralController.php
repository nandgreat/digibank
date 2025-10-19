<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ReferralType;
use App\Http\Controllers\Controller;
use App\Models\UserLevelReferral;
use App\Models\Setting;
use Cache;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Enum;

class UserReferralController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-referral', ['only' => ['index']]);
        $this->middleware('permission:referral-create', ['only' => ['store']]);
        $this->middleware('permission:referral-edit', ['only' => ['update']]);
        $this->middleware('permission:referral-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function getReferralSetting($userId)
    {

        $referralType = [
            ReferralType::Deposit,
            ReferralType::DPS,
            ReferralType::FDR,
            ReferralType::Loan,
            ReferralType::PayBill,
        ];

        $deposits = UserLevelReferral::where('type', ReferralType::Deposit->value)->get();
        $dpses = UserLevelReferral::where('type', ReferralType::DPS->value)->get();
        $fdrs = UserLevelReferral::where('type', ReferralType::FDR->value)->get();
        $loans = UserLevelReferral::where('type', ReferralType::Loan->value)->get();
        $bills = UserLevelReferral::where('type', ReferralType::PayBill->value)->get();

        return view('backend.referral.index', compact('referralType', 'dpses', 'deposits', 'fdrs', 'loans', 'bills'));
    }
    public function getReferralSettingFunction($userId)
    {

        $referralType = [
            ReferralType::Referral,
            ReferralType::Deposit,
            ReferralType::DPS,
            ReferralType::FDR,
            ReferralType::Loan,
            ReferralType::PayBill,
        ];

        $referral = UserLevelReferral::where(['type' => ReferralType::Referral->value, 'user_id' => $userId])->get();
        $deposits = UserLevelReferral::where(['type' => ReferralType::Deposit->value, 'user_id' => $userId])->get();
        $dpses = UserLevelReferral::where(['type' => ReferralType::DPS->value, 'user_id' => $userId])->get();
        $fdrs = UserLevelReferral::where(['type' => ReferralType::FDR->value, 'user_id' => $userId])->get();
        $loans = UserLevelReferral::where(['type' => ReferralType::Loan->value, 'user_id' => $userId])->get();
        $bills = UserLevelReferral::where(['type' => ReferralType::PayBill->value, 'user_id' => $userId])->get();

        if ($referral->isNotEmpty()) {
            array_shift($referralType);
        }

        return ['referralType' => $referralType, 'dpses' => $dpses, 'referral' => $referral, 'deposits' => $deposits, 'fdrs' => $fdrs, 'loans' => $loans, 'bills' => $bills];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'level_type' => new Enum(ReferralType::class),
            'bounty' => 'required',
            'user_id' => 'required'
        ]);

        Log::info($request->all());

        if ($validator->fails()) {
            notify()->error($validator->errors()->first(), 'Error');

            return redirect()->back();
        }

        $data = [
            'type' => $request->level_type,
            'bounty' => $request->bounty,
            'user_id' => $request->user_id
        ];

        $position = UserLevelReferral::where(['type' => $request->level_type, 'user_id' => $request->user_id])->max('the_order');
        if (!$position) $position = 0;
        $data = array_merge($data, ['the_order' => $position + 1]);

        Log::info($data);

        UserLevelReferral::create($data);

        notify()->success('User Referral level created successfully!', 'Success');

        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\LevelReferral  $levelReferral
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {

        Log::info($request->all());

        $validator = Validator::make($request->all(), [
            'bounty' => 'required',
        ]);


        if ($validator->fails()) {
            notify()->error($validator->errors()->first(), 'Error');

            return redirect()->back();
        }

        $input = $request->all();

        $data = [
            'bounty' => $input['bounty'],
        ];

        UserLevelReferral::find($id)->update($data);
        notify()->success('User Referral level updated successfully');

        return redirect()->back();
    }

    public function statusUpdate(Request $request)
    {

        $key = $request->type;
        $value = setting($key) ? 0 : 1;

        Setting::add($key, $value, 'boolean');

        Cache::forget('settings.all');

        notify()->success(ucwords(str_replace('_', ' ', $key)) . '  Status updated successfully!');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LevelReferral  $levelReferral
     * @return RedirectResponse
     */
    public function destroy(Request $request, $id)
    {
        $levelReferral = UserLevelReferral::find($id);
        $userId = $levelReferral->user_id;
        $levelReferral->delete();

        $reorders = UserLevelReferral::where(['type' => $request->type, 'user_id' => $userId])->get();
        $i = 1;
        foreach ($reorders as $reorder) {
            $reorder->the_order = $i;
            $reorder->save();
            $i++;
        }

        notify()->success('Referral level deleted successfully!');

        return redirect()->back();
    }

    public function settings()
    {
        return view('backend.referral.settings');
    }
}

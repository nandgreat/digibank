<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FdrPlan;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FdrPlanController extends Controller
{
    use ImageUpload;

    public function __construct()
    {
        $this->middleware('permission:fdr-plan-list', ['only' => ['index']]);
        $this->middleware('permission:fdr-plan-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:fdr-plan-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:fdr-plan-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $plans = FdrPlan::latest()->get();

        return view('backend.plan.index', compact('plans'));
    }

    public function create()
    {
        return view('backend.plan.create');
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'minimum_amount' => 'required',
            'maximum_amount' => 'required',
            'maximum_number' => 'required',
            'interest_rate' => 'required',
            'enable_start_date' => 'required|boolean',

            // require these only if enable_start_date is true
            'start_date' => 'required_if:enable_start_date,1|after_or_equal:today',
            'end_date'   => 'required_if:enable_start_date,1|after:start_date',

            'intervel' => 'required',
            'period' => 'required',
            'is_add_fund_fdr' => 'required',
            'increment_type' => 'required',
            'increment_times' => 'required_if:increment_type,fixed',
            'min_increment' => 'required_if:is_add_fund_fdr,1',
            'max_increment' => 'required_if:is_add_fund_fdr,1',
            'is_deduct_fund_fdr' => 'required',
            'decrement_type' => 'required',
            'autostart_on_slots_completed' => 'required',
            'decrement_times' => 'required_if:decrement_type,fixed',
            'min_decrement' => 'required_if:is_deduct_fund_fdr,1',
            'max_decrement' => 'required_if:is_deduct_fund_fdr,1',
        ], [
            'name.required' => 'The name field is required.',
            'minimum_amount.required' => 'Please provide the minimum amount.',
            'minimum_number.required' => 'Please provide the maximum number of FDRs for this plan.',
            'maximum_amount.required' => 'Please provide the maximum amount.',

            // custom messages for conditional rules
            'start_date.required_if' => 'Please provide the start date when start date is enabled.',
            'start_date.after_or_equal' => 'The start date must be today or a future date.',
            'end_date.required_if' => 'Please provide the end date when start date is enabled.',
            'end_date.after' => 'The end date must be after the start date.',
            'interest_rate.required' => 'The interest rate is required.',
            'intervel.required' => 'Please specify the interval.',
            'period.required' => 'The period field is required.',
            'is_add_fund_fdr.required' => 'Please specify if add fund to FDR is required.',
            'enable_start_date.required' => 'Please specify if enable start date is required.',
            'autostart_on_slots_completed.required' => 'Please specify Autostart option.',
            'increment_type.required' => 'The increment type is required.',
            'increment_times.required_if' => 'Increment times is required when the increment type is fixed.',
            'min_increment.required_if' => 'The minimum increment is required when add fund FDR is enabled.',
            'max_increment.required_if' => 'The maximum increment is required when add fund FDR is enabled.',
            'is_deduct_fund_fdr.required' => 'Please specify if deduct fund to FDR is required.',
            'decrement_type.required' => 'The increment type is required.',
            'decrement_times.required_if' => 'Increment times is required when the decrement type is fixed.',
            'min_decrement.required_if' => 'The minimum increment is required when deduct fund FDR is enabled.',
            'max_decrement.required_if' => 'The maximum increment is required when deduct fund FDR is enabled.',
        ]);

        $input = $request->all();


        Log::info("LLLLLLLLLLLLLLLLLLLLLLLL");
        Log::info($input);


        if ($validator->fails()) {
            notify()->error($validator->errors()->first(), 'Error');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $input = $request->all();


        Log::info("LLLLLLLLLLLLLLLLLLLLLLLL");
        Log::info($input);

        $finalData = [
            'name' => $input['name'],
            'badge' => $input['badge'],
            'featured' => $input['featured'],
            'minimum_amount' => $request->float('minimum_amount'),
            'maximum_amount' => $request->float('maximum_amount'),
            'maximum_number' => $request->float('maximum_number'),
            'is_compounding' => $input['is_compounding'],
            'interest_rate' => $request->float('interest_rate'),
            'intervel' => $input['intervel'],
            'locked' => $input['period'],
            'can_cancel' => $input['can_cancel'],
            'cancel_type' => $input['cancel_type'],
            'cancel_days' => $input['cancel_days'],
            'cancel_fee' => $request->float('cancel_fee'),
            'start_date' => empty($input['start_date']) ? null : $input['start_date'],
            'end_date' => empty($input['end_date']) ? null : $input['end_date'],
            'cancel_fee_type' => $input['cancel_fee_type'],
            'is_add_fund_fdr' => $input['is_add_fund_fdr'],
            'increment_fee' => $request->float('increment_fee'),
            'increment_type' => $input['increment_type'],
            'increment_times' => $request->integer('increment_times'),
            'min_increment_amount' => $request->float('min_increment'),
            'max_increment_amount' => $request->float('max_increment'),
            'is_deduct_fund_fdr' => $input['is_deduct_fund_fdr'],
            'decrement_fee' => $request->float('decrement_fee'),
            'decrement_type' => $input['decrement_type'],
            'decrement_times' => $request->float('decrement_times'),
            'min_decrement_amount' => $request->float('min_decrement'),
            'max_decrement_amount' => $request->float('max_decrement'),
            'increment_charge_type' => $input['increment_charge_type'],
            'decrement_charge_type' => $input['decrement_charge_type'],
            'add_maturity_platform_fee' => $input['add_maturity_platform_fee'],
            'autostart_on_slots_completed' => $input['autostart_on_slots_completed'],
            'maturity_platform_fee' => $request->float('maturity_platform_fee'),
            'status' => $input['status'],
        ];

        FdrPlan::create($finalData);

        notify()->success('FDR Plan created successfully');

        return redirect()->route('admin.plan.fdr.index');
    }

    public function edit($id)
    {
        $plan = FdrPlan::find($id);

        return view('backend.plan.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'minimum_amount' => 'required',
            'maximum_amount' => 'required',
            'maximum_number' => 'required',
            'interest_rate' => 'required',
            'enable_start_date' => 'required|boolean',

            // require these only if enable_start_date is true
            'start_date' => 'required_if:enable_start_date,1|date|after_or_equal:today',
            'end_date'   => 'required_if:enable_start_date,1|date|after:start_date',

            'intervel' => 'required',
            'period' => 'required',
            'is_add_fund_fdr' => 'required',
            'increment_type' => 'required',
            'increment_times' => 'required_if:increment_type,fixed',
            'min_increment' => 'required_if:is_add_fund_fdr,1',
            'max_increment' => 'required_if:is_add_fund_fdr,1',
            'is_deduct_fund_fdr' => 'required',
            'decrement_type' => 'required',
            'autostart_on_slots_completed' => 'required',
            'decrement_times' => 'required_if:decrement_type,fixed',
            'min_decrement' => 'required_if:is_deduct_fund_fdr,1',
            'max_decrement' => 'required_if:is_deduct_fund_fdr,1',
        ], [
            'name.required' => 'The name field is required.',
            'minimum_amount.required' => 'Please provide the minimum amount.',
            'minimum_number.required' => 'Please provide the maximum number of FDRs for this plan.',
            'maximum_amount.required' => 'Please provide the maximum amount.',

            // custom messages for conditional rules
            'start_date.required_if' => 'Please provide the start date when start date is enabled.',
            'start_date.after_or_equal' => 'The start date must be today or a future date.',
            'end_date.required_if' => 'Please provide the end date when start date is enabled.',
            'end_date.after' => 'The end date must be after the start date.',

            'interest_rate.required' => 'The interest rate is required.',
            'intervel.required' => 'Please specify the interval.',
            'period.required' => 'The period field is required.',
            'is_add_fund_fdr.required' => 'Please specify if add fund to FDR is required.',
            'enable_start_date.required' => 'Please specify if enable start date is required.',
            'autostart_on_slots_completed.required' => 'Please specify Autostart option.',
            'increment_type.required' => 'The increment type is required.',
            'increment_times.required_if' => 'Increment times is required when the increment type is fixed.',
            'min_increment.required_if' => 'The minimum increment is required when add fund FDR is enabled.',
            'max_increment.required_if' => 'The maximum increment is required when add fund FDR is enabled.',
            'is_deduct_fund_fdr.required' => 'Please specify if deduct fund to FDR is required.',
            'decrement_type.required' => 'The increment type is required.',
            'decrement_times.required_if' => 'Increment times is required when the decrement type is fixed.',
            'min_decrement.required_if' => 'The minimum increment is required when deduct fund FDR is enabled.',
            'max_decrement.required_if' => 'The maximum increment is required when deduct fund FDR is enabled.',
        ]);



        if ($validator->fails()) {
            notify()->error($validator->errors()->first(), 'Error');

            return redirect()->back();
        }

        $plan = FdrPlan::findOrFail($id);
        $input = $request->all();

        Log::info($input);

        $finalData = [
            'name' => $input['name'],
            'badge' => $input['badge'],
            'featured' => $input['featured'],
            'minimum_amount' => $request->float('minimum_amount'),
            'maximum_amount' => $request->float('maximum_amount'),
            'maximum_number' => $request->float('maximum_number'),
            'is_compounding' => $input['is_compounding'],
            'interest_rate' => $request->float('interest_rate'),
            'intervel' => $request->integer('intervel'),
            'locked' => $request->integer('period'),
            'can_cancel' => $input['can_cancel'],
            'cancel_type' => $input['cancel_type'],
            'cancel_days' => $input['cancel_days'],
            'cancel_fee' => $request->float('cancel_fee'),
            'start_date' => $input['start_date'],
            'end_date' => $input['end_date'],
            'cancel_fee_type' => $input['cancel_fee_type'],
            'is_add_fund_fdr' => $input['is_add_fund_fdr'],
            'enable_start_date' => $input['enable_start_date'],
            'increment_fee' => $request->float('increment_fee'),
            'increment_type' => $input['increment_type'],
            'increment_times' => $request->integer('increment_times'),
            'min_increment_amount' => $request->float('min_increment'),
            'max_increment_amount' => $request->float('max_increment'),
            'is_deduct_fund_fdr' => $input['is_deduct_fund_fdr'],
            'decrement_fee' => $request->float('decrement_fee'),
            'decrement_type' => $input['decrement_type'],
            'decrement_times' => $request->float('decrement_times'),
            'min_decrement_amount' => $request->float('min_decrement'),
            'max_decrement_amount' => $request->float('max_decrement'),
            'increment_charge_type' => $input['increment_charge_type'],
            'decrement_charge_type' => $input['decrement_charge_type'],
            'add_maturity_platform_fee' => $input['add_maturity_platform_fee'],
            'maturity_platform_fee' => $request->float('maturity_platform_fee'),
            'autostart_on_slots_completed' => $input['autostart_on_slots_completed'],
            'status' => $input['status'],
        ];

        $plan->update($finalData);

        notify()->success('FDR plan updated successfully');

        return redirect()->route('admin.plan.fdr.index');
    }

    public function destroy($id)
    {
        $plan = FdrPlan::find($id);
        $plan->delete();

        notify()->success('FDR plan deleted successfully');

        return redirect()->back();
    }
}

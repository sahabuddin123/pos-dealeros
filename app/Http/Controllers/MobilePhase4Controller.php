<?php

namespace App\Http\Controllers;

use App\Business;
use App\ServiceJobCard;
use App\Utils\BusinessTypeUtil;
use App\Utils\BusinessUtil;
use App\WarrantyClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MobilePhase4Controller extends Controller
{
    protected $businessUtil;

    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    /**
     * Service Job Cards (Computer / Electric Shop, PDF #172).
     */
    public function serviceJobs(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $is_bn = app()->getLocale() === 'bn';
        $status_filter = $request->get('status', 'all');

        $query = ServiceJobCard::where('business_id', $business_id)->orderByDesc('id');
        if (in_array($status_filter, ['pending', 'testing', 'ready', 'delivered'])) {
            $query->where('status', $status_filter);
        }
        $jobs = $query->limit(50)->get();

        return view('mobile.service_jobs', compact('jobs', 'status_filter', 'is_bn'));
    }

    public function storeServiceJob(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $validated = $request->validate([
            'customer_name' => 'required|string|max:191',
            'customer_mobile' => 'nullable|string|max:60',
            'device_name' => 'required|string|max:191',
            'serial_imei' => 'nullable|string|max:120',
            'problem_description' => 'nullable|string|max:1000',
            'estimated_cost' => 'nullable|numeric|min:0',
            'delivery_date' => 'nullable|date',
        ]);

        $count = ServiceJobCard::where('business_id', $business_id)->count() + 1;
        $job_no = 'JOB-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

        ServiceJobCard::create([
            'business_id' => $business_id,
            'location_id' => $request->session()->get('business.default_location_id'),
            'job_no' => $job_no,
            'customer_name' => $validated['customer_name'],
            'customer_mobile' => $validated['customer_mobile'] ?? null,
            'device_name' => $validated['device_name'],
            'serial_imei' => $validated['serial_imei'] ?? null,
            'problem_description' => $validated['problem_description'] ?? null,
            'estimated_cost' => (float) ($validated['estimated_cost'] ?? 0),
            'delivery_date' => $validated['delivery_date'] ?? null,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('mobile.service-jobs')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'সার্ভিস জব কার্ড তৈরি হয়েছে।' : 'Service job card created.',
        ]);
    }

    public function updateServiceJobStatus(Request $request, int $id)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $status = $request->input('status');
        if (! in_array($status, ['pending', 'testing', 'ready', 'delivered'])) {
            abort(422, 'Invalid status');
        }

        $job = ServiceJobCard::where('business_id', $business_id)->findOrFail($id);
        $job->status = $status;
        $job->save();

        return redirect()->route('mobile.service-jobs')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'জব স্ট্যাটাস আপডেট হয়েছে।' : 'Job status updated.',
        ]);
    }

    /**
     * Warranty Claims & Serial Tracker (PDF #173).
     */
    public function warrantyClaims(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $is_bn = app()->getLocale() === 'bn';
        $status_filter = $request->get('status', 'all');

        $query = WarrantyClaim::where('business_id', $business_id)->orderByDesc('id');
        if (in_array($status_filter, ['pending', 'claimed', 'resolved'])) {
            $query->where('status', $status_filter);
        }
        $claims = $query->limit(50)->get();

        return view('mobile.warranty_claims', compact('claims', 'status_filter', 'is_bn'));
    }

    public function storeWarrantyClaim(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $validated = $request->validate([
            'customer_name' => 'required|string|max:191',
            'product_name' => 'required|string|max:191',
            'serial_no' => 'nullable|string|max:120',
            'purchase_date' => 'nullable|date',
            'problem' => 'nullable|string|max:1000',
        ]);

        $count = WarrantyClaim::where('business_id', $business_id)->count() + 1;
        WarrantyClaim::create([
            'business_id' => $business_id,
            'claim_no' => 'WRN-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT),
            'customer_name' => $validated['customer_name'],
            'product_name' => $validated['product_name'],
            'serial_no' => $validated['serial_no'] ?? null,
            'purchase_date' => $validated['purchase_date'] ?? null,
            'problem' => $validated['problem'] ?? null,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('mobile.warranty-claims')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'ওয়ারেন্টি ক্লেইম সংরক্ষিত হয়েছে।' : 'Warranty claim logged.',
        ]);
    }

    public function updateWarrantyStatus(Request $request, int $id)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $status = $request->input('status');
        if (! in_array($status, ['pending', 'claimed', 'resolved'])) {
            abort(422, 'Invalid status');
        }

        $claim = WarrantyClaim::where('business_id', $business_id)->findOrFail($id);
        $claim->status = $status;
        if ($request->filled('resolution_note')) {
            $claim->resolution_note = $request->input('resolution_note');
        }
        $claim->save();

        return redirect()->route('mobile.warranty-claims')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'ওয়ারেন্টি স্ট্যাটাস আপডেট হয়েছে।' : 'Warranty status updated.',
        ]);
    }

    /**
     * 4-Step Store Setup Wizard (PDF #204-207).
     */
    public function setupWizard(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $user = auth()->user();
        if (! $this->businessUtil->is_admin($user, $business_id) && ! $user->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business = Business::findOrFail($business_id);
        $is_bn = app()->getLocale() === 'bn';
        $step = max(1, min(4, (int) $request->get('step', 1)));
        $types = BusinessTypeUtil::types();
        $active_type = BusinessTypeUtil::resolveType($business);

        return view('mobile.setup_wizard', compact('business', 'is_bn', 'step', 'types', 'active_type'));
    }

    public function saveSetupWizard(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $user = auth()->user();
        if (! $this->businessUtil->is_admin($user, $business_id) && ! $user->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business = Business::findOrFail($business_id);
        $step = (int) $request->input('step', 1);

        if ($step === 1 && $request->filled('name')) {
            $business->name = trim((string) $request->input('name'));
            $business->save();
            $request->session()->put('business', $business);

            return redirect()->route('mobile.setup-wizard', ['step' => 2]);
        }

        if ($step === 2 && array_key_exists($request->input('business_type'), BusinessTypeUtil::types())) {
            $type = $request->input('business_type');
            $business->business_type = $type;
            $business->mobile_home_tiles = BusinessTypeUtil::defaultTileKeysForType($type);
            $business->save();
            $request->session()->put('business', $business);

            return redirect()->route('mobile.setup-wizard', ['step' => 3]);
        }

        return redirect()->route('home')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'শপ সেটআপ সম্পন্ন হয়েছে!' : 'Store setup completed!',
        ]);
    }

    /**
     * App PIN Lock & Biometric Lock Settings (PDF #208-211).
     */
    public function securityLock(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $business = Business::findOrFail($business_id);
        $is_bn = app()->getLocale() === 'bn';
        $has_pin = ! empty($business->app_pin_hash);
        $unlock_mode = $has_pin && ($request->boolean('unlock') || ! $request->session()->get('hm_pin_unlocked'));
        $can_manage = $this->businessUtil->is_admin(auth()->user(), $business_id) || auth()->user()->can('business_settings.access');

        return view('mobile.security_lock', compact('business', 'is_bn', 'has_pin', 'unlock_mode', 'can_manage'));
    }

    public function lockTerminal(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $has_pin = ! empty(Business::where('id', $business_id)->value('app_pin_hash'));
        if (! $has_pin) {
            return redirect()->route('mobile.security-lock')->with('status', [
                'success' => false,
                'msg' => app()->getLocale() === 'bn' ? 'টার্মিনাল লক করতে আগে ৪-ডিজিট PIN সেট করুন।' : 'Set a 4-digit PIN first before locking.',
            ]);
        }

        $request->session()->forget('hm_pin_unlocked');

        return redirect()->route('mobile.security-lock', ['unlock' => 1]);
    }

    public function saveSecurityPin(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $user = auth()->user();
        if (! $this->businessUtil->is_admin($user, $business_id) && ! $user->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business = Business::findOrFail($business_id);
        if ($request->boolean('disable_pin')) {
            $business->app_pin_hash = null;
            $business->save();
            $request->session()->forget('hm_pin_unlocked');

            return redirect()->route('mobile.security-lock')->with('status', [
                'success' => true,
                'msg' => app()->getLocale() === 'bn' ? 'অ্যাপ PIN লক বন্ধ করা হয়েছে।' : 'App PIN lock disabled.',
            ]);
        }

        $request->validate(['pin' => 'required|digits:4']);
        $business->app_pin_hash = Hash::make($request->input('pin'));
        $business->save();
        $request->session()->put('hm_pin_unlocked', true);

        return redirect()->route('mobile.security-lock')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? '৪-ডিজিটের অ্যাপ PIN চালু হয়েছে।' : '4-digit App PIN enabled.',
        ]);
    }

    public function verifySecurityPin(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $business = Business::findOrFail($business_id);
        $pin = (string) $request->input('pin', '');

        if (! empty($business->app_pin_hash) && Hash::check($pin, $business->app_pin_hash)) {
            $request->session()->put('hm_pin_unlocked', true);

            return response()->json([
                'success' => true,
                'redirect' => $request->session()->pull('url.intended', route('home')),
            ]);
        }

        return response()->json([
            'success' => false,
            'msg' => app()->getLocale() === 'bn' ? 'ভুল PIN! আবার চেষ্টা করুন।' : 'Incorrect PIN. Please try again.',
        ], 422);
    }
}

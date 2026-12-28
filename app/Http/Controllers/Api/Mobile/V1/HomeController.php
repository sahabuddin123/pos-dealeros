<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Business;
use App\CashRegister;
use App\Http\Controllers\Controller;
use App\Transaction;
use App\Utils\BusinessTypeUtil;
use App\Utils\BusinessUtil;
use App\Utils\TransactionUtil;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    protected $businessUtil;

    protected $transactionUtil;

    public function __construct(BusinessUtil $businessUtil, TransactionUtil $transactionUtil)
    {
        $this->businessUtil = $businessUtil;
        $this->transactionUtil = $transactionUtil;
    }

    /**
     * Phase 1 Mobile Home KPIs, Low-Stock cards (including 0-stock), Recent Bills & Cashier summary.
     */
    public function kpis(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        $business = Business::findOrFail($businessId);
        $tz = $business->time_zone ?: 'Asia/Dhaka';

        $now = Carbon::now($tz);
        $today = $now->format('Y-m-d');
        $tomorrow = $now->copy()->addDay()->format('Y-m-d');

        $isAdmin = $this->businessUtil->is_admin($user, $businessId);
        $canDashboard = $isAdmin || $user->can('dashboard.data');

        $ajkerBikri = 0.0;
        $motBaki = 0.0;
        $ajAday = 0.0;
        $komStockCount = 0;
        $lowStockItems = [];

        if ($canDashboard) {
            $todaySell = $this->transactionUtil->getSellTotals($businessId, $today, $tomorrow);
            $ajkerBikri = round((float) ($todaySell['total_sell_inc_tax'] ?? 0), 2);

            $allSell = $this->transactionUtil->getSellTotals($businessId, null, null);
            $motBaki = round((float) ($allSell['invoice_due'] ?? 0), 2);

            $ajAday = round((float) DB::table('transaction_payments as tp')
                ->join('transactions as t', 'tp.transaction_id', '=', 't.id')
                ->where('t.business_id', $businessId)
                ->where('t.type', 'sell')
                ->where('tp.is_return', 0)
                ->whereDate('tp.paid_on', $today)
                ->sum('tp.amount'), 2);

            $lowStockBase = DB::table('products as p')
                ->join('variations as v', 'v.product_id', '=', 'p.id')
                ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'v.id')
                ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
                ->where('p.business_id', $businessId)
                ->where('p.enable_stock', 1)
                ->where('p.is_inactive', 0)
                ->whereNull('v.deleted_at')
                ->select(
                    'p.id',
                    'p.name',
                    'p.sku',
                    'p.alert_quantity',
                    'u.short_name as unit_name',
                    DB::raw('COALESCE(SUM(vld.qty_available), 0) as qty_available')
                )
                ->groupBy('p.id', 'p.name', 'p.sku', 'p.alert_quantity', 'u.short_name')
                ->havingRaw('COALESCE(SUM(vld.qty_available), 0) <= COALESCE(p.alert_quantity, 0)');

            $komStockCount = (int) (clone $lowStockBase)->pluck('p.id')->count();
            $lowStockItems = (clone $lowStockBase)
                ->orderBy('qty_available', 'asc')
                ->limit(10)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => (int) $row->id,
                        'name' => (string) $row->name,
                        'sku' => (string) $row->sku,
                        'qty_available' => (float) $row->qty_available,
                        'alert_quantity' => (float) ($row->alert_quantity ?? 0),
                        'unit_name' => (string) ($row->unit_name ?? ''),
                    ];
                })
                ->values()
                ->all();
        }

        // Cashier summary
        $cashierTodaySales = round((float) Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->where('created_by', $user->id)
            ->whereDate('transaction_date', $today)
            ->sum('final_total'), 2);
        $cashierBillCount = (int) Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->where('created_by', $user->id)
            ->whereDate('transaction_date', $today)
            ->count();

        $openRegister = CashRegister::where('user_id', $user->id)
            ->where('business_id', $businessId)
            ->where('status', 'open')
            ->first();

        $recentQuery = Transaction::where('transactions.business_id', $businessId)
            ->where('transactions.type', 'sell')
            ->where('transactions.status', 'final')
            ->leftJoin('contacts as c', 'transactions.contact_id', '=', 'c.id')
            ->select(
                'transactions.id',
                'transactions.invoice_no',
                'transactions.final_total',
                'transactions.payment_status',
                'transactions.transaction_date',
                'c.name as customer_name'
            )
            ->orderBy('transactions.transaction_date', 'desc')
            ->limit(10);
        if (! $canDashboard) {
            $recentQuery->where('transactions.created_by', $user->id);
        }

        $recentBills = $recentQuery->get()->map(function ($row) {
            return [
                'id' => (int) $row->id,
                'invoice_no' => (string) $row->invoice_no,
                'customer_name' => (string) ($row->customer_name ?? 'Walk-In Customer'),
                'final_total' => round((float) $row->final_total, 2),
                'payment_status' => (string) ($row->payment_status ?? 'due'),
                'transaction_date' => (string) $row->transaction_date,
            ];
        })->values()->all();

        return response()->json([
            'role' => $canDashboard ? 'owner' : 'cashier',
            'ajker_bikri' => $ajkerBikri,
            'mot_baki' => $motBaki,
            'aj_aday' => $ajAday,
            'kom_stock_count' => $komStockCount,
            'low_stock_items' => $lowStockItems,
            'cashier_today_sales' => $cashierTodaySales,
            'cashier_bill_count' => $cashierBillCount,
            'register_open' => ! empty($openRegister),
            'register_cash_in_hand' => $openRegister ? round((float) ($openRegister->cash_in_hand ?? 0), 2) : 0.0,
            'recent_bills' => $recentBills,
            'business_type' => BusinessTypeUtil::resolveType($business),
            'home_tiles' => array_values(BusinessTypeUtil::resolveHomeTiles($business)),
            'synced_at' => $now->toIso8601String(),
        ]);
    }

    /**
     * Save selected business type template & reset default service tiles.
     */
    public function updateBusinessType(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        if (! $this->businessUtil->is_admin($user, $businessId) && ! $user->can('business_settings.access')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'business_type' => 'required|string|in:' . implode(',', array_keys(BusinessTypeUtil::types())),
        ]);

        $business = Business::findOrFail($businessId);
        $type = (string) $request->input('business_type');
        $business->business_type = $type;
        $business->mobile_home_tiles = BusinessTypeUtil::defaultTileKeysForType($type);
        $business->save();

        return response()->json([
            'success' => true,
            'business_type' => $type,
            'home_tiles' => array_values(BusinessTypeUtil::resolveHomeTiles($business)),
            'selected_tile_keys' => $business->mobile_home_tiles,
        ]);
    }

    /**
     * Customize 4-col mobile home service tiles (or reset to template default).
     */
    public function updateHomeTiles(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        if (! $this->businessUtil->is_admin($user, $businessId) && ! $user->can('business_settings.access')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $business = Business::findOrFail($businessId);
        $catalog = BusinessTypeUtil::tileCatalog($businessId);

        if ($request->boolean('reset_default')) {
            $business->mobile_home_tiles = BusinessTypeUtil::defaultTileKeysForType(BusinessTypeUtil::resolveType($business));
        } else {
            $tilesInput = $request->input('tiles', []);
            $valid = [];
            if (is_array($tilesInput)) {
                foreach ($tilesInput as $key) {
                    if (isset($catalog[$key]) && ! in_array($key, $valid, true)) {
                        $valid[] = $key;
                    }
                }
            }
            $business->mobile_home_tiles = array_slice($valid, 0, 12);
        }

        $business->save();

        return response()->json([
            'success' => true,
            'home_tiles' => array_values(BusinessTypeUtil::resolveHomeTiles($business)),
            'selected_tile_keys' => $business->mobile_home_tiles,
        ]);
    }
}

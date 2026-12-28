<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\Http\Controllers\Controller;
use App\SellingPriceGroup;
use App\Variation;
use App\VariationGroupPrice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{
    /**
     * Products delta sync endpoint for offline Drift SQLite cache.
     * Supports ?updated_after=ISO8601; preserves all 953 BIZ 3 products cleanly.
     */
    public function products(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        $business = Business::findOrFail($businessId);
        $tz = $business->time_zone ?: 'Asia/Dhaka';

        $locationId = (int) $request->input('location_id');
        if ($locationId <= 0) {
            $loc = BusinessLocation::where('business_id', $businessId)->active()->first()
                ?? BusinessLocation::where('business_id', $businessId)->first();
            $locationId = (int) ($loc->id ?? 0);
        }

        $activeLocCount = BusinessLocation::where('business_id', $businessId)->active()->count();

        $query = Variation::join('products as p', 'variations.product_id', '=', 'p.id')
            ->join('product_variations as pv', 'variations.product_variation_id', '=', 'pv.id')
            ->leftJoin('variation_location_details as vld', function ($join) use ($locationId) {
                $join->on('vld.variation_id', '=', 'variations.id');
                if ($locationId > 0) {
                    $join->where('vld.location_id', '=', $locationId);
                }
            })
            ->leftJoin('categories as cat', 'p.category_id', '=', 'cat.id')
            ->leftJoin('brands as b', function ($join) {
                $join->on('p.brand_id', '=', 'b.id')->whereNull('b.deleted_at');
            })
            ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
            ->where('p.business_id', $businessId)
            ->where('p.type', '!=', 'modifier')
            ->where('p.is_inactive', 0)
            ->where('p.not_for_selling', 0);

        if ($activeLocCount > 1 && $locationId > 0) {
            $query->join('product_locations as pl', function ($join) use ($locationId) {
                $join->on('pl.product_id', '=', 'p.id')->where('pl.location_id', '=', $locationId);
            });
        }

        $updatedAfter = trim((string) $request->input('updated_after', ''));
        if ($updatedAfter !== '') {
            try {
                $cutoff = Carbon::parse($updatedAfter)->toDateTimeString();
                $query->where(function ($w) use ($cutoff) {
                    $w->where('p.updated_at', '>=', $cutoff)
                        ->orWhere('variations.updated_at', '>=', $cutoff);
                });
            } catch (\Throwable $e) {
                // Ignore malformed timestamp and return full catalog
            }
        }

        $rows = $query->select([
            'variations.id as variation_id',
            'p.id as product_id',
            'p.name as raw_name',
            'pv.is_dummy',
            'pv.name as pv_name',
            'variations.name as variation_name',
            'p.sku',
            'variations.sub_sku',
            'p.category_id',
            'cat.name as category_name',
            'p.brand_id',
            'b.name as brand_name',
            'u.short_name as unit',
            'p.enable_stock',
            'p.alert_quantity',
            'p.generic_name',
            'p.image',
            'variations.dpp_inc_tax as purchase_price',
            'variations.sell_price_inc_tax as selling_price',
            DB::raw('COALESCE(SUM(vld.qty_available), 0) as stock'),
            DB::raw('GREATEST(p.updated_at, variations.updated_at) as synced_row_updated_at'),
        ])
            ->groupBy(
                'variations.id',
                'p.id',
                'p.name',
                'pv.is_dummy',
                'pv.name',
                'variations.name',
                'p.sku',
                'variations.sub_sku',
                'p.category_id',
                'cat.name',
                'p.brand_id',
                'b.name',
                'u.short_name',
                'p.enable_stock',
                'p.alert_quantity',
                'p.generic_name',
                'p.image',
                'variations.dpp_inc_tax',
                'variations.sell_price_inc_tax',
                'p.updated_at',
                'variations.updated_at'
            )
            ->orderBy('p.name', 'asc')
            ->get();

        $priceGroups = SellingPriceGroup::where('business_id', $businessId)
            ->active()
            ->pluck('name', 'id')
            ->toArray();

        $variationIds = $rows->pluck('variation_id')->unique()->all();
        $groupPricesMap = [];
        $retailOverrideMap = [];
        if (! empty($variationIds) && ! empty($priceGroups)) {
            $vgpRows = VariationGroupPrice::whereIn('variation_id', $variationIds)
                ->whereIn('price_group_id', array_keys($priceGroups))
                ->get();
            $sellMap = $rows->pluck('selling_price', 'variation_id')->all();

            foreach ($vgpRows as $vgp) {
                $gName = (string) ($priceGroups[$vgp->price_group_id] ?? '');
                $baseSell = (float) ($sellMap[$vgp->variation_id] ?? 0);
                $calc = $vgp->price_type === 'percentage'
                    ? $baseSell * ((float) $vgp->price_inc_tax / 100)
                    : (float) $vgp->price_inc_tax;
                $rounded = round($calc, 2);

                $gLower = mb_strtolower(trim($gName));
                if ($gLower === 'retail' || $gLower === 'retail price' || trim($gName) === 'খুচরা') {
                    if ($rounded > 0) {
                        $retailOverrideMap[$vgp->variation_id] = $rounded;
                    }
                    continue;
                }

                $groupPricesMap[$vgp->variation_id][] = [
                    'id' => (int) $vgp->price_group_id,
                    'name' => $gName,
                    'price' => $rounded,
                ];
            }
        }

        $totalActiveProducts = (int) DB::table('products')
            ->where('business_id', $businessId)
            ->where('is_inactive', 0)
            ->count();

        $items = $rows->map(function ($row) use ($groupPricesMap, $retailOverrideMap) {
            $displayName = $row->is_dummy
                ? $row->raw_name
                : trim($row->raw_name . ' (' . $row->variation_name . ')');

            $imgUrl = ! empty($row->image)
                ? asset('/uploads/img/' . rawurlencode($row->image))
                : asset('/img/default.png');

            return [
                'variation_id' => (int) $row->variation_id,
                'product_id' => (int) $row->product_id,
                'name' => (string) $displayName,
                'sku' => (string) ($row->sub_sku ?: $row->sku),
                'category_id' => $row->category_id ? (int) $row->category_id : null,
                'category_name' => (string) ($row->category_name ?? ''),
                'brand_id' => $row->brand_id ? (int) $row->brand_id : null,
                'brand_name' => (string) ($row->brand_name ?? ''),
                'unit' => (string) ($row->unit ?? ''),
                'enable_stock' => (bool) $row->enable_stock,
                'stock' => round((float) $row->stock, 2),
                'alert_quantity' => round((float) ($row->alert_quantity ?? 0), 2),
                'generic_name' => (string) ($row->generic_name ?? ''),
                'purchase_price' => round((float) $row->purchase_price, 2),
                'selling_price' => round((float) ($retailOverrideMap[$row->variation_id] ?? $row->selling_price), 2),
                'group_prices' => $groupPricesMap[$row->variation_id] ?? [],
                'image_url' => $imgUrl,
                'updated_at' => (string) $row->synced_row_updated_at,
            ];
        })->values()->all();

        return response()->json([
            'is_delta' => $updatedAfter !== '',
            'total_products' => $totalActiveProducts,
            'count' => count($items),
            'synced_at' => Carbon::now($tz)->toIso8601String(),
            'items' => $items,
        ]);
    }

    /**
     * Customers sync endpoint for offline Drift SQLite cache.
     */
    public function customers(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        $business = Business::findOrFail($businessId);
        $tz = $business->time_zone ?: 'Asia/Dhaka';

        $query = Contact::where('business_id', $businessId)
            ->whereIn('type', ['customer', 'both'])
            ->where('contact_status', 'active');

        $updatedAfter = trim((string) $request->input('updated_after', ''));
        if ($updatedAfter !== '') {
            try {
                $query->where('updated_at', '>=', Carbon::parse($updatedAfter)->toDateTimeString());
            } catch (\Throwable $e) {
                // Ignore malformed timestamp
            }
        }

        $contacts = $query->select([
            'id',
            'name',
            'supplier_business_name',
            'contact_id',
            'mobile',
            'type',
            'customer_group_id',
            'balance',
            'updated_at',
        ])->orderBy('name', 'asc')->get();

        $dueMap = DB::table('transactions as t')
            ->leftJoin('transaction_payments as tp', 'tp.transaction_id', '=', 't.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->where('t.payment_status', '!=', 'paid')
            ->select(
                't.contact_id',
                DB::raw('SUM(t.final_total) - COALESCE(SUM(tp.amount), 0) as due')
            )
            ->groupBy('t.contact_id')
            ->pluck('due', 't.contact_id')
            ->toArray();

        $items = $contacts->map(function ($c) use ($dueMap) {
            return [
                'id' => (int) $c->id,
                'name' => (string) $c->name,
                'business_name' => (string) ($c->supplier_business_name ?? ''),
                'contact_code' => (string) ($c->contact_id ?? ''),
                'mobile' => (string) ($c->mobile ?? ''),
                'customer_group_id' => $c->customer_group_id ? (int) $c->customer_group_id : null,
                'balance' => round((float) ($c->balance ?? 0), 2),
                'total_due' => round(max(0.0, (float) ($dueMap[$c->id] ?? 0)), 2),
                'updated_at' => $c->updated_at ? $c->updated_at->toIso8601String() : null,
            ];
        })->values()->all();

        return response()->json([
            'is_delta' => $updatedAfter !== '',
            'count' => count($items),
            'synced_at' => Carbon::now($tz)->toIso8601String(),
            'items' => $items,
        ]);
    }
}

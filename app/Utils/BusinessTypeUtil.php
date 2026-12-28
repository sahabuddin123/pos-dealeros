<?php

namespace App\Utils;

use App\Business;
use App\Category;

class BusinessTypeUtil
{
    /**
     * Supported business types matching Mobile UI V4 & desktop multi-business config.
     */
    public static function types(): array
    {
        return [
            'agro_distributor' => [
                'label_bn' => 'কৃষি / পোল্ট্রি ডিস্ট্রিবিউটর',
                'label_en' => 'Agro / Poultry Distributor',
                'subtitle_bn' => 'মেয়াদ, ব্যাচ, প্যাক সাইজ, ডিলার প্রাইস',
                'subtitle_en' => 'Expiry, batch, pack size, dealer prices',
                'pos_emphasis' => 'fefo_batch',
            ],
            'computer_shop' => [
                'label_bn' => 'কম্পিউটার / ইলেকট্রনিক্স শপ',
                'label_en' => 'Computer / Electronics Shop',
                'subtitle_bn' => 'IMEI/সিরিয়াল, ওয়ারেন্টি, সার্ভিস',
                'subtitle_en' => 'IMEI/Serial, warranty, service',
                'pos_emphasis' => 'serial_picker',
            ],
            'electric_shop' => [
                'label_bn' => 'ইলেকট্রিক শপ',
                'label_en' => 'Electric Shop',
                'subtitle_bn' => 'ব্র্যান্ড, ওয়ারেন্টি, কোটেশন',
                'subtitle_en' => 'Brands, warranty, quotations',
                'pos_emphasis' => 'brand_warranty',
            ],
            'super_shop' => [
                'label_bn' => 'সুপার শপ / মুদি',
                'label_en' => 'Super Shop / Grocery',
                'subtitle_bn' => 'বারকোড, ওজন, দ্রুত বিল',
                'subtitle_en' => 'Barcode, weight, fast billing',
                'pos_emphasis' => 'barcode_first',
            ],
            'pharmacy' => [
                'label_bn' => 'ফার্মেসি',
                'label_en' => 'Pharmacy',
                'subtitle_bn' => 'মেয়াদ, ব্যাচ, জেনেরিক নাম',
                'subtitle_en' => 'Expiry, batch, generic name',
                'pos_emphasis' => 'fefo_generic',
            ],
            'restaurant' => [
                'label_bn' => 'রেস্টুরেন্ট',
                'label_en' => 'Restaurant',
                'subtitle_bn' => 'টেবিল, অর্ডার, কিচেন ও দ্রুত বিল',
                'subtitle_en' => 'Tables, kitchen, quick billing',
                'pos_emphasis' => 'table_view',
            ],
            'general' => [
                'label_bn' => 'সাধারণ ব্যবসা',
                'label_en' => 'General Business',
                'subtitle_bn' => 'সব ফিচার, নিজে সাজান',
                'subtitle_en' => 'All features, customize your own',
                'pos_emphasis' => 'standard',
            ],
        ];
    }

    public static function dropdown($isBn = true): array
    {
        $out = [];
        foreach (self::types() as $key => $info) {
            $out[$key] = ($isBn ? $info['label_bn'] : $info['label_en']) . ' — ' . ($isBn ? $info['subtitle_bn'] : $info['subtitle_en']);
        }

        return $out;
    }

    /**
     * Resolve effective business type for a business record.
     */
    public static function resolveType(?Business $business): string
    {
        if (! empty($business->business_type) && array_key_exists($business->business_type, self::types())) {
            return $business->business_type;
        }

        return ($business && (int) $business->id === 3) ? 'agro_distributor' : 'general';
    }

    /**
     * Build full catalog of reusable mobile home service tiles (core actions + live categories).
     */
    public static function tileCatalog(int $businessId): array
    {
        $categories = Category::where('business_id', $businessId)
            ->where('category_type', 'product')
            ->orderBy('name')
            ->get(['id', 'name']);

        $findCatId = function (array $needles) use ($categories) {
            foreach ($categories as $cat) {
                $lower = mb_strtolower($cat->name);
                foreach ($needles as $needle) {
                    if (str_contains($lower, mb_strtolower($needle))) {
                        return $cat->id;
                    }
                }
            }

            return null;
        };

        $catUrl = function (?int $id): string {
            return $id ? url('/products?category_id=' . $id) : url('/products');
        };

        $poultryId = $findCatId(['poultry', 'পোল্ট্রি']);
        $cattleId = $findCatId(['cattle', 'dairy', 'গবাদি']);
        $fishId = $findCatId(['fish', 'aqua', 'মাছ']);
        $cropId = $findCatId(['crop', 'pesticide', 'insect', 'ফসল', 'কীটনাশক']);

        $catalog = [
            'sell' => ['id' => 'sell', 'label_bn' => 'বিক্রয়', 'label_en' => 'POS Sell', 'icon' => 'cart', 'tint' => 'green', 'url' => url('/pos/create')],
            'purchase' => ['id' => 'purchase', 'label_bn' => 'ক্রয়', 'label_en' => 'Purchase', 'icon' => 'download', 'tint' => 'blue', 'url' => url('/purchases/create')],
            'poultry' => ['id' => 'poultry', 'label_bn' => 'পোল্ট্রি', 'label_en' => 'Poultry', 'icon' => 'poultry', 'tint' => 'amber', 'url' => $catUrl($poultryId)],
            'cattle' => ['id' => 'cattle', 'label_bn' => 'গবাদি', 'label_en' => 'Cattle', 'icon' => 'cattle', 'tint' => 'indigo', 'url' => $catUrl($cattleId)],
            'fish' => ['id' => 'fish', 'label_bn' => 'মাছ', 'label_en' => 'Fish', 'icon' => 'fish', 'tint' => 'cyan', 'url' => $catUrl($fishId)],
            'crop' => ['id' => 'crop', 'label_bn' => 'ফসল', 'label_en' => 'Crop', 'icon' => 'leaf', 'tint' => 'green', 'url' => $catUrl($cropId)],
            'customers' => ['id' => 'customers', 'label_bn' => 'ক্রেতা', 'label_en' => 'Customers', 'icon' => 'users', 'tint' => 'blue', 'url' => url('/contacts?type=customer')],
            'suppliers' => ['id' => 'suppliers', 'label_bn' => 'সরবরাহকারী', 'label_en' => 'Suppliers', 'icon' => 'truck', 'tint' => 'slate', 'url' => url('/contacts?type=supplier')],
            'reports' => ['id' => 'reports', 'label_bn' => 'রিপোর্ট', 'label_en' => 'Reports', 'icon' => 'chart', 'tint' => 'blue', 'url' => url('/mobile/reports')],
            'products' => ['id' => 'products', 'label_bn' => 'স্টক / পণ্য', 'label_en' => 'Products', 'icon' => 'box', 'tint' => 'blue', 'url' => url('/products')],
            'expiry' => ['id' => 'expiry', 'label_bn' => 'মেয়াদ', 'label_en' => 'Expiry', 'icon' => 'alert', 'tint' => 'red', 'url' => url('/reports/stock-expiry')],
            'service' => ['id' => 'service', 'label_bn' => 'সার্ভিস', 'label_en' => 'Service', 'icon' => 'wrench', 'tint' => 'indigo', 'url' => url('/mobile/service-jobs')],
            'warranty' => ['id' => 'warranty', 'label_bn' => 'ওয়ারেন্টি', 'label_en' => 'Warranty', 'icon' => 'shield', 'tint' => 'amber', 'url' => url('/mobile/warranty-claims')],
            'quotations' => ['id' => 'quotations', 'label_bn' => 'কোটেশন', 'label_en' => 'Quotations', 'icon' => 'file', 'tint' => 'blue', 'url' => url('/sells/quotations')],
            'expenses' => ['id' => 'expenses', 'label_bn' => 'খরচ', 'label_en' => 'Expenses', 'icon' => 'receipt', 'tint' => 'red', 'url' => url('/expenses/create')],
            'accounts' => ['id' => 'accounts', 'label_bn' => 'হিসাব', 'label_en' => 'Accounts', 'icon' => 'wallet', 'tint' => 'green', 'url' => url('/account/account')],
            'settings' => ['id' => 'settings', 'label_bn' => 'সেটিংস', 'label_en' => 'Settings', 'icon' => 'settings', 'tint' => 'slate', 'url' => url('/business/settings')],
        ];

        // Expose every business category as an addable tile too (never hard-coded)
        foreach ($categories as $cat) {
            $key = 'cat_' . $cat->id;
            $catalog[$key] = [
                'id' => $key,
                'label_bn' => $cat->name,
                'label_en' => $cat->name,
                'icon' => 'tag',
                'tint' => 'blue',
                'url' => url('/products?category_id=' . $cat->id),
            ];
        }

        return $catalog;
    }

    public static function defaultTileKeysForType(string $type): array
    {
        return match ($type) {
            'agro_distributor' => ['sell', 'purchase', 'poultry', 'cattle', 'fish', 'crop', 'customers', 'reports'],
            'computer_shop' => ['sell', 'service', 'warranty', 'products', 'customers', 'expenses', 'reports', 'settings'],
            'electric_shop' => ['sell', 'warranty', 'quotations', 'products', 'customers', 'expenses', 'reports', 'settings'],
            'super_shop' => ['sell', 'purchase', 'products', 'customers', 'suppliers', 'expenses', 'reports', 'accounts'],
            'pharmacy' => ['sell', 'expiry', 'purchase', 'products', 'customers', 'expenses', 'reports', 'settings'],
            'restaurant' => ['sell', 'products', 'purchase', 'expenses', 'customers', 'accounts', 'reports', 'settings'],
            default => ['sell', 'purchase', 'products', 'customers', 'suppliers', 'expenses', 'accounts', 'reports'],
        };
    }

    public static function resolveHomeTiles(?Business $business): array
    {
        if (! $business) {
            return [];
        }

        $type = self::resolveType($business);
        $catalog = self::tileCatalog((int) $business->id);

        $keys = ! empty($business->mobile_home_tiles) && is_array($business->mobile_home_tiles)
            ? $business->mobile_home_tiles
            : self::defaultTileKeysForType($type);

        $tiles = [];
        foreach ($keys as $k) {
            if (isset($catalog[$k])) {
                $tiles[] = $catalog[$k];
            }
        }

        if (empty($tiles)) {
            foreach (self::defaultTileKeysForType($type) as $k) {
                if (isset($catalog[$k])) {
                    $tiles[] = $catalog[$k];
                }
            }
        }

        return $tiles;
    }
}

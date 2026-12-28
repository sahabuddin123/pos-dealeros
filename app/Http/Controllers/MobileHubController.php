<?php

namespace App\Http\Controllers;

use App\Business;
use App\SellingPriceGroup;
use App\Transaction;
use App\Utils\BusinessTypeUtil;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\TransactionUtil;
use App\VariationGroupPrice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileHubController extends Controller
{
    protected $moduleUtil;

    protected $businessUtil;

    protected $transactionUtil;

    public function __construct(ModuleUtil $moduleUtil, BusinessUtil $businessUtil, TransactionUtil $transactionUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->businessUtil = $businessUtil;
        $this->transactionUtil = $transactionUtil;
    }

    /**
     * All Modules Menu Hub (Screen #21 in Mobile UI Design V4).
     */
    public function menu()
    {
        $user = auth()->user();
        $business_id = request()->session()->get('user.business_id');
        $business = Business::find($business_id);
        $enabled_modules = ! empty($business->enabled_modules) ? $business->enabled_modules : [];
        $is_bn = app()->getLocale() === 'bn';

        $is_admin = $this->businessUtil->is_admin($user, $business_id);

        $groups = [];

        // 1. Sell & POS Group
        $sell_items = [];
        if ($user->can('sell.create') && in_array('pos_sale', $enabled_modules)) {
            $sell_items[] = ['label' => $is_bn ? 'POS বিক্রয় কাউন্টার' : 'POS Counter', 'sub' => $is_bn ? 'দ্রুত বিল ও বারকোড স্ক্যান' : 'Fast billing counter', 'icon' => 'cart', 'tint' => 'green', 'url' => action([SellPosController::class, 'create'])];
        }
        if ($user->can('sell.view') || $user->can('direct_sell.view') || $user->can('view_own_sell_only')) {
            $sell_items[] = ['label' => $is_bn ? 'সকল বিক্রয়' : 'All Sales', 'sub' => $is_bn ? 'ইনভয়েস তালিকা ও পেমেন্ট' : 'Invoices & payments', 'icon' => 'receipt', 'tint' => 'blue', 'url' => action([SellController::class, 'index'])];
        }
        if (($user->can('sell.create') || $user->can('direct_sell.access')) && in_array('add_sale', $enabled_modules)) {
            $sell_items[] = ['label' => $is_bn ? 'নতুন বিক্রয় (বিস্তারিত)' : 'Add Sale', 'sub' => $is_bn ? 'ডিলার ও বাকি ইনভয়েস' : 'Dealer & credit invoice', 'icon' => 'file', 'tint' => 'blue', 'url' => action([SellController::class, 'create'])];
        }
        if ($user->can('draft.view_all') || $user->can('draft.view_own')) {
            $sell_items[] = ['label' => $is_bn ? 'ড্রাফট বিক্রয়' : 'Drafts', 'sub' => $is_bn ? 'অসম্পূর্ণ বিলসমূহ' : 'Saved draft bills', 'icon' => 'file', 'tint' => 'slate', 'url' => url('/sells/drafts')];
        }
        if ($user->can('quotation.view_all') || $user->can('quotation.view_own')) {
            $sell_items[] = ['label' => $is_bn ? 'কোটেশন' : 'Quotations', 'sub' => $is_bn ? 'মূল্য প্রস্তাব তালিকা' : 'Price quotes', 'icon' => 'file', 'tint' => 'indigo', 'url' => url('/sells/quotations')];
        }
        if ($user->can('access_sell_return') || $user->can('access_own_sell_return')) {
            $sell_items[] = ['label' => $is_bn ? 'বিক্রয় রিটার্ন' : 'Sell Return', 'sub' => $is_bn ? 'পণ্য ফেরত ও সমন্বয়' : 'Customer returns', 'icon' => 'rotate', 'tint' => 'red', 'url' => url('/sell-return')];
        }
        if ($user->can('discount.access')) {
            $sell_items[] = ['label' => $is_bn ? 'ডিসকাউন্ট' : 'Discounts', 'sub' => $is_bn ? 'অফার ও ছাড় নিয়ম' : 'Discount rules', 'icon' => 'tag', 'tint' => 'amber', 'url' => url('/discount')];
        }
        if ($user->can('access_shipping') || $user->can('access_own_shipping')) {
            $sell_items[] = ['label' => $is_bn ? 'শিপমেন্ট' : 'Shipments', 'sub' => $is_bn ? 'ডেলিভারি ট্র্যাকিং' : 'Delivery tracking', 'icon' => 'truck', 'tint' => 'cyan', 'url' => url('/shipments')];
        }
        if (in_array('subscription', $enabled_modules)) {
            $sell_items[] = ['label' => $is_bn ? 'সাবস্ক্রিপশন বিল' : 'Subscriptions', 'sub' => $is_bn ? 'নিয়মিত সরবরাহ' : 'Recurring invoices', 'icon' => 'rotate', 'tint' => 'blue', 'url' => url('/sells/subscriptions')];
        }
        if (! empty($sell_items)) {
            $groups[] = ['title' => $is_bn ? 'বিক্রয় ও POS' : 'Sales & POS', 'items' => $sell_items];
        }

        // 2. Products Group
        $prod_items = [];
        if ($user->can('product.view')) {
            $prod_items[] = ['label' => $is_bn ? 'পণ্যের তালিকা' : 'Products List', 'sub' => $is_bn ? 'স্টক, দাম ও মেয়াদ দেখুন' : 'View products & stock', 'icon' => 'box', 'tint' => 'blue', 'url' => action([ProductController::class, 'index'])];
        }
        if ($user->can('product.create')) {
            $prod_items[] = ['label' => $is_bn ? 'নতুন পণ্য যোগ' : 'Add Product', 'sub' => $is_bn ? 'জেনেরিক, ডোজ ও প্যাকসহ' : 'Add SKU / agro item', 'icon' => 'box', 'tint' => 'green', 'url' => action([ProductController::class, 'create'])];
            $prod_items[] = ['label' => $is_bn ? 'মূল্য আপডেট' : 'Update Price', 'sub' => $is_bn ? 'এক্সেল থেকে দাম বদলান' : 'Bulk price update', 'icon' => 'tag', 'tint' => 'amber', 'url' => url('/update-product-price')];
            $prod_items[] = ['label' => $is_bn ? 'লেবেল / বারকোড প্রিন্ট' : 'Print Labels', 'sub' => $is_bn ? 'শিট ২০/৩০/৪০ ও রোল প্রিন্টার' : 'Barcode label sheets', 'icon' => 'file', 'tint' => 'slate', 'url' => url('/labels/show')];
            $prod_items[] = ['label' => $is_bn ? 'পণ্য ইম্পোর্ট (Excel)' : 'Import Products', 'sub' => $is_bn ? 'CSV/Excel আপলোড' : 'Bulk import products', 'icon' => 'download', 'tint' => 'blue', 'url' => url('/import-products')];
        }
        if ($user->can('unit.view')) {
            $prod_items[] = ['label' => $is_bn ? 'ইউনিট ও প্যাক কনভার্সন' : 'Units', 'sub' => $is_bn ? 'পিস, বস্তা, কার্টন' : 'Units & conversions', 'icon' => 'grid', 'tint' => 'indigo', 'url' => url('/units')];
        }
        if ($user->can('category.view')) {
            $prod_items[] = ['label' => $is_bn ? 'ক্যাটাগরি' : 'Categories', 'sub' => $is_bn ? 'ব্যবসার শ্রেণিবিভাগ' : 'Product categories', 'icon' => 'tag', 'tint' => 'green', 'url' => url('/taxonomies?type=product')];
        }
        if ($user->can('brand.view')) {
            $prod_items[] = ['label' => $is_bn ? 'ব্র্যান্ড / কোম্পানি' : 'Brands', 'sub' => $is_bn ? 'উৎপাদক ও কোম্পানি' : 'Brands & manufacturers', 'icon' => 'shield', 'tint' => 'blue', 'url' => url('/brands')];
        }
        if ($user->can('product.view') && session('business.common_settings.enable_product_warranty')) {
            $prod_items[] = ['label' => $is_bn ? 'ওয়ারেন্টি' : 'Warranties', 'sub' => $is_bn ? 'ওয়ারেন্টি শর্তাবলী' : 'Warranty terms', 'icon' => 'shield', 'tint' => 'amber', 'url' => url('/warranties')];
        }
        if ($user->can('selling_price_group.view')) {
            $prod_items[] = ['label' => $is_bn ? 'মূল্য গ্রুপ (Dealer/Wholesale/Retail)' : 'Selling Price Groups', 'sub' => $is_bn ? 'স্তরভিত্তিক দাম' : 'Price tiers', 'icon' => 'tag', 'tint' => 'indigo', 'url' => url('/selling-price-group')];
        }
        if (! empty($prod_items)) {
            $groups[] = ['title' => $is_bn ? 'পণ্য ও ইনভেন্টরি' : 'Products & Catalog', 'items' => $prod_items];
        }

        // 3. Purchase & Stock Group
        $stock_items = [];
        if (($user->can('purchase.view') || $user->can('view_own_purchase')) && in_array('purchases', $enabled_modules)) {
            $stock_items[] = ['label' => $is_bn ? 'ক্রয় তালিকা' : 'Purchases', 'sub' => $is_bn ? 'সব সরবরাহকারী ক্রয়' : 'Purchase list', 'icon' => 'download', 'tint' => 'blue', 'url' => url('/purchases')];
        }
        if ($user->can('purchase.create') && in_array('purchases', $enabled_modules)) {
            $stock_items[] = ['label' => $is_bn ? 'নতুন ক্রয় (ব্যাচ ও মেয়াদসহ)' : 'Add Purchase', 'sub' => $is_bn ? 'লট নম্বর ও এক্সপায়ারি এন্ট্রি' : 'Batch & expiry entry', 'icon' => 'download', 'tint' => 'green', 'url' => url('/purchases/create')];
            $stock_items[] = ['label' => $is_bn ? 'ক্রয় রিটার্ন' : 'Purchase Return', 'sub' => $is_bn ? 'সরবরাহকারী ফেরত' : 'Supplier returns', 'icon' => 'rotate', 'tint' => 'red', 'url' => url('/purchase-return')];
        }
        if ($user->can('stock_transfer.view') && in_array('stock_transfers', $enabled_modules)) {
            $stock_items[] = ['label' => $is_bn ? 'স্টক ট্রান্সফার' : 'Stock Transfers', 'sub' => $is_bn ? 'এক শাখা থেকে অন্য শাখা' : 'Between locations', 'icon' => 'truck', 'tint' => 'cyan', 'url' => url('/stock-transfers')];
        }
        if ($user->can('stock_adjustment.view') && in_array('stock_adjustment', $enabled_modules)) {
            $stock_items[] = ['label' => $is_bn ? 'স্টক সমন্বয়' : 'Stock Adjustments', 'sub' => $is_bn ? 'ক্ষতি, নষ্ট বা গণনা মিল' : 'Damage & audit', 'icon' => 'wrench', 'tint' => 'amber', 'url' => url('/stock-adjustments')];
        }
        if (! empty($stock_items)) {
            $groups[] = ['title' => $is_bn ? 'ক্রয় ও স্টক ব্যবস্থাপনা' : 'Purchases & Stock', 'items' => $stock_items];
        }

        // 4. Contacts & Baki Group
        $contact_items = [];
        if ($user->can('customer.view') || $user->can('customer.view_own')) {
            $contact_items[] = ['label' => $is_bn ? 'ক্রেতা ও বাকি / লেজার' : 'Customers & Baki', 'sub' => $is_bn ? 'বাকি আদায় ও রিমাইন্ডার' : 'Ledger & reminders', 'icon' => 'users', 'tint' => 'blue', 'url' => url('/contacts?type=customer')];
        }
        if ($user->can('supplier.view') || $user->can('supplier.view_own')) {
            $contact_items[] = ['label' => $is_bn ? 'সরবরাহকারী ও কোম্পানি ম্যাপিং' : 'Suppliers & Brands', 'sub' => $is_bn ? 'দেনা, ব্র্যান্ড ও ক্রয় ইতিহাস' : 'Company purchase history', 'icon' => 'truck', 'tint' => 'indigo', 'url' => url('/contacts?type=supplier')];
        }
        if ($user->can('customer.create') || $user->can('supplier.create')) {
            $contact_items[] = ['label' => $is_bn ? 'কাস্টমার গ্রুপ' : 'Customer Groups', 'sub' => $is_bn ? 'ডিলার, পাইকারি, খুচরা গ্রুপ' : 'Price tier groups', 'icon' => 'users', 'tint' => 'slate', 'url' => url('/customer-group')];
            $contact_items[] = ['label' => $is_bn ? 'কন্টাক্ট ইম্পোর্ট (Excel)' : 'Import Contacts', 'sub' => $is_bn ? 'Excel থেকে আমদানি' : 'Bulk Excel import', 'icon' => 'download', 'tint' => 'green', 'url' => url('/contacts/import')];
        }
        if (! empty($contact_items)) {
            $groups[] = ['title' => $is_bn ? 'ক্রেতা, সরবরাহকারী ও বাকি' : 'Contacts & Baki', 'items' => $contact_items];
        }

        // 5. Accounts, Expenses & Reports Group
        $fin_items = [];
        if ($user->can('account.access') && in_array('account', $enabled_modules)) {
            $fin_items[] = ['label' => $is_bn ? 'অ্যাকাউন্টস (ক্যাশ / ব্যাংক / বিকাশ / নগদ)' : 'Accounts & Cash Book', 'sub' => $is_bn ? 'ব্যালেন্স ও ফান্ড ট্রান্সফার' : 'Cash, Bank, bKash, Nagad', 'icon' => 'wallet', 'tint' => 'green', 'url' => url('/account/account')];
            $fin_items[] = ['label' => $is_bn ? 'ক্যাশ ফ্লো ও ট্রায়াল ব্যালেন্স' : 'Cash Flow & Statements', 'sub' => $is_bn ? 'নগদ প্রবাহ হিসাব' : 'Cash flow statement', 'icon' => 'chart', 'tint' => 'blue', 'url' => url('/account/cash-flow')];
        }
        if ($user->can('expense.access') && in_array('expenses', $enabled_modules)) {
            $fin_items[] = ['label' => $is_bn ? 'খরচসমূহ' : 'Expenses', 'sub' => $is_bn ? 'দৈনিক খরচ ও তালিকা' : 'All business expenses', 'icon' => 'receipt', 'tint' => 'red', 'url' => url('/expenses')];
            $fin_items[] = ['label' => $is_bn ? 'নতুন খরচ যোগ' : 'Add Expense', 'sub' => $is_bn ? 'ভাড়া, বেতন, পরিবহন' : 'Record new expense', 'icon' => 'receipt', 'tint' => 'amber', 'url' => url('/expenses/create')];
        }
        $fin_items[] = ['label' => $is_bn ? 'অ্যানালিটিক্স ও মাসিক টার্গেট' : 'Analytics & Targets', 'sub' => $is_bn ? 'সাপ্তাহিক, মাসিক, পেমেন্ট ও রিঅর্ডার' : 'Charts, target & payment breakdown', 'icon' => 'chart', 'tint' => 'indigo', 'url' => route('mobile.analytics')];
        $fin_items[] = ['label' => $is_bn ? 'সব ২০টি রিপোর্ট' : 'All 20 Reports', 'sub' => $is_bn ? 'লাভ-ক্ষতি, স্টক, বাকি ও মেয়াদ রিপোর্ট' : 'Complete business reports', 'icon' => 'chart', 'tint' => 'blue', 'url' => route('mobile.reports')];
        $groups[] = ['title' => $is_bn ? 'হিসাব, খরচ ও রিপোর্ট' : 'Accounts, Expenses & Reports', 'items' => $fin_items];

        // 5.5 Service, Warranty & Offline Tools Group
        $ops_items = [
            ['label' => $is_bn ? 'দাম যাচাই (রেজিস্টার ছাড়া)' : 'Price Check Mode', 'sub' => $is_bn ? 'রিসেলার, পাইকারি ও খুচরা দাম দেখুন' : 'Instant Dealer/Wholesale/Retail price', 'icon' => 'search', 'tint' => 'blue', 'url' => route('mobile.price-check')],
            ['label' => $is_bn ? 'অফলাইন সিঙ্ক কিউ' : 'Offline Sync Queue', 'sub' => $is_bn ? 'পেন্ডিং বিল ও লোকাল ডেটা সিঙ্ক' : 'Pending queue & catalog sync', 'icon' => 'refresh', 'tint' => 'green', 'url' => route('mobile.sync')],
            ['label' => $is_bn ? 'নোটিফিকেশন ও সতর্কতা' : 'Notifications & Alerts', 'sub' => $is_bn ? 'কম স্টক, মেয়াদ শেষ ও নোটিশ' : 'Stock, expiry & system alerts', 'icon' => 'bell', 'tint' => 'amber', 'url' => route('mobile.notifications')],
            ['label' => $is_bn ? 'সার্ভিস জব কার্ড' : 'Service Job Cards', 'sub' => $is_bn ? 'মেরামত, সিরিয়াল/IMEI ও ডেলিভারি' : 'Repair & service tickets', 'icon' => 'wrench', 'tint' => 'indigo', 'url' => route('mobile.service-jobs')],
            ['label' => $is_bn ? 'ওয়ারেন্টি ক্লেইম' : 'Warranty Claims', 'sub' => $is_bn ? 'সিরিয়াল ও ওয়ারেন্টি নিষ্পত্তি' : 'Track & resolve claims', 'icon' => 'shield', 'tint' => 'cyan', 'url' => route('mobile.warranty-claims')],
        ];
        $groups[] = ['title' => $is_bn ? 'সার্ভিস, ওয়ারেন্টি ও অফলাইন' : 'Service, Warranty & Offline', 'items' => $ops_items];

        // 6. Settings, Templates & Users Group
        $set_items = [];
        if ($user->can('send_notifications')) {
            $set_items[] = ['label' => $is_bn ? 'নোটিফিকেশন টেমপ্লেট' : 'Notification Templates', 'sub' => $is_bn ? 'SMS, WhatsApp ও বাকি রিমাইন্ডার' : 'SMS / WhatsApp templates', 'icon' => 'file', 'tint' => 'blue', 'url' => url('/notification-templates')];
        }
        if ($user->can('business_settings.access')) {
            $set_items[] = ['label' => $is_bn ? 'ব্যবসার সেটিংস ও ধরন' : 'Business Settings & Type', 'sub' => $is_bn ? 'ব্যবসার ধরন, ক্যাপচা, ট্যাক্স ও পেমেন্ট' : 'Trade template & core config', 'icon' => 'settings', 'tint' => 'indigo', 'url' => url('/business/settings')];
            $set_items[] = ['label' => $is_bn ? 'ব্যবসার লোকেশন' : 'Business Locations', 'sub' => $is_bn ? 'শাখা ও রিসিপ্ট সেটআপ' : 'Stores & branches', 'icon' => 'settings', 'tint' => 'slate', 'url' => url('/business-location')];
            $set_items[] = ['label' => $is_bn ? 'বারকোড, প্রিন্টার ও ইনভয়েস' : 'Invoice & Print Settings', 'sub' => $is_bn ? 'ইনভয়েস স্কিম, লেবেল ও প্রিন্টার' : 'Schemes, barcodes, printers', 'icon' => 'settings', 'tint' => 'cyan', 'url' => url('/invoice-schemes')];
            $set_items[] = ['label' => $is_bn ? 'ট্যাক্স রেট' : 'Tax Rates', 'sub' => $is_bn ? 'VAT ও ট্যাক্স কনফিগারেশন' : 'Manage taxes', 'icon' => 'settings', 'tint' => 'amber', 'url' => url('/tax-rates')];
        }
        if ($user->can('user.view') || $user->can('roles.view')) {
            $set_items[] = ['label' => $is_bn ? 'ব্যবহারকারী ও রোল' : 'Users & Roles', 'sub' => $is_bn ? 'স্টাফ, ক্যাশিয়ার ও পারমিশন' : 'Staff access & roles', 'icon' => 'users', 'tint' => 'green', 'url' => url('/users')];
        }
        $set_items[] = ['label' => $is_bn ? 'ক্যাশ রেজিস্টার' : 'Cash Register', 'sub' => $is_bn ? 'রেজিস্টার খুলুন বা সারাংশ দেখুন' : 'Open / inspect register', 'icon' => 'wallet', 'tint' => 'green', 'url' => url('/cash-register/create')];
        $set_items[] = ['label' => $is_bn ? 'প্রোফাইল, থিম ও ভাষা' : 'Profile, Theme & Language', 'sub' => $is_bn ? 'ডার্ক মোড, বাংলা/English ও PIN লক' : 'Appearance, language & PIN lock', 'icon' => 'user', 'tint' => 'blue', 'url' => route('mobile.profile')];
        $set_items[] = ['label' => $is_bn ? 'অ্যাপ PIN লক ও সিকিউরিটি' : 'App PIN Lock & Security', 'sub' => $is_bn ? '৪-ডিজিট পিন ও বায়োমেট্রিক লক' : '4-digit lock & device biometric', 'icon' => 'lock', 'tint' => 'red', 'url' => route('mobile.security-lock')];
        if ($user->can('business_settings.access')) {
            $set_items[] = ['label' => $is_bn ? 'শপ সেটআপ উইজার্ড' : 'Store Setup Wizard', 'sub' => $is_bn ? '৪ ধাপে দ্রুত দোকান সেটআপ' : '4-step guided setup', 'icon' => 'settings', 'tint' => 'green', 'url' => route('mobile.setup-wizard')];
        }
        if ($is_admin && $user->can('backup')) {
            $set_items[] = ['label' => $is_bn ? 'ব্যাকআপ' : 'Backup', 'sub' => $is_bn ? 'ডেটাবেস ব্যাকআপ ও ডাউনলোড' : 'System backups', 'icon' => 'download', 'tint' => 'slate', 'url' => url('/backup')];
        }
        $groups[] = ['title' => $is_bn ? 'সেটিংস, টেমপ্লেট ও ব্যবহারকারী' : 'Settings, Templates & Users', 'items' => $set_items];

        $business_type_label = BusinessTypeUtil::types()[BusinessTypeUtil::resolveType($business)][$is_bn ? 'label_bn' : 'label_en'] ?? '';

        return view('mobile.menu', compact('groups', 'business', 'business_type_label', 'is_bn'));
    }

    /**
     * All 20 Reports Card Hub (Screen #49 in Mobile UI Design V4).
     */
    public function reports()
    {
        $user = auth()->user();
        $is_bn = app()->getLocale() === 'bn';

        $all_reports = [
            ['title' => $is_bn ? 'লাভ-ক্ষতি রিপোর্ট' : 'Profit / Loss Report', 'sub' => $is_bn ? 'মোট বিক্রয়, COGS, খরচ ও নিট লাভ' : 'Net profit & margin analysis', 'icon' => 'chart', 'tint' => 'green', 'url' => url('/reports/profit-loss'), 'perm' => 'profit_loss_report.view'],
            ['title' => $is_bn ? 'ক্রয়-বিক্রয় রিপোর্ট' : 'Purchase & Sale', 'sub' => $is_bn ? 'মোট ক্রয় বনাম মোট বিক্রয়' : 'Purchase vs sale summary', 'icon' => 'cart', 'tint' => 'blue', 'url' => url('/reports/purchase-sell'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'স্টক রিপোর্ট' : 'Stock Report', 'sub' => $is_bn ? 'পণ্যভিত্তিক স্টক ও স্টক মূল্য' : 'Current inventory & stock value', 'icon' => 'box', 'tint' => 'indigo', 'url' => url('/reports/stock-report'), 'perm' => 'stock_report.view'],
            ['title' => $is_bn ? 'মেয়াদ শেষের রিপোর্ট (Expiry)' : 'Stock Expiry Report', 'sub' => $is_bn ? 'মেয়াদোত্তীর্ণ ও আসন্ন মেয়াদের পণ্য' : 'Batches expiring soon', 'icon' => 'alert', 'tint' => 'red', 'url' => url('/reports/stock-expiry'), 'perm' => 'stock_report.view'],
            ['title' => $is_bn ? 'লট / ব্যাচ রিপোর্ট' : 'Lot / Batch Report', 'sub' => $is_bn ? 'ব্যাচভিত্তিক ক্রয় ও বিক্রয় হিসাব' : 'Batch stock & expiry tracking', 'icon' => 'tag', 'tint' => 'amber', 'url' => url('/reports/lot-report'), 'perm' => 'stock_report.view'],
            ['title' => $is_bn ? 'বাকি বয়স রিপোর্ট (Aging)' : 'Payment Aging Report', 'sub' => $is_bn ? '৩০ / ৬০ / ৯০+ দিনের বকেয়া বিশ্লেষণ' : 'Due aging breakdown', 'icon' => 'wallet', 'tint' => 'red', 'url' => url('/reports/payment-by-age-report'), 'perm' => 'contacts_report.view'],
            ['title' => $is_bn ? 'ক্রেতা ও সরবরাহকারী রিপোর্ট' : 'Customer & Supplier Report', 'sub' => $is_bn ? 'পার্টিভিত্তিক মোট ক্রয়-বিক্রয় ও বাকি' : 'Due & transaction totals', 'icon' => 'users', 'tint' => 'blue', 'url' => url('/reports/customer-supplier'), 'perm' => 'contacts_report.view'],
            ['title' => $is_bn ? 'কাস্টমার গ্রুপ রিপোর্ট' : 'Customer Group Report', 'sub' => $is_bn ? 'Dealer / Wholesale / Retail বিক্রয়' : 'Sales by price group', 'icon' => 'users', 'tint' => 'indigo', 'url' => url('/reports/customer-group'), 'perm' => 'contacts_report.view'],
            ['title' => $is_bn ? 'স্টক সমন্বয় রিপোর্ট' : 'Stock Adjustment Report', 'sub' => $is_bn ? 'ক্ষতি ও গণনা সমন্বয় হিসাব' : 'Stock losses & recoveries', 'icon' => 'wrench', 'tint' => 'amber', 'url' => url('/reports/stock-adjustment-report'), 'perm' => 'stock_report.view'],
            ['title' => $is_bn ? 'ট্রেন্ডিং পণ্য রিপোর্ট' : 'Trending Products', 'sub' => $is_bn ? 'সবচেয়ে বেশি বিক্রিত পণ্য' : 'Top selling SKUs', 'icon' => 'chart', 'tint' => 'green', 'url' => url('/reports/trending-products'), 'perm' => 'trending_product_report.view'],
            ['title' => $is_bn ? 'আইটেম রিপোর্ট' : 'Items Report', 'sub' => $is_bn ? 'প্রতিটি পণ্যের ক্রয়-বিক্রয় তালিকা' : 'Item purchase & sale lines', 'icon' => 'box', 'tint' => 'cyan', 'url' => url('/reports/items-report'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'পণ্য ক্রয় রিপোর্ট' : 'Product Purchase Report', 'sub' => $is_bn ? 'কোন পণ্য কত কেনা হয়েছে' : 'Product purchase history', 'icon' => 'download', 'tint' => 'blue', 'url' => url('/reports/product-purchase-report'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'পণ্য বিক্রয় রিপোর্ট' : 'Product Sell Report', 'sub' => $is_bn ? 'কোন পণ্য কত বিক্রি ও লাভ হয়েছে' : 'Product sales breakdown', 'icon' => 'cart', 'tint' => 'green', 'url' => url('/reports/product-sell-report'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'ক্রয় পেমেন্ট রিপোর্ট' : 'Purchase Payment Report', 'sub' => $is_bn ? 'সরবরাহকারীকে পরিশোধের হিসাব' : 'Payments made to suppliers', 'icon' => 'receipt', 'tint' => 'slate', 'url' => url('/reports/purchase-payment-report'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'বিক্রয় পেমেন্ট রিপোর্ট' : 'Sell Payment Report', 'sub' => $is_bn ? 'নগদ, বিকাশ ও ব্যাংক আদায়' : 'Customer collections', 'icon' => 'wallet', 'tint' => 'green', 'url' => url('/reports/sell-payment-report'), 'perm' => 'purchase_n_sell_report.view'],
            ['title' => $is_bn ? 'খরচ রিপোর্ট' : 'Expense Report', 'sub' => $is_bn ? 'খাতভিত্তিক মাসিক খরচ' : 'Expenses by category', 'icon' => 'receipt', 'tint' => 'red', 'url' => url('/reports/expense-report'), 'perm' => 'expense_report.view'],
            ['title' => $is_bn ? 'ট্যাক্স রিপোর্ট' : 'Tax Report', 'sub' => $is_bn ? 'ইনপুট ও আউটপুট VAT/Tax' : 'Tax collected & paid', 'icon' => 'file', 'tint' => 'amber', 'url' => url('/reports/tax-report'), 'perm' => 'tax_report.view'],
            ['title' => $is_bn ? 'রেজিস্টার রিপোর্ট' : 'Register Report', 'sub' => $is_bn ? 'ক্যাশিয়ার ও শিফটভিত্তিক হিসাব' : 'Cash register shifts', 'icon' => 'wallet', 'tint' => 'blue', 'url' => url('/reports/register-report'), 'perm' => 'register_report.view'],
            ['title' => $is_bn ? 'বিক্রয় প্রতিনিধি রিপোর্ট' : 'Sales Representative', 'sub' => $is_bn ? 'কর্মীভিত্তিক বিক্রয় ও কমিশন' : 'Staff sales & commission', 'icon' => 'users', 'tint' => 'indigo', 'url' => url('/reports/sales-representative-report'), 'perm' => 'sales_representative.view'],
            ['title' => $is_bn ? 'পেমেন্ট অ্যাকাউন্ট রিপোর্ট' : 'Payment Account Report', 'sub' => $is_bn ? 'অ্যাকাউন্টে যুক্ত ও অযুক্ত পেমেন্ট' : 'Account payment reconciliation', 'icon' => 'wallet', 'tint' => 'cyan', 'url' => url('/account/payment-account-report'), 'perm' => 'account.access'],
        ];

        $reports = array_values(array_filter($all_reports, function ($r) use ($user) {
            return empty($r['perm']) || $user->can($r['perm']);
        }));

        return view('mobile.reports', compact('reports', 'is_bn'));
    }

    /**
     * Save configurable Home service tiles & Business Type template.
     */
    public function saveHomeTiles(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');
        $user = auth()->user();

        if (! $this->businessUtil->is_admin($user, $business_id) && ! $user->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business = Business::findOrFail($business_id);
        $catalog = BusinessTypeUtil::tileCatalog((int) $business_id);

        if ($request->filled('business_type') && array_key_exists($request->input('business_type'), BusinessTypeUtil::types())) {
            $business->business_type = $request->input('business_type');
        }

        $tiles_input = $request->input('tiles');
        if ($request->boolean('reset_default')) {
            $business->mobile_home_tiles = BusinessTypeUtil::defaultTileKeysForType(BusinessTypeUtil::resolveType($business));
        } elseif (is_array($tiles_input)) {
            $valid = [];
            foreach ($tiles_input as $key) {
                if (isset($catalog[$key]) && ! in_array($key, $valid)) {
                    $valid[] = $key;
                }
            }
            $business->mobile_home_tiles = array_slice($valid, 0, 12);
        }

        $business->save();
        $request->session()->put('business', $business);

        return response()->json([
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'হোম টাইলস সংরক্ষণ করা হয়েছে।' : 'Home tiles updated.',
            'business_type' => BusinessTypeUtil::resolveType($business),
            'tiles' => BusinessTypeUtil::resolveHomeTiles($business),
        ]);
    }

    /**
     * Standalone Mobile Price Check screen (works without an open cash register, PDF Screen #55).
     */
    public function priceCheck(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $is_bn = app()->getLocale() === 'bn';
        $products = $this->queryPriceCheckProducts($business_id, (string) $request->get('q', ''));

        return view('mobile.price_check', compact('products', 'is_bn'));
    }

    public function priceCheckSearch(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $is_bn = app()->getLocale() === 'bn';
        $products = $this->queryPriceCheckProducts($business_id, (string) $request->get('q', ''));

        $html = '';
        foreach ($products as $item) {
            $html .= view('mobile.partials.price_check_card', ['item' => $item, 'is_bn' => $is_bn])->render();
        }

        return response()->json([
            'count' => count($products),
            'html' => $html,
        ]);
    }

    private function queryPriceCheckProducts(int $business_id, string $q = ''): array
    {
        $price_groups = SellingPriceGroup::where('business_id', $business_id)
            ->active()
            ->pluck('name', 'id')
            ->toArray();

        $query = DB::table('products as p')
            ->join('variations as v', 'v.product_id', '=', 'p.id')
            ->leftJoin('brands as b', 'p.brand_id', '=', 'b.id')
            ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'v.id')
            ->where('p.business_id', $business_id)
            ->where('p.is_inactive', 0)
            ->whereNull('v.deleted_at');

        $term = trim($q);
        if ($term !== '') {
            $like = '%' . $term . '%';
            $query->where(function ($w) use ($like) {
                $w->where('p.name', 'like', $like)
                    ->orWhere('p.sku', 'like', $like)
                    ->orWhere('p.generic_name', 'like', $like)
                    ->orWhere('v.sub_sku', 'like', $like);
            });
        }

        $rows = $query->select(
            'p.id as product_id',
            'p.name',
            'p.sku',
            'p.generic_name',
            'p.alert_quantity',
            'b.name as brand_name',
            'u.short_name as unit_name',
            'v.id as variation_id',
            'v.name as variation_name',
            'v.sell_price_inc_tax',
            DB::raw('COALESCE(SUM(vld.qty_available), 0) as total_stock')
        )
            ->groupBy('p.id', 'p.name', 'p.sku', 'p.generic_name', 'p.alert_quantity', 'b.name', 'u.short_name', 'v.id', 'v.name', 'v.sell_price_inc_tax')
            ->orderBy('p.name')
            ->limit(20)
            ->get();

        $variation_ids = $rows->pluck('variation_id')->unique()->toArray();
        $group_prices_map = [];
        $retail_override_map = [];
        if (! empty($variation_ids) && ! empty($price_groups)) {
            $vgp_rows = VariationGroupPrice::whereIn('variation_id', $variation_ids)
                ->whereIn('price_group_id', array_keys($price_groups))
                ->get();
            foreach ($vgp_rows as $vgp) {
                $gName = (string) ($price_groups[$vgp->price_group_id] ?? '');
                $calc = $vgp->price_type === 'percentage'
                    ? (float) ($rows->firstWhere('variation_id', $vgp->variation_id)->sell_price_inc_tax ?? 0) * ((float) $vgp->price_inc_tax / 100)
                    : (float) $vgp->price_inc_tax;
                $rounded = round($calc, 2);
                $gLower = mb_strtolower(trim($gName));
                if ($gLower === 'retail' || $gLower === 'retail price' || trim($gName) === 'খুচরা') {
                    if ($rounded > 0) {
                        $retail_override_map[$vgp->variation_id] = $rounded;
                    }
                    continue;
                }
                $group_prices_map[$vgp->variation_id][] = [
                    'name' => $gName,
                    'price' => $rounded,
                ];
            }
        }

        $out = [];
        foreach ($rows as $row) {
            $full_name = $row->name . ($row->variation_name && $row->variation_name !== 'DUMMY' ? ' (' . $row->variation_name . ')' : '');
            $out[] = [
                'product_id' => $row->product_id,
                'name' => $full_name,
                'sku' => $row->sku,
                'generic_name' => $row->generic_name,
                'brand' => $row->brand_name ?? '',
                'unit' => $row->unit_name ?? '',
                'alert_qty' => (float) ($row->alert_quantity ?? 0),
                'stock' => (float) $row->total_stock,
                'retail_price' => (float) ($retail_override_map[$row->variation_id] ?? $row->sell_price_inc_tax),
                'group_prices' => $group_prices_map[$row->variation_id] ?? [],
            ];
        }

        return $out;
    }

    /**
     * Offline Sync Queue page (PDF Screen #47).
     */
    public function sync()
    {
        $is_bn = app()->getLocale() === 'bn';

        return view('mobile.sync', compact('is_bn'));
    }

    /**
     * Unified Notifications & Expiry/Stock Alerts inbox (PDF Screen #43, #180).
     */
    public function notifications()
    {
        $user = auth()->user();
        $business_id = (int) request()->session()->get('user.business_id');
        $is_bn = app()->getLocale() === 'bn';

        $db_notifications = $user->notifications()->latest()->limit(30)->get();
        $unread_count = $user->unreadNotifications()->count();

        $low_stock_items = DB::table('products as p')
            ->join('variations as v', 'v.product_id', '=', 'p.id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'v.id')
            ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
            ->where('p.business_id', $business_id)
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
            ->havingRaw('COALESCE(SUM(vld.qty_available), 0) <= COALESCE(p.alert_quantity, 0)')
            ->orderBy('qty_available', 'asc')
            ->limit(25)
            ->get();

        $cutoff = Carbon::today()->addDays(30)->format('Y-m-d');
        $expiring_items = DB::table('purchase_lines as pl')
            ->join('transactions as t', 'pl.transaction_id', '=', 't.id')
            ->join('products as p', 'pl.product_id', '=', 'p.id')
            ->where('t.business_id', $business_id)
            ->whereNotNull('pl.exp_date')
            ->whereDate('pl.exp_date', '<=', $cutoff)
            ->whereRaw('(pl.quantity - pl.quantity_sold - pl.quantity_adjusted - pl.quantity_returned) > 0')
            ->select(
                'p.name as product_name',
                'pl.lot_number',
                'pl.exp_date',
                DB::raw('(pl.quantity - pl.quantity_sold - pl.quantity_adjusted - pl.quantity_returned) as qty_rem')
            )
            ->orderBy('pl.exp_date', 'asc')
            ->limit(25)
            ->get()
            ->map(function ($row) {
                $row->days_left = Carbon::today()->diffInDays(Carbon::parse($row->exp_date), false);

                return $row;
            });

        return view('mobile.notifications', compact('is_bn', 'db_notifications', 'unread_count', 'low_stock_items', 'expiring_items'));
    }

    public function markNotificationsRead(Request $request)
    {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->route('mobile.notifications')->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত হয়েছে।' : 'All notifications marked as read.',
        ]);
    }

    /**
     * Profile, Theme, Language & Security Hub (PDF Screen #48, #161).
     */
    public function profile()
    {
        $business_id = (int) request()->session()->get('user.business_id');
        $business = Business::find($business_id);
        $is_bn = app()->getLocale() === 'bn';

        return view('mobile.profile', compact('business', 'is_bn'));
    }

    /**
     * Mobile Analytics Variants & Monthly Target page (PDF #196-201).
     */
    public function analytics(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $business = Business::find($business_id);
        $is_bn = app()->getLocale() === 'bn';
        $tab = in_array($request->get('tab'), ['weekly', 'monthly', 'collections', 'payments', 'reorder'])
            ? $request->get('tab')
            : 'weekly';

        $today = Carbon::today();
        $week_start = Carbon::today()->subDays(6);

        // Weekly 7 days sales
        $daily_map = Transaction::where('business_id', $business_id)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDate('transaction_date', '>=', $week_start->format('Y-m-d'))
            ->select(DB::raw('DATE(transaction_date) as dt'), DB::raw('SUM(final_total) as total'))
            ->groupBy('dt')
            ->pluck('total', 'dt')
            ->toArray();

        $weekly_days = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $k = $d->format('Y-m-d');
            $weekly_days[] = [
                'date' => $k,
                'short' => $d->format('D'),
                'label' => $d->format('d M'),
                'sales' => (float) ($daily_map[$k] ?? 0),
            ];
        }
        $week_sales_total = array_sum(array_column($weekly_days, 'sales'));

        $week_purchase_total = (float) Transaction::where('business_id', $business_id)
            ->where('type', 'purchase')
            ->whereDate('transaction_date', '>=', $week_start->format('Y-m-d'))
            ->sum('final_total');

        $month_start = Carbon::now()->startOfMonth()->format('Y-m-d');
        $month_sales = (float) Transaction::where('business_id', $business_id)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDate('transaction_date', '>=', $month_start)
            ->sum('final_total');
        $month_purchase = (float) Transaction::where('business_id', $business_id)
            ->where('type', 'purchase')
            ->whereDate('transaction_date', '>=', $month_start)
            ->sum('final_total');
        $month_expense = (float) Transaction::where('business_id', $business_id)
            ->where('type', 'expense')
            ->whereDate('transaction_date', '>=', $month_start)
            ->sum('final_total');
        $monthly_target = (float) ($business->monthly_sales_target ?? 0);

        $today_collections = (float) DB::table('transaction_payments as tp')
            ->join('transactions as t', 'tp.transaction_id', '=', 't.id')
            ->where('t.business_id', $business_id)
            ->where('t.type', 'sell')
            ->where('tp.is_return', 0)
            ->whereDate('tp.paid_on', $today->format('Y-m-d'))
            ->sum('tp.amount');

        $top_due_customers = DB::table('transactions as t')
            ->join('contacts as c', 't.contact_id', '=', 'c.id')
            ->leftJoin('transaction_payments as tp', 'tp.transaction_id', '=', 't.id')
            ->where('t.business_id', $business_id)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->where('t.payment_status', '!=', 'paid')
            ->select(
                'c.id',
                'c.name',
                'c.mobile',
                DB::raw('SUM(t.final_total) - COALESCE(SUM(tp.amount), 0) as total_due')
            )
            ->groupBy('c.id', 'c.name', 'c.mobile')
            ->having('total_due', '>', 0)
            ->orderByDesc('total_due')
            ->limit(15)
            ->get();

        $payment_labels = $this->transactionUtil->payment_types(null, true, $business_id);
        $payment_mix = DB::table('transaction_payments as tp')
            ->join('transactions as t', 'tp.transaction_id', '=', 't.id')
            ->where('t.business_id', $business_id)
            ->where('t.type', 'sell')
            ->where('tp.is_return', 0)
            ->whereDate('tp.paid_on', '>=', Carbon::today()->subDays(30)->format('Y-m-d'))
            ->select('tp.method', DB::raw('SUM(tp.amount) as total'))
            ->groupBy('tp.method')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) use ($payment_labels) {
                return [
                    'method' => $row->method,
                    'label' => $payment_labels[$row->method] ?? ucfirst((string) $row->method),
                    'total' => (float) $row->total,
                ];
            })
            ->values()
            ->all();

        $reorder_items = DB::table('products as p')
            ->join('variations as v', 'v.product_id', '=', 'p.id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'v.id')
            ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
            ->where('p.business_id', $business_id)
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
            ->havingRaw('COALESCE(SUM(vld.qty_available), 0) <= COALESCE(p.alert_quantity, 0)')
            ->orderBy('qty_available', 'asc')
            ->limit(30)
            ->get();

        return view('mobile.analytics', compact(
            'is_bn',
            'tab',
            'weekly_days',
            'week_sales_total',
            'week_purchase_total',
            'month_sales',
            'month_purchase',
            'month_expense',
            'monthly_target',
            'today_collections',
            'top_due_customers',
            'payment_mix',
            'reorder_items'
        ));
    }

    public function saveMonthlyTarget(Request $request)
    {
        $business_id = (int) $request->session()->get('user.business_id');
        $user = auth()->user();
        if (! $this->businessUtil->is_admin($user, $business_id) && ! $user->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }

        $target = max(0, (float) $request->input('monthly_sales_target', 0));
        $business = Business::findOrFail($business_id);
        $business->monthly_sales_target = $target;
        $business->save();
        $request->session()->put('business', $business);

        return redirect()->route('mobile.analytics', ['tab' => 'monthly'])->with('status', [
            'success' => true,
            'msg' => app()->getLocale() === 'bn' ? 'মাসিক টার্গেট সংরক্ষণ করা হয়েছে।' : 'Monthly sales target saved.',
        ]);
    }
}

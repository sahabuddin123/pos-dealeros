import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/icons/app_icons.dart';
import '../../core/theme/hybrid_theme.dart';
import '../../state/app_state.dart';

/// Ref UI — Screen 3 (Owner Home) + Screen 4 (Cashier POS-first Home)
class HomeScreen extends ConsumerWidget {
  final ValueChanged<int>? onSwitchTab;

  const HomeScreen({super.key, this.onSwitchTab});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final st = ref.watch(appStateProvider);
    final kpis = st.kpis;
    final isOwner = st.isOwner;

    return RefreshIndicator(
      color: HybridColors.primary,
      onRefresh: () => ref.read(appStateProvider.notifier).refreshAll(),
      child: ListView(
        padding: const EdgeInsets.fromLTRB(16, 10, 16, 108),
        children: [
          if (st.isOffline) ...[
            HybridCard(
              radius: 14,
              color: HybridColors.amberSoft,
              borderColor: const Color(0xFFFED7AA),
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
              child: Row(
                children: [
                  const Icon(Icons.cloud_off_rounded, size: 17, color: HybridColors.amber),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'অফলাইন মোড · ক্যাশ ডেটা (${st.cachedProductsCount} পণ্য)',
                      style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: HybridColors.amber),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 10),
          ],
          if (isOwner)
            _OwnerHomeBody(state: st, kpis: kpis, onSwitchTab: onSwitchTab)
          else
            _CashierHomeBody(state: st, kpis: kpis, onSwitchTab: onSwitchTab),
        ],
      ),
    );
  }
}

class _OwnerHomeBody extends ConsumerWidget {
  final AppState state;
  final Map<String, dynamic>? kpis;
  final ValueChanged<int>? onSwitchTab;

  const _OwnerHomeBody({required this.state, required this.kpis, this.onSwitchTab});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final ajkerBikri = ((kpis?['ajker_bikri'] ?? 0) as num).toDouble();
    final motBaki = ((kpis?['mot_baki'] ?? 0) as num).toDouble();
    final ajAday = ((kpis?['aj_aday'] ?? 0) as num).toDouble();
    final komStockCount = ((kpis?['kom_stock_count'] ?? 0) as num).toInt();
    final lowItems = (kpis?['low_stock_items'] as List?)?.whereType<Map<String, dynamic>>().toList() ?? const [];
    final recentBills = (kpis?['recent_bills'] as List?)?.whereType<Map<String, dynamic>>().toList() ?? const [];
    final tiles = state.homeTiles.isNotEmpty ? state.homeTiles : _defaultAgroTiles;
    final canEditTiles = state.permissions['business_settings'] == true;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        // Top Header (matches Screen 3)
        Row(
          crossAxisAlignment: CrossAxisAlignment.center,
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    state.businessName,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                  ),
                  if (state.locationLabel.isNotEmpty)
                    Text(
                      state.locationLabel,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(fontSize: 11.5, color: HybridColors.textMuted),
                    ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            _StatusChip(isOffline: state.isOffline),
            const SizedBox(width: 6),
            _HeaderCircleAction(
              icon: Icons.notifications_none_rounded,
              onTap: () => ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('নোটিফিকেশন ইনবক্স পরবর্তী ফেজে যুক্ত হবে।')),
              ),
            ),
            const SizedBox(width: 6),
            _HeaderCircleAction(
              icon: Icons.tune_rounded,
              onTap: () => ref.read(appStateProvider.notifier).openBusinessTypeSelector(),
            ),
          ],
        ),
        const SizedBox(height: 12),

        // Pill Search Bar
        HybridCard(
          radius: 999,
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
          onTap: () => onSwitchTab?.call(1),
          child: const Row(
            children: [
              Icon(Icons.search_rounded, size: 19, color: HybridColors.textMuted),
              SizedBox(width: 8),
              Expanded(
                child: Text(
                  'পণ্য, ক্রেতা বা ইনভয়েস খুঁজুন…',
                  style: TextStyle(fontSize: 13, color: HybridColors.textMuted),
                ),
              ),
              Icon(Icons.qr_code_scanner_rounded, size: 19, color: HybridColors.primary),
            ],
          ),
        ),
        const SizedBox(height: 12),

        // Bento KPI Row (Blue Hero + White Due Card)
        if (kpis == null)
          const Row(
            children: [
              Expanded(child: HybridSkeletonBox(height: 86, radius: 18)),
              SizedBox(width: 10),
              Expanded(child: HybridSkeletonBox(height: 86, radius: 18)),
            ],
          )
        else
          Row(
            children: [
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                      colors: [HybridColors.primary, HybridColors.deepBlue],
                    ),
                    borderRadius: BorderRadius.circular(18),
                    boxShadow: const [
                      BoxShadow(color: Color(0x38185FAD), blurRadius: 16, offset: Offset(0, 6)),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('আজকের বিক্রয়', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: Color(0xE6FFFFFF))),
                      const SizedBox(height: 4),
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        alignment: Alignment.centerLeft,
                        child: Text(
                          formatBdt(ajkerBikri),
                          style: const TextStyle(
                            fontSize: 21,
                            fontWeight: FontWeight.w700,
                            color: Colors.white,
                            fontFeatures: [FontFeature.tabularFigures()],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: HybridCard(
                  radius: 18,
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('মোট বাকি', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: HybridColors.textMuted)),
                      const SizedBox(height: 4),
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        alignment: Alignment.centerLeft,
                        child: Text(
                          formatBdt(motBaki),
                          style: const TextStyle(
                            fontSize: 21,
                            fontWeight: FontWeight.w700,
                            color: HybridColors.danger,
                            fontFeatures: [FontFeature.tabularFigures()],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        const SizedBox(height: 10),

        // Quick Summary Strip
        Row(
          children: [
            Expanded(
              child: HybridCard(
                radius: 14,
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('আজ আদায়', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: HybridColors.textMuted)),
                    Text(
                      formatBdt(ajAday),
                      style: const TextStyle(fontSize: 13.5, fontWeight: FontWeight.w700, color: HybridColors.primary),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: HybridCard(
                radius: 14,
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                onTap: () => onSwitchTab?.call(1),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('কম স্টক', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: HybridColors.textMuted)),
                    Text(
                      '$komStockCountটি পণ্য',
                      style: TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w700,
                        color: komStockCount > 0 ? HybridColors.danger : HybridColors.posGreen,
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 16),

        // Section: সেবা + সাজান
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text('সেবা', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
            if (canEditTiles)
              InkWell(
                borderRadius: BorderRadius.circular(10),
                onTap: () => _openCustomizeTilesSheet(context, ref, state),
                child: const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 6, vertical: 4),
                  child: Row(
                    children: [
                      Icon(Icons.edit_outlined, size: 14, color: HybridColors.primary),
                      SizedBox(width: 4),
                      Text('সাজান', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700, color: HybridColors.primary)),
                    ],
                  ),
                ),
              ),
          ],
        ),
        const SizedBox(height: 8),

        // 4-Column Service Tiles Grid
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          itemCount: tiles.length,
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 4,
            mainAxisSpacing: 10,
            crossAxisSpacing: 10,
            childAspectRatio: 0.92,
          ),
          itemBuilder: (ctx, i) {
            final t = tiles[i];
            final id = (t['id'] ?? '').toString();
            final label = (t['label_bn'] ?? t['label_en'] ?? id).toString();
            final iconKey = (t['icon'] ?? id).toString();
            final tint = (t['tint'] ?? 'blue').toString();
            final (fg, bg) = AppIcons.tintColors(tint);

            return HybridCard(
              radius: 16,
              padding: const EdgeInsets.symmetric(horizontal: 4, vertical: 8),
              onTap: () {
                if (id == 'sell') {
                  onSwitchTab?.call(2);
                } else if (id == 'reports') {
                  onSwitchTab?.call(3);
                } else if (id == 'products' || id == 'poultry' || id == 'cattle' || id == 'fish' || id == 'crop') {
                  onSwitchTab?.call(1);
                } else {
                  onSwitchTab?.call(4);
                }
              },
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(12)),
                    child: Icon(AppIcons.forKey(iconKey), color: fg, size: 21),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    label,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 11.5, fontWeight: FontWeight.w600, color: HybridColors.textPrimary),
                  ),
                ],
              ),
            );
          },
        ),
        const SizedBox(height: 16),

        // Low Stock Alert Cards
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text('কম স্টক সতর্কতা', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
            InkWell(
              onTap: () => onSwitchTab?.call(1),
              child: const Text('সব দেখুন', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700, color: HybridColors.primary)),
            ),
          ],
        ),
        const SizedBox(height: 8),
        if (lowItems.isEmpty)
          const HybridCard(
            radius: 16,
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('সব পণ্যের পর্যাপ্ত স্টক রয়েছে', style: TextStyle(fontSize: 13, color: HybridColors.textMuted)),
                Row(
                  children: [
                    Icon(Icons.check_circle_outline, size: 16, color: HybridColors.posGreen),
                    SizedBox(width: 4),
                    Text('স্বাভাবিক', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: HybridColors.posGreen)),
                  ],
                ),
              ],
            ),
          )
        else
          for (final ls in lowItems.take(4)) ...[
            _LowStockRow(item: ls),
            const SizedBox(height: 8),
          ],
        const SizedBox(height: 10),

        // Recent Bills
        const Text('সাম্প্রতিক বিল', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
        const SizedBox(height: 8),
        if (recentBills.isEmpty)
          HybridCard(
            radius: 16,
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('আজ এখনো কোনো বিক্রয় হয়নি', style: TextStyle(fontSize: 13, color: HybridColors.textMuted)),
                InkWell(
                  onTap: () => onSwitchTab?.call(2),
                  child: const Text('POS শুরু করুন', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700, color: HybridColors.primary)),
                ),
              ],
            ),
          )
        else
          for (final bill in recentBills.take(4)) ...[
            _RecentBillRow(bill: bill),
            const SizedBox(height: 8),
          ],
      ],
    );
  }

  void _openCustomizeTilesSheet(BuildContext context, WidgetRef ref, AppState state) {
    final available = state.availableTiles;
    final selected = Set<String>.from(state.selectedTileKeys);

    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: HybridColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(24))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheetState) => SafeArea(
          child: Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 16),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('হোম সেবা টাইলস সাজান', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700)),
                const SizedBox(height: 4),
                const Text('সর্বোচ্চ ১২টি টাইল নির্বাচন করুন', style: TextStyle(fontSize: 12, color: HybridColors.textMuted)),
                const SizedBox(height: 12),
                ConstrainedBox(
                  constraints: const BoxConstraints(maxHeight: 340),
                  child: ListView(
                    shrinkWrap: true,
                    children: [
                      for (final tile in available)
                        CheckboxListTile(
                          dense: true,
                          activeColor: HybridColors.primary,
                          value: selected.contains((tile['id'] ?? '').toString()),
                          title: Text((tile['label_bn'] ?? tile['id']).toString(), style: const TextStyle(fontSize: 13.5, fontWeight: FontWeight.w600)),
                          onChanged: (val) {
                            final id = (tile['id'] ?? '').toString();
                            setSheetState(() {
                              if (val == true) {
                                if (selected.length < 12) selected.add(id);
                              } else {
                                selected.remove(id);
                              }
                            });
                          },
                        ),
                    ],
                  ),
                ),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton(
                        onPressed: () async {
                          await ref.read(appStateProvider.notifier).saveHomeTiles(resetDefault: true);
                          if (ctx.mounted) Navigator.pop(ctx);
                        },
                        style: OutlinedButton.styleFrom(
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          side: const BorderSide(color: HybridColors.border),
                        ),
                        child: const Text('ডিফল্ট'),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () async {
                          await ref.read(appStateProvider.notifier).saveHomeTiles(tiles: selected.toList());
                          if (ctx.mounted) Navigator.pop(ctx);
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: HybridColors.primary,
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        ),
                        child: const Text('সংরক্ষণ করুন'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _CashierHomeBody extends StatelessWidget {
  final AppState state;
  final Map<String, dynamic>? kpis;
  final ValueChanged<int>? onSwitchTab;

  const _CashierHomeBody({required this.state, required this.kpis, this.onSwitchTab});

  @override
  Widget build(BuildContext context) {
    final firstName = (state.user['first_name'] ?? 'ক্যাশিয়ার').toString();
    final registerOpen = kpis?['register_open'] == true;
    final mySales = ((kpis?['cashier_today_sales'] ?? 0) as num).toDouble();
    final billCount = ((kpis?['cashier_bill_count'] ?? 0) as num).toInt();
    final recentBills = (kpis?['recent_bills'] as List?)?.whereType<Map<String, dynamic>>().toList() ?? const [];

    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'আসসালামু আলাইকুম, $firstName',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                  ),
                  Text(
                    'ক্যাশিয়ার · ${registerOpen ? 'রেজিস্টার খোলা' : 'রেজিস্টার বন্ধ'}',
                    style: const TextStyle(fontSize: 12, color: HybridColors.textMuted),
                  ),
                ],
              ),
            ),
            _StatusChip(isOffline: state.isOffline),
          ],
        ),
        const SizedBox(height: 14),

        Row(
          children: [
            Expanded(
              child: Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                    colors: [HybridColors.primary, HybridColors.deepBlue],
                  ),
                  borderRadius: BorderRadius.circular(18),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('আমার আজকের বিক্রয়', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: Color(0xE6FFFFFF))),
                    const SizedBox(height: 4),
                    Text(formatBdt(mySales), style: const TextStyle(fontSize: 21, fontWeight: FontWeight.w700, color: Colors.white)),
                  ],
                ),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: HybridCard(
                radius: 18,
                padding: const EdgeInsets.all(14),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('বিল সংখ্যা', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: HybridColors.textMuted)),
                    const SizedBox(height: 4),
                    Text('$billCountটি', style: const TextStyle(fontSize: 21, fontWeight: FontWeight.w700, color: HybridColors.danger)),
                  ],
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 14),

        // Big Green CTA
        SizedBox(
          height: 52,
          child: ElevatedButton.icon(
            onPressed: () => onSwitchTab?.call(2),
            icon: const Icon(Icons.shopping_cart_outlined, size: 22),
            label: const Text('নতুন বিক্রয় (POS)', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700)),
            style: ElevatedButton.styleFrom(
              backgroundColor: HybridColors.posGreen,
              foregroundColor: Colors.white,
              elevation: 0,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
            ),
          ),
        ),
        const SizedBox(height: 16),

        const Text('দ্রুত কাজ', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
        const SizedBox(height: 8),
        GridView.count(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          crossAxisCount: 4,
          mainAxisSpacing: 10,
          crossAxisSpacing: 10,
          childAspectRatio: 0.92,
          children: [
            _QuickTile(label: 'দাম দেখুন', icon: 'search', tint: 'blue', onTap: () => onSwitchTab?.call(1)),
            _QuickTile(label: 'রিটার্ন', icon: 'rotate', tint: 'red', onTap: () => onSwitchTab?.call(4)),
            _QuickTile(label: 'ক্রেতা', icon: 'users', tint: 'blue', onTap: () => onSwitchTab?.call(4)),
            _QuickTile(label: 'খরচ', icon: 'receipt', tint: 'green', onTap: () => onSwitchTab?.call(4)),
          ],
        ),
        const SizedBox(height: 16),

        const Text('সাম্প্রতিক বিল', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
        const SizedBox(height: 8),
        if (recentBills.isEmpty)
          const HybridCard(
            radius: 16,
            child: Text('আজ এখনো কোনো বিল তৈরি হয়নি।', style: TextStyle(fontSize: 13, color: HybridColors.textMuted)),
          )
        else
          for (final bill in recentBills.take(4)) ...[
            _RecentBillRow(bill: bill),
            const SizedBox(height: 8),
          ],
      ],
    );
  }
}

class _QuickTile extends StatelessWidget {
  final String label;
  final String icon;
  final String tint;
  final VoidCallback onTap;
  const _QuickTile({required this.label, required this.icon, required this.tint, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final (fg, bg) = AppIcons.tintColors(tint);
    return HybridCard(
      radius: 16,
      padding: const EdgeInsets.symmetric(horizontal: 4, vertical: 8),
      onTap: onTap,
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 40,
            height: 40,
            decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(12)),
            child: Icon(AppIcons.forKey(icon), color: fg, size: 20),
          ),
          const SizedBox(height: 6),
          Text(label, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontSize: 11.5, fontWeight: FontWeight.w600)),
        ],
      ),
    );
  }
}

class _LowStockRow extends StatelessWidget {
  final Map<String, dynamic> item;
  const _LowStockRow({required this.item});

  @override
  Widget build(BuildContext context) {
    final qty = ((item['qty_available'] ?? 0) as num).toDouble();
    final isZero = qty <= 0;
    return HybridCard(
      radius: 16,
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  (item['name'] ?? '').toString(),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 13.5, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                ),
                Text(
                  'SKU: ${item['sku'] ?? '-'}',
                  style: const TextStyle(fontSize: 11.5, color: HybridColors.textMuted),
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
            decoration: BoxDecoration(
              color: isZero ? HybridColors.dangerSoft : HybridColors.amberSoft,
              borderRadius: BorderRadius.circular(999),
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(
                  isZero ? Icons.cancel_outlined : Icons.warning_amber_rounded,
                  size: 14,
                  color: isZero ? HybridColors.danger : HybridColors.amber,
                ),
                const SizedBox(width: 4),
                Text(
                  isZero ? 'স্টক শেষ' : '${qty.toStringAsFixed(0)} ${item['unit_name'] ?? ''} বাকি',
                  style: TextStyle(
                    fontSize: 11.5,
                    fontWeight: FontWeight.w700,
                    color: isZero ? HybridColors.danger : HybridColors.amber,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _RecentBillRow extends StatelessWidget {
  final Map<String, dynamic> bill;
  const _RecentBillRow({required this.bill});

  @override
  Widget build(BuildContext context) {
    final total = ((bill['final_total'] ?? 0) as num).toDouble();
    return HybridCard(
      radius: 16,
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '#${bill['invoice_no'] ?? ''} · ${bill['customer_name'] ?? 'Walk-In'}',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 13.5, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                ),
                Text(
                  (bill['transaction_date'] ?? '').toString(),
                  style: const TextStyle(fontSize: 11.5, color: HybridColors.textMuted),
                ),
              ],
            ),
          ),
          Text(
            formatBdt(total),
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w700,
              color: HybridColors.textPrimary,
              fontFeatures: [FontFeature.tabularFigures()],
            ),
          ),
        ],
      ),
    );
  }
}

class _StatusChip extends StatelessWidget {
  final bool isOffline;
  const _StatusChip({required this.isOffline});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 5),
      decoration: BoxDecoration(
        color: isOffline ? HybridColors.amberSoft : HybridColors.greenSoft,
        borderRadius: BorderRadius.circular(999),
        border: Border.all(color: isOffline ? const Color(0xFFFED7AA) : const Color(0xFFABEFC6)),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 7,
            height: 7,
            decoration: BoxDecoration(
              color: isOffline ? HybridColors.amber : HybridColors.posGreen,
              shape: BoxShape.circle,
            ),
          ),
          const SizedBox(width: 5),
          Text(
            isOffline ? 'অফলাইন' : 'অনলাইন',
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w700,
              color: isOffline ? HybridColors.amber : HybridColors.posGreen,
            ),
          ),
        ],
      ),
    );
  }
}

class _HeaderCircleAction extends StatelessWidget {
  final IconData icon;
  final VoidCallback onTap;
  const _HeaderCircleAction({required this.icon, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(999),
      child: Container(
        width: 36,
        height: 36,
        decoration: BoxDecoration(
          color: HybridColors.surface,
          shape: BoxShape.circle,
          border: Border.all(color: HybridColors.border),
        ),
        child: Icon(icon, size: 18, color: HybridColors.textPrimary),
      ),
    );
  }
}

const _defaultAgroTiles = [
  {'id': 'sell', 'label_bn': 'বিক্রয়', 'icon': 'cart', 'tint': 'green'},
  {'id': 'purchase', 'label_bn': 'ক্রয়', 'icon': 'download', 'tint': 'blue'},
  {'id': 'poultry', 'label_bn': 'পোল্ট্রি', 'icon': 'poultry', 'tint': 'amber'},
  {'id': 'cattle', 'label_bn': 'গবাদি', 'icon': 'cattle', 'tint': 'indigo'},
  {'id': 'fish', 'label_bn': 'মাছ', 'icon': 'fish', 'tint': 'cyan'},
  {'id': 'crop', 'label_bn': 'ফসল', 'icon': 'leaf', 'tint': 'green'},
  {'id': 'customers', 'label_bn': 'ক্রেতা', 'icon': 'users', 'tint': 'blue'},
  {'id': 'reports', 'label_bn': 'রিপোর্ট', 'icon': 'chart', 'tint': 'blue'},
];

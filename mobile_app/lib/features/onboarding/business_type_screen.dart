import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/icons/app_icons.dart';
import '../../core/theme/hybrid_theme.dart';
import '../../state/app_state.dart';

/// Ref UI — Screen 2: ব্যবসার ধরন (সেটআপ)
class BusinessTypeScreen extends ConsumerStatefulWidget {
  final VoidCallback? onCompleted;
  const BusinessTypeScreen({super.key, this.onCompleted});

  @override
  ConsumerState<BusinessTypeScreen> createState() => _BusinessTypeScreenState();
}

class _BusinessTypeScreenState extends ConsumerState<BusinessTypeScreen> {
  String? _selected;

  static const _fallbackTypes = [
    {
      'id': 'agro_distributor',
      'label_bn': 'কৃষি / পোল্ট্রি ডিস্ট্রিবিউটর',
      'subtitle_bn': 'মেয়াদ, ব্যাচ, প্যাক সাইজ, ডিলার প্রাইস',
      'icon': 'crop',
      'tint': 'amber',
    },
    {
      'id': 'computer_shop',
      'label_bn': 'কম্পিউটার / ইলেকট্রনিক্স শপ',
      'subtitle_bn': 'IMEI/সিরিয়াল, ওয়ারেন্টি, সার্ভিস',
      'icon': 'computer',
      'tint': 'blue',
    },
    {
      'id': 'electric_shop',
      'label_bn': 'ইলেকট্রিক শপ',
      'subtitle_bn': 'ব্র্যান্ড, ওয়ারেন্টি, কোটেশন',
      'icon': 'electric',
      'tint': 'amber',
    },
    {
      'id': 'super_shop',
      'label_bn': 'সুপার শপ / মুদি',
      'subtitle_bn': 'বারকোড, ওজন, দ্রুত বিল',
      'icon': 'super_shop',
      'tint': 'green',
    },
    {
      'id': 'pharmacy',
      'label_bn': 'ফার্মেসি',
      'subtitle_bn': 'মেয়াদ, ব্যাচ, জেনেরিক নাম',
      'icon': 'pharmacy',
      'tint': 'red',
    },
    {
      'id': 'restaurant',
      'label_bn': 'রেস্টুরেন্ট / ক্যাফে',
      'subtitle_bn': 'টেবিল অর্ডার, কিচেন ও দ্রুত বিল',
      'icon': 'restaurant',
      'tint': 'indigo',
    },
    {
      'id': 'general',
      'label_bn': 'সাধারণ ব্যবসা',
      'subtitle_bn': 'সব ফিচার, নিজে সাজান',
      'icon': 'box',
      'tint': 'slate',
    },
  ];

  static String _iconKeyForType(String id) {
    switch (id) {
      case 'agro_distributor':
        return 'crop';
      case 'computer_shop':
        return 'computer';
      case 'electric_shop':
        return 'electric';
      case 'super_shop':
        return 'super_shop';
      case 'pharmacy':
        return 'pharmacy';
      case 'restaurant':
        return 'restaurant';
      default:
        return 'box';
    }
  }

  static String _tintForType(String id) {
    switch (id) {
      case 'agro_distributor':
        return 'amber';
      case 'computer_shop':
        return 'blue';
      case 'electric_shop':
        return 'amber';
      case 'super_shop':
        return 'green';
      case 'pharmacy':
        return 'red';
      case 'restaurant':
        return 'indigo';
      default:
        return 'slate';
    }
  }

  @override
  Widget build(BuildContext context) {
    final st = ref.watch(appStateProvider);
    final active = _selected ?? st.businessType;
    final items = st.businessTypes.isNotEmpty
        ? st.businessTypes.map((t) {
            final id = (t['id'] ?? '').toString();
            return {
              'id': id,
              'label_bn': (t['label_bn'] ?? id).toString(),
              'subtitle_bn': (t['subtitle_bn'] ?? '').toString(),
              'icon': _iconKeyForType(id),
              'tint': _tintForType(id),
            };
          }).toList()
        : _fallbackTypes;

    return HybridScaffoldBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: SafeArea(
          child: Column(
            children: [
              Expanded(
                child: ListView(
                  padding: const EdgeInsets.fromLTRB(16, 18, 16, 12),
                  children: [
                    const Text(
                      'আপনার ব্যবসা কোন ধরনের?',
                      style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                    ),
                    const SizedBox(height: 2),
                    const Text(
                      'ধরন অনুযায়ী টাইল ও ফিল্ড সাজাবে',
                      style: TextStyle(fontSize: 13, color: HybridColors.textMuted),
                    ),
                    const SizedBox(height: 16),
                    for (final item in items) ...[
                      _TradeCard(
                        title: item['label_bn']!,
                        subtitle: item['subtitle_bn']!,
                        iconKey: item['icon']!,
                        tint: item['tint']!,
                        selected: active == item['id'],
                        onTap: () => setState(() => _selected = item['id']),
                      ),
                      const SizedBox(height: 10),
                    ],
                  ],
                ),
              ),
              Padding(
                padding: const EdgeInsets.fromLTRB(16, 6, 16, 14),
                child: SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: ElevatedButton(
                    onPressed: st.isLoading
                        ? null
                        : () async {
                            final ok = await ref.read(appStateProvider.notifier).saveBusinessType(active);
                            if (ok && widget.onCompleted != null) {
                              widget.onCompleted!();
                            }
                          },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: HybridColors.primary,
                      foregroundColor: Colors.white,
                      elevation: 0,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                    child: st.isLoading
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                        : const Text('শুরু করুন', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _TradeCard extends StatelessWidget {
  final String title;
  final String subtitle;
  final String iconKey;
  final String tint;
  final bool selected;
  final VoidCallback onTap;

  const _TradeCard({
    required this.title,
    required this.subtitle,
    required this.iconKey,
    required this.tint,
    required this.selected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final (fg, bg) = AppIcons.tintColors(tint);
    return HybridCard(
      onTap: onTap,
      radius: 18,
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 13),
      color: selected ? HybridColors.primarySoft : HybridColors.surface,
      borderColor: selected ? HybridColors.primary : HybridColors.border,
      child: Row(
        children: [
          Container(
            width: 42,
            height: 42,
            decoration: BoxDecoration(
              color: bg,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(AppIcons.forKey(iconKey), color: fg, size: 22),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                ),
                const SizedBox(height: 2),
                Text(
                  subtitle,
                  style: const TextStyle(fontSize: 11.5, color: HybridColors.textMuted),
                ),
              ],
            ),
          ),
          if (selected)
            const Icon(Icons.check_circle, color: HybridColors.primary, size: 22)
          else
            const Icon(Icons.radio_button_unchecked, color: HybridColors.border, size: 22),
        ],
      ),
    );
  }
}

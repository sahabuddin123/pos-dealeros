import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/icons/app_icons.dart';
import '../../core/theme/hybrid_theme.dart';
import '../../state/app_state.dart';

/// Phase 1 PDF-style empty placeholder states for পণ্য / POS / রিপোর্ট / মেনু tabs.
/// Full implementations arrive in Phases 2–6 as specified in the Phase 1 prompt.
class PhasePlaceholderScreen extends ConsumerWidget {
  final String title;
  final String phaseNote;
  final String iconKey;
  final VoidCallback onBackHome;

  const PhasePlaceholderScreen({
    super.key,
    required this.title,
    required this.phaseNote,
    required this.iconKey,
    required this.onBackHome,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final st = ref.watch(appStateProvider);
    final isMenuTab = iconKey == 'menu';

    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 18, 16, 108),
      children: [
        Text(title, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: HybridColors.textPrimary)),
        const SizedBox(height: 14),
        HybridCard(
          radius: 22,
          padding: const EdgeInsets.fromLTRB(20, 28, 20, 24),
          child: Column(
            children: [
              Container(
                width: 60,
                height: 60,
                decoration: BoxDecoration(
                  color: HybridColors.primarySoft,
                  borderRadius: BorderRadius.circular(18),
                ),
                child: Icon(AppIcons.forKey(iconKey), size: 30, color: HybridColors.primary),
              ),
              const SizedBox(height: 14),
              Text(
                title,
                style: const TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
              ),
              const SizedBox(height: 6),
              Text(
                phaseNote,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 13, color: HybridColors.textMuted, height: 1.45),
              ),
              const SizedBox(height: 14),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
                decoration: BoxDecoration(
                  color: HybridColors.greenSoft,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  'সিঙ্কড ক্যাশ: ${st.cachedProductsCount} পণ্য · ${st.cachedCustomersCount} ক্রেতা',
                  style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: HybridColors.posGreen),
                ),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                height: 46,
                child: ElevatedButton(
                  onPressed: onBackHome,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: HybridColors.primary,
                    foregroundColor: Colors.white,
                    elevation: 0,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                  child: const Text('হোমে ফিরুন', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                ),
              ),
            ],
          ),
        ),
        if (isMenuTab) ...[
          const SizedBox(height: 14),
          HybridCard(
            radius: 18,
            child: Column(
              children: [
                ListTile(
                  leading: const Icon(Icons.storefront_outlined, color: HybridColors.primary),
                  title: const Text('ব্যবসার ধরন পরিবর্তন করুন', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600)),
                  trailing: const Icon(Icons.chevron_right_rounded),
                  onTap: () => ref.read(appStateProvider.notifier).openBusinessTypeSelector(),
                ),
                if (st.hasPin) ...[
                  const Divider(height: 1, color: HybridColors.border),
                  ListTile(
                    leading: const Icon(Icons.lock_outline_rounded, color: HybridColors.primary),
                    title: const Text('টার্মিনাল PIN লক করুন', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600)),
                    trailing: const Icon(Icons.chevron_right_rounded),
                    onTap: () => ref.read(appStateProvider.notifier).lockTerminal(),
                  ),
                ],
                const Divider(height: 1, color: HybridColors.border),
                ListTile(
                  leading: const Icon(Icons.logout_rounded, color: HybridColors.danger),
                  title: const Text('লগআউট করুন', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: HybridColors.danger)),
                  trailing: const Icon(Icons.chevron_right_rounded, color: HybridColors.danger),
                  onTap: () => ref.read(appStateProvider.notifier).logout(),
                ),
              ],
            ),
          ),
        ],
      ],
    );
  }
}

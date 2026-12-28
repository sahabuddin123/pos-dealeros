import 'package:flutter/material.dart';
import '../core/icons/app_icons.dart';
import '../core/theme/hybrid_theme.dart';

/// Exact Floating Pill Bottom Navigation from Dealer-OS-Mobile-UI-Design-v4.
/// - Tabs: হোম / পণ্য / POS / রিপোর্ট / মেনু
/// - Center POS button: Small #16A34A green CART button mostly INSIDE pill + white ring + "POS" label below.
class FloatingPillNav extends StatelessWidget {
  final int currentIndex;
  final ValueChanged<int> onTap;

  const FloatingPillNav({
    super.key,
    required this.currentIndex,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      top: false,
      child: Padding(
        padding: const EdgeInsets.fromLTRB(12, 0, 12, 10),
        child: Container(
          height: 64,
          padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 4),
          decoration: BoxDecoration(
            color: HybridColors.surface,
            borderRadius: BorderRadius.circular(28),
            border: Border.all(color: HybridColors.border),
            boxShadow: const [
              BoxShadow(
                color: Color(0x1F0B1526),
                blurRadius: 24,
                offset: Offset(0, 8),
              ),
            ],
          ),
          child: Row(
            children: [
              _NavItem(
                label: 'হোম',
                icon: AppIcons.forKey('home'),
                active: currentIndex == 0,
                onTap: () => onTap(0),
              ),
              _NavItem(
                label: 'পণ্য',
                icon: AppIcons.forKey('box'),
                active: currentIndex == 1,
                onTap: () => onTap(1),
              ),
              _CenterPosItem(
                active: currentIndex == 2,
                onTap: () => onTap(2),
              ),
              _NavItem(
                label: 'রিপোর্ট',
                icon: AppIcons.forKey('chart'),
                active: currentIndex == 3,
                onTap: () => onTap(3),
              ),
              _NavItem(
                label: 'মেনু',
                icon: AppIcons.forKey('menu'),
                active: currentIndex == 4,
                onTap: () => onTap(4),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _NavItem extends StatelessWidget {
  final String label;
  final IconData icon;
  final bool active;
  final VoidCallback onTap;

  const _NavItem({
    required this.label,
    required this.icon,
    required this.active,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final fg = active ? HybridColors.primary : HybridColors.textMuted;
    return Expanded(
      child: InkWell(
        borderRadius: BorderRadius.circular(18),
        onTap: onTap,
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Container(
              width: 36,
              height: 26,
              decoration: BoxDecoration(
                color: active ? HybridColors.primarySoft : Colors.transparent,
                borderRadius: BorderRadius.circular(999),
              ),
              child: Icon(icon, size: 20, color: fg),
            ),
            const SizedBox(height: 2),
            Text(
              label,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: TextStyle(
                fontSize: 11,
                fontWeight: active ? FontWeight.w700 : FontWeight.w600,
                color: fg,
                height: 1.15,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _CenterPosItem extends StatelessWidget {
  final bool active;
  final VoidCallback onTap;

  const _CenterPosItem({required this.active, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: InkWell(
        borderRadius: BorderRadius.circular(20),
        onTap: onTap,
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Transform.translate(
              offset: const Offset(0, -6),
              child: Container(
                width: 40,
                height: 40,
                decoration: BoxDecoration(
                  color: HybridColors.posGreen,
                  shape: BoxShape.circle,
                  border: Border.all(color: HybridColors.surface, width: 3),
                  boxShadow: const [
                    BoxShadow(
                      color: Color(0x4716A34A),
                      blurRadius: 12,
                      offset: Offset(0, 4),
                    ),
                  ],
                ),
                child: const Icon(
                  Icons.shopping_cart_outlined,
                  size: 19,
                  color: Colors.white,
                ),
              ),
            ),
            Transform.translate(
              offset: const Offset(0, -4),
              child: Text(
                'POS',
                style: TextStyle(
                  fontSize: 10.5,
                  fontWeight: FontWeight.w700,
                  color: active ? HybridColors.posGreen : HybridColors.textPrimary,
                  height: 1.0,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

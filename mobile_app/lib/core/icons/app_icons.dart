import 'package:flutter/material.dart';
import '../theme/hybrid_theme.dart';

/// Unified one-line Material outlined icon resolver across all tabs, tiles & cards.
/// Keeps one consistent stroke family everywhere (no mixed emojis/glyphs).
class AppIcons {
  AppIcons._();

  static IconData forKey(String key) {
    switch (key) {
      case 'home':
        return Icons.home_outlined;
      case 'sell':
      case 'cart':
      case 'pos':
        return Icons.shopping_cart_outlined;
      case 'purchase':
      case 'download':
        return Icons.inventory_2_outlined;
      case 'poultry':
        return Icons.egg_outlined;
      case 'cattle':
        return Icons.pets_outlined;
      case 'fish':
        return Icons.set_meal_outlined;
      case 'crop':
      case 'leaf':
        return Icons.eco_outlined;
      case 'customers':
      case 'users':
        return Icons.people_outline;
      case 'suppliers':
      case 'truck':
        return Icons.local_shipping_outlined;
      case 'reports':
      case 'chart':
        return Icons.bar_chart_outlined;
      case 'products':
      case 'box':
        return Icons.inventory_outlined;
      case 'expiry':
      case 'alert':
        return Icons.warning_amber_rounded;
      case 'service':
      case 'wrench':
        return Icons.build_outlined;
      case 'warranty':
      case 'shield':
        return Icons.verified_user_outlined;
      case 'expense':
      case 'receipt':
        return Icons.receipt_long_outlined;
      case 'search':
        return Icons.search_rounded;
      case 'rotate':
        return Icons.assignment_return_outlined;
      case 'settings':
        return Icons.settings_outlined;
      case 'menu':
        return Icons.menu_rounded;
      case 'bell':
        return Icons.notifications_none_rounded;
      case 'lock':
        return Icons.lock_outline_rounded;
      case 'barcode':
        return Icons.qr_code_scanner_rounded;
      case 'pharmacy':
        return Icons.medication_outlined;
      case 'computer':
        return Icons.laptop_mac_outlined;
      case 'electric':
        return Icons.lightbulb_outline_rounded;
      case 'super_shop':
        return Icons.storefront_outlined;
      case 'restaurant':
        return Icons.restaurant_outlined;
      default:
        return Icons.grid_view_outlined;
    }
  }

  static (Color fg, Color bg) tintColors(String tint) {
    switch (tint) {
      case 'green':
        return (HybridColors.posGreen, HybridColors.greenSoft);
      case 'red':
        return (HybridColors.danger, HybridColors.dangerSoft);
      case 'amber':
        return (HybridColors.amber, HybridColors.amberSoft);
      case 'indigo':
        return (HybridColors.indigo, HybridColors.indigoSoft);
      case 'cyan':
        return (HybridColors.cyan, HybridColors.cyanSoft);
      case 'slate':
        return (HybridColors.slate, HybridColors.slateSoft);
      default:
        return (HybridColors.primary, HybridColors.primarySoft);
    }
  }
}

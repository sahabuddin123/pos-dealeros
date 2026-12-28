import 'package:flutter/material.dart';

/// Exact Hybrid Modern Design Tokens from Dealer-OS-Mobile-UI-Design-v4 (2026-12-28).
class HybridColors {
  HybridColors._();

  static const Color bgMeshStart = Color(0xFFEEF4FD);
  static const Color bgMeshEnd = Color(0xFFF7FAF5);
  static const Color surface = Color(0xFFFFFFFF);
  static const Color border = Color(0xFFEAECF0);

  static const Color primary = Color(0xFF185FAD);
  static const Color deepBlue = Color(0xFF0D3F73);
  static const Color primarySoft = Color(0xFFEEF4FD);

  static const Color posGreen = Color(0xFF16A34A);
  static const Color greenSoft = Color(0xFFECFDF3);

  /// Red strictly for due, alert, and destructive actions — never decoration or POS button.
  static const Color danger = Color(0xFFB42318);
  static const Color dangerSoft = Color(0xFFFEF3F2);

  static const Color amber = Color(0xFFB54708);
  static const Color amberSoft = Color(0xFFFFFAEB);

  static const Color textPrimary = Color(0xFF0B1526);
  static const Color textMuted = Color(0xFF5B6B8C);
  static const Color badgeOrange = Color(0xFFEA580C);

  // Tints for 4-col service tile icon badges
  static const Color indigoSoft = Color(0xFFEEF2FF);
  static const Color indigo = Color(0xFF4338CA);
  static const Color cyanSoft = Color(0xFFECFEFF);
  static const Color cyan = Color(0xFF0E7490);
  static const Color slateSoft = Color(0xFFF1F5F9);
  static const Color slate = Color(0xFF475569);
}

class HybridTheme {
  HybridTheme._();

  static const String fontFamily = 'HindSiliguri';

  static ThemeData light() {
    return ThemeData(
      useMaterial3: true,
      fontFamily: fontFamily,
      scaffoldBackgroundColor: Colors.transparent,
      colorScheme: const ColorScheme.light(
        primary: HybridColors.primary,
        secondary: HybridColors.posGreen,
        error: HybridColors.danger,
        surface: HybridColors.surface,
      ),
      appBarTheme: const AppBarTheme(
        backgroundColor: Colors.transparent,
        elevation: 0,
        scrolledUnderElevation: 0,
        foregroundColor: HybridColors.textPrimary,
      ),
      textTheme: const TextTheme(
        titleLarge: TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
        titleMedium: TextStyle(fontSize: 15, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
        bodyMedium: TextStyle(fontSize: 13, fontWeight: FontWeight.w500, color: HybridColors.textPrimary),
        bodySmall: TextStyle(fontSize: 11, fontWeight: FontWeight.w500, color: HybridColors.textMuted),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: HybridColors.surface,
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: HybridColors.border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: HybridColors.border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: HybridColors.primary, width: 1.5),
        ),
      ),
    );
  }
}

/// Shared light mesh canvas background (#EEF4FD -> #F7FAF5). No glass blur.
class HybridScaffoldBackground extends StatelessWidget {
  final Widget child;
  const HybridScaffoldBackground({super.key, required this.child});

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [HybridColors.bgMeshStart, HybridColors.bgMeshEnd],
        ),
      ),
      child: child,
    );
  }
}

/// Solid white card (radius 18-24, 1px #EAECF0 border, subtle elevation). No blur.
class HybridCard extends StatelessWidget {
  final Widget child;
  final EdgeInsetsGeometry padding;
  final double radius;
  final Color? color;
  final Color? borderColor;
  final VoidCallback? onTap;

  const HybridCard({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(14),
    this.radius = 18,
    this.color,
    this.borderColor,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final box = Container(
      padding: padding,
      decoration: BoxDecoration(
        color: color ?? HybridColors.surface,
        borderRadius: BorderRadius.circular(radius),
        border: Border.all(color: borderColor ?? HybridColors.border, width: 1),
        boxShadow: const [
          BoxShadow(
            color: Color(0x0B0B1526),
            blurRadius: 14,
            offset: Offset(0, 4),
          ),
        ],
      ),
      child: child,
    );

    if (onTap == null) return box;
    return Material(
      color: Colors.transparent,
      borderRadius: BorderRadius.circular(radius),
      child: InkWell(
        borderRadius: BorderRadius.circular(radius),
        onTap: onTap,
        child: box,
      ),
    );
  }
}

class HybridSkeletonBox extends StatefulWidget {
  final double height;
  final double width;
  final double radius;
  const HybridSkeletonBox({super.key, required this.height, this.width = double.infinity, this.radius = 14});

  @override
  State<HybridSkeletonBox> createState() => _HybridSkeletonBoxState();
}

class _HybridSkeletonBoxState extends State<HybridSkeletonBox> with SingleTickerProviderStateMixin {
  late final AnimationController _ctrl;

  @override
  void initState() {
    super.initState();
    _ctrl = AnimationController(vsync: this, duration: const Duration(milliseconds: 1100))..repeat(reverse: true);
  }

  @override
  void dispose() {
    _ctrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: _ctrl,
      builder: (_, __) {
        final col = Color.lerp(const Color(0xFFE9EEF5), const Color(0xFFF6F8FB), _ctrl.value)!;
        return Container(
          height: widget.height,
          width: widget.width,
          decoration: BoxDecoration(
            color: col,
            borderRadius: BorderRadius.circular(widget.radius),
          ),
        );
      },
    );
  }
}

/// Format numbers cleanly in Bangla/BD format with tabular numerals.
String formatBdt(num value) {
  final isNeg = value < 0;
  final absVal = value.abs();
  final rounded = absVal == absVal.roundToDouble() ? absVal.toInt().toString() : absVal.toStringAsFixed(2);
  final parts = rounded.split('.');
  final intPart = parts[0];
  // Indian/BD comma grouping (e.g. 1,26,400)
  String grouped = '';
  if (intPart.length <= 3) {
    grouped = intPart;
  } else {
    final last3 = intPart.substring(intPart.length - 3);
    String rest = intPart.substring(0, intPart.length - 3);
    final chunks = <String>[];
    while (rest.length > 2) {
      chunks.insert(0, rest.substring(rest.length - 2));
      rest = rest.substring(0, rest.length - 2);
    }
    if (rest.isNotEmpty) chunks.insert(0, rest);
    grouped = '${chunks.join(',')},$last3';
  }
  final dec = parts.length > 1 ? '.${parts[1]}' : '';
  return '${isNeg ? '-' : ''}৳$grouped$dec';
}

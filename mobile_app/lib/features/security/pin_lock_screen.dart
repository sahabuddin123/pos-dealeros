import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:local_auth/local_auth.dart';
import '../../core/theme/hybrid_theme.dart';
import '../../state/app_state.dart';

/// Ref UI — PIN Lock + Biometric Screen (4-box PIN, Bangla keypad, biometric unlock)
class PinLockScreen extends ConsumerStatefulWidget {
  const PinLockScreen({super.key});

  @override
  ConsumerState<PinLockScreen> createState() => _PinLockScreenState();
}

class _PinLockScreenState extends ConsumerState<PinLockScreen> {
  String _pin = '';
  String? _error;
  bool _verifying = false;

  static const _bnDigits = {
    '1': '১',
    '2': '২',
    '3': '৩',
    '4': '৪',
    '5': '৫',
    '6': '৬',
    '7': '৭',
    '8': '৮',
    '9': '৯',
    '0': '০',
  };

  Future<void> _onDigit(String d) async {
    if (_verifying || _pin.length >= 4) return;
    setState(() {
      _pin += d;
      _error = null;
    });
    if (_pin.length == 4) {
      await _verify(_pin);
    }
  }

  void _onBackspace() {
    if (_pin.isEmpty || _verifying) return;
    setState(() {
      _pin = _pin.substring(0, _pin.length - 1);
      _error = null;
    });
  }

  Future<void> _verify(String pin) async {
    setState(() => _verifying = true);
    final ok = await ref.read(appStateProvider.notifier).verifyPin(pin);
    if (!mounted) return;
    if (!ok) {
      setState(() {
        _verifying = false;
        _pin = '';
        _error = 'ভুল PIN! আবার চেষ্টা করুন।';
      });
    } else {
      setState(() => _verifying = false);
    }
  }

  Future<void> _tryBiometric() async {
    try {
      final auth = LocalAuthentication();
      final supported = await auth.isDeviceSupported();
      final canCheck = await auth.canCheckBiometrics;
      if (!supported && !canCheck) {
        if (!mounted) return;
        setState(() => _error = 'এই ডিভাইসে বায়োমেট্রিক পাওয়া যায়নি। ৪-ডিজিট PIN দিন।');
        return;
      }
      final didAuth = await auth.authenticate(
        localizedReason: 'Dealer OS আনলক করতে বায়োমেট্রিক যাচাই করুন',
        options: const AuthenticationOptions(biometricOnly: false, stickyAuth: true),
      );
      if (didAuth && mounted) {
        ref.read(appStateProvider.notifier).unlockWithBiometric();
      }
    } catch (_) {
      if (!mounted) return;
      setState(() => _error = 'বায়োমেট্রিক যাচাই ব্যর্থ হয়েছে। PIN ব্যবহার করুন।');
    }
  }

  @override
  Widget build(BuildContext context) {
    final st = ref.watch(appStateProvider);

    return HybridScaffoldBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: SafeArea(
          child: Center(
            child: SingleChildScrollView(
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
              child: ConstrainedBox(
                constraints: const BoxConstraints(maxWidth: 380),
                child: HybridCard(
                  radius: 24,
                  padding: const EdgeInsets.fromLTRB(20, 26, 20, 22),
                  child: Column(
                    children: [
                      Container(
                        width: 52,
                        height: 52,
                        decoration: BoxDecoration(
                          color: HybridColors.primarySoft,
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: const Icon(Icons.lock_outline_rounded, color: HybridColors.primary, size: 26),
                      ),
                      const SizedBox(height: 12),
                      const Text(
                        'স্বাগতম ফিরে — PIN দিন',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        '${st.businessName} · ${st.user['first_name'] ?? ''}',
                        style: const TextStyle(fontSize: 12.5, color: HybridColors.textMuted),
                      ),
                      const SizedBox(height: 20),

                      // 4-Box PIN Display
                      Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: List.generate(4, (i) {
                          final filled = i < _pin.length;
                          return Container(
                            width: 48,
                            height: 52,
                            margin: const EdgeInsets.symmetric(horizontal: 6),
                            decoration: BoxDecoration(
                              color: filled ? HybridColors.primary : HybridColors.surface,
                              borderRadius: BorderRadius.circular(14),
                              border: Border.all(
                                color: filled ? HybridColors.primary : const Color(0xFFCBD5E1),
                                width: 1.8,
                              ),
                            ),
                            child: Center(
                              child: filled
                                  ? Container(
                                      width: 11,
                                      height: 11,
                                      decoration: const BoxDecoration(color: Colors.white, shape: BoxShape.circle),
                                    )
                                  : null,
                            ),
                          );
                        }),
                      ),

                      if (_error != null) ...[
                        const SizedBox(height: 12),
                        Text(
                          _error!,
                          style: const TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700, color: HybridColors.danger),
                        ),
                      ],
                      const SizedBox(height: 20),

                      // Bangla 3x4 Keypad
                      GridView.count(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        crossAxisCount: 3,
                        mainAxisSpacing: 10,
                        crossAxisSpacing: 10,
                        childAspectRatio: 1.45,
                        children: [
                          for (final d in ['1', '2', '3', '4', '5', '6', '7', '8', '9'])
                            _PadKey(label: _bnDigits[d]!, onTap: () => _onDigit(d)),
                          _PadIconKey(
                            icon: Icons.fingerprint_rounded,
                            color: HybridColors.primary,
                            onTap: _tryBiometric,
                          ),
                          _PadKey(label: _bnDigits['0']!, onTap: () => _onDigit('0')),
                          _PadIconKey(
                            icon: Icons.backspace_outlined,
                            color: HybridColors.textPrimary,
                            onTap: _onBackspace,
                          ),
                        ],
                      ),
                      const SizedBox(height: 14),
                      TextButton(
                        onPressed: () => ref.read(appStateProvider.notifier).logout(),
                        child: const Text(
                          'অথবা পাসওয়ার্ড দিয়ে লগইন করুন',
                          style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700, color: HybridColors.textMuted),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _PadKey extends StatelessWidget {
  final String label;
  final VoidCallback onTap;
  const _PadKey({required this.label, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return HybridCard(
      onTap: onTap,
      radius: 16,
      padding: EdgeInsets.zero,
      child: Center(
        child: Text(
          label,
          style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
        ),
      ),
    );
  }
}

class _PadIconKey extends StatelessWidget {
  final IconData icon;
  final Color color;
  final VoidCallback onTap;
  const _PadIconKey({required this.icon, required this.color, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return HybridCard(
      onTap: onTap,
      radius: 16,
      padding: EdgeInsets.zero,
      child: Center(child: Icon(icon, size: 24, color: color)),
    );
  }
}

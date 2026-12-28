import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:webview_flutter/webview_flutter.dart';
import '../../core/theme/hybrid_theme.dart';
import '../../state/app_state.dart';

/// Ref UI — Screen 1: লগইন (ক্যাপচাসহ)
class LoginScreen extends ConsumerStatefulWidget {
  /// Optional override in widget tests to skip live WebView platform initialization.
  final bool? forceTurnstilePreview;

  const LoginScreen({super.key, this.forceTurnstilePreview});

  @override
  ConsumerState<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends ConsumerState<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _userCtrl = TextEditingController();
  final _passCtrl = TextEditingController();

  bool _obscure = true;
  bool _turnstileEnabled = false;
  String? _turnstileToken;
  String? _widgetUrl;
  WebViewController? _webCtrl;

  @override
  void initState() {
    super.initState();
    if (widget.forceTurnstilePreview == true) {
      _turnstileEnabled = true;
    } else if (widget.forceTurnstilePreview == null) {
      _loadAuthConfig();
    }
  }

  Future<void> _loadAuthConfig() async {
    try {
      final cfg = await ref.read(mobileApiClientProvider).getAuthConfig();
      if (!mounted) return;
      final enabled = cfg['turnstile_enabled'] == true;
      final url = cfg['widget_url']?.toString();
      setState(() {
        _turnstileEnabled = enabled;
        _widgetUrl = url;
      });
      if (enabled && url != null && url.isNotEmpty) {
        final ctrl = WebViewController()
          ..setJavaScriptMode(JavaScriptMode.unrestricted)
          ..setBackgroundColor(Colors.transparent)
          ..addJavaScriptChannel(
            'TurnstileChannel',
            onMessageReceived: (msg) {
              if (!mounted) return;
              setState(() => _turnstileToken = msg.message);
            },
          )
          ..loadRequest(Uri.parse(url));
        if (mounted) setState(() => _webCtrl = ctrl);
      }
    } catch (_) {}
  }

  @override
  void dispose() {
    _userCtrl.dispose();
    _passCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_turnstileEnabled && (_turnstileToken == null || _turnstileToken!.isEmpty)) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('দয়া করে Cloudflare যাচাই সম্পন্ন করুন।')),
      );
      return;
    }
    await ref.read(appStateProvider.notifier).login(
          username: _userCtrl.text.trim(),
          password: _passCtrl.text,
          turnstileToken: _turnstileToken,
        );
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
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
              child: ConstrainedBox(
                constraints: const BoxConstraints(maxWidth: 400),
                child: HybridCard(
                  radius: 24,
                  padding: const EdgeInsets.fromLTRB(22, 28, 22, 22),
                  child: Form(
                    key: _formKey,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      children: [
                        // Brand Icon + Dealer OS Title
                        Center(
                          child: Container(
                            width: 56,
                            height: 56,
                            decoration: BoxDecoration(
                              color: HybridColors.badgeOrange,
                              borderRadius: BorderRadius.circular(16),
                            ),
                            child: const Icon(Icons.storefront_rounded, color: Colors.white, size: 30),
                          ),
                        ),
                        const SizedBox(height: 12),
                        const Text(
                          'Dealer OS',
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 22, fontWeight: FontWeight.w700, color: HybridColors.textPrimary),
                        ),
                        const SizedBox(height: 2),
                        const Text(
                          'আপনার ব্যবসা, আপনার হাতে',
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 13, color: HybridColors.textMuted),
                        ),
                        const SizedBox(height: 22),

                        const Text('ইউজারনেম / মোবাইল', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700)),
                        const SizedBox(height: 6),
                        TextFormField(
                          controller: _userCtrl,
                          textInputAction: TextInputAction.next,
                          decoration: const InputDecoration(hintText: 'ইউজারনেম লিখুন'),
                          validator: (v) => (v == null || v.trim().isEmpty) ? 'ইউজারনেম দিন' : null,
                        ),
                        const SizedBox(height: 14),

                        const Text('পাসওয়ার্ড', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w700)),
                        const SizedBox(height: 6),
                        TextFormField(
                          controller: _passCtrl,
                          obscureText: _obscure,
                          onFieldSubmitted: (_) => _submit(),
                          decoration: InputDecoration(
                            hintText: '••••••••••',
                            suffixIcon: IconButton(
                              onPressed: () => setState(() => _obscure = !_obscure),
                              icon: Icon(
                                _obscure ? Icons.visibility_outlined : Icons.visibility_off_outlined,
                                color: HybridColors.textMuted,
                              ),
                            ),
                          ),
                          validator: (v) => (v == null || v.isEmpty) ? 'পাসওয়ার্ড দিন' : null,
                        ),
                        const SizedBox(height: 14),

                        if (_turnstileEnabled) ...[
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                            decoration: BoxDecoration(
                              color: HybridColors.slateSoft,
                              borderRadius: BorderRadius.circular(14),
                              border: Border.all(color: HybridColors.border),
                            ),
                            child: _webCtrl != null
                                ? SizedBox(height: 74, child: WebViewWidget(controller: _webCtrl!))
                                : Row(
                                    children: [
                                      Container(
                                        width: 24,
                                        height: 24,
                                        decoration: BoxDecoration(
                                          color: Colors.white,
                                          borderRadius: BorderRadius.circular(6),
                                          border: Border.all(color: HybridColors.primary, width: 1.5),
                                        ),
                                        child: _turnstileToken != null && _turnstileToken!.isNotEmpty
                                            ? const Icon(Icons.check, size: 16, color: HybridColors.posGreen)
                                            : null,
                                      ),
                                      const SizedBox(width: 10),
                                      Expanded(
                                        child: Column(
                                          crossAxisAlignment: CrossAxisAlignment.start,
                                          children: [
                                            const Text('আমি মানুষ', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700)),
                                            Text(
                                              _widgetUrl == null ? 'Cloudflare Turnstile যাচাই' : 'লোড হচ্ছে…',
                                              style: const TextStyle(fontSize: 11, color: HybridColors.textMuted),
                                            ),
                                          ],
                                        ),
                                      ),
                                      const Icon(Icons.verified_user_outlined, color: HybridColors.amber, size: 22),
                                    ],
                                  ),
                          ),
                          const SizedBox(height: 14),
                        ],

                        if (st.error != null) ...[
                          Container(
                            padding: const EdgeInsets.all(10),
                            margin: const EdgeInsets.only(bottom: 12),
                            decoration: BoxDecoration(
                              color: HybridColors.dangerSoft,
                              borderRadius: BorderRadius.circular(12),
                              border: Border.all(color: const Color(0xFFFECDCA)),
                            ),
                            child: Text(
                              st.error!,
                              style: const TextStyle(fontSize: 12.5, color: HybridColors.danger, fontWeight: FontWeight.w600),
                            ),
                          ),
                        ],

                        SizedBox(
                          height: 48,
                          child: ElevatedButton(
                            onPressed: st.isLoading ? null : _submit,
                            style: ElevatedButton.styleFrom(
                              backgroundColor: HybridColors.primary,
                              foregroundColor: Colors.white,
                              elevation: 0,
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                            ),
                            child: st.isLoading
                                ? const SizedBox(
                                    width: 20,
                                    height: 20,
                                    child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                                  )
                                : const Text('লগইন করুন', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
                          ),
                        ),
                        const SizedBox(height: 12),

                        TextButton(
                          onPressed: () {
                            showDialog<void>(
                              context: context,
                              builder: (ctx) => AlertDialog(
                                title: const Text('পাসওয়ার্ড পুনরুদ্ধার'),
                                content: const Text('পাসওয়ার্ড ভুলে গেলে pos.dealerosbd.xyz/password/reset থেকে রিসেট করুন অথবা আপনার অ্যাডমিনের সাথে যোগাযোগ করুন।'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('ঠিক আছে')),
                                ],
                              ),
                            );
                          },
                          child: const Text(
                            'পাসওয়ার্ড ভুলে গেছেন?',
                            style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: HybridColors.primary),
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
      ),
    );
  }
}

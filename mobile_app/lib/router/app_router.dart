import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../core/theme/hybrid_theme.dart';
import '../features/auth/login_screen.dart';
import '../features/home/home_screen.dart';
import '../features/onboarding/business_type_screen.dart';
import '../features/placeholder/phase_placeholder_screen.dart';
import '../features/security/pin_lock_screen.dart';
import '../state/app_state.dart';
import '../widgets/floating_pill_nav.dart';

final routerProvider = Provider<GoRouter>((ref) {
  final notifier = _RouterRefreshNotifier(ref);

  return GoRouter(
    initialLocation: '/home',
    refreshListenable: notifier,
    redirect: (ctx, state) {
      final app = ref.read(appStateProvider);
      if (!app.isInitialized) return '/splash';

      final loc = state.matchedLocation;
      if (!app.isAuthenticated) {
        return loc == '/login' ? null : '/login';
      }
      if (app.pinRequired && !app.pinUnlocked) {
        return loc == '/pin-lock' ? null : '/pin-lock';
      }
      if (app.needsBusinessTypeSetup) {
        return loc == '/business-type' ? null : '/business-type';
      }
      if (loc == '/login' || loc == '/splash' || loc == '/pin-lock' || loc == '/business-type') {
        return '/home';
      }
      return null;
    },
    routes: [
      GoRoute(
        path: '/splash',
        builder: (_, __) => const _SplashScreen(),
      ),
      GoRoute(
        path: '/login',
        builder: (_, __) => const LoginScreen(),
      ),
      GoRoute(
        path: '/pin-lock',
        builder: (_, __) => const PinLockScreen(),
      ),
      GoRoute(
        path: '/business-type',
        builder: (_, __) => const BusinessTypeScreen(),
      ),
      StatefulShellRoute.indexedStack(
        builder: (context, state, shell) => _PillNavShell(shell: shell),
        branches: [
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/home',
                builder: (ctx, _) => HomeScreen(
                  onSwitchTab: (idx) => StatefulNavigationShell.of(ctx).goBranch(idx),
                ),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/products',
                builder: (ctx, _) => PhasePlaceholderScreen(
                  title: 'পণ্যসমূহ',
                  phaseNote: 'Phase 1-এ ক্যাটালগ অফলাইন সিঙ্ক প্রস্তুত। পূর্ণ পণ্য তালিকা ও দাম Phase 3/4-এ যুক্ত হবে।',
                  iconKey: 'box',
                  onBackHome: () => StatefulNavigationShell.of(ctx).goBranch(0),
                ),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/pos',
                builder: (ctx, _) => PhasePlaceholderScreen(
                  title: 'বিক্রয় (POS)',
                  phaseNote: 'Phase 2-এ ২-কলাম প্রোডাক্ট গ্রিড, দ্রুত কার্ট ও পেমেন্ট বটম-শিট যুক্ত হবে।',
                  iconKey: 'cart',
                  onBackHome: () => StatefulNavigationShell.of(ctx).goBranch(0),
                ),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/reports',
                builder: (ctx, _) => PhasePlaceholderScreen(
                  title: 'রিপোর্টসমূহ',
                  phaseNote: 'লাভ-ক্ষতি, স্টক, বাকি বয়স ও সব ২০টি রিপোর্ট Phase 5-এ যুক্ত হবে।',
                  iconKey: 'chart',
                  onBackHome: () => StatefulNavigationShell.of(ctx).goBranch(0),
                ),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/menu',
                builder: (ctx, _) => PhasePlaceholderScreen(
                  title: 'মেনু — সব মডিউল',
                  phaseNote: 'সকল ডেস্কটপ মডিউল গ্রুপিংসহ মেনু হাব Phase 6-এ যুক্ত হবে।',
                  iconKey: 'menu',
                  onBackHome: () => StatefulNavigationShell.of(ctx).goBranch(0),
                ),
              ),
            ],
          ),
        ],
      ),
    ],
  );
});

class _PillNavShell extends StatelessWidget {
  final StatefulNavigationShell shell;
  const _PillNavShell({required this.shell});

  @override
  Widget build(BuildContext context) {
    return HybridScaffoldBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        extendBody: true,
        body: SafeArea(bottom: false, child: shell),
        bottomNavigationBar: FloatingPillNav(
          currentIndex: shell.currentIndex,
          onTap: (idx) => shell.goBranch(idx, initialLocation: idx == shell.currentIndex),
        ),
      ),
    );
  }
}

class _SplashScreen extends StatelessWidget {
  const _SplashScreen();

  @override
  Widget build(BuildContext context) {
    return const HybridScaffoldBackground(
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Center(
          child: CircularProgressIndicator(color: HybridColors.primary),
        ),
      ),
    );
  }
}

class _RouterRefreshNotifier extends ChangeNotifier {
  _RouterRefreshNotifier(Ref ref) {
    ref.listen<AppState>(appStateProvider, (_, __) => notifyListeners());
  }
}

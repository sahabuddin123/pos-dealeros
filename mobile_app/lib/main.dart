import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'core/theme/hybrid_theme.dart';
import 'router/app_router.dart';
import 'state/app_state.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const ProviderScope(child: DealerOsMobileApp()));
}

class DealerOsMobileApp extends ConsumerStatefulWidget {
  const DealerOsMobileApp({super.key});

  @override
  ConsumerState<DealerOsMobileApp> createState() => _DealerOsMobileAppState();
}

class _DealerOsMobileAppState extends ConsumerState<DealerOsMobileApp> {
  @override
  void initState() {
    super.initState();
    Future.microtask(() => ref.read(appStateProvider.notifier).init());
  }

  @override
  Widget build(BuildContext context) {
    final router = ref.watch(routerProvider);
    return MaterialApp.router(
      title: 'Dealer OS',
      debugShowCheckedModeBanner: false,
      theme: HybridTheme.light(),
      routerConfig: router,
    );
  }
}

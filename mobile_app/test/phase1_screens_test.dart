import 'dart:io';
import 'package:drift/drift.dart' show driftRuntimeOptions;
import 'package:drift/native.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:dealeros_mobile/core/theme/hybrid_theme.dart';
import 'package:dealeros_mobile/data/api/mobile_api_client.dart';
import 'package:dealeros_mobile/data/db/app_database.dart';
import 'package:dealeros_mobile/features/auth/login_screen.dart';
import 'package:dealeros_mobile/features/home/home_screen.dart';
import 'package:dealeros_mobile/features/onboarding/business_type_screen.dart';
import 'package:dealeros_mobile/features/placeholder/phase_placeholder_screen.dart';
import 'package:dealeros_mobile/features/security/pin_lock_screen.dart';
import 'package:dealeros_mobile/state/app_state.dart';
import 'package:dealeros_mobile/widgets/floating_pill_nav.dart';

class _FakeStorage extends FlutterSecureStorage {
  final Map<String, String> _mem = {};
  @override
  Future<void> write({required String key, required String? value, IOSOptions? iOptions, AndroidOptions? aOptions, LinuxOptions? lOptions, WebOptions? webOptions, MacOsOptions? mOptions, WindowsOptions? wOptions}) async {
    if (value != null) _mem[key] = value;
  }

  @override
  Future<String?> read({required String key, IOSOptions? iOptions, AndroidOptions? aOptions, LinuxOptions? lOptions, WebOptions? webOptions, MacOsOptions? mOptions, WindowsOptions? wOptions}) async => _mem[key];

  @override
  Future<void> delete({required String key, IOSOptions? iOptions, AndroidOptions? aOptions, LinuxOptions? lOptions, WebOptions? webOptions, MacOsOptions? mOptions, WindowsOptions? wOptions}) async {
    _mem.remove(key);
  }
}

class _FakeNotifier extends AppStateNotifier {
  _FakeNotifier(AppState initial)
      : super(
          db: AppDatabase(NativeDatabase.memory()),
          api: MobileApiClient(),
          storage: _FakeStorage(),
        ) {
    state = initial;
  }

  @override
  Future<void> init() async {}

  @override
  Future<void> refreshAll() async {}
}

Future<void> _loadBundledFonts() async {
  driftRuntimeOptions.dontWarnAboutMultipleDatabases = true;
  final loader = FontLoader('HindSiliguri');
  for (final file in [
    'assets/fonts/HindSiliguri-Regular.ttf',
    'assets/fonts/HindSiliguri-Medium.ttf',
    'assets/fonts/HindSiliguri-SemiBold.ttf',
    'assets/fonts/HindSiliguri-Bold.ttf',
  ]) {
    final bytes = File(file).readAsBytesSync();
    loader.addFont(Future.value(ByteData.sublistView(bytes)));
  }
  await loader.load();

  final flutterRoot = Platform.environment['FLUTTER_ROOT'] ?? r'C:\flutter';
  final materialIconFile = File(
    '$flutterRoot/bin/cache/artifacts/material_fonts/materialicons-regular.otf',
  );
  if (materialIconFile.existsSync()) {
    final iconLoader = FontLoader('MaterialIcons');
    iconLoader.addFont(
      Future.value(ByteData.sublistView(materialIconFile.readAsBytesSync())),
    );
    await iconLoader.load();
  }
}

Map<String, dynamic> _sampleMe({required String role}) => {
      'user': {
        'id': 1,
        'first_name': role == 'owner' ? 'আলহাজ্ব আবুল কাশেম' : 'করিম',
        'role': role,
      },
      'permissions': {
        'dashboard': role == 'owner',
        'business_settings': role == 'owner',
      },
      'business': {
        'id': 3,
        'name': 'মেসার্স নুরজাহান এন্টারপ্রাইজ',
        'business_type': 'agro_distributor',
        'location_label': 'BL0001 · হরিশ চৌধুরী বাজার',
        'has_pin': true,
      },
    };

Map<String, dynamic> _sampleKpis() => {
      'ajker_bikri': 48250,
      'mot_baki': 126400,
      'aj_aday': 20700,
      'kom_stock_count': 953,
      'low_stock_items': [
        {'id': 155, 'name': 'Bio-Derma 100g', 'sku': 'ISP-024', 'qty_available': 0, 'unit_name': 'g'},
        {'id': 156, 'name': 'Boloban 25 SC', 'sku': 'ISP-031', 'qty_available': 0, 'unit_name': 'ml'},
      ],
      'cashier_today_sales': 21540,
      'cashier_bill_count': 38,
      'register_open': true,
      'recent_bills': [
        {'invoice_no': 'INV-1042', 'customer_name': 'রহিম উদ্দিন', 'final_total': 3250, 'transaction_date': '২৮ ডিসে ২০২৬'},
      ],
    };

Future<void> _pump390(WidgetTester tester, Widget child, AppState state) async {
  tester.view.physicalSize = const Size(390, 844);
  tester.view.devicePixelRatio = 1.0;
  addTearDown(tester.view.resetPhysicalSize);
  addTearDown(tester.view.resetDevicePixelRatio);

  await tester.pumpWidget(
    ProviderScope(
      overrides: [
        appStateProvider.overrideWith((_) => _FakeNotifier(state)),
      ],
      child: MaterialApp(
        debugShowCheckedModeBanner: false,
        theme: HybridTheme.light(),
        home: child,
      ),
    ),
  );
  await tester.pumpAndSettle(const Duration(milliseconds: 200));
}

void main() {
  setUpAll(_loadBundledFonts);

  testWidgets('Screen 1: Login (390px)', (tester) async {
    await _pump390(
      tester,
      const LoginScreen(forceTurnstilePreview: true),
      const AppState(isInitialized: true, isAuthenticated: false),
    );
    expect(find.text('Dealer OS'), findsOneWidget);
    expect(find.text('লগইন করুন'), findsOneWidget);
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/01_login_390.png'));
  });

  testWidgets('Screen 2: Business Type (390px)', (tester) async {
    await _pump390(
      tester,
      const BusinessTypeScreen(),
      AppState(isInitialized: true, isAuthenticated: true, me: _sampleMe(role: 'owner')),
    );
    expect(find.text('আপনার ব্যবসা কোন ধরনের?'), findsOneWidget);
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/02_business_type_390.png'));
  });

  testWidgets('Screen 3: Owner Home + Pill Nav (390px)', (tester) async {
    final st = AppState(
      isInitialized: true,
      isAuthenticated: true,
      me: _sampleMe(role: 'owner'),
      kpis: _sampleKpis(),
      cachedProductsCount: 953,
    );
    await _pump390(
      tester,
      HybridScaffoldBackground(
        child: Scaffold(
          backgroundColor: Colors.transparent,
          extendBody: true,
          body: const SafeArea(bottom: false, child: HomeScreen()),
          bottomNavigationBar: FloatingPillNav(currentIndex: 0, onTap: (_) {}),
        ),
      ),
      st,
    );
    expect(find.text('আজকের বিক্রয়'), findsOneWidget);
    expect(find.text('৳48,250'), findsOneWidget);
    expect(find.text('৳1,26,400'), findsOneWidget);
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/03_owner_home_390.png'));
  });

  testWidgets('Screen 4: Cashier Home + Pill Nav (390px)', (tester) async {
    final st = AppState(
      isInitialized: true,
      isAuthenticated: true,
      me: _sampleMe(role: 'cashier'),
      kpis: _sampleKpis(),
    );
    await _pump390(
      tester,
      HybridScaffoldBackground(
        child: Scaffold(
          backgroundColor: Colors.transparent,
          extendBody: true,
          body: const SafeArea(bottom: false, child: HomeScreen()),
          bottomNavigationBar: FloatingPillNav(currentIndex: 0, onTap: (_) {}),
        ),
      ),
      st,
    );
    expect(find.text('নতুন বিক্রয় (POS)'), findsOneWidget);
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/04_cashier_home_390.png'));
  });

  testWidgets('Screen 5: PIN Lock + Biometric (390px)', (tester) async {
    await _pump390(
      tester,
      const PinLockScreen(),
      AppState(isInitialized: true, isAuthenticated: true, me: _sampleMe(role: 'owner'), pinRequired: true, pinUnlocked: false),
    );
    expect(find.text('স্বাগতম ফিরে — PIN দিন'), findsOneWidget);
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/05_pin_lock_390.png'));
  });

  testWidgets('Screen 6: Pill Nav Placeholder (390px)', (tester) async {
    final st = AppState(
      isInitialized: true,
      isAuthenticated: true,
      me: _sampleMe(role: 'owner'),
      cachedProductsCount: 953,
      cachedCustomersCount: 2,
    );
    await _pump390(
      tester,
      HybridScaffoldBackground(
        child: Scaffold(
          backgroundColor: Colors.transparent,
          extendBody: true,
          body: SafeArea(
            bottom: false,
            child: PhasePlaceholderScreen(
              title: 'পণ্যসমূহ',
              phaseNote: 'Phase 1-এ ক্যাটালগ অফলাইন সিঙ্ক প্রস্তুত। পূর্ণ পণ্য তালিকা Phase 3/4-এ যুক্ত হবে।',
              iconKey: 'box',
              onBackHome: () {},
            ),
          ),
          bottomNavigationBar: FloatingPillNav(currentIndex: 1, onTap: (_) {}),
        ),
      ),
      st,
    );
    await expectLater(find.byType(MaterialApp), matchesGoldenFile('goldens/06_placeholder_390.png'));
  });
}

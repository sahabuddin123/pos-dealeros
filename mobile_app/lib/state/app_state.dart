import 'dart:convert';
import 'package:connectivity_plus/connectivity_plus.dart';
import 'package:crypto/crypto.dart';
import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../data/api/mobile_api_client.dart';
import '../data/db/app_database.dart';

class AppState {
  final bool isInitialized;
  final bool isAuthenticated;
  final bool isOffline;
  final bool isLoading;
  final String? error;
  final Map<String, dynamic>? me;
  final Map<String, dynamic>? kpis;
  final int cachedProductsCount;
  final int cachedCustomersCount;
  final bool pinRequired;
  final bool pinUnlocked;
  final bool needsBusinessTypeSetup;

  const AppState({
    this.isInitialized = false,
    this.isAuthenticated = false,
    this.isOffline = false,
    this.isLoading = false,
    this.error,
    this.me,
    this.kpis,
    this.cachedProductsCount = 0,
    this.cachedCustomersCount = 0,
    this.pinRequired = false,
    this.pinUnlocked = true,
    this.needsBusinessTypeSetup = false,
  });

  Map<String, dynamic> get user => (me?['user'] as Map<String, dynamic>?) ?? const {};
  Map<String, dynamic> get business => (me?['business'] as Map<String, dynamic>?) ?? const {};
  Map<String, dynamic> get permissions => (me?['permissions'] as Map<String, dynamic>?) ?? const {};

  bool get isOwner {
    if (user['role'] == 'owner') return true;
    return permissions['dashboard'] == true;
  }

  String get businessName => (business['name'] ?? 'Dealer OS').toString();
  String get locationLabel => (business['location_label'] ?? '').toString();
  String get businessType => (business['business_type'] ?? 'agro_distributor').toString();
  bool get hasPin => business['has_pin'] == true;

  List<Map<String, dynamic>> get businessTypes {
    final raw = me?['business_types'];
    if (raw is List) {
      return raw.whereType<Map<String, dynamic>>().toList();
    }
    return const [];
  }

  List<Map<String, dynamic>> get homeTiles {
    final raw = kpis?['home_tiles'] ?? me?['home_tiles'];
    if (raw is List) {
      return raw.whereType<Map<String, dynamic>>().toList();
    }
    return const [];
  }

  List<Map<String, dynamic>> get availableTiles {
    final raw = me?['available_tiles'];
    if (raw is List) {
      return raw.whereType<Map<String, dynamic>>().toList();
    }
    return const [];
  }

  List<String> get selectedTileKeys {
    final raw = me?['selected_tile_keys'];
    if (raw is List) {
      return raw.map((e) => e.toString()).toList();
    }
    return homeTiles.map((e) => (e['id'] ?? '').toString()).where((e) => e.isNotEmpty).toList();
  }

  AppState copyWith({
    bool? isInitialized,
    bool? isAuthenticated,
    bool? isOffline,
    bool? isLoading,
    String? error,
    bool clearError = false,
    Map<String, dynamic>? me,
    Map<String, dynamic>? kpis,
    int? cachedProductsCount,
    int? cachedCustomersCount,
    bool? pinRequired,
    bool? pinUnlocked,
    bool? needsBusinessTypeSetup,
  }) {
    return AppState(
      isInitialized: isInitialized ?? this.isInitialized,
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      isOffline: isOffline ?? this.isOffline,
      isLoading: isLoading ?? this.isLoading,
      error: clearError ? null : (error ?? this.error),
      me: me ?? this.me,
      kpis: kpis ?? this.kpis,
      cachedProductsCount: cachedProductsCount ?? this.cachedProductsCount,
      cachedCustomersCount: cachedCustomersCount ?? this.cachedCustomersCount,
      pinRequired: pinRequired ?? this.pinRequired,
      pinUnlocked: pinUnlocked ?? this.pinUnlocked,
      needsBusinessTypeSetup: needsBusinessTypeSetup ?? this.needsBusinessTypeSetup,
    );
  }
}

final appDatabaseProvider = Provider<AppDatabase>((ref) => AppDatabase());
final mobileApiClientProvider = Provider<MobileApiClient>((ref) => MobileApiClient());
final secureStorageProvider = Provider<FlutterSecureStorage>((ref) => const FlutterSecureStorage());

final appStateProvider = StateNotifierProvider<AppStateNotifier, AppState>((ref) {
  return AppStateNotifier(
    db: ref.read(appDatabaseProvider),
    api: ref.read(mobileApiClientProvider),
    storage: ref.read(secureStorageProvider),
  );
});

class AppStateNotifier extends StateNotifier<AppState> {
  static const _tokenKey = 'dealeros_mobile_token';
  static const _pinHashKey = 'dealeros_local_pin_sha256';
  static const _meCacheKey = 'cache_me';
  static const _kpisCacheKey = 'cache_home_kpis';
  static const _lastProdSyncKey = 'cache_last_prod_sync';
  static const _lastCustSyncKey = 'cache_last_cust_sync';

  final AppDatabase db;
  final MobileApiClient api;
  final FlutterSecureStorage storage;

  AppStateNotifier({
    required this.db,
    required this.api,
    required this.storage,
  }) : super(const AppState());

  Future<void> init() async {
    if (state.isInitialized) return;

    final token = await storage.read(key: _tokenKey);
    final conn = await Connectivity().checkConnectivity();
    final offline = conn.every((c) => c == ConnectivityResult.none);

    if (token == null || token.isEmpty) {
      state = state.copyWith(
        isInitialized: true,
        isAuthenticated: false,
        isOffline: offline,
      );
      return;
    }

    api.setToken(token);

    // Offline-first hydration from local Drift SQLite cache immediately
    final cachedMe = await db.readJson(_meCacheKey);
    final cachedKpis = await db.readJson(_kpisCacheKey);
    final prodCount = await db.countUniqueProducts();
    final custCount = await db.countCustomers();
    final hasPin = (cachedMe?['business']?['has_pin'] == true);

    state = state.copyWith(
      isInitialized: true,
      isAuthenticated: cachedMe != null,
      isOffline: offline,
      me: cachedMe,
      kpis: cachedKpis,
      cachedProductsCount: prodCount,
      cachedCustomersCount: custCount,
      pinRequired: hasPin,
      pinUnlocked: !hasPin,
    );

    if (!offline) {
      await refreshAll();
    }

    Connectivity().onConnectivityChanged.listen((results) {
      final nowOffline = results.every((r) => r == ConnectivityResult.none);
      if (state.isOffline != nowOffline) {
        state = state.copyWith(isOffline: nowOffline);
        if (!nowOffline && state.isAuthenticated) {
          refreshAll();
        }
      }
    });
  }

  Future<bool> login({
    required String username,
    required String password,
    String? turnstileToken,
  }) async {
    state = state.copyWith(isLoading: true, clearError: true);
    try {
      final res = await api.login(
        username: username,
        password: password,
        turnstileToken: turnstileToken,
      );
      final token = (res['access_token'] ?? '').toString();
      if (token.isEmpty) {
        state = state.copyWith(isLoading: false, error: 'টোকেন পাওয়া যায়নি। আবার চেষ্টা করুন।');
        return false;
      }

      await storage.write(key: _tokenKey, value: token);
      api.setToken(token);
      await db.saveJson(_meCacheKey, res);

      final hasPin = res['business']?['has_pin'] == true;
      state = state.copyWith(
        isInitialized: true,
        isAuthenticated: true,
        isOffline: false,
        isLoading: false,
        me: res,
        pinRequired: hasPin,
        pinUnlocked: true,
      );

      await refreshAll();
      return true;
    } on DioException catch (e) {
      final data = e.response?.data;
      String msg = 'লগইন ব্যর্থ হয়েছে। ইউজারনেম ও পাসওয়ার্ড যাচাই করুন।';
      if (data is Map && data['message'] != null) {
        msg = data['message'].toString();
      }
      state = state.copyWith(isLoading: false, error: msg);
      return false;
    } catch (_) {
      state = state.copyWith(isLoading: false, error: 'ইন্টারনেট সংযোগ পরীক্ষা করুন।');
      return false;
    }
  }

  Future<void> refreshAll() async {
    try {
      final meRes = await api.getMe();
      await db.saveJson(_meCacheKey, meRes);

      final kpiRes = await api.getHomeKpis();
      await db.saveJson(_kpisCacheKey, kpiRes);

      final hasPin = meRes['business']?['has_pin'] == true;
      state = state.copyWith(
        isAuthenticated: true,
        isOffline: false,
        me: meRes,
        kpis: kpiRes,
        pinRequired: hasPin,
      );

      // Delta sync products & customers into local Drift SQLite
      await syncCatalog();
    } on DioException catch (e) {
      if (e.response?.statusCode == 401) {
        await logout();
      } else {
        state = state.copyWith(isOffline: true);
      }
    } catch (_) {
      state = state.copyWith(isOffline: true);
    }
  }

  Future<void> syncCatalog() async {
    try {
      final lastProd = await db.readJson(_lastProdSyncKey);
      final prodRes = await api.syncProducts(updatedAfter: lastProd?['ts']?.toString());
      final prodItems = (prodRes['items'] as List?)?.whereType<Map<String, dynamic>>().toList() ?? const [];
      if (prodItems.isNotEmpty) {
        await db.upsertProducts(prodItems);
      }
      if (prodRes['synced_at'] != null) {
        await db.saveJson(_lastProdSyncKey, {'ts': prodRes['synced_at']});
      }

      final lastCust = await db.readJson(_lastCustSyncKey);
      final custRes = await api.syncCustomers(updatedAfter: lastCust?['ts']?.toString());
      final custItems = (custRes['items'] as List?)?.whereType<Map<String, dynamic>>().toList() ?? const [];
      if (custItems.isNotEmpty) {
        await db.upsertCustomers(custItems);
      }
      if (custRes['synced_at'] != null) {
        await db.saveJson(_lastCustSyncKey, {'ts': custRes['synced_at']});
      }

      final prodCount = await db.countUniqueProducts();
      final custCount = await db.countCustomers();
      state = state.copyWith(
        cachedProductsCount: prodCount,
        cachedCustomersCount: custCount,
      );
    } catch (_) {}
  }

  Future<bool> saveBusinessType(String businessType) async {
    state = state.copyWith(isLoading: true, clearError: true);
    try {
      await api.updateBusinessType(businessType);
      await refreshAll();
      state = state.copyWith(isLoading: false, needsBusinessTypeSetup: false);
      return true;
    } catch (_) {
      state = state.copyWith(isLoading: false, error: 'ব্যবসার ধরন সংরক্ষণ করা যায়নি।');
      return false;
    }
  }

  Future<bool> saveHomeTiles({List<String>? tiles, bool resetDefault = false}) async {
    try {
      await api.updateHomeTiles(tiles: tiles, resetDefault: resetDefault);
      await refreshAll();
      return true;
    } catch (_) {
      return false;
    }
  }

  String _hashPin(String pin) => sha256.convert(utf8.encode('dos_pin_v1_$pin')).toString();

  Future<bool> verifyPin(String pin) async {
    if (!state.isOffline) {
      try {
        final ok = await api.verifyPin(pin);
        if (ok) {
          await storage.write(key: _pinHashKey, value: _hashPin(pin));
          state = state.copyWith(pinUnlocked: true, clearError: true);
          return true;
        }
      } catch (_) {}
    }
    final localHash = await storage.read(key: _pinHashKey);
    if (localHash != null && localHash == _hashPin(pin)) {
      state = state.copyWith(pinUnlocked: true, clearError: true);
      return true;
    }
    return false;
  }

  Future<bool> setupPin(String pin) async {
    try {
      final res = await api.setPin(pin: pin);
      if (res['success'] == true) {
        await storage.write(key: _pinHashKey, value: _hashPin(pin));
        await refreshAll();
        state = state.copyWith(pinRequired: true, pinUnlocked: true);
        return true;
      }
    } catch (_) {}
    return false;
  }

  void lockTerminal() {
    if (state.hasPin) {
      state = state.copyWith(pinUnlocked: false);
    }
  }

  void unlockWithBiometric() {
    state = state.copyWith(pinUnlocked: true);
  }

  void openBusinessTypeSelector() {
    state = state.copyWith(needsBusinessTypeSetup: true);
  }

  Future<void> logout() async {
    await api.logout();
    api.setToken(null);
    await storage.delete(key: _tokenKey);
    await storage.delete(key: _pinHashKey);
    await db.clearAllCache();
    state = const AppState(isInitialized: true, isAuthenticated: false);
  }
}

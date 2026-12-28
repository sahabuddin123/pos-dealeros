import 'package:dio/dio.dart';

class MobileApiClient {
  static const String baseUrl = 'https://pos.dealerosbd.xyz/api/mobile/v1';

  final Dio _dio;
  String? _token;

  MobileApiClient({Dio? dio})
      : _dio = dio ??
            Dio(
              BaseOptions(
                baseUrl: baseUrl,
                connectTimeout: const Duration(seconds: 12),
                receiveTimeout: const Duration(seconds: 20),
                headers: const {'Accept': 'application/json'},
              ),
            ) {
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          if (_token != null && _token!.isNotEmpty) {
            options.headers['Authorization'] = 'Bearer $_token';
          }
          handler.next(options);
        },
      ),
    );
  }

  void setToken(String? token) {
    _token = token;
  }

  Future<Map<String, dynamic>> getAuthConfig() async {
    final res = await _dio.get<Map<String, dynamic>>('/auth-config');
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> login({
    required String username,
    required String password,
    String? turnstileToken,
  }) async {
    final res = await _dio.post<Map<String, dynamic>>(
      '/login',
      data: {
        'username': username,
        'password': password,
        'device_name': 'DealerOS-Flutter-Android',
        if (turnstileToken != null && turnstileToken.isNotEmpty) 'cf_turnstile_response': turnstileToken,
      },
    );
    return res.data ?? <String, dynamic>{};
  }

  Future<void> logout() async {
    try {
      await _dio.post('/logout');
    } catch (_) {}
  }

  Future<Map<String, dynamic>> getMe() async {
    final res = await _dio.get<Map<String, dynamic>>('/me');
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> getHomeKpis() async {
    final res = await _dio.get<Map<String, dynamic>>('/home/kpis');
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> updateBusinessType(String businessType) async {
    final res = await _dio.post<Map<String, dynamic>>(
      '/business-type',
      data: {'business_type': businessType},
    );
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> updateHomeTiles({List<String>? tiles, bool resetDefault = false}) async {
    final res = await _dio.post<Map<String, dynamic>>(
      '/home-tiles',
      data: {
        if (tiles != null) 'tiles': tiles,
        'reset_default': resetDefault,
      },
    );
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> syncProducts({String? updatedAfter}) async {
    final res = await _dio.get<Map<String, dynamic>>(
      '/products/sync',
      queryParameters: {
        if (updatedAfter != null && updatedAfter.isNotEmpty) 'updated_after': updatedAfter,
      },
    );
    return res.data ?? <String, dynamic>{};
  }

  Future<Map<String, dynamic>> syncCustomers({String? updatedAfter}) async {
    final res = await _dio.get<Map<String, dynamic>>(
      '/customers/sync',
      queryParameters: {
        if (updatedAfter != null && updatedAfter.isNotEmpty) 'updated_after': updatedAfter,
      },
    );
    return res.data ?? <String, dynamic>{};
  }

  Future<bool> verifyPin(String pin) async {
    final res = await _dio.post<Map<String, dynamic>>('/pin/verify', data: {'pin': pin});
    return res.data?['success'] == true;
  }

  Future<Map<String, dynamic>> setPin({String? pin, bool disable = false}) async {
    final res = await _dio.post<Map<String, dynamic>>(
      '/pin/set',
      data: {'pin': pin, 'disable': disable},
    );
    return res.data ?? <String, dynamic>{};
  }
}

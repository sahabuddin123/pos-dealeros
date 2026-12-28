import 'dart:convert';
import 'dart:io';
import 'package:drift/drift.dart';
import 'package:drift/native.dart';
import 'package:path/path.dart' as p;
import 'package:path_provider/path_provider.dart';

part 'app_database.g.dart';

class CachedProducts extends Table {
  IntColumn get variationId => integer()();
  IntColumn get productId => integer()();
  TextColumn get name => text()();
  TextColumn get sku => text()();
  IntColumn get categoryId => integer().nullable()();
  TextColumn get categoryName => text().withDefault(const Constant(''))();
  TextColumn get brandName => text().withDefault(const Constant(''))();
  TextColumn get unit => text().withDefault(const Constant(''))();
  RealColumn get stock => real().withDefault(const Constant(0))();
  RealColumn get alertQuantity => real().withDefault(const Constant(0))();
  RealColumn get purchasePrice => real().withDefault(const Constant(0))();
  RealColumn get sellingPrice => real().withDefault(const Constant(0))();
  TextColumn get groupPricesJson => text().withDefault(const Constant('[]'))();
  TextColumn get imageUrl => text().withDefault(const Constant(''))();
  TextColumn get updatedAt => text().withDefault(const Constant(''))();

  @override
  Set<Column> get primaryKey => {variationId};
}

class CachedCustomers extends Table {
  IntColumn get id => integer()();
  TextColumn get name => text()();
  TextColumn get businessName => text().withDefault(const Constant(''))();
  TextColumn get mobile => text().withDefault(const Constant(''))();
  RealColumn get totalDue => real().withDefault(const Constant(0))();
  RealColumn get balance => real().withDefault(const Constant(0))();
  TextColumn get updatedAt => text().withDefault(const Constant(''))();

  @override
  Set<Column> get primaryKey => {id};
}

class CachedKeyValues extends Table {
  TextColumn get cacheKey => text()();
  TextColumn get jsonValue => text()();
  DateTimeColumn get savedAt => dateTime().withDefault(currentDateAndTime)();

  @override
  Set<Column> get primaryKey => {cacheKey};
}

@DriftDatabase(tables: [CachedProducts, CachedCustomers, CachedKeyValues])
class AppDatabase extends _$AppDatabase {
  AppDatabase([QueryExecutor? executor]) : super(executor ?? _openConnection());

  @override
  int get schemaVersion => 1;

  Future<void> saveJson(String key, Map<String, dynamic> data) async {
    await into(cachedKeyValues).insertOnConflictUpdate(
      CachedKeyValuesCompanion(
        cacheKey: Value(key),
        jsonValue: Value(jsonEncode(data)),
        savedAt: Value(DateTime.now()),
      ),
    );
  }

  Future<Map<String, dynamic>?> readJson(String key) async {
    final row = await (select(cachedKeyValues)..where((t) => t.cacheKey.equals(key))).getSingleOrNull();
    if (row == null) return null;
    try {
      return jsonDecode(row.jsonValue) as Map<String, dynamic>;
    } catch (_) {
      return null;
    }
  }

  Future<void> upsertProducts(List<Map<String, dynamic>> items) async {
    await batch((b) {
      b.insertAllOnConflictUpdate(
        cachedProducts,
        items.map((item) => CachedProductsCompanion(
          variationId: Value((item['variation_id'] as num).toInt()),
          productId: Value((item['product_id'] as num).toInt()),
          name: Value((item['name'] ?? '').toString()),
          sku: Value((item['sku'] ?? '').toString()),
          categoryId: Value(item['category_id'] == null ? null : (item['category_id'] as num).toInt()),
          categoryName: Value((item['category_name'] ?? '').toString()),
          brandName: Value((item['brand_name'] ?? '').toString()),
          unit: Value((item['unit'] ?? '').toString()),
          stock: Value(((item['stock'] ?? 0) as num).toDouble()),
          alertQuantity: Value(((item['alert_quantity'] ?? 0) as num).toDouble()),
          purchasePrice: Value(((item['purchase_price'] ?? 0) as num).toDouble()),
          sellingPrice: Value(((item['selling_price'] ?? 0) as num).toDouble()),
          groupPricesJson: Value(jsonEncode(item['group_prices'] ?? const [])),
          imageUrl: Value((item['image_url'] ?? '').toString()),
          updatedAt: Value((item['updated_at'] ?? '').toString()),
        )).toList(),
      );
    });
  }

  Future<void> upsertCustomers(List<Map<String, dynamic>> items) async {
    await batch((b) {
      b.insertAllOnConflictUpdate(
        cachedCustomers,
        items.map((item) => CachedCustomersCompanion(
          id: Value((item['id'] as num).toInt()),
          name: Value((item['name'] ?? '').toString()),
          businessName: Value((item['business_name'] ?? '').toString()),
          mobile: Value((item['mobile'] ?? '').toString()),
          totalDue: Value(((item['total_due'] ?? 0) as num).toDouble()),
          balance: Value(((item['balance'] ?? 0) as num).toDouble()),
          updatedAt: Value((item['updated_at'] ?? '').toString()),
        )).toList(),
      );
    });
  }

  Future<int> countUniqueProducts() async {
    final rows = await select(cachedProducts).get();
    return rows.map((e) => e.productId).toSet().length;
  }

  Future<int> countCustomers() async {
    final rows = await select(cachedCustomers).get();
    return rows.length;
  }

  Future<void> clearAllCache() async {
    await delete(cachedProducts).go();
    await delete(cachedCustomers).go();
    await delete(cachedKeyValues).go();
  }
}

LazyDatabase _openConnection() {
  return LazyDatabase(() async {
    final dir = await getApplicationDocumentsDirectory();
    final file = File(p.join(dir.path, 'dealeros_mobile_v1.sqlite'));
    return NativeDatabase.createInBackground(file);
  });
}

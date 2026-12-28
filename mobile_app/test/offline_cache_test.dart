import 'package:drift/native.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:dealeros_mobile/data/db/app_database.dart';

void main() {
  test('Offline Drift SQLite stores and reloads Home KPIs, tiles & 953 products without network', () async {
    final db = AppDatabase(NativeDatabase.memory());
    addTearDown(db.close);

    await db.saveJson('cache_me', {
      'user': {'id': 1, 'first_name': 'আলহাজ্ব আবুল কাশেম', 'role': 'owner'},
      'business': {'id': 3, 'name': 'মেসার্স নুরজাহান এন্টারপ্রাইজ', 'business_type': 'agro_distributor', 'has_pin': false},
      'home_tiles': [
        {'id': 'sell', 'label_bn': 'বিক্রয়', 'icon': 'cart', 'tint': 'green'},
        {'id': 'purchase', 'label_bn': 'ক্রয়', 'icon': 'download', 'tint': 'blue'},
      ],
    });
    await db.saveJson('cache_home_kpis', {
      'ajker_bikri': 48250,
      'mot_baki': 126400,
      'aj_aday': 20700,
      'kom_stock_count': 953,
    });

    final batch = List.generate(
      953,
      (i) => {
        'variation_id': i + 1,
        'product_id': i + 1,
        'name': 'Product ${i + 1}',
        'sku': 'SKU-${i + 1}',
        'stock': 0,
        'selling_price': 100,
      },
    );
    await db.upsertProducts(batch);

    final cachedMe = await db.readJson('cache_me');
    final cachedKpis = await db.readJson('cache_home_kpis');
    final uniqCount = await db.countUniqueProducts();

    expect(cachedMe?['business']?['name'], 'মেসার্স নুরজাহান এন্টারপ্রাইজ');
    expect((cachedMe?['home_tiles'] as List).length, 2);
    expect(cachedKpis?['ajker_bikri'], 48250);
    expect(cachedKpis?['kom_stock_count'], 953);
    expect(uniqCount, 953);
  });
}

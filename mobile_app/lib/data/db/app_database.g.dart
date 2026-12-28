// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'app_database.dart';

// ignore_for_file: type=lint
class $CachedProductsTable extends CachedProducts
    with TableInfo<$CachedProductsTable, CachedProduct> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $CachedProductsTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _variationIdMeta =
      const VerificationMeta('variationId');
  @override
  late final GeneratedColumn<int> variationId = GeneratedColumn<int>(
      'variation_id', aliasedName, false,
      type: DriftSqlType.int, requiredDuringInsert: false);
  static const VerificationMeta _productIdMeta =
      const VerificationMeta('productId');
  @override
  late final GeneratedColumn<int> productId = GeneratedColumn<int>(
      'product_id', aliasedName, false,
      type: DriftSqlType.int, requiredDuringInsert: true);
  static const VerificationMeta _nameMeta = const VerificationMeta('name');
  @override
  late final GeneratedColumn<String> name = GeneratedColumn<String>(
      'name', aliasedName, false,
      type: DriftSqlType.string, requiredDuringInsert: true);
  static const VerificationMeta _skuMeta = const VerificationMeta('sku');
  @override
  late final GeneratedColumn<String> sku = GeneratedColumn<String>(
      'sku', aliasedName, false,
      type: DriftSqlType.string, requiredDuringInsert: true);
  static const VerificationMeta _categoryIdMeta =
      const VerificationMeta('categoryId');
  @override
  late final GeneratedColumn<int> categoryId = GeneratedColumn<int>(
      'category_id', aliasedName, true,
      type: DriftSqlType.int, requiredDuringInsert: false);
  static const VerificationMeta _categoryNameMeta =
      const VerificationMeta('categoryName');
  @override
  late final GeneratedColumn<String> categoryName = GeneratedColumn<String>(
      'category_name', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _brandNameMeta =
      const VerificationMeta('brandName');
  @override
  late final GeneratedColumn<String> brandName = GeneratedColumn<String>(
      'brand_name', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _unitMeta = const VerificationMeta('unit');
  @override
  late final GeneratedColumn<String> unit = GeneratedColumn<String>(
      'unit', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _stockMeta = const VerificationMeta('stock');
  @override
  late final GeneratedColumn<double> stock = GeneratedColumn<double>(
      'stock', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _alertQuantityMeta =
      const VerificationMeta('alertQuantity');
  @override
  late final GeneratedColumn<double> alertQuantity = GeneratedColumn<double>(
      'alert_quantity', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _purchasePriceMeta =
      const VerificationMeta('purchasePrice');
  @override
  late final GeneratedColumn<double> purchasePrice = GeneratedColumn<double>(
      'purchase_price', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _sellingPriceMeta =
      const VerificationMeta('sellingPrice');
  @override
  late final GeneratedColumn<double> sellingPrice = GeneratedColumn<double>(
      'selling_price', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _groupPricesJsonMeta =
      const VerificationMeta('groupPricesJson');
  @override
  late final GeneratedColumn<String> groupPricesJson = GeneratedColumn<String>(
      'group_prices_json', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant('[]'));
  static const VerificationMeta _imageUrlMeta =
      const VerificationMeta('imageUrl');
  @override
  late final GeneratedColumn<String> imageUrl = GeneratedColumn<String>(
      'image_url', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _updatedAtMeta =
      const VerificationMeta('updatedAt');
  @override
  late final GeneratedColumn<String> updatedAt = GeneratedColumn<String>(
      'updated_at', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  @override
  List<GeneratedColumn> get $columns => [
        variationId,
        productId,
        name,
        sku,
        categoryId,
        categoryName,
        brandName,
        unit,
        stock,
        alertQuantity,
        purchasePrice,
        sellingPrice,
        groupPricesJson,
        imageUrl,
        updatedAt
      ];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'cached_products';
  @override
  VerificationContext validateIntegrity(Insertable<CachedProduct> instance,
      {bool isInserting = false}) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('variation_id')) {
      context.handle(
          _variationIdMeta,
          variationId.isAcceptableOrUnknown(
              data['variation_id']!, _variationIdMeta));
    }
    if (data.containsKey('product_id')) {
      context.handle(_productIdMeta,
          productId.isAcceptableOrUnknown(data['product_id']!, _productIdMeta));
    } else if (isInserting) {
      context.missing(_productIdMeta);
    }
    if (data.containsKey('name')) {
      context.handle(
          _nameMeta, name.isAcceptableOrUnknown(data['name']!, _nameMeta));
    } else if (isInserting) {
      context.missing(_nameMeta);
    }
    if (data.containsKey('sku')) {
      context.handle(
          _skuMeta, sku.isAcceptableOrUnknown(data['sku']!, _skuMeta));
    } else if (isInserting) {
      context.missing(_skuMeta);
    }
    if (data.containsKey('category_id')) {
      context.handle(
          _categoryIdMeta,
          categoryId.isAcceptableOrUnknown(
              data['category_id']!, _categoryIdMeta));
    }
    if (data.containsKey('category_name')) {
      context.handle(
          _categoryNameMeta,
          categoryName.isAcceptableOrUnknown(
              data['category_name']!, _categoryNameMeta));
    }
    if (data.containsKey('brand_name')) {
      context.handle(_brandNameMeta,
          brandName.isAcceptableOrUnknown(data['brand_name']!, _brandNameMeta));
    }
    if (data.containsKey('unit')) {
      context.handle(
          _unitMeta, unit.isAcceptableOrUnknown(data['unit']!, _unitMeta));
    }
    if (data.containsKey('stock')) {
      context.handle(
          _stockMeta, stock.isAcceptableOrUnknown(data['stock']!, _stockMeta));
    }
    if (data.containsKey('alert_quantity')) {
      context.handle(
          _alertQuantityMeta,
          alertQuantity.isAcceptableOrUnknown(
              data['alert_quantity']!, _alertQuantityMeta));
    }
    if (data.containsKey('purchase_price')) {
      context.handle(
          _purchasePriceMeta,
          purchasePrice.isAcceptableOrUnknown(
              data['purchase_price']!, _purchasePriceMeta));
    }
    if (data.containsKey('selling_price')) {
      context.handle(
          _sellingPriceMeta,
          sellingPrice.isAcceptableOrUnknown(
              data['selling_price']!, _sellingPriceMeta));
    }
    if (data.containsKey('group_prices_json')) {
      context.handle(
          _groupPricesJsonMeta,
          groupPricesJson.isAcceptableOrUnknown(
              data['group_prices_json']!, _groupPricesJsonMeta));
    }
    if (data.containsKey('image_url')) {
      context.handle(_imageUrlMeta,
          imageUrl.isAcceptableOrUnknown(data['image_url']!, _imageUrlMeta));
    }
    if (data.containsKey('updated_at')) {
      context.handle(_updatedAtMeta,
          updatedAt.isAcceptableOrUnknown(data['updated_at']!, _updatedAtMeta));
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {variationId};
  @override
  CachedProduct map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return CachedProduct(
      variationId: attachedDatabase.typeMapping
          .read(DriftSqlType.int, data['${effectivePrefix}variation_id'])!,
      productId: attachedDatabase.typeMapping
          .read(DriftSqlType.int, data['${effectivePrefix}product_id'])!,
      name: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}name'])!,
      sku: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}sku'])!,
      categoryId: attachedDatabase.typeMapping
          .read(DriftSqlType.int, data['${effectivePrefix}category_id']),
      categoryName: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}category_name'])!,
      brandName: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}brand_name'])!,
      unit: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}unit'])!,
      stock: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}stock'])!,
      alertQuantity: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}alert_quantity'])!,
      purchasePrice: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}purchase_price'])!,
      sellingPrice: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}selling_price'])!,
      groupPricesJson: attachedDatabase.typeMapping.read(
          DriftSqlType.string, data['${effectivePrefix}group_prices_json'])!,
      imageUrl: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}image_url'])!,
      updatedAt: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}updated_at'])!,
    );
  }

  @override
  $CachedProductsTable createAlias(String alias) {
    return $CachedProductsTable(attachedDatabase, alias);
  }
}

class CachedProduct extends DataClass implements Insertable<CachedProduct> {
  final int variationId;
  final int productId;
  final String name;
  final String sku;
  final int? categoryId;
  final String categoryName;
  final String brandName;
  final String unit;
  final double stock;
  final double alertQuantity;
  final double purchasePrice;
  final double sellingPrice;
  final String groupPricesJson;
  final String imageUrl;
  final String updatedAt;
  const CachedProduct(
      {required this.variationId,
      required this.productId,
      required this.name,
      required this.sku,
      this.categoryId,
      required this.categoryName,
      required this.brandName,
      required this.unit,
      required this.stock,
      required this.alertQuantity,
      required this.purchasePrice,
      required this.sellingPrice,
      required this.groupPricesJson,
      required this.imageUrl,
      required this.updatedAt});
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['variation_id'] = Variable<int>(variationId);
    map['product_id'] = Variable<int>(productId);
    map['name'] = Variable<String>(name);
    map['sku'] = Variable<String>(sku);
    if (!nullToAbsent || categoryId != null) {
      map['category_id'] = Variable<int>(categoryId);
    }
    map['category_name'] = Variable<String>(categoryName);
    map['brand_name'] = Variable<String>(brandName);
    map['unit'] = Variable<String>(unit);
    map['stock'] = Variable<double>(stock);
    map['alert_quantity'] = Variable<double>(alertQuantity);
    map['purchase_price'] = Variable<double>(purchasePrice);
    map['selling_price'] = Variable<double>(sellingPrice);
    map['group_prices_json'] = Variable<String>(groupPricesJson);
    map['image_url'] = Variable<String>(imageUrl);
    map['updated_at'] = Variable<String>(updatedAt);
    return map;
  }

  CachedProductsCompanion toCompanion(bool nullToAbsent) {
    return CachedProductsCompanion(
      variationId: Value(variationId),
      productId: Value(productId),
      name: Value(name),
      sku: Value(sku),
      categoryId: categoryId == null && nullToAbsent
          ? const Value.absent()
          : Value(categoryId),
      categoryName: Value(categoryName),
      brandName: Value(brandName),
      unit: Value(unit),
      stock: Value(stock),
      alertQuantity: Value(alertQuantity),
      purchasePrice: Value(purchasePrice),
      sellingPrice: Value(sellingPrice),
      groupPricesJson: Value(groupPricesJson),
      imageUrl: Value(imageUrl),
      updatedAt: Value(updatedAt),
    );
  }

  factory CachedProduct.fromJson(Map<String, dynamic> json,
      {ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return CachedProduct(
      variationId: serializer.fromJson<int>(json['variationId']),
      productId: serializer.fromJson<int>(json['productId']),
      name: serializer.fromJson<String>(json['name']),
      sku: serializer.fromJson<String>(json['sku']),
      categoryId: serializer.fromJson<int?>(json['categoryId']),
      categoryName: serializer.fromJson<String>(json['categoryName']),
      brandName: serializer.fromJson<String>(json['brandName']),
      unit: serializer.fromJson<String>(json['unit']),
      stock: serializer.fromJson<double>(json['stock']),
      alertQuantity: serializer.fromJson<double>(json['alertQuantity']),
      purchasePrice: serializer.fromJson<double>(json['purchasePrice']),
      sellingPrice: serializer.fromJson<double>(json['sellingPrice']),
      groupPricesJson: serializer.fromJson<String>(json['groupPricesJson']),
      imageUrl: serializer.fromJson<String>(json['imageUrl']),
      updatedAt: serializer.fromJson<String>(json['updatedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'variationId': serializer.toJson<int>(variationId),
      'productId': serializer.toJson<int>(productId),
      'name': serializer.toJson<String>(name),
      'sku': serializer.toJson<String>(sku),
      'categoryId': serializer.toJson<int?>(categoryId),
      'categoryName': serializer.toJson<String>(categoryName),
      'brandName': serializer.toJson<String>(brandName),
      'unit': serializer.toJson<String>(unit),
      'stock': serializer.toJson<double>(stock),
      'alertQuantity': serializer.toJson<double>(alertQuantity),
      'purchasePrice': serializer.toJson<double>(purchasePrice),
      'sellingPrice': serializer.toJson<double>(sellingPrice),
      'groupPricesJson': serializer.toJson<String>(groupPricesJson),
      'imageUrl': serializer.toJson<String>(imageUrl),
      'updatedAt': serializer.toJson<String>(updatedAt),
    };
  }

  CachedProduct copyWith(
          {int? variationId,
          int? productId,
          String? name,
          String? sku,
          Value<int?> categoryId = const Value.absent(),
          String? categoryName,
          String? brandName,
          String? unit,
          double? stock,
          double? alertQuantity,
          double? purchasePrice,
          double? sellingPrice,
          String? groupPricesJson,
          String? imageUrl,
          String? updatedAt}) =>
      CachedProduct(
        variationId: variationId ?? this.variationId,
        productId: productId ?? this.productId,
        name: name ?? this.name,
        sku: sku ?? this.sku,
        categoryId: categoryId.present ? categoryId.value : this.categoryId,
        categoryName: categoryName ?? this.categoryName,
        brandName: brandName ?? this.brandName,
        unit: unit ?? this.unit,
        stock: stock ?? this.stock,
        alertQuantity: alertQuantity ?? this.alertQuantity,
        purchasePrice: purchasePrice ?? this.purchasePrice,
        sellingPrice: sellingPrice ?? this.sellingPrice,
        groupPricesJson: groupPricesJson ?? this.groupPricesJson,
        imageUrl: imageUrl ?? this.imageUrl,
        updatedAt: updatedAt ?? this.updatedAt,
      );
  CachedProduct copyWithCompanion(CachedProductsCompanion data) {
    return CachedProduct(
      variationId:
          data.variationId.present ? data.variationId.value : this.variationId,
      productId: data.productId.present ? data.productId.value : this.productId,
      name: data.name.present ? data.name.value : this.name,
      sku: data.sku.present ? data.sku.value : this.sku,
      categoryId:
          data.categoryId.present ? data.categoryId.value : this.categoryId,
      categoryName: data.categoryName.present
          ? data.categoryName.value
          : this.categoryName,
      brandName: data.brandName.present ? data.brandName.value : this.brandName,
      unit: data.unit.present ? data.unit.value : this.unit,
      stock: data.stock.present ? data.stock.value : this.stock,
      alertQuantity: data.alertQuantity.present
          ? data.alertQuantity.value
          : this.alertQuantity,
      purchasePrice: data.purchasePrice.present
          ? data.purchasePrice.value
          : this.purchasePrice,
      sellingPrice: data.sellingPrice.present
          ? data.sellingPrice.value
          : this.sellingPrice,
      groupPricesJson: data.groupPricesJson.present
          ? data.groupPricesJson.value
          : this.groupPricesJson,
      imageUrl: data.imageUrl.present ? data.imageUrl.value : this.imageUrl,
      updatedAt: data.updatedAt.present ? data.updatedAt.value : this.updatedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('CachedProduct(')
          ..write('variationId: $variationId, ')
          ..write('productId: $productId, ')
          ..write('name: $name, ')
          ..write('sku: $sku, ')
          ..write('categoryId: $categoryId, ')
          ..write('categoryName: $categoryName, ')
          ..write('brandName: $brandName, ')
          ..write('unit: $unit, ')
          ..write('stock: $stock, ')
          ..write('alertQuantity: $alertQuantity, ')
          ..write('purchasePrice: $purchasePrice, ')
          ..write('sellingPrice: $sellingPrice, ')
          ..write('groupPricesJson: $groupPricesJson, ')
          ..write('imageUrl: $imageUrl, ')
          ..write('updatedAt: $updatedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(
      variationId,
      productId,
      name,
      sku,
      categoryId,
      categoryName,
      brandName,
      unit,
      stock,
      alertQuantity,
      purchasePrice,
      sellingPrice,
      groupPricesJson,
      imageUrl,
      updatedAt);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is CachedProduct &&
          other.variationId == this.variationId &&
          other.productId == this.productId &&
          other.name == this.name &&
          other.sku == this.sku &&
          other.categoryId == this.categoryId &&
          other.categoryName == this.categoryName &&
          other.brandName == this.brandName &&
          other.unit == this.unit &&
          other.stock == this.stock &&
          other.alertQuantity == this.alertQuantity &&
          other.purchasePrice == this.purchasePrice &&
          other.sellingPrice == this.sellingPrice &&
          other.groupPricesJson == this.groupPricesJson &&
          other.imageUrl == this.imageUrl &&
          other.updatedAt == this.updatedAt);
}

class CachedProductsCompanion extends UpdateCompanion<CachedProduct> {
  final Value<int> variationId;
  final Value<int> productId;
  final Value<String> name;
  final Value<String> sku;
  final Value<int?> categoryId;
  final Value<String> categoryName;
  final Value<String> brandName;
  final Value<String> unit;
  final Value<double> stock;
  final Value<double> alertQuantity;
  final Value<double> purchasePrice;
  final Value<double> sellingPrice;
  final Value<String> groupPricesJson;
  final Value<String> imageUrl;
  final Value<String> updatedAt;
  const CachedProductsCompanion({
    this.variationId = const Value.absent(),
    this.productId = const Value.absent(),
    this.name = const Value.absent(),
    this.sku = const Value.absent(),
    this.categoryId = const Value.absent(),
    this.categoryName = const Value.absent(),
    this.brandName = const Value.absent(),
    this.unit = const Value.absent(),
    this.stock = const Value.absent(),
    this.alertQuantity = const Value.absent(),
    this.purchasePrice = const Value.absent(),
    this.sellingPrice = const Value.absent(),
    this.groupPricesJson = const Value.absent(),
    this.imageUrl = const Value.absent(),
    this.updatedAt = const Value.absent(),
  });
  CachedProductsCompanion.insert({
    this.variationId = const Value.absent(),
    required int productId,
    required String name,
    required String sku,
    this.categoryId = const Value.absent(),
    this.categoryName = const Value.absent(),
    this.brandName = const Value.absent(),
    this.unit = const Value.absent(),
    this.stock = const Value.absent(),
    this.alertQuantity = const Value.absent(),
    this.purchasePrice = const Value.absent(),
    this.sellingPrice = const Value.absent(),
    this.groupPricesJson = const Value.absent(),
    this.imageUrl = const Value.absent(),
    this.updatedAt = const Value.absent(),
  })  : productId = Value(productId),
        name = Value(name),
        sku = Value(sku);
  static Insertable<CachedProduct> custom({
    Expression<int>? variationId,
    Expression<int>? productId,
    Expression<String>? name,
    Expression<String>? sku,
    Expression<int>? categoryId,
    Expression<String>? categoryName,
    Expression<String>? brandName,
    Expression<String>? unit,
    Expression<double>? stock,
    Expression<double>? alertQuantity,
    Expression<double>? purchasePrice,
    Expression<double>? sellingPrice,
    Expression<String>? groupPricesJson,
    Expression<String>? imageUrl,
    Expression<String>? updatedAt,
  }) {
    return RawValuesInsertable({
      if (variationId != null) 'variation_id': variationId,
      if (productId != null) 'product_id': productId,
      if (name != null) 'name': name,
      if (sku != null) 'sku': sku,
      if (categoryId != null) 'category_id': categoryId,
      if (categoryName != null) 'category_name': categoryName,
      if (brandName != null) 'brand_name': brandName,
      if (unit != null) 'unit': unit,
      if (stock != null) 'stock': stock,
      if (alertQuantity != null) 'alert_quantity': alertQuantity,
      if (purchasePrice != null) 'purchase_price': purchasePrice,
      if (sellingPrice != null) 'selling_price': sellingPrice,
      if (groupPricesJson != null) 'group_prices_json': groupPricesJson,
      if (imageUrl != null) 'image_url': imageUrl,
      if (updatedAt != null) 'updated_at': updatedAt,
    });
  }

  CachedProductsCompanion copyWith(
      {Value<int>? variationId,
      Value<int>? productId,
      Value<String>? name,
      Value<String>? sku,
      Value<int?>? categoryId,
      Value<String>? categoryName,
      Value<String>? brandName,
      Value<String>? unit,
      Value<double>? stock,
      Value<double>? alertQuantity,
      Value<double>? purchasePrice,
      Value<double>? sellingPrice,
      Value<String>? groupPricesJson,
      Value<String>? imageUrl,
      Value<String>? updatedAt}) {
    return CachedProductsCompanion(
      variationId: variationId ?? this.variationId,
      productId: productId ?? this.productId,
      name: name ?? this.name,
      sku: sku ?? this.sku,
      categoryId: categoryId ?? this.categoryId,
      categoryName: categoryName ?? this.categoryName,
      brandName: brandName ?? this.brandName,
      unit: unit ?? this.unit,
      stock: stock ?? this.stock,
      alertQuantity: alertQuantity ?? this.alertQuantity,
      purchasePrice: purchasePrice ?? this.purchasePrice,
      sellingPrice: sellingPrice ?? this.sellingPrice,
      groupPricesJson: groupPricesJson ?? this.groupPricesJson,
      imageUrl: imageUrl ?? this.imageUrl,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (variationId.present) {
      map['variation_id'] = Variable<int>(variationId.value);
    }
    if (productId.present) {
      map['product_id'] = Variable<int>(productId.value);
    }
    if (name.present) {
      map['name'] = Variable<String>(name.value);
    }
    if (sku.present) {
      map['sku'] = Variable<String>(sku.value);
    }
    if (categoryId.present) {
      map['category_id'] = Variable<int>(categoryId.value);
    }
    if (categoryName.present) {
      map['category_name'] = Variable<String>(categoryName.value);
    }
    if (brandName.present) {
      map['brand_name'] = Variable<String>(brandName.value);
    }
    if (unit.present) {
      map['unit'] = Variable<String>(unit.value);
    }
    if (stock.present) {
      map['stock'] = Variable<double>(stock.value);
    }
    if (alertQuantity.present) {
      map['alert_quantity'] = Variable<double>(alertQuantity.value);
    }
    if (purchasePrice.present) {
      map['purchase_price'] = Variable<double>(purchasePrice.value);
    }
    if (sellingPrice.present) {
      map['selling_price'] = Variable<double>(sellingPrice.value);
    }
    if (groupPricesJson.present) {
      map['group_prices_json'] = Variable<String>(groupPricesJson.value);
    }
    if (imageUrl.present) {
      map['image_url'] = Variable<String>(imageUrl.value);
    }
    if (updatedAt.present) {
      map['updated_at'] = Variable<String>(updatedAt.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('CachedProductsCompanion(')
          ..write('variationId: $variationId, ')
          ..write('productId: $productId, ')
          ..write('name: $name, ')
          ..write('sku: $sku, ')
          ..write('categoryId: $categoryId, ')
          ..write('categoryName: $categoryName, ')
          ..write('brandName: $brandName, ')
          ..write('unit: $unit, ')
          ..write('stock: $stock, ')
          ..write('alertQuantity: $alertQuantity, ')
          ..write('purchasePrice: $purchasePrice, ')
          ..write('sellingPrice: $sellingPrice, ')
          ..write('groupPricesJson: $groupPricesJson, ')
          ..write('imageUrl: $imageUrl, ')
          ..write('updatedAt: $updatedAt')
          ..write(')'))
        .toString();
  }
}

class $CachedCustomersTable extends CachedCustomers
    with TableInfo<$CachedCustomersTable, CachedCustomer> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $CachedCustomersTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _idMeta = const VerificationMeta('id');
  @override
  late final GeneratedColumn<int> id = GeneratedColumn<int>(
      'id', aliasedName, false,
      type: DriftSqlType.int, requiredDuringInsert: false);
  static const VerificationMeta _nameMeta = const VerificationMeta('name');
  @override
  late final GeneratedColumn<String> name = GeneratedColumn<String>(
      'name', aliasedName, false,
      type: DriftSqlType.string, requiredDuringInsert: true);
  static const VerificationMeta _businessNameMeta =
      const VerificationMeta('businessName');
  @override
  late final GeneratedColumn<String> businessName = GeneratedColumn<String>(
      'business_name', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _mobileMeta = const VerificationMeta('mobile');
  @override
  late final GeneratedColumn<String> mobile = GeneratedColumn<String>(
      'mobile', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  static const VerificationMeta _totalDueMeta =
      const VerificationMeta('totalDue');
  @override
  late final GeneratedColumn<double> totalDue = GeneratedColumn<double>(
      'total_due', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _balanceMeta =
      const VerificationMeta('balance');
  @override
  late final GeneratedColumn<double> balance = GeneratedColumn<double>(
      'balance', aliasedName, false,
      type: DriftSqlType.double,
      requiredDuringInsert: false,
      defaultValue: const Constant(0));
  static const VerificationMeta _updatedAtMeta =
      const VerificationMeta('updatedAt');
  @override
  late final GeneratedColumn<String> updatedAt = GeneratedColumn<String>(
      'updated_at', aliasedName, false,
      type: DriftSqlType.string,
      requiredDuringInsert: false,
      defaultValue: const Constant(''));
  @override
  List<GeneratedColumn> get $columns =>
      [id, name, businessName, mobile, totalDue, balance, updatedAt];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'cached_customers';
  @override
  VerificationContext validateIntegrity(Insertable<CachedCustomer> instance,
      {bool isInserting = false}) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('id')) {
      context.handle(_idMeta, id.isAcceptableOrUnknown(data['id']!, _idMeta));
    }
    if (data.containsKey('name')) {
      context.handle(
          _nameMeta, name.isAcceptableOrUnknown(data['name']!, _nameMeta));
    } else if (isInserting) {
      context.missing(_nameMeta);
    }
    if (data.containsKey('business_name')) {
      context.handle(
          _businessNameMeta,
          businessName.isAcceptableOrUnknown(
              data['business_name']!, _businessNameMeta));
    }
    if (data.containsKey('mobile')) {
      context.handle(_mobileMeta,
          mobile.isAcceptableOrUnknown(data['mobile']!, _mobileMeta));
    }
    if (data.containsKey('total_due')) {
      context.handle(_totalDueMeta,
          totalDue.isAcceptableOrUnknown(data['total_due']!, _totalDueMeta));
    }
    if (data.containsKey('balance')) {
      context.handle(_balanceMeta,
          balance.isAcceptableOrUnknown(data['balance']!, _balanceMeta));
    }
    if (data.containsKey('updated_at')) {
      context.handle(_updatedAtMeta,
          updatedAt.isAcceptableOrUnknown(data['updated_at']!, _updatedAtMeta));
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {id};
  @override
  CachedCustomer map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return CachedCustomer(
      id: attachedDatabase.typeMapping
          .read(DriftSqlType.int, data['${effectivePrefix}id'])!,
      name: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}name'])!,
      businessName: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}business_name'])!,
      mobile: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}mobile'])!,
      totalDue: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}total_due'])!,
      balance: attachedDatabase.typeMapping
          .read(DriftSqlType.double, data['${effectivePrefix}balance'])!,
      updatedAt: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}updated_at'])!,
    );
  }

  @override
  $CachedCustomersTable createAlias(String alias) {
    return $CachedCustomersTable(attachedDatabase, alias);
  }
}

class CachedCustomer extends DataClass implements Insertable<CachedCustomer> {
  final int id;
  final String name;
  final String businessName;
  final String mobile;
  final double totalDue;
  final double balance;
  final String updatedAt;
  const CachedCustomer(
      {required this.id,
      required this.name,
      required this.businessName,
      required this.mobile,
      required this.totalDue,
      required this.balance,
      required this.updatedAt});
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['id'] = Variable<int>(id);
    map['name'] = Variable<String>(name);
    map['business_name'] = Variable<String>(businessName);
    map['mobile'] = Variable<String>(mobile);
    map['total_due'] = Variable<double>(totalDue);
    map['balance'] = Variable<double>(balance);
    map['updated_at'] = Variable<String>(updatedAt);
    return map;
  }

  CachedCustomersCompanion toCompanion(bool nullToAbsent) {
    return CachedCustomersCompanion(
      id: Value(id),
      name: Value(name),
      businessName: Value(businessName),
      mobile: Value(mobile),
      totalDue: Value(totalDue),
      balance: Value(balance),
      updatedAt: Value(updatedAt),
    );
  }

  factory CachedCustomer.fromJson(Map<String, dynamic> json,
      {ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return CachedCustomer(
      id: serializer.fromJson<int>(json['id']),
      name: serializer.fromJson<String>(json['name']),
      businessName: serializer.fromJson<String>(json['businessName']),
      mobile: serializer.fromJson<String>(json['mobile']),
      totalDue: serializer.fromJson<double>(json['totalDue']),
      balance: serializer.fromJson<double>(json['balance']),
      updatedAt: serializer.fromJson<String>(json['updatedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'id': serializer.toJson<int>(id),
      'name': serializer.toJson<String>(name),
      'businessName': serializer.toJson<String>(businessName),
      'mobile': serializer.toJson<String>(mobile),
      'totalDue': serializer.toJson<double>(totalDue),
      'balance': serializer.toJson<double>(balance),
      'updatedAt': serializer.toJson<String>(updatedAt),
    };
  }

  CachedCustomer copyWith(
          {int? id,
          String? name,
          String? businessName,
          String? mobile,
          double? totalDue,
          double? balance,
          String? updatedAt}) =>
      CachedCustomer(
        id: id ?? this.id,
        name: name ?? this.name,
        businessName: businessName ?? this.businessName,
        mobile: mobile ?? this.mobile,
        totalDue: totalDue ?? this.totalDue,
        balance: balance ?? this.balance,
        updatedAt: updatedAt ?? this.updatedAt,
      );
  CachedCustomer copyWithCompanion(CachedCustomersCompanion data) {
    return CachedCustomer(
      id: data.id.present ? data.id.value : this.id,
      name: data.name.present ? data.name.value : this.name,
      businessName: data.businessName.present
          ? data.businessName.value
          : this.businessName,
      mobile: data.mobile.present ? data.mobile.value : this.mobile,
      totalDue: data.totalDue.present ? data.totalDue.value : this.totalDue,
      balance: data.balance.present ? data.balance.value : this.balance,
      updatedAt: data.updatedAt.present ? data.updatedAt.value : this.updatedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('CachedCustomer(')
          ..write('id: $id, ')
          ..write('name: $name, ')
          ..write('businessName: $businessName, ')
          ..write('mobile: $mobile, ')
          ..write('totalDue: $totalDue, ')
          ..write('balance: $balance, ')
          ..write('updatedAt: $updatedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode =>
      Object.hash(id, name, businessName, mobile, totalDue, balance, updatedAt);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is CachedCustomer &&
          other.id == this.id &&
          other.name == this.name &&
          other.businessName == this.businessName &&
          other.mobile == this.mobile &&
          other.totalDue == this.totalDue &&
          other.balance == this.balance &&
          other.updatedAt == this.updatedAt);
}

class CachedCustomersCompanion extends UpdateCompanion<CachedCustomer> {
  final Value<int> id;
  final Value<String> name;
  final Value<String> businessName;
  final Value<String> mobile;
  final Value<double> totalDue;
  final Value<double> balance;
  final Value<String> updatedAt;
  const CachedCustomersCompanion({
    this.id = const Value.absent(),
    this.name = const Value.absent(),
    this.businessName = const Value.absent(),
    this.mobile = const Value.absent(),
    this.totalDue = const Value.absent(),
    this.balance = const Value.absent(),
    this.updatedAt = const Value.absent(),
  });
  CachedCustomersCompanion.insert({
    this.id = const Value.absent(),
    required String name,
    this.businessName = const Value.absent(),
    this.mobile = const Value.absent(),
    this.totalDue = const Value.absent(),
    this.balance = const Value.absent(),
    this.updatedAt = const Value.absent(),
  }) : name = Value(name);
  static Insertable<CachedCustomer> custom({
    Expression<int>? id,
    Expression<String>? name,
    Expression<String>? businessName,
    Expression<String>? mobile,
    Expression<double>? totalDue,
    Expression<double>? balance,
    Expression<String>? updatedAt,
  }) {
    return RawValuesInsertable({
      if (id != null) 'id': id,
      if (name != null) 'name': name,
      if (businessName != null) 'business_name': businessName,
      if (mobile != null) 'mobile': mobile,
      if (totalDue != null) 'total_due': totalDue,
      if (balance != null) 'balance': balance,
      if (updatedAt != null) 'updated_at': updatedAt,
    });
  }

  CachedCustomersCompanion copyWith(
      {Value<int>? id,
      Value<String>? name,
      Value<String>? businessName,
      Value<String>? mobile,
      Value<double>? totalDue,
      Value<double>? balance,
      Value<String>? updatedAt}) {
    return CachedCustomersCompanion(
      id: id ?? this.id,
      name: name ?? this.name,
      businessName: businessName ?? this.businessName,
      mobile: mobile ?? this.mobile,
      totalDue: totalDue ?? this.totalDue,
      balance: balance ?? this.balance,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (id.present) {
      map['id'] = Variable<int>(id.value);
    }
    if (name.present) {
      map['name'] = Variable<String>(name.value);
    }
    if (businessName.present) {
      map['business_name'] = Variable<String>(businessName.value);
    }
    if (mobile.present) {
      map['mobile'] = Variable<String>(mobile.value);
    }
    if (totalDue.present) {
      map['total_due'] = Variable<double>(totalDue.value);
    }
    if (balance.present) {
      map['balance'] = Variable<double>(balance.value);
    }
    if (updatedAt.present) {
      map['updated_at'] = Variable<String>(updatedAt.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('CachedCustomersCompanion(')
          ..write('id: $id, ')
          ..write('name: $name, ')
          ..write('businessName: $businessName, ')
          ..write('mobile: $mobile, ')
          ..write('totalDue: $totalDue, ')
          ..write('balance: $balance, ')
          ..write('updatedAt: $updatedAt')
          ..write(')'))
        .toString();
  }
}

class $CachedKeyValuesTable extends CachedKeyValues
    with TableInfo<$CachedKeyValuesTable, CachedKeyValue> {
  @override
  final GeneratedDatabase attachedDatabase;
  final String? _alias;
  $CachedKeyValuesTable(this.attachedDatabase, [this._alias]);
  static const VerificationMeta _cacheKeyMeta =
      const VerificationMeta('cacheKey');
  @override
  late final GeneratedColumn<String> cacheKey = GeneratedColumn<String>(
      'cache_key', aliasedName, false,
      type: DriftSqlType.string, requiredDuringInsert: true);
  static const VerificationMeta _jsonValueMeta =
      const VerificationMeta('jsonValue');
  @override
  late final GeneratedColumn<String> jsonValue = GeneratedColumn<String>(
      'json_value', aliasedName, false,
      type: DriftSqlType.string, requiredDuringInsert: true);
  static const VerificationMeta _savedAtMeta =
      const VerificationMeta('savedAt');
  @override
  late final GeneratedColumn<DateTime> savedAt = GeneratedColumn<DateTime>(
      'saved_at', aliasedName, false,
      type: DriftSqlType.dateTime,
      requiredDuringInsert: false,
      defaultValue: currentDateAndTime);
  @override
  List<GeneratedColumn> get $columns => [cacheKey, jsonValue, savedAt];
  @override
  String get aliasedName => _alias ?? actualTableName;
  @override
  String get actualTableName => $name;
  static const String $name = 'cached_key_values';
  @override
  VerificationContext validateIntegrity(Insertable<CachedKeyValue> instance,
      {bool isInserting = false}) {
    final context = VerificationContext();
    final data = instance.toColumns(true);
    if (data.containsKey('cache_key')) {
      context.handle(_cacheKeyMeta,
          cacheKey.isAcceptableOrUnknown(data['cache_key']!, _cacheKeyMeta));
    } else if (isInserting) {
      context.missing(_cacheKeyMeta);
    }
    if (data.containsKey('json_value')) {
      context.handle(_jsonValueMeta,
          jsonValue.isAcceptableOrUnknown(data['json_value']!, _jsonValueMeta));
    } else if (isInserting) {
      context.missing(_jsonValueMeta);
    }
    if (data.containsKey('saved_at')) {
      context.handle(_savedAtMeta,
          savedAt.isAcceptableOrUnknown(data['saved_at']!, _savedAtMeta));
    }
    return context;
  }

  @override
  Set<GeneratedColumn> get $primaryKey => {cacheKey};
  @override
  CachedKeyValue map(Map<String, dynamic> data, {String? tablePrefix}) {
    final effectivePrefix = tablePrefix != null ? '$tablePrefix.' : '';
    return CachedKeyValue(
      cacheKey: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}cache_key'])!,
      jsonValue: attachedDatabase.typeMapping
          .read(DriftSqlType.string, data['${effectivePrefix}json_value'])!,
      savedAt: attachedDatabase.typeMapping
          .read(DriftSqlType.dateTime, data['${effectivePrefix}saved_at'])!,
    );
  }

  @override
  $CachedKeyValuesTable createAlias(String alias) {
    return $CachedKeyValuesTable(attachedDatabase, alias);
  }
}

class CachedKeyValue extends DataClass implements Insertable<CachedKeyValue> {
  final String cacheKey;
  final String jsonValue;
  final DateTime savedAt;
  const CachedKeyValue(
      {required this.cacheKey, required this.jsonValue, required this.savedAt});
  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    map['cache_key'] = Variable<String>(cacheKey);
    map['json_value'] = Variable<String>(jsonValue);
    map['saved_at'] = Variable<DateTime>(savedAt);
    return map;
  }

  CachedKeyValuesCompanion toCompanion(bool nullToAbsent) {
    return CachedKeyValuesCompanion(
      cacheKey: Value(cacheKey),
      jsonValue: Value(jsonValue),
      savedAt: Value(savedAt),
    );
  }

  factory CachedKeyValue.fromJson(Map<String, dynamic> json,
      {ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return CachedKeyValue(
      cacheKey: serializer.fromJson<String>(json['cacheKey']),
      jsonValue: serializer.fromJson<String>(json['jsonValue']),
      savedAt: serializer.fromJson<DateTime>(json['savedAt']),
    );
  }
  @override
  Map<String, dynamic> toJson({ValueSerializer? serializer}) {
    serializer ??= driftRuntimeOptions.defaultSerializer;
    return <String, dynamic>{
      'cacheKey': serializer.toJson<String>(cacheKey),
      'jsonValue': serializer.toJson<String>(jsonValue),
      'savedAt': serializer.toJson<DateTime>(savedAt),
    };
  }

  CachedKeyValue copyWith(
          {String? cacheKey, String? jsonValue, DateTime? savedAt}) =>
      CachedKeyValue(
        cacheKey: cacheKey ?? this.cacheKey,
        jsonValue: jsonValue ?? this.jsonValue,
        savedAt: savedAt ?? this.savedAt,
      );
  CachedKeyValue copyWithCompanion(CachedKeyValuesCompanion data) {
    return CachedKeyValue(
      cacheKey: data.cacheKey.present ? data.cacheKey.value : this.cacheKey,
      jsonValue: data.jsonValue.present ? data.jsonValue.value : this.jsonValue,
      savedAt: data.savedAt.present ? data.savedAt.value : this.savedAt,
    );
  }

  @override
  String toString() {
    return (StringBuffer('CachedKeyValue(')
          ..write('cacheKey: $cacheKey, ')
          ..write('jsonValue: $jsonValue, ')
          ..write('savedAt: $savedAt')
          ..write(')'))
        .toString();
  }

  @override
  int get hashCode => Object.hash(cacheKey, jsonValue, savedAt);
  @override
  bool operator ==(Object other) =>
      identical(this, other) ||
      (other is CachedKeyValue &&
          other.cacheKey == this.cacheKey &&
          other.jsonValue == this.jsonValue &&
          other.savedAt == this.savedAt);
}

class CachedKeyValuesCompanion extends UpdateCompanion<CachedKeyValue> {
  final Value<String> cacheKey;
  final Value<String> jsonValue;
  final Value<DateTime> savedAt;
  final Value<int> rowid;
  const CachedKeyValuesCompanion({
    this.cacheKey = const Value.absent(),
    this.jsonValue = const Value.absent(),
    this.savedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  });
  CachedKeyValuesCompanion.insert({
    required String cacheKey,
    required String jsonValue,
    this.savedAt = const Value.absent(),
    this.rowid = const Value.absent(),
  })  : cacheKey = Value(cacheKey),
        jsonValue = Value(jsonValue);
  static Insertable<CachedKeyValue> custom({
    Expression<String>? cacheKey,
    Expression<String>? jsonValue,
    Expression<DateTime>? savedAt,
    Expression<int>? rowid,
  }) {
    return RawValuesInsertable({
      if (cacheKey != null) 'cache_key': cacheKey,
      if (jsonValue != null) 'json_value': jsonValue,
      if (savedAt != null) 'saved_at': savedAt,
      if (rowid != null) 'rowid': rowid,
    });
  }

  CachedKeyValuesCompanion copyWith(
      {Value<String>? cacheKey,
      Value<String>? jsonValue,
      Value<DateTime>? savedAt,
      Value<int>? rowid}) {
    return CachedKeyValuesCompanion(
      cacheKey: cacheKey ?? this.cacheKey,
      jsonValue: jsonValue ?? this.jsonValue,
      savedAt: savedAt ?? this.savedAt,
      rowid: rowid ?? this.rowid,
    );
  }

  @override
  Map<String, Expression> toColumns(bool nullToAbsent) {
    final map = <String, Expression>{};
    if (cacheKey.present) {
      map['cache_key'] = Variable<String>(cacheKey.value);
    }
    if (jsonValue.present) {
      map['json_value'] = Variable<String>(jsonValue.value);
    }
    if (savedAt.present) {
      map['saved_at'] = Variable<DateTime>(savedAt.value);
    }
    if (rowid.present) {
      map['rowid'] = Variable<int>(rowid.value);
    }
    return map;
  }

  @override
  String toString() {
    return (StringBuffer('CachedKeyValuesCompanion(')
          ..write('cacheKey: $cacheKey, ')
          ..write('jsonValue: $jsonValue, ')
          ..write('savedAt: $savedAt, ')
          ..write('rowid: $rowid')
          ..write(')'))
        .toString();
  }
}

abstract class _$AppDatabase extends GeneratedDatabase {
  _$AppDatabase(QueryExecutor e) : super(e);
  $AppDatabaseManager get managers => $AppDatabaseManager(this);
  late final $CachedProductsTable cachedProducts = $CachedProductsTable(this);
  late final $CachedCustomersTable cachedCustomers =
      $CachedCustomersTable(this);
  late final $CachedKeyValuesTable cachedKeyValues =
      $CachedKeyValuesTable(this);
  @override
  Iterable<TableInfo<Table, Object?>> get allTables =>
      allSchemaEntities.whereType<TableInfo<Table, Object?>>();
  @override
  List<DatabaseSchemaEntity> get allSchemaEntities =>
      [cachedProducts, cachedCustomers, cachedKeyValues];
}

typedef $$CachedProductsTableCreateCompanionBuilder = CachedProductsCompanion
    Function({
  Value<int> variationId,
  required int productId,
  required String name,
  required String sku,
  Value<int?> categoryId,
  Value<String> categoryName,
  Value<String> brandName,
  Value<String> unit,
  Value<double> stock,
  Value<double> alertQuantity,
  Value<double> purchasePrice,
  Value<double> sellingPrice,
  Value<String> groupPricesJson,
  Value<String> imageUrl,
  Value<String> updatedAt,
});
typedef $$CachedProductsTableUpdateCompanionBuilder = CachedProductsCompanion
    Function({
  Value<int> variationId,
  Value<int> productId,
  Value<String> name,
  Value<String> sku,
  Value<int?> categoryId,
  Value<String> categoryName,
  Value<String> brandName,
  Value<String> unit,
  Value<double> stock,
  Value<double> alertQuantity,
  Value<double> purchasePrice,
  Value<double> sellingPrice,
  Value<String> groupPricesJson,
  Value<String> imageUrl,
  Value<String> updatedAt,
});

class $$CachedProductsTableFilterComposer
    extends Composer<_$AppDatabase, $CachedProductsTable> {
  $$CachedProductsTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get variationId => $composableBuilder(
      column: $table.variationId, builder: (column) => ColumnFilters(column));

  ColumnFilters<int> get productId => $composableBuilder(
      column: $table.productId, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get name => $composableBuilder(
      column: $table.name, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get sku => $composableBuilder(
      column: $table.sku, builder: (column) => ColumnFilters(column));

  ColumnFilters<int> get categoryId => $composableBuilder(
      column: $table.categoryId, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get categoryName => $composableBuilder(
      column: $table.categoryName, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get brandName => $composableBuilder(
      column: $table.brandName, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get unit => $composableBuilder(
      column: $table.unit, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get stock => $composableBuilder(
      column: $table.stock, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get alertQuantity => $composableBuilder(
      column: $table.alertQuantity, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get purchasePrice => $composableBuilder(
      column: $table.purchasePrice, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get sellingPrice => $composableBuilder(
      column: $table.sellingPrice, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get groupPricesJson => $composableBuilder(
      column: $table.groupPricesJson,
      builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get imageUrl => $composableBuilder(
      column: $table.imageUrl, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get updatedAt => $composableBuilder(
      column: $table.updatedAt, builder: (column) => ColumnFilters(column));
}

class $$CachedProductsTableOrderingComposer
    extends Composer<_$AppDatabase, $CachedProductsTable> {
  $$CachedProductsTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get variationId => $composableBuilder(
      column: $table.variationId, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<int> get productId => $composableBuilder(
      column: $table.productId, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get name => $composableBuilder(
      column: $table.name, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get sku => $composableBuilder(
      column: $table.sku, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<int> get categoryId => $composableBuilder(
      column: $table.categoryId, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get categoryName => $composableBuilder(
      column: $table.categoryName,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get brandName => $composableBuilder(
      column: $table.brandName, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get unit => $composableBuilder(
      column: $table.unit, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get stock => $composableBuilder(
      column: $table.stock, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get alertQuantity => $composableBuilder(
      column: $table.alertQuantity,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get purchasePrice => $composableBuilder(
      column: $table.purchasePrice,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get sellingPrice => $composableBuilder(
      column: $table.sellingPrice,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get groupPricesJson => $composableBuilder(
      column: $table.groupPricesJson,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get imageUrl => $composableBuilder(
      column: $table.imageUrl, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get updatedAt => $composableBuilder(
      column: $table.updatedAt, builder: (column) => ColumnOrderings(column));
}

class $$CachedProductsTableAnnotationComposer
    extends Composer<_$AppDatabase, $CachedProductsTable> {
  $$CachedProductsTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get variationId => $composableBuilder(
      column: $table.variationId, builder: (column) => column);

  GeneratedColumn<int> get productId =>
      $composableBuilder(column: $table.productId, builder: (column) => column);

  GeneratedColumn<String> get name =>
      $composableBuilder(column: $table.name, builder: (column) => column);

  GeneratedColumn<String> get sku =>
      $composableBuilder(column: $table.sku, builder: (column) => column);

  GeneratedColumn<int> get categoryId => $composableBuilder(
      column: $table.categoryId, builder: (column) => column);

  GeneratedColumn<String> get categoryName => $composableBuilder(
      column: $table.categoryName, builder: (column) => column);

  GeneratedColumn<String> get brandName =>
      $composableBuilder(column: $table.brandName, builder: (column) => column);

  GeneratedColumn<String> get unit =>
      $composableBuilder(column: $table.unit, builder: (column) => column);

  GeneratedColumn<double> get stock =>
      $composableBuilder(column: $table.stock, builder: (column) => column);

  GeneratedColumn<double> get alertQuantity => $composableBuilder(
      column: $table.alertQuantity, builder: (column) => column);

  GeneratedColumn<double> get purchasePrice => $composableBuilder(
      column: $table.purchasePrice, builder: (column) => column);

  GeneratedColumn<double> get sellingPrice => $composableBuilder(
      column: $table.sellingPrice, builder: (column) => column);

  GeneratedColumn<String> get groupPricesJson => $composableBuilder(
      column: $table.groupPricesJson, builder: (column) => column);

  GeneratedColumn<String> get imageUrl =>
      $composableBuilder(column: $table.imageUrl, builder: (column) => column);

  GeneratedColumn<String> get updatedAt =>
      $composableBuilder(column: $table.updatedAt, builder: (column) => column);
}

class $$CachedProductsTableTableManager extends RootTableManager<
    _$AppDatabase,
    $CachedProductsTable,
    CachedProduct,
    $$CachedProductsTableFilterComposer,
    $$CachedProductsTableOrderingComposer,
    $$CachedProductsTableAnnotationComposer,
    $$CachedProductsTableCreateCompanionBuilder,
    $$CachedProductsTableUpdateCompanionBuilder,
    (
      CachedProduct,
      BaseReferences<_$AppDatabase, $CachedProductsTable, CachedProduct>
    ),
    CachedProduct,
    PrefetchHooks Function()> {
  $$CachedProductsTableTableManager(
      _$AppDatabase db, $CachedProductsTable table)
      : super(TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$CachedProductsTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$CachedProductsTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$CachedProductsTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback: ({
            Value<int> variationId = const Value.absent(),
            Value<int> productId = const Value.absent(),
            Value<String> name = const Value.absent(),
            Value<String> sku = const Value.absent(),
            Value<int?> categoryId = const Value.absent(),
            Value<String> categoryName = const Value.absent(),
            Value<String> brandName = const Value.absent(),
            Value<String> unit = const Value.absent(),
            Value<double> stock = const Value.absent(),
            Value<double> alertQuantity = const Value.absent(),
            Value<double> purchasePrice = const Value.absent(),
            Value<double> sellingPrice = const Value.absent(),
            Value<String> groupPricesJson = const Value.absent(),
            Value<String> imageUrl = const Value.absent(),
            Value<String> updatedAt = const Value.absent(),
          }) =>
              CachedProductsCompanion(
            variationId: variationId,
            productId: productId,
            name: name,
            sku: sku,
            categoryId: categoryId,
            categoryName: categoryName,
            brandName: brandName,
            unit: unit,
            stock: stock,
            alertQuantity: alertQuantity,
            purchasePrice: purchasePrice,
            sellingPrice: sellingPrice,
            groupPricesJson: groupPricesJson,
            imageUrl: imageUrl,
            updatedAt: updatedAt,
          ),
          createCompanionCallback: ({
            Value<int> variationId = const Value.absent(),
            required int productId,
            required String name,
            required String sku,
            Value<int?> categoryId = const Value.absent(),
            Value<String> categoryName = const Value.absent(),
            Value<String> brandName = const Value.absent(),
            Value<String> unit = const Value.absent(),
            Value<double> stock = const Value.absent(),
            Value<double> alertQuantity = const Value.absent(),
            Value<double> purchasePrice = const Value.absent(),
            Value<double> sellingPrice = const Value.absent(),
            Value<String> groupPricesJson = const Value.absent(),
            Value<String> imageUrl = const Value.absent(),
            Value<String> updatedAt = const Value.absent(),
          }) =>
              CachedProductsCompanion.insert(
            variationId: variationId,
            productId: productId,
            name: name,
            sku: sku,
            categoryId: categoryId,
            categoryName: categoryName,
            brandName: brandName,
            unit: unit,
            stock: stock,
            alertQuantity: alertQuantity,
            purchasePrice: purchasePrice,
            sellingPrice: sellingPrice,
            groupPricesJson: groupPricesJson,
            imageUrl: imageUrl,
            updatedAt: updatedAt,
          ),
          withReferenceMapper: (p0) => p0
              .map((e) => (
                    e.readTable<$CachedProductsTable, CachedProduct>(table),
                    BaseReferences<_$AppDatabase, $CachedProductsTable,
                        CachedProduct>(db, table, e)
                  ))
              .toList(),
          prefetchHooksCallback: null,
        ));
}

typedef $$CachedProductsTableProcessedTableManager = ProcessedTableManager<
    _$AppDatabase,
    $CachedProductsTable,
    CachedProduct,
    $$CachedProductsTableFilterComposer,
    $$CachedProductsTableOrderingComposer,
    $$CachedProductsTableAnnotationComposer,
    $$CachedProductsTableCreateCompanionBuilder,
    $$CachedProductsTableUpdateCompanionBuilder,
    (
      CachedProduct,
      BaseReferences<_$AppDatabase, $CachedProductsTable, CachedProduct>
    ),
    CachedProduct,
    PrefetchHooks Function()>;
typedef $$CachedCustomersTableCreateCompanionBuilder = CachedCustomersCompanion
    Function({
  Value<int> id,
  required String name,
  Value<String> businessName,
  Value<String> mobile,
  Value<double> totalDue,
  Value<double> balance,
  Value<String> updatedAt,
});
typedef $$CachedCustomersTableUpdateCompanionBuilder = CachedCustomersCompanion
    Function({
  Value<int> id,
  Value<String> name,
  Value<String> businessName,
  Value<String> mobile,
  Value<double> totalDue,
  Value<double> balance,
  Value<String> updatedAt,
});

class $$CachedCustomersTableFilterComposer
    extends Composer<_$AppDatabase, $CachedCustomersTable> {
  $$CachedCustomersTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<int> get id => $composableBuilder(
      column: $table.id, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get name => $composableBuilder(
      column: $table.name, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get businessName => $composableBuilder(
      column: $table.businessName, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get mobile => $composableBuilder(
      column: $table.mobile, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get totalDue => $composableBuilder(
      column: $table.totalDue, builder: (column) => ColumnFilters(column));

  ColumnFilters<double> get balance => $composableBuilder(
      column: $table.balance, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get updatedAt => $composableBuilder(
      column: $table.updatedAt, builder: (column) => ColumnFilters(column));
}

class $$CachedCustomersTableOrderingComposer
    extends Composer<_$AppDatabase, $CachedCustomersTable> {
  $$CachedCustomersTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<int> get id => $composableBuilder(
      column: $table.id, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get name => $composableBuilder(
      column: $table.name, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get businessName => $composableBuilder(
      column: $table.businessName,
      builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get mobile => $composableBuilder(
      column: $table.mobile, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get totalDue => $composableBuilder(
      column: $table.totalDue, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<double> get balance => $composableBuilder(
      column: $table.balance, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get updatedAt => $composableBuilder(
      column: $table.updatedAt, builder: (column) => ColumnOrderings(column));
}

class $$CachedCustomersTableAnnotationComposer
    extends Composer<_$AppDatabase, $CachedCustomersTable> {
  $$CachedCustomersTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<int> get id =>
      $composableBuilder(column: $table.id, builder: (column) => column);

  GeneratedColumn<String> get name =>
      $composableBuilder(column: $table.name, builder: (column) => column);

  GeneratedColumn<String> get businessName => $composableBuilder(
      column: $table.businessName, builder: (column) => column);

  GeneratedColumn<String> get mobile =>
      $composableBuilder(column: $table.mobile, builder: (column) => column);

  GeneratedColumn<double> get totalDue =>
      $composableBuilder(column: $table.totalDue, builder: (column) => column);

  GeneratedColumn<double> get balance =>
      $composableBuilder(column: $table.balance, builder: (column) => column);

  GeneratedColumn<String> get updatedAt =>
      $composableBuilder(column: $table.updatedAt, builder: (column) => column);
}

class $$CachedCustomersTableTableManager extends RootTableManager<
    _$AppDatabase,
    $CachedCustomersTable,
    CachedCustomer,
    $$CachedCustomersTableFilterComposer,
    $$CachedCustomersTableOrderingComposer,
    $$CachedCustomersTableAnnotationComposer,
    $$CachedCustomersTableCreateCompanionBuilder,
    $$CachedCustomersTableUpdateCompanionBuilder,
    (
      CachedCustomer,
      BaseReferences<_$AppDatabase, $CachedCustomersTable, CachedCustomer>
    ),
    CachedCustomer,
    PrefetchHooks Function()> {
  $$CachedCustomersTableTableManager(
      _$AppDatabase db, $CachedCustomersTable table)
      : super(TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$CachedCustomersTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$CachedCustomersTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$CachedCustomersTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback: ({
            Value<int> id = const Value.absent(),
            Value<String> name = const Value.absent(),
            Value<String> businessName = const Value.absent(),
            Value<String> mobile = const Value.absent(),
            Value<double> totalDue = const Value.absent(),
            Value<double> balance = const Value.absent(),
            Value<String> updatedAt = const Value.absent(),
          }) =>
              CachedCustomersCompanion(
            id: id,
            name: name,
            businessName: businessName,
            mobile: mobile,
            totalDue: totalDue,
            balance: balance,
            updatedAt: updatedAt,
          ),
          createCompanionCallback: ({
            Value<int> id = const Value.absent(),
            required String name,
            Value<String> businessName = const Value.absent(),
            Value<String> mobile = const Value.absent(),
            Value<double> totalDue = const Value.absent(),
            Value<double> balance = const Value.absent(),
            Value<String> updatedAt = const Value.absent(),
          }) =>
              CachedCustomersCompanion.insert(
            id: id,
            name: name,
            businessName: businessName,
            mobile: mobile,
            totalDue: totalDue,
            balance: balance,
            updatedAt: updatedAt,
          ),
          withReferenceMapper: (p0) => p0
              .map((e) => (
                    e.readTable<$CachedCustomersTable, CachedCustomer>(table),
                    BaseReferences<_$AppDatabase, $CachedCustomersTable,
                        CachedCustomer>(db, table, e)
                  ))
              .toList(),
          prefetchHooksCallback: null,
        ));
}

typedef $$CachedCustomersTableProcessedTableManager = ProcessedTableManager<
    _$AppDatabase,
    $CachedCustomersTable,
    CachedCustomer,
    $$CachedCustomersTableFilterComposer,
    $$CachedCustomersTableOrderingComposer,
    $$CachedCustomersTableAnnotationComposer,
    $$CachedCustomersTableCreateCompanionBuilder,
    $$CachedCustomersTableUpdateCompanionBuilder,
    (
      CachedCustomer,
      BaseReferences<_$AppDatabase, $CachedCustomersTable, CachedCustomer>
    ),
    CachedCustomer,
    PrefetchHooks Function()>;
typedef $$CachedKeyValuesTableCreateCompanionBuilder = CachedKeyValuesCompanion
    Function({
  required String cacheKey,
  required String jsonValue,
  Value<DateTime> savedAt,
  Value<int> rowid,
});
typedef $$CachedKeyValuesTableUpdateCompanionBuilder = CachedKeyValuesCompanion
    Function({
  Value<String> cacheKey,
  Value<String> jsonValue,
  Value<DateTime> savedAt,
  Value<int> rowid,
});

class $$CachedKeyValuesTableFilterComposer
    extends Composer<_$AppDatabase, $CachedKeyValuesTable> {
  $$CachedKeyValuesTableFilterComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnFilters<String> get cacheKey => $composableBuilder(
      column: $table.cacheKey, builder: (column) => ColumnFilters(column));

  ColumnFilters<String> get jsonValue => $composableBuilder(
      column: $table.jsonValue, builder: (column) => ColumnFilters(column));

  ColumnFilters<DateTime> get savedAt => $composableBuilder(
      column: $table.savedAt, builder: (column) => ColumnFilters(column));
}

class $$CachedKeyValuesTableOrderingComposer
    extends Composer<_$AppDatabase, $CachedKeyValuesTable> {
  $$CachedKeyValuesTableOrderingComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  ColumnOrderings<String> get cacheKey => $composableBuilder(
      column: $table.cacheKey, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<String> get jsonValue => $composableBuilder(
      column: $table.jsonValue, builder: (column) => ColumnOrderings(column));

  ColumnOrderings<DateTime> get savedAt => $composableBuilder(
      column: $table.savedAt, builder: (column) => ColumnOrderings(column));
}

class $$CachedKeyValuesTableAnnotationComposer
    extends Composer<_$AppDatabase, $CachedKeyValuesTable> {
  $$CachedKeyValuesTableAnnotationComposer({
    required super.$db,
    required super.$table,
    super.joinBuilder,
    super.$addJoinBuilderToRootComposer,
    super.$removeJoinBuilderFromRootComposer,
  });
  GeneratedColumn<String> get cacheKey =>
      $composableBuilder(column: $table.cacheKey, builder: (column) => column);

  GeneratedColumn<String> get jsonValue =>
      $composableBuilder(column: $table.jsonValue, builder: (column) => column);

  GeneratedColumn<DateTime> get savedAt =>
      $composableBuilder(column: $table.savedAt, builder: (column) => column);
}

class $$CachedKeyValuesTableTableManager extends RootTableManager<
    _$AppDatabase,
    $CachedKeyValuesTable,
    CachedKeyValue,
    $$CachedKeyValuesTableFilterComposer,
    $$CachedKeyValuesTableOrderingComposer,
    $$CachedKeyValuesTableAnnotationComposer,
    $$CachedKeyValuesTableCreateCompanionBuilder,
    $$CachedKeyValuesTableUpdateCompanionBuilder,
    (
      CachedKeyValue,
      BaseReferences<_$AppDatabase, $CachedKeyValuesTable, CachedKeyValue>
    ),
    CachedKeyValue,
    PrefetchHooks Function()> {
  $$CachedKeyValuesTableTableManager(
      _$AppDatabase db, $CachedKeyValuesTable table)
      : super(TableManagerState(
          db: db,
          table: table,
          createFilteringComposer: () =>
              $$CachedKeyValuesTableFilterComposer($db: db, $table: table),
          createOrderingComposer: () =>
              $$CachedKeyValuesTableOrderingComposer($db: db, $table: table),
          createComputedFieldComposer: () =>
              $$CachedKeyValuesTableAnnotationComposer($db: db, $table: table),
          updateCompanionCallback: ({
            Value<String> cacheKey = const Value.absent(),
            Value<String> jsonValue = const Value.absent(),
            Value<DateTime> savedAt = const Value.absent(),
            Value<int> rowid = const Value.absent(),
          }) =>
              CachedKeyValuesCompanion(
            cacheKey: cacheKey,
            jsonValue: jsonValue,
            savedAt: savedAt,
            rowid: rowid,
          ),
          createCompanionCallback: ({
            required String cacheKey,
            required String jsonValue,
            Value<DateTime> savedAt = const Value.absent(),
            Value<int> rowid = const Value.absent(),
          }) =>
              CachedKeyValuesCompanion.insert(
            cacheKey: cacheKey,
            jsonValue: jsonValue,
            savedAt: savedAt,
            rowid: rowid,
          ),
          withReferenceMapper: (p0) => p0
              .map((e) => (
                    e.readTable<$CachedKeyValuesTable, CachedKeyValue>(table),
                    BaseReferences<_$AppDatabase, $CachedKeyValuesTable,
                        CachedKeyValue>(db, table, e)
                  ))
              .toList(),
          prefetchHooksCallback: null,
        ));
}

typedef $$CachedKeyValuesTableProcessedTableManager = ProcessedTableManager<
    _$AppDatabase,
    $CachedKeyValuesTable,
    CachedKeyValue,
    $$CachedKeyValuesTableFilterComposer,
    $$CachedKeyValuesTableOrderingComposer,
    $$CachedKeyValuesTableAnnotationComposer,
    $$CachedKeyValuesTableCreateCompanionBuilder,
    $$CachedKeyValuesTableUpdateCompanionBuilder,
    (
      CachedKeyValue,
      BaseReferences<_$AppDatabase, $CachedKeyValuesTable, CachedKeyValue>
    ),
    CachedKeyValue,
    PrefetchHooks Function()>;

class $AppDatabaseManager {
  final _$AppDatabase _db;
  $AppDatabaseManager(this._db);
  $$CachedProductsTableTableManager get cachedProducts =>
      $$CachedProductsTableTableManager(_db, _db.cachedProducts);
  $$CachedCustomersTableTableManager get cachedCustomers =>
      $$CachedCustomersTableTableManager(_db, _db.cachedCustomers);
  $$CachedKeyValuesTableTableManager get cachedKeyValues =>
      $$CachedKeyValuesTableTableManager(_db, _db.cachedKeyValues);
}

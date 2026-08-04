<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => t('api_method_not_allowed')], 405);
}

$barcode = normalizeBarcode((string) ($_GET['barcode'] ?? ''));

if ($barcode === '') {
    jsonResponse(['success' => false, 'message' => t('api_barcode_required')], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'SELECT id, barcode, name, description, category, price, stock, image_url, status, updated_at
         FROM products
         WHERE barcode = ?
         LIMIT 1'
    );
    $stmt->execute([$barcode]);
    $product = $stmt->fetch();

    if (!$product) {
        jsonResponse([
            'success' => false,
            'found' => false,
            'message' => t('api_product_not_found'),
            'barcode' => $barcode,
        ], 404);
    }

    if ($product['status'] !== 'active') {
        jsonResponse([
            'success' => false,
            'found' => true,
            'message' => t('api_product_inactive'),
            'barcode' => $barcode,
        ], 404);
    }

    $product['price'] = number_format((float) $product['price'], 2, '.', '');
    $product['stock'] = (int) $product['stock'];
    $product['id'] = (int) $product['id'];

    jsonResponse([
        'success' => true,
        'found' => true,
        'product' => $product,
    ]);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'message' => t('api_lookup_error')], 500);
}

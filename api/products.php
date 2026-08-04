<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
requireLogin();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getDB();

try {
    if ($method === 'GET') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $q = trim((string) ($_GET['q'] ?? ''));

        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            if (!$product) {
                jsonResponse(['success' => false, 'message' => t('api_product_not_found')], 404);
            }
            jsonResponse(['success' => true, 'product' => $product]);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt = $pdo->prepare(
                'SELECT * FROM products
                 WHERE barcode LIKE ? OR name LIKE ? OR category LIKE ?
                 ORDER BY updated_at DESC
                 LIMIT 100'
            );
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = $pdo->query('SELECT * FROM products ORDER BY updated_at DESC LIMIT 200');
        }

        jsonResponse(['success' => true, 'products' => $stmt->fetchAll()]);
    }

    if ($method === 'POST') {
        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $barcode = normalizeBarcode((string) ($input['barcode'] ?? ''));
        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $price = (float) ($input['price'] ?? 0);
        $stock = (int) ($input['stock'] ?? 0);
        $imageUrl = trim((string) ($input['image_url'] ?? ''));
        $status = (($input['status'] ?? 'active') === 'inactive') ? 'inactive' : 'active';

        if ($barcode === '' || $name === '') {
            jsonResponse(['success' => false, 'message' => t('api_barcode_name_required')], 400);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO products (barcode, name, description, category, price, stock, image_url, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$barcode, $name, $description, $category, $price, $stock, $imageUrl ?: null, $status]);

        jsonResponse([
            'success' => true,
            'message' => t('api_created'),
            'id' => (int) $pdo->lastInsertId(),
        ], 201);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            jsonResponse(['success' => false, 'message' => t('api_invalid_json')], 400);
        }

        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => t('api_id_required')], 400);
        }

        $barcode = normalizeBarcode((string) ($input['barcode'] ?? ''));
        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $price = (float) ($input['price'] ?? 0);
        $stock = (int) ($input['stock'] ?? 0);
        $imageUrl = trim((string) ($input['image_url'] ?? ''));
        $status = (($input['status'] ?? 'active') === 'inactive') ? 'inactive' : 'active';

        if ($barcode === '' || $name === '') {
            jsonResponse(['success' => false, 'message' => t('api_barcode_name_required')], 400);
        }

        $stmt = $pdo->prepare(
            'UPDATE products
             SET barcode = ?, name = ?, description = ?, category = ?, price = ?, stock = ?, image_url = ?, status = ?
             WHERE id = ?'
        );
        $stmt->execute([$barcode, $name, $description, $category, $price, $stock, $imageUrl ?: null, $status, $id]);

        if ($stmt->rowCount() === 0) {
            $check = $pdo->prepare('SELECT id FROM products WHERE id = ?');
            $check->execute([$id]);
            if (!$check->fetch()) {
                jsonResponse(['success' => false, 'message' => t('api_product_not_found')], 404);
            }
        }

        jsonResponse(['success' => true, 'message' => t('api_updated')]);
    }

    if ($method === 'DELETE') {
        $input = json_decode((string) file_get_contents('php://input'), true);
        $id = (int) ($input['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => t('api_id_required')], 400);
        }

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            jsonResponse(['success' => false, 'message' => t('api_product_not_found')], 404);
        }

        jsonResponse(['success' => true, 'message' => t('api_deleted')]);
    }

    jsonResponse(['success' => false, 'message' => t('api_method_not_allowed')], 405);
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1062) {
        jsonResponse(['success' => false, 'message' => t('api_barcode_exists')], 409);
    }
    jsonResponse(['success' => false, 'message' => t('api_db_error')], 500);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'message' => t('api_server_error')], 500);
}

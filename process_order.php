<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['cart']) && isset($data['total']) && !empty($data['cart'])) {
    $pdo = getDBConnection();
    
    try {
        $pdo->beginTransaction();
        
        // Generar ID de orden
        $order_id = 'ORD-' . time() . '-' . rand(1000, 9999);
        
        // Crear orden
        $stmt = $pdo->prepare("INSERT INTO orders (order_id, user_id, total) VALUES (?, ?, ?)");
        $stmt->execute([$order_id, $_SESSION['user_id'], $data['total']]);
        
        // Insertar items de la orden
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($data['cart'] as $item) {
            $stmt->execute([
                $order_id,
                $item['id'],
                $item['name'],
                1, // cantidad
                $item['price']
            ]);
            
            // Actualizar stock
            $updateStmt = $pdo->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
            $updateStmt->execute([$item['id']]);
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'order_id' => $order_id,
            'message' => 'Orden procesada exitosamente'
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Error al procesar la orden: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Datos incompletos'
    ]);
}
?>
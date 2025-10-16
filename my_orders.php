<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();
$pdo = getDBConnection();

// Obtener todas las órdenes del usuario
$stmt = $pdo->prepare("
    SELECT o.*, COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Compras - MochiPack</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo"> MochiPack</div>
            <div class="header-right">
                <span class="user-welcome">¡Hola, <?php echo htmlspecialchars($user['full_name']); ?>!</span>
                <a href="index.php" class="orders-link"> Tienda</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h1 class="page-title"> Historial de Compras</h1>
        
        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <p>Aún no has realizado ninguna compra</p>
                <a href="index.php" class="back-to-shop">Ir a la tienda</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card" onclick="viewOrderDetails('<?php echo $order['order_id']; ?>')">
                        <div class="order-header">
                            <div>
                                <h3>Orden #<?php echo htmlspecialchars($order['order_id']); ?></h3>
                                <p class="order-date"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="order-status status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>
                        <div class="order-info">
                            <span>Productos: <?php echo $order['item_count']; ?></span>
                            <span class="order-total">Total: $<?php echo number_format($order['total'], 2); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="order-modal" id="orderModal">
        <div class="order-modal-content">
            <div class="order-modal-header">
                <h2>Detalle de Orden</h2>
                <span class="close-modal" onclick="closeOrderModal()">×</span>
            </div>
            <div id="orderDetails"></div>
        </div>
    </div>

    <script src="orders.js"></script>
</body>
</html>
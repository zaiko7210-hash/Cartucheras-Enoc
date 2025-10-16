<?php
require_once 'config.php';

// Verificar si está logueado
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();

// Obtener productos
$pdo = getDBConnection();
$stmt = $pdo->query("SELECT * FROM products WHERE stock > 0");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MochiPack - Tienda de Mochilas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">MochiPack</div>
            <div class="header-right">
                <span class="user-welcome">¡Hola, <?php echo htmlspecialchars($user['full_name']); ?>!</span>
                <a href="my_orders.php" class="orders-link"> Mis Compras</a>
                <div class="cart-icon" onclick="toggleCart()">
                     Carrito
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <div class="hero">
        <h1>Mochilas de Alta Calidad</h1>
        <p>Encuentra la mochila perfecta para cada aventura</p>
    </div>

    <div class="container">
        <div class="products-grid" id="productsGrid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image"><?php echo $product['icon']; ?></div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div class="product-description"><?php echo htmlspecialchars($product['description']); ?></div>
                        <div class="product-stock">Stock: <?php echo $product['stock']; ?> unidades</div>
                        <div class="product-footer">
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <button class="add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                                Agregar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h2> Mi Carrito</h2>
                <span class="close-cart" onclick="toggleCart()">×</span>
            </div>
            <div id="cartItems"></div>
            <div class="cart-total">
                <h2>Total: $<span id="cartTotal">0</span></h2>
                <button class="checkout-btn" onclick="checkout()">Finalizar Compra</button>
            </div>
        </div>
    </div>

    <div class="notification" id="notification">
        ✓ Producto agregado al carrito
    </div>

    <script>
        const products = <?php echo json_encode($products); ?>;
        const userId = <?php echo $_SESSION['user_id']; ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>
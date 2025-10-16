let cart = [];

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (product) {
        cart.push(product);
        updateCart();
        showNotification();
    }
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCart();
}

function updateCart() {
    document.getElementById('cartCount').textContent = cart.length;

    const cartItems = document.getElementById('cartItems');
    if (cart.length === 0) {
        cartItems.innerHTML = '<div class="empty-cart">Tu carrito está vacío</div>';
    } else {
        cartItems.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h3>${item.icon} ${item.name}</h3>
                    <div class="cart-item-price">$${parseFloat(item.price).toFixed(2)}</div>
                </div>
                <button class="remove-item" onclick="removeFromCart(${index})">
                    Eliminar
                </button>
            </div>
        `).join('');
    }

    const total = cart.reduce((sum, item) => sum + parseFloat(item.price), 0);
    document.getElementById('cartTotal').textContent = total.toFixed(2);
}

function toggleCart() {
    document.getElementById('cartModal').classList.toggle('active');
}

function showNotification() {
    const notification = document.getElementById('notification');
    notification.classList.add('show');
    setTimeout(() => {
        notification.classList.remove('show');
    }, 2000);
}

function checkout() {
    if (cart.length === 0) {
        alert('Tu carrito está vacío');
        return;
    }

    const total = cart.reduce((sum, item) => sum + parseFloat(item.price), 0);

    fetch('process_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                cart: cart,
                total: total
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`¡Compra finalizada!\nTotal: $${total.toFixed(2)}\nNúmero de orden: ${data.order_id}\n\n¡Gracias por tu compra!`);
                cart = [];
                updateCart();
                toggleCart();
                // Recargar página para actualizar el stock
                setTimeout(() => location.reload(), 1000);
            } else {
                alert('Error al procesar la orden: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la orden. Intenta nuevamente.');
        });
}

updateCart();
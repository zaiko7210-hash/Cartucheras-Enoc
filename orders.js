function viewOrderDetails(orderId) {
    fetch(`get_order_details.php?order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayOrderDetails(data.order, data.items);
            } else {
                alert('Error al cargar los detalles de la orden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles');
        });
}

function displayOrderDetails(order, items) {
    const detailsHtml = `
        <div class="order-detail">
            <h3>Orden #${order.order_id}</h3>
            <p class="order-detail-date">Fecha: ${new Date(order.created_at).toLocaleString('es')}</p>
            <p class="order-detail-status">Estado: <span class="status-${order.status}">${order.status}</span></p>
            
            <h4>Productos:</h4>
            <div class="order-items-list">
                ${items.map(item => `
                    <div class="order-detail-item">
                        <span>${item.product_name}</span>
                        <span>${parseFloat(item.price).toFixed(2)}</span>
                    </div>
                `).join('')}
            </div>
            
            <div class="order-detail-total">
                <strong>Total: ${parseFloat(order.total).toFixed(2)}</strong>
            </div>
        </div>
    `;
    
    document.getElementById('orderDetails').innerHTML = detailsHtml;
    document.getElementById('orderModal').classList.add('active');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('active');
}
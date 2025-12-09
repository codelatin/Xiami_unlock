// Funcionalidad del carrusel
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-item');
const indicators = document.querySelectorAll('.carousel-indicator');
const totalSlides = slides.length;

function showSlide(index) {
    // Ocultar todas las diapositivas
    slides.forEach(slide => slide.classList.remove('active'));
    indicators.forEach(indicator => indicator.classList.remove('bg-blue-500', 'opacity-100'));
    
    // Ajustar el índice si es necesario
    if (index >= totalSlides) currentSlide = 0;
    else if (index < 0) currentSlide = totalSlides - 1;
    else currentSlide = index;
    
    // Mostrar la diapositiva actual
    slides[currentSlide].classList.add('active');
    indicators[currentSlide].classList.add('bg-blue-500', 'opacity-100');
}

// Event listeners para los controles
document.getElementById('next-button').addEventListener('click', () => showSlide(currentSlide + 1));
document.getElementById('prev-button').addEventListener('click', () => showSlide(currentSlide - 1));

// Event listeners para los indicadores
indicators.forEach((indicator, index) => {
    indicator.addEventListener('click', () => showSlide(index));
});

// Cambio automático de diapositivas
setInterval(() => showSlide(currentSlide + 1), 5000);

// Inicializar el carrusel
showSlide(0);

// Funcionalidad del carrito
const cartModal = document.getElementById('cart-modal');
const cartItems = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartSubtotal = document.getElementById('cart-subtotal');
const cartTotal = document.getElementById('cart-total');

// Abrir carrito
document.getElementById('cart-button').addEventListener('click', function(e) {
    e.preventDefault();
    cartModal.classList.remove('hidden');
});

// Cerrar carrito
document.getElementById('close-cart').addEventListener('click', function() {
    cartModal.classList.add('hidden');
});

document.getElementById('cart-overlay').addEventListener('click', function() {
    cartModal.classList.add('hidden');
});

// Agregar productos al carrito
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const price = parseFloat(this.getAttribute('data-price'));
        
        // Enviar datos al servidor mediante AJAX
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'add_to_cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    updateCartCount(response.cartCount);
                    updateCartDisplay();
                    alert(`¡${name} agregado al carrito!`);
                }
            }
        };
        xhr.send(`product_id=${id}&product_name=${name}&product_price=${price}`);
    });
});

// Actualizar contador del carrito
function updateCartCount(count) {
    cartCount.textContent = count;
}

// Actualizar visualización del carrito
function updateCartDisplay() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_cart.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            const cartData = JSON.parse(xhr.responseText);
            renderCart(cartData);
        }
    };
    xhr.send();
}

// Renderizar carrito
function renderCart(cartData) {
    cartItems.innerHTML = '';
    let total = 0;
    
    cartData.items.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        const cartItem = document.createElement('div');
        cartItem.classList.add('cart-item', 'border-b', 'py-4');
        cartItem.innerHTML = `
            <div class="flex justify-between">
                <div>
                    <h4 class="font-semibold">${item.name}</h4>
                    <p class="text-gray-600">$${item.price.toFixed(2)} c/u</p>
                </div>
                <div class="flex items-center">
                    <button class="decrease-item text-gray-500 hover:text-blue-500" data-id="${item.id}">
                        <i class="fas fa-minus-circle"></i>
                    </button>
                    <span class="mx-2">${item.quantity}</span>
                    <button class="increase-item text-gray-500 hover:text-blue-500" data-id="${item.id}">
                        <i class="fas fa-plus-circle"></i>
                    </button>
                </div>
                <div class="text-right">
                    <p class="font-semibold">$${itemTotal.toFixed(2)}</p>
                    <button class="remove-item text-red-500 hover:text-red-700 text-sm" data-id="${item.id}">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        `;
        
        cartItems.appendChild(cartItem);
    });
    
    // Actualizar totales
    cartSubtotal.textContent = `$${total.toFixed(2)}`;
    cartTotal.textContent = `$${total.toFixed(2)}`;
    
    // Agregar event listeners a los botones
    attachCartItemListeners();
}

// Adjuntar event listeners a los elementos del carrito
function attachCartItemListeners() {
    document.querySelectorAll('.increase-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            updateCartItemQuantity(id, 'increase');
        });
    });
    
    document.querySelectorAll('.decrease-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            updateCartItemQuantity(id, 'decrease');
        });
    });
    
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            removeCartItem(id);
        });
    });
}

// Actualizar cantidad de un item en el carrito
function updateCartItemQuantity(productId, action) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'update_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                updateCartCount(response.cartCount);
                updateCartDisplay();
            }
        }
    };
    xhr.send(`product_id=${productId}&action=${action}`);
}

// Eliminar item del carrito
function removeCartItem(productId) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'remove_from_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                updateCartCount(response.cartCount);
                updateCartDisplay();
            }
        }
    };
    xhr.send(`product_id=${productId}`);
}

// Inicializar carrito al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    updateCartDisplay();
});
    <!-- Características -->
    <section class="bg-gray-100 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">¿Por qué elegirnos?</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Ofrecemos los mejores servicios con las ventajas más competitivas del mercado</p>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Seguridad</h3>
                    <p class="text-gray-600">Proceso 100% seguro para tu dispositivo</p>
                </div>
                
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Rapidez</h3>
                    <p class="text-gray-600">Servicio express en menos de 24 horas</p>
                </div>
                
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Soporte</h3>
                    <p class="text-gray-600">Atención al cliente 24/7</p>
                </div>
                
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Garantía</h3>
                    <p class="text-gray-600">30 días de garantía en todos nuestros servicios</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-mobile-alt text-primary mr-2"></i> XIAOMIUNLOCK
                    </h3>
                    <p class="text-gray-400 mb-4">Ofrecemos servicios profesionales de desbloqueo de IMEI y FRP para dispositivos móviles.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Enlaces Rápidos</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-white">Inicio</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Servicios</a></li>
                        <li><a href="#products" class="text-gray-400 hover:text-white">Productos</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white">Nosotros</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white">Contacto</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Servicios</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Desbloqueo de IMEI</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Eliminación de FRP</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Liberación de Red</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Reparación de Software</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Servicios Premium</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Contacto</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-primary mr-3 mt-1"></i>
                            <span class="text-gray-400">Av. Principal #123, Ciudad</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-primary mr-3 mt-1"></i>
                            <span class="text-gray-400">+1 (123) 456-7890</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope text-primary mr-3 mt-1"></i>
                            <span class="text-gray-400">soporte@XIAOMIUNLOCK.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2025 XIAOMIUNLOCK. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Carrito de Compras -->
    <div id="cart-modal" class="fixed inset-0 w-full h-full z-50 hidden">
        <div class="relative w-full h-full">
            <div class="absolute inset-0 w-full h-full bg-gray-900 opacity-50" id="cart-overlay"></div>
            <div class="absolute right-0 top-0 h-full w-full md:w-96 bg-white shadow-xl overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Tu Carrito</h2>
                        <button id="close-cart" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <div id="cart-items" class="mb-6">
                        <!-- Los elementos del carrito se agregarán aquí dinámicamente -->
                    </div>
                    
                    <div class="border-t pt-4">
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold">Subtotal:</span>
                            <span id="cart-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="font-semibold">Total:</span>
                            <span class="font-bold text-primary text-xl" id="cart-total">$0.00</span>
                        </div>
                        <form action="checkout.php" method="get">
                            <button class="w-full btn-primary text-white py-3 rounded-lg font-semibold" id="checkout-button">Proceder al Pago</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
    <?php
require_once 'includes/whatsapp.php';
?>
</body>
</html>
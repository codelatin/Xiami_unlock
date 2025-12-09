<?php
// whatsapp-buttons.php
require_once 'config/database.php';

function getWhatsAppButtons() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SELECT * FROM whatsapp_buttons WHERE is_active = TRUE ORDER BY display_order, country_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting WhatsApp buttons: " . $e->getMessage());
        return [];
    }
}

$whatsapp_buttons = getWhatsAppButtons();
?>

<!-- Botón flotante de WhatsApp mejorado -->
<div class="fixed bottom-6 right-6 z-50">
    <!-- Botones de países (ocultos inicialmente) -->
    <div id="whatsapp-buttons" class="hidden flex-col space-y-3 mb-3 bg-white p-3 rounded-2xl shadow-xl" style="min-width: 200px;">
        <div class="text-center text-sm font-semibold text-gray-700 mb-2">Contactar por WhatsApp</div>
        
        <?php if (!empty($whatsapp_buttons)): ?>
            <?php foreach ($whatsapp_buttons as $button): ?>
            <!-- Botón por país -->
            <a href="https://wa.me/<?php echo $button['phone_number']; ?>" target="_blank" 
               class="whatsapp-country-btn flex items-center p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                <img src="<?php echo htmlspecialchars($button['flag_url']); ?>" 
                     alt="<?php echo htmlspecialchars($button['country_name']); ?>" 
                     class="w-6 h-6 rounded-full mr-3">
                <div class="flex flex-col">
                    <span class="font-medium text-sm text-gray-800"><?php echo htmlspecialchars($button['country_name']); ?></span>
                    <span class="text-xs text-gray-500">+<?php echo htmlspecialchars($button['phone_number']); ?></span>
                </div>
            </a>
            <?php endforeach; ?>
            
            <div class="text-center text-xs text-gray-500 mt-2 pt-2 border-t border-gray-100">
                Horario: <?php echo htmlspecialchars($whatsapp_buttons[0]['working_hours']); ?>
            </div>
        <?php else: ?>
            <!-- Mensaje si no hay botones configurados -->
            <div class="text-center text-sm text-gray-500 py-4">
                <i class="fas fa-info-circle mr-1"></i>
                No hay números configurados
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Botón principal de WhatsApp -->
    <button id="whatsapp-main-btn" class="bg-green-500 text-white p-4 rounded-full shadow-lg hover:bg-green-600 transition-all duration-300 transform hover:scale-110 flex items-center justify-center">
        <i class="fab fa-whatsapp text-2xl"></i>
        <span class="absolute -top-1 -right-1 flex h-5 w-5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-5 w-5 bg-green-600"></span>
        </span>
    </button>
</div>


<style>
.whatsapp-country-btn {
    display: flex;
    align-items: center;
    background: white;
    padding: 12px 15px;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
    animation: slideIn 0.3s ease-out forwards;
    opacity: 0;
    transform: translateY(10px);
    border: 1px solid #f0f0f0;
}

.whatsapp-country-btn:hover {
    background: #25D366;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37, 211, 102, 0.3);
}

.whatsapp-country-btn img {
    margin-right: 12px;
    border: 1px solid #eee;
}

.whatsapp-country-btn:nth-child(2) {
    animation-delay: 0.1s;
}

.whatsapp-country-btn:nth-child(3) {
    animation-delay: 0.2s;
}

.whatsapp-country-btn:nth-child(4) {
    animation-delay: 0.3s;
}

@keyframes slideIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Animación para el botón principal */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

#whatsapp-main-btn {
    animation: pulse 2s infinite;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const whatsappMainBtn = document.getElementById('whatsapp-main-btn');
    const whatsappButtons = document.getElementById('whatsapp-buttons');
    let buttonsVisible = false;
    
    // Función para mostrar los botones
    function showWhatsAppButtons() {
        buttonsVisible = true;
        whatsappButtons.classList.remove('hidden');
        whatsappButtons.classList.add('flex');
        
        // Animación de entrada
        setTimeout(() => {
            whatsappButtons.style.opacity = '1';
            whatsappButtons.style.transform = 'translateY(0)';
        }, 10);
    }
    
    // Función para ocultar los botones
    function hideWhatsAppButtons() {
        buttonsVisible = false;
        // Animación de salida
        whatsappButtons.style.opacity = '0';
        whatsappButtons.style.transform = 'translateY(10px)';
        setTimeout(() => {
            whatsappButtons.classList.add('hidden');
            whatsappButtons.classList.remove('flex');
        }, 300);
    }
    
    // Función para alternar la visibilidad de los botones
    function toggleWhatsAppButtons() {
        if (buttonsVisible) {
            hideWhatsAppButtons();
        } else {
            showWhatsAppButtons();
        }
    }
    
    // Event listener para el botón principal
    whatsappMainBtn.addEventListener('click', function(event) {
        event.stopPropagation();
        toggleWhatsAppButtons();
    });
    
    // Cerrar los botones al hacer clic fuera de ellos
    document.addEventListener('click', function(event) {
        if (buttonsVisible && 
            !whatsappMainBtn.contains(event.target) && 
            !whatsappButtons.contains(event.target)) {
            hideWhatsAppButtons();
        }
    });
    
    // Prevenir que el clic en los botones de país cierre el menú
    whatsappButtons.addEventListener('click', function(event) {
        event.stopPropagation();
        // Opcional: cerrar el menú después de hacer clic en un enlace
        setTimeout(() => {
            hideWhatsAppButtons();
        }, 300);
    });
    
    // Cerrar con la tecla Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && buttonsVisible) {
            hideWhatsAppButtons();
        }
    });
});
</script>
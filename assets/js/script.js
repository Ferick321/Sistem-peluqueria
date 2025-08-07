// Funciones JavaScript para el sistema

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Inicializar popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Cerrar automáticamente las alertas después de 5 segundos
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Añadir clase de animación a las cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 100);
    });
    
    // Actualizar el stock disponible cuando se selecciona un producto
    const productoSelect = document.getElementById('producto_id');
    if (productoSelect) {
        productoSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stock = selectedOption.getAttribute('data-stock');
            const stockDisplay = document.getElementById('stock-disponible');
            if (stockDisplay) {
                stockDisplay.textContent = `Stock disponible: ${stock}`;
            }
        });
    }
    
    // Actualizar el precio cuando se selecciona un servicio
    const servicioSelect = document.getElementById('servicio_id');
    if (servicioSelect) {
        servicioSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio');
            const precioInput = document.getElementById('precio');
            if (precioInput) {
                precioInput.value = precio || '';
            }
        });
    }
});

// Función para confirmar antes de eliminar
function confirmarEliminacion(event) {
    if (!confirm('¿Estás seguro de que deseas eliminar este registro?')) {
        event.preventDefault();
    }
}

// Función para formatear números como moneda
function formatCurrency(number) {
    return new Intl.NumberFormat('es-EC', {
        style: 'currency',
        currency: 'USD'
    }).format(number);
}

// Función para mostrar u ocultar el sidebar en móviles
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.style.transform = sidebar.style.transform === 'translateX(-100%)' ? 'translateX(0)' : 'translateX(-100%)';
    }
}
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const toggleButton = document.getElementById('sidebarToggle');

    if (sidebar && toggleButton) {
        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }
});

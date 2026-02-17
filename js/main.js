// Utilidades y validaciones JavaScript

/**
 * Validar email con regex
 */
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Validar contraseña (mínimo 8 caracteres)
 */
function validarContraseña(contraseña) {
    return contraseña.length >= 8;
}

/**
 * Confirmar acción
 */
function confirmarAccion(mensaje) {
    return confirm(mensaje);
}

/**
 * Mostrar spinner de carga
 */
function mostrarCarga() {
    const spinner = document.createElement('div');
    spinner.id = 'spinner';
    spinner.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    `;
    spinner.innerHTML = `
        <div style="
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 4px solid white;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        "></div>
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
    `;
    document.body.appendChild(spinner);
}

/**
 * Ocultar spinner de carga
 */
function ocultarCarga() {
    const spinner = document.getElementById('spinner');
    if (spinner) {
        spinner.remove();
    }
}

/**
 * Inicialización al cargar el documento
 */
document.addEventListener('DOMContentLoaded', function() {
    // Validación de formulario en cliente (complementario)
    const formularios = document.querySelectorAll('.formulario');
    
    formularios.forEach(formulario => {
        formulario.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valido = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('error');
                    valido = false;
                } else {
                    input.classList.remove('error');
                }
            });
            
            if (!valido) {
                e.preventDefault();
            }
        });
    });
});

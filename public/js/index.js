

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Collapse Manager
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const toggleBtn = document.getElementById('sidebar-toggle');

    // Check local storage for persistent sidebar state
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        if (sidebar) sidebar.classList.add('collapsed');
        if (mainContent) mainContent.classList.add('expanded');
    }

    // ---- Control de visibilidad según ROL ----
    // El servidor inyecta data-rol en el <nav class="sidebar">
    // Si el rol no es 'administrador', se ocultan todos los elementos marcados como admin-only
    if (sidebar) {
        const userRol = sidebar.getAttribute('data-rol') || '';
        if (userRol !== 'administrador') {
            document.querySelectorAll('.admin-only').forEach(el => {
                el.style.display = 'none';
            });
        }
    }
    // ------------------------------------------

    // ---- Resaltado automático de enlace activo ----
    const currentUrl = window.location.href;
    let activePage = 'dashboard';
    if (currentUrl.includes('op=11') || currentUrl.includes('opc=11') || currentUrl.includes('op=12') || currentUrl.includes('opc=12') || currentUrl.includes('op=13') || currentUrl.includes('opc=13')) {
        activePage = 'ingresar';
    } else if (currentUrl.includes('op=2') || currentUrl.includes('opc=2')) {
        activePage = 'mostrar';
    } else if (currentUrl.includes('op=5') || currentUrl.includes('opc=5')) {
        activePage = 'buscar';
    } else if (currentUrl.includes('op=4') || currentUrl.includes('opc=4')) {
        activePage = 'modificar';
    } else if (currentUrl.includes('op=3') || currentUrl.includes('opc=3')) {
        activePage = 'eliminar';
    } else if (currentUrl.includes('op=6') || currentUrl.includes('opc=6')) {
        activePage = 'reportes';
    } else if (currentUrl.includes('op=7') || currentUrl.includes('opc=7')) {
        activePage = 'ayuda';
    } else if (currentUrl.includes('index.php')) {
        activePage = 'dashboard';
    } else {
        if (window.location.pathname.endsWith('/') || window.location.pathname.endsWith('/index.php')) {
            activePage = 'dashboard';
        }
    }

    document.querySelectorAll('.sidebar-link').forEach(link => {
        if (link.getAttribute('data-page') === activePage) {
            link.classList.add('active');
            if (activePage === 'ingresar') {
                const dropdownContent = link.nextElementSibling;
                if (dropdownContent && dropdownContent.classList.contains('dropdown-content')) {
                    dropdownContent.style.display = 'block';
                    const arrow = link.querySelector('.arrow');
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                }
            }
        } else {
            link.classList.remove('active');
        }
    });
    // ------------------------------------------

    if (toggleBtn && sidebar && mainContent) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
            // Re-align navigation indicator
            alignActivePill();
        });
    }

    // 2. Sliding Active Pill Navigation
    const activePill = document.querySelector('.sidebar-active-pill');
    const activeLink = document.querySelector('.sidebar-link.active');
    const links = document.querySelectorAll('.sidebar-link');
    const wrapper = document.querySelector('.sidebar-menu-wrapper');

    function alignActivePill(linkElement = activeLink) {
        if (activePill && linkElement && wrapper) {
            const offsetTop = linkElement.offsetTop;
            const height = linkElement.offsetHeight;
            activePill.style.top = `${offsetTop}px`;
            activePill.style.height = `${height}px`;
            activePill.style.opacity = '1';
        } else if (activePill) {
            activePill.style.opacity = '0';
        }
    }

    // Initialize pill position
    alignActivePill();

    // Hover track links
    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            alignActivePill(link);
        });
    });

    if (wrapper) {
        wrapper.addEventListener('mouseleave', () => {
            alignActivePill(); // Reset to active link on mouse leave
        });
    }

    // 3. Stat Numbers Counter Animation
    const counters = document.querySelectorAll('.card-value');
    counters.forEach(counter => {
        const originalText = counter.innerText.trim();
        const valueNum = parseFloat(originalText.replace(/[^0-9.]/g, ''));
        if (isNaN(valueNum)) return;

        const isCurrency = originalText.startsWith('$');
        const isDecimal = originalText.includes('.');
        const prefix = isCurrency ? '$' : '';

        let start = 0;
        const duration = 800; // ms
        const steps = 40;
        const stepTime = duration / steps;
        const increment = valueNum / steps;

        const timer = setInterval(() => {
            start += increment;
            if (start >= valueNum) {
                counter.innerText = isCurrency
                    ? prefix + valueNum.toLocaleString('en-US', { minimumFractionDigits: isDecimal ? 2 : 0, maximumFractionDigits: 2 })
                    : valueNum;
                clearInterval(timer);
            } else {
                counter.innerText = isCurrency
                    ? prefix + Math.floor(start).toLocaleString('en-US')
                    : Math.floor(start);
            }
        }, stepTime);
    });

    // 4. Interactive custom SVG Line Chart
    const chartContainer = document.getElementById('dashboard-chart');
    if (chartContainer) {
        renderInteractiveChart(chartContainer);
    }

    // 5. Setup backdrop closures & Escape listener for overlays
    const overlays = document.querySelectorAll('.modal-overlay');
    overlays.forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                const id = overlay.id.replace('modal-', '');
                if (id === 'confirm-delete') {
                    closeDeleteConfirmModal();
                } else if (id === 'edit-cliente' || id === 'edit-mueble' || id === 'edit-trabajo') {
                    // Go back
                    window.location.href = '/PROYECTO_MUEBLES/controller/opciones.php?opc=4';
                } else {
                    closeModal(id);
                }
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.modal-overlay.active');
            if (activeModal) {
                const id = activeModal.id.replace('modal-', '');
                if (id === 'confirm-delete') {
                    closeDeleteConfirmModal();
                } else if (id === 'edit-cliente' || id === 'edit-mueble' || id === 'edit-trabajo') {
                    window.location.href = '/PROYECTO_MUEBLES/controller/opciones.php?opc=4';
                } else {
                    closeModal(id);
                }
            }
        }
    });

    // 6. Form Submission Validation Interceptors
    setupFormValidations();

    // 7. Check URL for Success/Message parameters to show Toast Notification
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'success') {
        showSuccessToast('✓ ¡Operación completada con éxito!');
    }

    // 8. Category Filter for Mostrar, Modificar, Eliminar pages
    const categoryBtns = document.querySelectorAll('.category-btn');
    if (categoryBtns.length > 0) {
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Determine if we are in the "Eliminar" page to preserve the red custom button color
                const isDangerTheme = document.querySelector('h1') && document.querySelector('h1').style.color.includes('var(--danger)');

                // Update active class
                categoryBtns.forEach(b => {
                    b.classList.remove('btn-custom', 'active');
                    b.classList.add('btn-secondary');
                    if (isDangerTheme) {
                        b.style.backgroundColor = '';
                        b.style.borderColor = '';
                    }
                });
                
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-custom', 'active');
                if (isDangerTheme) {
                    btn.style.backgroundColor = 'var(--danger)';
                    btn.style.borderColor = 'var(--danger)';
                }
                
                const target = btn.getAttribute('data-target');
                const panels = document.querySelectorAll('.section-panel[data-category]');
                
                panels.forEach(panel => {
                    if (target === 'all' || panel.getAttribute('data-category') === target) {
                        panel.style.display = 'block';
                    } else {
                        panel.style.display = 'none';
                    }
                });
            });
        });
    }
});

// ==========================================
// ACADEMIC VALIDATIONS (SIMPLE & SUSTAINABLE)
// ==========================================

function validarTelefono(telefono) {
    const pattern = /^0[0-9]{9}$/;
    return pattern.test(telefono);
}

function validarPrecio(precio) {
    const val = parseFloat(precio);
    if (isNaN(val) || val < 1.00 || val > 100000.00) return false;
    const decPattern = /^\d+(\.\d{1,2})?$/;
    return decPattern.test(precio);
}

function validarTrabajo(fecha, estado) {
    const time = Date.parse(fecha);
    if (isNaN(time)) return false;

    // Año ingresado
    const anioIngresado = new Date(fecha + "T00:00:00").getFullYear();
    const anioActual = new Date().getFullYear();
    const anioMin = anioActual - 5;
    const anioMax = anioActual + 2;

    return (anioIngresado >= anioMin && anioIngresado <= anioMax);
}

function validarCliente(nombre, telefono) {
    const nombreVal = nombre.trim().replace(/\s+/g, ' ');
    if (nombreVal.length < 3 || nombreVal.length > 100) return false;

    const namePattern = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/;
    if (!namePattern.test(nombreVal)) return false;

    return validarTelefono(telefono);
}

function validarUsuario(username, password) {
    const userPattern = /^\w{4,30}$/;
    if (!userPattern.test(username)) return false;

    return (password.length >= 8 && password.length <= 64);
}

// ==========================================
// REGISTRO: VALIDACIÓN Y TABS
// ==========================================

function validarRegistro() {
    const nombre   = document.getElementById('reg-nombre');
    const apellido = document.getElementById('reg-apellido');
    const username = document.getElementById('reg-username');
    const password = document.getElementById('reg-password');
    const confirm  = document.getElementById('reg-confirm');
    const rol      = document.getElementById('reg-rol');

    if (!nombre || !apellido || !username || !password || !confirm || !rol) return true;

    const namePattern = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,50}$/;

    if (!namePattern.test(nombre.value.trim())) {
        highlightError(nombre);
        showSuccessToast('⚠️ El nombre debe tener entre 3 y 50 caracteres, solo letras.');
        return false;
    }

    if (!namePattern.test(apellido.value.trim())) {
        highlightError(apellido);
        showSuccessToast('⚠️ El apellido debe tener entre 3 y 50 caracteres, solo letras.');
        return false;
    }

    const userPattern = /^\w{4,30}$/;
    if (!userPattern.test(username.value.trim())) {
        highlightError(username);
        showSuccessToast('⚠️ El usuario debe tener entre 4 y 30 caracteres (letras, números, guion bajo).');
        return false;
    }

    if (password.value.length < 8 || password.value.length > 64) {
        highlightError(password);
        showSuccessToast('⚠️ La contraseña debe tener entre 8 y 64 caracteres.');
        return false;
    }

    if (password.value !== confirm.value) {
        highlightError(confirm);
        showSuccessToast('⚠️ Las contraseñas no coinciden.');
        return false;
    }

    if (!rol.value || (rol.value !== 'cliente' && rol.value !== 'administrador')) {
        highlightError(rol);
        showSuccessToast('⚠️ Selecciona un rol válido.');
        return false;
    }

    return true;
}

/**
 * Muestra el panel de login y oculta el de registro.
 */
function mostrarLogin() {
    const panelLogin    = document.getElementById('panel-login');
    const panelRegistro = document.getElementById('panel-registro');
    const btnLogin      = document.getElementById('tab-btn-login');
    const btnRegistro   = document.getElementById('tab-btn-registro');

    if (panelLogin)    panelLogin.classList.add('active');
    if (panelRegistro) panelRegistro.classList.remove('active');
    if (btnLogin)      btnLogin.classList.add('active');
    if (btnRegistro)   btnRegistro.classList.remove('active');
}

/**
 * Muestra el panel de registro y oculta el de login.
 */
function mostrarRegistro() {
    const panelLogin    = document.getElementById('panel-login');
    const panelRegistro = document.getElementById('panel-registro');
    const btnLogin      = document.getElementById('tab-btn-login');
    const btnRegistro   = document.getElementById('tab-btn-registro');

    if (panelLogin)    panelLogin.classList.remove('active');
    if (panelRegistro) panelRegistro.classList.add('active');
    if (btnLogin)      btnLogin.classList.remove('active');
    if (btnRegistro)   btnRegistro.classList.add('active');
}

// Exponer funciones globales para onclick en HTML
window.mostrarLogin = mostrarLogin;
window.mostrarRegistro = mostrarRegistro;

function setupFormValidations() {
    // Intercept client form submits
    const clientForms = ['form-insert-cliente', 'form-insert-cliente-page', 'form-edit-cliente'];
    clientForms.forEach(id => {
        const form = document.getElementById(id);
        if (form) {
            form.addEventListener('submit', (e) => {
                const nombreField = form.querySelector('[name="nombre"]');
                const telefonoField = form.querySelector('[name="telefono"]');
                if (nombreField && telefonoField) {
                    if (!validarCliente(nombreField.value, telefonoField.value)) {
                        e.preventDefault();
                        highlightError(nombreField);
                        highlightError(telefonoField);
                        showSuccessToast('⚠️ Nombre o teléfono inválido. Nombre debe tener solo letras (3-100) y teléfono 10 dígitos (iniciando con 0).');
                    }
                }
            });
        }
    });

    // Intercept furniture form submits
    const furnitureForms = ['form-insert-mueble', 'form-insert-mueble-page', 'form-edit-mueble'];
    furnitureForms.forEach(id => {
        const form = document.getElementById(id);
        if (form) {
            form.addEventListener('submit', (e) => {
                const nameField = form.querySelector('[name="nombre_mueble"]');
                const matField = form.querySelector('[name="material"]');
                const priceField = form.querySelector('[name="precio"]');
                if (nameField && matField && priceField) {
                    if (nameField.value.trim().length < 3 || nameField.value.trim().length > 100) {
                        e.preventDefault();
                        highlightError(nameField);
                        showSuccessToast('⚠️ El nombre del mueble debe tener entre 3 y 100 caracteres.');
                        return;
                    }
                    if (matField.value.trim().length < 3 || matField.value.trim().length > 50) {
                        e.preventDefault();
                        highlightError(matField);
                        showSuccessToast('⚠️ El material debe tener entre 3 y 50 caracteres.');
                        return;
                    }
                    if (!validarPrecio(priceField.value)) {
                        e.preventDefault();
                        highlightError(priceField);
                        showSuccessToast('⚠️ El precio debe estar entre 1.00 y 100,000.00 con un máximo de 2 decimales.');
                    }
                }
            });
        }
    });

    // Intercept work form submits
    const workForms = ['form-insert-trabajo', 'form-insert-trabajo-page', 'form-edit-trabajo'];
    workForms.forEach(id => {
        const form = document.getElementById(id);
        if (form) {
            form.addEventListener('submit', (e) => {
                const dateField = form.querySelector('[name="fecha_trabajo"]');
                const stateField = form.querySelector('[name="estado"]');
                if (dateField && stateField) {
                    const anioActual = new Date().getFullYear();
                    const anioMin = anioActual - 5;
                    const anioMax = anioActual + 2;
                    if (!validarTrabajo(dateField.value, stateField.value)) {
                        e.preventDefault();
                        highlightError(dateField);
                        showSuccessToast(`⚠️ La fecha de trabajo debe estar entre los años ${anioMin} y ${anioMax}.`);
                    }
                }
            });
        }
    });

    // Intercept login form submits
    const loginForm = document.getElementById('form-login');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            const userField = document.getElementById('username');
            const passField = document.getElementById('password');
            if (userField && passField) {
                if (!validarUsuario(userField.value, passField.value)) {
                    e.preventDefault();
                    highlightError(userField);
                    highlightError(passField);
                    showSuccessToast('⚠️ Usuario (4-30 car.) o contraseña (mín 8 car.) con formato no válido.');
                }
            }
        });
    }

    // Intercept registration form submits
    const registerForm = document.getElementById('form-register');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            if (!validarRegistro()) {
                e.preventDefault();
            }
        });
    }
}

function highlightError(element) {
    element.style.borderColor = 'var(--danger)';
    element.addEventListener('input', () => {
        element.style.borderColor = '';
    }, { once: true });
}

/**
 * Open a creation modal
 */
function openInsertModal(type) {
    const modal = document.getElementById(`modal-${type}`);
    if (modal) {
        modal.classList.add('active');
        const form = modal.querySelector('form');
        if (form) {
            form.reset();
            if (type === 'trabajo') {
                const dateInput = form.querySelector('#t_fecha');
                if (dateInput) dateInput.value = new Date().toISOString().split('T')[0];
            }
        }
        setTimeout(() => {
            const input = modal.querySelector('.form-control:not([disabled])');
            if (input) input.focus();
        }, 150);
    }
}

/**
 * Close modal
 */
function closeModal(type) {
    const modal = document.getElementById(`modal-${type}`);
    if (modal) {
        modal.classList.remove('active');
    }
}

/**
 * Intercept delete action
 */
function customConfirmDelete(url, type) {
    const modal = document.getElementById('modal-confirm-delete');
    const msgElement = document.getElementById('confirm-delete-msg');
    const warningBox = document.getElementById('confirm-delete-warning-box');
    const deleteBtn = document.getElementById('confirm-delete-btn');

    if (!modal || !msgElement || !deleteBtn) {
        if (confirm("¿Estás seguro?")) window.location.href = url;
        return;
    }

    let msg = "¿Estás seguro de que deseas eliminar este registro?";
    let showWarning = false;

    if (type === 'cliente') {
        msg = "¿Estás seguro de que deseas eliminar este Cliente? Su historial y datos de contacto se perderán.";
        showWarning = true;
    } else if (type === 'mueble') {
        msg = "¿Estás seguro de que deseas eliminar este Mueble del catálogo?";
        showWarning = true;
    } else if (type === 'trabajo') {
        msg = "¿Estás seguro de que deseas eliminar este registro de Trabajo?";
        showWarning = false;
    }

    msgElement.innerText = msg;
    if (warningBox) warningBox.style.display = showWarning ? 'flex' : 'none';
    deleteBtn.href = url;

    modal.classList.add('active');
}

function closeDeleteConfirmModal() {
    const modal = document.getElementById('modal-confirm-delete');
    if (modal) modal.classList.remove('active');
}

/**
 * Draws a beautiful high-fidelity custom SVG Chart representing monthly growth trends.
 */
function renderInteractiveChart(container) {
    const totalClientes = parseInt(container.getAttribute('data-clientes') || '10');
    const totalMuebles = parseInt(container.getAttribute('data-muebles') || '15');
    const totalTrabajos = parseInt(container.getAttribute('data-trabajos') || '20');

    const pointsData = [
        { month: 'Ene', value: Math.round(totalTrabajos * 0.4) },
        { month: 'Feb', value: Math.round(totalTrabajos * 0.5) },
        { month: 'Mar', value: Math.round(totalTrabajos * 0.7) },
        { month: 'Abr', value: Math.round(totalTrabajos * 0.8) },
        { month: 'May', value: Math.round(totalTrabajos * 0.9) },
        { month: 'Jun', value: totalTrabajos }
    ];

    const width = container.clientWidth;
    const height = container.clientHeight;

    const tooltip = document.createElement('div');
    tooltip.className = 'chart-tooltip';
    container.parentNode.appendChild(tooltip);

    let svgHtml = `
    <svg width="100%" height="100%" viewBox="0 0 ${width} ${height}" preserveAspectRatio="none">
        <defs>
            <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="var(--accent)" stop-opacity="0.3"/>
                <stop offset="100%" stop-color="var(--accent)" stop-opacity="0.0"/>
            </linearGradient>
        </defs>
    `;

    const paddingX = 50;
    const paddingY = 30;
    const chartW = width - paddingX * 2;
    const chartH = height - paddingY * 2;

    const maxVal = Math.max(...pointsData.map(p => p.value), 5) * 1.25;

    const gridLines = 4;
    for (let i = 0; i <= gridLines; i++) {
        const y = paddingY + chartH - (i / gridLines) * chartH;
        const value = Math.round((i / gridLines) * maxVal);
        svgHtml += `
            <line class="svg-chart-grid" x1="${paddingX}" y1="${y}" x2="${width - paddingX}" y2="${y}"/>
            <text x="${paddingX - 10}" y="${y + 4}" fill="var(--text-muted)" font-size="10" text-anchor="end">${value}</text>
        `;
    }

    const coords = pointsData.map((p, index) => {
        const x = paddingX + (index / (pointsData.length - 1)) * chartW;
        const y = paddingY + chartH - (p.value / maxVal) * chartH;
        return { x, y, month: p.month, val: p.value };
    });

    let linePath = `M ${coords[0].x} ${coords[0].y}`;
    let areaPath = `M ${coords[0].x} ${coords[0].y}`;

    for (let i = 1; i < coords.length; i++) {
        linePath += ` L ${coords[i].x} ${coords[i].y}`;
        areaPath += ` L ${coords[i].x} ${coords[i].y}`;
    }

    areaPath += ` L ${coords[coords.length - 1].x} ${paddingY + chartH} L ${coords[0].x} ${paddingY + chartH} Z`;

    svgHtml += `
        <path class="svg-chart-area" d="${areaPath}"/>
        <path class="svg-chart-line" d="${linePath}"/>
    `;

    coords.forEach(pt => {
        svgHtml += `
            <text x="${pt.x}" y="${paddingY + chartH + 18}" fill="var(--text-muted)" font-size="11" text-anchor="middle">${pt.month}</text>
            <circle class="svg-chart-dot" cx="${pt.x}" cy="${pt.y}" r="5" data-val="${pt.val}" data-month="${pt.month}"/>
        `;
    });

    svgHtml += `</svg>`;
    container.innerHTML = svgHtml;

    const circles = container.querySelectorAll('.svg-chart-dot');
    circles.forEach(circle => {
        circle.addEventListener('mouseenter', (e) => {
            const val = circle.getAttribute('data-val');
            const month = circle.getAttribute('data-month');

            tooltip.innerHTML = `<strong>${month}</strong>: ${val} Trabajos`;
            tooltip.style.opacity = '1';

            const rect = circle.getBoundingClientRect();
            const parentRect = container.getBoundingClientRect();

            const tooltipX = rect.left - parentRect.left - (tooltip.clientWidth / 2) + 5;
            const tooltipY = rect.top - parentRect.top - tooltip.clientHeight - 10;

            tooltip.style.transform = `translate(${tooltipX}px, ${tooltipY}px)`;
        });

        circle.addEventListener('mouseleave', () => {
            tooltip.style.opacity = '0';
        });
    });
}

/**
 * Spawns a premium toast notification on the page.
 * @param {string} message - The message text
 * @param {'success'|'error'|'warning'} type - Visual type of the toast
 */
function showSuccessToast(message, type = 'success') {
    // Auto-detect type from message prefix
    if (type === 'success' && message.startsWith('⚠️')) {
        type = 'warning';
    }

    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const icons = {
        success: '✓',
        error:   '✕',
        warning: '⚠',
    };
    const icon = icons[type] || icons.success;

    const toast = document.createElement('div');
    toast.className = 'toast-premium toast-' + type;
    toast.innerHTML = `
        <span class="toast-icon">${icon}</span>
        <span class="toast-message">${message.replace(/^⚠️\s*/, '')}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('active');
    }, 50);

    setTimeout(() => {
        toast.classList.remove('active');
        setTimeout(() => {
            toast.remove();
        }, 400);
    }, 4500);
}

/**
 * Alterna la visibilidad del submenú desplegable en la Sidebar.
 * @param {HTMLElement} element - El enlace clicado
 */
function toggleDropdown(element) {
    const parent = element.parentElement;
    if (!parent) return;
    const content = parent.querySelector('.dropdown-content');
    const arrow = element.querySelector('.arrow');
    if (content) {
        const isVisible = window.getComputedStyle(content).display !== 'none';
        if (isVisible) {
            content.style.display = 'none';
            if (arrow) arrow.style.transform = '';
        } else {
            content.style.display = 'block';
            if (arrow) arrow.style.transform = 'rotate(180deg)';
        }
        // Recalcular posición de la active-pill con un leve retardo para que termine el flujo
        setTimeout(() => {
            const activeLink = document.querySelector('.sidebar-link.active');
            if (activeLink) {
                const activePill = document.querySelector('.sidebar-active-pill');
                if (activePill) {
                    activePill.style.top = `${activeLink.offsetTop}px`;
                    activePill.style.height = `${activeLink.offsetHeight}px`;
                }
            }
        }, 50);
    }
}
window.toggleDropdown = toggleDropdown;

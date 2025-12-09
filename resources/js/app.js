import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import axios from 'axios';
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

// Configuración de axios
window.axios = axios;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.withCredentials = true;

// Interceptor para manejar errores globalmente
axios.interceptors.response.use(
    response => response,
    async error => {
        if (error.response?.status === 419) {
            // Obtener nuevo token CSRF
            await axios.get('/sanctum/csrf-cookie');

            // Reintentar la solicitud original
            const config = error.config;
            config.headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

            return axios.request(config);
        }
        return Promise.reject(error);
    }
);

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Opciones para las notificaciones toast
const toastOptions = {
    position: "top-right",
    timeout: 3000,
    closeOnClick: true,
    pauseOnFocusLoss: true,
    pauseOnHover: true,
    draggable: true,
    draggablePercent: 0.6,
    showCloseButtonOnHover: false,
    hideProgressBar: true,
    closeButton: "button",
    icon: true,
    rtl: false
};

// Configurar Inertia para incluir credenciales
createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        // Plugins globales
        app.use(plugin)
           .use(ZiggyVue)
           .use(Toast, toastOptions);

        // Directivas globales
        app.directive('click-outside', {
            mounted(el, binding) {
                el.clickOutsideEvent = function(event) {
                    if (!(el === event.target || el.contains(event.target))) {
                        binding.value(event);
                    }
                };
                document.addEventListener('click', el.clickOutsideEvent);
            },
            unmounted(el) {
                document.removeEventListener('click', el.clickOutsideEvent);
            }
        });

        // Propiedades globales
        app.config.globalProperties.$filters = {
            formatDate(value) {
                if (!value) return '';
                return new Date(value).toLocaleDateString('es-ES', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }
        };

        // Manejo global de errores
        app.config.errorHandler = (err, vm, info) => {
            console.error('Error global:', err);
            console.error('Info:', info);
        };

        // Configuración adicional de la app
        app.config.performance = true;
        app.config.devtools = process.env.NODE_ENV !== 'production';

        return app.mount(el);
    },
    progress: {
        color: '#4B5563',
        showSpinner: true,
        delay: 250,
    },
});

// Manejo de errores no capturados
window.onerror = function(msg, url, line, col, error) {
    console.error('Error no capturado:', {
        message: msg,
        url: url,
        line: line,
        col: col,
        error: error
    });
    return false;
};

// Manejo de promesas rechazadas no capturadas
window.addEventListener('unhandledrejection', function(event) {
    console.error('Promesa rechazada no manejada:', event.reason);
});

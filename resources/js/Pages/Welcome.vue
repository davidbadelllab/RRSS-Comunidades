<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import AnimatedSection from '../Components/AnimatedSection.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String
});

const isDarkMode = ref(false);

const toggleDarkMode = () => {
    isDarkMode.value = !isDarkMode.value;
    localStorage.theme = isDarkMode.value ? 'dark' : 'light';
    applyDarkMode();
};

const applyDarkMode = () => {
    document.documentElement.classList.toggle('dark', isDarkMode.value);
};

onMounted(() => {
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDarkMode.value = true;
    }
    applyDarkMode();
});

const features = [
    { title: 'Gestión de Novedades', description: 'Control detallado de ingresos y Novedades comunitarios', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
    { title: 'Comunicación Eficiente', description: 'Notificaciones y mensajería entre vecinos y administración', icon: 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z' },
    { title: 'Reservas de Espacios', description: 'Sistema de reserva para áreas comunes', icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z' },
];

const comparisons = [
    { title: 'Gestión Tradicional', pros: ['Familiar para usuarios no tecnológicos', 'No requiere conexión a internet'], cons: ['Procesos lentos y manuales', 'Mayor margen de error humano', 'Dificultad para acceder a la información'] },
    { title: 'Books News', pros: ['Automatización de procesos', 'Acceso 24/7 a la información', 'Transparencia en la gestión', 'Comunicación en tiempo real'], cons: ['Requiere conexión a internet', 'Curva de aprendizaje inicial'] },
];

const bgClass = computed(() => isDarkMode.value ? 'bg-gradient-to-br from-white via-white-800 to-white-900' : 'bg-gradient-to-br from-blue-50 via-white to-blue-50');

// animated section

const animatedSections = [
    {
        title: "Gestión de novedades",
        description: "proceso clave en cualquier organización, ya que permite identificar, registrar y resolver situaciones inesperadas que pueden afectar el flujo de trabajo o la calidad de los servicios. Este sistema no solo se enfoca en resolver problemas, sino también en prevenirlos mediante el análisis de patrones y la implementación de mejoras continuas.Una buena gestión de novedades incluye la clasificación de incidentes según su gravedad, la asignación de responsables y el seguimiento hasta su resolución. Además, fomenta la comunicación efectiva entre equipos, asegurando que todas las partes involucradas estén informadas y alineadas.Herramientas como software especializado o plataformas colaborativas son fundamentales para agilizar este proceso, permitiendo la automatización de tareas repetitivas y la generación de reportes en tiempo real. En un mundo donde la eficiencia es crucial, la gestión de novedades se convierte en un pilar para mantener la productividad y la satisfacción del cliente.",
        imageUrl: "/img/Feed1.png",
        imageAlt: "Feed1",
        reverse: false
    },
    {
        title: "Comunicación Eficiente",
        description: "Es fundamental en una plataforma de redes sociales para comunidades de edificios, ya que facilita la interacción entre vecinos, administradores y proveedores de servicios. Esta herramienta debe ser intuitiva y accesible, permitiendo a los usuarios publicar anuncios, reportar incidencias o organizar eventos de manera rápida y sencilla.Una plataforma bien diseñada incluye funciones como notificaciones en tiempo real, mensajes privados y grupos temáticos (por ejemplo, para temas de seguridad, mantenimiento o actividades sociales). Además, es clave contar con un sistema de moderación que garantice un ambiente respetuoso y productivo.La transparencia y la claridad en la comunicación son esenciales para resolver problemas comunes, como reparaciones, pagos de cuotas o decisiones de la junta de vecinos. Al fomentar la participación activa y la colaboración, esta plataforma se convierte en el corazón de la comunidad, mejorando la convivencia y la gestión del edificio.",
        imageUrl: "/img/Feed2.png",
        imageAlt: "Interfaz de comunicación comunitaria",
        reverse: true
    },
    {
        title: "Incidentes por notificaciones ",
        description: "Sistema intuitivo para la notificacioens de incidentes de comunidades de edificios, la gestión de incidentes y notificaciones es clave para mantener la organización y el bienestar de los residentes. Los incidentes, como fallas en ascensores, fugas de agua o problemas de seguridad, deben reportarse de manera rápida y eficiente a través de la plataforma. Esto permite que los administradores y proveedores de servicios actúen de inmediato, minimizando inconvenientes.Las notificaciones en tiempo real son esenciales para mantener informados a todos los vecinos sobre el estado de los incidentes, las soluciones propuestas y los plazos de reparación. Además, la plataforma puede incluir funciones como categorización de incidentes (urgentes, moderados, leves) y seguimiento en línea para garantizar transparencia.Una comunicación clara y oportuna no solo resuelve problemas, sino que también fomenta la confianza y colaboración entre los residentes. Con una gestión eficaz de incidentes y notificaciones, la plataforma se convierte en una herramienta indispensable para mejorar la convivencia y el funcionamiento de la comunidad.",
        imageUrl: "/img/Feed3.png",
        imageAlt: "Calendario de reservas de espacios",
        reverse: false
    }
];

</script>

<template>

    <Head title="Books News - Gestión de Comunidades" />

    <div :class="[bgClass, 'min-h-screen transition-colors duration-300']">
        <!-- Header -->
        <header class="sticky top-0 z-50 bg-white shadow-md backdrop-blur-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                        Books News
                    </h1>
                    <div class="flex items-center space-x-4">
                        <div v-if="canLogin" class="space-x-4">
                            <Link v-if="$page.props.auth.user" :href="route('dashboard')"
                                class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-300">
                            Dashboard
                            </Link>
                            <template v-else>
                                <Link :href="route('login')" type="button"
                                    class="inline-block px-6 py-3 mr-3 font-bold text-center text-white
                                uppercase align-middle transition-all rounded-lg cursor-pointer
                                bg-gradient-to-tl from-purple-700 to-pink-500 leading-pro text-xs
                                ease-soft-in tracking-tight-soft shadow-soft-md bg-150 bg-x-25 hover:scale-110
                                hover:rotate-2 hover:bg-pink-700 hover:text-pink-200 hover:shadow-lg active:opacity-85">Iniciar sesión
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-white">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                    Revoluciona la Gestión de tu Comunidad
                </h2>
                <p class="mt-4 text-xl bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                    Simplifica, optimiza y mejora la administración de tu edificio con Books News.
                </p>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div v-for="feature in features" :key="feature.title"
                    class="bg-white rounded-lg shadow-lg p-6 transform transition-all hover:scale-105 duration-300">
                    <div class="text-purple-600 dark:text-pink-500 text-blue-500 text-transparent bg-clip-text mb-4">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">{{ feature.title
                        }}</h3>
                    <p class="text-black transition-colors duration-300">{{ feature.description }}</p>
                </div>
            </div>

            <!-- Animated Sections -->
            <AnimatedSection v-for="(section, index) in animatedSections" :key="index" :title="section.title"
                :description="section.description" :imageUrl="section.imageUrl" :imageAlt="section.imageAlt"
                :reverse="section.reverse" />
            <!-- Comparison Section -->
            <div class="bg-white rounded-lg  p-8 mb-16 transition-colors duration-300">
                <h2 class="text-3xl font-extrabold text-center bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                    Comparativa: Gestión Tradicional vs Books News
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div v-for="comp in comparisons" :key="comp.title" class="bg-gray-50 rounded-lg p-6 ">
                        <h3 class="text-xl font-semibold text-black  mb-4 transition-colors duration-300">{{ comp.title
                            }}</h3>
                        <div class="space-y-4">
                            <div>
                                <h4
                                    class="text-lg font-medium text-green-600 dark:text-green-400 mb-2 transition-colors duration-300">
                                    Ventajas</h4>
                                <ul class="list-disc list-inside text-black  transition-colors duration-300">
                                    <li v-for="pro in comp.pros" :key="pro">{{ pro }}</li>
                                </ul>
                            </div>
                            <div>
                                <h4
                                    class="text-lg font-medium text-red-600 dark:text-red-400 mb-2 transition-colors duration-300">
                                    Desventajas</h4>
                                <ul class="list-disc list-inside text-black  transition-colors duration-300">
                                    <li v-for="con in comp.cons" :key="con">{{ con }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                    ¿Listo para transformar tu comunidad?
                </h2>
                <p class="text-xl text-black text-black mb-8 transition-colors duration-300">
                    Únete a Books News hoy y experimenta una gestión más eficiente y transparente.
                </p>
                <Link :href="route('login')"
                    class="relative inline-flex h-12 active:scale-95 transistion overflow-hidden rounded-lg p-[1px] focus:outline-none">
                <span
                    class="absolute inset-[-1000%] animate-[spin_2s_linear_infinite] bg-[conic-gradient(from_90deg_at_50%_50%,#e7029a_0%,#f472b6_50%,#bd5fff_100%)]">
                </span>
                <span
                    class="inline-flex h-full w-full cursor-pointer items-center justify-center rounded-lg bg-slate-950 px-7 text-sm font-medium text-white backdrop-blur-3xl gap-2 undefined">
                    Comienza ahora
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em"
                        width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M429.6 92.1c4.9-11.9 2.1-25.6-7-34.7s-22.8-11.9-34.7-7l-352 144c-14.2 5.8-22.2 20.8-19.3 35.8s16.1 25.8 31.4 25.8H224V432c0 15.3 10.8 28.4 25.8 31.4s30-5.1 35.8-19.3l144-352z">
                        </path>
                    </svg>
                </span>
                </Link>
            </div>

            <!-- Footer -->
            <footer class="text-center bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
                <p>Books News @LoveTalents 2025.</p>
            </footer>
        </main>
    </div>
</template>

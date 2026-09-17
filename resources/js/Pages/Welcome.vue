<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Welcome" />

    <div class="min-h-screen bg-yellow-400 font-comic relative overflow-hidden flex flex-col items-center justify-center p-6 sm:p-12 z-0">
        <!-- Textura de Puntos (Halftone Pattern Background) -->
        <div class="absolute inset-0 pointer-events-none opacity-30 z-[-1]" style="background-image: radial-gradient(circle at center, black 2px, transparent 2.5px); background-size: 16px 16px;"></div>
        
        <!-- Elementos decorativos de fondo abstractos -->
        <div class="absolute top-10 left-10 w-32 h-32 bg-red-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse z-[-1]"></div>
        <div class="absolute bottom-10 right-10 w-48 h-48 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse z-[-1]" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/3 w-40 h-40 bg-hulk-500 rounded-full mix-blend-multiply filter blur-xl opacity-50 animate-pulse z-[-1]" style="animation-delay: 1s;"></div>
        
        <!-- Contenedor Principal (Panel/Viñeta) -->
        <div class="relative w-full max-w-4xl bg-white dark:bg-gray-800 border-8 border-gray-900 shadow-comic transform -rotate-2 p-8 md:p-12 z-10 flex flex-col items-center text-center">
            
            <!-- Etiqueta superior (estilo "Issue #1") -->
            <div class="absolute -top-6 -left-6 bg-red-600 text-white font-bangers text-2xl px-4 py-1 border-4 border-gray-900 transform -rotate-12 shadow-[4px_4px_0px_#111827]">
                N° 1
            </div>

            <!-- Título Principal -->
            <div class="flex items-center gap-4 mb-6 mt-4">
                <ApplicationLogo class="w-16 h-16 md:w-24 md:h-24" />
                <h1 class="text-6xl md:text-8xl font-bangers tracking-wider text-hulk-600 drop-shadow-[4px_4px_0px_rgba(0,0,0,1)] uppercase">
                    HulkSQL
                </h1>
            </div>

            <!-- Subtítulo tipo globo de texto cuadrado -->
            <div class="bg-blue-100 border-4 border-gray-900 p-4 mb-10 relative">
                <p class="text-xl md:text-2xl font-bold text-gray-800">
                    ¡Aprende Base de Datos aplastando consultas! <br> Domina <span class="text-blue-600 font-black">MySQL</span> de forma interactiva.
                </p>
                <!-- Cola del globo de texto (triangulito apuntando abajo) -->
                <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-[15px] border-l-transparent border-t-[20px] border-t-gray-900 border-r-[15px] border-r-transparent"></div>
                <div class="absolute -bottom-[15px] left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-[11px] border-l-transparent border-t-[16px] border-t-blue-100 border-r-[11px] border-r-transparent"></div>
            </div>

            <!-- Cajas de Características (Grid de Viñetas secundarias) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full mb-12">
                
                <div class="bg-comic-purple text-white border-4 border-gray-900 p-6 shadow-[6px_6px_0px_#111827] transform hover:-translate-y-2 hover:translate-x-2 hover:shadow-none transition-all duration-200">
                    <h3 class="text-3xl font-bangers tracking-wide mb-2">💥 Entorno Real</h3>
                    <p class="font-semibold text-lg leading-tight">Ejecuta código limpio desde el navegador. Un editor de verdad, resultados de verdad.</p>
                </div>

                <div class="bg-red-500 text-white border-4 border-gray-900 p-6 shadow-[6px_6px_0px_#111827] transform hover:-translate-y-2 hover:translate-x-2 hover:shadow-none transition-all duration-200">
                    <h3 class="text-3xl font-bangers tracking-wide mb-2">🎓 Profesores</h3>
                    <p class="font-semibold text-lg leading-tight">Únete al grupo de tu clase y demuéstrale al mundo tus habilidades relacionales.</p>
                </div>

                <div class="bg-hulk-500 text-gray-900 border-4 border-gray-900 p-6 shadow-[6px_6px_0px_#111827] transform hover:-translate-y-2 hover:translate-x-2 hover:shadow-none transition-all duration-200">
                    <h3 class="text-3xl font-bangers tracking-wide mb-2">🏆 Retos</h3>
                    <p class="font-semibold text-lg leading-tight">Progresa de Novato a Superhéroe resolviendo misiones pre-formuladas.</p>
                </div>

            </div>

            <!-- Acciones / Botones -->
            <div class="flex flex-col sm:flex-row gap-6 w-full justify-center">
                <template v-if="canLogin">
                    
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="px-8 py-4 bg-hulk-600 hover:bg-hulk-500 text-white border-4 border-gray-900 text-3xl font-bangers tracking-widest uppercase transform -skew-x-6 hover:-translate-y-1 hover:shadow-[6px_6px_0px_#111827] sm:shadow-[8px_8px_0px_#111827] transition-all"
                    >
                        Entrar al Sistema
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="px-8 py-4 bg-hulk-600 hover:bg-hulk-500 text-white border-4 border-gray-900 text-3xl font-bangers tracking-widest uppercase transform -skew-x-6 hover:-translate-y-1 hover:shadow-[6px_6px_0px_#111827] sm:shadow-[8px_8px_0px_#111827] transition-all"
                        >
                            ¡INICIAR SESIÓN!
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="px-8 py-4 bg-yellow-400 hover:bg-yellow-300 text-gray-900 border-4 border-gray-900 text-3xl font-bangers tracking-widest uppercase transform -skew-x-6 hover:-translate-y-1 hover:shadow-[6px_6px_0px_#111827] sm:shadow-[8px_8px_0px_#111827] transition-all"
                        >
                            ¡REGÍSTRATE AHORA!
                        </Link>
                    </template>
                </template>
            </div>
            
        </div>
        
        <!-- Onomatopeya flotante -->
        <div class="absolute bottom-4 right-4 md:bottom-12 md:right-12 z-20 pointer-events-none transform rotate-12 opacity-80">
            <span class="text-5xl md:text-7xl font-bangers text-red-500 drop-shadow-[3px_3px_0px_#111827]">¡POW!</span>
        </div>
        <!-- Onomatopeya flotante 2 -->
        <div class="absolute top-10 right-4 md:top-20 md:right-24 z-20 pointer-events-none transform -rotate-6 opacity-60">
            <span class="text-4xl md:text-6xl font-bangers text-comic-purple drop-shadow-[2px_2px_0px_#111827]">BAM!</span>
        </div>

    </div>
</template>

<style>
/* 
Para darle un mejor uso al font bangers a nivel de todo el landing.
La animación animate-pulse y transiciones ya vienen integradas en Tailwind.
*/
</style>

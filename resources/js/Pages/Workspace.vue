<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, shallowRef } from 'vue';
import Editor from '@guolao/vue-monaco-editor';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import axios from 'axios';

const props = defineProps({
    challenge: Object,
    nextChallengeId: Number,
});

const sqlCode = ref('-- Escribe tu consulta SQL aquí\nSELECT * FROM ...');
const isExecuting = ref(false);
const results = ref(null);
const errorMessage = ref(null);
const showDocumentation = ref(false);
const showSpoiler = ref(false);

const MONACO_EDITOR_OPTIONS = {
    automaticLayout: true,
    formatOnType: true,
    formatOnPaste: true,
    fontSize: 14,
    theme: 'vs-dark',
    minimap: { enabled: false },
};

const executeQuery = async () => {
    isExecuting.value = true;
    errorMessage.value = null;
    results.value = null;

    try {
        const response = await axios.post(route('workspace.execute', props.challenge.id), {
            query: sqlCode.value
        });
        
        results.value = response.data;
    } catch (error) {
        if (error.response && error.response.data.error) {
            errorMessage.value = error.response.data.error;
        } else {
            errorMessage.value = "Ocurrió un error inesperado al conectar con el servidor.";
        }
    } finally {
        isExecuting.value = false;
    }
};
</script>

<template>
    <Head :title="challenge.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-3xl font-bangers tracking-wide leading-tight text-gray-900 dark:text-gray-100 flex items-center gap-3 drop-shadow-sm uppercase">
                    <Link :href="route('dashboard')" class="text-indigo-600 dark:text-comic-purple hover:text-hulk-600 dark:hover:text-hulk-400 transition-colors">&larr; VOLVER</Link>
                    <span class="text-gray-400 text-2xl">|</span>
                    {{ challenge.module.title }} <span class="text-hulk-500">&gt;</span> {{ challenge.title }}
                </h2>
                <PrimaryButton @click="executeQuery" :disabled="isExecuting" class="bg-hulk-500 hover:bg-hulk-600 border-2 border-gray-900 shadow-[2px_2px_0px_#111827] dark:shadow-[2px_2px_0px_#a78bfa] rounded-none px-6 py-3 font-bangers text-xl tracking-wider uppercase transform transition-transform active:translate-y-1 active:shadow-none">
                    {{ isExecuting ? 'ZAAAP! Ejecutando...' : '▶ ¡SMASH! Ejecutar Consulta' }}
                </PrimaryButton>
            </div>
        </template>

        <div class="flex flex-col md:flex-row h-[calc(100vh-140px)] w-full">
            <!-- Left Panel: Documentation & Instructions -->
            <div class="w-full md:w-1/3 bg-white dark:bg-gray-800 border-r-4 border-b-4 lg:border-b-0 border-gray-900 dark:border-comic-dark overflow-y-auto p-6 flex flex-col gap-6 relative">
                <!-- Decorative elements -->
                <div class="absolute top-0 right-0 w-8 h-8 bg-hulk-400 border-l-4 border-b-4 border-gray-900 dark:border-comic-dark rounded-bl-xl opacity-80"></div>
                
                <div>
                    <h3 class="text-3xl font-bangers tracking-wider text-gray-900 dark:text-white mb-4 uppercase drop-shadow-sm border-b-2 border-gray-900 inline-block">Instrucciones</h3>
                    <div class="prose dark:prose-invert text-base font-medium text-gray-700 dark:text-gray-300 bg-yellow-50 dark:bg-gray-700 p-4 border-2 border-gray-900 dark:border-comic-dark rounded-sm shadow-[2px_2px_0px_rgba(17,24,39,1)]" v-html="challenge.instructions"></div>
                </div>
                
                <div class="flex flex-col gap-4 mt-2">
                    <!-- Read More Button & Content -->
                    <div v-if="challenge.documentation">
                        <button @click="showDocumentation = !showDocumentation" class="w-full flex justify-between items-center bg-blue-500 hover:bg-blue-600 border-2 border-gray-900 shadow-[2px_2px_0px_#111827] text-white px-4 py-2 font-bangers tracking-wide text-xl uppercase transition-transform active:translate-y-1 active:shadow-none mb-3">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                {{ showDocumentation ? 'Ocultar Teoría' : 'Leer Más (Teoría)' }}
                            </span>
                            <span>{{ showDocumentation ? '▲' : '▼' }}</span>
                        </button>
                        
                        <div v-show="showDocumentation" class="bg-comic-purple/10 dark:bg-comic-purple/20 p-5 border-3 border-comic-purple dark:border-comic-dark shadow-[4px_4px_0px_rgba(91,33,182,0.3)] dark:shadow-[4px_4px_0px_#a78bfa] transform -rotate-1 hover:rotate-0 transition-transform">
                            <div class="prose prose-sm font-medium dark:prose-invert max-w-none text-gray-800 dark:text-gray-200" v-html="challenge.documentation"></div>
                        </div>
                    </div>

                    <!-- Spoiler Button & Content -->
                    <div v-if="challenge.expected_query">
                        <button @click="showSpoiler = !showSpoiler" class="w-full flex justify-between items-center bg-red-500 hover:bg-red-600 border-2 border-gray-900 shadow-[2px_2px_0px_#111827] text-white px-4 py-2 font-bangers tracking-wide text-xl uppercase transition-transform active:translate-y-1 active:shadow-none mb-3">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                {{ showSpoiler ? 'Ocultar Spoiler' : 'Spoiler (Ver Respuesta)' }}
                            </span>
                            <span>{{ showSpoiler ? '▲' : '▼' }}</span>
                        </button>
                        
                        <div v-show="showSpoiler" class="bg-gray-900 p-4 border-2 border-red-500 shadow-[4px_4px_0px_#ef4444] transform rotate-1 hover:rotate-0 transition-transform">
                            <h4 class="text-red-400 font-bangers tracking-wider text-lg mb-2">Respuesta Esperada:</h4>
                            <code class="text-green-400 font-mono text-sm break-all">{{ challenge.expected_query }}</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Editor & Results -->
            <div class="w-full md:w-2/3 flex flex-col h-full">
                <!-- Top Right: Editor -->
                <div class="flex-1 min-h-[50%] bg-[#1e1e1e] relative border-b border-gray-200 dark:border-gray-700">
                    <Editor
                        language="sql"
                        :options="MONACO_EDITOR_OPTIONS"
                        v-model:value="sqlCode"
                    />
                </div>
                
                <!-- Bottom Right: Results -->
                <div class="flex-1 bg-white dark:bg-gray-900 overflow-y-auto relative">
                    <div class="sticky top-0 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-2 px-4 shadow-sm z-10 flex justify-between items-center">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Resultados</h3>
                    </div>
                    
                    <div class="p-4">
                        <div v-if="!results && !errorMessage" class="text-gray-400 dark:text-gray-500 text-sm flex items-center justify-center h-32 italic">
                            Haz clic en Ejecutar para ver los resultados aquí.
                        </div>
                        
                        <div v-if="errorMessage" class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 p-4 rounded-md font-mono text-sm border border-red-200 dark:border-red-800">
                            {{ errorMessage }}
                        </div>

                        <!-- Results display -->
                        <div v-if="results">
                            <div class="mb-4 flex items-center justify-between">
                                <div v-if="results.matched" class="flex flex-col sm:flex-row items-center gap-3 px-4 py-3 bg-hulk-400 text-gray-900 font-bold border-4 border-gray-900 shadow-comic dark:shadow-comic-dark w-full transform -rotate-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-8 w-8 text-white drop-shadow-sm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="font-bangers text-2xl tracking-wider">¡ÉXITO ROTUNDO!</span>
                                    </div>
                                    <div class="ml-auto flex gap-2 w-full sm:w-auto mt-2 sm:mt-0">
                                        <Link v-if="nextChallengeId" :href="route('workspace', nextChallengeId)" class="w-full sm:w-auto text-center px-4 py-2 bg-comic-purple hover:bg-comic-dark text-white text-lg font-bangers tracking-wider uppercase border-2 border-gray-900 shadow-[2px_2px_0px_white] transition">
                                            SIGUIENTE RETO &rarr;
                                        </Link>
                                        <Link v-else :href="route('dashboard')" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-lg font-bangers tracking-wider uppercase border-2 border-white shadow-[2px_2px_0px_rgba(255,255,255,0.5)] transition">
                                            FINALIZAR MÓDULO
                                        </Link>
                                    </div>
                                </div>
                                <div v-else class="flex flex-col sm:flex-row items-center gap-3 px-4 py-3 bg-yellow-400 text-gray-900 font-bold border-4 border-gray-900 shadow-comic w-full transform rotate-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bangers text-2xl tracking-wider uppercase">BOINK! LA RESPUESTA NO COINCIDE.</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-2 text-right">
                                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">{{ results.results.length }} fila(s) devuelta(s)</span>
                            </div>
                            
                            <div v-if="results.results.length > 0" class="overflow-x-auto border-4 border-gray-900 dark:border-gray-600 shadow-[4px_4px_0px_rgba(17,24,39,0.1)] dark:shadow-[4px_4px_0px_rgba(255,255,255,0.1)] bg-white dark:bg-gray-800">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-800">
                                        <tr>
                                            <th v-for="key in Object.keys(results.results[0])" :key="key" scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                {{ key }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                                        <tr v-for="(row, i) in results.results" :key="i">
                                            <td v-for="key in Object.keys(row)" :key="key" class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 font-mono">
                                                {{ row[key] === null ? 'NULL' : row[key] }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-gray-500 dark:text-gray-400 text-sm p-4 text-center border border-gray-100 dark:border-gray-800 rounded-lg">
                                La consulta se ejecutó exitosamente pero no devolvió resultados (0 filas).
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

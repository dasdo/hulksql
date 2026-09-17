<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    modules: Array,
    completedChallenges: Array,
});
</script>

<template>
    <Head title="Dashboard - Módulos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-3xl font-bangers tracking-wide leading-tight text-gray-900 dark:text-gray-100 uppercase drop-shadow-sm">
                Módulos de Práctica
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                
                <div v-if="modules.length === 0" class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800 p-6 text-gray-900 dark:text-gray-100 text-center">
                    Aún no hay módulos disponibles. El maestro pronto agregará contenido.
                </div>

                <div v-for="mod in modules" :key="mod.id" class="overflow-hidden bg-white dark:bg-gray-800 border-4 border-gray-900 dark:border-comic-dark shadow-comic dark:shadow-comic-dark rounded-xl mb-8 transform transition-transform hover:-translate-y-1">
                    <div class="p-6 border-b-4 border-gray-900 dark:border-comic-dark text-gray-900 dark:text-gray-100 flex justify-between items-center bg-hulk-400 dark:bg-comic-purple">
                        <span class="font-bangers text-2xl tracking-widest text-gray-900 dark:text-white">{{ mod.title }}</span>
                        <span class="text-sm font-bold bg-white text-gray-900 px-3 py-1 rounded-full border-2 border-gray-900 shadow-sm">{{ completedChallenges.filter(id => mod.challenges.find(c => c.id === id)).length }} / {{ mod.challenges.length }} Completados</span>
                    </div>
                    
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">{{ mod.description }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <Link 
                                v-for="challenge in mod.challenges" 
                                :key="challenge.id"
                                :href="route('workspace', challenge.id)"
                                class="block p-4 rounded-lg border-2 transition-all duration-200 hover:shadow-comic hover:dark:shadow-comic-dark hover:-translate-y-1 hover:border-gray-900 group"
                                :class="{
                                    'border-gray-900 bg-hulk-50 dark:bg-hulk-900/40': completedChallenges.includes(challenge.id),
                                    'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800': !completedChallenges.includes(challenge.id)
                                }"
                            >
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-bold text-lg text-gray-800 dark:text-gray-200 group-hover:text-hulk-600 dark:group-hover:text-hulk-400 transition-colors uppercase font-bangers tracking-wide">{{ challenge.title }}</h4>
                                    <span v-if="completedChallenges.includes(challenge.id)" class="text-hulk-500 bg-white dark:bg-gray-800 rounded-full border-2 border-gray-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </div>
                                <span class="text-xs px-2 py-1 rounded text-white" :class="{
                                    'bg-green-500': challenge.difficulty === 'easy',
                                    'bg-yellow-500': challenge.difficulty === 'medium',
                                    'bg-red-500': challenge.difficulty === 'hard'
                                }">{{ challenge.difficulty }}</span>
                            </Link>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

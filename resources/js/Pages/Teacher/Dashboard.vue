<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';

const props = defineProps({
    groups: Array,
    students: Array,
    totalChallenges: Number,
    flash: Object,
});

const formGroup = useForm({
    name: '',
});

const formAssign = useForm({
    student_id: '',
    group_id: '',
});

const submitGroup = () => {
    formGroup.post(route('teacher.groups.store'), {
        preserveScroll: true,
        onSuccess: () => formGroup.reset('name'),
    });
};

const assignStudent = (studentId, groupId) => {
    formAssign.student_id = studentId;
    formAssign.group_id = groupId;
    formAssign.post(route('teacher.students.assign'), {
        preserveScroll: true,
    });
};

const archiveGroup = (groupId) => {
    if (confirm('¿Estás seguro de archivar este grupo? Sus estudiantes perderán el acceso a la plataforma.')) {
        router.post(route('teacher.groups.archive', { group: groupId }), {}, {
            preserveScroll: true,
        });
    }
};

const copyInviteLink = (inviteCode) => {
    if (!inviteCode) {
        alert("Este grupo es antiguo y no tiene código de invitación.");
        return;
    }
    const url = `${window.location.origin}/register?ref=${inviteCode}`;
    
    // Tratando de usar API moderna (solo funciona en HTTPS o localhost exacto)
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(() => {
            alert("¡Enlace copiado al portapapeles!");
        }).catch(err => {
            console.error('Error al copiar: ', err);
            fallbackCopy(url);
        });
    } else {
        // Fallback para entornos de desarrollo HTTP (como Laragon sin SSL)
        fallbackCopy(url);
    }
};

const fallbackCopy = (text) => {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";  // Evitar scroll
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            alert("¡Enlace copiado al portapapeles! (Modo de compatibilidad HTTP)");
        } else {
            alert("No se pudo copiar el enlace automáticamente.");
        }
    } catch (err) {
        prompt("No se pudo copiar automáticamente en este navegador. Por favor copia el siguiente enlace:", text);
    }
    document.body.removeChild(textArea);
};
</script>

<template>
    <Head title="Panel de Profesores" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-3xl font-bangers tracking-wide leading-tight text-comic-purple dark:text-hulk-400 uppercase drop-shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Teacher Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
                
                <!-- Notificaciones Flash -->
                <div v-if="flash?.success" class="bg-hulk-400 text-gray-900 border-4 border-gray-900 shadow-comic p-4 font-bold rounded-lg flex items-center justify-between transform -rotate-1">
                    <div class="flex items-center gap-2 font-bangers text-xl tracking-wider">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ flash.success }}
                    </div>
                </div>

                <!-- Creador de Grupos -->
                <div class="bg-white dark:bg-gray-800 border-4 border-gray-900 dark:border-comic-dark shadow-comic dark:shadow-comic-dark rounded-xl p-6">
                    <h3 class="text-3xl font-bangers tracking-wider text-gray-900 dark:text-white mb-4 uppercase drop-shadow-sm border-b-2 border-gray-900 inline-block">Crear Nuevo Grupo</h3>
                    
                    <form @submit.prevent="submitGroup" class="flex gap-4 items-end mt-4">
                        <div class="flex-1">
                            <InputLabel for="name" value="Nombre del Grupo (Ej. Sistemas 4A)" />
                            <TextInput
                                id="name"
                                type="text"
                                class="mt-1 block w-full border-2 border-gray-900"
                                v-model="formGroup.name"
                                required
                            />
                        </div>
                        <PrimaryButton class="bg-blue-600 hover:bg-blue-700 border-2 border-gray-900 shadow-[2px_2px_0px_#111827] text-xl font-bangers tracking-widest px-6 py-3 uppercase" :class="{ 'opacity-25': formGroup.processing }" :disabled="formGroup.processing">
                            ¡CREAR GRUPO!
                        </PrimaryButton>
                    </form>
                    <div v-if="formGroup.errors.name" class="text-red-600 font-bold mt-2">{{ formGroup.errors.name }}</div>

                    <!-- Lista de Grupos Activos -->
                    <div class="mt-8" v-if="groups.length > 0">
                        <h4 class="text-2xl font-bangers tracking-wider text-comic-purple dark:text-hulk-400 mb-4 uppercase">Grupos Activos</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div v-for="grp in groups" :key="grp.id" class="p-4 border-2 border-gray-900 bg-yellow-50 dark:bg-gray-700 shadow-[2px_2px_0px_#111827] flex justify-between items-center group">
                                <div>
                                    <h5 class="font-bold text-gray-900 dark:text-white text-lg">{{ grp.name }}</h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 font-medium">{{ grp.users_count }} estudiantes</p>
                                </div>
                                <div class="flex gap-2">
                                    <button @click="copyInviteLink(grp.invite_code)" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-full border border-gray-900 shadow-[2px_2px_0px_#111827] transition-transform active:translate-y-1 active:shadow-none" title="Copiar Enlace de Invitación">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                    </button>
                                    <button @click="archiveGroup(grp.id)" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full border border-gray-900 shadow-[2px_2px_0px_#111827] transition-transform active:translate-y-1 active:shadow-none" title="Archivar Grupo">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z" />
                                            <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Estudiantes -->
                <div class="bg-white dark:bg-gray-800 border-4 border-gray-900 dark:border-comic-dark shadow-comic dark:shadow-comic-dark rounded-xl p-6">
                    <h3 class="text-3xl font-bangers tracking-wider text-comic-purple dark:text-hulk-400 mb-6 uppercase drop-shadow-sm border-b-2 border-gray-900 inline-block">Directorio de Estudiantes</h3>
                    
                    <div class="overflow-x-auto border-2 border-gray-900 shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-700 border-b-2 border-gray-900 text-gray-800 dark:text-gray-200">
                                    <th class="p-4 font-bangers text-xl tracking-wider">Nombre</th>
                                    <th class="p-4 font-bangers text-xl tracking-wider">Correo</th>
                                    <th class="p-4 font-bangers text-xl tracking-wider text-center">Retos Superados</th>
                                    <th class="p-4 font-bangers text-xl tracking-wider">Grupo Actual</th>
                                    <th class="p-4 font-bangers text-xl tracking-wider text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="student in students" :key="student.id" class="border-b border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-300 hover:bg-yellow-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4 font-bold">{{ student.name }}</td>
                                    <td class="p-4 font-mono text-sm text-gray-500 dark:text-gray-400">{{ student.email }}</td>
                                    <td class="p-4 text-center">
                                        <div class="inline-flex items-center gap-1 bg-hulk-500 text-white px-3 py-1 rounded-full font-bold border border-gray-900 shadow-[1px_1px_0px_#111827]">
                                            <span>{{ student.progress.filter(p => p.completed).length }}</span>
                                            <span class="text-hulk-200 text-sm">/ {{ totalChallenges }}</span>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <span v-if="student.group" class="bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300 font-semibold px-2 py-1 rounded border border-purple-300">
                                            {{ student.group.name }}
                                        </span>
                                        <span v-else class="text-gray-400 italic">Sin asignar</span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <select 
                                                v-if="groups.length > 0"
                                                class="text-sm border-2 border-gray-400 rounded p-1 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                                                @change="assignStudent(student.id, $event.target.value)"
                                            >
                                                <option value="" :selected="!student.group_id">Sin Grupo</option>
                                                <option v-for="grp in groups" :key="grp.id" :value="grp.id" :selected="student.group_id === grp.id">
                                                    {{ grp.name }}
                                                </option>
                                            </select>
                                            <span v-else class="text-xs text-red-500 font-bold">Crea un grupo primero</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="students.length === 0">
                                    <td colspan="5" class="p-8 text-center text-gray-500 italic">No hay estudiantes registrados o no han verificado su cuenta aún.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

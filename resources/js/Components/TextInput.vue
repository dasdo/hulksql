<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="rounded-lg border-2 border-gray-900 shadow-sm focus:border-hulk-500 focus:ring-hulk-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-hulk-500 dark:focus:ring-hulk-500"
        v-model="model"
        ref="input"
    />
</template>

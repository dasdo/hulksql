<script setup>
import { computed } from 'vue';

const emit = defineEmits(['update:checked']);

const props = defineProps({
    checked: {
        type: [Array, Boolean],
        required: true,
    },
    value: {
        default: null,
    },
});

const proxyChecked = computed({
    get() {
        return props.checked;
    },

    set(val) {
        emit('update:checked', val);
    },
});
</script>

<template>
    <input
        type="checkbox"
        :value="value"
        v-model="proxyChecked"
        class="rounded border-2 border-gray-900 text-hulk-600 shadow-sm focus:ring-hulk-500 dark:border-gray-600 dark:bg-gray-900 dark:focus:ring-hulk-500 dark:focus:ring-offset-gray-800"
    />
</template>

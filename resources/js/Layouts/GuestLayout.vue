<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-transparent px-4 py-10"
    >
        <div>
            <Link href="/" class="inline-block transform skew-x-[-10deg] border-4 border-gray-900 bg-hulk-500 px-6 py-2 shadow-comic dark:border-comic-dark dark:shadow-comic-dark">
                <span class="inline-block skew-x-[10deg] font-bangers text-4xl tracking-wider text-gray-900 drop-shadow-md dark:text-white">
                    HULK<span class="text-white dark:text-hulk-400">SQL</span>
                </span>
            </Link>
        </div>

        <div
            class="mt-8 w-full overflow-hidden rounded-xl border-4 border-gray-900 bg-white px-6 py-8 shadow-comic dark:border-comic-dark dark:bg-gray-800 dark:shadow-comic-dark sm:max-w-md"
        >
            <slot />
        </div>
    </div>
</template>

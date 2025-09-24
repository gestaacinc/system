<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: String,
    value: [String, Number],
    icon: Function, // Pass the icon component itself as a prop
    color: {
        type: String,
        default: 'bg-indigo-500',
    }
});
</script>

<template>
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center">
        <div class="flex-shrink-0 mr-4 rounded-md p-3" :class="color">
            <component :is="icon" class="h-6 w-6 text-white" />
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ title }}</p>
            <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ value }}</p>
        </div>
    </div>
</template>
<script setup>
defineProps({
    enrollments: Array,
});

const statusColor = (status) => {
    switch (status) {
        case 'Pending Review': return 'text-blue-500';
        case 'Payment Under Review': return 'text-yellow-500';
        default: return 'text-gray-500';
    }
};
</script>

<template>
     <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg h-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Action Required</h3>
        </div>
        <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
            <li v-if="enrollments.length === 0">
                <p class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">No pending actions. Great job!</p>
            </li>
            <li v-for="enrollment in enrollments" :key="enrollment.id" class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ enrollment.user.name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ enrollment.batch.course.title }} - {{ enrollment.batch.name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold" :class="statusColor(enrollment.status)">{{ enrollment.status }}</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</template>
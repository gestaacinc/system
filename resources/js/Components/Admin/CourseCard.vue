<script setup>
import { computed } from 'vue';
import { TagIcon, ClockIcon, BookOpenIcon, AcademicCapIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    course: Object,
});

const emit = defineEmits(['edit', 'delete']);

const imageUrl = computed(() => {
    return props.course.image_path ? `/storage/${props.course.image_path}` : 'https://via.placeholder.com/400x200.png?text=No+Image';
});
</script>

<template>
     
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:scale-105 h-full flex flex-col">
            <div class="h-48 bg-cover bg-center" :style="{ backgroundImage: `url(${imageUrl})` }"></div>

            <div class="p-6 flex flex-col flex-grow">
                <div class="flex justify-end -mt-12 mb-4">
                     <span :class="course.is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'" class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full shadow">
                        {{ course.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2 truncate" :title="course.title">
                    {{ course.title }}
                </h3>

                <div class="flex flex-wrap gap-2 text-xs text-gray-600 dark:text-gray-400">
                    <span class="flex items-center bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                        <TagIcon class="h-4 w-4 mr-1.5" />
                        {{ course.course_type === 'tesda' ? 'TESDA' : 'Custom' }}
                    </span>
                    <span class="flex items-center bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                        <BookOpenIcon class="h-4 w-4 mr-1.5" />
                        {{ course.sector.name }}
                    </span>
                    <span v-if="course.course_type === 'tesda'" class="flex items-center bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                         <AcademicCapIcon class="h-4 w-4 mr-1.5" />
                        {{ course.level }}
                    </span>
                    <span v-if="course.duration" class="flex items-center bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                         <ClockIcon class="h-4 w-4 mr-1.5" />
                        {{ course.duration }}
                    </span>
                </div>

                <div class="flex-grow"></div>

                <div class="mt-6 flex justify-end space-x-3 border-t dark:border-gray-700 pt-4">
                     <button @click.prevent="$emit('edit', course)" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">Edit</button>
                     <button @click.prevent="$emit('delete', course)" class="text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-800">Delete</button>
                </div>
            </div>
        </div>
     
</template>
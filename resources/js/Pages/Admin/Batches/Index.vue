<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import BatchFormModal from './Partials/BatchFormModal.vue';
import Pagination from '@/Components/Pagination.vue';
import { PencilIcon, TrashIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    batches: Object, // Paginated list of all batches
    courses: Array,  // Full list of courses for the modal dropdown
    filters: Object,
});

const isModalOpen = ref(false);
const isEditMode = ref(false);
const selectedBatch = ref(null);

const openModal = (batch = null) => {
    selectedBatch.value = batch;
    isEditMode.value = !!batch;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedBatch.value = null;
};

const deleteBatch = (batch) => {
    if (confirm(`Are you sure you want to delete the batch "${batch.name}"?`)) {
        router.delete(route('admin.batches.destroy', batch.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Batch Management" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Batch Management</h2>
        </template>

        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm flex items-center justify-between gap-4">
            <div class="flex-1">
                <p class="text-sm text-gray-500">A central place to manage all training schedules.</p>
            </div>
            
            <button @click="openModal()" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                <PlusIcon class="h-4 w-4 mr-2" />
                New Batch
            </button>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Batch Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Parent Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Schedule</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Slots</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Visibility</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-if="batches.data.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No batches created yet.
                            </td>
                        </tr>
                        <tr v-for="batch in batches.data" :key="batch.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ batch.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ batch.course.title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ batch.start_date }} to {{ batch.end_date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">{{ batch.total_slots }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <span :class="batch.is_private ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                    {{ batch.is_private ? 'Private' : 'Public' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button @click="openModal(batch)" class="text-indigo-600 hover:text-indigo-900 mr-4">
                                    <PencilIcon class="h-5 w-5"/>
                                </button>
                                <button @click="deleteBatch(batch)" class="text-red-600 hover:text-red-900">
                                    <TrashIcon class="h-5 w-5"/>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
             <Pagination :links="batches.links" class="p-6" />
        </div>

        <BatchFormModal 
            :show="isModalOpen" 
            :batch="selectedBatch" 
            :courses="courses" 
            :isEditMode="isEditMode" 
            @close="closeModal"
        />

    </AuthenticatedLayout>
</template>
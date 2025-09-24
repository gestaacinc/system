<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import BatchFormModal from './Partials/BatchFormModal.vue';

const props = defineProps({
    course: Object,
});

const isModalOpen = ref(false);
const selectedBatch = ref(null);

const openModal = (batch = null) => {
    selectedBatch.value = batch;
    isModalOpen.value = true;
};
</script>
<template>
    <Head :title="`Batches for ${course.title}`" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Manage Batches for: {{ course.title }}
            </h2>
        </template>

        <div class="flex justify-end mb-4">
            <button @click="openModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-md">New Batch</button>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Dates</th>
                        <th class="px-6 py-3 text-center">Slots</th>
                        <th class="px-6 py-3 text-left">Price</th>
                        <th class="px-6 py-3 text-center">Visibility</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr v-if="course.batches.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No batches created for this course yet.</td>
                    </tr>
                    <tr v-for="batch in course.batches" :key="batch.id">
                        <td class="px-6 py-4">{{ batch.name }}</td>
                        <td class="px-6 py-4">{{ batch.start_date }} to {{ batch.end_date }}</td>
                        <td class="px-6 py-4 text-center">{{ batch.enrollments_count }} / {{ batch.total_slots }}</td>
                        <td class="px-6 py-4">₱{{ batch.price }}</td>
                        <td class="px-6 py-4 text-center">{{ batch.is_private ? 'Private' : 'Public' }}</td>
                        <td class="px-6 py-4 text-center">{{ batch.is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="px-6 py-4 text-right">
                            <button @click="openModal(batch)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BatchFormModal :show="isModalOpen" :batch="selectedBatch" :courseId="course.id" @close="isModalOpen = false" />
    </AuthenticatedLayout>
</template>
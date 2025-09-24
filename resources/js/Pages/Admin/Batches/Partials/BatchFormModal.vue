<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import VueDatePicker from '@vuepic/vue-datepicker'; // <-- Import
import '@vuepic/vue-datepicker/dist/main.css';      // <-- Import CSS

const props = defineProps({
    show: Boolean,
    batch: Object,
    courses: Array,
    isEditMode: Boolean,
});

const emit = defineEmits(['close']);

const form = useForm({
    course_id: null,
    name: '',
    schedule_type: 'date_range',
    start_date: '',
    end_date: '',
    specific_dates: [],
    total_slots: 25,
    price: 0.00,
    is_private: false,
    is_active: true,
});

watch(() => props.batch, (newBatch) => {
    form.clearErrors();
    if (newBatch) {
        form.course_id = newBatch.course_id;
        form.name = newBatch.name;
        form.start_date = newBatch.start_date;
        form.end_date = newBatch.end_date;
        form.total_slots = newBatch.total_slots;
        form.price = newBatch.price;
        form.is_private = newBatch.is_private;
        form.is_active = newBatch.is_active;
    } else {
        form.reset();
    }
});

const submit = () => {
    if (props.isEditMode) {
        form.put(route('admin.batches.update', props.batch.id), {
            onSuccess: () => emit('close'),
        });
    } else {
        form.post(route('admin.batches.store'), {
            onSuccess: () => emit('close'),
        });
    }
};
</script>

<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6 bg-white dark:bg-gray-800 max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ isEditMode ? 'Edit Batch' : 'Create New Batch' }}</h2>
            <form @submit.prevent="submit" class="mt-6 space-y-6">
                
                <div>
                    <label for="course_id" class="block text-sm font-medium">Course</label>
                    <select v-model="form.course_id" id="course_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <option :value="null" disabled>Select a course</option>
                        <option v-for="course in courses" :key="course.id" :value="course.id">
                            {{ course.title }}
                        </option>
                    </select>
                    <div v-if="form.errors.course_id" class="text-sm text-red-600 mt-1">{{ form.errors.course_id }}</div>
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium">Batch Name</label>
                    <input v-model="form.name" id="name" type="text" placeholder="e.g., October 2025 - Morning" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                    <div v-if="form.errors.name" class="text-sm text-red-600 mt-1">{{ form.errors.name }}</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium">Start Date</label>
                        <input v-model="form.start_date" id="start_date" type="date" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.start_date" class="text-sm text-red-600 mt-1">{{ form.errors.start_date }}</div>
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium">End Date</label>
                        <input v-model="form.end_date" id="end_date" type="date" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.end_date" class="text-sm text-red-600 mt-1">{{ form.errors.end_date }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="total_slots" class="block text-sm font-medium">Total Slots</label>
                        <input v-model="form.total_slots" id="total_slots" type="number" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.total_slots" class="text-sm text-red-600 mt-1">{{ form.errors.total_slots }}</div>
                    </div>
                     <div>
                        <label for="price" class="block text-sm font-medium">Price (₱)</label>
                        <input v-model="form.price" id="price" type="number" step="0.01" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.price" class="text-sm text-red-600 mt-1">{{ form.errors.price }}</div>
                    </div>
                </div>

                <div class="flex items-center space-x-8">
                     <div class="flex items-center">
                        <input v-model="form.is_private" id="is_private" type="checkbox" class="rounded text-indigo-600">
                        <label for="is_private" class="ml-2 text-sm font-medium">Mark as Private</label>
                    </div>
                    <div class="flex items-center">
                        <input v-model="form.is_active" id="is_active" type="checkbox" class="rounded text-indigo-600">
                        <label for="is_active" class="ml-2 text-sm font-medium">Active for Enrollment</label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t dark:border-gray-700">
                    <button type="button" @click="$emit('close')" class="px-4 py-2 text-sm font-medium border rounded-md">Cancel</button>
                    <button type="submit" :disabled="form.processing" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 disabled:opacity-50">
                        {{ isEditMode ? 'Update Batch' : 'Create Batch' }}
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
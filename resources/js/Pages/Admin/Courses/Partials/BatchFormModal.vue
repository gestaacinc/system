<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch, computed } from 'vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    show: Boolean,
    batch: Object, // for editing
    courseId: Number, // for creating
});

const emit = defineEmits(['close']);

const form = useForm({
    name: '',
    start_date: '',
    end_date: '',
    total_slots: 25,
    price: 0.00,
    is_private: false,
    is_active: true,
});

const isEditMode = computed(() => !!props.batch);

watch(() => props.batch, (newBatch) => {
    if (newBatch) {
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
    if (isEditMode.value) {
        form.put(route('admin.batches.update', props.batch.id), {
            onSuccess: () => emit('close'),
        });
    } else {
        form.post(route('admin.batches.store', props.courseId), {
            onSuccess: () => emit('close'),
        });
    }
};
</script>
<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ isEditMode ? 'Edit Batch' : 'Create New Batch' }}</h2>
            <form @submit.prevent="submit" class="mt-6 space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium">Batch Name</label>
                    <input v-model="form.name" id="name" type="text" placeholder="e.g., October 2025 - Morning" class="mt-1 block w-full rounded-md">
                    <div v-if="form.errors.name" class="text-sm text-red-600 mt-1">{{ form.errors.name }}</div>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" @click="$emit('close')" class="px-4 py-2 border rounded-md">Cancel</button>
                    <button type="submit" :disabled="form.processing" class="px-4 py-2 text-white bg-indigo-600 rounded-md">{{ isEditMode ? 'Update Batch' : 'Create Batch' }}</button>
                </div>
            </form>
        </div>
    </Modal>
</template>
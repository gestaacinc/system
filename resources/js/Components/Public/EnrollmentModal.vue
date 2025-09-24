<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import LoginOrRegisterForm from './LoginOrRegisterForm.vue';
import { CheckIcon } from '@heroicons/vue/24/outline';


const props = defineProps({
    show: Boolean,
    batches: Array,
    enrollmentType: { // 'individual' or 'group'
        type: String,
        default: 'individual'
    }
});

const emit = defineEmits(['close']);

const user = usePage().props.auth.user;

const step = ref(user ? 1 : 2); // If user is logged in, skip to step 1. Otherwise start at auth (step 2).
const selectedBatchId = ref(null);
const groupSlots = ref(1);

const selectedBatch = computed(() => {
    return props.batches.find(b => b.id === selectedBatchId.value);
});

const proceedToConfirmation = () => {
    step.value = 3;
};

const confirmReservation = () => {
    if (props.enrollmentType === 'individual') {
        router.post(route('enroll.store', selectedBatchId.value), {}, {
            onSuccess: () => emit('close'),
            preserveState: false, // Force a redirect to the dashboard
        });
    } else {
        // Future logic for group booking
        alert('Group booking coming soon!');
    }
};
</script>

<template>
    <Modal :show="show" @close="emit('close')">
        <div class="p-8">
            <div v-if="step === 1">
                <h2 class="text-2xl font-bold text-brand-navy mb-6">Select Your Training</h2>
                <div>
                    <label for="batch_select" class="block text-sm font-medium">Available Batches</label>
                    <select id="batch_select" v-model="selectedBatchId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option :value="null" disabled>-- Choose a training schedule --</option>
                        <option v-for="batch in batches" :key="batch.id" :value="batch.id" :disabled="batch.available_slots <= 0">
                            {{ batch.course.title }} - {{ batch.name }} ({{ batch.available_slots }} slots left)
                        </option>
                    </select>
                </div>

                <div v-if="selectedBatch" class="mt-4 p-4 bg-gray-50 rounded-lg border">
                    <p><strong>Price:</strong> ₱{{ Number(selectedBatch.price).toLocaleString() }}</p>
                    <p><strong>Schedule:</strong> {{ new Date(selectedBatch.start_date).toLocaleDateString() }} to {{ new Date(selectedBatch.end_date).toLocaleDateString() }}</p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button @click="proceedToConfirmation" :disabled="!selectedBatch" class="px-6 py-3 bg-brand-green text-white font-semibold rounded-lg hover:bg-opacity-90 disabled:bg-gray-300">Next</button>
                </div>
            </div>

            <div v-if="step === 2">
                <LoginOrRegisterForm @success="step = 1" />
            </div>

             <div v-if="step === 3 && selectedBatch">
                <h2 class="text-2xl font-bold text-brand-navy mb-6">Confirm Your Reservation</h2>
                <div class="p-4 bg-gray-50 rounded-lg border space-y-2">
                    <p>You are reserving a slot for:</p>
                    <p class="font-bold text-lg">{{ selectedBatch.course.title }}</p>
                    <p class="text-sm text-gray-600">{{ selectedBatch.name }}</p>
                    <p class="font-semibold">Price: ₱{{ Number(selectedBatch.price).toLocaleString() }}</p>
                </div>
                <div class="mt-6 flex justify-end">
                    <button @click="confirmReservation" class="flex items-center px-6 py-3 bg-brand-green text-white font-semibold rounded-lg hover:bg-opacity-90">
                        <CheckIcon class="h-5 w-5 mr-2"/>
                        Confirm My Slot
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>
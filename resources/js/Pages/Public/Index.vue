<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import EnrollmentModal from '@/Components/Public/EnrollmentModal.vue';
import { UserIcon, UserGroupIcon, DocumentCheckIcon, CreditCardIcon, SparklesIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    batches: Array,
});

const showEnrollmentModal = ref(false);
const enrollmentType = ref('individual');

const openEnrollmentModal = (type) => {
    enrollmentType.value = type;
    showEnrollmentModal.value = true;
};
</script>

<template>
    <Head title="Welcome to GESTAAC" />

    <PublicLayout>
        <div class="relative bg-gradient-to-br from-white via-white to-brand-green-light overflow-hidden pt-16 pb-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <img src="/images/logo.png" alt="GESTAAC Logo" class="h-24 sm:h-32 w-auto mx-auto mb-6">
                    <div class="mb-6 inline-flex items-center space-x-3 bg-white/60 backdrop-blur-sm border border-gray-200 py-2 px-4 rounded-full">
                        <img src="/images/tesda-logo.png" alt="TESDA Logo" class="h-8 w-auto">
                        <span class="font-semibold text-brand-navy text-sm">Official TESDA Accredited Center</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight text-brand-navy sm:text-5xl lg:text-6xl">Cultivate Your Skills</h1>
                    <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600">Welcome to GESTAAC, your partner in professional development in Naguilian, La Union.</p>
                </div>

                <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
                    <template v-if="batches.length > 0">
                        <button @click="openEnrollmentModal('individual')" class="bg-white p-8 rounded-2xl shadow-lg text-center hover:scale-105 transition-transform duration-300 border border-gray-100">
                            <UserIcon class="h-12 w-12 mx-auto mb-4 text-brand-green"/>
                            <h2 class="text-2xl font-bold text-brand-navy">Enroll as an Individual</h2>
                            <p class="mt-2 text-gray-600">Select your course and book your slot instantly.</p>
                        </button>
                        <button @click="openEnrollmentModal('group')" class="bg-white p-8 rounded-2xl shadow-lg text-center hover:scale-105 transition-transform duration-300 border border-gray-100">
                            <UserGroupIcon class="h-12 w-12 mx-auto mb-4 text-brand-green"/>
                            <h2 class="text-2xl font-bold text-brand-navy">Book for a Group</h2>
                            <p class="mt-2 text-gray-600">Reserve multiple slots for your team. (Coming Soon)</p>
                        </button>
                    </template>
                    <template v-else>
                        <div class="bg-white p-8 rounded-2xl shadow-lg text-center border border-gray-100 opacity-70">
                            <UserIcon class="h-12 w-12 mx-auto mb-4 text-gray-400"/>
                            <h2 class="text-2xl font-bold text-gray-500">Enroll as an Individual</h2>
                            <p class="mt-2 text-gray-500 font-semibold">Check back soon for new schedules!</p>
                        </div>
                        <div class="bg-white p-8 rounded-2xl shadow-lg text-center border border-gray-100 opacity-70">
                            <UserGroupIcon class="h-12 w-12 mx-auto mb-4 text-gray-400"/>
                            <h2 class="text-2xl font-bold text-gray-500">Book for a Group</h2>
                            <p class="mt-2 text-gray-500 font-semibold">Check back soon for new schedules!</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <section id="how-it-works" class="bg-white dark:bg-gray-800 py-24">
            </section>
        
        <EnrollmentModal 
            :show="showEnrollmentModal" 
            :batches="batches"
            :enrollmentType="enrollmentType"
            @close="showEnrollmentModal = false"
        />
    </PublicLayout>
</template>
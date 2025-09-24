<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { UsersIcon, CurrencyDollarIcon, CalendarDaysIcon, ClockIcon, AcademicCapIcon, TagIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    batch: Object,
});

const imageUrl = `/storage/${props.batch.course.image_path}`;
</script>

<template>
    <Head :title="batch.course.title" />

    <PublicLayout>
        <div class="bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div>
                        <img :src="imageUrl" alt="Course Image" class="w-full h-80 object-cover rounded-xl shadow-lg mb-8">
                        <h1 class="text-3xl font-extrabold text-brand-navy dark:text-white">{{ batch.course.title }}</h1>
                        <p class="text-xl font-medium text-gray-600 dark:text-gray-400 mt-2">{{ batch.name }}</p>
                        
                        <div class="mt-6 text-lg text-gray-700 dark:text-gray-300 space-y-4">
                            <p>{{ batch.course.description }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-xl shadow-lg border dark:border-gray-700">
                        <h2 class="text-2xl font-bold text-brand-navy dark:text-white mb-6">Training Details</h2>
                        <div class="space-y-4 text-gray-700 dark:text-gray-300">
                             <div class="flex items-center"><UsersIcon class="h-6 w-6 mr-3 text-brand-green" /><span v-if="batch.available_slots > 5" class="font-semibold text-green-600">{{ batch.available_slots }} Slots Available</span><span v-else-if="batch.available_slots > 0" class="font-semibold text-yellow-600">Only {{ batch.available_slots }} slots left!</span><span v-else class="font-semibold text-red-600">Fully Booked</span></div>
                             <div class="flex items-center"><CurrencyDollarIcon class="h-6 w-6 mr-3 text-brand-green" /><span>Price: <span class="font-bold">₱{{ Number(batch.price).toLocaleString() }}</span></span></div>
                             <div class="flex items-center"><CalendarDaysIcon class="h-6 w-6 mr-3 text-brand-green" /><span>Schedule: <span class="font-bold">{{ new Date(batch.start_date).toLocaleDateString() }} to {{ new Date(batch.end_date).toLocaleDateString() }}</span></span></div>
                             <div v-if="batch.course.duration" class="flex items-center"><ClockIcon class="h-6 w-6 mr-3 text-brand-green" /><span>Duration: <span class="font-bold">{{ batch.course.duration }}</span></span></div>
                             <div v-if="batch.course.level" class="flex items-center"><AcademicCapIcon class="h-6 w-6 mr-3 text-brand-green" /><span>Level: <span class="font-bold">{{ batch.course.level }}</span></span></div>
                             <div class="flex items-center"><TagIcon class="h-6 w-6 mr-3 text-brand-green" /><span>Sector: <span class="font-bold">{{ batch.course.sector.name }}</span></span></div>
                        </div>

                        <div class="mt-8 border-t dark:border-gray-700 pt-6">
                            <div v-if="batch.available_slots > 0" class="space-y-4">
                                <Link :href="route('enroll.store', batch.id)" method="post" as="button" class="w-full text-center px-6 py-4 bg-brand-green text-white rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all duration-300">
                                    Enroll as an Individual
                                </Link>
                                <button disabled class="w-full text-center px-6 py-4 bg-gray-300 text-gray-500 rounded-lg font-semibold cursor-not-allowed">Book for a Group (Coming Soon)</button>
                            </div>
                            <div v-else>
                                <button disabled class="w-full text-center px-6 py-4 bg-gray-300 text-gray-500 rounded-lg font-semibold cursor-not-allowed">Join Waitlist (Coming Soon)</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
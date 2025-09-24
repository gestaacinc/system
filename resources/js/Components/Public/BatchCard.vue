<script setup>
import { computed } from 'vue';
import { UsersIcon, CurrencyDollarIcon, CalendarDaysIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3'; // <-- ADD THIS IMPORT

const props = defineProps({
    batch: Object,
});

const imageUrl = computed(() => {
    return props.batch.course.image_path ? `/storage/${props.batch.course.image_path}` : 'https://via.placeholder.com/400x200.png?text=GESTAAC';
});
</script>

<template>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-2xl">
        <div class="relative">
            <img :src="imageUrl" alt="Course Image" class="h-52 w-full object-cover">
            <div class="absolute top-0 right-0 bg-brand-navy text-white px-3 py-1.5 m-3 rounded-md text-sm font-semibold">
                {{ batch.course.sector.name }}
            </div>
        </div>

        <div class="p-6 flex-grow flex flex-col">
            <h3 class="text-xl font-bold text-brand-navy dark:text-gray-100 mb-2" :title="batch.course.title">
                {{ batch.course.title }}
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ batch.name }}</p>

            <div class="mt-auto space-y-3 text-sm text-gray-700 dark:text-gray-300 border-t dark:border-gray-700 pt-4">
                 <div class="flex items-center">
                    <UsersIcon class="h-5 w-5 mr-3 text-brand-gold" />
                    <span v-if="batch.available_slots > 0" class="font-semibold text-green-600">{{ batch.available_slots }} Slots Available</span>
                    <span v-else class="font-semibold text-red-600">Fully Booked</span>
                </div>
                <div class="flex items-center">
                    <CurrencyDollarIcon class="h-5 w-5 mr-3 text-brand-gold" />
                    <span class="font-semibold">₱{{ Number(batch.price).toLocaleString() }}</span>
                </div>
                <div class="flex items-center">
                    <CalendarDaysIcon class="h-5 w-5 mr-3 text-brand-gold" />
                    <span>{{ new Date(batch.start_date).toLocaleDateString() }} to {{ new Date(batch.end_date).toLocaleDateString() }}</span>
                </div>
            </div>

            <div class="mt-6">
                <Link :href="route('batches.show', batch.id)" class="block w-full text-center px-4 py-3 bg-brand-navy text-white rounded-lg font-semibold hover:bg-opacity-90 transition-colors duration-300">
                    View Details
                </Link>
            </div>
        </div>
    </div>
</template>
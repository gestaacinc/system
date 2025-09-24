<script setup>
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import StatCard from '@/Components/Admin/StatCard.vue';
import CourseList from '@/Components/Admin/CourseList.vue';
import ActionableEnrollments from '@/Components/Admin/ActionableEnrollments.vue';
import CourseFormModal from './Courses/Partials/CourseFormModal.vue'; // <-- Import the modal
import { ref } from 'vue'; // <-- Import ref
import { ChartBarIcon, BookOpenIcon, UsersIcon, BellAlertIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    stats: Object,
    recentCourses: Array,
    actionableEnrollments: Array,
    sectors: Array, // <-- Make sure sectors are passed to the dashboard from the controller
});

// ADDED: Logic to control the modal
const isModalOpen = ref(false);
const openModal = () => {
    isModalOpen.value = true;
};
const closeModal = () => {
    isModalOpen.value = false;
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Super Admin Dashboard</h2>
        </template>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <StatCard title="Total Courses" :value="stats.totalCourses" :icon="BookOpenIcon" />
            <StatCard title="Active Batches" :value="stats.activeBatches" :icon="ChartBarIcon" />
            <StatCard title="Total Students" :value="stats.totalStudents" :icon="UsersIcon" />
            <StatCard title="Pending Approvals" :value="stats.pendingEnrollments" :icon="BellAlertIcon" color="bg-yellow-500" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <CourseList :courses="recentCourses" @newCourse="openModal" />
            </div>

            <div class="lg:col-span-1">
                <ActionableEnrollments :enrollments="actionableEnrollments" />
            </div>
        </div>
        
        <CourseFormModal :show="isModalOpen" @close="closeModal" :sectors="sectors"/>

    </AuthenticatedLayout>
</template>
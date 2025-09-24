<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Admin/AuthenticatedLayout.vue';
import CourseFormModal from './Partials/CourseFormModal.vue';
import Pagination from '@/Components/Pagination.vue';
import CourseCard from '@/Components/Admin/CourseCard.vue';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    courses: Object,
    sectors: Array,
    filters: Object,
});

const search = ref(props.filters.search);

watch(search, debounce(function (value) {
    router.get(route('admin.courses.index'), {
        search: value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300));

const isModalOpen = ref(false);
const isEditMode = ref(false);
const selectedCourse = ref(null);

const openModal = (course = null) => {
    selectedCourse.value = course;
    isEditMode.value = !!course;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedCourse.value = null;
};

const deleteCourse = (course) => {
    if (confirm(`Are you sure you want to delete the course "${course.title}"?`)) {
        router.delete(route('admin.courses.destroy', course.id));
    }
};
</script>

<template>
    <Head title="Manage Courses" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Manage Courses</h2>
        </template>

        <div class="mb-6 flex items-center justify-end gap-4">
            <div class="relative w-full max-w-md">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" />
                </div>
                <input type="text" v-model="search" placeholder="Search by course or sector..." class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm h-10">
            </div>

            <button @click="openModal()" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 h-10">
                <PlusIcon class="h-4 w-4 mr-2" />
                New Course
            </button>
        </div>

        <div v-if="courses.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <CourseCard
                v-for="course in courses.data"
                :key="course.id"
                :course="course"
                @edit="openModal(course)"
                @delete="deleteCourse(course)"
            />
        </div>

        <div v-else class="text-center py-12 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
            <p class="text-gray-500 dark:text-gray-400">No courses found for the current search.</p>
        </div>

        <Pagination :links="courses.links" class="mt-8" />

        <CourseFormModal :show="isModalOpen" :course="selectedCourse" :sectors="sectors" :isEditMode="isEditMode" @close="closeModal"/>

    </AuthenticatedLayout>
</template>
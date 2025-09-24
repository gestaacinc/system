<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ToastNotification from '@/Components/Admin/ToastNotification.vue';
import {
    Bars3Icon,
    HomeIcon,
    BookOpenIcon,
    UsersIcon,
    BellIcon,
    ChartBarIcon,
    CalendarDaysIcon
} from '@heroicons/vue/24/outline';

// Reactive state for mobile sidebar
const sidebarOpen = ref(false);

// Get user from Inertia props
const user = usePage().props.auth.user;

// Dynamic Date and Time
const currentTime = ref('');
const currentDate = ref('');
let timer;

const updateDateTime = () => {
    const now = new Date();
    currentDate.value = now.toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    currentTime.value = now.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit', second: '2-digit' });
};

onMounted(() => {
    updateDateTime();
    timer = setInterval(updateDateTime, 1000);
});

onUnmounted(() => {
    clearInterval(timer);
});

// Toast Notification Logic
const page = usePage();
const toast = ref({ message: null, type: null });

watch(() => page.props.flash, (flash) => {
    if (!flash || (!flash.success && !flash.error)) {
        return;
    }

    // Set the toast message by creating a new object
    toast.value = {
        message: flash.success || flash.error,
        type: flash.success ? 'success' : 'error'
    };

    // Clear the toast by replacing the object after a delay
    setTimeout(() => {
        toast.value = { message: null, type: null };
    }, 3000); // Matched timeout to the toast's internal duration

}, { deep: true });
</script>

<template>
    <div class="flex h-screen bg-gray-100 dark:bg-gray-900 font-sans">
        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0 md:flex md:flex-col"
        >
            <div class="flex items-center justify-center h-20 border-b dark:border-gray-700">
                <h1 class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">Admin Panel</h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <Link :href="route('admin.dashboard')" :class="{ 'bg-indigo-600 text-white': route().current('admin.dashboard'), 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700': !route().current('admin.dashboard') }" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200">
                    <HomeIcon class="h-5 w-5 mr-3" />
                    Dashboard
                </Link>
                <Link :href="route('admin.courses.index')" :class="{ 'bg-indigo-600 text-white': route().current('admin.courses.*'), 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700': !route().current('admin.courses.*') }" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200">
                    <BookOpenIcon class="h-5 w-5 mr-3" />
                    Courses
                </Link>
                <Link :href="route('admin.batches.index')" :class="{ 'bg-indigo-600 text-white': route().current('admin.batches.*'), 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700': !route().current('admin.batches.*') }" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200">
                    <CalendarDaysIcon class="h-5 w-5 mr-3" /> Batch Management
                </Link>
             </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex items-center justify-between px-6 py-4 bg-white dark:bg-gray-800 border-b dark:border-gray-700">
                <div class="flex items-center">
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden mr-4 text-gray-500 dark:text-gray-300 focus:outline-none">
                        <Bars3Icon class="h-6 w-6" />
                    </button>
                    <div v-if="$slots.header" class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                         <slot name="header" />
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ currentTime }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ currentDate }}</p>
                    </div>

                    <button class="relative text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-white focus:outline-none">
                        <BellIcon class="h-6 w-6" />
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">3</span>
                    </button>
                    

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="flex items-center text-sm font-medium text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-white focus:outline-none transition duration-150 ease-in-out">
                                <div>{{ user.name }}</div>
                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.edit')"> Profile </DropdownLink>
                            <DropdownLink :href="route('admin.logout')" method="post" as="button">
                                Log Out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                <slot />
            </main>

            <footer class="text-center p-4 text-sm text-gray-500 dark:text-gray-400 border-t dark:border-gray-700">
                &copy; {{ new Date().getFullYear() }} GESTAAC Inc. All rights reserved.
            </footer>
        </div>
    </div>
    
    <!-- Toast Notification Container -->
    <div aria-live="assertive" class="fixed inset-0 flex items-end px-4 py-6 pointer-events-none sm:p-6 sm:items-start z-50">
        <div class="w-full flex flex-col items-center space-y-4 sm:items-end">
            <ToastNotification v-if="toast.message" :message="toast.message" :type="toast.type" />
        </div>
    </div>
</template>
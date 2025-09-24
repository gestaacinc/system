<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline';

const user = usePage().props.auth.user;
const mobileMenuOpen = ref(false);
</script>

<template>
    <div class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans">
        
        <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-40">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex-shrink-0">
                        <Link :href="route('home')">
                            <img src="/images/logo.png" alt="GESTAAC Logo" class="h-16 w-auto">
                        </Link>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#how-it-works" class="font-semibold text-gray-600 dark:text-gray-300 hover:text-brand-green transition-colors">How It Works</a>
                        <template v-if="user">
                             <Link :href="route('dashboard')" class="px-5 py-2.5 bg-brand-navy text-white rounded-md text-sm font-semibold hover:bg-opacity-90">Dashboard</Link>
                        </template>
                        <template v-else>
                            <Link :href="route('login')" class="px-5 py-2.5 bg-brand-green text-white rounded-md text-sm font-semibold hover:bg-opacity-90 transition-opacity">Login</Link>
                        </template>
                    </div>
                    <div class="md:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <Bars3Icon v-if="!mobileMenuOpen" class="h-6 w-6" />
                            <XMarkIcon v-else class="h-6 w-6" />
                        </button>
                    </div>
                </div>
            </nav>
            <div v-if="mobileMenuOpen" class="md:hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="#how-it-works" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-200 hover:text-white hover:bg-brand-green">How It Works</a>
                     <template v-if="user">
                        <Link :href="route('dashboard')" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-200 hover:text-white hover:bg-brand-green">Dashboard</Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-200 hover:text-white hover:bg-brand-green">Login</Link>
                    </template>
                </div>
            </div>
        </header>

        <main>
            <slot />
        </main>

        <footer class="bg-white dark:bg-gray-800 border-t dark:border-gray-700">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-6">
                    <div class="text-center sm:text-left text-sm text-gray-500 dark:text-gray-400">
                        <p class="font-semibold">Great Enthusiasts of Skills Training Academy and Assessment Center Inc. (GESTAAC)</p>
                        <p>&copy; {{ new Date().getFullYear() }} All Rights Reserved.</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Accredited by:</span>
                        <img src="/images/tesda-logo.png" alt="TESDA Logo" class="h-12 w-auto">
                    </div>
                </div>
            </div>
        </footer>

    </div>
</template>
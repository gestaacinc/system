<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const emit = defineEmits(['success']);

const formType = ref('login'); // 'login' or 'register'

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const registerForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submitLogin = () => {
    loginForm.post(route('login'), {
        onSuccess: () => emit('success'),
    });
};

const submitRegister = () => {
    registerForm.post(route('register'), {
        onSuccess: () => emit('success'),
    });
};
</script>

<template>
    <div>
        <form v-if="formType === 'login'" @submit.prevent="submitLogin" class="space-y-4">
            <h3 class="text-xl font-bold text-brand-navy">Login to Continue</h3>
            <div>
                <label for="login_email">Email</label>
                <input id="login_email" type="email" v-model="loginForm.email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <div v-if="loginForm.errors.email" class="text-sm text-red-600 mt-1">{{ loginForm.errors.email }}</div>
            </div>
            <div>
                <label for="login_password">Password</label>
                <input id="login_password" type="password" v-model="loginForm.password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                 <div v-if="loginForm.errors.password" class="text-sm text-red-600 mt-1">{{ loginForm.errors.password }}</div>
            </div>
            <button :disabled="loginForm.processing" type="submit" class="w-full py-3 px-4 bg-brand-green text-white font-semibold rounded-lg hover:bg-opacity-90">Login</button>
            <p class="text-center text-sm">Don't have an account? <button type="button" @click="formType = 'register'" class="font-semibold text-brand-green hover:underline">Register here</button></p>
        </form>

        <form v-if="formType === 'register'" @submit.prevent="submitRegister" class="space-y-4">
             <h3 class="text-xl font-bold text-brand-navy">Create an Account to Continue</h3>
             <div>
                <label for="register_name">Full Name</label>
                <input id="register_name" type="text" v-model="registerForm.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <div v-if="registerForm.errors.name" class="text-sm text-red-600 mt-1">{{ registerForm.errors.name }}</div>
            </div>
            <div>
                <label for="register_email">Email</label>
                <input id="register_email" type="email" v-model="registerForm.email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <div v-if="registerForm.errors.email" class="text-sm text-red-600 mt-1">{{ registerForm.errors.email }}</div>
            </div>
            <div>
                <label for="register_password">Password</label>
                <input id="register_password" type="password" v-model="registerForm.password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <div v-if="registerForm.errors.password" class="text-sm text-red-600 mt-1">{{ registerForm.errors.password }}</div>
            </div>
            <div>
                <label for="register_password_confirmation">Confirm Password</label>
                <input id="register_password_confirmation" type="password" v-model="registerForm.password_confirmation" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <button :disabled="registerForm.processing" type="submit" class="w-full py-3 px-4 bg-brand-green text-white font-semibold rounded-lg hover:bg-opacity-90">Create Account</button>
            <p class="text-center text-sm">Already have an account? <button type="button" @click="formType = 'login'" class="font-semibold text-brand-green hover:underline">Login here</button></p>
        </form>
    </div>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import slugify from 'slugify';

const props = defineProps({
    show: Boolean,
    course: Object,
    isEditMode: Boolean,
    sectors: Array,
});

const emit = defineEmits(['close']);

const form = useForm({
    title: '',
    slug: '',
    description: '',
    is_active: true,
    course_type: 'custom',
    tesda_program_type: null,
    qualification: '',
    level: null,
    duration: '',
    sector_id: null,
    image: null,
    auto_generate_slug: true,
});

const levelOptions = computed(() => {
    if (form.tesda_program_type === 'cs') return ['Level I', 'Level II', 'Level III', 'Level IV'];
    if (form.tesda_program_type === 'tr') return ['NC I', 'NC II', 'NC III'];
    return [];
});

watch(() => props.course, (newCourse) => {
    form.clearErrors();
    if (newCourse) {
        form.title = newCourse.title;
        form.slug = newCourse.slug;
        form.description = newCourse.description;
        form.is_active = newCourse.is_active;
        form.course_type = newCourse.course_type;
        form.tesda_program_type = newCourse.tesda_program_type;
        form.qualification = newCourse.qualification;
        form.level = newCourse.level;
        form.duration = newCourse.duration;
        form.sector_id = newCourse.sector_id;
        form.image = null;
        form.auto_generate_slug = false;
    } else {
        form.reset();
        form.auto_generate_slug = true;
    }
});

watch([() => form.title, () => form.qualification], ([newTitle, newQualification]) => {
    if (form.auto_generate_slug) {
        const source = form.course_type === 'tesda' ? newQualification : newTitle;
        form.slug = slugify(source, { lower: true, strict: true });
    }
});

const submit = () => {
    // THE FIX: Check for an empty description before submitting
    if (!form.description) {
        form.description = 'No description provided for this course.';
    }

    if (props.isEditMode) {
        form.put(route('admin.courses.update', props.course.id), {
            onSuccess: () => emit('close'),
        });
    } else {
        form.post(route('admin.courses.store'), {
            onSuccess: () => emit('close'),
        });
    }
};
</script>

<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6 bg-white dark:bg-gray-800 max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ isEditMode ? 'Edit Course' : 'Create New Course' }}</h2>
            <form @submit.prevent="submit" class="mt-6 space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Course Type</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center" :class="{ 'cursor-not-allowed': isEditMode }"><input type="radio" v-model="form.course_type" value="custom" class="text-indigo-600 disabled:opacity-50" :disabled="isEditMode"><span class="ml-2 text-sm" :class="isEditMode ? 'text-gray-400 dark:text-gray-500' : 'text-gray-700 dark:text-gray-300'">Custom Program</span></label>
                        <label class="flex items-center" :class="{ 'cursor-not-allowed': isEditMode }"><input type="radio" v-model="form.course_type" value="tesda" class="text-indigo-600 disabled:opacity-50" :disabled="isEditMode"><span class="ml-2 text-sm" :class="isEditMode ? 'text-gray-400 dark:text-gray-500' : 'text-gray-700 dark:text-gray-300'">TESDA Program</span></label>
                    </div>
                </div>

                <div>
                    <label for="sector" class="block text-sm font-medium">Sector</label>
                    <select v-model="form.sector_id" id="sector" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <option :value="null" disabled>Select a sector</option>
                        <option v-for="sector in sectors" :key="sector.id" :value="sector.id">{{ sector.name }}</option>
                    </select>
                    <div v-if="form.errors.sector_id" class="text-sm text-red-600 mt-1">{{ form.errors.sector_id }}</div>
                </div>

                <div v-if="form.course_type === 'custom'">
                    <label for="title" class="block text-sm font-medium">Course Title</label>
                    <input v-model="form.title" id="title" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                    <div v-if="form.errors.title" class="text-sm text-red-600 mt-1">{{ form.errors.title }}</div>
                </div>

                <div v-if="form.course_type === 'tesda'" class="space-y-6 p-4 border border-gray-200 dark:border-gray-700 rounded-md">
                     <div>
                        <label for="qualification" class="block text-sm font-medium">Qualification Name</label>
                        <input v-model="form.qualification" id="qualification" type="text" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.qualification" class="text-sm text-red-600 mt-1">{{ form.errors.qualification }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Program Type</label>
                        <select v-model="form.tesda_program_type" class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                            <option :value="null" disabled>Select a program type</option>
                            <option value="cs">Competency Standard (CS)</option>
                            <option value="tr">Training Regulated (TR)</option>
                        </select>
                         <div v-if="form.errors.tesda_program_type" class="text-sm text-red-600 mt-1">{{ form.errors.tesda_program_type }}</div>
                    </div>
                     <div v-if="form.tesda_program_type">
                        <label for="level" class="block text-sm font-medium">Level</label>
                        <select v-model="form.level" id="level" class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                            <option :value="null" disabled>Select a level</option>
                            <option v-for="option in levelOptions" :key="option" :value="option">{{ option }}</option>
                        </select>
                         <div v-if="form.errors.level" class="text-sm text-red-600 mt-1">{{ form.errors.level }}</div>
                    </div>
                     <div>
                        <label for="duration" class="block text-sm font-medium">Duration</label>
                        <input v-model="form.duration" id="duration" type="text" placeholder="e.g., 240 Hours" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                        <div v-if="form.errors.duration" class="text-sm text-red-600 mt-1">{{ form.errors.duration }}</div>
                    </div>
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium">Slug (URL)</label>
                    <input v-model="form.slug" id="slug" type="text" :disabled="form.auto_generate_slug" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm disabled:bg-gray-200 dark:disabled:bg-gray-700">
                    <div class="flex items-center mt-2">
                         <input v-model="form.auto_generate_slug" id="auto_generate_slug" type="checkbox" class="rounded text-indigo-600">
                         <label for="auto_generate_slug" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Auto-generate from title</label>
                    </div>
                    <div v-if="form.errors.slug" class="text-sm text-red-600 mt-1">{{ form.errors.slug }}</div>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium">Course Image (Optional)</label>
                    <input type="file" @input="form.image = $event.target.files[0]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                    <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full mt-2">{{ form.progress.percentage }}%</progress>
                    <div v-if="form.errors.image" class="text-sm text-red-600 mt-1">{{ form.errors.image }}</div>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium">Description</label>
                    <textarea v-model="form.description" id="description" rows="4" class="mt-1 block w-full border-gray-300 dark:border-gamma-700 dark:bg-gray-900 rounded-md shadow-sm"></textarea>
                </div>
                 <div class="flex items-center">
                    <input v-model="form.is_active" id="is_active" type="checkbox" class="rounded text-indigo-600">
                    <label for="is_active" class="ml-2 text-sm font-medium">Active</label>
                </div>

                <div class="flex justify-end space-x-4 sticky bottom-0 bg-white dark:bg-gray-800 py-4 -mx-6 px-6 border-t dark:border-gray-700">
                    <button type="button" @click="$emit('close')" class="px-4 py-2 text-sm font-medium border rounded-md">Cancel</button>
                    <button type="submit" :disabled="form.processing" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 disabled:opacity-50">
                        {{ isEditMode ? 'Update Course' : 'Create Course' }}
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
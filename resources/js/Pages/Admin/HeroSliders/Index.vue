<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    sliders: Array
});

const showModal = ref(false);
const editingSlider = ref(null);

const form = useForm({
    image: null,
    title: '',
    subtitle: '',
    link: '',
    order: 0,
    status: true,
});

const imagePreview = ref(null);

const onImageChange = (e) => {
    const file = e.target.files[0];
    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
};

const openModal = (slider = null) => {
    if (slider) {
        editingSlider.value = slider;
        form.title = slider.title || '';
        form.subtitle = slider.subtitle || '';
        form.link = slider.link || '';
        form.order = slider.order || 0;
        form.status = !!slider.status;
        imagePreview.value = '/' + slider.image_path;
    } else {
        editingSlider.value = null;
        form.reset();
        imagePreview.value = null;
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    if (editingSlider.value) {
        form.post(route('admin.hero-sliders.update', editingSlider.value.id), {
            forceFormData: true,
            _method: 'put',
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.hero-sliders.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteSlider = (id) => {
    if (confirm('Are you sure you want to delete this slider?')) {
        router.delete(route('admin.hero-sliders.destroy', id));
    }
};
</script>

<template>
    <Head title="Hero Sliders" />

    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Hero Sliders</h2>
                <button @click="openModal()" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Add New Slider
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Image</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="slider in sliders" :key="slider.id">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <img :src="'/' + slider.image_path" class="h-12 w-24 object-cover rounded" />
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ slider.title }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ slider.order }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span :class="slider.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                            {{ slider.status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <button @click="openModal(slider)" class="mr-3 text-indigo-600 hover:text-indigo-900">Edit</button>
                                        <button @click="deleteSlider(slider.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simple Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="w-full max-w-lg rounded-lg bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-lg font-medium">{{ editingSlider ? 'Edit Slider' : 'Add New Slider' }}</h3>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slider Image</label>
                        <div class="mt-2 text-center">
                            <div v-if="imagePreview" class="mb-4 h-40 w-full overflow-hidden rounded bg-gray-100">
                                <img :src="imagePreview" class="h-full w-full object-cover" />
                            </div>
                            <input type="file" @change="onImageChange" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input v-model="form.title" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Subtitle</label>
                        <input v-model="form.subtitle" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Link</label>
                        <input v-model="form.link" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                    </div>
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Order</label>
                            <input v-model="form.order" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        <div class="flex items-center pt-6">
                            <input v-model="form.status" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                            <label class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="closeModal" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">Cancel</button>
                        <button type="submit" :disabled="form.processing" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

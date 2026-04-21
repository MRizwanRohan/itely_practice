<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    settings: Object
});

const getSetting = (key) => {
    const setting = props.settings.find(s => s.key === key);
    return setting ? setting.value : '';
};

const form = useForm({
    logo: null,
    favicon: null,
    site_name: getSetting('site_name'),
    contact_email: getSetting('contact_email'),
    contact_phone: getSetting('contact_phone'),
    address: getSetting('address'),
    facebook: getSetting('facebook'),
    twitter: getSetting('twitter'),
    instagram: getSetting('instagram'),
    linkedin: getSetting('linkedin'),
});

const logoPreview = ref(getSetting('logo') ? '/' + getSetting('logo') : null);
const faviconPreview = ref(getSetting('favicon') ? '/' + getSetting('favicon') : null);

const onLogoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const onFaviconChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.favicon = file;
        faviconPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('admin.settings.update'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="General Settings" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">General Settings</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" class="space-y-8">
                            <!-- Basic Settings -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Basic Information</h3>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <!-- Site Logo -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Site Logo</label>
                                        <div class="mt-2 flex items-center space-x-4">
                                            <div v-if="logoPreview" class="h-16 w-16 overflow-hidden rounded bg-gray-100 flex items-center justify-center">
                                                <img :src="logoPreview" class="max-h-full max-w-full object-contain" />
                                            </div>
                                            <input type="file" @change="onLogoChange" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
                                        </div>
                                    </div>

                                    <!-- Favicon -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Favicon</label>
                                        <div class="mt-2 flex items-center space-x-4">
                                            <div v-if="faviconPreview" class="h-8 w-8 overflow-hidden rounded bg-gray-100 flex items-center justify-center">
                                                <img :src="faviconPreview" class="max-h-full max-w-full object-contain" />
                                            </div>
                                            <input type="file" @change="onFaviconChange" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
                                        </div>
                                    </div>

                                    <!-- Site Name -->
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Site Name</label>
                                        <input v-model="form.site_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                    </div>

                                    <!-- Contact Email -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Contact Email</label>
                                        <input v-model="form.contact_email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                    </div>

                                    <!-- Contact Phone -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Contact Phone</label>
                                        <input v-model="form.contact_phone" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                    </div>

                                    <!-- Address -->
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Address</label>
                                        <textarea v-model="form.address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Social Links</h3>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Facebook URL</label>
                                        <input v-model="form.facebook" type="url" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://facebook.com/..." />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Twitter URL</label>
                                        <input v-model="form.twitter" type="url" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://twitter.com/..." />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Instagram URL</label>
                                        <input v-model="form.instagram" type="url" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://instagram.com/..." />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">LinkedIn URL</label>
                                        <input v-model="form.linkedin" type="url" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://linkedin.com/..." />
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" :disabled="form.processing" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

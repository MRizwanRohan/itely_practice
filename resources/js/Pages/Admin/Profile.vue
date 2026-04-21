<template>
  <AdminLayout>
    <template #breadcrumb>
      <span class="font-semibold text-slate-900">Profile</span>
    </template>

    <Head title="Profile" />

    <div class="space-y-6">
      <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <UpdateProfileInformationForm
          :must-verify-email="pageProps.mustVerifyEmail"
          :status="pageProps.status"
        />
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <UpdatePasswordForm />
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <DeleteUserForm />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';

const page = usePage();
const pageProps = computed(() => page.props || {});
</script>

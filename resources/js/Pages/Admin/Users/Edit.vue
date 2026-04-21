<template>
  <AdminLayout>
    <template #header>
      <h1 class="text-2xl font-semibold">Edit User</h1>
    </template>

    <form @submit.prevent="submit" class="space-y-6">
      <div>
        <label class="block text-sm font-medium text-slate-700">Name</label>
        <input v-model="form.name" type="text" class="mt-2 block w-full rounded-lg border px-4 py-2" />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Email</label>
        <input v-model="form.email" type="email" class="mt-2 block w-full rounded-lg border px-4 py-2" />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Password (leave blank to keep current password)</label>
        <input v-model="form.password" type="password" class="mt-2 block w-full rounded-lg border px-4 py-2" />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Confirm Password</label>
        <input v-model="form.password_confirmation" type="password" class="mt-2 block w-full rounded-lg border px-4 py-2" />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Role</label>
        <select v-model="form.role" class="mt-2 block w-full rounded-lg border px-4 py-2">
          <option value="Admin">Admin</option>
          <option value="User">User</option>
        </select>
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Save</button>
        <Link href="/admin/users" class="text-slate-600 hover:text-slate-900">Cancel</Link>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  user: Object,
});

const form = reactive({
  name: props.user.name,
  email: props.user.email,
  password: '',
  password_confirmation: '',
  role: props.user.roles.length ? props.user.roles[0] : 'User',
});

function submit() {
  router.put(route('admin.users.update', props.user.id), form);
}
</script>

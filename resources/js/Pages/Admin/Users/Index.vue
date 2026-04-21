<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">User Management</h1>
        <Link href="/admin/users/create" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
          New User
        </Link>
      </div>
    </template>

    <div class="mt-6 space-y-4">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex-1">
          <input
            v-model="search"
            type="search"
            class="w-full rounded-lg border border-slate-300 px-4 py-2 focus:border-indigo-500 focus:outline-none"
            placeholder="Search by name or email"
          />
        </div>
        <button @click="fetchUsers" class="rounded bg-slate-800 px-4 py-2 text-white hover:bg-slate-900">
          Search
        </button>
      </div>

      <div class="overflow-hidden rounded-xl border border-slate-200">
        <table class="min-w-full divide-y divide-slate-200 bg-white">
          <thead class="bg-slate-50 text-left text-sm uppercase tracking-wide text-slate-600">
            <tr>
              <th class="px-4 py-3">Name</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3">Roles</th>
              <th class="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
            <tr v-for="user in users.data" :key="user.id">
              <td class="px-4 py-3">{{ user.name }}</td>
              <td class="px-4 py-3">{{ user.email }}</td>
              <td class="px-4 py-3">{{ user.roles.join(', ') }}</td>
              <td class="px-4 py-3 space-x-2">
                <Link :href="route('admin.users.edit', user.id)" class="rounded bg-yellow-400 px-3 py-1 text-slate-900">
                  Edit
                </Link>
                <button @click="deleteUser(user.id)" class="rounded bg-red-500 px-3 py-1 text-white hover:bg-red-600">
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="flex items-center justify-between pt-4">
        <div>{{ users.total }} users found</div>
        <div class="space-x-2">
          <button
            v-if="users.prev_page_url"
            @click="navigate(users.current_page - 1)"
            class="rounded border px-3 py-2"
          >
            Previous
          </button>
          <button
            v-if="users.next_page_url"
            @click="navigate(users.current_page + 1)"
            class="rounded border px-3 py-2"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  users: Object,
  filters: Object,
});

const search = ref(props.filters.search ?? '');

watch(search, () => {
  // no-op, input binding only
});

function fetchUsers() {
  router.get(route('admin.users.index'), { search: search.value }, { preserveState: true, replace: true });
}

function navigate(page) {
  router.get(route('admin.users.index'), { ...props.filters, page }, { preserveState: true, replace: true });
}

function deleteUser(id) {
  if (!confirm('Delete this user?')) {
    return;
  }

  router.delete(route('admin.users.destroy', id), {
    preserveState: true,
    onSuccess: () => fetchUsers(),
  });
}
</script>

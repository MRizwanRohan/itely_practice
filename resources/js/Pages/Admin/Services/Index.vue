<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div class="space-y-1">
          <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Services</h1>
          <div class="flex items-center gap-2">
            <span class="flex h-2 w-2 rounded-full bg-indigo-500"></span>
            <p class="text-sm font-medium text-slate-500 text-pretty">Configure and manage your service catalog</p>
          </div>
        </div>
        <Link
          :href="route('admin.services.create')"
          class="svc-btn-primary inline-flex items-center gap-2 rounded-2xl px-6 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/50"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
          </svg>
          Create Service
        </Link>
      </div>
    </template>

    <!-- Quick Stats -->
    <div class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="svc-card group relative overflow-hidden rounded-3xl p-6 transition-all hover:border-indigo-200">
        <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-indigo-50/50 blur-2xl group-hover:bg-indigo-100/50 transition-colors"></div>
        <div class="relative flex items-center gap-5">
          <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 group-hover:scale-110 transition-transform">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Catalog</p>
            <p class="mt-1 text-3xl font-black text-slate-900">{{ services.total }} <span class="text-xs font-medium text-slate-400">Services</span></p>
          </div>
        </div>
      </div>

      <div class="svc-card group relative overflow-hidden rounded-3xl p-6 transition-all hover:border-amber-200">
        <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-amber-50/50 blur-2xl group-hover:bg-amber-100/50 transition-colors"></div>
        <div class="relative flex items-center gap-4">
          <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 group-hover:scale-110 transition-transform">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Pagination</p>
            <p class="mt-1 text-3xl font-black text-slate-900">{{ services.current_page }} <span class="text-sm font-medium text-slate-400">of {{ services.last_page }}</span></p>
          </div>
        </div>
      </div>

      <div class="svc-card group relative overflow-hidden rounded-3xl p-6 transition-all hover:border-emerald-200">
        <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-emerald-50/50 blur-2xl group-hover:bg-emerald-100/50 transition-colors"></div>
        <div class="relative flex items-center gap-4">
          <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 group-hover:scale-110 transition-transform">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Displaying</p>
            <p class="mt-1 text-3xl font-black text-slate-900">{{ services.per_page }} <span class="text-sm font-medium text-slate-400">per page</span></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="svc-card rounded-[2rem] overflow-hidden border-slate-200/60 shadow-xl shadow-slate-200/20 bg-white/80 backdrop-blur-md">
      <!-- Toolbar -->
      <div class="flex items-center gap-4 border-b border-slate-100 bg-slate-50/30 px-6 py-5">
        <div class="relative flex-1 group">
          <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
          </svg>
          <input
            v-model="search"
            @keyup.enter="fetchServices"
            type="search"
            class="w-full rounded-2xl border-slate-200 bg-white py-2.5 pl-12 pr-4 text-sm font-medium text-slate-800 placeholder-slate-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50 transition-all outline-none"
            placeholder="Search our catalog by name…"
          />
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="fetchServices"
            class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 hover:border-slate-300 hover:bg-slate-50 transition active:scale-95 shadow-sm"
          >
            Search
          </button>
          <button
            v-if="search"
            @click="clearSearch"
            class="rounded-2xl border border-rose-100 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-100 transition active:scale-95"
          >
            Clear
          </button>
        </div>
      </div>

      <!-- Tree View Container -->
      <div class="p-8">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-sm font-bold uppercase tracking-widest text-slate-400">Hierarchy View</h2>
          <div class="h-px flex-1 mx-4 bg-slate-100"></div>
        </div>
        
        <ServiceTreeView
          :services="services.data"
          @edit="handleEdit"
          @delete="deleteService"
        />
      </div>
    </div>

    <!-- Delete Confirmation -->
    <transition name="modal">
      <div v-if="deleteModal.open" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md" @click="deleteModal.open = false"></div>
        <div class="relative w-full max-w-md rounded-[2.5rem] bg-white p-8 shadow-2xl border border-slate-100">
          <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-rose-50 text-rose-600 ring-4 ring-rose-50/50 mb-6">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
          </div>
          
          <h3 class="text-2xl font-black text-slate-900 leading-tight">Wait! Delete "{{ deleteModal.name }}"?</h3>
          <p class="mt-3 text-slate-500 leading-relaxed">This action will permanently remove this service. It will also disconnect any nested sub-services. This cannot be undone.</p>
          
          <div class="mt-8 flex flex-col gap-3">
            <button
              @click="confirmDelete"
              :disabled="deleting"
              class="w-full rounded-2xl bg-rose-600 py-4 text-sm font-bold text-white hover:bg-rose-700 shadow-lg shadow-rose-200 transition-all active:scale-[0.98] disabled:opacity-50"
            >
              {{ deleting ? 'Processing deletion…' : 'Yes, Delete Service' }}
            </button>
            <button
              @click="deleteModal.open = false"
              class="w-full rounded-2xl bg-slate-100 py-4 text-sm font-bold text-slate-600 hover:bg-slate-200 transition-all active:scale-[0.98]"
            >
              Keep it
            </button>
          </div>
        </div>
      </div>
    </transition>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ServiceTreeView from '@/Components/Admin/Service/ServiceTreeView.vue';

const props = defineProps({
  services: Object,
  filters: Object,
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});

const search = ref(props.filters?.search ?? '');
const deleting = ref(false);
const deleteModal = ref({ open: false, id: null, name: '' });

function fetchServices() {
  router.get(route('admin.services.index'), { search: search.value }, { preserveState: true, replace: true });
}

function clearSearch() {
  search.value = '';
  fetchServices();
}

function handleEdit(id) {
  router.get(route('admin.services.edit', id));
}

function deleteService(item) {
  const { id, name } = item;
  deleteModal.value = { open: true, id, name };
}

function confirmDelete() {
  deleting.value = true;
  router.delete(route('admin.services.destroy', deleteModal.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      deleteModal.value = { open: false, id: null, name: '' };
      deleting.value = false;
    },
    onError: () => { deleting.value = false; },
  });
}
</script>

<style scoped>
.svc-btn-primary {
  background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.svc-btn-primary:hover {
  background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px -10px rgba(79, 70, 229, 0.6);
}

.svc-card {
  background: #ffffff;
  border: 1px solid #f1f5f9;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.fade-slide-enter-active,
.fade-slide-leave-active { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.fade-slide-enter-from,
.fade-slide-leave-to { opacity: 0; transform: translateY(-15px); }

.modal-enter-active,
.modal-leave-active { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.modal-enter-from,
.modal-leave-to { opacity: 0; }
.modal-enter-from .relative,
.modal-leave-to .relative { transform: scale(0.92) translateY(20px); }
</style>

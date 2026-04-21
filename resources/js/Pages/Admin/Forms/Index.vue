<template>
  <AdminLayout>
    <template #breadcrumb>
      <span class="font-semibold text-slate-900 text-sm tracking-wide">Form Builder</span>
    </template>

    <Head title="Forms" />

    <div class="flex flex-col gap-5 pb-10">

      <!-- Page Header -->
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-500">Form Builder</span>
          </div>
          <h1 class="text-3xl font-bold text-slate-900 tracking-tight leading-tight">Forms</h1>
          <p class="mt-1 text-sm text-slate-500">Manage dynamic forms, field definitions, and service behavior.</p>
        </div>

        <Link
          :href="route('admin.forms.create')"
          class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors duration-150 whitespace-nowrap self-start sm:self-auto"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
          </svg>
          New Form
        </Link>
      </div>

      <!-- Stats Strip -->
      <div class="flex items-center bg-white border border-slate-200 rounded-2xl shadow-sm px-6 py-4">
        <div class="flex flex-col gap-0.5 pr-6">
          <span class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">{{ forms.total || 0 }}</span>
          <span class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Total Forms</span>
        </div>
        <div class="w-px h-8 bg-slate-200"></div>
        <div class="flex flex-col gap-0.5 px-6">
          <span class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">
            {{ (forms.data || []).filter(f => f.status === 'active').length }}
          </span>
          <span class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Active</span>
        </div>
        <div class="w-px h-8 bg-slate-200"></div>
        <div class="flex flex-col gap-0.5 pl-6">
          <span class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">{{ services.length }}</span>
          <span class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Services</span>
        </div>
      </div>

      <!-- Filter Bar -->
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-6 py-5">
        <form class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end" method="GET" action="">

          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Search</label>
            <div class="relative">
              <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/>
              </svg>
              <input
                name="search"
                type="text"
                :value="filters.search || ''"
                placeholder="Search by form name…"
                class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition"
              />
            </div>
          </div>

          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Service</label>
            <div class="relative">
              <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
              </svg>
              <select
                name="service_id"
                class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition"
              >
                <option value="">All services</option>
                <option
                  v-for="service in services"
                  :key="service.id"
                  :value="service.id"
                  :selected="filters.service_id == service.id"
                >
                  {{ service.name }}
                </option>
              </select>
            </div>
          </div>

          <div class="flex items-center gap-2.5">
            <button
              type="submit"
              class="px-4 py-2.5 bg-slate-900 hover:bg-slate-700 text-white text-sm font-semibold rounded-xl transition-colors duration-150"
            >
              Apply Filter
            </button>
            <a
              href="?"
              class="px-3 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors duration-150"
            >
              Clear
            </a>
          </div>
        </form>
      </div>

      <!-- Table Card -->
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-3.5 border-b border-slate-100">
          <p class="text-xs text-slate-500">
            Showing
            <span class="font-semibold text-slate-800">{{ (forms.data || []).length }}</span>
            of
            <span class="font-semibold text-slate-800">{{ forms.total || 0 }}</span>
            forms
          </p>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100 text-left">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 whitespace-nowrap">Name</th>
                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 whitespace-nowrap">Service</th>
                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 whitespace-nowrap">Status</th>
                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 whitespace-nowrap">Fields</th>
                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-widest text-slate-500 whitespace-nowrap text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr
                v-for="form in forms.data || []"
                :key="form.id"
                class="hover:bg-slate-50/70 transition-colors duration-100"
              >
                <!-- Name -->
                <td class="px-5 py-4 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-7 h-7 bg-slate-100 rounded-lg text-slate-500 shrink-0">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-900">{{ form.name }}</span>
                  </div>
                </td>

                <!-- Service -->
                <td class="px-5 py-4 whitespace-nowrap">
                  <span
                    v-if="form.service?.name"
                    class="inline-flex items-center bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-md"
                  >
                    {{ form.service.name }}
                  </span>
                  <span v-else class="text-slate-300 text-sm">—</span>
                </td>

                <!-- Status -->
                <td class="px-5 py-4 whitespace-nowrap">
                  <span
                    v-if="form.status === 'active'"
                    class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Active
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-500 text-xs font-semibold px-2.5 py-1 rounded-full"
                  >
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    {{ form.status }}
                  </span>
                </td>

                <!-- Fields Count -->
                <td class="px-5 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center justify-center min-w-[28px] h-6 bg-violet-100 text-violet-700 text-xs font-bold px-2 rounded-md font-mono">
                    {{ form.fields?.length || 0 }}
                  </span>
                </td>

                <!-- Actions -->
                <td class="px-5 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.forms.edit', form.id)"
                      class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-lg transition-colors duration-150"
                    >
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                      </svg>
                      Edit
                    </Link>
                    <Link
                      :href="route('admin.forms.destroy', form.id)"
                      method="delete"
                      as="button"
                      class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 border border-red-100 hover:bg-red-100 text-red-600 text-xs font-semibold rounded-lg transition-colors duration-150"
                    >
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      Delete
                    </Link>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Empty State -->
          <div v-if="(forms.data || []).length === 0" class="flex flex-col items-center justify-center py-16 px-6 text-center">
            <div class="flex items-center justify-center w-14 h-14 bg-slate-100 rounded-2xl text-slate-400 mb-4">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
            <p class="text-sm font-semibold text-slate-800 mb-1">No forms yet</p>
            <p class="text-sm text-slate-500 mb-5">Create your first form to start collecting data.</p>
            <Link
              :href="route('admin.forms.create')"
              class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors duration-150"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              New Form
            </Link>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="forms.last_page > 1" class="flex items-center justify-center gap-1.5 px-6 py-4 border-t border-slate-100">
          <a
            v-for="page in forms.last_page"
            :key="page"
            :href="`?page=${page}`"
            :class="[
              'inline-flex items-center justify-center min-w-[32px] h-8 px-2 text-xs font-semibold rounded-lg transition-colors duration-150',
              forms.current_page === page
                ? 'bg-slate-900 text-white'
                : 'text-slate-500 hover:bg-slate-100'
            ]"
          >
            {{ page }}
          </a>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  services: Array,
  forms: Object,
  filters: Object,
});
</script>
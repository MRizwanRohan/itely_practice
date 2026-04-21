<template>
  <div class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex h-screen">
      <AdminSidebar />

      <div class="flex-1 flex flex-col overflow-hidden">
        <header class="sticky top-0 z-20 h-[60px] flex items-center justify-between px-6
                       bg-white border-b border-slate-200 flex-shrink-0">
          <div class="flex items-center gap-2 text-sm text-slate-400">
            <span>Nexus</span>
            <span class="opacity-50">›</span>
            <slot name="breadcrumb">
              <span class="font-semibold text-slate-900">Dashboard</span>
            </slot>
          </div>

          <div class="flex items-center gap-3">
            <!-- <div class="flex items-center gap-2 bg-slate-100 border border-slate-200
                        rounded-lg px-3 py-1.5 text-sm text-slate-400 cursor-text">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                   viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              Search…
              <span class="ml-2 bg-slate-200 rounded px-1.5 py-0.5 text-xs">⌘K</span>
            </div> -->

            <div ref="dropdownRef" class="relative">
              <button @click="toggleDropdown"
                      class="flex h-10 min-w-[40px] items-center justify-center rounded-lg border border-slate-200
                             bg-white px-2 text-sm text-slate-600 shadow-sm transition hover:bg-slate-50">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold">SA</span>
                <svg class="ml-2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" /></svg>
              </button>

              <div v-show="dropdownOpen"
                   class="absolute right-0 z-10 mt-2 w-48 rounded-2xl border border-slate-200 bg-white py-2 shadow-xl">
                <Link href="/admin/profile"
                      class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Profile</Link>
                <Link href="/logout" method="post" as="button"
                      class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Logout</Link>
              </div>
            </div>
          </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 bg-slate-100">
          <!-- Modern Flash Alerts -->
          <transition-group name="alert-fade" tag="div" class="z-50 space-y-3">
            <div
              v-if="flash.success"
              key="success"
              class="mb-6 flex items-center justify-between gap-3 rounded-[1.5rem] border border-emerald-100 bg-emerald-50/80 p-4 text-emerald-900 backdrop-blur-md shadow-lg shadow-emerald-500/5 transition-all"
            >
              <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 shadow-sm">
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-bold tracking-tight">{{ flash.success }}</p>
                </div>
              </div>
              <button @click="flash.success = null" class="rounded-xl p-2 text-emerald-400 hover:bg-white hover:text-emerald-600 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12 text-current"/></svg>
              </button>
            </div>

            <div
              v-if="flash.error"
              key="error"
              class="mb-6 flex items-center justify-between gap-3 rounded-[1.5rem] border border-rose-100 bg-rose-50/80 p-4 text-rose-900 backdrop-blur-md shadow-lg shadow-rose-500/5 transition-all"
            >
              <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-sm">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-bold tracking-tight">{{ flash.error }}</p>
                </div>
              </div>
              <button @click="flash.error = null" class="rounded-xl p-2 text-rose-400 hover:bg-white hover:text-rose-600 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12 text-current"/></svg>
              </button>
            </div>
          </transition-group>
          <div class="mb-6">
            <slot name="header" />
          </div>
          <slot />
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted, onBeforeUnmount } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/Admin/Sidebar.vue';

const page = usePage();
const flash = computed(() => page.props.flash || {});
const dropdownOpen = ref(false);
const dropdownRef = ref(null);

function toggleDropdown() {
  dropdownOpen.value = !dropdownOpen.value;
}

function handleClickOutside(event) {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    dropdownOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.alert-fade-enter-active,
.alert-fade-leave-active {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.alert-fade-enter-from {
  opacity: 0;
  transform: translateY(-20px) scale(0.95);
}
.alert-fade-leave-to {
  opacity: 0;
  transform: translateY(-20px) scale(0.95);
}
</style>

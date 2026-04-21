<template>
  <aside class="hidden md:flex w-[252px] min-w-[252px] flex-col bg-[#050A14]">

    <!-- Logo -->
    <div class="h-[60px] flex items-center gap-2.5 px-[18px] border-b border-[#111B2E] flex-shrink-0">
      <div v-if="$page.props.settings.logo" class="h-8 w-auto">
        <img :src="'/' + $page.props.settings.logo" class="h-full object-contain" />
      </div>
      <div v-else class="w-[26px] h-[26px] bg-blue-600 rounded-[6px] flex items-center justify-center flex-shrink-0">
        <svg width="14" height="14" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/>
        </svg>
      </div>
      <span v-if="!$page.props.settings.logo" class="text-white font-semibold text-sm tracking-tight">{{ $page.props.settings.site_name || 'Nexus' }}</span>
      <span class="ml-auto text-[10px] bg-[#1E3A6A] text-blue-400 font-medium px-1.5 py-0.5 rounded">Admin</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-2.5 py-4 flex flex-col gap-0.5 overflow-y-auto">
      <div class="nav-section-label">Main</div>

      <Link :href="route('admin.home')" :class="navItemClass('/admin')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Users
        <span class="ml-auto text-xs font-semibold bg-[#132039] text-blue-500 px-1.5 py-0.5 rounded-full">2,419</span>
      </Link>

      <!-- <Link href="/dashboard" :class="navItemClass('/dashboard')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        Dashboard
      </Link> -->

      <div class="nav-section-label">Management</div>

      <!-- <Link href="/admin/reports" :class="navItemClass('/admin/reports')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
        </svg>
        Reports
      </Link> -->

        <Link :href="route('admin.services.index')" :class="navItemClass('/admin/services')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M5 12h14M12 5v14"/>
          <path d="M4 4h16v16H4z"/>
        </svg>
        Services
      </Link>

      <Link :href="route('admin.forms.index')" :class="navItemClass('/admin/forms')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 5h16M4 10h16M4 15h16M4 20h16"/>
        </svg>
        Forms
      </Link>

      <Link :href="route('admin.submissions.index')" :class="navItemClass('/admin/submissions')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 4h16v16H4z"/>
          <path d="M8 8h8M8 12h8M8 16h4"/>
        </svg>
        Submissions
      </Link>


      <div class="nav-section-label">System</div>
      
      <Link :href="route('admin.hero-sliders.index')" :class="navItemClass('/admin/hero-sliders')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="3" width="18" height="11" rx="2"/><path d="M7 14v4"/><path d="M17 14v4"/></svg>
        Hero Sliders
      </Link>

      <Link :href="route('admin.pages.index')" :class="navItemClass('/admin/pages')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Manage Pages
      </Link>

      <Link :href="route('admin.settings.index')" :class="navItemClass('/admin/settings')">
        <svg class="w-[15px] h-[15px] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="3"/>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
        </svg>
        Site Settings
      </Link>
    </nav>

    <!-- Footer -->
    <div class="border-t border-[#0F1E33] px-2.5 py-4 flex-shrink-0">
      <Link :href="route('admin.users.create')"
            class="flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700
                   text-white text-[12.5px] font-semibold px-3.5 py-2 rounded-lg transition mb-3 w-full">
        <svg class="w-3 h-3" fill="none" stroke="white" stroke-width="2.5" viewBox="0 0 24 24">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Create new user
      </Link>

      <div class="space-y-2 mt-3">
        <Link :href="route('admin.profile.edit')" class="flex items-center gap-3 rounded-2xl border border-[#0F1E33] bg-[#06101F] px-3.5 py-3 text-sm text-slate-200 hover:bg-[#0D1828] transition">
          <div class="w-[34px] h-[34px] rounded-full bg-[#1A3A6E] flex items-center justify-center text-blue-400 font-semibold">P</div>
          <div>
            <div class="font-semibold text-slate-100">Profile</div>
            <div class="text-xs text-[#5A6F90]">View account</div>
          </div>
        </Link>

        <Link href="/logout" method="post" as="button" class="flex w-full items-center justify-center rounded-2xl bg-slate-800 px-3.5 py-3 text-sm font-semibold text-slate-200 hover:bg-slate-700 transition">
          Logout
        </Link>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const currentPath = computed(() => {
  const url = page.url || page.props?.url || window.location.pathname;
  return typeof url === 'string'
    ? new URL(url, window.location.origin).pathname
    : window.location.pathname;
});

function navItemClass(path) {
  const isActiveLink = currentPath.value === path ||
    (path !== '/dashboard' && currentPath.value.startsWith(path));
  return [
    'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-[13px] font-medium transition-all',
    isActiveLink
      ? 'bg-[#1A2D4F] text-blue-400'
      : 'text-[#6B7FA3] hover:bg-[#0D1828] hover:text-slate-300'
  ];
}
</script>

<style scoped>
.nav-section-label {
  @apply text-[9.5px] font-bold text-[#2D3E5A] uppercase tracking-widest px-2 py-1 mt-2;
}
</style>
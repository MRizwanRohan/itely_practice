<template>
  <aside class="hidden w-72 flex-col border-r border-slate-200 bg-slate-950 text-slate-100 md:flex">
    <div class="flex h-20 items-center justify-center border-b border-slate-800 px-6 text-2xl font-semibold tracking-tight text-white">
      Admin Panel
    </div>

    <nav class="flex flex-1 flex-col gap-2 px-4 py-6">
      <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Navigation</div>

      <Link
        href="/admin"
        class="rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-800 hover:text-white"
        :class="{'bg-slate-800 text-white': isActive('/admin')}">
        Users
      </Link>

      <Link
        href="/dashboard"
        class="rounded-2xl px-4 py-3 text-sm font-medium transition hover:bg-slate-800 hover:text-white"
        :class="{'bg-slate-800 text-white': isActive('/dashboard')}">
        Dashboard
      </Link>
    </nav>

    <div class="border-t border-slate-800 px-4 py-5">
      <div class="text-xs uppercase tracking-[0.25em] text-slate-500">Quick actions</div>
      <Link
        href="/admin/users/create"
        class="mt-3 block rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">
        Create new user
      </Link>
    </div>
  </aside>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

function isActive(path) {
  return page.url.startsWith(path);
}
</script>

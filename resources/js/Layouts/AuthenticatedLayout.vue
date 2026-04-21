<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import NavLink from '@/Components/NavLink.vue';

const isMobileMenuOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-slate-50 flex flex-col">
        <!-- Dashboard Navigation -->
        <nav class="bg-white border-b border-slate-100 fixed top-0 w-full z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <Link href="/" class="flex items-center gap-2">
                            <div v-if="$page.props.settings.logo" class="h-10 w-auto">
                                <img :src="'/' + $page.props.settings.logo" class="h-full object-contain" />
                            </div>
                            <div v-else class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">
                                {{ ($page.props.settings.site_name || 'Nexus').charAt(0) }}
                            </div>
                            <span v-if="!$page.props.settings.logo" class="font-bold text-xl text-slate-900 tracking-tight hidden sm:block">
                                {{ $page.props.settings.site_name || 'Client Hub' }}
                            </span>
                        </Link>

                        <!-- Nav Links -->
                        <div class="hidden sm:ml-10 sm:flex sm:space-x-8 h-full">
                            <Link 
                                :href="route('dashboard')" 
                                :class="[
                                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold transition-all',
                                    $page.component === 'Dashboard' ? 'border-indigo-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'
                                ]"
                            >
                                Dashboard
                            </Link>
                            <Link 
                                :href="route('services.index')" 
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-bold text-slate-500 hover:text-slate-700 hover:border-slate-300 transition-all"
                            >
                                Explore Services
                            </Link>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-4">
                            <!-- User Info -->
                            <div class="flex flex-col items-end mr-2">
                                <span class="text-sm font-bold text-slate-900">{{ $page.props.auth.user.name }}</span>
                                <span class="text-xs text-slate-400 capitalize">{{ $page.props.auth.user.role || 'Client' }}</span>
                            </div>
                            
                            <div class="relative group">
                                <button class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition-all border border-slate-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </button>
                                
                                <div class="absolute right-0 top-full pt-2 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-[60]">
                                    <div class="bg-white border border-slate-100 rounded-2xl shadow-xl p-2 min-w-[180px]">
                                        <Link :href="route('profile.edit')" class="block px-4 py-2 text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-all">
                                            My Profile
                                        </Link>
                                        <div class="border-t border-slate-50 my-1"></div>
                                        <Link :href="route('logout')" method="post" as="button" class="w-full text-left block px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                            Log Out
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Button -->
                        <button 
                            @click="isMobileMenuOpen = !isMobileMenuOpen"
                            class="sm:hidden p-2 rounded-xl bg-slate-50 text-slate-600"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Overlay -->
        <div 
            v-if="isMobileMenuOpen"
            class="fixed inset-0 top-20 bg-white z-[45] sm:hidden"
        >
            <div class="p-6 space-y-4">
                <Link :href="route('dashboard')" class="block p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold">Dashboard</Link>
                <Link :href="route('services.index')" class="block p-4 rounded-2xl text-slate-600 font-bold">Explore Services</Link>
                <div class="border-t border-slate-100 pt-4">
                    <Link :href="route('profile.edit')" class="block p-4 rounded-2xl text-slate-600 font-bold">Settings</Link>
                    <Link :href="route('logout')" method="post" as="button" class="w-full text-left p-4 rounded-2xl text-rose-600 font-bold">Logout</Link>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <main class="flex-grow pt-24">
            <!-- Header slot -->
            <header v-if="$slots.header" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-6">
                <slot name="header" />
            </header>
            
            <!-- Default slot -->
            <div class="max-w-7xl mx-auto">
                <slot />
            </div>
        </main>
        
        <!-- Dashboard Footer -->
        <footer class="py-10 text-center text-slate-400 text-xs font-medium uppercase tracking-[0.2em]">
            &copy; 2024 ItalService Citizenship Hub. All rights Reserved.
        </footer>
    </div>
</template>

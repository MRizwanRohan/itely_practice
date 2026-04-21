<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted, watch } from 'vue';
import MobileNavLink from '@/Components/Frontend/MobileNavLink.vue';

const page = usePage();
const services = computed(() => page.props.navigationServices || []);

const isMobileMenuOpen = ref(false);
const activeMobileSubmenu = ref(null);

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

// Prevent scrolling when mobile menu is open
watch(isMobileMenuOpen, (val) => {
    if (val) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
});

const toggleMobileSubmenu = (id) => {
    if (activeMobileSubmenu.value === id) {
        activeMobileSubmenu.value = null;
    } else {
        activeMobileSubmenu.value = id;
    }
};

const isScrolled = ref(false);
const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    document.body.style.overflow = '';
});
</script>

<template>
    <!-- Main Header -->
    <header 
        :class="[
            'fixed top-0 left-0 right-0 z-40 transition-all duration-300 px-4 sm:px-6 lg:px-8',
            isScrolled ? 'py-3 bg-white/90 backdrop-blur-md shadow-sm' : 'py-5 bg-white sm:bg-transparent'
        ]"
    >
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo -->
            <Link href="/" class="flex items-center gap-2">
                <div v-if="$page.props.settings.logo" class="h-10 w-auto">
                    <img :src="'/' + $page.props.settings.logo" class="h-full object-contain" />
                </div>
                <div v-else class="w-10 h-10 bg-italy-green rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-italy-green/20">
                    {{ ($page.props.settings.site_name || 'ItalService').charAt(0) }}
                </div>
                <span v-if="!$page.props.settings.logo" :class="['font-bold text-xl tracking-tight hidden sm:block', isScrolled ? 'text-slate-900' : 'text-slate-900']">
                    {{ $page.props.settings.site_name || 'ItalService' }}
                </span>
            </Link>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-1">
                <!-- Dynamic Services Dropdown -->
                <div v-for="service in services" :key="service.id" class="relative group">
                    <Link 
                        :href="route('services.show', service.slug)"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors flex items-center gap-1"
                    >
                        {{ service.name }}
                        <svg v-if="service.all_children && service.all_children.length > 0" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50 group-hover:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </Link>

                    <!-- Recursive Submenu -->
                    <div 
                        v-if="service.all_children && service.all_children.length > 0"
                        class="absolute left-0 top-full pt-2 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200"
                    >
                        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl p-2 min-w-[220px]">
                            <template v-for="child in service.all_children" :key="child.id">
                                <Link 
                                    :href="route('services.show', child.slug)"
                                    class="block px-4 py-2.5 text-sm text-slate-600 hover:text-italy-green hover:bg-italy-green/10 rounded-xl transition-all"
                                >
                                    {{ child.name }}
                                </Link>
                                <div v-if="child.all_children && child.all_children.length > 0" class="pl-4 mt-1 border-l border-slate-100 ml-4 mb-2">
                                     <Link 
                                        v-for="subChild in child.all_children" 
                                        :key="subChild.id"
                                        :href="route('services.show', subChild.slug)"
                                        class="block px-3 py-1.5 text-xs text-slate-500 hover:text-italy-green"
                                    >
                                        {{ subChild.name }}
                                    </Link>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <template v-if="!$page.props.auth.user">
                    <Link 
                        :href="route('login')" 
                        class="hidden sm:block px-5 py-2.5 text-sm font-bold text-slate-700 hover:text-italy-red transition-colors"
                    >
                        Login
                    </Link>
                </template>

                <template v-else>
                    <div class="relative group">
                        <Link 
                            :href="route('dashboard')"
                            class="flex items-center gap-3 p-1.5 pr-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-all border border-slate-100"
                        >
                            <div class="w-8 h-8 rounded-lg bg-italy-green flex items-center justify-center text-white font-bold text-xs">
                                {{ $page.props.auth.user.name.charAt(0) }}
                            </div>
                            <span class="text-sm font-bold text-slate-700 hidden md:block">{{ $page.props.auth.user.name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </Link>

                        <!-- Dropdown -->
                        <div class="absolute right-0 top-full pt-2 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-50">
                            <div class="bg-white border border-slate-100 rounded-2xl shadow-xl p-2 min-w-[200px]">
                                <Link 
                                    :href="route('dashboard')"
                                    class="block px-4 py-2.5 text-sm text-slate-600 hover:text-italy-green hover:bg-italy-green/10 rounded-xl transition-all"
                                >
                                    Dashboard
                                </Link>
                                <Link 
                                    :href="route('profile.edit')"
                                    class="block px-4 py-2.5 text-sm text-slate-600 hover:text-italy-green hover:bg-italy-green/10 rounded-xl transition-all"
                                >
                                    Settings
                                </Link>
                                <div class="my-2 border-t border-slate-100"></div>
                                <Link 
                                    :href="route('logout')" 
                                    method="post" 
                                    as="button"
                                    class="w-full text-left block px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 rounded-xl transition-all font-medium"
                                >
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </div>
                </template>

                <Link 
                    :href="route('services.index')" 
                    class="bg-italy-red text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-italy-red/90 transition-all shadow-lg shadow-italy-red/20"
                >
                    Get Started
                </Link>
                
                <!-- Mobile Menu Button -->
                <button 
                    @click="toggleMobileMenu"
                    class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors"
                >
                    <svg v-if="!isMobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Side Slide Menu -->
    <div 
        class="fixed inset-0 z-[60] lg:hidden transition-all duration-300 pointer-events-none"
        :class="isMobileMenuOpen ? 'pointer-events-auto' : ''"
    >
        <!-- Overlay -->
        <div 
            class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity duration-300"
            :class="isMobileMenuOpen ? 'opacity-100' : 'opacity-0'"
            @click="isMobileMenuOpen = false"
        ></div>

        <!-- Sidebar -->
        <div 
            class="absolute right-0 top-0 bottom-0 w-[300px] bg-white shadow-2xl transition-transform duration-300 ease-out transform"
            :class="isMobileMenuOpen ? 'translate-x-0' : 'translate-x-full'"
        >
            <div class="h-full flex flex-col">
                <!-- Side Header -->
                <div class="p-6 flex items-center justify-between border-b border-slate-100">
                    <span class="font-bold text-xl text-slate-900">Menu</span>
                    <button @click="isMobileMenuOpen = false" class="p-2 rounded-lg bg-slate-50 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="flex-grow overflow-y-auto py-6 px-4">
                    <div class="space-y-2">
                        <MobileNavLink 
                            v-for="service in services" 
                            :key="service.id" 
                            :service="service"
                            @close="isMobileMenuOpen = false"
                        />
                    </div>
                </div>

                <!-- Side Footer -->
                <div class="p-6 border-t border-slate-100 bg-slate-50">
                    <Link 
                        v-if="!$page.props.auth.user"
                        :href="route('login')" 
                        class="w-full inline-flex justify-center py-3 px-4 rounded-xl text-center font-bold text-slate-900 border border-slate-200 bg-white mb-3"
                        @click="isMobileMenuOpen = false"
                    >
                        Login
                    </Link>
                    <Link 
                        :href="route('services.index')" 
                        class="w-full inline-flex justify-center py-3 px-4 rounded-xl text-center font-bold text-white bg-italy-red hover:bg-italy-red/90"
                        @click="isMobileMenuOpen = false"
                    >
                        Get Started
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

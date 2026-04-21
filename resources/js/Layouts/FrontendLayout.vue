<script setup>
import { ref, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import Header from '@/Components/Frontend/Header.vue';
import Footer from '@/Components/Frontend/Footer.vue';

defineProps({
    title: String,
});

const page = usePage();
const showFlash = ref(false);
let flashTimeout = null;

watch(() => page.props.flash, (newFlash) => {
    if (newFlash && (newFlash.success || newFlash.error)) {
        showFlash.value = true;
        if (flashTimeout) clearTimeout(flashTimeout);
        flashTimeout = setTimeout(() => {
            showFlash.value = false;
        }, 5000);
    }
}, { deep: true, immediate: true });
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50 selection:bg-italy-green/20 selection:text-italy-dark">
        <Head :title="title" />
        
        <!-- Navigation -->
        <Header />

        <!-- Main Content -->
        <main class="flex-grow pt-[80px]">
            <slot />
        </main>

        <!-- Footer -->
        <Footer />
        
        <!-- Flash Messages -->
        <div v-if="showFlash && ($page.props.flash.success || $page.props.flash.error)" class="fixed bottom-6 right-6 z-[100] max-w-sm w-full animate-slide-up">
            <div 
                v-if="$page.props.flash.success"
                class="bg-white border-l-4 border-emerald-500 rounded-2xl shadow-2xl p-4 flex items-start gap-3 relative group"
            >
                <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-slate-900 text-sm">Success!</h4>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $page.props.flash.success }}</p>
                </div>
                <button @click="showFlash = false" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity p-1 hover:bg-slate-100 rounded-lg text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div 
                v-if="$page.props.flash.error"
                class="bg-white border-l-4 border-rose-500 rounded-2xl shadow-2xl p-4 flex items-start gap-3 relative group"
            >
                <div class="p-2 bg-rose-50 rounded-lg text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-slate-900 text-sm">Error Occurred</h4>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $page.props.flash.error }}</p>
                </div>
                <button @click="showFlash = false" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity p-1 hover:bg-slate-100 rounded-lg text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<style>
@keyframes slide-up {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
.animate-slide-up {
    animation: slide-up 0.4s ease-out forwards;
}
</style>

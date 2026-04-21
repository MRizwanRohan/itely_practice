<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    sliders: Array
});

const defaultSlides = [
    {
        id: 'd1',
        image_path: 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&q=80&w=2000',
        title: 'Premium Solutions',
        subtitle: 'Elevate your business with our expert services.'
    },
    {
        id: 'd2',
        image_path: 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=2000',
        title: 'Modern Architecture',
        subtitle: 'Designed for scalability and high performance.'
    },
    {
        id: 'd3',
        image_path: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=2000',
        title: 'Trusted Growth',
        subtitle: 'Building the future of digital service management.'
    }
];

const activeSlides = computed(() => {
    return props.sliders && props.sliders.length > 0 ? props.sliders : defaultSlides;
});

const currentSlide = ref(0);
let interval = null;

const nextSlide = () => {
    if (activeSlides.value.length === 0) return;
    currentSlide.value = (currentSlide.value + 1) % activeSlides.value.length;
};

const prevSlide = () => {
    if (activeSlides.value.length === 0) return;
    currentSlide.value = (currentSlide.value - 1 + activeSlides.value.length) % activeSlides.value.length;
};

onMounted(() => {
    if (activeSlides.value.length > 1) {
        interval = setInterval(nextSlide, 5000);
    }
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});
</script>

<template>
    <section class="relative h-[85vh] w-full overflow-hidden">
        <!-- Slides -->
        <div 
            v-for="(slide, index) in activeSlides" 
            :key="slide.id"
            :class="[
                'absolute inset-0 transition-all duration-1000 ease-in-out transform',
                index === currentSlide ? 'opacity-100 scale-100 pointer-events-auto' : 'opacity-0 scale-110 pointer-events-none'
            ]"
        >
            <!-- Background Image -->
            <div class="absolute inset-0">
                <img :src="slide.image_path.startsWith('http') ? slide.image_path : '/' + slide.image_path" :alt="slide.title" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900/80 via-slate-900/40 to-transparent"></div>
            </div>

            <!-- Content -->
            <div class="relative h-full max-w-7xl mx-auto px-6 lg:px-8 flex flex-col justify-center">
                <div 
                    class="max-w-2xl space-y-6 transition-all duration-700 delay-300 transform"
                    :class="index === currentSlide ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'"
                >
                    <span class="inline-block px-4 py-1.5 bg-italy-green/20 backdrop-blur-md rounded-full text-italy-green text-xs font-bold uppercase tracking-[0.2em]">
                        Welcome to ItalService
                    </span>
                    <h1 v-if="slide.title" class="text-5xl md:text-7xl font-bold text-white leading-tight">
                        {{ slide.title }}
                    </h1>
                    <p v-if="slide.subtitle" class="text-lg md:text-xl text-slate-300 leading-relaxed font-light">
                        {{ slide.subtitle }}
                    </p>
                    <div class="pt-6 flex flex-wrap gap-4">
                        <Link v-if="slide.link" :href="slide.link" class="bg-italy-green text-white px-8 py-4 rounded-2xl text-sm font-bold hover:bg-italy-green/90 transition-all shadow-xl shadow-italy-green/20 active:scale-95">
                            Get Started Now
                        </Link>
                        <button v-else class="bg-italy-green text-white px-8 py-4 rounded-2xl text-sm font-bold hover:bg-italy-green/90 transition-all shadow-xl shadow-italy-green/20 active:scale-95">
                            Get Started Now
                        </button>
                        <button class="bg-white/10 backdrop-blur-md text-white border border-white/20 px-8 py-4 rounded-2xl text-sm font-bold hover:bg-white/20 transition-all active:scale-95">
                            Learn More
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <div v-if="activeSlides.length > 0" class="absolute bottom-10 left-0 right-0 z-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between">
                <!-- Indicators -->
                <div class="flex gap-3">
                    <button 
                        v-for="(slide, index) in activeSlides" 
                        :key="'dot-'+slide.id"
                        @click="currentSlide = index"
                        class="h-1.5 transition-all duration-300 rounded-full"
                        :class="index === currentSlide ? 'w-12 bg-italy-green' : 'w-4 bg-white/30'"
                    ></button>
                </div>

                <!-- Navigation Arrows -->
                <div v-if="activeSlides.length > 1" class="flex gap-4">
                    <button 
                        @click="prevSlide"
                        class="w-12 h-12 rounded-full border border-white/20 bg-white/5 backdrop-blur-md flex items-center justify-center text-white hover:bg-white/10 transition-all active:scale-90"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button 
                        @click="nextSlide"
                        class="w-12 h-12 rounded-full border border-white/20 bg-white/5 backdrop-blur-md flex items-center justify-center text-white hover:bg-white/10 transition-all active:scale-90"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 animate-bounce hidden md:block">
            <div class="w-6 h-10 rounded-full border-2 border-white/30 flex justify-center p-1.5 opacity-50">
                <div class="w-1 h-2 bg-white rounded-full"></div>
            </div>
        </div>
    </section>
</template>

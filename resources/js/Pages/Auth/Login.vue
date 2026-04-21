<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <FrontendLayout title="Log in">
        <div class="min-h-[calc(100vh-80px)] flex">
            <!-- Left Side: Visual -->
            <div class="hidden lg:flex lg:w-1/2 bg-slate-900 relative overflow-hidden items-center justify-center p-12">
                <div class="absolute inset-0 z-0">
                    <img 
                        src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=2070" 
                        alt="Background" 
                        class="w-full h-full object-cover opacity-30"
                    >
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 via-transparent to-slate-900/80"></div>
                </div>

                <div class="relative z-10 max-w-lg text-center lg:text-left">
                    <div class="w-16 h-16 bg-indigo-600 rounded-3xl flex items-center justify-center text-white font-bold text-3xl mb-8 shadow-2xl shadow-indigo-600/30">
                        S
                    </div>
                    <h1 class="text-5xl font-bold text-white mb-6 leading-tight">Welcome back to ItalService</h1>
                    <p class="text-xl text-slate-300 leading-relaxed">
                        Access your dashboard, track your requests, and manage your documents with our premium service portal.
                    </p>
                    
                    <div class="mt-12 flex items-center gap-6">
                        <div class="flex -space-x-4">
                            <img v-for="i in 4" :key="i" :src="`https://i.pravatar.cc/100?u=${i}`" class="w-12 h-12 rounded-full border-4 border-slate-900" alt="User">
                        </div>
                        <p class="text-slate-400 font-medium">Join 2,000+ happy clients</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
                <div class="w-full max-w-md">
                    <div class="mb-10">
                        <h2 class="text-4xl font-bold text-slate-900 mb-2">Log in</h2>
                        <p class="text-slate-500">Don't have an account? <Link :href="route('register')" class="text-indigo-600 font-bold hover:underline">Sign up for free</Link></p>
                    </div>

                    <div v-if="status" class="mb-6 p-4 bg-emerald-50 text-emerald-600 rounded-2xl text-sm font-medium">
                        {{ status }}
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Email Address</label>
                            <input
                                type="email"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="name@company.com"
                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                            />
                            <p v-if="form.errors.email" class="mt-2 text-xs font-bold text-rose-500">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Password</label>
                                <Link 
                                    v-if="canResetPassword" 
                                    :href="route('password.request')" 
                                    class="text-xs font-bold text-indigo-600 hover:underline"
                                >
                                    Forgot password?
                                </Link>
                            </div>
                            <input
                                type="password"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                            />
                            <p v-if="form.errors.password" class="mt-2 text-xs font-bold text-rose-500">{{ form.errors.password }}</p>
                        </div>

                        <div class="flex items-center">
                            <label class="flex items-center cursor-pointer group">
                                <input 
                                    type="checkbox" 
                                    v-model="form.remember" 
                                    class="h-5 w-5 rounded border-slate-200 text-indigo-600 focus:ring-indigo-600 cursor-pointer"
                                />
                                <span class="ml-3 text-sm text-slate-600 group-hover:text-slate-900 transition-colors">Remember me for 30 days</span>
                            </label>
                        </div>

                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full bg-slate-900 text-white rounded-2xl py-4 font-bold text-lg shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-70"
                        >
                            <span v-if="!form.processing">Dashboard Sign in</span>
                            <span v-else class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Signing in...
                            </span>
                        </button>
                    </form>
                    
                </div>
            </div>
        </div>
    </FrontendLayout>
</template>

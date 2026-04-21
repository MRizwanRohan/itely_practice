<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <FrontendLayout title="Register">
        <div class="min-h-[calc(100vh-80px)] flex">
            <!-- Left Side: Visual -->
            <div class="hidden lg:flex lg:w-1/2 bg-slate-900 relative overflow-hidden items-center justify-center p-12">
                <div class="absolute inset-0 z-0">
                    <img 
                        src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&q=80&w=2070" 
                        alt="Background" 
                        class="w-full h-full object-cover opacity-30"
                    >
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/30 via-transparent to-slate-900/90"></div>
                </div>

                <div class="relative z-10 max-w-lg">
                    <div class="w-16 h-16 bg-indigo-600 rounded-3xl flex items-center justify-center text-white font-bold text-3xl mb-8 shadow-2xl shadow-indigo-600/30">
                        S
                    </div>
                    <h1 class="text-5xl font-bold text-white mb-6 leading-tight">Start your journey with us today.</h1>
                    <p class="text-xl text-slate-300 leading-relaxed mb-10">
                        Create an account to track your citizenship, visa, or business requests in one single portal.
                    </p>
                    
                    <div class="space-y-6">
                        <div v-for="item in ['Unlimited document storage', 'Real-time request tracking', 'Direct expert consultation']" :key="item" class="flex items-center gap-4">
                            <div class="w-6 h-6 bg-emerald-500/20 rounded-full flex items-center justify-center text-emerald-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span class="text-slate-300 font-medium">{{ item }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
                <div class="w-full max-w-md">
                    <div class="mb-10 text-center lg:text-left">
                        <h2 class="text-4xl font-bold text-slate-900 mb-2">Create Account</h2>
                        <p class="text-slate-500">Already have an account? <Link :href="route('login')" class="text-indigo-600 font-bold hover:underline">Log in</Link></p>
                    </div>

                    <form @submit.prevent="submit" class="grid gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Full Name</label>
                            <input
                                type="text"
                                v-model="form.name"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="John Doe"
                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                            />
                            <p v-if="form.errors.name" class="mt-2 text-xs font-bold text-rose-500">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Email Address</label>
                            <input
                                type="email"
                                v-model="form.email"
                                required
                                autocomplete="username"
                                placeholder="name@company.com"
                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                            />
                            <p v-if="form.errors.email" class="mt-2 text-xs font-bold text-rose-500">{{ form.errors.email }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Password</label>
                                <input
                                    type="password"
                                    v-model="form.password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Confirm</label>
                                <input
                                    type="password"
                                    v-model="form.password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-indigo-600 focus:bg-white focus:ring-0 shadow-sm"
                                />
                            </div>
                        </div>
                        <p v-if="form.errors.password" class="text-xs font-bold text-rose-500 -mt-4">{{ form.errors.password }}</p>

                        <div class="text-xs text-slate-400 leading-relaxed px-1">
                            By creating an account, you agree to our <a href="#" class="text-slate-600 font-bold hover:underline">Terms of Service</a> and <a href="#" class="text-slate-600 font-bold hover:underline">Privacy Policy</a>.
                        </div>

                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full bg-slate-900 text-white rounded-2xl py-4 font-bold text-lg shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 disabled:opacity-70 mt-4"
                        >
                            <span v-if="!form.processing">Create Free Account</span>
                            <span v-else class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Sending...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </FrontendLayout>
</template>

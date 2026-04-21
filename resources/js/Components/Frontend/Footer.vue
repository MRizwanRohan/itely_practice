<script setup>
import { Link } from '@inertiajs/vue3';

const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="bg-slate-900 text-slate-400 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Branding -->
                <div class="space-y-6">
                    <Link href="/" class="flex items-center gap-2">
                        <div v-if="$page.props.settings.logo" class="h-10 w-auto">
                            <img :src="'/' + $page.props.settings.logo" class="h-full object-contain brightness-0 invert" />
                        </div>
                        <div v-else class="w-10 h-10 bg-italy-green rounded-xl flex items-center justify-center text-white font-bold text-xl">
                            {{ ($page.props.settings.site_name || 'ItalService').charAt(0) }}
                        </div>
                        <span v-if="!$page.props.settings.logo" class="font-bold text-xl text-white tracking-tight">
                            {{ $page.props.settings.site_name || 'ItalService' }}
                        </span>
                    </Link>
                    <p class="text-sm leading-relaxed max-w-xs">
                        Empowering businesses with premium digital solutions and seamless service management. Innovation at your fingertips.
                    </p>
                    <div class="flex gap-4">
                        <a v-if="$page.props.settings.facebook" :href="$page.props.settings.facebook" target="_blank" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-blue-600 hover:border-blue-600 hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a v-if="$page.props.settings.twitter" :href="$page.props.settings.twitter" target="_blank" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-sky-500 hover:border-sky-500 hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a v-if="$page.props.settings.instagram" :href="$page.props.settings.instagram" target="_blank" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-pink-600 hover:border-pink-600 hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a v-if="$page.props.settings.linkedin" :href="$page.props.settings.linkedin" target="_blank" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-blue-700 hover:border-blue-700 hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451c.98 0 1.771-.773 1.771-1.729V1.729C24 .774 23.205 0 22.225 0z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-bold mb-6">Contact Info</h4>
                    <ul class="space-y-4 text-sm">
                        <li v-if="$page.props.settings.address" class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-italy-green shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $page.props.settings.address }}</span>
                        </li>
                        <li v-if="$page.props.settings.contact_phone" class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-italy-green shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $page.props.settings.contact_phone }}</span>
                        </li>
                        <li v-if="$page.props.settings.contact_email" class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-italy-green shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $page.props.settings.contact_email }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Company (Dynamic Pages) -->
                <div>
                    <h4 class="text-white font-bold mb-6">Company</h4>
                    <ul class="space-y-4 text-sm">
                        <li v-for="footerPage in $page.props.footerPages" :key="footerPage.id">
                            <Link :href="route('pages.show', footerPage.slug)" class="hover:text-white transition-colors">
                                {{ footerPage.title }}
                            </Link>
                        </li>
                        <li v-if="!$page.props.footerPages || $page.props.footerPages.length === 0">
                            <span class="text-slate-600 italic">No pages available</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="text-white font-bold mb-6">Stay Updated</h4>
                    <p class="text-sm mb-4">Subscribe to our newsletter for the latest updates and news.</p>
                    <form class="flex gap-2">
                        <input 
                            type="email" 
                            placeholder="Email address"
                            class="bg-slate-800 border-none rounded-xl px-4 py-2.5 text-sm w-full focus:ring-2 focus:ring-italy-green text-white"
                        >
                        <button class="bg-italy-green text-white p-2.5 rounded-xl hover:bg-italy-green/90 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-medium tracking-wider">
                <p>&copy; {{ currentYear }} {{ $page.props.settings.site_name || 'ItalService' }}. All rights reserved.</p>
                <div class="flex gap-6">
                    <span>Developed by <a href="https://auxtechbd.com/" target="_blank" rel="noopener noreferrer" class="text-italy-green hover:text-italy-red transition-colors">Auxtech</a></span>
                </div>
            </div>
        </div>
    </footer>
</template>

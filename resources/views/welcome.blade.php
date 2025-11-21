@php
    $skipLogo = true;
@endphp
<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-blue-950 dark:to-indigo-950 font-sans antialiased">
        <!-- Navigation -->
        <nav class="fixed top-0 w-full bg-white/90 dark:bg-gray-900/90 backdrop-blur-lg z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <span class="text-2xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            {{ config('app.name') }}
                        </span>
                    </div>
                    <div class="hidden md:flex items-center gap-8">
                        <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all font-medium">Features</a>
                        <a href="#benefits" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all font-medium">Benefits</a>
                        <a href="#faq" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all font-medium">FAQ</a>
                        @auth
                            <a href="{{ route('home') }}" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:scale-105 transition-all font-semibold">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all font-medium">Log in</a>
                            <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:scale-105 transition-all font-semibold">Get Started</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative pt-32 pb-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
                <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-400/20 dark:bg-indigo-500/10 rounded-full blur-3xl"></div>
                <div class="absolute top-40 right-10 w-96 h-96 bg-purple-400/20 dark:bg-purple-500/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-blue-400/20 dark:bg-blue-500/10 rounded-full blur-3xl"></div>
            </div>

            <div class="relative max-w-7xl mx-auto">
                <div class="text-center space-y-8">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md rounded-full shadow-md">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Free to use • No credit card required</span>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="text-6xl md:text-7xl lg:text-8xl font-black text-gray-900 dark:text-white leading-tight">
                        <span class="block">Your Ideas,</span>
                        <span class="block bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Organized & Amplified</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 max-w-4xl mx-auto leading-relaxed">
                        Transform scattered thoughts into organized brilliance. A powerful note-taking app with 
                        <span class="font-semibold text-indigo-600 dark:text-indigo-400">smart categories</span>, 
                        <span class="font-semibold text-purple-600 dark:text-purple-400">flexible tags</span>, and 
                        <span class="font-semibold text-pink-600 dark:text-pink-400">intelligent reminders</span>.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center gap-4 pt-4">
                        <a href="{{ route('register') }}" class="group px-10 py-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl hover:shadow-2xl hover:scale-105 transition-all text-lg font-bold shadow-lg">
                            <span class="flex items-center justify-center gap-2">
                                Start Creating Free
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </a>
                        <a href="#features" class="px-10 py-5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-2xl hover:shadow-xl transition-all text-lg font-bold border-2 border-gray-200 dark:border-gray-700">
                            Explore Features
                        </a>
                    </div>

                    <!-- Social Proof -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-8 pt-8 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">Unlimited Notes</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">Always Free</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">No Ads</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Overview -->
        <section id="features" class="py-24 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-900">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-20 space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-950 rounded-full">
                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Features</span>
                    </div>
                    <h2 class="text-5xl md:text-6xl font-black text-gray-900 dark:text-white">
                        Everything You Need,
                        <span class="block bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Nothing You Don't</span>
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                        Powerful features designed to make your note-taking experience seamless and delightful
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Feature 1: Note Management -->
                    <div class="group relative bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-950/50 dark:to-blue-950/50 p-8 rounded-3xl border-2 border-indigo-100 dark:border-indigo-900 hover:border-indigo-300 dark:hover:border-indigo-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-400/10 to-blue-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Advanced Notes</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Create unlimited notes with rich text, markdown support, and auto-save. Never lose your thoughts again.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Unlimited notes
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Auto-save
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Soft delete recovery
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 2: Categories -->
                    <div class="group relative bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-950/50 dark:to-pink-950/50 p-8 rounded-3xl border-2 border-purple-100 dark:border-purple-900 hover:border-purple-300 dark:hover:border-purple-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/10 to-pink-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Smart Categories</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Organize with custom categories, color codes, and emoji icons for instant visual recognition.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Custom colors & icons
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Note count tracking
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Detailed descriptions
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 3: Tags -->
                    <div class="group relative bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-950/50 dark:to-cyan-950/50 p-8 rounded-3xl border-2 border-blue-100 dark:border-blue-900 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/10 to-cyan-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Flexible Tags</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Add multiple tags for cross-referencing. Mark notes as urgent, important, or any custom keyword.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Multiple per note
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Quick filtering
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Usage statistics
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 4: Pinned Notes -->
                    <div class="group relative bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-950/50 dark:to-emerald-950/50 p-8 rounded-3xl border-2 border-green-100 dark:border-green-900 hover:border-green-300 dark:hover:border-green-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/10 to-emerald-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-600 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Pin Important</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Keep critical notes at the top. Always visible, always accessible for your ongoing projects.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Always at top
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Quick toggle
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Visual indicator
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 5: Favorites -->
                    <div class="group relative bg-gradient-to-br from-red-50 to-rose-50 dark:from-red-950/50 dark:to-rose-950/50 p-8 rounded-3xl border-2 border-red-100 dark:border-red-900 hover:border-red-300 dark:hover:border-red-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/10 to-rose-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-rose-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Favorites</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Curate your most valuable notes. Heart icon marking for easy access to your best content.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Dedicated view
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Heart icon
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Instant access
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 6: Archive -->
                    <div class="group relative bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-950/50 dark:to-orange-950/50 p-8 rounded-3xl border-2 border-amber-100 dark:border-amber-900 hover:border-amber-300 dark:hover:border-amber-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-400/10 to-orange-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-600 to-orange-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Archive System</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Keep workspace clean. Hide completed notes without deleting. Easy recovery anytime.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Clean workspace
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Easy unarchive
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Timestamp tracking
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 7: Reminders -->
                    <div class="group relative bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-950/50 dark:to-fuchsia-950/50 p-8 rounded-3xl border-2 border-violet-100 dark:border-violet-900 hover:border-violet-300 dark:hover:border-violet-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-violet-400/10 to-fuchsia-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Smart Reminders</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Never miss deadlines. Set date and time reminders with visual indicators for time-sensitive notes.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Date & time picker
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Upcoming view
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Visual indicators
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 8: Statistics -->
                    <div class="group relative bg-gradient-to-br from-teal-50 to-cyan-50 dark:from-teal-950/50 dark:to-cyan-950/50 p-8 rounded-3xl border-2 border-teal-100 dark:border-teal-900 hover:border-teal-300 dark:hover:border-teal-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-400/10 to-cyan-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-600 to-cyan-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Statistics</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Track your productivity. View counts, category distribution, tag usage, and activity trends.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Total counts
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Usage analytics
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    View tracking
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Feature 9: Dark Mode -->
                    <div class="group relative bg-gradient-to-br from-slate-50 to-gray-50 dark:from-slate-950/50 dark:to-gray-950/50 p-8 rounded-3xl border-2 border-slate-100 dark:border-slate-900 hover:border-slate-300 dark:hover:border-slate-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-slate-400/10 to-gray-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="w-14 h-14 bg-gradient-to-br from-slate-600 to-gray-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Dark Mode</h3>
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">
                                Eye-friendly design. Full dark mode support with auto-detection and manual toggle option.
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Auto-detection
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Reduced eye strain
                                </li>
                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                    <span class="flex-shrink-0 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    Consistent styling
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Additional Benefits -->
        <section id="benefits" class="relative py-24 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-indigo-950 dark:to-purple-950 overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-300/20 dark:bg-indigo-600/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-300/20 dark:bg-purple-600/10 rounded-full blur-3xl"></div>

            <div class="relative max-w-7xl mx-auto">
                <div class="text-center mb-20 space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md rounded-full shadow-md">
                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Why Choose Us</span>
                    </div>
                    <h2 class="text-5xl md:text-6xl font-black text-gray-900 dark:text-white">
                        Built for <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Your Success</span>
                    </h2>
                    <p class="text-xl text-gray-700 dark:text-gray-300 max-w-3xl mx-auto">
                        Modern technology meets elegant design to create the perfect note-taking experience
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">🔒</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Secure & Private</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Industry-standard encryption and isolated workspaces ensure your notes remain completely private and secure.
                        </p>
                    </div>

                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">⚡</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Lightning Fast</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Optimized for performance with instant responses. No lag, no delays – just a seamless experience.
                        </p>
                    </div>

                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">📱</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Fully Responsive</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Perfect experience on any device. Desktop, tablet, or mobile – capture ideas anywhere, anytime.
                        </p>
                    </div>

                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">🎨</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Beautiful UI</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Clean, modern interface built with Tailwind CSS. Designed for both usability and aesthetics.
                        </p>
                    </div>

                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">🔄</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Auto-Save</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Never lose your work. Continuous auto-save preserves your ideas even if you close your browser.
                        </p>
                    </div>

                    <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md p-8 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all border border-gray-200 dark:border-gray-800">
                        <div class="text-4xl mb-4">🗑️</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Soft Delete</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Accidentally deleted? No problem! Soft delete keeps notes recoverable for when you need them back.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-24 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-900">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-20 space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-950 rounded-full">
                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">FAQ</span>
                    </div>
                    <h2 class="text-5xl md:text-6xl font-black text-gray-900 dark:text-white">
                        Got <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Questions?</span>
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400">
                        Everything you need to know about the app
                    </p>
                </div>

                <div class="space-y-4">
                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            What is this application?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            A comprehensive note-taking and task management app combining simplicity with powerful organization features like categories, tags, favorites, pins, archives, and reminders.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            Is my data secure?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            Absolutely! Password-protected accounts with encryption, isolated workspaces, and industry-standard security practices keep your notes completely private and secure.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            Can I use this on mobile devices?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            Yes! Fully responsive design works seamlessly on desktops, tablets, and mobile phones. The interface automatically adapts to any screen size.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            How do categories and tags work?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            Categories provide primary organization (each note belongs to one category like Work or Personal). Tags provide secondary organization (multiple tags per note like "urgent" or "important"). This dual-layer system gives you maximum flexibility.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            Are there any limits?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            No limits! Create unlimited notes, categories, and tags. No restrictions on note length or organization. Organize your content exactly how you want.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all cursor-pointer">
                        <summary class="text-lg font-bold text-gray-900 dark:text-white flex justify-between items-center">
                            Is it free to use?
                            <svg class="w-5 h-5 text-indigo-600 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-4 text-gray-600 dark:text-gray-300 leading-relaxed">
                            100% free! Create an account and start using all features immediately. No hidden costs, no premium tiers, no feature restrictions. Full access for everyone.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative py-24 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 overflow-hidden">
            <!-- Animated background -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
            </div>

            <div class="relative max-w-5xl mx-auto text-center space-y-8">
                <h2 class="text-5xl md:text-6xl font-black text-white leading-tight">
                    Ready to Transform<br>Your Note-Taking?
                </h2>
                <p class="text-xl md:text-2xl text-indigo-50 max-w-3xl mx-auto leading-relaxed">
                    Join thousands of users organizing their thoughts efficiently. Start free today – no credit card required.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                    <a href="{{ route('register') }}" class="group px-10 py-5 bg-white text-indigo-600 rounded-2xl hover:bg-indigo-50 transition-all text-lg font-bold shadow-2xl hover:scale-105">
                        <span class="flex items-center justify-center gap-2">
                            Create Free Account
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                    </a>
                    <a href="#features" class="px-10 py-5 bg-transparent text-white rounded-2xl border-2 border-white hover:bg-white/10 transition-all text-lg font-bold">
                        Learn More
                    </a>
                </div>
                <div class="flex items-center justify-center gap-6 pt-4 text-white/80 text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Free Forever</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>No Credit Card</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Setup in 2 Minutes</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-950 dark:bg-black text-gray-400 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <span class="text-2xl font-extrabold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                                {{ config('app.name') }}
                            </span>
                        </div>
                        <p class="text-gray-500 leading-relaxed max-w-md">
                            Transform scattered thoughts into organized brilliance. The ultimate note-taking and task management solution.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4">Quick Links</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="#features" class="hover:text-indigo-400 transition">Features</a></li>
                            <li><a href="#benefits" class="hover:text-indigo-400 transition">Benefits</a></li>
                            <li><a href="#faq" class="hover:text-indigo-400 transition">FAQ</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-indigo-400 transition">Get Started</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4">Account</h4>
                        <ul class="space-y-3 text-sm">
                            @guest
                                <li><a href="{{ route('login') }}" class="hover:text-indigo-400 transition">Log In</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-indigo-400 transition">Sign Up</a></li>
                            @else
                                <li><a href="{{ route('home') }}" class="hover:text-indigo-400 transition">Dashboard</a></li>
                                <li><a href="{{ route('profile.edit') }}" class="hover:text-indigo-400 transition">Profile</a></li>
                            @endguest
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-900 pt-8">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-600">
                        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                        <p class="flex items-center gap-2">
                            Built with <span class="text-red-500">❤️</span> using 
                            <span class="text-indigo-400 font-semibold">Laravel</span> & 
                            <span class="text-cyan-400 font-semibold">Tailwind CSS</span>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</x-app-layout>

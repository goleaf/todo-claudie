<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Your Ultimate Note Taking & Task Management Solution</title>
        <meta name="description" content="Powerful, intuitive note-taking application with advanced organization features. Create, organize, and manage your notes with categories, tags, favorites, pins, reminders, and more.">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white dark:bg-gray-900">
        <!-- Navigation -->
        <nav class="fixed top-0 w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-md z-50 border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                            📝 {{ config('app.name') }}
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Features</a>
                        <a href="#faq" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">FAQ</a>
                        @auth
                            <a href="{{ route('home') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Log in</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Get Started</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-indigo-50 to-white dark:from-gray-900 dark:to-gray-800">
            <div class="max-w-7xl mx-auto text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
                    Your Ultimate Note Taking<br>& Task Management Solution
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto">
                    Capture ideas, organize thoughts, and manage tasks efficiently with our powerful and intuitive note-taking application. 
                    Features advanced organization with categories, tags, favorites, pins, archives, reminders, and comprehensive search capabilities.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-lg font-semibold">
                        Start Free Today
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition text-lg font-semibold border-2 border-indigo-600">
                        Explore Features
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Overview -->
        <section id="features" class="py-20 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Comprehensive Features</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Everything you need to stay organized and productive</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1: Note Management -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Advanced Note Management</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Create unlimited notes with rich text content, titles, and full markdown support. Each note can contain extensive text, 
                            code snippets, lists, and formatted content to capture all your ideas in detail.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited notes creation</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Rich text editing</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Auto-save functionality</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Soft delete with recovery</li>
                        </ul>
                    </div>

                    <!-- Feature 2: Categories -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Smart Categories</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Organize your notes into custom categories with color coding and emoji icons. Create categories like Work, Personal, 
                            Ideas, Shopping, Health, Travel, and more. Each category can have a unique color, icon, and description for easy visual identification.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited categories</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Custom colors & icons</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Category descriptions</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Note count per category</li>
                        </ul>
                    </div>

                    <!-- Feature 3: Tags -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-pink-100 dark:bg-pink-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Flexible Tagging System</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Add multiple tags to each note for flexible cross-referencing and organization. Tags provide an additional layer of 
                            organization beyond categories, allowing you to mark notes with keywords like "important", "urgent", "review", "ideas", etc.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Multiple tags per note</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Auto-slug generation</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Tag usage statistics</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Quick filter by tags</li>
                        </ul>
                    </div>

                    <!-- Feature 4: Pinned Notes -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3l-7 7 3 3-5 5 2 2 5-5 3 3 7-7-3-3 3-3-2-2-3 3-3-3z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Pin Important Notes</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Pin your most important notes to the top of your dashboard for quick access. Pinned notes always appear first, 
                            ensuring that critical information, ongoing projects, or frequently referenced notes are always within reach.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Pin unlimited notes</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Always at the top</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Visual pin indicator</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Quick pin/unpin toggle</li>
                        </ul>
                    </div>

                    <!-- Feature 5: Favorites -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Favorite Notes</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Mark notes as favorites to create a curated collection of your most valuable content. Favorites provide a separate 
                            view of notes you reference frequently, love, or want to keep easily accessible without pinning them to the top.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited favorites</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Dedicated favorites view</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Heart icon indicator</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Quick favorite toggle</li>
                        </ul>
                    </div>

                    <!-- Feature 6: Archive -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Archive System</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Archive old or completed notes to keep your active workspace clean without deleting them permanently. Archived notes 
                            are hidden from your main views but remain accessible through the archive section, perfect for completed projects or reference material.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Clean workspace</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Separate archive view</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Easy unarchive</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Archive timestamp</li>
                        </ul>
                    </div>

                    <!-- Feature 7: Reminders -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Smart Reminders</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Set date and time reminders for any note to ensure you never miss important tasks or deadlines. Reminders help you 
                            stay on top of meetings, deadlines, follow-ups, and time-sensitive information with customizable notification times.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Date & time selection</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Upcoming reminders view</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Visual reminder indicator</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Easy reminder management</li>
                        </ul>
                    </div>

                    <!-- Feature 8: Statistics -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Comprehensive Statistics</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            View detailed statistics about your notes, including total counts, views, category distribution, tag usage, and activity 
                            trends. Statistics help you understand your note-taking patterns and identify your most productive categories and topics.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Total note counts</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Category statistics</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Tag usage analytics</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> View counters</li>
                        </ul>
                    </div>

                    <!-- Feature 9: Dark Mode -->
                    <div class="bg-white dark:bg-gray-900 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Dark Mode Support</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Full dark mode support with automatic system preference detection. Reduce eye strain during night-time work sessions 
                            with our beautifully designed dark theme that covers every aspect of the application interface.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> System preference detection</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Manual toggle option</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Reduced eye strain</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Consistent styling</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Additional Benefits -->
        <section class="py-20 bg-gray-50 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Why Choose Our Application?</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Built with modern technology and best practices</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">🔒 Secure & Private</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Your data is completely private and secure. Each user has their own isolated workspace with password-protected 
                            authentication. We use industry-standard encryption and security practices to ensure your notes remain confidential.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">⚡ Lightning Fast</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Built with Laravel and optimized for performance, our application provides instant responses and smooth interactions. 
                            No lag, no delays – just a seamless note-taking experience that keeps up with your thoughts.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">📱 Responsive Design</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Access your notes from any device – desktop, tablet, or mobile. Our responsive design ensures a perfect experience 
                            on all screen sizes, so you can capture ideas wherever you are, whenever inspiration strikes.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">🎨 Beautiful Interface</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Enjoy a clean, modern interface built with Tailwind CSS. Every element is carefully designed for usability and 
                            aesthetics, making note-taking not just functional, but genuinely enjoyable.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">🔄 Auto-Save</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Never lose your work. Our auto-save feature continuously saves your notes as you type, ensuring that your ideas 
                            are always preserved even if you accidentally close your browser or lose connection.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">🗑️ Soft Delete</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Accidentally deleted a note? No problem! Our soft delete feature keeps deleted notes for recovery, giving you 
                            a safety net and the ability to restore important information if needed.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-20 bg-white dark:bg-gray-800">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Everything you need to know about our note-taking application</p>
                </div>

                <div class="space-y-6">
                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">What is this application?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            This is a comprehensive note-taking and task management application designed to help you capture, organize, and manage 
                            your thoughts, ideas, and tasks efficiently. It combines the simplicity of note-taking with powerful organization features 
                            like categories, tags, favorites, pins, archives, reminders, and advanced search capabilities.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Is my data secure?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Absolutely! We take security seriously. Your account is password-protected, and all data is stored securely with 
                            encryption. Each user has a completely isolated workspace – you can only access your own notes. We follow industry 
                            best practices for data security and privacy protection.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Can I use this on mobile devices?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Yes! Our application is fully responsive and works seamlessly on desktops, tablets, and mobile phones. The interface 
                            automatically adapts to your screen size, providing an optimal experience whether you're on a large desktop monitor 
                            or a small smartphone screen.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">How do categories and tags work?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Categories provide a primary organizational structure – each note belongs to one category (like Work, Personal, Ideas). 
                            Tags provide secondary organization – each note can have multiple tags (like urgent, important, review). This dual-layer 
                            system gives you flexible organization options. For example, a note can be in the "Work" category and have tags like 
                            "urgent" and "meeting-notes".
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">What's the difference between pinned and favorite notes?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Pinned notes always appear at the top of your main dashboard for immediate visibility – perfect for notes you're actively 
                            working on or reference constantly. Favorite notes are marked with a heart icon and accessible through a dedicated favorites 
                            section – ideal for notes you love or want to keep easily accessible without pinning them to the top. You can use both 
                            features on the same note!
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Can I recover deleted notes?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Yes! We use a soft delete system, which means deleted notes aren't permanently removed immediately. They're moved to 
                            a trash/deleted section where you can review and restore them if needed. This gives you a safety net against accidental 
                            deletions.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">How does the archive feature work?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Archiving is perfect for notes you want to keep but don't need in your active workspace. Archived notes are hidden 
                            from your main views (dashboard, category lists, etc.) but remain accessible through a dedicated archive section. 
                            This helps keep your workspace clean and focused on current tasks while preserving completed projects or reference material.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Are there any limits on notes, categories, or tags?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            No! You can create unlimited notes, categories, and tags. There are no restrictions on how many notes you can have, 
                            how long your notes can be, or how many categories and tags you can create. Organize your content exactly the way 
                            you want without worrying about limits.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">How do reminders work?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            You can set a date and time reminder for any note. The reminder date is stored with the note and displayed on your 
                            dashboard. You can view all upcoming reminders in a dedicated section, helping you stay on top of deadlines, meetings, 
                            and time-sensitive tasks. The application shows visual indicators for notes with active reminders.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Does the application work offline?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            The application requires an internet connection to save and sync your notes to the server, ensuring your data is 
                            always backed up and accessible from any device. This approach ensures data consistency and allows you to access 
                            your notes from multiple devices seamlessly.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Can I export my notes?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Your notes are stored in a standard database format. While the current version focuses on providing an excellent 
                            online experience, the underlying architecture supports future export functionality to various formats like JSON, 
                            Markdown, or PDF.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">How is this different from other note-taking apps?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Our application combines simplicity with powerful features. Unlike basic note apps, we offer comprehensive organization 
                            with categories, tags, favorites, pins, archives, and reminders. Unlike complex apps that overwhelm you with features, 
                            we maintain a clean, intuitive interface. We focus on the perfect balance – powerful enough for serious organization, 
                            simple enough for daily use.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Is it free to use?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Yes! Simply create an account and start using all features immediately. There are no hidden costs, no premium tiers, 
                            and no feature restrictions. Every user gets access to all functionality including unlimited notes, categories, tags, 
                            and all organizational features.
                        </p>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">What technology is used?</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            The application is built with Laravel 12 (PHP framework), using modern Blade templates with Tailwind CSS for styling, 
                            and Filament for the admin interface. This technology stack ensures excellent performance, security, and maintainability 
                            while providing a beautiful, responsive user interface.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-white mb-6">Ready to Get Organized?</h2>
                <p class="text-xl text-indigo-100 mb-8">
                    Join thousands of users who are already managing their notes efficiently. Start free today – no credit card required.
                </p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-white text-indigo-600 rounded-lg hover:bg-gray-100 transition text-lg font-semibold">
                    Create Your Free Account
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-300 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-white font-bold text-lg mb-4">{{ config('app.name') }}</h3>
                        <p class="text-sm">
                            Your ultimate note-taking and task management solution. Capture, organize, and manage your thoughts efficiently.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Product</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#features" class="hover:text-white transition">Features</a></li>
                            <li><a href="{{ route('home') }}" class="hover:text-white transition">Dashboard</a></li>
                            <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Account</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Log In</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">Sign Up</a></li>
                            @auth
                                <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition">Profile Settings</a></li>
                            @endauth
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                            <li><a href="#" class="hover:text-white transition">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                    <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. Built with ❤️ using Laravel & Tailwind CSS.</p>
                </div>
            </div>
        </footer>
    </body>
</html>

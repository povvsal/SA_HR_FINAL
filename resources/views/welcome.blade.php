<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CompleteHR | Premium HR Platform</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-white font-sans text-gray-900 antialiased">
        <div class="flex flex-col min-h-screen">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-primary-50 via-white to-gray-50"></div>

            <header class="border-b border-gray-200 bg-white/80 backdrop-blur-sm">
                <div class="container mx-auto flex items-center justify-between px-6 py-4">
                    <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-600 text-white">CH</span>
                        CompleteHR
                    </a>

                    <nav class="hidden gap-6 md:flex">
                        <a href="#features" class="text-sm text-gray-600 hover:text-gray-900">Features</a>
                        <a href="#modules" class="text-sm text-gray-600 hover:text-gray-900">Modules</a>
                        <a href="#about" class="text-sm text-gray-600 hover:text-gray-900">About</a>
                    </nav>

                    @if (Route::has('login'))
                        <div class="flex gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-primary text-sm">Register</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </header>

            <main class="container mx-auto flex-1 px-6 py-12">
                <section class="mb-20">
                    <div class="grid items-center gap-12 lg:grid-cols-2">
                        <div>
                            <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-primary-100 px-3 py-1 text-sm text-primary-700">
                                <span class="h-2 w-2 rounded-full bg-primary-600"></span>
                                Premium HR experience for modern teams
                            </div>

                            <h1 class="mb-6 text-4xl font-bold text-gray-800 md:text-5xl">
                                Run people operations with clarity, speed, and confidence.
                            </h1>

                            <p class="mb-8 max-w-lg text-lg text-gray-600">
                                CompleteHR brings attendance, leave, payroll, and employee engagement together in one elegant workspace designed for high-performing organizations.
                            </p>

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <a href="{{ route('login') }}" class="btn-primary">Get started</a>
                                <a href="#features" class="btn-secondary">Explore modules</a>
                            </div>

                            <div class="mt-12 grid grid-cols-3 gap-4 sm:gap-8">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-800">24/7</p>
                                    <p class="text-sm text-gray-500">Automated workflows</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-800">98%</p>
                                    <p class="text-sm text-gray-500">Process accuracy</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-800">3x</p>
                                    <p class="text-sm text-gray-500">Faster approvals</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                                <div class="mb-4 flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Today overview</p>
                                        <p class="font-semibold text-gray-800">HR Control Center</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-success-100 text-success-800">Live</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                                        <div>
                                            <p class="font-medium text-gray-800">Attendance</p>
                                            <p class="text-sm text-gray-500">94 checked in</p>
                                        </div>
                                        <div class="h-2 w-2 rounded-full bg-success-500"></div>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                                        <div>
                                            <p class="font-medium text-gray-800">Leave requests</p>
                                            <p class="text-sm text-gray-500">12 pending</p>
                                        </div>
                                        <div class="h-2 w-2 rounded-full bg-warning-500"></div>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                                        <div>
                                            <p class="font-medium text-gray-800">Payroll</p>
                                            <p class="text-sm text-gray-500">Ready to process</p>
                                        </div>
                                        <div class="h-2 w-2 rounded-full bg-primary-500"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="features" class="mb-20">
                    <div class="text-center">
                        <h2 class="mb-4 text-3xl font-bold text-gray-800">All-in-one platform</h2>
                        <p class="mx-auto max-w-2xl text-lg text-gray-600">
                            Powerful features to streamline every aspect of HR operations.
                        </p>
                    </div>

                    <div class="grid gap-8 pt-12 md:grid-cols-3">
                        <div class="card p-8 text-center">
                            <div class="mb-4 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="8" />
                                </svg>
                            </div>
                            <h3 class="mb-2 text-xl font-semibold text-gray-800">Smart attendance</h3>
                            <p class="text-sm text-gray-600">Track punctuality, automate logs, and keep daily operations effortless.</p>
                        </div>

                        <div class="card p-8 text-center">
                            <div class="mb-4 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 11h10M9 15h6" />
                                </svg>
                            </div>
                            <h3 class="mb-2 text-xl font-semibold text-gray-800">Leave management</h3>
                            <p class="text-sm text-gray-600">Approve requests seamlessly with built-in balance tracking and transparent policies.</p>
                        </div>

                        <div class="card p-8 text-center">
                            <div class="mb-4 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <h3 class="mb-2 text-xl font-semibold text-gray-800">Payroll clarity</h3>
                            <p class="text-sm text-gray-600">Create reliable payslips and keep compensation workflows accurate and simple.</p>
                        </div>
                    </div>
                </section>

                <section id="modules">
                    <div class="text-center">
                        <p class="mb-2 text-sm font-semibold text-primary-600">Core modules</p>
                        <h2 class="mb-4 text-3xl font-bold text-gray-800">
                            Everything your HR team needs, in one premium dashboard.
                        </h2>
                    </div>

                    <div class="grid gap-6 pt-12 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="card p-6">
                            <p class="font-semibold text-gray-800">Departments</p>
                            <p class="mt-1 text-sm text-gray-600">Organize teams and reporting lines cleanly.</p>
                        </div>
                        <div class="card p-6">
                            <p class="font-semibold text-gray-800">Positions</p>
                            <p class="mt-1 text-sm text-gray-600">Manage roles and responsibilities with ease.</p>
                        </div>
                        <div class="card p-6">
                            <p class="font-semibold text-gray-800">Announcements</p>
                            <p class="mt-1 text-sm text-gray-600">Share policy updates in a polished way.</p>
                        </div>
                        <div class="card p-6">
                            <p class="font-semibold text-gray-800">Tax settings</p>
                            <p class="mt-1 text-sm text-gray-600">Keep compensation and compliance aligned.</p>
                        </div>
                    </div>
                </section>
            </main>

            <footer id="about" class="border-t border-gray-200 bg-white py-8">
                <div class="container mx-auto flex flex-col items-center justify-between gap-4 px-6 text-sm text-gray-500">
                    <p>CompleteHR © {{ date('Y') }} — built for modern workforce operations.</p>
                    <div class="flex gap-4">
                        <a href="#features" class="hover:text-gray-800">Features</a>
                        <a href="#modules" class="hover:text-gray-800">Modules</a>
                        <a href="{{ route('login') }}" class="hover:text-gray-800">Login</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>

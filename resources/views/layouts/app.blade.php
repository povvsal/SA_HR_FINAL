<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SETEC INSTITUTE HRMS') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-gray-50 font-sans antialiased">
    @guest
        <div class="flex min-h-screen items-center justify-center bg-gray-50 p-4">
            @yield('content')
        </div>
    @endguest

    @auth
        <div class="flex min-h-screen">
            @php
                $user = auth()->user();
            @endphp

            <aside class="sidebar custom-scrollbar flex h-screen w-64 flex-shrink-0 flex-col overflow-y-auto border-r border-gray-200 bg-sidebar-800 text-gray-300">
                <div class="border-b border-sidebar-700 p-4">
                    <span class="block text-xl font-bold text-white">SETEC HRMS</span>
                </div>

                <nav class="sidebar-nav flex-1 space-y-1 p-3">
                    @if($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-300 hover:bg-sidebar-700 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white' : '' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if($user->isHr())
                        <a href="{{ route('hr.dashboard') }}"
                           class="{{ request()->routeIs('hr.dashboard') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('hr.dashboard') ? 'bg-primary-600 text-white' : '' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if($user->isEmployee())
                        <a href="{{ route('employee.dashboard') }}"
                           class="{{ request()->routeIs('employee.dashboard') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('employee.dashboard') ? 'bg-primary-600 text-white' : '' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Employee Management
                        </div>
                        <a href="{{ route('employees.index') }}"
                           class="{{ request()->routeIs('employees.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                            </svg>
                            <span>Employees</span>
                        </a>
                        <a href="{{ route('departments.index') }}"
                           class="{{ request()->routeIs('departments.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m9 0v-5a1 1 0 00-1-1H9a1 1 0 00-1 1v5m0 0h6m0 0v-5a1 1 0 011-1h2a1 1 0 011 1v5z"></path>
                            </svg>
                            <span>Departments</span>
                        </a>
                        <a href="{{ route('positions.index') }}"
                           class="{{ request()->routeIs('positions.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A2 2 0 0119.744 15H4.25A2.25 2.25 0 114.25 8.5h15.494a2 2 0 011.257 3.25z"></path>
                            </svg>
                            <span>Positions</span>
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Attendance
                        </div>
                        <a href="{{ route('attendance.index') }}"
                           class="{{ request()->routeIs('attendance.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Attendance</span>
                        </a>
                        <a href="{{ route('attendance.report') }}"
                           class="{{ request()->routeIs('attendance.report') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Reports</span>
                        </a>
                    @endif

                    <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Leave
                    </div>
                    @if($user->canManageEmployees())
                        <a href="{{ route('leave.approvals.index') }}"
                           class="{{ request()->routeIs('leave.approvals.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg>
                            <span>Leave Approvals</span>
                        </a>
                    @endif
                    @if($user->isEmployee())
                        <a href="{{ route('employee.leaves.my') }}"
                           class="{{ request()->routeIs('employee.leaves.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg>
                            <span>My Leaves</span>
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Payroll
                        </div>
                        <a href="{{ route('payroll.index') }}"
                           class="{{ request()->routeIs('payroll.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg>
                            <span>Payroll</span>
                        </a>
                        <a href="{{ route('salary-components.index') }}"
                           class="{{ request()->routeIs('salary-components.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <span>Salary Components</span>
                        </a>
                        @if($user->isAdmin())
                            <a href="{{ route('tax-settings.index') }}"
                               class="{{ request()->routeIs('tax-settings.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <span>Tax Settings</span>
                            </a>
                        @endif
                    @endif

                    @if($user->isEmployee())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Payroll
                        </div>
                        <a href="{{ route('employee.payroll.my') }}"
                           class="{{ request()->routeIs('employee.payroll.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg>
                            <span>My Payroll</span>
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            HR Tools
                        </div>
                        <a href="{{ route('announcements.index') }}"
                           class="{{ request()->routeIs('announcements.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5.83A2 2 0 0114 4v10.17a2 2 0 01-1.41.95l-4 1.35A2 2 0 016 15V6a2 2 0 012-2h3z"></path>
                            </svg>
                            <span>Announcements</span>
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Reports
                        </div>
                        @if($user->isAdmin())
                            <a href="{{ route('admin.reports.employee') }}"
                               class="{{ request()->routeIs('admin.reports.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg>
                                <span>Employee</span>
                            </a>
                            <a href="{{ route('admin.reports.attendance') }}"
                               class="{{ request()->routeIs('admin.reports.attendance') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <span>Attendance</span>
                            </a>
                            <a href="{{ route('admin.reports.payroll') }}"
                               class="{{ request()->routeIs('admin.reports.payroll') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <span>Payroll</span>
                            </a>
                            <a href="{{ route('admin.reports.leave') }}"
                               class="{{ request()->routeIs('admin.reports.leave') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <span>Leave</span>
                            </a>
                            <a href="{{ route('admin.reports.department') }}"
                               class="{{ request()->routeIs('admin.reports.department') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <span>Department</span>
                            </a>
                        @endif
                        @if($user->isHr())
                            <a href="{{ route('hr.reports') }}"
                               class="{{ request()->routeIs('hr.reports') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-sidebar-700 hover:text-white' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg>
                                <span>Report Dashboard</span>
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="border-t border-sidebar-700 p-4">
                    <a href="{{ route('profile.show') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-300 hover:bg-sidebar-700 hover:text-white">
                        <div class="avatar">
                            @if($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile" class="h-full w-full rounded-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($user->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <span>{{ $user->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="mt-2 flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H5a3 3 0 01-3-3V7a3 3 0 013-3h5a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 overflow-x-hidden">
                <header class="sticky top-0 z-10 border-b border-gray-200 bg-white px-6 py-4 shadow-sm">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('header', '')</h1>
                </header>

                <main class="p-6">
                    @if(session('success'))
                        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @endauth
</body>
</html>

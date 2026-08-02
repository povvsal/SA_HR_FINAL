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
        @yield('content')
        @endguest

    @auth
        <div class="flex h-screen overflow-hidden">
            @php
                $user = auth()->user();
            @endphp

            <aside class="flex flex-col w-64 bg-white border-r shadow-sm overflow-y-auto">
                <div class="flex items-center justify-center h-16 border-b">
                    <span class="text-lg font-semibold text-gray-800">SETEC HRMS</span>
                </div>

                <nav class="flex-1 px-2 py-4 space-y-1">
                    @if($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    @if($user->isHr())
                        <a href="{{ route('hr.dashboard') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('hr.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    @if($user->isEmployee())
                        <a href="{{ route('employee.dashboard') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('employee.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg>
                            Dashboard
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Employee Management</p>
                        </div>
                        <a href="{{ route('employees.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('employees.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                            </svg>
                            Employees
                        </a>
                        <a href="{{ route('departments.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('departments.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m-9 0h3m0 0h2m-2 0v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Departments
                        </a>
                        <a href="{{ route('positions.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('positions.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A2 2 0 0119.744 15H4.25A2.25 2.25 0 114.25 8.5h15.494a2 2 0 011.257 3.25z"></path>
                            </svg>
                            Positions
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Attendance</p>
                        </div>
                        <a href="{{ route('attendance.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('attendance.*') && !request()->routeIs('employee.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Attendance
                        </a>
                        <a href="{{ route('attendance.report') }}"
                           class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('attendance.report') ? 'bg-gray-100 font-semibold' : '' }}">
                            Reports
                        </a>
                    @endif

                    <div class="mt-4">
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Leave</p>
                    </div>
                    @if($user->canManageEmployees())
                        <a href="{{ route('leave.approvals.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('leave.approvals.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg>
                            Leave Approvals
                        </a>
                    @endif
                    @if($user->isEmployee())
                        <a href="{{ route('employee.leaves.my') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('employee.leaves.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg>
                            My Leaves
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Payroll</p>
                        </div>
                        <a href="{{ route('payroll.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('payroll.*') && !request()->routeIs('employee.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg>
                            Payroll
                        </a>
                        <a href="{{ route('salary-components.index') }}"
                           class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('salary-components.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            Salary Components
                        </a>
                        @if($user->isAdmin())
                            <a href="{{ route('tax-settings.index') }}"
                               class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('tax-settings.*') ? 'bg-gray-100 font-semibold' : '' }}">
                                Tax Settings
                            </a>
                        @endif
                    @endif

                    @if($user->isEmployee())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Payroll</p>
                        </div>
                        <a href="{{ route('employee.payroll.my') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('employee.payroll.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg>
                            My Payroll
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">HR Tools</p>
                        </div>
                        <a href="{{ route('announcements.index') }}"
                           class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('announcements.*') ? 'bg-gray-100 font-semibold' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5.83A2 2 0 0114 4v10.17a2 2 0 01-1.41.95l-4 1.35A2 2 0 016 15V6a2 2 0 012-2h3z"></path>
                            </svg>
                            Announcements
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div class="mt-4">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Reports</p>
                        </div>
                        @if($user->isAdmin())
                            <a href="{{ route('admin.reports.employee') }}"
                               class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.reports.*') ? 'bg-gray-100 font-semibold' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg>
                                Employee
                            </a>
                            <a href="{{ route('admin.reports.attendance') }}"
                               class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.reports.attendance') ? 'bg-gray-100 font-semibold' : '' }}">
                                Attendance
                            </a>
                            <a href="{{ route('admin.reports.payroll') }}"
                               class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.reports.payroll') ? 'bg-gray-100 font-semibold' : '' }}">
                                Payroll
                            </a>
                            <a href="{{ route('admin.reports.leave') }}"
                               class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.reports.leave') ? 'bg-gray-100 font-semibold' : '' }}">
                                Leave
                            </a>
                            <a href="{{ route('admin.reports.department') }}"
                               class="flex items-center pl-11 py-2 text-sm text-gray-600 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.reports.department') ? 'bg-gray-100 font-semibold' : '' }}">
                                Department
                            </a>
                        @endif
                        @if($user->isHr())
                            <a href="{{ route('hr.reports') }}"
                               class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('hr.reports.*') ? 'bg-gray-100 font-semibold' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg>
                                Report Dashboard
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="p-4 border-t">
                    <a href="{{ route('profile.show') }}" class="flex items-center p-2 text-gray-700 rounded-lg hover:bg-gray-100">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile" class="w-8 h-8 rounded-full mr-3">
                        @else
                            <div class="w-8 h-8 bg-gray-300 rounded-full mr-3 flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <span>{{ $user->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full mt-2 flex items-center px-4 py-2 text-red-600 rounded-lg hover:bg-red-50">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H5a3 3 0 01-3-3V7a3 3 0 013-3h5a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @endauth
</body>
</html>

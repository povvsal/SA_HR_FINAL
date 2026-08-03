<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SETEC INSTITUTE HRMS') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @guest
        @yield('content')
        @endguest

    @auth
        <div>
            @php
                $user = auth()->user();
            @endphp

            <aside>
                <div>
                    <span>SETEC HRMS</span>
                </div>

                <nav>
                    @if($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg> Dashboard
                        </a>
                    @endif

                    @if($user->isHr())
                        <a href="{{ route('hr.dashboard') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg> Dashboard
                        </a>
                    @endif

                    @if($user->isEmployee())
                        <a href="{{ route('employee.dashboard') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a4 4 0 018 0v4H8V5z"></path>
                            </svg> Dashboard
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div>
                            <p>Employee Management</p>
                        </div>
                        <a href="{{ route('employees.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                            </svg> Employees
                        </a>
                        <a href="{{ route('departments.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m-9 0h3m0 0h2m-2 0v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg> Departments
                        </a>
                        <a href="{{ route('positions.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A2 2 0 0119.744 15H4.25A2.25 2.25 0 114.25 8.5h15.494a2 2 0 011.257 3.25z"></path>
                            </svg> Positions
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div>
                            <p>Attendance</p>
                        </div>
                        <a href="{{ route('attendance.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg> Attendance
                        </a>
                        <a href="{{ route('attendance.report') }}"> Reports
                        </a>
                    @endif

                    <div>
                        <p>Leave</p>
                    </div>
                    @if($user->canManageEmployees())
                        <a href="{{ route('leave.approvals.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg> Leave Approvals
                        </a>
                    @endif
                    @if($user->isEmployee())
                        <a href="{{ route('employee.leaves.my') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                            </svg> My Leaves
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div>
                            <p>Payroll</p>
                        </div>
                        <a href="{{ route('payroll.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg> Payroll
                        </a>
                        <a href="{{ route('salary-components.index') }}"> Salary Components
                        </a>
                        @if($user->isAdmin())
                            <a href="{{ route('tax-settings.index') }}"> Tax Settings
                            </a>
                        @endif
                    @endif

                    @if($user->isEmployee())
                        <div>
                            <p>Payroll</p>
                        </div>
                        <a href="{{ route('employee.payroll.my') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                            </svg> My Payroll
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div>
                            <p>HR Tools</p>
                        </div>
                        <a href="{{ route('announcements.index') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5.83A2 2 0 0114 4v10.17a2 2 0 01-1.41.95l-4 1.35A2 2 0 016 15V6a2 2 0 012-2h3z"></path>
                            </svg> Announcements
                        </a>
                    @endif

                    @if($user->canManageEmployees())
                        <div>
                            <p>Reports</p>
                        </div>
                        @if($user->isAdmin())
                            <a href="{{ route('admin.reports.employee') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg> Employee
                            </a>
                            <a href="{{ route('admin.reports.attendance') }}"> Attendance
                            </a>
                            <a href="{{ route('admin.reports.payroll') }}"> Payroll
                            </a>
                            <a href="{{ route('admin.reports.leave') }}"> Leave
                            </a>
                            <a href="{{ route('admin.reports.department') }}"> Department
                            </a>
                        @endif
                        @if($user->isHr())
                            <a href="{{ route('hr.reports') }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19V6l12-3v13m-3 4h2.5l4.5-3m-7 2v-10m0 10h.01M9 19h.01M13 9l3 3-3 3"></path>
                                </svg> Report Dashboard
                            </a>
                        @endif
                    @endif
                </nav>

                <div>
                    <a href="{{ route('profile.show') }}">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile">
                        @else
                            <div>
                                <span>{{ substr($user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <span>{{ $user->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H5a3 3 0 01-3-3V7a3 3 0 013-3h5a3 3 0 013 3v1"></path>
                            </svg> Logout
                        </button>
                    </form>
                </div>
            </aside>

            <main>
                @if(session('success'))
                    <div>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @endauth
</body>
</html>

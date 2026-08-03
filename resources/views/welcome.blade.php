<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <body>
        <div>
            <div></div>
            <div>
                <header>
                    <a href="/">
                        <span>CH</span> CompleteHR
                    </a>

                    <nav>
                        <a href="#features">Features</a>
                        <a href="#modules">Modules</a>
                        <a href="#about">About</a>
                    </nav>

                    @if (Route::has('login'))
                        <div>
                            @auth
                                <a href="{{ url('/dashboard') }}">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}">Register</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </header>

                <main>
                    <section>
                        <div>
                            <div>
                                <span></span> Premium HR experience for modern teams
                            </div>

                            <h1> Run people operations with clarity, speed, and confidence.
                            </h1>

                            <p> CompleteHR brings attendance, leave, payroll, and employee engagement together in one elegant workspace designed for high-performing organizations.
                            </p>

                            <div>
                                <a href="{{ route('login') }}"> Get started
                                </a>
                                <a href="#features"> Explore modules
                                </a>
                            </div>

                            <div>
                                <div>
                                    <p>24/7</p>
                                    <p>Automated workflows</p>
                                </div>
                                <div>
                                    <p>98%</p>
                                    <p>Process accuracy</p>
                                </div>
                                <div>
                                    <p>3x</p>
                                    <p>Faster approvals</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div></div>
                            <div>
                                <div>
                                    <div>
                                        <div>
                                            <p>Today overview</p>
                                            <p>HR Control Center</p>
                                        </div>
                                        <div>Live</div>
                                    </div>

                                    <div>
                                        <div>
                                            <div>
                                                <p>Attendance</p>
                                                <p>94 checked in</p>
                                            </div>
                                            <div>●</div>
                                        </div>
                                        <div>
                                            <div>
                                                <p>Leave requests</p>
                                                <p>12 pending</p>
                                            </div>
                                            <div>●</div>
                                        </div>
                                        <div>
                                            <div>
                                                <p>Payroll</p>
                                                <p>Ready to process</p>
                                            </div>
                                            <div>●</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="features">
                        <div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3" /><circle cx="12" cy="12" r="8" /></svg>
                            </div>
                            <h2>Smart attendance</h2>
                            <p>Track punctuality, automate logs, and keep daily operations effortless.</p>
                        </div>

                        <div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 11h10M9 15h6" /></svg>
                            </div>
                            <h2>Leave management</h2>
                            <p>Approve requests seamlessly with built-in balance tracking and transparent policies.</p>
                        </div>

                        <div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4" /></svg>
                            </div>
                            <h2>Payroll clarity</h2>
                            <p>Create reliable payslips and keep compensation workflows accurate and simple.</p>
                        </div>
                    </section>

                    <section id="modules">
                        <div>
                            <div>
                                <p>Core modules</p>
                                <h2>Everything your HR team needs, in one premium dashboard.</h2>
                            </div>
                            <a href="{{ route('register') }}">Start free</a>
                        </div>

                        <div>
                            <div>
                                <p>Departments</p>
                                <p>Organize teams and reporting lines cleanly.</p>
                            </div>
                            <div>
                                <p>Positions</p>
                                <p>Manage roles and responsibilities with ease.</p>
                            </div>
                            <div>
                                <p>Announcements</p>
                                <p>Share policy updates in a polished way.</p>
                            </div>
                            <div>
                                <p>Tax settings</p>
                                <p>Keep compensation and compliance aligned.</p>
                            </div>
                        </div>
                    </section>
                </main>

                <footer id="about">
                    <p>CompleteHR © {{ date('Y') }} — built for modern workforce operations.</p>
                    <div>
                        <a href="#features">Features</a>
                        <a href="#modules">Modules</a>
                        <a href="{{ route('login') }}">Login</a>
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>

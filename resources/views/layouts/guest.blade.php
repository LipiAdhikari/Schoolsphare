<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F4F7FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sign in to SchoolSphere - one calm, role-aware workspace for admissions, attendance, examinations, fees and communication.">

    <title>{{ $attributes->get('title', 'SchoolSphere') }}</title>

    <!-- Google Fonts: Instrument Sans -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-slate-800 bg-[#F4F7FC]">
    <a href="#auth-main" class="skip-link">Skip to sign-in form</a>

    <div class="min-h-screen md:grid md:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:grid-cols-2">
        {{-- Branding panel (tablet and desktop) --}}
        <aside class="relative hidden overflow-hidden bg-[#101C35] md:flex md:flex-col" aria-label="About SchoolSphere">
            <div class="auth-brand-glow" aria-hidden="true"></div>
            <div class="auth-brand-grid absolute inset-0" aria-hidden="true"></div>

            <div class="relative flex flex-1 flex-col px-6 py-8 lg:px-10 lg:py-10 xl:px-14 xl:py-12">
                <a href="{{ url('/') }}" class="group inline-flex w-fit items-center gap-3" aria-label="SchoolSphere home">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-blue-500 to-violet-500 text-white shadow-lg shadow-blue-900/40 ring-1 ring-white/20 transition-transform duration-200 group-hover:-translate-y-0.5">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-base font-bold tracking-tight text-white">SchoolSphere</span>
                        <span class="mt-1 text-[9px] font-semibold uppercase tracking-[0.2em] text-slate-400">School operating system</span>
                    </span>
                </a>

                <div class="mt-10 max-w-xl lg:mt-12 xl:mt-16">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-blue-200 backdrop-blur">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        </span>
                        Built for modern schools
                    </span>

                    <p class="mt-5 text-pretty text-[1.65rem] font-bold leading-[1.1] tracking-tight text-white lg:text-[2.1rem] lg:leading-[1.08] xl:text-[2.7rem]">
                        One Platform.<br>
                        <span class="bg-gradient-to-r from-blue-300 via-violet-300 to-indigo-200 bg-clip-text text-transparent">Every School.</span><br>
                        Every Possibility.
                    </p>

                    <p class="mt-4 max-w-md text-pretty text-[13px] leading-6 text-slate-300/90 lg:text-sm">
                        Run admissions, attendance, examinations, fees and communication from one calm, role-aware workspace - so your team can focus on students, not spreadsheets.
                    </p>

                    {{-- Compact stats for tablet widths --}}
                    <div class="mt-7 space-y-2.5 lg:hidden" aria-hidden="true">
                        <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.06] px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-[11px] font-medium text-slate-300">
                                <span class="grid h-6 w-6 place-items-center rounded-md bg-emerald-400/15 text-emerald-300">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                </span>
                                Attendance today
                            </span>
                            <span class="text-xs font-bold text-white">96.4%</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.06] px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-[11px] font-medium text-slate-300">
                                <span class="grid h-6 w-6 place-items-center rounded-md bg-blue-400/15 text-blue-300">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                </span>
                                Students enrolled
                            </span>
                            <span class="text-xs font-bold text-white">2,480</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.06] px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-[11px] font-medium text-slate-300">
                                <span class="grid h-6 w-6 place-items-center rounded-md bg-violet-400/15 text-violet-300">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                                </span>
                                Academic performance
                            </span>
                            <span class="text-xs font-bold text-emerald-300">+12.8%</span>
                        </div>
                    </div>
                </div>

                {{-- Dashboard illustration --}}
                <div class="auth-illustration relative mt-10 hidden flex-1 items-center pb-4 lg:flex xl:mt-12">
                    <div class="relative mx-auto w-full max-w-[390px]">
                        <div class="absolute -inset-6 rounded-[2rem] bg-gradient-to-br from-blue-500/25 via-violet-500/10 to-cyan-400/10 blur-2xl" aria-hidden="true"></div>

                        <div class="relative rounded-2xl border border-white/10 bg-white/[0.07] p-4 shadow-2xl shadow-black/30 backdrop-blur-md">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="flex items-center gap-1" aria-hidden="true">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400/80"></span>
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-300/80"></span>
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400/80"></span>
                                    </span>
                                    <span class="text-[11px] font-semibold text-white/80">School overview</span>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-md bg-emerald-400/15 px-2 py-0.5 text-[9px] font-bold uppercase tracking-[0.12em] text-emerald-300">
                                    <span class="h-1 w-1 rounded-full bg-emerald-300"></span> Live
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="rounded-lg border border-white/10 bg-[#0B1528]/70 p-2.5">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.1em] text-slate-400">Students</p>
                                    <p class="mt-1 text-sm font-bold text-white">2,480</p>
                                    <div class="mt-2 h-1 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-blue-400 to-cyan-300"></div>
                                    </div>
                                </div>
                                <div class="rounded-lg border border-white/10 bg-[#0B1528]/70 p-2.5">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.1em] text-slate-400">Attendance</p>
                                    <p class="mt-1 text-sm font-bold text-white">96.4%</p>
                                    <div class="mt-2 h-1 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-[96%] rounded-full bg-gradient-to-r from-emerald-400 to-teal-300"></div>
                                    </div>
                                </div>
                                <div class="rounded-lg border border-white/10 bg-[#0B1528]/70 p-2.5">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.1em] text-slate-400">Fees</p>
                                    <p class="mt-1 text-sm font-bold text-white">92%</p>
                                    <div class="mt-2 h-1 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-[92%] rounded-full bg-gradient-to-r from-violet-400 to-fuchsia-300"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 rounded-xl border border-white/10 bg-[#0B1528]/70 p-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-semibold text-slate-300">Academic performance</span>
                                    <span class="text-[10px] font-bold text-emerald-300">+12.8%</span>
                                </div>
                                <div class="mt-3 flex h-14 items-end gap-1.5" aria-hidden="true">
                                    <div class="h-[38%] flex-1 rounded-t bg-blue-400/40"></div>
                                    <div class="h-[54%] flex-1 rounded-t bg-blue-400/50"></div>
                                    <div class="h-[46%] flex-1 rounded-t bg-blue-400/60"></div>
                                    <div class="h-[70%] flex-1 rounded-t bg-gradient-to-t from-blue-500 to-violet-400"></div>
                                    <div class="h-[58%] flex-1 rounded-t bg-blue-400/60"></div>
                                    <div class="h-[82%] flex-1 rounded-t bg-gradient-to-t from-blue-500 to-violet-400"></div>
                                    <div class="h-[94%] flex-1 rounded-t bg-gradient-to-t from-blue-400 to-cyan-300"></div>
                                </div>
                                <div class="mt-2 flex justify-between text-[8px] uppercase tracking-[0.12em] text-slate-500">
                                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                                </div>
                            </div>
                        </div>

                        {{-- Floating cards --}}
                        <div class="auth-float absolute -right-3 -top-6 w-[134px] rounded-xl border border-white/60 bg-white p-3 shadow-xl shadow-black/25">
                            <div class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                </span>
                                <div class="leading-tight">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.08em] text-slate-400">Attendance</p>
                                    <p class="text-sm font-bold text-slate-900">96.4%</p>
                                </div>
                            </div>
                            <div class="mt-2 h-1 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full w-[96%] rounded-full bg-gradient-to-r from-emerald-400 to-teal-400"></div>
                            </div>
                        </div>

                        <div class="auth-float auth-float-delayed absolute -left-4 top-[44%] w-[142px] rounded-xl border border-white/60 bg-white p-3 shadow-xl shadow-black/25">
                            <div class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-blue-50 text-blue-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                </span>
                                <div class="leading-tight">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.08em] text-slate-400">Students</p>
                                    <p class="text-sm font-bold text-slate-900">2,480</p>
                                </div>
                            </div>
                            <div class="mt-2 flex -space-x-1.5" aria-hidden="true">
                                <span class="grid h-5 w-5 place-items-center rounded-full bg-blue-100 text-[8px] font-bold text-blue-700 ring-2 ring-white">AM</span>
                                <span class="grid h-5 w-5 place-items-center rounded-full bg-violet-100 text-[8px] font-bold text-violet-700 ring-2 ring-white">SK</span>
                                <span class="grid h-5 w-5 place-items-center rounded-full bg-emerald-100 text-[8px] font-bold text-emerald-700 ring-2 ring-white">JR</span>
                                <span class="grid h-5 w-5 place-items-center rounded-full bg-slate-100 text-[8px] font-bold text-slate-600 ring-2 ring-white">+9</span>
                            </div>
                        </div>

                        <div class="auth-float auth-float-slow absolute -bottom-6 right-4 w-[156px] rounded-xl border border-white/60 bg-white p-3 shadow-xl shadow-black/25">
                            <div class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-violet-50 text-violet-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                                </span>
                                <div class="leading-tight">
                                    <p class="text-[9px] font-medium uppercase tracking-[0.08em] text-slate-400">Performance</p>
                                    <p class="text-sm font-bold text-slate-900">+12.8%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between gap-4 border-t border-white/10 pt-5 text-[11px] text-slate-400">
                    <span>&copy; {{ date('Y') }} SchoolSphere</span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-1 w-1 rounded-full bg-emerald-400"></span>
                        Trusted by 500+ schools
                    </span>
                </div>
            </div>
        </aside>

        {{-- Form panel --}}
        <main id="auth-main" tabindex="-1" class="relative flex min-h-screen flex-col">
            <div class="auth-panel-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>

            {{-- Compact mobile branding --}}
            <header class="relative flex items-center justify-between gap-4 border-b border-slate-200/70 bg-white/70 px-5 py-3.5 backdrop-blur md:hidden">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="SchoolSphere home">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-md shadow-blue-600/25">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-sm font-bold tracking-tight text-slate-950">SchoolSphere</span>
                        <span class="mt-1 text-[8px] font-semibold uppercase tracking-[0.18em] text-slate-500">School operating system</span>
                    </span>
                </a>
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                    Home
                </a>
            </header>

            <div class="relative hidden justify-end px-10 pt-7 xl:px-14 md:flex">
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-white hover:text-slate-900">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                    Back to home
                </a>
            </div>

            <div class="relative flex flex-1 items-center justify-center px-4 py-8 sm:px-8 sm:py-12 lg:px-10 xl:px-16">
                <div class="w-full max-w-[440px]">
                    <div class="auth-card p-6 sm:p-9">
                        @if (session('error'))
                            <div class="mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm text-rose-800" role="alert">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                </svg>
                                <p class="leading-5">{{ session('error') }}</p>
                            </div>
                        @endif

                        @if (session('warning'))
                            <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-800" role="alert">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                </svg>
                                <p class="leading-5">{{ session('warning') }}</p>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>

                    <p class="mt-5 text-center text-[11px] leading-5 text-slate-400">
                        Secure sign-in &middot; Your data stays private and encrypted
                    </p>
                </div>
            </div>

            <footer class="relative px-5 pb-6 text-center text-[11px] text-slate-400 md:hidden">
                &copy; {{ date('Y') }} SchoolSphere &mdash; Smart School Management System
            </footer>
        </main>
    </div>
</body>
</html>

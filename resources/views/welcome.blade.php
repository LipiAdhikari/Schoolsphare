<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070d1c">
    <meta name="description" content="SchoolSphere unifies admissions, attendance, examinations, fees, timetables and communication in one role-aware platform for administrators, teachers, students and parents.">

    <title>SchoolSphere — The operating system for modern schools</title>

    <meta property="og:type" content="website">
    <meta property="og:title" content="SchoolSphere — The operating system for modern schools">
    <meta property="og:description" content="One calm, connected place for administrators, teachers, students and parents. Attendance, exams, fees, timetables and announcements — finally in sync.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ink: #070d1c;
            --ink-soft: #0b1220;
        }

        html {
            scroll-padding-top: 5.5rem;
        }

        body {
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background-color: #2563eb;
            color: #ffffff;
        }

        .site-header {
            transition: background-color .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .site-header.is-scrolled {
            background-color: rgba(255, 255, 255, .94);
            box-shadow: 0 18px 40px -28px rgba(15, 23, 42, .55);
            border-color: rgba(226, 232, 240, .9);
        }

        .skip-link {
            position: fixed;
            top: .75rem;
            left: .75rem;
            z-index: 100;
            transform: translateY(-160%);
            border-radius: .6rem;
            background: #ffffff;
            padding: .6rem 1rem;
            font-size: .875rem;
            font-weight: 600;
            color: #0f172a;
            box-shadow: 0 10px 30px -12px rgba(15, 23, 42, .5);
            transition: transform .2s ease;
        }

        .skip-link:focus {
            transform: translateY(0);
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        .hero-surface {
            background-color: var(--ink);
        }

        .hero-surface::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(58% 55% at 18% 0%, rgba(37, 99, 235, .34), transparent 68%),
                radial-gradient(48% 48% at 86% 8%, rgba(124, 58, 237, .26), transparent 68%),
                radial-gradient(40% 40% at 50% 100%, rgba(14, 116, 144, .18), transparent 70%);
        }

        .hero-grid {
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, .075) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, .075) 1px, transparent 1px);
            background-size: 56px 56px;
            -webkit-mask-image: radial-gradient(ellipse 72% 62% at 50% 0%, #000 42%, transparent 100%);
            mask-image: radial-gradient(ellipse 72% 62% at 50% 0%, #000 42%, transparent 100%);
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }

        .hero-rise {
            animation: rise .8s cubic-bezier(.22, 1, .36, 1) both;
        }

        @keyframes float-y {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        .float-slow {
            animation: float-y 7s ease-in-out infinite;
        }

        @keyframes bar-grow {
            from { transform: scaleY(.08); opacity: .45; }
            to { transform: scaleY(1); opacity: 1; }
        }

        .chart-bar {
            transform-origin: bottom;
            animation: bar-grow 1s cubic-bezier(.22, 1, .36, 1) both;
        }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition:
                opacity .7s cubic-bezier(.22, 1, .36, 1),
                transform .7s cubic-bezier(.22, 1, .36, 1);
            transition-delay: var(--reveal-delay, 0ms);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        .tab-btn[aria-selected="true"] {
            background-color: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .08), 0 4px 12px -4px rgba(15, 23, 42, .14);
        }

        .donut {
            background: conic-gradient(#60a5fa 0 84%, rgba(148, 163, 184, .18) 84% 100%);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .hero-rise, .float-slow, .chart-bar { animation: none; }
            .reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>
    <noscript><style>.reveal { opacity: 1; transform: none; }</style></noscript>
</head>
<body class="min-h-full bg-white font-sans text-slate-900 antialiased">
    <a href="#main" class="skip-link">Skip to content</a>

    <header id="site-header" class="site-header sticky top-0 z-50 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="Primary">
            <a href="{{ url('/') }}" class="group flex items-center gap-2.5" aria-label="SchoolSphere home">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-lg shadow-blue-600/25 transition-transform duration-200 group-hover:-translate-y-0.5">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-[15px] font-bold tracking-tight text-slate-950">SchoolSphere</span>
                    <span class="mt-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-500">School operating system</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                <a href="#features" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Features</a>
                <a href="#product" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Product</a>
                <a href="#roles" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">For your role</a>
                <a href="#how-it-works" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">How it works</a>
            </div>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                        Open dashboard
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-950">Sign in</a>
                @endauth
            </div>

            <button id="menu-toggle" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 md:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle navigation menu">
                <svg id="menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                <svg id="menu-icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white/95 px-4 pb-5 pt-3 backdrop-blur-xl md:hidden">
            <div class="space-y-1">
                <a href="#features" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Features</a>
                <a href="#product" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Product</a>
                <a href="#roles" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">For your role</a>
                <a href="#how-it-works" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">How it works</a>
            </div>
            <div class="mt-4 grid gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white">Open dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800">Sign in</a>
                    <p class="px-3 text-center text-[11px] leading-5 text-slate-500">Accounts are provided by your school administrator.</p>
                @endauth
            </div>
        </div>
    </header>

    <main id="main">
        <!-- Hero -->
        <section class="hero-surface relative isolate overflow-hidden pb-16 pt-14 sm:pb-24 sm:pt-20 lg:pt-24">
            <div class="hero-grid absolute inset-0 -z-10" aria-hidden="true"></div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-4xl text-center">
                    <div class="hero-rise inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3.5 py-1.5 text-[11px] font-semibold text-slate-300 shadow-sm backdrop-blur sm:text-xs">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                        </span>
                        The unified school workspace is here
                        <span class="text-slate-600" aria-hidden="true">/</span>
                        <span class="text-slate-400">Built for four roles</span>
                    </div>

                    <h1 class="hero-rise mt-7 text-balance text-4xl font-bold tracking-[-0.03em] text-white sm:text-6xl lg:text-[4.5rem] lg:leading-[1.05]" style="animation-delay: 80ms">
                        Run your whole school from
                        <span class="bg-gradient-to-r from-blue-400 via-sky-300 to-violet-300 bg-clip-text text-transparent">one calm place.</span>
                    </h1>

                    <p class="hero-rise mx-auto mt-6 max-w-2xl text-pretty text-base leading-7 text-slate-300 sm:text-lg sm:leading-8" style="animation-delay: 140ms">
                        SchoolSphere brings student records, attendance, examinations, fees, timetables and announcements into a single role-aware platform — so administrators, teachers, students and parents finally work from the same source of truth.
                    </p>

                    <div class="hero-rise mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row" style="animation-delay: 200ms">
                        @auth
                            <a href="{{ route('dashboard') }}" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#070d1c] sm:w-auto">
                                Open your dashboard
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#070d1c] sm:w-auto">
                                Sign in to your portal
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </a>
                        @endauth
                        <a href="#how-it-works" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.06] px-6 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#070d1c] sm:w-auto">
                            See how it works
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" /></svg>
                        </a>
                    </div>

                    @guest
                        <p class="hero-rise mt-4 text-xs text-slate-500" style="animation-delay: 240ms">
                            Already have an account?
                            <a href="{{ route('login') }}" class="font-semibold text-slate-300 underline decoration-slate-600 underline-offset-4 transition hover:text-white">Sign in to your portal</a>
                        </p>
                    @endguest

                    <ul class="hero-rise mt-9 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 text-[11px] font-medium text-slate-400 sm:text-xs" style="animation-delay: 280ms">
                        <li class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Role-based access
                        </li>
                        <li class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Validated records
                        </li>
                        <li class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Audit-ready activity
                        </li>
                    </ul>
                </div>

                <!-- Product preview -->
                <div class="hero-rise relative mx-auto mt-12 max-w-6xl sm:mt-16" style="animation-delay: 340ms">
                    <div class="absolute -inset-x-8 -top-10 -bottom-10 rounded-[2.5rem] bg-gradient-to-r from-blue-600/20 via-sky-500/10 to-violet-600/20 blur-3xl" aria-hidden="true"></div>

                    <p class="sr-only">Preview of the SchoolSphere administrator dashboard, showing student totals, attendance, fee collection, recent activity and upcoming examinations.</p>

                    <div class="relative rounded-2xl border border-white/10 bg-white/[0.04] p-1.5 shadow-2xl shadow-black/50 ring-1 ring-white/10 backdrop-blur-sm sm:p-2" aria-hidden="true">
                        <div class="overflow-hidden rounded-xl bg-[#0a1120]">
                            <!-- Browser chrome -->
                            <div class="flex items-center gap-3 border-b border-white/[0.06] px-3 py-2.5 sm:px-4">
                                <div class="flex shrink-0 gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-300/80"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                                </div>
                                <div class="mx-auto flex max-w-xs flex-1 items-center justify-center gap-1.5 rounded-md border border-white/[0.06] bg-white/[0.04] px-2.5 py-1 text-[9px] font-medium text-slate-400 sm:text-[10px]">
                                    <svg class="h-2.5 w-2.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                    app.schoolsphere.test/dashboard
                                </div>
                                <span class="hidden shrink-0 items-center gap-1 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2 py-0.5 text-[8px] font-semibold uppercase tracking-wider text-emerald-300 sm:inline-flex">
                                    <span class="h-1 w-1 rounded-full bg-emerald-400"></span>
                                    Demo workspace
                                </span>
                            </div>

                            <!-- App shell -->
                            <div class="grid md:grid-cols-[188px_minmax(0,1fr)]">
                                <!-- Sidebar -->
                                <aside class="hidden border-r border-white/[0.06] bg-white/[0.015] p-3 md:block">
                                    <div class="flex items-center gap-2 px-1.5 py-1">
                                        <span class="grid h-6 w-6 place-items-center rounded-md bg-gradient-to-br from-blue-500 to-violet-600 text-white">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814" /></svg>
                                        </span>
                                        <span class="text-[11px] font-semibold text-white">SchoolSphere</span>
                                    </div>

                                    <div class="mt-5 space-y-0.5">
                                        <span class="flex items-center gap-2 rounded-md bg-blue-500/10 px-2 py-1.5 text-[10px] font-medium text-blue-300 ring-1 ring-inset ring-blue-400/20">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                                            Overview
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                            Students
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                                            Academics
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                            Attendance
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                            Examinations
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                                            Fees
                                        </span>
                                        <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[10px] font-medium text-slate-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                            Timetable
                                        </span>
                                    </div>

                                    <div class="mt-6 rounded-lg border border-white/[0.06] bg-white/[0.03] p-2">
                                        <div class="flex items-center gap-2">
                                            <span class="grid h-6 w-6 place-items-center rounded-full bg-gradient-to-br from-blue-500 to-violet-500 text-[8px] font-bold text-white">AA</span>
                                            <div class="min-w-0">
                                                <p class="truncate text-[9px] font-semibold text-white">Amara Adeyemi</p>
                                                <p class="text-[8px] text-slate-500">Administrator</p>
                                            </div>
                                        </div>
                                    </div>
                                </aside>

                                <!-- Main panel -->
                                <div class="min-w-0 p-3 sm:p-4 lg:p-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-[9px] font-medium uppercase tracking-[0.14em] text-slate-500">Tuesday, 6 December</p>
                                            <p class="mt-0.5 text-sm font-semibold text-white sm:text-base">Good morning, Amara</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="hidden items-center gap-1.5 rounded-md border border-white/[0.06] bg-white/[0.03] px-2.5 py-1.5 text-[9px] text-slate-500 lg:flex">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                                                Search students, invoices…
                                            </div>
                                            <span class="grid h-7 w-7 place-items-center rounded-md border border-white/[0.06] bg-white/[0.03] text-slate-400">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-2.5">
                                            <div class="flex items-center justify-between gap-1">
                                                <p class="text-[8px] font-medium uppercase tracking-wider text-slate-500">Students</p>
                                                <span class="text-[8px] font-semibold text-emerald-400">+4.2%</span>
                                            </div>
                                            <p class="mt-1 text-base font-semibold text-white sm:text-lg">1,248</p>
                                            <p class="text-[8px] text-slate-500">Across 32 classes</p>
                                        </div>
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-2.5">
                                            <div class="flex items-center justify-between gap-1">
                                                <p class="text-[8px] font-medium uppercase tracking-wider text-slate-500">Attendance</p>
                                                <span class="text-[8px] font-semibold text-emerald-400">+1.8%</span>
                                            </div>
                                            <p class="mt-1 text-base font-semibold text-white sm:text-lg">96.4%</p>
                                            <p class="text-[8px] text-slate-500">Marked today</p>
                                        </div>
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-2.5">
                                            <div class="flex items-center justify-between gap-1">
                                                <p class="text-[8px] font-medium uppercase tracking-wider text-slate-500">Fees</p>
                                                <span class="text-[8px] font-semibold text-sky-400">84%</span>
                                            </div>
                                            <p class="mt-1 text-base font-semibold text-white sm:text-lg">$312k</p>
                                            <p class="text-[8px] text-slate-500">Collected this term</p>
                                        </div>
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-2.5">
                                            <div class="flex items-center justify-between gap-1">
                                                <p class="text-[8px] font-medium uppercase tracking-wider text-slate-500">Results</p>
                                                <span class="text-[8px] font-semibold text-violet-400">Live</span>
                                            </div>
                                            <p class="mt-1 text-base font-semibold text-white sm:text-lg">12</p>
                                            <p class="text-[8px] text-slate-500">Exams published</p>
                                        </div>
                                    </div>

                                    <div class="mt-2 grid gap-2 lg:grid-cols-3">
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-3 lg:col-span-2">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[10px] font-semibold text-white">Attendance this week</p>
                                                <span class="rounded border border-white/[0.06] bg-white/[0.03] px-1.5 py-0.5 text-[8px] text-slate-400">Term 1</span>
                                            </div>
                                            <div class="mt-3 flex h-24 items-end gap-2 sm:gap-3">
                                                <div class="flex h-full flex-1 items-end justify-center"><div class="chart-bar w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-blue-600 to-sky-400" style="height: 94%; animation-delay: 60ms"></div></div>
                                                <div class="flex h-full flex-1 items-end justify-center"><div class="chart-bar w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-blue-600 to-sky-400" style="height: 97%; animation-delay: 140ms"></div></div>
                                                <div class="flex h-full flex-1 items-end justify-center"><div class="chart-bar w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-blue-600 to-sky-400" style="height: 91%; animation-delay: 220ms"></div></div>
                                                <div class="flex h-full flex-1 items-end justify-center"><div class="chart-bar w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-blue-600 to-sky-400" style="height: 96%; animation-delay: 300ms"></div></div>
                                                <div class="flex h-full flex-1 items-end justify-center"><div class="chart-bar w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-violet-500 to-fuchsia-400" style="height: 98%; animation-delay: 380ms"></div></div>
                                            </div>
                                            <div class="mt-2 grid grid-cols-5 text-center text-[8px] font-medium text-slate-500">
                                                <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span>
                                            </div>
                                        </div>

                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[10px] font-semibold text-white">Fee collection</p>
                                                <span class="text-[8px] text-slate-500">This term</span>
                                            </div>
                                            <div class="mt-3 flex items-center gap-3">
                                                <div class="donut grid h-20 w-20 shrink-0 place-items-center rounded-full">
                                                    <div class="grid h-14 w-14 place-items-center rounded-full bg-[#0e1729] text-center">
                                                        <span class="text-sm font-semibold text-white">84%</span>
                                                    </div>
                                                </div>
                                                <div class="space-y-2 text-[8px]">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                                        <span class="text-slate-400">Collected</span>
                                                        <span class="font-semibold text-white">$312k</span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-600"></span>
                                                        <span class="text-slate-400">Outstanding</span>
                                                        <span class="font-semibold text-white">$59k</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/5">
                                                <div class="h-full w-[84%] rounded-full bg-gradient-to-r from-blue-500 to-sky-400"></div>
                                            </div>
                                            <p class="mt-1.5 text-[8px] text-slate-500">23 invoices awaiting payment</p>
                                        </div>
                                    </div>

                                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[10px] font-semibold text-white">Recent activity</p>
                                                <span class="text-[8px] text-blue-400">View all</span>
                                            </div>
                                            <div class="mt-2.5 space-y-2.5">
                                                <div class="flex items-start gap-2">
                                                    <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-500/15 text-[7px] font-bold text-blue-300">SJ</span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[9px] text-slate-300"><span class="font-semibold text-white">Sarah Jenkins</span> submitted Grade 10A attendance</p>
                                                        <p class="text-[8px] text-slate-500">8 minutes ago</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start gap-2">
                                                    <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-[7px] font-bold text-emerald-300">PM</span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[9px] text-slate-300"><span class="font-semibold text-white">Payment received</span> for INV-SEED-0002</p>
                                                        <p class="text-[8px] text-slate-500">24 minutes ago</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start gap-2">
                                                    <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-violet-500/15 text-[7px] font-bold text-violet-300">AA</span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[9px] text-slate-300"><span class="font-semibold text-white">Midterm results</span> published to students</p>
                                                        <p class="text-[8px] text-slate-500">1 hour ago</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="rounded-lg border border-white/[0.06] bg-white/[0.03] p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[10px] font-semibold text-white">Upcoming</p>
                                                <span class="text-[8px] text-slate-500">Next 7 days</span>
                                            </div>
                                            <div class="mt-2.5 space-y-2">
                                                <div class="flex items-center gap-2 rounded-md border border-white/[0.05] bg-white/[0.02] p-1.5">
                                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded bg-violet-500/10 text-center text-violet-300">
                                                        <span class="text-[7px] font-semibold uppercase leading-none">Dec</span>
                                                        <span class="text-[9px] font-bold leading-tight">12</span>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[9px] font-medium text-white">Final Term Examinations</p>
                                                        <p class="text-[8px] text-slate-500">Grade 10 · Mathematics</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-2 rounded-md border border-white/[0.05] bg-white/[0.02] p-1.5">
                                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded bg-sky-500/10 text-center text-sky-300">
                                                        <span class="text-[7px] font-semibold uppercase leading-none">Dec</span>
                                                        <span class="text-[9px] font-bold leading-tight">18</span>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[9px] font-medium text-white">Parent–Teacher Conference</p>
                                                        <p class="text-[8px] text-slate-500">All families · 09:00</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating notifications -->
                    <div class="float-slow absolute -right-4 top-28 hidden w-52 rounded-xl border border-slate-200 bg-white p-3 shadow-xl shadow-slate-950/20 lg:block xl:-right-10" style="animation-delay: -2.4s" aria-hidden="true">
                        <div class="flex items-start gap-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            </span>
                            <div>
                                <p class="text-[11px] font-semibold text-slate-900">Payment received</p>
                                <p class="mt-0.5 text-[10px] leading-4 text-slate-500">$48,000 · INV-SEED-0002</p>
                                <p class="mt-1 text-[9px] font-medium text-emerald-600">Invoice marked paid</p>
                            </div>
                        </div>
                    </div>

                    <div class="float-slow absolute -left-4 bottom-16 hidden w-56 rounded-xl border border-slate-200 bg-white p-3 shadow-xl shadow-slate-950/20 lg:block xl:-left-10" style="animation-delay: -4.2s" aria-hidden="true">
                        <div class="flex items-start gap-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </span>
                            <div>
                                <p class="text-[11px] font-semibold text-slate-900">Attendance marked</p>
                                <p class="mt-0.5 text-[10px] leading-4 text-slate-500">Grade 10A · 38 of 40 present</p>
                                <div class="mt-1.5 flex items-center gap-1">
                                    <span class="h-1 w-12 overflow-hidden rounded-full bg-slate-100"><span class="block h-full w-[95%] rounded-full bg-blue-500"></span></span>
                                    <span class="text-[9px] font-semibold text-blue-600">96.4%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Module strip -->
        <section class="border-b border-slate-200 bg-white py-10" aria-label="SchoolSphere modules">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="text-center text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Every part of the school day, connected</p>
                <div class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-6">
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        Student records
                    </div>
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        Attendance
                    </div>
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-violet-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                        Examinations
                    </div>
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                        Fees &amp; payments
                    </div>
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        Timetables
                    </div>
                    <div class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-3 text-[11px] font-semibold text-slate-600">
                        <svg class="h-4 w-4 text-fuchsia-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" /></svg>
                        Announcements
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section id="features" class="relative overflow-hidden bg-slate-50 py-20 sm:py-28">
            <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-72 w-[48rem] -translate-x-1/2 rounded-full bg-blue-100/60 blur-3xl" aria-hidden="true"></div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center reveal">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-blue-600">The platform</p>
                    <h2 class="mt-3 text-balance text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">Everything your school runs on, finally in one place.</h2>
                    <p class="mt-4 text-pretty text-base leading-7 text-slate-600">Replace disconnected registers, spreadsheets and message threads with connected workflows that stay accurate from enrolment to report card.</p>
                </div>

                <div class="mt-14 grid gap-5 lg:grid-cols-3">
                    <!-- Student records -->
                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-900/5 reveal sm:p-7 lg:col-span-2">
                        <div class="flex items-start justify-between gap-4">
                            <div class="max-w-md">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                </span>
                                <h3 class="mt-5 text-lg font-semibold tracking-tight text-slate-950">A single record for every learner</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Profiles, guardians, enrolments and academic history stay connected — no duplicate spreadsheets, no conflicting versions.</p>
                            </div>
                            <span class="hidden rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-semibold text-slate-500 sm:inline-flex">Student 360°</span>
                        </div>

                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                            <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white p-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-blue-500 to-violet-500 text-[11px] font-bold text-white">AH</span>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-900">Alexander Hayes</p>
                                        <p class="text-[10px] text-slate-500">STU-2026-0001 · Grade 10A</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[9px] font-semibold text-emerald-700">
                                    <span class="h-1 w-1 rounded-full bg-emerald-500"></span> Active
                                </span>
                            </div>
                            <div class="mt-2 grid grid-cols-3 gap-2 text-[10px]">
                                <div class="rounded-lg border border-slate-200 bg-white p-2">
                                    <p class="text-slate-400">Guardian</p>
                                    <p class="mt-0.5 truncate font-semibold text-slate-800">Daniel Hayes</p>
                                </div>
                                <div class="rounded-lg border border-slate-200 bg-white p-2">
                                    <p class="text-slate-400">Attendance</p>
                                    <p class="mt-0.5 font-semibold text-slate-800">96.4%</p>
                                </div>
                                <div class="rounded-lg border border-slate-200 bg-white p-2">
                                    <p class="text-slate-400">Fees</p>
                                    <p class="mt-0.5 font-semibold text-emerald-600">Up to date</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Attendance -->
                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-slate-900/5 reveal sm:p-7" style="--reveal-delay: 80ms">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-slate-950">Attendance in seconds</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Mark a full class, block duplicates and spot patterns before they become problems.</p>

                        <div class="mt-6 space-y-2 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2">
                                <span class="text-[11px] font-medium text-slate-700">Alexander Hayes</span>
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-semibold text-emerald-700">Present</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2">
                                <span class="text-[11px] font-medium text-slate-700">Emily Chen</span>
                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-semibold text-amber-700">Late</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2">
                                <span class="text-[11px] font-medium text-slate-700">Noah Williams</span>
                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[9px] font-semibold text-rose-700">Absent</span>
                            </div>
                        </div>
                    </article>

                    <!-- Exams -->
                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-slate-900/5 reveal sm:p-7">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-violet-50 text-violet-600 ring-1 ring-inset ring-violet-100">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-slate-950">Marks in. Grades out.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Record marks once; configurable grading scales handle grades, points and report cards.</p>

                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2">
                                <div>
                                    <p class="text-[11px] font-semibold text-slate-800">Mathematics</p>
                                    <p class="text-[9px] text-slate-500">Midterm · 100 marks</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-slate-900">88</span>
                                    <span class="grid h-6 w-6 place-items-center rounded-md bg-violet-50 text-[10px] font-bold text-violet-700 ring-1 ring-inset ring-violet-100">A</span>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2">
                                <span class="text-[10px] font-medium text-slate-500">Grading scale</span>
                                <div class="flex gap-1">
                                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[8px] font-bold text-emerald-700">A+</span>
                                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[8px] font-bold text-emerald-700">A</span>
                                    <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[8px] font-bold text-blue-700">B+</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-bold text-slate-600">C</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Fees -->
                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-slate-900/5 reveal sm:p-7 lg:col-span-2" style="--reveal-delay: 80ms">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                            <div class="max-w-md">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-inset ring-sky-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                                </span>
                                <h3 class="mt-5 text-lg font-semibold tracking-tight text-slate-950">Every invoice accounted for</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Raise invoices, record full or partial payments, reverse mistakes and export clean collection reports.</p>
                                <div class="mt-4 flex flex-wrap gap-2 text-[10px] font-semibold">
                                    <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">Partial payments</span>
                                    <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">Receipts</span>
                                    <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-600">CSV exports</span>
                                </div>
                            </div>

                            <div class="w-full rounded-xl border border-slate-200 bg-slate-50/80 p-3 sm:max-w-xs">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[9px] uppercase tracking-wider text-slate-400">Invoice</p>
                                        <p class="text-[11px] font-semibold text-slate-800">INV-SEED-0001</p>
                                    </div>
                                    <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[9px] font-semibold text-amber-700">Partial</span>
                                </div>
                                <div class="mt-3 flex items-end justify-between">
                                    <div>
                                        <p class="text-[9px] text-slate-400">Balance due</p>
                                        <p class="text-lg font-bold tracking-tight text-slate-900">$23,000</p>
                                    </div>
                                    <p class="text-[9px] text-slate-500">of $53,000</p>
                                </div>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full w-[57%] rounded-full bg-gradient-to-r from-sky-500 to-blue-600"></div>
                                </div>
                                <div class="mt-3 flex items-center justify-between rounded-lg border border-slate-200 bg-white px-2.5 py-2">
                                    <span class="text-[9px] font-medium text-slate-600">PAY-SEED-0001</span>
                                    <span class="text-[9px] font-semibold text-emerald-600">+$30,000</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Timetable + announcements -->
                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-slate-900/5 reveal sm:p-7 lg:col-span-3">
                        <div class="grid gap-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:items-center">
                            <div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-100">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                </span>
                                <h3 class="mt-5 text-lg font-semibold tracking-tight text-slate-950">A week that runs itself</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Build clash-free timetables and publish targeted announcements, so every role sees the right information at the right time.</p>
                                <div class="mt-4 grid gap-2 sm:grid-cols-3">
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                                        <p class="text-[10px] font-semibold text-slate-800">Clash detection</p>
                                        <p class="text-[9px] text-slate-500">Teacher &amp; class</p>
                                    </div>
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                                        <p class="text-[10px] font-semibold text-slate-800">Audience targeting</p>
                                        <p class="text-[9px] text-slate-500">Role by role</p>
                                    </div>
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                                        <p class="text-[10px] font-semibold text-slate-800">Publish windows</p>
                                        <p class="text-[9px] text-slate-500">Expiry aware</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_180px]">
                                <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-2.5">
                                    <div class="grid grid-cols-5 gap-1 text-center text-[8px] font-semibold uppercase tracking-wider text-slate-400">
                                        <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span>
                                    </div>
                                    <div class="mt-1.5 space-y-1">
                                        <div class="grid grid-cols-5 gap-1">
                                            <span class="rounded bg-blue-100 px-1 py-2 text-[8px] font-semibold text-blue-700">Math</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Sci</span>
                                            <span class="rounded bg-violet-100 px-1 py-2 text-[8px] font-semibold text-violet-700">Eng</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Hist</span>
                                            <span class="rounded bg-sky-100 px-1 py-2 text-[8px] font-semibold text-sky-700">Art</span>
                                        </div>
                                        <div class="grid grid-cols-5 gap-1">
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Sci</span>
                                            <span class="rounded bg-violet-100 px-1 py-2 text-[8px] font-semibold text-violet-700">Math</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">PE</span>
                                            <span class="rounded bg-blue-100 px-1 py-2 text-[8px] font-semibold text-blue-700">Sci</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Eng</span>
                                        </div>
                                        <div class="grid grid-cols-5 gap-1">
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Eng</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Hist</span>
                                            <span class="rounded bg-blue-100 px-1 py-2 text-[8px] font-semibold text-blue-700">Math</span>
                                            <span class="rounded bg-slate-100 px-1 py-2 text-[8px] font-medium text-slate-500">Art</span>
                                            <span class="rounded bg-violet-100 px-1 py-2 text-[8px] font-semibold text-violet-700">Sci</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 bg-white p-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[10px] font-semibold text-slate-800">Notice</p>
                                        <span class="rounded-full bg-blue-50 px-1.5 py-0.5 text-[8px] font-semibold text-blue-700">All</span>
                                    </div>
                                    <p class="mt-2 text-[10px] font-semibold leading-4 text-slate-800">Parent–Teacher Conference</p>
                                    <p class="mt-1 text-[9px] leading-4 text-slate-500">Friday · Review progress with class teachers.</p>
                                    <div class="mt-2 flex items-center gap-1 text-[8px] font-medium text-emerald-600">
                                        <span class="h-1 w-1 rounded-full bg-emerald-500"></span> Published
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Product tour -->
        <section id="product" class="border-t border-slate-200 bg-white py-20 sm:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center reveal">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-blue-600">Product tour</p>
                    <h2 class="mt-3 text-balance text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">The screens your team actually lives in.</h2>
                    <p class="mt-4 text-pretty text-base leading-7 text-slate-600">Not a concept video. These are the real workflows behind SchoolSphere — from raising an invoice to publishing a report card.</p>
                </div>

                <div class="mt-10 flex justify-center reveal">
                    <div role="tablist" aria-label="Product preview by role" class="inline-flex max-w-full flex-wrap justify-center gap-1 rounded-2xl border border-slate-200 bg-slate-100/80 p-1.5">
                        <button id="tab-admin" type="button" role="tab" aria-selected="true" aria-controls="panel-admin" tabindex="0" data-tab="admin" class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:text-slate-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                            Administrator
                        </button>
                        <button id="tab-teacher" type="button" role="tab" aria-selected="false" aria-controls="panel-teacher" tabindex="-1" data-tab="teacher" class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:text-slate-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                            Teacher
                        </button>
                        <button id="tab-student" type="button" role="tab" aria-selected="false" aria-controls="panel-student" tabindex="-1" data-tab="student" class="tab-btn inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:text-slate-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            Student &amp; parent
                        </button>
                    </div>
                </div>

                <div class="mt-8 reveal">
                    <!-- Administrator invoice -->
                    <div id="panel-admin" role="tabpanel" aria-labelledby="tab-admin" tabindex="0" data-panel="admin">
                        <p class="sr-only">Preview of the SchoolSphere administrator invoice screen, showing line items, payment history, totals and the outstanding balance.</p>
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5" aria-hidden="true">
                            <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="flex items-center gap-2 text-[11px] font-medium text-slate-500">
                                    <span>Fees</span><span class="text-slate-300">/</span><span>Invoices</span><span class="text-slate-300">/</span><span class="text-slate-800">INV-SEED-0001</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Partially paid
                                    </span>
                                    <span class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[10px] font-semibold text-slate-700 shadow-sm">Download PDF</span>
                                </div>
                            </div>

                            <div class="grid gap-6 p-4 sm:p-6 lg:grid-cols-[minmax(0,1.55fr)_minmax(0,0.75fr)]">
                                <div>
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Billed to</p>
                                            <p class="mt-1 text-sm font-bold text-slate-900">Alexander Hayes</p>
                                            <p class="text-xs text-slate-500">STU-2026-0001 · Grade 10A</p>
                                            <p class="mt-1 text-xs text-slate-500">Guardian: Daniel Hayes</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-right">
                                            <p class="text-[10px] uppercase tracking-wider text-slate-400">Balance due</p>
                                            <p class="mt-0.5 text-xl font-bold tracking-tight text-rose-600">$23,000</p>
                                            <p class="text-[10px] text-slate-500">Due 15 Dec 2026</p>
                                        </div>
                                    </div>

                                    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                                        <table class="w-full text-left text-xs">
                                            <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                                                <tr>
                                                    <th class="px-3 py-2.5 font-semibold">Description</th>
                                                    <th class="px-3 py-2.5 font-semibold">Fee type</th>
                                                    <th class="px-3 py-2.5 text-right font-semibold">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">Term 1 tuition</td>
                                                    <td class="px-3 py-3 text-slate-500">TUITION</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-800">$45,000</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">Laboratory materials</td>
                                                    <td class="px-3 py-3 text-slate-500">LAB</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-800">$8,000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mt-4 flex justify-end">
                                        <div class="w-full max-w-xs space-y-2 text-xs">
                                            <div class="flex justify-between text-slate-500"><span>Subtotal</span><span class="font-medium text-slate-700">$53,000</span></div>
                                            <div class="flex justify-between text-slate-500"><span>Paid</span><span class="font-medium text-emerald-600">−$30,000</span></div>
                                            <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-bold text-slate-900"><span>Balance</span><span>$23,000</span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="rounded-xl border border-slate-200 p-3">
                                        <div class="flex items-center justify-between">
                                            <p class="text-[11px] font-semibold text-slate-800">Payments</p>
                                            <span class="text-[9px] text-slate-400">1 recorded</span>
                                        </div>
                                        <div class="mt-2.5 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] font-semibold text-slate-800">PAY-SEED-0001</span>
                                                <span class="text-[10px] font-semibold text-emerald-600">+$30,000</span>
                                            </div>
                                            <p class="mt-1 text-[9px] text-slate-500">Bank transfer · 02 Dec 2026</p>
                                            <span class="mt-1.5 inline-flex rounded bg-emerald-50 px-1.5 py-0.5 text-[8px] font-semibold text-emerald-700">Cleared</span>
                                        </div>
                                        <div class="mt-2 flex items-center justify-between rounded-lg border border-dashed border-slate-200 px-2.5 py-2 text-[10px] font-semibold text-blue-600">
                                            Record a payment <span>+</span>
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                        <p class="text-[11px] font-semibold text-slate-800">Invoice health</p>
                                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200">
                                            <div class="h-full w-[57%] rounded-full bg-gradient-to-r from-sky-500 to-blue-600"></div>
                                        </div>
                                        <div class="mt-1.5 flex justify-between text-[9px] text-slate-500"><span>57% collected</span><span>43% outstanding</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Teacher mark entry -->
                    <div id="panel-teacher" role="tabpanel" aria-labelledby="tab-teacher" tabindex="0" data-panel="teacher" hidden>
                        <p class="sr-only">Preview of the SchoolSphere teacher mark entry screen, showing students, marks out of one hundred and automatically calculated grades.</p>
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5" aria-hidden="true">
                            <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="flex items-center gap-2 text-[11px] font-medium text-slate-500">
                                    <span>Examinations</span><span class="text-slate-300">/</span><span>Midterm 2026</span><span class="text-slate-300">/</span><span class="text-slate-800">Mathematics</span>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Mark entry open
                                </span>
                            </div>

                            <div class="p-4 sm:p-6">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-base font-bold text-slate-900">Midterm · Mathematics</p>
                                        <p class="mt-0.5 text-xs text-slate-500">Grade 10A · Section A · 4 students</p>
                                    </div>
                                    <div class="flex gap-2 text-[10px]">
                                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-slate-600">Max <strong class="text-slate-900">100</strong></span>
                                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-slate-600">Pass <strong class="text-slate-900">40</strong></span>
                                    </div>
                                </div>

                                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                                            <tr>
                                                <th class="px-3 py-2.5 font-semibold">Student</th>
                                                <th class="hidden px-3 py-2.5 font-semibold sm:table-cell">Admission no.</th>
                                                <th class="px-3 py-2.5 font-semibold">Marks</th>
                                                <th class="px-3 py-2.5 font-semibold">Grade</th>
                                                <th class="hidden px-3 py-2.5 font-semibold sm:table-cell">Points</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <tr>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <span class="grid h-7 w-7 place-items-center rounded-full bg-blue-100 text-[8px] font-bold text-blue-700">AH</span>
                                                        <div><p class="text-[11px] font-semibold text-slate-800">Alexander Hayes</p><p class="text-[9px] text-slate-400 sm:hidden">STU-2026-0001</p></div>
                                                    </div>
                                                </td>
                                                <td class="hidden px-3 py-3 font-mono text-[10px] text-slate-500 sm:table-cell">STU-2026-0001</td>
                                                <td class="px-3 py-3"><span class="inline-flex h-8 w-14 items-center justify-center rounded-lg border border-blue-300 bg-blue-50 text-[11px] font-bold text-blue-700 ring-2 ring-blue-100">88</span></td>
                                                <td class="px-3 py-3"><span class="rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">A</span></td>
                                                <td class="hidden px-3 py-3 font-semibold text-slate-700 sm:table-cell">3.60</td>
                                            </tr>
                                            <tr>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <span class="grid h-7 w-7 place-items-center rounded-full bg-violet-100 text-[8px] font-bold text-violet-700">EC</span>
                                                        <div><p class="text-[11px] font-semibold text-slate-800">Emily Chen</p><p class="text-[9px] text-slate-400 sm:hidden">STU-2026-0002</p></div>
                                                    </div>
                                                </td>
                                                <td class="hidden px-3 py-3 font-mono text-[10px] text-slate-500 sm:table-cell">STU-2026-0002</td>
                                                <td class="px-3 py-3"><span class="inline-flex h-8 w-14 items-center justify-center rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-700">92</span></td>
                                                <td class="px-3 py-3"><span class="rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">A+</span></td>
                                                <td class="hidden px-3 py-3 font-semibold text-slate-700 sm:table-cell">4.00</td>
                                            </tr>
                                            <tr>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <span class="grid h-7 w-7 place-items-center rounded-full bg-sky-100 text-[8px] font-bold text-sky-700">NW</span>
                                                        <div><p class="text-[11px] font-semibold text-slate-800">Noah Williams</p><p class="text-[9px] text-slate-400 sm:hidden">STU-2026-0003</p></div>
                                                    </div>
                                                </td>
                                                <td class="hidden px-3 py-3 font-mono text-[10px] text-slate-500 sm:table-cell">STU-2026-0003</td>
                                                <td class="px-3 py-3"><span class="inline-flex h-8 w-14 items-center justify-center rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-700">76</span></td>
                                                <td class="px-3 py-3"><span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-bold text-blue-700">B+</span></td>
                                                <td class="hidden px-3 py-3 font-semibold text-slate-700 sm:table-cell">3.20</td>
                                            </tr>
                                            <tr>
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <span class="grid h-7 w-7 place-items-center rounded-full bg-amber-100 text-[8px] font-bold text-amber-700">ST</span>
                                                        <div><p class="text-[11px] font-semibold text-slate-800">Sofia Turner</p><p class="text-[9px] text-slate-400 sm:hidden">STU-2026-0004</p></div>
                                                    </div>
                                                </td>
                                                <td class="hidden px-3 py-3 font-mono text-[10px] text-slate-500 sm:table-cell">STU-2026-0004</td>
                                                <td class="px-3 py-3"><span class="inline-flex h-8 w-14 items-center justify-center rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-700">64</span></td>
                                                <td class="px-3 py-3"><span class="rounded-md bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-600">B</span></td>
                                                <td class="hidden px-3 py-3 font-semibold text-slate-700 sm:table-cell">2.80</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="flex items-center gap-1.5 text-[10px] text-slate-500">
                                        <svg class="h-3.5 w-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                        Grades and points calculate automatically from your grading scale.
                                    </p>
                                    <span class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-[11px] font-semibold text-white shadow-sm">Save marks</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Student / parent report card -->
                    <div id="panel-student" role="tabpanel" aria-labelledby="tab-student" tabindex="0" data-panel="student" hidden>
                        <p class="sr-only">Preview of the SchoolSphere student report card, showing subject marks, grades, grade points and an overall performance summary.</p>
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5" aria-hidden="true">
                            <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="flex items-center gap-2 text-[11px] font-medium text-slate-500">
                                    <span>My results</span><span class="text-slate-300">/</span><span class="text-slate-800">Midterm Examinations 2026</span>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Published
                                </span>
                            </div>

                            <div class="p-4 sm:p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-blue-500 to-violet-500 text-sm font-bold text-white shadow-lg shadow-blue-500/20">AH</span>
                                        <div>
                                            <p class="text-base font-bold text-slate-900">Alexander Hayes</p>
                                            <p class="text-xs text-slate-500">STU-2026-0001 · Grade 10A · Term 1, 2026–27</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 shadow-sm">
                                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                        Download report card
                                    </span>
                                </div>

                                <div class="mt-5 grid gap-4 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,0.6fr)]">
                                    <div class="overflow-hidden rounded-xl border border-slate-200">
                                        <table class="w-full text-left text-xs">
                                            <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                                                <tr>
                                                    <th class="px-3 py-2.5 font-semibold">Subject</th>
                                                    <th class="px-3 py-2.5 text-right font-semibold">Marks</th>
                                                    <th class="px-3 py-2.5 text-center font-semibold">Grade</th>
                                                    <th class="hidden px-3 py-2.5 text-right font-semibold sm:table-cell">Points</th>
                                                    <th class="hidden px-3 py-2.5 font-semibold md:table-cell">Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">Mathematics</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-900">88 / 100</td>
                                                    <td class="px-3 py-3 text-center"><span class="rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">A</span></td>
                                                    <td class="hidden px-3 py-3 text-right font-semibold text-slate-700 sm:table-cell">3.60</td>
                                                    <td class="hidden px-3 py-3 text-slate-500 md:table-cell">Excellent</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">Science</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-900">92 / 100</td>
                                                    <td class="px-3 py-3 text-center"><span class="rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">A+</span></td>
                                                    <td class="hidden px-3 py-3 text-right font-semibold text-slate-700 sm:table-cell">4.00</td>
                                                    <td class="hidden px-3 py-3 text-slate-500 md:table-cell">Outstanding</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">English</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-900">84 / 100</td>
                                                    <td class="px-3 py-3 text-center"><span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-bold text-blue-700">A</span></td>
                                                    <td class="hidden px-3 py-3 text-right font-semibold text-slate-700 sm:table-cell">3.60</td>
                                                    <td class="hidden px-3 py-3 text-slate-500 md:table-cell">Excellent</td>
                                                </tr>
                                                <tr>
                                                    <td class="px-3 py-3 font-medium text-slate-800">History</td>
                                                    <td class="px-3 py-3 text-right font-semibold text-slate-900">79 / 100</td>
                                                    <td class="px-3 py-3 text-center"><span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-bold text-blue-700">B+</span></td>
                                                    <td class="hidden px-3 py-3 text-right font-semibold text-slate-700 sm:table-cell">3.20</td>
                                                    <td class="hidden px-3 py-3 text-slate-500 md:table-cell">Very good</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                                            <p class="text-[9px] uppercase tracking-wider text-slate-400">Overall average</p>
                                            <p class="mt-1 text-3xl font-bold tracking-tight text-slate-900">85.8<span class="text-sm text-slate-400">%</span></p>
                                            <span class="mt-1.5 inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">Grade A</span>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 p-3">
                                            <div class="flex items-center justify-between text-[10px] text-slate-500"><span>Attendance</span><span class="font-semibold text-slate-800">96.4%</span></div>
                                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-[96%] rounded-full bg-emerald-500"></div></div>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 p-3">
                                            <div class="flex items-center justify-between text-[10px] text-slate-500"><span>Fees</span><span class="font-semibold text-amber-600">$23,000 due</span></div>
                                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-[57%] rounded-full bg-amber-400"></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-[11px] text-slate-500 reveal">Previews reflect real SchoolSphere modules and workflows.</p>
            </div>
        </section>

        <!-- Roles -->
        <section id="roles" class="relative overflow-hidden bg-[#070d1c] py-20 sm:py-28">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_50%_at_50%_0%,rgba(37,99,235,.2),transparent_70%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 right-0 h-72 w-72 rounded-full bg-violet-600/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center reveal">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-blue-400">One platform, four perspectives</p>
                    <h2 class="mt-3 text-balance text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">Built around the people who keep a school moving.</h2>
                    <p class="mt-4 text-pretty text-base leading-7 text-slate-400">Everyone works from the same data — but only sees the tools, records and actions their role needs.</p>
                </div>

                <div class="mt-12 grid gap-4 sm:grid-cols-2">
                    <!-- Administrator -->
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-6 transition duration-300 hover:-translate-y-1 hover:border-blue-400/30 hover:bg-white/[0.07] reveal sm:p-7">
                        <div class="flex items-center justify-between">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-500/15 text-blue-300 ring-1 ring-inset ring-blue-400/20">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.18em] text-blue-300/70">Administrator</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-white">See the whole school, not scattered reports.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Run enrolment, staffing, academics and finance from one operational view.</p>
                        <ul class="mt-4 space-y-2 text-xs leading-5 text-slate-300">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Manage students, teachers, guardians and enrolments.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Control academic years, classes, sections and subjects.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Track fee collection, audit activity and export reports.</li>
                        </ul>
                        <div class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[10px] font-medium text-slate-400">
                            <span class="h-1 w-1 rounded-full bg-blue-400"></span> Full operational control
                        </div>
                    </article>

                    <!-- Teacher -->
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-400/30 hover:bg-white/[0.07] reveal sm:p-7" style="--reveal-delay: 80ms">
                        <div class="flex items-center justify-between">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-violet-500/15 text-violet-300 ring-1 ring-inset ring-violet-400/20">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.18em] text-violet-300/70">Teacher</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-white">Spend less time on admin, more on teaching.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">A focused classroom workspace that removes repetitive paperwork.</p>
                        <ul class="mt-4 space-y-2 text-xs leading-5 text-slate-300">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Take class attendance in seconds.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Enter marks with automatic grade calculation.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>See your weekly timetable and staff notices.</li>
                        </ul>
                        <div class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[10px] font-medium text-slate-400">
                            <span class="h-1 w-1 rounded-full bg-violet-400"></span> Classroom-first tools
                        </div>
                    </article>

                    <!-- Student -->
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-6 transition duration-300 hover:-translate-y-1 hover:border-sky-400/30 hover:bg-white/[0.07] reveal sm:p-7" style="--reveal-delay: 120ms">
                        <div class="flex items-center justify-between">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-500/15 text-sky-300 ring-1 ring-inset ring-sky-400/20">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.18em] text-sky-300/70">Student</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-white">Know exactly where you stand.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Results, fees and the week ahead — without chasing anyone for answers.</p>
                        <ul class="mt-4 space-y-2 text-xs leading-5 text-slate-300">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>View published results and download report cards.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Check fee balances and payment receipts.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Keep up with your weekly timetable and notices.</li>
                        </ul>
                        <div class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[10px] font-medium text-slate-400">
                            <span class="h-1 w-1 rounded-full bg-sky-400"></span> Clear, personal progress
                        </div>
                    </article>

                    <!-- Parent -->
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-400/30 hover:bg-white/[0.07] reveal sm:p-7" style="--reveal-delay: 160ms">
                        <div class="flex items-center justify-between">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500/15 text-emerald-300 ring-1 ring-inset ring-emerald-400/20">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-[0.18em] text-emerald-300/70">Parent / Guardian</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold tracking-tight text-white">Stay close to your child's school day.</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">One calm place to follow progress, fees and school communication.</p>
                        <ul class="mt-4 space-y-2 text-xs leading-5 text-slate-300">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>See results for every linked child.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Review fee status and payment receipts.</li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Follow timetables and school announcements.</li>
                        </ul>
                        <div class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[10px] font-medium text-slate-400">
                            <span class="h-1 w-1 rounded-full bg-emerald-400"></span> Reassuring visibility
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section id="how-it-works" class="bg-white py-20 sm:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:items-start">
                    <div class="lg:sticky lg:top-28 reveal">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-blue-600">How it works</p>
                        <h2 class="mt-3 text-balance text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">From first enrolment to final report card.</h2>
                        <p class="mt-4 max-w-md text-pretty text-base leading-7 text-slate-600">SchoolSphere follows the natural rhythm of a school year. Set the structure once, then let every module build on the same reliable data.</p>
                        <a href="#product" class="group mt-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                            Explore the product tour
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                        <div class="mt-8 hidden rounded-2xl border border-slate-200 bg-slate-50 p-4 lg:block">
                            <div class="flex items-center gap-2">
                                <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-blue-600 shadow-sm ring-1 ring-slate-200">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-900">One connected data model</p>
                                    <p class="text-[10px] text-slate-500">A change in one module is reflected everywhere it matters.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ol class="relative space-y-4">
                        <div class="absolute bottom-8 left-[27px] top-8 hidden w-px bg-gradient-to-b from-blue-200 via-violet-200 to-transparent sm:block" aria-hidden="true"></div>

                        <li class="relative reveal">
                            <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:border-blue-200 hover:shadow-md sm:p-6">
                                <span class="relative z-10 grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-blue-50 text-sm font-bold text-blue-700 ring-1 ring-inset ring-blue-100">01</span>
                                <div class="pt-0.5">
                                    <h3 class="text-base font-semibold tracking-tight text-slate-950">Set up your academic year</h3>
                                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Define the year, classes, sections and subjects once. Every enrolment, timetable and exam inherits that structure automatically.</p>
                                </div>
                            </div>
                        </li>

                        <li class="relative reveal" style="--reveal-delay: 80ms">
                            <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:border-violet-200 hover:shadow-md sm:p-6">
                                <span class="relative z-10 grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-violet-50 text-sm font-bold text-violet-700 ring-1 ring-inset ring-violet-100">02</span>
                                <div class="pt-0.5">
                                    <h3 class="text-base font-semibold tracking-tight text-slate-950">Bring your people in</h3>
                                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Create student, teacher and guardian profiles, then connect them with secure, role-aware portal accounts.</p>
                                </div>
                            </div>
                        </li>

                        <li class="relative reveal" style="--reveal-delay: 120ms">
                            <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:border-sky-200 hover:shadow-md sm:p-6">
                                <span class="relative z-10 grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-sky-50 text-sm font-bold text-sky-700 ring-1 ring-inset ring-sky-100">03</span>
                                <div class="pt-0.5">
                                    <h3 class="text-base font-semibold tracking-tight text-slate-950">Run the school day</h3>
                                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Mark attendance, assign lessons, record exam marks and raise fee invoices from one connected workspace.</p>
                                </div>
                            </div>
                        </li>

                        <li class="relative reveal" style="--reveal-delay: 160ms">
                            <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:border-emerald-200 hover:shadow-md sm:p-6">
                                <span class="relative z-10 grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-sm font-bold text-emerald-700 ring-1 ring-inset ring-emerald-100">04</span>
                                <div class="pt-0.5">
                                    <h3 class="text-base font-semibold tracking-tight text-slate-950">Keep everyone in sync</h3>
                                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Publish results, report cards and targeted notices. Each role sees a focused view of exactly what they need.</p>
                                </div>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Trust strip -->
        <section class="border-y border-slate-200 bg-slate-50 py-14" aria-label="Platform foundations">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="reveal">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white text-blue-600 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-950">Role-aware by design</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Every request is checked against the signed-in user's role and account status.</p>
                    </div>
                    <div class="reveal" style="--reveal-delay: 60ms">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white text-violet-600 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-950">Validated at every step</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Server-side validation and unique constraints stop bad data before it is saved.</p>
                    </div>
                    <div class="reveal" style="--reveal-delay: 120ms">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white text-sky-600 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75" /></svg>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-950">Relational integrity</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Foreign keys keep students, classes, invoices and results connected correctly.</p>
                    </div>
                    <div class="reveal" style="--reveal-delay: 180ms">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white text-emerald-600 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-slate-950">Auditable activity</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Important changes are recorded, so there is always a clear trail behind the data.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section class="relative overflow-hidden bg-[#070d1c] py-20 sm:py-28">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(55%_60%_at_50%_0%,rgba(37,99,235,.28),transparent_70%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-violet-600/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <div class="reveal">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                        Start the next school day differently
                    </span>
                    <h2 class="mt-6 text-balance text-3xl font-bold tracking-tight text-white sm:text-5xl">Give every role a clearer school day.</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-pretty text-base leading-7 text-slate-400 sm:text-lg">One connected platform for records, attendance, exams, fees, timetables and communication. No spreadsheets. No conflicting versions. No guessing.</p>

                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-semibold text-slate-950 shadow-xl shadow-black/20 transition hover:-translate-y-0.5 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#070d1c] sm:w-auto">
                                Open your dashboard
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.06] px-6 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#070d1c] sm:w-auto">
                                Sign in to the portal
                            </a>
                        @endauth
                    </div>

                    <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[11px] font-medium text-slate-500">
                        <span class="flex items-center gap-2"><span class="h-1 w-1 rounded-full bg-blue-400"></span> Four role-aware workspaces</span>
                        <span class="flex items-center gap-2"><span class="h-1 w-1 rounded-full bg-violet-400"></span> Nine connected modules</span>
                        <span class="flex items-center gap-2"><span class="h-1 w-1 rounded-full bg-emerald-400"></span> One source of truth</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[1.4fr_repeat(3,1fr)]">
                <div>
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="SchoolSphere home">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-lg shadow-blue-600/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-[15px] font-bold tracking-tight text-slate-950">SchoolSphere</span>
                            <span class="mt-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-500">School operating system</span>
                        </span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-slate-500">A connected, role-aware school management platform for the people who keep learning moving.</p>
                    <a href="mailto:hello@schoolsphere.test" class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-slate-700 transition hover:text-blue-600">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                        hello@schoolsphere.test
                    </a>
                </div>

                <div>
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Product</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li><a href="#features" class="transition hover:text-blue-600">Features</a></li>
                        <li><a href="#product" class="transition hover:text-blue-600">Product tour</a></li>
                        <li><a href="#roles" class="transition hover:text-blue-600">For your role</a></li>
                        <li><a href="#how-it-works" class="transition hover:text-blue-600">How it works</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Modules</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li><a href="#features" class="transition hover:text-blue-600">Student records</a></li>
                        <li><a href="#features" class="transition hover:text-blue-600">Attendance</a></li>
                        <li><a href="#features" class="transition hover:text-blue-600">Examinations &amp; results</a></li>
                        <li><a href="#features" class="transition hover:text-blue-600">Fees &amp; payments</a></li>
                        <li><a href="#features" class="transition hover:text-blue-600">Timetables &amp; notices</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Access</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('login') }}" class="transition hover:text-blue-600">Sign in</a></li>
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">Dashboard</a></li>
                        <li><a href="#demo" class="transition hover:text-blue-600">Demo access</a></li>
                    </ul>
                </div>
            </div>

            <div id="demo" class="mt-12 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 rounded-lg px-1 py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 [&::-webkit-details-marker]:hidden">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Demo access</p>
                            <p class="mt-0.5 text-xs text-slate-500">Explore the administrator, teacher, student and parent experiences with seeded accounts.</p>
                        </div>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-slate-200 text-slate-500 transition group-open:rotate-180">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </span>
                    </summary>
                    <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-xl border border-blue-100 bg-blue-50/60 p-3">
                            <p class="text-[9px] font-semibold uppercase tracking-wider text-blue-600">Administrator</p>
                            <p class="mt-1 break-all font-mono text-[11px] font-medium text-slate-800">admin@schoolsphere.test</p>
                        </div>
                        <div class="rounded-xl border border-violet-100 bg-violet-50/60 p-3">
                            <p class="text-[9px] font-semibold uppercase tracking-wider text-violet-600">Teacher</p>
                            <p class="mt-1 break-all font-mono text-[11px] font-medium text-slate-800">teacher@schoolsphere.test</p>
                        </div>
                        <div class="rounded-xl border border-sky-100 bg-sky-50/60 p-3">
                            <p class="text-[9px] font-semibold uppercase tracking-wider text-sky-600">Student</p>
                            <p class="mt-1 break-all font-mono text-[11px] font-medium text-slate-800">student@schoolsphere.test</p>
                        </div>
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-3">
                            <p class="text-[9px] font-semibold uppercase tracking-wider text-emerald-600">Parent / Guardian</p>
                            <p class="mt-1 break-all font-mono text-[11px] font-medium text-slate-800">parent@schoolsphere.test</p>
                        </div>
                    </div>
                    <p class="mt-3 text-[10px] text-slate-500">All demo accounts use the password <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono font-semibold text-slate-700">password</span>. Demo data is for local exploration only.</p>
                </details>
            </div>

            <div class="mt-10 flex flex-col gap-3 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} SchoolSphere. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <span>Built with Laravel, Blade, Tailwind CSS &amp; Vite</span>
                    <a href="#main" class="inline-flex items-center gap-1 font-medium text-slate-600 transition hover:text-blue-600">
                        Back to top
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            'use strict';

            var header = document.getElementById('site-header');

            function updateHeader() {
                if (!header) return;
                header.classList.toggle('is-scrolled', window.scrollY > 12);
            }

            updateHeader();
            window.addEventListener('scroll', updateHeader, { passive: true });

            var menuToggle = document.getElementById('menu-toggle');
            var mobileMenu = document.getElementById('mobile-menu');
            var iconOpen = document.getElementById('menu-icon-open');
            var iconClose = document.getElementById('menu-icon-close');

            function setMenu(open) {
                if (!menuToggle || !mobileMenu) return;

                mobileMenu.classList.toggle('hidden', !open);
                menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');

                if (iconOpen) iconOpen.classList.toggle('hidden', open);
                if (iconClose) iconClose.classList.toggle('hidden', !open);
            }

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function () {
                    setMenu(mobileMenu.classList.contains('hidden'));
                });

                mobileMenu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        setMenu(false);
                    });
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') setMenu(false);
                });

                window.addEventListener('resize', function () {
                    if (window.innerWidth >= 768) setMenu(false);
                });
            }

            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-tab]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('[data-panel]'));

            function activateTab(name, moveFocus) {
                tabs.forEach(function (tab) {
                    var selected = tab.getAttribute('data-tab') === name;
                    tab.setAttribute('aria-selected', selected ? 'true' : 'false');
                    tab.setAttribute('tabindex', selected ? '0' : '-1');

                    if (selected && moveFocus) tab.focus();
                });

                panels.forEach(function (panel) {
                    panel.hidden = panel.getAttribute('data-panel') !== name;
                });
            }

            tabs.forEach(function (tab, index) {
                tab.addEventListener('click', function () {
                    activateTab(tab.getAttribute('data-tab'), false);
                });

                tab.addEventListener('keydown', function (event) {
                    var next = index;

                    if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
                    else if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
                    else if (event.key === 'Home') next = 0;
                    else if (event.key === 'End') next = tabs.length - 1;
                    else return;

                    event.preventDefault();
                    activateTab(tabs[next].getAttribute('data-tab'), true);
                });
            });

            if (tabs.length) {
                activateTab(tabs[0].getAttribute('data-tab'), false);
            }

            var revealItems = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
            var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reducedMotion || !('IntersectionObserver' in window)) {
                revealItems.forEach(function (item) {
                    item.classList.add('is-visible');
                });
            } else {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

                revealItems.forEach(function (item) {
                    observer.observe(item);
                });
            }
        })();
    </script>
</body>
</html>

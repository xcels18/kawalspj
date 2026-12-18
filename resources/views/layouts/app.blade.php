<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPJ OPD') }}</title>

        @include('layouts.fonts')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- Ukuran rem dan navigasi harus siap sebelum sidebar pertama kali dirender. --}}
        <style>
            html, body.simbebas-app {
                font-family: var(--app-font) !important;
                font-feature-settings: normal;
                background-color: #f4f6f9 !important;
                color: #0f172a !important;
                font-size: 16px;
                -webkit-font-smoothing: antialiased;
            }
            /* Sidebar — Executive Midnight Slate (#0F172A) + Royal Blue Accent */
            .simbebas-sidebar {
                background: #0f172a !important;
                border-right: 1px solid rgba(255, 255, 255, 0.06) !important;
            }
            .simbebas-sidebar-brand {
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .simbebas-sidebar-logo {
                width: 38px;
                height: 38px;
                border-radius: 8px;
                background: transparent;
                box-shadow: none;
            }
            .simbebas-sidebar .nav-group-label {
                font-size: 10px !important;
                font-weight: 600 !important;
                text-transform: uppercase;
                letter-spacing: 0.08em !important;
                color: #64748b !important;
            }
            .simbebas-sidebar .nav-link {
                display: flex;
                align-items: center;
                gap: 0.7rem;
                color: #94a3b8 !important;
                border-radius: 0.5rem !important;
                font-size: 13px !important;
                font-weight: 500 !important;
                padding: 0.55rem 0.75rem !important;
                border-left: 0 !important;
                transition: background-color 150ms ease, color 150ms ease;
            }
            .simbebas-sidebar .nav-link:hover {
                background: rgba(255, 255, 255, 0.05) !important;
                color: #f8fafc !important;
            }
            .simbebas-sidebar .nav-link.nav-active {
                background: rgba(37, 99, 235, 0.16) !important;
                color: #ffffff !important;
                font-weight: 600 !important;
                box-shadow: inset 0 0 0 1px rgba(96, 165, 250, 0.24) !important;
            }
            .simbebas-sidebar .nav-link .nav-icon {
                width: 18px !important;
                height: 18px !important;
                color: #64748b;
                transition: color 150ms ease;
            }
            .simbebas-sidebar .nav-link:hover .nav-icon {
                color: #cbd5e1;
            }
            .simbebas-sidebar .nav-link.nav-active .nav-icon {
                color: #60a5fa;
            }
            .simbebas-sidebar .nav-profile-link {
                display: flex;
                align-items: center;
                gap: 0.65rem;
                padding: 0.5rem 0.65rem;
                border-radius: 0.5rem;
                transition: background-color 150ms ease;
            }
            .simbebas-sidebar .nav-profile-link:hover {
                background: rgba(255, 255, 255, 0.06);
            }

            .simbebas-sidebar { transform: translateX(-100%); }
            .simbebas-sidebar.is-open { transform: translateX(0); }
            @media (min-width: 1024px) {
                .simbebas-sidebar { transform: none; }
            }
            @media (max-width: 1023px) and (prefers-reduced-motion: no-preference) {
                .simbebas-sidebar { transition: transform 200ms ease-in-out; }
            }
        </style>
        <style media="screen">
            .simbebas-sidebar {
                background: linear-gradient(165deg, #163b65, #102944 42%, #0e223b) !important;
            }
            .simbebas-sidebar .nav-group-label { color: #a6bfdc !important; font-size: 11px !important; }
            .simbebas-sidebar .nav-link {
                color: #e0eaf6 !important;
                min-height: 42px;
                font-size: 14px !important;
                border-radius: 9px !important;
            }
            .simbebas-sidebar .nav-link .nav-icon { color: #afc8e5; }
            .simbebas-sidebar .nav-link.nav-active {
                background: #1d4ed8 !important;
                box-shadow: inset 3px 0 #93c5fd !important;
            }
            .simbebas-sidebar .nav-link.nav-active .nav-icon { color: white; }
        </style>
    </head>
    <body class="font-sans antialiased simbebas-app">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">

            <!-- Sidebar Overlay (mobile) -->
            <div
                x-show="sidebarOpen"
                x-transition:enter="transition-opacity ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="sidebarOpen = false"
                class="fixed inset-0 z-20 bg-slate-900/50 lg:hidden"
                style="display:none"
            ></div>

            <!-- Sidebar -->
            <aside
                :class="{ 'is-open': sidebarOpen }"
                class="simbebas-sidebar fixed inset-y-0 left-0 z-30 w-64 flex flex-col"
            >
                <!-- Logo -->
                <div class="simbebas-sidebar-brand flex items-center gap-3 px-4 h-16 shrink-0">
                    <div class="simbebas-sidebar-logo flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/logo-inspektorat.png') }}" alt="Logo Inspektorat Daerah" class="w-9 h-9 object-contain" />
                    </div>
                    <div class="min-w-0">
                        <span class="font-semibold text-[15px] tracking-[-0.02em] block leading-none" style="color: #f8fafc; font-family: var(--app-font);">KawalSPJ</span>
                        <p class="text-[11px] leading-none mt-1 truncate" style="color: #94a3b8;">Inspektorat Daerah</p>
                    </div>
                </div>

                <!-- Nav -->
                <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-0.5" aria-label="Navigasi Utama">
                    @php
                        $u = Auth::user();
                        $hasMasterMenu = $u->can('manage_opd') || $u->can('manage_sp2d') || $u->can('manage_review_guide');
                        $hasSpjMenu = $u->hasRole('sekretaris') || $u->canAny(['upload_spj', 'review_spj']) || $u->can('propose_billing_recommendation') || $u->can('review_billing_recommendation') || $u->can('view_aklap_display');
                        $hasReportMenu = $u->can('view_reports') && $u->can('export_reports');
                        $hasAdminMenu = $u->hasRole('admin') || $u->can('manage_users') || $u->can('compile_spj') || $u->can('view_audit_trail');
                    @endphp

                    {{-- Grup 1: Menu Utama --}}
                    <p class="nav-group-label px-3 mb-1.5">Menu Utama</p>
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="9" x="3" y="3" rx="1"/>
                            <rect width="7" height="5" x="14" y="3" rx="1"/>
                            <rect width="7" height="9" x="14" y="12" rx="1"/>
                            <rect width="7" height="5" x="3" y="16" rx="1"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    {{-- Grup 2: Master Data --}}
                    @if ($hasMasterMenu)
                    <div class="pt-4 pb-1">
                        <p class="nav-group-label px-3">Master Data</p>
                    </div>
                    @can('manage_opd')
                    <a href="{{ route('opd.index') }}"
                        class="nav-link {{ request()->routeIs('opd.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                            <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                            <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                            <path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>
                        </svg>
                        <span>OPD</span>
                    </a>
                    @endcan

                    @can('manage_sp2d')
                    <a href="{{ route('sp2d.index') }}"
                        class="nav-link {{ request()->routeIs('sp2d.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                            <path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/>
                        </svg>
                        <span>SP2D</span>
                    </a>
                    @endcan

                    @can('manage_review_guide')
                    <a href="{{ route('review-guides.index') }}"
                        class="nav-link {{ request()->routeIs('review-guides.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 3H2v15h7c1.7 0 3 1.3 3 3V7c0-2.2-1.8-4-4-4Z"/>
                            <path d="m16 12 2 2 4-4"/>
                            <path d="M22 6V3h-6c-2.2 0-4 1.8-4 4v14c0-1.7 1.3-3 3-3h7v-2.3"/>
                        </svg>
                        <span>Panduan Reviu</span>
                    </a>
                    @endcan
                    @endif

                    {{-- Grup 3: SPJ & Rekomendasi --}}
                    @if ($hasSpjMenu)
                    <div class="pt-4 pb-1">
                        <p class="nav-group-label px-3">SPJ &amp; Rekomendasi</p>
                    </div>
                    @if (auth()->user()->hasRole('sekretaris') || auth()->user()->canAny(['upload_spj', 'review_spj']))
                    <a href="{{ route('spj.upload') }}"
                        class="nav-link {{ request()->routeIs('spj.upload') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 13v8"/>
                            <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/>
                            <path d="m8 17 4-4 4 4"/>
                        </svg>
                        <span>{{ auth()->user()->hasRole('sekretaris') ? 'Lihat SPJ' : 'Upload SPJ' }}</span>
                    </a>
                    @endif

                    @if ($u->hasRole('sekretaris') || $u->can('propose_billing_recommendation') || $u->can('review_billing_recommendation'))
                    @php
                        $pendingBillingCount = $u->can('review_billing_recommendation')
                            ? \App\Models\BillingRecommendation::where('status', 'pending')->count()
                            : 0;
                    @endphp
                    <a href="{{ route('billing-recommendations.index') }}"
                        class="nav-link {{ request()->routeIs('billing-recommendations.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span class="flex-1 truncate">Rekomendasi Tagihan</span>
                        @if ($pendingBillingCount > 0)
                            <span class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold rounded-full" style="background: #fef3c7; color: #b45309;">
                                {{ $pendingBillingCount }}
                            </span>
                        @endif
                    </a>
                    @endif

                    @can('view_aklap_display')
                    <a href="{{ route('aklap.display') }}"
                        class="nav-link {{ request()->routeIs('aklap.display*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                        <span class="flex-1 truncate">Klasemen AKLAP</span>
                    </a>
                    @endcan
                    @endif

                    {{-- Grup 4: Laporan --}}
                    @if ($hasReportMenu)
                    <div class="pt-4 pb-1">
                        <p class="nav-group-label px-3">Laporan</p>
                    </div>
                    <a href="{{ route('reports.cetak') }}"
                        class="nav-link {{ request()->routeIs('reports.cetak') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/>
                            <rect x="6" y="14" width="12" height="8" rx="1"/>
                        </svg>
                        <span>Cetak Laporan</span>
                    </a>
                    <a href="{{ route('reports.rekap-capaian') }}"
                        class="nav-link {{ request()->routeIs('reports.rekap-capaian') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                            <path d="M8 18v-2"/><path d="M12 18v-4"/><path d="M16 18v-6"/>
                        </svg>
                        <span>Cetak Rekap Capaian</span>
                    </a>
                    @endif

                    {{-- Grup 5: Administrasi --}}
                    @if ($hasAdminMenu)
                    <div class="pt-4 pb-1">
                        <p class="nav-group-label px-3">Administrasi</p>
                    </div>
                    @can('manage_users')
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Kelola User</span>
                    </a>
                    @endcan

                    @can('compile_spj')
                    <a href="{{ route('spj-compile.index') }}"
                        class="nav-link {{ request()->routeIs('spj-compile.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m16 16 2 2 4-4"/>
                            <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/>
                            <path d="m7.5 4.27 9 5.15"/>
                            <polyline points="3.29 7 12 12 20.71 7"/>
                            <line x1="12" x2="12" y1="22" y2="12"/>
                        </svg>
                        <span>Compile SPJ</span>
                    </a>
                    @endcan

                    @role('admin')
                    <a href="{{ route('backup.index') }}" class="nav-link {{ request()->routeIs('backup.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/>
                        </svg>
                        <span>Backup Aplikasi</span>
                    </a>
                    <a href="{{ route('pengumuman.edit') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9h5l12-5v16L8 15H3zM8 9v6m-3 0 2 6h4l-2-6"/>
                        </svg>
                        <span>Pengumuman</span>
                    </a>
                    @endrole

                    @can('view_audit_trail')
                    <a href="{{ route('audit-trail.index') }}"
                        class="nav-link {{ request()->routeIs('audit-trail.*') ? 'nav-active' : '' }}">
                        <svg class="nav-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Audit Trail</span>
                    </a>
                    @endcan
                    @endif
                </nav>

                <!-- User profile at bottom -->
                <div class="px-3 py-3 shrink-0" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                    <a href="{{ route('profile.edit') }}" class="nav-profile-link group">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background: rgba(59, 130, 246, 0.16); border: 1px solid rgba(96, 165, 250, 0.32);">
                            <span class="text-xs font-semibold" style="color: #93c5fd;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-medium truncate" style="color: #f8fafc;">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] capitalize truncate" style="color: #94a3b8;">{{ Auth::user()->role }}</p>
                        </div>
                        <svg class="w-4 h-4 shrink-0" style="color: #64748b;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden lg:ml-64">

                <!-- Topbar -->
                <header class="simbebas-topbar h-16 flex items-center justify-between px-4 lg:px-6 shrink-0">
                    <!-- Mobile hamburger -->
                    <button aria-label="Menu utama" :aria-expanded="sidebarOpen.toString()" @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors focus:outline-none">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Page header slot -->
                    <div class="flex-1 ml-4 lg:ml-0">
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    <!-- Right actions -->
                    <div class="flex items-center gap-2 shrink-0">
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button aria-label="Menu akun {{ Auth::user()->name }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-[7px] text-sm transition-colors focus:outline-none" style="color: #24364a;">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center" style="background: #e1e9f1;">
                                        <span class="text-xs font-bold" style="color: #1e3a5f;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                    </div>
                                    <span class="hidden sm:inline text-[13px] font-medium" style="color: #24364a;">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" style="color: #738194;" fill="none" viewBox="0 0 20 20" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 8l4 4 4-4"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Akun</p>
                                    <p class="text-sm font-semibold text-slate-900 mt-0.5">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="py-1">
                                    <x-dropdown-link :href="route('profile.edit')">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Profil Saya
                                    </x-dropdown-link>
                                </div>
                                <div class="border-t border-slate-100 py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            Keluar
                                        </x-dropdown-link>
                                    </form>
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>

        </div>

        {{-- Global SIMBEBAS Design System Unification (Identik dengan halaman login) --}}
        <style>
            body.simbebas-app button,
            body.simbebas-app input,
            body.simbebas-app select,
            body.simbebas-app textarea {
                font-family: inherit;
                outline-offset: 4px;
            }
            body.simbebas-app h1,
            body.simbebas-app h2,
            body.simbebas-app h3,
            body.simbebas-app h4 {
                font-family: var(--app-font);
                letter-spacing: -0.02em;
            }

            /* Topbar SIMBEBAS */
            .simbebas-topbar {
                background: #ffffff !important;
                border-bottom: 1px solid #e4eaf0 !important;
            }
            .simbebas-topbar .page-title {
                font-size: 18px !important;
                font-weight: 600 !important;
                letter-spacing: -0.4px !important;
                line-height: 1.2 !important;
                color: #1e3a5f !important;
            }
            .simbebas-topbar p {
                font-size: 12px !important;
                color: #68788a !important;
                margin-top: 2px !important;
            }

            /* Global Unified Components */
            body.simbebas-app .card,
            body.simbebas-app .stat-card {
                background: #ffffff !important;
                border: 1px solid #e6ebf0 !important;
                border-radius: 13px !important;
                box-shadow: 0 8px 28px rgba(30, 58, 95, 0.05) !important;
            }
            body.simbebas-app .card-header {
                border-bottom: 1px solid #e6ebf0 !important;
                padding: 16px 22px !important;
            }
            body.simbebas-app .btn,
            body.simbebas-app .btn-primary,
            body.simbebas-app .btn-secondary,
            body.simbebas-app .btn-success,
            body.simbebas-app .btn-danger {
                border-radius: 7px !important;
                font-size: 12.5px !important;
                font-weight: 600 !important;
                box-shadow: none !important;
            }
            body.simbebas-app .btn-primary {
                background: #1d4ed8 !important;
                color: #ffffff !important;
            }
            body.simbebas-app .btn-primary:hover {
                background: #1e40af !important;
            }
            body.simbebas-app .btn-secondary {
                background: #ffffff !important;
                color: #334155 !important;
                border: 1px solid #cbd5e1 !important;
            }
            body.simbebas-app .btn-secondary:hover {
                background: #f8fafc !important;
                color: #0f172a !important;
            }
            body.simbebas-app .btn-success {
                background: #438268 !important;
                color: #ffffff !important;
            }
            body.simbebas-app .btn-success:hover {
                background: #366c57 !important;
            }
            body.simbebas-app .form-label {
                font-size: 12px !important;
                font-weight: 600 !important;
                color: #24364a !important;
            }
            body.simbebas-app .form-input,
            body.simbebas-app .form-select {
                background: #fcfdfd !important;
                border: 1px solid #d9e1e9 !important;
                border-radius: 7px !important;
                font-size: 13px !important;
                color: #24364a !important;
            }
            body.simbebas-app .form-input:focus,
            body.simbebas-app .form-select:focus {
                background: #ffffff !important;
                border-color: #759ccc !important;
                box-shadow: 0 0 0 3px rgba(117, 156, 204, 0.2) !important;
            }
            body.simbebas-app .table thead th {
                background: #f8fafc !important;
                color: #6f8196 !important;
                font-size: 10.5px !important;
                font-weight: 700 !important;
                letter-spacing: 1px !important;
                border-bottom: 1px solid #e2e8ee !important;
            }
            body.simbebas-app .table tbody td {
                border-bottom: 1px solid #edf1f5 !important;
                color: #24364a !important;
                font-size: 13px;
            }
            body.simbebas-app .table tbody tr:hover {
                background: #f8fafc !important;
            }
            body.simbebas-app .alert {
                border-radius: 10px !important;
            }

            /* Harmonize Page Hero Banners & KPI Cards across remaining legacy modules */
            body.simbebas-app main .dash-hero,
            body.simbebas-app main .opd-hero,
            body.simbebas-app main .sp2d-hero,
            body.simbebas-app main .usr-hero,
            body.simbebas-app main .at-hero,
            body.simbebas-app main .ctk-hero,
            body.simbebas-app main .rc-hero {
                background: #1e3a5f !important;
                border: 0 !important;
                border-bottom: 3px solid #a1bdb2 !important;
                border-radius: 13px !important;
                box-shadow: 0 16px 50px rgba(30, 58, 95, 0.08) !important;
            }
            body.simbebas-app main .dash-hero::before,
            body.simbebas-app main .opd-hero::before,
            body.simbebas-app main .sp2d-hero::before,
            body.simbebas-app main .usr-hero::before,
            body.simbebas-app main .at-hero::before,
            body.simbebas-app main .ctk-hero::before,
            body.simbebas-app main .rc-hero::before {
                background: radial-gradient(circle, rgba(161, 189, 178, 0.16) 0%, rgba(161, 189, 178, 0) 70%) !important;
            }
            body.simbebas-app main .dash-role-pill,
            body.simbebas-app main .opd-count-pill {
                background: rgba(161, 189, 178, 0.16) !important;
                border-color: rgba(161, 189, 178, 0.35) !important;
                color: #a1bdb2 !important;
            }
            body.simbebas-app main .opd-hero-icon,
            body.simbebas-app main .sp2d-hero-icon {
                background: rgba(161, 189, 178, 0.15) !important;
                border-color: rgba(161, 189, 178, 0.35) !important;
                color: #a1bdb2 !important;
            }
            body.simbebas-app main .opd-hero-cta,
            body.simbebas-app main .sp2d-hero-cta,
            body.simbebas-app main .usr-hero-cta {
                background: #438268 !important;
                color: #ffffff !important;
                border-radius: 7px !important;
                box-shadow: none !important;
            }
            body.simbebas-app main .opd-hero-cta:hover,
            body.simbebas-app main .sp2d-hero-cta:hover,
            body.simbebas-app main .usr-hero-cta:hover {
                background: #366c57 !important;
            }
            body.simbebas-app main .dash-kpi-card,
            body.simbebas-app main .sp2d-kpi-card,
            body.simbebas-app main .opdlist-kpi-card,
            body.simbebas-app main .rc-kpi-card {
                border: 1px solid #e6ebf0 !important;
                border-radius: 13px !important;
                box-shadow: 0 8px 28px rgba(30, 58, 95, 0.05) !important;
            }
        </style>

        <style media="screen">
            .simbebas-app {
                --ui-ink: #163b65;
                --ui-blue: #1d4ed8;
                --ui-line: #dce5ef;
                --ui-shadow: 0 2px 5px rgb(22 59 101 / 5%);
            }
            .simbebas-topbar {
                height: auto;
                min-height: 68px;
                padding-block: 10px;
                gap: 12px;
            }
            .simbebas-topbar > .flex-1 { min-width: 0; margin-left: 0; overflow-wrap: anywhere; }
            .simbebas-topbar :is(.page-title, .simbebas-page-title) { font-size: 22px !important; font-weight: 700 !important; }
            .simbebas-topbar p { color: #52647a !important; font-size: 13px !important; }
            .simbebas-topbar button > span {
                max-width: 16vw;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .simbebas-topbar button:hover { background-color: #eff6ff; }
            body.simbebas-app :is(.card, .stat-card, .sp2d-kpi-card, .opdlist-kpi-card, .rc-kpi-card, .usr-kpi-card) {
                border-color: var(--ui-line) !important;
                box-shadow: var(--ui-shadow) !important;
            }
            body.simbebas-app main :is(.opd-hero, .sp2d-hero, .usr-hero, .at-hero, .ctk-hero, .rc-hero) {
                background: linear-gradient(112deg, #122f52, #1d4976) !important;
                border-bottom-color: #85b5ed !important;
                box-shadow: var(--ui-shadow) !important;
            }
            body.simbebas-app :is(.btn-primary, .btn-secondary, .btn-danger, .btn-success, .sw-btn, .simbebas-btn-primary, .simbebas-btn-secondary, .simbebas-btn-sage) {
                min-height: 40px;
                border-radius: 9px !important;
                font-size: 14px !important;
                font-weight: 600;
                transition: background-color 150ms, border-color 150ms;
            }
            body.simbebas-app .btn-sm { min-height: 34px; }
            body.simbebas-app .btn-primary { background: var(--ui-blue) !important; }
            body.simbebas-app .btn-success { background: #047857 !important; }
            body.simbebas-app .btn-success:hover { background: #065f46 !important; }
            .simbebas-app :is(button, input, select, textarea, a, [tabindex]):focus-visible {
                outline: 3px solid #2563eb !important;
                outline-offset: 2px;
            }
            .simbebas-sidebar :is(a, button):focus-visible { outline-color: #bfdbfe !important; }
            .simbebas-app :disabled { cursor: not-allowed; }
            body.simbebas-app :is(.form-label, .spj-filter-label, .opdlist-filter-label, .sp2d-filter-label) {
                color: #40546d !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                letter-spacing: 0.015em;
            }
            body.simbebas-app :is(.form-input, .form-select, .spj-filter-select, .spj-search-input, .opdlist-select, .opdlist-search-input) {
                min-height: 40px;
                min-width: 0;
                font-size: 14px !important;
                border-radius: 9px !important;
            }
            .simbebas-app .table-container { max-width: 100%; overflow-x: auto; scrollbar-color: #94a3b8 #f1f5f9; }
            body.simbebas-app :is(.table, .sw-table, .simbebas-table) thead th {
                background: #eef4fa !important;
                color: #40546d !important;
                font-size: 12px !important;
                font-weight: 600 !important;
                letter-spacing: .035em !important;
            }
            .simbebas-app :is(.table, .sw-table, .simbebas-table) tbody {
                font-variant-numeric: tabular-nums;
                font-weight: 500;
            }
            body.simbebas-app :is(.table, .sw-table, .simbebas-table) tbody td { font-size: 14px; }
            .simbebas-app :is(.billing-filters, .simbebas-scope) label:not(.text-xs) {
                font-size: 13px;
                font-weight: 600;
            }
            .simbebas-app .rc-filter-label { font-size: 13px; font-weight: 600; }
            .simbebas-app :is(.rc-kpi-val, .spj-stats dd, .stat-value) { font-size: 26px; font-weight: 700; }
            .simbebas-app :is(.sw-kpi-card, .spj-stats, .rc-kpi-card) { min-width: 0; }
            body.simbebas-app .table tbody tr:is(:hover, :focus-within) { background: #eff6ff !important; }
            .simbebas-app .badge { font-size: 12px; line-height: 1.5; padding-block: 3px; }
            .simbebas-app :is(.alert-error, .alert-info, .alert-warning, .alert-success) {
                border-inline-start-width: 4px;
                overflow-wrap: anywhere;
                font-size: 14px;
            }
            .simbebas-app nav[aria-label="Pagination Navigation"] :is(a, span[aria-current]) {
                font-variant-numeric: tabular-nums;
                min-height: 36px;
            }
            @media (max-width: 639px) {
                .simbebas-topbar { padding-inline: 10px; gap: 6px; align-items: flex-start; }
                .simbebas-topbar :is(.page-title, .simbebas-page-title) { font-size: 18px !important; }
                .simbebas-topbar p { font-size: 12px !important; }
                .simbebas-topbar button { min-width: 42px; min-height: 42px; }
                .simbebas-topbar > .flex-1 > .flex, .simbebas-app .card-header { flex-wrap: wrap; gap: 8px; }
                .simbebas-app main :is(.usr-hero-inner, .sp2d-hero-inner, .opd-hero-inner, .usr-filter-bar) {
                    flex-wrap: wrap;
                    gap: 12px;
                }
                body.simbebas-app main :is(input:not([type=checkbox],[type=radio],[type=file]), select, textarea) {
                    font-size: 16px !important;
                }
                .simbebas-app .table :is(td, th) { padding-inline: 12px; }
            }
            @media (prefers-reduced-motion: reduce) {
                .simbebas-app :is(.nav-link, .sw-kpi-card, .btn-primary, .btn-secondary) {
                    transition: none;
                }
            }
        </style>

        @stack('scripts')
    </body>
</html>

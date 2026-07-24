<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Homelab Server - Network Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white antialiased">

    {{-- Background image and overlays --}}
    <div class="fixed inset-0 -z-20">
        <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('images/legion-dashboard-background.jpg') }}');"
        ></div>

        <div class="absolute inset-0 bg-slate-950/75"></div>

        <div class="absolute inset-0 bg-gradient-to-br
                    from-cyan-950/70
                    via-slate-950/80
                    to-violet-950/70">
        </div>
    </div>

    <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">

        {{-- Navigation --}}
        <header class="rounded-2xl border border-white/10 bg-slate-900/70 px-5 py-4
                       shadow-2xl shadow-black/30 backdrop-blur-xl">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <a href="/" class="group flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl
                                bg-gradient-to-br from-cyan-400 to-blue-600
                                text-xl font-black shadow-lg shadow-cyan-950/50
                                transition group-hover:scale-105">
                        L
                    </div>

                    <div>
                        <p class="text-lg font-bold tracking-tight">
                            Legion Dashboard
                        </p>

                        <p class="text-sm text-slate-400">
                            Homelab Server & Network
                        </p>
                    </div>
                </a>

                <nav class="flex flex-wrap gap-2">
                    <a
                        href="#services"
                        class="rounded-lg border border-white/10 bg-white/5 px-4 py-2
                               text-sm font-semibold text-slate-200 transition
                               hover:border-cyan-400/50 hover:bg-cyan-400/10 hover:text-cyan-200"
                    >
                        Services
                    </a>

                    <a
                        href="#server"
                        class="rounded-lg border border-white/10 bg-white/5 px-4 py-2
                               text-sm font-semibold text-slate-200 transition
                               hover:border-cyan-400/50 hover:bg-cyan-400/10 hover:text-cyan-200"
                    >
                        Server
                    </a>

                    <a
                        href="#lab"
                        class="rounded-lg border border-white/10 bg-white/5 px-4 py-2
                               text-sm font-semibold text-slate-200 transition
                               hover:border-cyan-400/50 hover:bg-cyan-400/10 hover:text-cyan-200"
                    >
                        Virtual Lab
                    </a>
                </nav>

            </div>
        </header>

        <main class="flex-1">

            {{-- Hero --}}
            <section class="py-16 text-center sm:py-24">

                <div class="mx-auto max-w-3xl">

                    <div class="mb-5 inline-flex items-center gap-2 rounded-full
                                border border-emerald-400/20 bg-emerald-400/10
                                px-4 py-2 text-sm font-medium text-emerald-300">

                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400
                                     shadow-[0_0_12px_rgba(52,211,153,0.9)]">
                        </span>

                        Legion server online
                    </div>

                    <h1 class="text-4xl font-black tracking-tight sm:text-5xl lg:text-6xl">
                        Homelab Server
                        <span class="block bg-gradient-to-r from-cyan-300 via-blue-400 to-violet-400
                                     bg-clip-text text-transparent">
                            Network Dashboard
                        </span>
                    </h1>

                    <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                        One private landing page for managing media services,
                        server administration, network infrastructure, and the
                        isolated virtual lab.
                    </p>

                </div>
            </section>

            {{-- Main service cards --}}
            <section id="services" class="scroll-mt-6">

                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-300">
                            Quick access
                        </p>

                        <h2 class="mt-2 text-2xl font-bold">
                            Network services
                        </h2>
                    </div>

                    <p class="hidden text-sm text-slate-400 sm:block">
                        Private network links
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- UniFi --}}
                    <a
                        href="https://10.10.10.1"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative overflow-hidden rounded-2xl border border-white/10
                               bg-slate-900/70 p-6 shadow-xl shadow-black/20 backdrop-blur-xl
                               transition duration-300 hover:-translate-y-1
                               hover:border-cyan-400/50 hover:bg-slate-900/90
                               hover:shadow-cyan-950/40"
                    >
                        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full
                                    bg-cyan-400/10 blur-2xl transition
                                    group-hover:bg-cyan-400/20">
                        </div>

                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl
                                            border border-cyan-400/20 bg-cyan-400/10
                                            text-2xl text-cyan-300">
                                    ◈
                                </div>

                                <span class="text-xl text-slate-500 transition
                                             group-hover:translate-x-1 group-hover:text-cyan-300">
                                    ↗
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-bold">
                                UniFi Network
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Manage the UDM, VLANs, firewall rules, clients,
                                access points, and network topology.
                            </p>

                            <p class="mt-5 font-mono text-xs text-cyan-300/80">
                                10.10.10.1
                            </p>
                        </div>
                    </a>

                    {{-- Jellyfin --}}
                    <a
                        href="http://10.10.20.222:8096"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative overflow-hidden rounded-2xl border border-white/10
                               bg-slate-900/70 p-6 shadow-xl shadow-black/20 backdrop-blur-xl
                               transition duration-300 hover:-translate-y-1
                               hover:border-violet-400/50 hover:bg-slate-900/90
                               hover:shadow-violet-950/40"
                    >
                        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full
                                    bg-violet-400/10 blur-2xl transition
                                    group-hover:bg-violet-400/20">
                        </div>

                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl
                                            border border-violet-400/20 bg-violet-400/10
                                            text-2xl text-violet-300">
                                    ▶
                                </div>

                                <span class="text-xl text-slate-500 transition
                                             group-hover:translate-x-1 group-hover:text-violet-300">
                                    ↗
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-bold">
                                Jellyfin
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Browse the media library, manage users, and
                                stream movies, television, and other content.
                            </p>

                            <p class="mt-5 font-mono text-xs text-violet-300/80">
                                10.10.20.222:8096
                            </p>
                        </div>
                    </a>

                    {{-- Cockpit --}}
                    <a
                        id="server"
                        href="https://10.10.20.222:9090"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative scroll-mt-6 overflow-hidden rounded-2xl
                               border border-white/10 bg-slate-900/70 p-6
                               shadow-xl shadow-black/20 backdrop-blur-xl
                               transition duration-300 hover:-translate-y-1
                               hover:border-amber-400/50 hover:bg-slate-900/90
                               hover:shadow-amber-950/40"
                    >
                        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full
                                    bg-amber-400/10 blur-2xl transition
                                    group-hover:bg-amber-400/20">
                        </div>

                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl
                                            border border-amber-400/20 bg-amber-400/10
                                            text-2xl text-amber-300">
                                    ⌘
                                </div>

                                <span class="text-xl text-slate-500 transition
                                             group-hover:translate-x-1 group-hover:text-amber-300">
                                    ↗
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-bold">
                                Cockpit
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                View server performance, storage, logs,
                                services, terminals, and virtual machines.
                            </p>

                            <p class="mt-5 font-mono text-xs text-amber-300/80">
                                10.10.20.222:9090
                            </p>
                        </div>
                    </a>

                    {{-- Virtual Lab --}}
                    <a
                        id="lab"
                        href="https://10.10.20.222:9090"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative scroll-mt-6 overflow-hidden rounded-2xl
                               border border-white/10 bg-slate-900/70 p-6
                               shadow-xl shadow-black/20 backdrop-blur-xl
                               transition duration-300 hover:-translate-y-1
                               hover:border-rose-400/50 hover:bg-slate-900/90
                               hover:shadow-rose-950/40"
                    >
                        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full
                                    bg-rose-400/10 blur-2xl transition
                                    group-hover:bg-rose-400/20">
                        </div>

                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl
                                            border border-rose-400/20 bg-rose-400/10
                                            text-2xl text-rose-300">
                                    ◫
                                </div>

                                <span class="text-xl text-slate-500 transition
                                             group-hover:translate-x-1 group-hover:text-rose-300">
                                    ↗
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl font-bold">
                                Virtual Lab
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">
                                Open Cockpit Machines to manage isolated KVM
                                targets and the private security lab.
                            </p>

                            <p class="mt-5 font-mono text-xs text-rose-300/80">
                                isolated-lab · 192.168.77.0/24
                            </p>
                        </div>
                    </a>

                    {{-- Future service --}}
                    <div class="relative overflow-hidden rounded-2xl border border-dashed
                                border-white/15 bg-slate-900/40 p-6 backdrop-blur-lg">
                        <div class="flex h-14 w-14 items-center justify-center rounded-xl
                                    border border-white/10 bg-white/5 text-2xl text-slate-500">
                            +
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-slate-300">
                            Add Service
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Space for Pi-hole, Grafana, Uptime Kuma,
                            Home Assistant, Git hosting, or another service.
                        </p>

                        <p class="mt-5 text-xs font-semibold uppercase tracking-widest text-slate-600">
                            Coming later
                        </p>
                    </div>

                </div>
            </section>

        </main>

        <footer class="mt-16 border-t border-white/10 py-7 text-center text-sm text-slate-500">
            <p>
                Legion Homelab Dashboard · Private infrastructure portal
            </p>
        </footer>

    </div>

</body>
</html>

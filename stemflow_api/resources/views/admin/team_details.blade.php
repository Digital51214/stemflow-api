<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | {{ $team->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1e293b; 
        }

        
        h1, h2, h3, h4, .nav-link, th, .btn-italic, .stat-value, .back-link {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        canvas { max-height: 200px !important; width: 100% !important; }
        @media (max-width: 1024px) { .sidebar-hidden { transform: translateX(-100%); } }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-sm">

    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden backdrop-blur-sm"></div>

    <aside id="sidebar" class="bg-sidebar w-64 flex-shrink-0 flex flex-col text-white fixed lg:relative z-30 h-full sidebar-hidden lg:translate-x-0 transition-transform duration-300 shadow-2xl border-r border-white/5">
        <div class="h-16 flex items-center px-8 border-b border-white/10">
            <h1 class="text-xl font-black italic tracking-tighter uppercase">StemFlow <span class="font-light opacity-50 text-xs ml-1 not-italic">Master</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto no-scrollbar">
            <p class="text-[9px] italic uppercase tracking-[3px] opacity-30 mb-4 px-4 font-black">Main Dashboard</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Global Stats</a>
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">Team Directory</a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">User Management</a>
            <a href="{{ route('admin.budget') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.budget') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Budget Audit</a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-italic w-full flex items-center px-4 py-3 text-red-300 hover:bg-red-500/10 rounded-2xl text-[11px] font-black italic uppercase tracking-widest transition">Logout System</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-4 lg:px-8 z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-gray-50 rounded-xl text-gray-500 hover:bg-gray-100 transition">☰</button>
                <a href="{{ route('admin.teams') }}" class="back-link text-[10px] italic font-black text-slate-400 hover:text-teal-600 transition uppercase tracking-widest flex items-center gap-1 group">
                    <span class="group-hover:-translate-x-1 transition-transform">←</span> Back to Directory
                </a>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-[11px] italic font-black text-slate-900 leading-none">Tahreem Kamran</p>
                    <p class="text-[9px] text-[#4DB6AC] font-bold mt-1 uppercase tracking-tighter">Administrator</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400">TK</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar bg-[#fcfcfc]">
            <div class="max-w-5xl mx-auto space-y-6">
                
                <div class="bg-teal-main p-6 lg:p-10 rounded-[40px] text-white shadow-xl relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <span class="bg-white/10 px-3 py-0.5 rounded-full text-[8px] font-black uppercase tracking-[3px]">Mission File</span>
                <span class="bg-slate-900/30 px-2 py-0.5 rounded-md text-[8px] font-black tracking-tighter italic border border-white/10">
                    {{ $members->count() }} &nbsp Live Personnel
                </span>
            </div>
            <h2 class="text-4xl italic font-black tracking-tighter leading-tight uppercase">{{ $team->name }}</h2>
            <p class="text-[10px] font-bold opacity-70 uppercase tracking-[4px] italic">Registry Batch {{ $team->year }}</p>
        </div>
        <div>
            <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn-italic bg-slate-900/40 backdrop-blur-md px-8 py-3 rounded-2xl text-[10px] uppercase tracking-widest hover:bg-slate-900 transition border border-white/10">Configure</a>
        </div>
    </div>
    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-3xl"></div>
</div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white p-6 lg:p-8 rounded-[35px] border border-slate-100 shadow-sm">
                        <div class="flex justify-between items-center mb-6 px-2">
                            <h3 class="text-[10px] italic font-black uppercase tracking-[2px] text-slate-400">Velocity Audit</h3>
                            <span class="text-[9px] italic font-black text-teal-600 bg-teal-50 px-3 py-1 rounded-full uppercase">Live Update</span>
                        </div>
                        <canvas id="velocityChart"></canvas>
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="bg-white p-6 rounded-[30px] border border-slate-100 shadow-sm flex-1">
                            <p class="text-[9px] italic font-black text-slate-400 uppercase tracking-widest mb-3">Capital Distribution</p>
                            <h3 class="text-3xl italic font-black text-slate-800 tracking-tighter">${{ number_format($team->total_budget) }}</h3>
                            <div class="mt-4 flex justify-between text-[8px] font-black uppercase opacity-60 italic tracking-[2px]">
                                <span>Spent: ${{ number_format($team->materials_spent) }}</span>
                                <span>Rem: ${{ number_format($team->total_budget - $team->materials_spent) }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full mt-2 overflow-hidden">
                                @php $percent = ($team->total_budget > 0) ? ($team->materials_spent / $team->total_budget) * 100 : 0; @endphp
                                <div class="bg-teal-main h-full rounded-full shadow-[0_0_8px_#4DB6AC]" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <div class="bg-sidebar p-6 rounded-[30px] text-white shadow-2xl flex-1 group">
                            <p class="text-[9px] italic font-black opacity-40 uppercase tracking-widest mb-2">Protocol Integrity</p>
                            <h3 class="text-4xl italic font-black tracking-tighter text-teal-300">
                                {{ number_format($phases->avg('progress_percentage') ?? 0, 0) }}%
                            </h3>
                            <div class="flex items-center gap-2 mt-4">
                                <span class="w-2 h-2 bg-teal-400 rounded-full animate-pulse shadow-[0_0_10px_#4DB6AC]"></span>
                                <span class="text-[9px] italic font-black uppercase opacity-60 tracking-widest uppercase">
                                    Active: {{ $phases->where('is_active', 1)->first()->phase_name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-[35px] border border-slate-100 p-10 shadow-sm relative overflow-hidden">
                        <h3 class="text-[10px] italic font-black uppercase tracking-[3px] text-slate-300 mb-4">Core Directive</h3>
                        <p class="text-sm leading-relaxed text-slate-600 italic font-bold tracking-tight">
                            "{{ $team->description ?? 'Primary directive: Execute chassis architecture synchronization and finalize integration of logic controllers.' }}"
                        </p>
                    </div>

                    <div class="bg-white rounded-[35px] border border-slate-100 p-8 shadow-sm">
                        <h3 class="text-[10px] italic font-black uppercase tracking-[3px] text-slate-400 mb-6 px-2">Operational Milestones</h3>
                        <div class="space-y-4">
                            @foreach($phases as $phase)
                            <div class="flex items-center justify-between p-4 {{ $phase->is_active ? 'bg-teal-50/50 border-teal-100/50' : 'border-slate-100 opacity-60' }} border rounded-[20px] group transition-all">
                                <span class="text-[12px] italic font-black text-slate-700 uppercase tracking-tight">{{ $phase->phase_name }}</span>
                                <span class="text-[9px] italic font-black {{ $phase->progress_percentage == 100 ? 'text-teal-600' : 'text-slate-400' }} uppercase tracking-widest">
                                    {{ $phase->progress_percentage == 100 ? 'Verified' : $phase->progress_percentage . '%' }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('sidebar-hidden');
            document.getElementById('overlay').classList.toggle('hidden');
        }

        Chart.defaults.font.italic = true;
        Chart.defaults.font.family = 'Plus Jakarta Sans';
        Chart.defaults.font.weight = '800';

        const ctx = document.getElementById('velocityChart').getContext('2d');
        
       
        const labels = {!! json_encode($phases->pluck('phase_name')) !!};
        const progressData = {!! json_encode($phases->pluck('progress_percentage')) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Progress (%)',
                    data: progressData,
                    backgroundColor: 'rgba(77, 182, 172, 0.8)', 
                    hoverBackgroundColor: '#4DB6AC', 
                    borderRadius: 12, 
                    borderSkipped: false,
                    barThickness: 28,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#003d33',
                        titleFont: { italic: true },
                        bodyFont: { italic: true },
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                scales: {
                    x: { 
                        grid: { display: false }, 
                        ticks: { font: { size: 10 }, color: '#94a3b8' } 
                    },
                    y: { 
                        beginAtZero: true, 
                        max: 100, 
                        grid: { color: '#f1f5f9' }, 
                        ticks: { font: { size: 10 }, color: '#94a3b8' } 
                    }
                }
            }
        });
    </script>
</body>
</html>
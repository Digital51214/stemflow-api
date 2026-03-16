<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
     
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1a1c1e; 
        }

      
        h1, h2, h3, h4, .stat-value, .nav-link, th {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        canvas { max-height: 250px !important; width: 100% !important; }
        @media (max-width: 1024px) { .sidebar-hidden { transform: translateX(-100%); } }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-sm">

    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden backdrop-blur-sm"></div>

    <aside id="sidebar" class="bg-sidebar w-64 flex-shrink-0 flex flex-col text-white fixed lg:relative z-30 h-full sidebar-hidden lg:translate-x-0 transition-transform duration-300 shadow-2xl">
        <div class="h-16 flex items-center px-8 border-b border-white/10">
            <h1 class="text-xl italic font-black tracking-tighter uppercase">StemFlow <span class="font-light opacity-50 text-xs ml-1 not-italic">Master</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto no-scrollbar">
            <p class="text-[9px] italic uppercase tracking-[3px] opacity-30 mb-4 px-4 font-black">Main Dashboard</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">
                Global Stats @if(request()->routeIs('admin.dashboard')) <span class="w-1.5 h-1.5 bg-[#4DB6AC] rounded-full shadow-[0_0_8px_#4DB6AC]"></span> @endif
            </a>
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">
                Team Directory
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">
                User Management
            </a>
            <a href="{{ route('admin.budget') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.budget') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">
                Budget Audit
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-red-300 hover:bg-red-500/10 rounded-2xl text-[11px] font-black italic uppercase tracking-widest transition">
                    Logout System
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 lg:px-8 z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-gray-50 rounded-xl text-gray-500">☰</button>
                <h2 class="text-sm italic font-black text-gray-800 uppercase tracking-tighter">Operational Dashboard</h2>
                <span class="hidden sm:inline-block bg-teal-50 text-[#004d40] text-[9px] italic font-black px-3 py-1 rounded-full border border-teal-100 uppercase">Live Index</span>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[11px] italic font-black text-gray-900 leading-none">Tahreem Kamran</p>
                    <p class="text-[9px] text-[#4DB6AC] font-bold mt-1 uppercase tracking-tighter">Administrator</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400">TK</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar">
            <div class="max-w-7xl mx-auto space-y-8">
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                    <div class="bg-white p-5 rounded-[28px] border border-gray-100 shadow-sm">
                        <p class="text-[9px] italic font-black text-gray-400 uppercase tracking-widest">Active Teams</p>
                        <p class="text-2xl italic font-black mt-2 text-[#003d33] tracking-tighter">{{ $teams->count() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-[28px] border border-gray-100 shadow-sm">
                        <p class="text-[9px] italic font-black text-gray-400 uppercase tracking-widest">Total Users</p>
                        <p class="text-2xl italic font-black mt-2 text-[#003d33] tracking-tighter">{{ $users->count() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-[28px] border border-gray-100 shadow-sm">
                        <p class="text-[9px] italic font-black text-gray-400 uppercase tracking-widest">Active Phases</p>
                        <p class="text-2xl italic font-black mt-2 text-[#003d33] tracking-tighter">{{ $activePhases }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-[28px] border border-gray-100 shadow-sm">
                        <p class="text-[9px] italic font-black text-[#4DB6AC] uppercase tracking-widest">Efficiency</p>
                        <p class="text-2xl italic font-black mt-2 text-[#4DB6AC] tracking-tighter">{{ number_format($avgProgress, 1) }}%</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white p-6 lg:p-8 rounded-[40px] border border-gray-100 shadow-sm">
                        <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400 mb-6 px-2">Efficiency Analytics</h3>
                        <canvas id="performanceChart"></canvas>
                    </div>
                    <div class="bg-white p-6 lg:p-8 rounded-[40px] border border-gray-100 shadow-sm">
                        <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400 mb-6 px-2">Phase Integrity</h3>
                        <canvas id="phaseChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-[40px] border border-gray-100 p-6 lg:p-8 shadow-sm">
                    <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400 mb-8 px-2 text-center lg:text-left">System Activity Feed</h3>
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left text-[11px]">
                            <thead class="text-gray-400 italic font-black uppercase tracking-widest border-b border-gray-50">
                                <tr>
                                    <th class="pb-4 px-2">Target Team</th>
                                    <th class="pb-4 px-2">Operational Phase</th>
                                    <th class="pb-4 px-2 text-right">Progress Status</th>
                                </tr>
                            </thead>
                            <tbody class="font-bold italic">
                                @foreach($recentPhases as $phase)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="py-5 px-2 text-gray-800 tracking-tighter">{{ $phase->team_name }}</td>
                                    <td class="py-5 px-2 text-[#4DB6AC] tracking-tighter">{{ $phase->phase_name }}</td>
                                    <td class="py-5 px-2 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <span class="text-[10px]">{{ $phase->progress_percentage }}%</span>
                                            <div class="w-16 bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                                <div class="bg-teal-main h-full transition-all duration-1000 shadow-[0_0_8px_rgba(77,182,172,0.5)]" style="width: {{ $phase->progress_percentage }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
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

        // Charts update to match italic style
        Chart.defaults.font.italic = true;
        Chart.defaults.font.family = 'Plus Jakarta Sans';

        // Performance Bar Chart
        const teamNames = {!! json_encode($teams->pluck('name')) !!};
        const teamSpent = {!! json_encode($teams->pluck('materials_spent')) !!};

        new Chart(document.getElementById('performanceChart'), {
            type: 'bar',
            data: {
                labels: teamNames,
                datasets: [{
                    data: teamSpent,
                    backgroundColor: '#4DB6AC',
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f8fafc' }, ticks: { font: { size: 9, weight: '800' } } },
                    x: { grid: { display: false }, ticks: { font: { size: 9, weight: '800' } } }
                }
            }
        });

        // Phase Integrity Doughnut Chart
        new Chart(document.getElementById('phaseChart'), {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Completed'],
                datasets: [{
                    data: [{{ $activePhases }}, {{ $inactivePhases }}],
                    backgroundColor: ['#4DB6AC', '#f1f5f9'], 
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '82%',
                plugins: { 
                    legend: { 
                        position: 'bottom', 
                        labels: { boxWidth: 8, usePointStyle: true, font: { size: 9, weight: '800' } } 
                    } 
                }
            }
        });
    </script>
</body>
</html>
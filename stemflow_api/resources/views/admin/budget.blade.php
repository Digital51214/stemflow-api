<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Budget Audit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1a1c1e; 
        }

        /* Screenshot Inspired Typography */
        h1, h2, h3, h4, .stat-value, .nav-link, th, .btn-italic {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        canvas { max-height: 240px !important; width: 100% !important; }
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Global Stats</a>
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Team Directory</a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">User Management</a>
            <a href="{{ route('admin.budget') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.budget') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">
                Budget Audit @if(request()->routeIs('admin.budget')) <span class="w-1.5 h-1.5 bg-[#4DB6AC] rounded-full shadow-[0_0_8px_#4DB6AC]"></span> @endif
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
                <h2 class="text-sm italic font-black text-gray-800 uppercase tracking-tighter">Financial Ledger</h2>
                <span class="hidden sm:inline-block bg-teal-50 text-[#004d40] text-[9px] italic font-black px-3 py-1 rounded-full border border-teal-100 uppercase">Live Audit</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[11px] italic font-black text-gray-900 leading-none">Tahreem Kamran</p>
                    <p class="text-[9px] text-[#4DB6AC] font-bold mt-1 uppercase tracking-tighter">Administrator</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400">TK</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-10 no-scrollbar bg-[#fcfcfc]">
            <div class="max-w-6xl mx-auto space-y-8">
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white p-6 lg:p-8 rounded-[40px] border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center mb-6 px-2">
                            <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400">Spending Trend</h3>
                            <span class="text-[9px] italic font-black text-teal-main uppercase tracking-tighter">Budget vs Spent</span>
                        </div>
                        <canvas id="budgetCompChart"></canvas>
                    </div>

                    <div class="bg-white p-6 lg:p-8 rounded-[40px] border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center mb-6 px-2">
                            <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400">Capital Health</h3>
                            <span class="text-[9px] italic font-black text-teal-main uppercase tracking-tighter">Liquidity Distribution</span>
                        </div>
                        <canvas id="healthChart"></canvas>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-[30px] border border-gray-100 flex flex-col justify-center text-center group hover:border-[#4DB6AC] transition duration-300">
                        <p class="text-[9px] italic font-black text-gray-400 uppercase tracking-widest mb-2">Total Materials Spent</p>
                        <p class="text-3xl italic font-black text-gray-800 tracking-tighter">${{ number_format($teams->sum('materials_spent')) }}</p>
                        <div class="mt-4 w-12 h-1 bg-teal-main mx-auto rounded-full group-hover:w-20 transition-all"></div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-[30px] border border-gray-100 flex flex-col justify-center text-center group hover:border-[#4DB6AC] transition duration-300">
                        <p class="text-[9px] italic font-black text-gray-400 uppercase tracking-widest mb-2">Total Allocated</p>
                        <p class="text-3xl italic font-black text-gray-800 tracking-tighter">${{ number_format($teams->sum('total_budget')) }}</p>
                        <div class="mt-4 w-12 h-1 bg-teal-main mx-auto rounded-full group-hover:w-20 transition-all"></div>
                    </div>

                    <div class="bg-sidebar p-6 rounded-[30px] flex flex-col justify-center text-center shadow-xl relative overflow-hidden group">
                        <p class="text-[9px] italic font-black text-white/40 uppercase tracking-widest mb-2">Remaining Liquidity</p>
                        <p class="text-3xl italic font-black text-white tracking-tighter">${{ number_format($teams->sum('total_budget') - $teams->sum('materials_spent')) }}</p>
                        <div class="mt-4 w-12 h-1 bg-white/20 mx-auto rounded-full group-hover:w-20 group-hover:bg-[#4DB6AC] transition-all"></div>
                        <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-white/5 rounded-full blur-xl"></div>
                    </div>
                </div>

                <div class="bg-white rounded-[40px] border border-gray-100 p-6 lg:p-8 shadow-sm">
                    <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400 mb-6 px-2 text-center lg:text-left">Material Procurement Logs</h3>
                    <div class="overflow-x-auto no-scrollbar text-[11px]">
                        <table class="w-full text-left">
                            <thead class="text-gray-400 italic font-black uppercase tracking-[2px] border-b border-gray-50">
                                <tr>
                                    <th class="pb-4 px-2">Team Identity</th>
                                    <th class="pb-4 px-2">Reference</th>
                                    <th class="pb-4 px-2">Efficiency</th>
                                    <th class="pb-4 px-2 text-right">Amount Audit</th>
                                </tr>
                            </thead>
                            <tbody class="italic font-bold">
                                @foreach($teams as $team)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="py-4 px-2 text-gray-800 tracking-tighter">{{ $team->name }}</td>
                                    <td class="py-4 px-2 text-gray-400 uppercase tracking-tighter text-[9px]">Batch {{ $team->year }}</td>
                                    <td class="py-4 px-2">
                                        @php $perc = ($team->total_budget > 0) ? ($team->materials_spent / $team->total_budget) * 100 : 0; @endphp
                                        <span class="{{ $perc > 90 ? 'text-red-500' : 'text-gray-500' }}">{{ number_format($perc, 1) }}% Utilized</span>
                                    </td>
                                    <td class="py-4 px-2 text-right font-black tracking-tighter {{ $team->materials_spent > $team->total_budget ? 'text-red-500' : 'text-teal-main' }}">
                                        -${{ number_format($team->materials_spent) }}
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

        // Global Chart Font Styles
        Chart.defaults.font.italic = true;
        Chart.defaults.font.family = 'Plus Jakarta Sans';
        Chart.defaults.font.weight = '800';

        const teamLabels = {!! json_encode($teams->pluck('name')) !!};
        const budgetData = {!! json_encode($teams->pluck('total_budget')) !!};
        const spentData = {!! json_encode($teams->pluck('materials_spent')) !!};

        new Chart(document.getElementById('budgetCompChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: teamLabels,
                datasets: [
                    { label: 'Budget', data: budgetData, backgroundColor: '#e2e8f0', borderRadius: 5 },
                    { label: 'Spent', data: spentData, backgroundColor: '#4DB6AC', borderRadius: 5 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 9 } } } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 9 } } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 9 } } }
                }
            }
        });

        new Chart(document.getElementById('healthChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Spent', 'Available'],
                datasets: [{
                    data: [{{ $teams->sum('materials_spent') }}, {{ $teams->sum('total_budget') - $teams->sum('materials_spent') }}],
                    backgroundColor: ['#4DB6AC', '#003d33'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '80%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 9 } } } }
            }
        });
    </script>
</body>
</html>
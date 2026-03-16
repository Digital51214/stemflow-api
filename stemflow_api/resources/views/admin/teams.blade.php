<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Teams Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1a1c1e; 
        }

        h1, h2, h3, .nav-link, th, .btn-italic, .team-name {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }

        @media (max-width: 1024px) { 
            .sidebar-hidden { transform: translateX(-100%); } 
            
            /* Table Responsive Transformation */
            .res-table thead { display: none; }
            .res-table tr { 
                display: block; 
                margin-bottom: 1.5rem; 
                border: 1px solid #f1f5f9; 
                border-radius: 24px; 
                background: white;
                padding: 1rem;
                box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
            }
            .res-table td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                padding: 0.75rem 0.5rem; 
                border: none;
                text-align: right;
            }
            .res-table td::before { 
                content: attr(data-label); 
                font-weight: 800; 
                font-style: italic;
                text-transform: uppercase; 
                font-size: 10px; 
                color: #94a3b8; 
                text-align: left; 
            }
            .res-table td:first-child { 
                display: block; 
                text-align: left; 
                background: #f8fafc; 
                border-radius: 16px; 
                margin-bottom: 8px;
                padding: 1rem;
            }
            .res-table td:first-child::before { display: none; }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-sm">

    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

    <aside id="sidebar" class="bg-sidebar w-64 flex-shrink-0 flex flex-col text-white fixed lg:relative z-30 h-full sidebar-hidden lg:translate-x-0 transition-transform duration-300 shadow-2xl">
        <div class="h-16 flex items-center px-8 border-b border-white/10">
            <h1 class="text-xl italic font-black tracking-tighter uppercase">StemFlow <span class="font-light opacity-50 text-xs ml-1 not-italic">Master</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto no-scrollbar">
            <p class="text-[9px] italic uppercase tracking-[3px] opacity-30 mb-4 px-4 font-black">Main Dashboard</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Global Stats</a>
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">
                Team Directory @if(request()->routeIs('admin.teams*')) <span class="w-1.5 h-1.5 bg-[#4DB6AC] rounded-full shadow-[0_0_8px_#4DB6AC]"></span> @endif
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">User Management</a>
            <a href="{{ route('admin.budget') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.budget') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Budget Audit</a>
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
                <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-gray-50 rounded-xl text-gray-500 hover:bg-gray-100 transition">☰</button>
                <h2 class="text-sm italic font-black text-gray-800 uppercase tracking-tighter">Teams Inventory</h2>
                <span class="hidden sm:inline-block bg-teal-50 text-[#004d40] text-[10px] italic font-black px-3 py-1 rounded-full border border-teal-100 uppercase tracking-tighter">Database</span>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[11px] italic font-black text-gray-900 leading-none">Tahreem Kamran</p>
                    <p class="text-[9px] text-[#4DB6AC] font-bold mt-1 uppercase tracking-tighter">Administrator</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400">TK</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar bg-[#fcfcfc]">
            <div class="max-w-7xl mx-auto space-y-6 lg:space-y-8">
                
                <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4">
                    <form action="{{ route('admin.teams') }}" method="GET" class="relative flex-1 md:max-w-96">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search team identity..." 
                            class="w-full bg-white border border-gray-100 rounded-2xl py-3 px-5 text-xs italic font-bold shadow-sm focus:ring-1 focus:ring-[#4DB6AC] outline-none transition">
                    </form>
                </div>

                <div class="bg-transparent lg:bg-white rounded-[40px] lg:border border-gray-100 lg:p-10 lg:shadow-sm overflow-hidden">
                    <div class="hidden lg:flex justify-between items-center mb-8 px-2">
                        <h3 class="text-[10px] italic font-black uppercase tracking-widest text-gray-400">Active Registry</h3>
                        <span class="text-[10px] italic font-black text-[#4DB6AC] uppercase tracking-[2px]">Index: {{ $teams->count() }}</span>
                    </div>
                    
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left res-table">
                            <thead class="text-[9px] italic font-black text-gray-400 uppercase tracking-[2px] border-b border-gray-50">
                                <tr>
                                    <th class="pb-6 px-2">Team Identity</th>
                                    <th class="pb-6 px-2 text-center">Operational Phase</th>
                                    <th class="pb-6 px-2">Capital Status</th>
                                    <th class="pb-6 px-2">Integrity Audit</th>
                                    <th class="pb-6 px-2 text-right">Operations</th>
                                </tr>
                            </thead>
                            <tbody class="text-[11px]">
                                @forelse($teams as $team)
                                <tr class="lg:border-b border-gray-50 hover:bg-gray-50 transition duration-200">
                                    <td class="lg:py-6 lg:px-2 cursor-pointer group" onclick="window.location.href='{{ route('admin.teams.show', $team->id) }}'">
                                        <p class="team-name text-gray-800 text-sm tracking-tighter group-hover:text-teal-main transition uppercase">{{ $team->name }}</p>
                                        <p class="text-[9px] italic font-bold text-gray-400 uppercase mt-1 tracking-[2px]">Season {{ $team->year }}</p>
                                    </td>
                                    <td data-label="Phase" class="lg:py-6 lg:px-2 lg:text-center">
                                        <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-full italic font-black text-[8px] uppercase border border-teal-100 tracking-tighter">Active Sync</span>
                                    </td>
                                    <td data-label="Capital" class="lg:py-6 lg:px-2 italic font-black text-gray-800 tracking-tighter text-sm">
                                        ${{ number_format($team->total_budget) }}
                                    </td>
                                    <td data-label="Integrity" class="lg:py-6 lg:px-2">
                                        <div class="flex items-center gap-3 justify-end lg:justify-start">
                                            <div class="w-20 lg:w-24 bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                                <div class="bg-teal-main h-full rounded-full shadow-[0_0_8px_#4DB6AC]" style="width: 65%"></div>
                                            </div>
                                            <span class="text-[10px] italic font-black text-gray-400">65%</span>
                                        </div>
                                    </td>
                                    <td data-label="Actions" class="lg:py-6 lg:px-2 text-right">
                                        <div class="flex justify-end items-center gap-4 lg:gap-6">
                                            <a href="{{ route('admin.teams.show', $team->id) }}" class="btn-italic text-[#4DB6AC] hover:opacity-70 uppercase text-[9px] tracking-widest transition">Config</a>
                                            <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" onsubmit="return confirm('Purge this team profile?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-italic text-red-400 hover:text-red-600 uppercase text-[9px] tracking-widest transition">Purge</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center">
                                        <p class="text-gray-300 italic font-black uppercase tracking-[4px] text-[10px]">Registry Offline / No Data</p>
                                    </td>
                                </tr>
                                @endforelse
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
    </script>
</body>
</html>
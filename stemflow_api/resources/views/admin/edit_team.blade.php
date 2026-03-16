<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Edit {{ $team->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1e293b; 
        }

        /* All Headings & Labels: Italic + Black + Tight Tracking */
        h1, h2, h3, label, .nav-link, button {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .input-focus:focus { outline: none; border-color: #4DB6AC; box-shadow: 0 0 0 4px rgba(77, 182, 172, 0.08); }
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
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">Team Directory</a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">User Management</a>
            <a href="{{ route('admin.budget') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.budget') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Budget Audit</a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-red-300 hover:bg-red-500/10 rounded-2xl text-[11px] font-black italic uppercase tracking-widest transition">Logout System</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="h-14 bg-white border-b border-slate-100 flex items-center justify-between px-4 lg:px-8 z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 text-slate-500">☰</button>
                <a href="{{ route('admin.teams.show', $team->id) }}" class="text-[10px] font-black italic text-slate-400 hover:text-teal-600 transition uppercase tracking-[2px] flex items-center gap-1 group">
                    <span>←</span> Cancel Operation
                </a>
            </div>
            <div class="flex items-center gap-3">
                <p class="text-[11px] italic font-black text-slate-900 hidden sm:block uppercase tracking-tighter">Configuration Mode</p>
                <div class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 flex items-center justify-center text-[10px] font-black text-teal-600">ED</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar bg-[#fcfcfc]">
            <div class="max-w-2xl mx-auto">
                
                <div class="mb-8 px-2">
                    <h2 class="text-3xl italic font-black tracking-tighter text-slate-900 uppercase">Update Team Metadata</h2>
                    <p class="text-slate-400 text-[10px] italic font-bold uppercase tracking-[3px] mt-1">Adjusting protocol for {{ $team->name }}</p>
                </div>

                <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="bg-white p-6 lg:p-10 rounded-[40px] border border-slate-100 shadow-sm space-y-8">
                        
                        <div class="space-y-2">
                            <label class="text-[9px] font-black italic uppercase tracking-[4px] text-slate-400 ml-1">Team Identity Name</label>
                            <input type="text" name="name" value="{{ $team->name }}" 
                                class="w-full bg-slate-50/50 border border-slate-100 rounded-2xl px-6 py-4 italic font-bold text-slate-800 input-focus transition-all text-sm tracking-tighter" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="text-[9px] font-black italic uppercase tracking-[4px] text-slate-400 ml-1">Allocated Capital ($)</label>
                                <input type="number" name="total_budget" value="{{ $team->total_budget }}" 
                                    class="w-full bg-slate-50/50 border border-slate-100 rounded-2xl px-6 py-4 italic font-bold text-slate-800 input-focus transition-all text-sm tracking-tighter" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[9px] font-black italic uppercase tracking-[4px] text-slate-400 ml-1">Racing Season</label>
                                <input type="text" name="year" value="{{ $team->year }}" 
                                    class="w-full bg-slate-50/50 border border-slate-100 rounded-2xl px-6 py-4 italic font-bold text-slate-800 input-focus transition-all text-sm tracking-tighter" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[9px] font-black italic uppercase tracking-[4px] text-slate-400 ml-1">Mission Protocol Description</label>
                            <textarea name="description" rows="4" 
                                class="w-full bg-slate-50/50 border border-slate-100 rounded-2xl px-6 py-4 font-bold italic text-slate-600 input-focus transition-all text-sm tracking-tighter">{{ $team->description }}</textarea>
                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-end gap-6 pt-4 px-2">
                        <a href="{{ route('admin.teams.show', $team->id) }}" class="text-[10px] font-black italic text-slate-400 hover:text-slate-600 transition uppercase tracking-[3px]">Discard</a>
                        <button type="submit" class="w-full sm:w-auto bg-teal-main text-white px-12 py-4 rounded-2xl text-[11px] font-black italic uppercase tracking-[3px] shadow-xl shadow-[#4DB6AC]/20 hover:scale-[1.02] transition-all active:scale-95">
                            Update Registry
                        </button>
                    </div>

                </form>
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
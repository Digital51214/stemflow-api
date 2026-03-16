<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Users Database</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
            color: #1a1c1e; 
        }

        /* Executive Italic Typography Setup */
        h1, h2, h3, .nav-link, th, .btn-italic, .stat-value, .user-name {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-sidebar { background-color: #003d33; }
        .bg-teal-main { background-color: #4DB6AC; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        @media (max-width: 1024px) { 
            .sidebar-hidden { transform: translateX(-100%); } 
            .responsive-table thead { display: none; }
            .responsive-table tr { display: block; border-bottom: 1px solid #f1f5f9; padding: 1.5rem 0.5rem; }
            .responsive-table td { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 1rem; text-align: right; font-style: italic; font-weight: 700; }
            .responsive-table td::before { content: attr(data-label); font-weight: 800; text-transform: uppercase; font-size: 10px; color: #94a3b8; text-align: left; }
            .responsive-table td:first-child { display: block; text-align: left; background: #f8fafc; border-radius: 20px; margin-bottom: 12px; padding: 1rem; }
            .responsive-table td:first-child::before { display: none; }
        }

        .notification-fade { animation: fadeOut 3s forwards; animation-delay: 2s; }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; visibility: hidden; } }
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
            <a href="{{ route('admin.teams') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.teams*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold uppercase tracking-tighter">Team Directory</a>
            <a href="{{ route('admin.users') }}" class="nav-link flex items-center justify-between px-4 py-3 {{ request()->routeIs('admin.users*') ? 'bg-white/10 border border-white/10 rounded-2xl' : 'opacity-60 hover:opacity-100 transition' }} italic font-bold text-white uppercase tracking-tighter">
                User Management @if(request()->routeIs('admin.users*')) <span class="w-1.5 h-1.5 bg-[#4DB6AC] rounded-full shadow-[0_0_8px_#4DB6AC]"></span> @endif
            </a>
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
        <header class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-4 lg:px-8 z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-gray-50 rounded-xl text-gray-500 hover:bg-gray-100 transition">☰</button>
                <h2 class="text-sm italic font-black text-gray-800 uppercase tracking-tighter">Active Users Registry</h2>
            </div>
            
            @if(session('success'))
            <div class="notification-fade hidden md:block bg-teal-50 text-teal-600 px-4 py-2 rounded-xl border border-teal-100 text-[10px] font-black uppercase italic">
                {{ session('success') }}
            </div>
            @endif

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[11px] italic font-black text-gray-900 leading-none">Tahreem Kamran</p>
                    <p class="text-[9px] text-[#4DB6AC] font-bold mt-1 uppercase tracking-tighter">Administrator</p>
                </div>
                <div class="w-9 h-9 lg:w-10 lg:h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400">TK</div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar bg-[#fcfcfc]">
            <div class="max-w-7xl mx-auto space-y-6">
                
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <form action="{{ route('admin.users') }}" method="GET" class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search identity records..." 
                                class="w-full bg-white border border-slate-100 rounded-2xl py-3.5 px-6 text-xs italic font-bold shadow-sm focus:ring-1 focus:ring-[#4DB6AC] outline-none transition">
                        </form>
                    </div>
                    <div class="bg-white p-3 px-8 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-center lg:w-72">
                        <p class="text-[9px] italic font-black text-slate-400 uppercase tracking-[2px]">Total Accounts</p>
                        <p class="text-xl italic font-black text-slate-800 stat-value">{{ $users->count() }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-[32px] lg:rounded-[40px] border border-slate-100 p-2 lg:p-10 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left responsive-table">
                            <thead class="text-[9px] italic font-black text-gray-400 uppercase tracking-[3px] border-b border-gray-50">
                                <tr>
                                    <th class="p-6">Identity Profile</th>
                                    <th class="p-6">Username</th>
                                    <th class="p-6">Email Address</th>
                                    <th class="p-6">Joined Date</th>
                                    <th class="p-6">Status</th>
                                    <th class="p-6 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-[11px]">
                                @forelse($users as $user)
                                <tr class="hover:bg-gray-50/50 transition duration-200 lg:border-b lg:border-slate-50">
                                    <td class="lg:py-6 lg:px-6">
                                        <div class="flex items-center gap-4">
                                            @if($user->profile_pic)
                                                <img src="{{ asset('storage/' . $user->profile_pic) }}" class="w-10 h-10 rounded-full object-cover border border-slate-100 shadow-sm">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center italic font-black text-[10px] border border-slate-200">
                                                    {{ strtoupper(substr($user->full_name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="user-name text-slate-800 text-sm tracking-tighter leading-tight uppercase">{{ $user->full_name }}</p>
                                                <p class="text-[9px] text-teal-500 italic font-black uppercase tracking-widest mt-0.5">Verified</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Username" class="lg:py-6 lg:px-6 text-slate-600 italic font-bold">@ {{ $user->username }}</td>
                                    <td data-label="Email" class="lg:py-6 lg:px-6 text-slate-400 italic font-medium truncate max-w-[150px] lg:max-w-none tracking-tight">{{ $user->email }}</td>
                                    <td data-label="Joined" class="lg:py-6 lg:px-6 text-slate-500 italic font-bold">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td data-label="Type" class="lg:py-6 lg:px-6">
                                        <span class="px-3 py-1 {{ $user->is_pro ? 'bg-teal-50 text-teal-600 border-teal-100' : 'bg-slate-50 text-slate-400 border-slate-100' }} rounded-full italic font-black text-[8px] uppercase border tracking-tighter">
                                            {{ $user->is_pro ? 'Pro Account' : 'Standard' }}
                                        </span>
                                    </td>
                                    <td data-label="Control" class="lg:py-6 lg:px-6 text-right">
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Purge user record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-italic text-red-400 hover:text-red-600 uppercase text-[9px] tracking-widest transition p-2">
                                                Purge
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-20 text-center text-slate-300 italic font-black uppercase tracking-[3px] text-[10px]">Registry is empty</td>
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
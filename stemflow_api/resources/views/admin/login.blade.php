<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StemFlow | Master Access</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700;1,800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fbfcfc; 
            color: #0f172a; 
        }

        /* Executive Italic Styling */
        h1, h2, h3, label, button, .text-accent, .font-italic-bold {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .bg-master-green { background-color: #003d33; }
        .text-accent { color: #4DB6AC; }
        
        .input-box {
            background-color: #f8fafc;
            border: 1px solid #f1f5f9;
            transition: all 0.2s ease-in-out;
            font-style: italic;
            font-weight: 700;
        }
        
        .input-box:focus {
            background-color: #ffffff;
            border-color: #4DB6AC;
            box-shadow: 0 0 0 4px rgba(77, 182, 172, 0.08);
            outline: none;
        }
        
        @media (max-width: 768px) { .min-h-dynamic { min-height: auto; } }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 sm:p-8">

    <div class="w-full max-w-[1000px] flex flex-col md:flex-row bg-white rounded-[48px] shadow-[0_40px_80px_-15px_rgba(0,0,0,0.05)] overflow-hidden min-h-dynamic">
        
        <div class="md:w-[42%] bg-master-green p-10 lg:p-14 flex flex-col justify-between relative overflow-hidden text-white">
            <div class="relative z-10">
                <div class="flex items-center gap-2.5">
                    <div class="w-1.5 h-6 bg-[#4DB6AC] rounded-full shadow-[0_0_10px_#4DB6AC]"></div>
                    <span class="text-xl font-black tracking-tighter uppercase italic">StemFlow</span>
                </div>
            </div>

            <div class="relative z-10">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tighter leading-[1.05] mb-4 uppercase">
                    Master <br><span class="opacity-30">Identity</span> <br>Terminal.
                </h2>
                <p class="text-[9px] uppercase tracking-[5px] font-bold text-[#4DB6AC] italic">Encryption Layer Active</p>
            </div>

            <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
            <div class="absolute top-20 -left-10 w-32 h-32 border border-white/5 rounded-full"></div>
        </div>

        <div class="md:w-[58%] p-8 lg:p-20 flex flex-col justify-center bg-white relative">
            
            <div class="mb-10">
                <h3 class="text-3xl font-black tracking-tighter text-slate-900 uppercase italic">Secure Initialization</h3>
                <p class="text-slate-400 text-[10px] mt-1.5 uppercase tracking-[3px] font-bold italic opacity-60">Verification sequence required</p>
            </div>

            @if($errors->any())
            <div class="mb-8 p-4 bg-red-50/50 rounded-2xl border border-red-100 flex items-center gap-3 animate-pulse">
                <div class="w-1 h-4 bg-red-400 rounded-full"></div>
                <p class="text-red-500 text-[10px] font-black italic uppercase tracking-tight">{{ $errors->first() }}</p>
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6" onsubmit="return handleAuth(this)">
                @csrf
                
                <div class="space-y-1.5">
                    <label class="text-[9px] font-black uppercase tracking-[3px] text-slate-400 ml-1">Administrator Email</label>
                    <input type="email" name="email" required autofocus
                        class="w-full input-box rounded-2xl px-6 py-4 text-xs italic font-bold text-slate-800 placeholder:text-slate-300 tracking-tight"
                        placeholder="master@stemflow.io">
                </div>

                <div class="space-y-1.5">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-[9px] font-black uppercase tracking-[3px] text-slate-400">Security Key</label>
                    </div>
                    <input type="password" name="password" required
                        class="w-full input-box rounded-2xl px-6 py-4 text-xs italic font-bold text-slate-800 placeholder:text-slate-300 tracking-tight"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center gap-2.5 px-1">
                    <input type="checkbox" name="remember" id="remember" 
                        class="w-4 h-4 rounded border-slate-200 text-[#003d33] focus:ring-[#4DB6AC]/30 cursor-pointer">
                    <label for="remember" class="text-[10px] font-bold text-slate-400 uppercase tracking-wide cursor-pointer select-none italic font-black">Stay Synchronized</label>
                </div>

                <button type="submit" id="authBtn"
                    class="w-full bg-master-green text-white py-5 rounded-2xl text-[11px] font-black italic uppercase tracking-[4px] shadow-2xl shadow-slate-200 hover:bg-slate-900 hover:-translate-y-0.5 transition-all active:scale-[0.98] mt-4">
                    Authenticate Account
                </button>
            </form>

            <div class="mt-16 md:absolute md:bottom-10 md:left-0 md:right-0 text-center">
                <p class="text-[9px] text-slate-300 font-black italic uppercase tracking-[4px]">System Version <span class="text-slate-200 not-italic">v2.6.0</span></p>
            </div>
        </div>
    </div>

    <script>
        function handleAuth(form) {
            const btn = document.getElementById('authBtn');
            btn.innerHTML = 'Verifying Integrity...';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
            return true;
        }
    </script>
</body>
</html>
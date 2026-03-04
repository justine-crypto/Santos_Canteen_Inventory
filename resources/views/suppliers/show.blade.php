<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Profile | {{ $supplier->supplier_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="glass-card w-full max-w-3xl rounded-[4rem] shadow-2xl p-12 md:p-20 relative overflow-hidden">
        
        <div class="flex flex-col items-center text-center mb-12">
            <div class="w-32 h-32 bg-indigo-100 rounded-full flex items-center justify-center text-6xl mb-6 shadow-inner">
                🤝
            </div>
            <h1 class="text-5xl font-extrabold text-slate-900 tracking-tight">{{ $supplier->supplier_name }}</h1>
            <p class="text-indigo-600 font-black uppercase tracking-[0.3em] text-sm mt-4">Supplier ID: {{ $supplier->supplier_code }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white/50 p-10 rounded-[3rem] border border-white/50">
            <div class="space-y-2">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Email Address</p>
                <div class="bg-white px-6 py-4 rounded-2xl shadow-sm text-lg font-bold text-slate-700 border border-slate-100">
                    {{ $supplier->contact_email }}
                </div>
            </div>

            <div class="space-y-2">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Contact Number</p>
                <div class="bg-white px-6 py-4 rounded-2xl shadow-sm text-lg font-bold text-slate-700 border border-slate-100">
                    {{ $supplier->contact_number }}
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col md:flex-row gap-4">
            <a href="{{ url('/suppliers') }}" class="flex-1 text-center bg-slate-900 text-white py-6 rounded-3xl font-black text-xl hover:bg-black transition shadow-xl transform active:scale-95">
                ← Back to List
            </a>
            <button onclick="window.print()" class="flex-1 text-center bg-indigo-600 text-white py-6 rounded-3xl font-black text-xl hover:bg-indigo-700 transition shadow-xl transform active:scale-95">
                Print Profile
            </button>
        </div>

        <div class="text-center mt-8">
            <p class="text-slate-400 text-sm font-medium italic">Registered on {{ $supplier->created_at->format('M d, Y') }}</p>
        </div>
    </div>

</body>
</html>
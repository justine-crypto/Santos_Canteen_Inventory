<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - {{ $product->product_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="glass-card w-full max-w-xl rounded-[3.5rem] p-10 md:p-16 relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-500/10 rounded-full blur-[80px]"></div>
        
        <header class="text-center mb-12 relative z-10">
            <span class="inline-block bg-indigo-600/10 text-indigo-600 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] mb-6">
                Product Information
            </span>
            <h1 class="text-5xl font-extrabold text-slate-900 tracking-tight mb-2">{{ $product->product_name }}</h1>
            <p class="text-slate-500 font-medium">
                Inventory Code: <span class="font-mono text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md">{{ $product->product_code }}</span>
            </p>
        </header>

        <div class="grid gap-6 relative z-10">
            <div class="group bg-white/50 hover:bg-white transition-all duration-300 p-8 rounded-[2.5rem] border border-slate-100/50 flex items-center justify-between">
                <div>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Current Price</p>
                    <p class="text-4xl font-black text-slate-800 tracking-tight">₱{{ number_format($product->price, 2) }}</p>
                </div>
                <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center text-3xl shadow-inner">🏷️</div>
            </div>

            <div class="group bg-white/50 hover:bg-white transition-all duration-300 p-8 rounded-[2.5rem] border border-slate-100/50 flex items-center justify-between">
                <div>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Available Stock</p>
                    <p class="text-4xl font-black {{ $product->current_stock < 10 ? 'text-red-500' : 'text-emerald-500' }} tracking-tight">
                        {{ $product->current_stock }} <span class="text-lg font-bold opacity-60">Units</span>
                    </p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl shadow-inner">📦</div>
            </div>
        </div>

        <div class="mt-12 space-y-4 relative z-10">
            <a href="{{ url('/inventory') }}" class="block w-full text-center bg-slate-900 text-white py-6 rounded-[2rem] font-bold text-lg hover:bg-slate-800 transition shadow-xl transform hover:-translate-y-1">
                ← Back to Inventory
            </a>

            <form action="{{ url('/inventory/'.$product->id) }}" method="POST" onsubmit="return confirm('Sigurado ka ba nga gusto nimo i-delete kini nga produkto?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full text-red-500 font-bold py-4 rounded-[2rem] border-2 border-transparent hover:border-red-100 hover:bg-red-50/50 transition-all duration-200 text-sm uppercase tracking-widest">
                    🗑️ Delete Product
                </button>
            </form>
        </div>

        <p class="text-center text-slate-400 text-[10px] font-medium mt-8 italic">
            Last updated: {{ $product->updated_at->diffForHumans() }}
        </p>
    </div>

</body>
</html>
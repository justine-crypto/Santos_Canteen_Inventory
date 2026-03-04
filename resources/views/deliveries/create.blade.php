<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Stock Delivery | Canteen Management</title>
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="glass-card w-full max-w-lg rounded-[3rem] shadow-2xl p-10 md:p-14">
        
        <header class="text-center mb-10">
            <div class="text-4xl mb-4">📦</div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                New Stock Delivery
            </h1>
        </header>

        <form action="{{ url('/deliveries') }}" method="POST" class="space-y-7">
            @csrf

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Select Product</label>
                <div class="relative">
                    <select name="product_id" required class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:border-indigo-500 focus:bg-white outline-none text-lg transition appearance-none cursor-pointer">
                        <option value="" disabled selected>Choose a product...</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }} (Stock: {{ $product->current_stock }})</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Select Supplier</label>
                <div class="relative">
                    <select name="supplier_id" required class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:border-indigo-500 focus:bg-white outline-none text-lg transition appearance-none cursor-pointer">
                        <option value="" disabled selected>Choose a supplier...</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }} ({{ $supplier->supplier_code }})</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Delivery Reference #</label>
                <input type="text" name="delivery_reference" required placeholder="e.g. DEL-1001" 
                    class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:border-indigo-500 focus:bg-white outline-none text-lg transition">
            </div>

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Quantity to Add</label>
                <input type="number" name="quantity" required min="1" placeholder="0" 
                    class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:border-indigo-500 focus:bg-white outline-none text-lg transition">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-[2rem] font-black text-xl mt-4 hover:bg-indigo-700 transition shadow-xl transform hover:scale-[1.02] active:scale-95">
                Confirm Delivery
            </button>

            <div class="text-center mt-6">
                <a href="{{ url('/') }}" class="text-slate-400 font-bold hover:text-indigo-600 transition-colors text-sm uppercase tracking-widest">
                    ← Back to Dashboard
                </a>
            </div>
        </form>
    </div>

</body>
</html>
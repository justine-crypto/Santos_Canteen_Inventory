<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product | Canteen Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f06292 0%, #ba68c8 100%); 
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="glass-effect p-10 md:p-14 rounded-[3.5rem] shadow-2xl w-full max-w-lg border border-white/20">
        <header class="text-center mb-10">
            <div class="text-4xl mb-3">🛠️</div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manage Product</h1>
            <p class="text-slate-500 font-medium">Updating: <span class="text-indigo-600 font-bold">{{ $product->product_code }}</span></p>
        </header>

        <form action="{{ url('/inventory/'.$product->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT') <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Product Name</label>
                <input type="text" name="product_name" value="{{ $product->product_name }}" required
                    class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50 focus:border-pink-500 focus:bg-white outline-none text-lg transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Price (₱)</label>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required
                        class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50 focus:border-pink-500 focus:bg-white outline-none text-lg transition">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Stock Level</label>
                    <input type="number" name="current_stock" value="{{ $product->current_stock }}" required
                        class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 bg-slate-50 focus:border-pink-500 focus:bg-white outline-none text-lg transition">
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-[2rem] font-bold text-xl mt-4 hover:bg-black transition shadow-xl transform active:scale-95">
                Save Changes
            </button>

            <div class="text-center mt-6">
                <a href="{{ url('/inventory') }}" class="text-slate-400 font-bold hover:text-pink-600 transition text-sm uppercase tracking-widest">
                    ← Cancel and Back
                </a>
            </div>
        </form>
    </div>

</body>
</html>
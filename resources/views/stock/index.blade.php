<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Management System</title>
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
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 md:p-12 overflow-x-hidden">

    <div class="glass-card w-full max-w-7xl rounded-[4rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] p-10 md:p-24 relative z-10">
        
        <header class="text-center mb-20">
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-6">
                Canteen <span class="text-indigo-600">Management</span>
            </h1>
            <p class="text-slate-600 text-xl md:text-2xl max-w-2xl mx-auto leading-relaxed font-medium italic">
                {{ Request::is('inventory') ? 'Monitor and manage your canteen stocks with precision.' : 'Your all-in-one dashboard to streamline operations.' }}
            </p>
        </header>

        @if(Request::is('inventory'))
            <div class="animate-content-fade">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-800">Products Inventory</h2>
                        <p class="text-slate-500 mt-2">Managing {{ count($products) }} items in stock</p>
                    </div>
                    <div class="flex gap-4">
                        <button onclick="toggleModal()" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl text-lg font-bold hover:bg-indigo-700 transition transform hover:-translate-y-1 shadow-xl">
                            + Add New Product
                        </button>
                        <a href="{{ url('/') }}" class="bg-slate-800 text-white px-10 py-4 rounded-2xl text-lg font-bold hover:bg-slate-700 transition shadow-xl">
                            ← Back
                        </a>
                    </div>
                </div>

                <div class="overflow-hidden rounded-[2.5rem] border border-slate-100 bg-white/50">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-slate-400 uppercase text-sm tracking-[0.2em] border-b border-slate-100 bg-slate-50/80">
                                <th class="py-8 px-10">Code</th> 
                                <th class="py-8 px-10">Product Name</th> 
                                <th class="py-8 px-10 text-right">Price</th> 
                                <th class="py-8 px-10 text-center">Stock Level</th> 
                                <th class="py-8 px-10 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700 text-lg font-semibold">
                            @forelse($products as $product)
                            <tr class="border-b border-slate-50 hover:bg-white transition-all">
                                <td class="py-8 px-10 font-mono text-indigo-500">{{ $product->product_code }}</td>
                                <td class="py-8 px-10 text-xl text-slate-900">{{ $product->product_name }}</td>
                                <td class="py-8 px-10 text-right">₱{{ number_format($product->price, 2) }}</td>
                                <td class="py-8 px-10 text-center">
                                    <span class="px-6 py-2 rounded-xl text-sm font-black {{ $product->current_stock < 10 ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600' }}">
                                        {{ $product->current_stock }} UNITS
                                    </span>
                                </td>
                                <td class="py-8 px-10 text-center">
    <a href="{{ url('/inventory/'.$product->id.'/details') }}" class="text-indigo-600 hover:text-indigo-800 underline decoration-2 underline-offset-4 font-bold">
        Details
    </a> 
</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-32 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-7xl mb-4 opacity-20">📦</span>
                                        <p class="text-slate-400 text-2xl italic font-medium">No products available in the database.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="addProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-md p-6">
                <div class="glass-card max-w-2xl w-full rounded-[3.5rem] p-16 shadow-2xl relative">
                    <button onclick="toggleModal()" class="absolute top-10 right-12 text-slate-400 hover:text-slate-600 text-4xl">&times;</button>
                    <h2 class="text-4xl font-black text-slate-800 mb-10 text-center uppercase tracking-tight">New Inventory Item</h2>
                    
                    <form action="{{ url('/inventory') }}" method="POST" class="space-y-8">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Product Code</label>
                                <input type="text" name="product_code" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition" placeholder="PRD-001">
                            </div>
                            <div>
                                <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Product Name</label>
                                <input type="text" name="product_name" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition" placeholder="Coke 500ml">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Price (₱)</label>
                                <input type="number" step="0.01" name="price" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition" placeholder="0.00">
                            </div>
                            <div>
                                <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Initial Stock</label>
                                <input type="number" name="current_stock" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition" placeholder="0">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-3xl font-black text-xl mt-6 hover:bg-indigo-700 transition shadow-2xl transform hover:scale-[1.02]">
                            Add to Inventory
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <a href="{{ url('/inventory') }}" class="group bg-white/40 p-16 rounded-[3.5rem] flex flex-col items-center hover:bg-white transition-all transform hover:-translate-y-4 shadow-sm hover:shadow-2xl">
                    <div class="w-32 h-32 bg-orange-100 rounded-full flex items-center justify-center mb-8 text-6xl">📦</div>
                    <h3 class="text-3xl font-black text-slate-800 mb-2">Inventory</h3>
                    <p class="text-slate-500 text-lg text-center">Manage stocks & products</p>
                </a>
                <a href="{{ url('/suppliers') }}" class="group bg-indigo-600 p-16 rounded-[3.5rem] flex flex-col items-center transform hover:-translate-y-4 shadow-2xl relative transition-all hover:scale-105">
    <div class="absolute -top-6 bg-yellow-400 text-black font-black px-6 py-2 rounded-full text-sm uppercase tracking-tighter">Most Used</div>
    <div class="w-32 h-32 bg-indigo-500 rounded-full flex items-center justify-center mb-8 text-6xl">🤝</div>
    <h3 class="text-3xl font-black text-white mb-2">Suppliers</h3>
    <p class="text-indigo-100 text-lg text-center">Vendor relations</p>
</a>
                <a href="{{ url('/deliveries') }}" class="group bg-white/40 p-16 rounded-[3.5rem] flex flex-col items-center hover:bg-white transition-all transform hover:-translate-y-4 shadow-sm hover:shadow-2xl">
    <div class="w-32 h-32 bg-blue-100 rounded-full flex items-center justify-center mb-8 text-6xl">🚚</div>
    <h3 class="text-3xl font-black text-slate-800 mb-2">Deliveries</h3>
    <p class="text-slate-500 text-lg text-center">Track incoming goods</p>
</a>
            </div>
        @endif
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('addProductModal');
            modal.classList.toggle('hidden');
        }
    </script>
</body>
</html>
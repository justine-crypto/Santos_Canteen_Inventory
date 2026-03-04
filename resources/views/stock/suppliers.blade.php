<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Management</title>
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
<body class="min-h-screen p-6 md:p-12 flex items-center justify-center">

    <div class="glass-card w-full max-w-7xl rounded-[4rem] shadow-2xl p-10 md:p-20">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">
            <div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight">
                    Our <span class="text-indigo-600">Suppliers</span>
                </h1>
                <p class="text-slate-500 text-xl mt-2 font-medium">Manage vendor relations and contact details</p>
            </div>
            <div class="flex gap-4">
                <button onclick="toggleModal()" class="bg-indigo-600 text-white px-10 py-5 rounded-3xl font-black text-lg hover:bg-indigo-700 transition transform hover:scale-105 shadow-xl">
                    + Register Supplier
                </button>
                <a href="{{ url('/') }}" class="bg-slate-800 text-white px-10 py-5 rounded-3xl font-black text-lg hover:bg-slate-700 transition shadow-xl">
                    Back
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-[3rem] border border-slate-100 bg-white/50">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-400 uppercase text-sm tracking-[0.2em] border-b border-slate-100 bg-slate-50/80">
                        <th class="py-8 px-10">Supplier Code</th>
                        <th class="py-8 px-10">Name</th>
                        <th class="py-8 px-10">Email</th>
                        <th class="py-8 px-10">Contact #</th>
                        <th class="py-8 px-10 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700 text-lg font-semibold">
                    @forelse($suppliers as $supplier)
                    <tr class="border-b border-slate-50 hover:bg-white transition-all">
                        <td class="py-8 px-10 font-mono text-indigo-500">{{ $supplier->supplier_code }}</td>
                        <td class="py-8 px-10 text-xl text-slate-900">{{ $supplier->supplier_name }}</td>
                        <td class="py-8 px-10">{{ $supplier->contact_email }}</td>
                        <td class="py-8 px-10">{{ $supplier->contact_number }}</td>
                        <td class="py-6 px-8 text-center">
    <a href="{{ url('/suppliers/'.$supplier->id) }}" class="text-indigo-600 hover:text-indigo-800 underline decoration-2 underline-offset-4 font-bold transition-all">
        View Profile
    </a>
    <td class="py-6 px-8 text-center">
    <form action="{{ url('/suppliers/'.$supplier->id) }}" method="POST" onsubmit="return confirm('Sigurado ka ba nga gusto nimo i-delete si {{ $supplier->name }}?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-50 text-red-600 px-5 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all duration-200 shadow-sm border border-red-100">
            🗑️ Delete
        </button>
    </form>
</td>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-32 text-center text-slate-400 text-xl italic font-medium">
                            No suppliers registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="addSupplierModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-md p-6">
        <div class="glass-card max-w-2xl w-full rounded-[3.5rem] p-16 shadow-2xl relative">
            <button onclick="toggleModal()" class="absolute top-10 right-12 text-slate-400 hover:text-slate-600 text-4xl">&times;</button>
            <h2 class="text-4xl font-black text-slate-800 mb-10 text-center uppercase tracking-tight">New Supplier</h2>
            
            <form action="{{ url('/suppliers') }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Supplier Code</label>
                        <input type="text" name="supplier_code" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition">
                    </div>
                    <div>
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Supplier Name</label>
                        <input type="text" name="supplier_name" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Contact Email</label>
                        <input type="email" name="contact_email" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition">
                    </div>
                    <div>
                        <label class="block text-sm font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Contact Number</label>
                        <input type="text" name="contact_number" required class="w-full px-8 py-5 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 outline-none text-lg transition">
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-3xl font-black text-xl mt-6 hover:bg-indigo-700 transition shadow-2xl transform hover:scale-[1.02]">
                    Register Supplier
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            document.getElementById('addSupplierModal').classList.toggle('hidden');
        }
    </script>
</body>
</html>
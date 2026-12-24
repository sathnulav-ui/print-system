<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPrint MIS &bull; Enterprise Print Automation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<div class="flex min-h-screen">
    <!-- Left Sidebar -->
    <aside class="w-64 bg-slate-950 text-white flex flex-col justify-between fixed inset-y-0 left-0 z-30 border-r border-slate-800">
        <div>
            <!-- Brand -->
            <div class="h-16 flex items-center px-6 border-b border-slate-800/80">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white mr-3 shadow-md">
                    <i class="fas fa-print"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight">SmartPrint</span>
                    <span class="text-[10px] uppercase tracking-widest bg-indigo-500/20 text-indigo-300 px-1.5 py-0.5 rounded ml-1 font-bold">PRO</span>
                </div>
            </div>

            <!-- Navigation -->
            <div class="p-4 space-y-1.5">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Production Menu</p>
                
                                    <a href="index.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
                        <i class="fas fa-gauge-high w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="new_order.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
                        <i class="fas fa-circle-plus w-5 text-center"></i>
                        <span>New Bulk Order</span>
                    </a>
                    <a href="orders.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
                        <i class="fas fa-layer-group w-5 text-center"></i>
                        <span>Orders & Print Queue</span>
                    </a>
                    <a href="templates.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
                        <i class="fas fa-wand-magic-sparkles w-5 text-center"></i>
                        <span>Template Designer</span>
                    </a>
                    <a href="companies.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
                        <i class="fas fa-building-columns w-5 text-center"></i>
                        <span>Corporate Clients</span>
                    </a>
                                        <div class="pt-4 mt-4 border-t border-slate-800/80">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Administration</p>
                        <a href="users.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
                            <i class="fas fa-users-gear w-5 text-center"></i>
                            <span>Staff & Client Logins</span>
                        </a>
                    </div>
                                                </div>
        </div>

        <!-- User Footer -->
        <div class="p-4 border-t border-slate-800/80 bg-slate-900/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-sm shrink-0">
                        S                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">System Administrator</p>
                        <p class="text-[11px] text-slate-400 capitalize">admin</p>
                    </div>
                </div>
                <a href="logout.php" title="Sign Out" class="text-slate-400 hover:text-red-400 p-2 rounded-lg transition">
                    <i class="fas fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 ml-64 flex flex-col">
        <!-- Top Header -->
        <header class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-20 px-8 flex items-center justify-between">
            <div class="flex items-center text-sm text-slate-500">
                <span class="font-semibold text-slate-800">Workspace</span>
                <i class="fas fa-chevron-right text-[10px] mx-2 text-slate-400"></i>
                <span class="capitalize">companies</span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full font-semibold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> VDP Engine Ready
                </span>
                <a href="new_order.php" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition">
                    + Quick Order
                </a>
            </div>
        </header>

        <main class="p-8 flex-1">

<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Corporate & Microfinance Clients</h1>
    <p class="text-sm text-slate-500">Store company logos, headers, and registration info for instant auto-fill on templates.</p>
</div>



<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 h-fit">
        <h2 class="font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Register New Client</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Company Name *</label>
                <input type="text" name="company_name" required placeholder="e.g., Lanka Micro Credit (Pvt) Ltd" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tagline / Sub-header</label>
                <input type="text" name="tagline" placeholder="e.g., Licensed Microfinance Institution" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Address (Printed on Headers)</label>
                <textarea name="address" rows="2" placeholder="No. 120, Galle Road, Colombo 03" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Hotline / Phone</label>
                    <input type="text" name="phone" placeholder="011-2345678" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Reg. Number</label>
                    <input type="text" name="reg_no" placeholder="PV-002345" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm outline-none">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Official Logo (PNG)</label>
                    <input type="file" name="logo" accept="image/*" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Brand Color</label>
                    <input type="color" name="brand_color" value="#4f46e5" class="w-full h-10 rounded-xl border border-slate-200 cursor-pointer">
                </div>
            </div>
            <button type="submit" name="save_company" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-md shadow-indigo-600/20 transition">
                Save Client Profile
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 h-fit">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3.5">
                                            <img src="uploads/logos/logo_1797334844_672.jpg" class="w-14 h-14 object-contain border border-slate-100 rounded-xl p-1.5 bg-white">
                                        <div>
                        <h3 class="font-bold text-slate-900 leading-snug">Laya Botanicals (Pvt) Ltd</h3>
                        <p class="text-xs text-slate-400">Trusted Microfinance Company</p>
                    </div>
                </div>
                <a href="?delete=2" onclick="return confirm('Delete this company?')" class="text-slate-300 hover:text-red-500 transition">
                    <i class="fas fa-trash-can"></i>
                </a>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <p><i class="fas fa-location-dot w-4 text-slate-400"></i> Panadura</p>
                <div class="flex justify-between">
                    <span><i class="fas fa-phone w-4 text-slate-400"></i> 0773003006</span>
                    <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">No Reg</span>
                </div>
            </div>
        </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3.5">
                                            <img src="uploads/logos/logo_1797332238_979.jpg" class="w-14 h-14 object-contain border border-slate-100 rounded-xl p-1.5 bg-white">
                                        <div>
                        <h3 class="font-bold text-slate-900 leading-snug">Kapital Life</h3>
                        <p class="text-xs text-slate-400">Microfinance Company</p>
                    </div>
                </div>
                <a href="?delete=1" onclick="return confirm('Delete this company?')" class="text-slate-300 hover:text-red-500 transition">
                    <i class="fas fa-trash-can"></i>
                </a>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <p><i class="fas fa-location-dot w-4 text-slate-400"></i> Bandaragama</p>
                <div class="flex justify-between">
                    <span><i class="fas fa-phone w-4 text-slate-400"></i> -</span>
                    <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">No Reg</span>
                </div>
            </div>
        </div>
                    </div>
</div>

        </main>
        <footer class="px-8 py-4 border-t border-slate-200/70 text-xs text-slate-400 flex justify-between">
            <span>SmartPrint MIS Pro &bull; Automated Corporate & Microfinance Print System</span>
            <span>VPS CloudPanel Edition</span>
        </footer>
    </div>
</div>
</body>
</html>

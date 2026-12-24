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
                
                                    <a href="index.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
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
                    <a href="companies.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-400 hover:bg-slate-800/70 hover:text-white">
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
                <span class="capitalize">index</span>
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

<div class="flex justify-between items-end mb-8">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Production Overview</h1>
        <p class="text-sm text-slate-500 mt-1">Welcome back, System Administrator. Here's your live print floor activity.</p>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Active Orders</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">3</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fas fa-print"></i>
            </div>
        </div>
        <p class="text-xs text-amber-600 font-semibold mt-4"><i class="fas fa-clock mr-1"></i> In production pipeline</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Corporate Clients</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">2</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                <i class="fas fa-building-columns"></i>
            </div>
        </div>
        <p class="text-xs text-indigo-600 font-semibold mt-4">Microfinance & Banks</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Master Templates</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">2</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-lg">
                <i class="fas fa-wand-magic-sparkles"></i>
            </div>
        </div>
        <p class="text-xs text-violet-600 font-semibold mt-4">VDP Ready Layouts</p>
    </div>

    <div class="bg-gradient-to-br from-indigo-600 to-violet-700 p-6 rounded-2xl text-white shadow-lg shadow-indigo-600/20">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-indigo-200">Total Units Ordered</p>
                <p class="text-3xl font-extrabold mt-2">504</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-lg">
                <i class="fas fa-copy"></i>
            </div>
        </div>
        <p class="text-xs text-indigo-100 font-medium mt-4">Cards, CO Books & Registers</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Orders Table -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-bold text-slate-900">Recent Bulk Print Orders</h2>
            <a href="orders.php" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">View All Queue &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-6">Order ID</th>
                        <th class="py-3.5 px-6">Client Company</th>
                        <th class="py-3.5 px-6">Items / Qty</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                                        <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-indigo-600">ORD-261224-329</span>
                                                        <span class="block text-xs text-slate-400">2026-12-24</span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-700">2</span>
                            <span class="text-xs text-slate-400">units (1 types)</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Pending                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="orders.php?view=6" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold transition">
                                Open
                            </a>
                        </td>
                    </tr>
                                        <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-indigo-600">ORD-261215-968</span>
                                                        <span class="block text-xs text-slate-400">2026-12-15</span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-700">2</span>
                            <span class="text-xs text-slate-400">units (1 types)</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Pending                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="orders.php?view=5" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold transition">
                                Open
                            </a>
                        </td>
                    </tr>
                                        <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-indigo-600">ORD-261215-410</span>
                                                        <span class="block text-xs text-slate-400">2026-12-15</span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-700">500</span>
                            <span class="text-xs text-slate-400">units (1 types)</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Pending                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="orders.php?view=4" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold transition">
                                Open
                            </a>
                        </td>
                    </tr>
                                                        </tbody>
            </table>
        </div>
    </div>

    <!-- Category Breakdown Chart -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
        <div>
            <h2 class="font-bold text-slate-900 mb-1">Volume by Print Category</h2>
            <p class="text-xs text-slate-400 mb-6">Total ordered units across categories</p>
                            <canvas id="catChart" height="220"></canvas>
                    </div>
        <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between text-xs text-slate-500">
            <span>Auto-Imposition Engine</span>
            <span class="font-bold text-emerald-600">Active (N-Up)</span>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('catChart'), {
    type: 'doughnut',
    data: {
        labels: ["Loan Card"],
        datasets: [{
            data: ["504"],
            backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'],
            borderWidth: 0
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '68%' }
});
</script>

        </main>
        <footer class="px-8 py-4 border-t border-slate-200/70 text-xs text-slate-400 flex justify-between">
            <span>SmartPrint MIS Pro &bull; Automated Corporate & Microfinance Print System</span>
            <span>VPS CloudPanel Edition</span>
        </footer>
    </div>
</div>
</body>
</html>

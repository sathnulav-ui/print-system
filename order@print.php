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
                    <a href="orders.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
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
                <span class="capitalize">orders</span>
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

<div class="flex flex-wrap justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Smart Production Queue & Print Launcher</h1>
        <p class="text-sm text-slate-500">Prioritized job queue, inline order editing, and N-Up imposition print launcher.</p>
    </div>
    <a href="new_order.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition">
        <i class="fas fa-plus mr-1.5"></i> New Bulk Order
    </a>
</div>



<!-- ==================== EDIT INCOMPLETE ORDER PANEL ==================== -->

<!-- ==================== ACTIVE ORDER WORKSPACE & PRINT LAUNCHER ==================== -->

<!-- ==================== SMART QUEUE FILTER TABS & SEARCH ==================== -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex flex-wrap justify-between items-center gap-4 bg-slate-50/50">
        <!-- Pipeline Stage Tabs -->
        <div class="flex flex-wrap gap-1.5">
                            <a href="?status=ALL" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-indigo-600 text-white shadow-sm">
                    <span>All Queue</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-white/20 text-white">3</span>
                </a>
                            <a href="?status=Pending" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Pending</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">3</span>
                </a>
                            <a href="?status=Pre-Press" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Pre-Press</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">0</span>
                </a>
                            <a href="?status=Printing" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Printing</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">0</span>
                </a>
                            <a href="?status=Finishing" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Finishing</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">0</span>
                </a>
                            <a href="?status=Ready" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Ready</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">0</span>
                </a>
                            <a href="?status=Delivered" class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <span>Delivered</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-slate-100 text-slate-500">0</span>
                </a>
                    </div>

        <!-- Instant Queue Search -->
        <div class="relative w-full md:w-64">
            <i class="fas fa-search absolute left-3.5 top-2.5 text-slate-400 text-xs"></i>
            <input type="text" id="queue-search" onkeyup="filterQueue()" placeholder="Search Order # or Company..." class="w-full border border-slate-200 rounded-xl pl-9 pr-3 py-1.5 text-xs bg-white outline-none focus:border-indigo-500">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table id="queue-table" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 text-slate-400 text-[11px] uppercase tracking-wider">
                    <th class="py-3.5 px-6">Order & Priority</th>
                    <th class="py-3.5 px-6">Company</th>
                    <th class="py-3.5 px-6">Production Progress</th>
                    <th class="py-3.5 px-6">Deadline</th>
                    <th class="py-3.5 px-6">Stage</th>
                    <th class="py-3.5 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                                <tr class="queue-row hover:bg-slate-50/80 transition">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-indigo-600">ORD-261224-329</span>
                                                    </div>
                        <span class="text-[11px] text-slate-400">Ordered: 2026-12-24</span>
                    </td>
                    <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                    <td class="py-4 px-6">
                        <div class="w-36">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                <span>0/1 items</span>
                                <span>2 pcs</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full transition-all" style="width: 0%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-xs font-medium text-slate-600">
                        <span class="text-slate-400">No deadline</span>                                            </td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                            Pending                        </span>
                    </td>
                    <td class="py-4 px-6 text-right space-x-1">
                        <a href="?view=6" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition">
                            Open & Print
                        </a>
                                                    <a href="?edit=6" class="inline-block bg-amber-50 hover:bg-amber-100 text-amber-700 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Edit Incomplete Order">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="?delete_order=6" onclick="return confirm('Delete this incomplete order?')" class="inline-block bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Delete Incomplete Order">
                                <i class="fas fa-trash"></i>
                            </a>
                                            </td>
                </tr>
                                <tr class="queue-row hover:bg-slate-50/80 transition">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-indigo-600">ORD-261215-968</span>
                                                    </div>
                        <span class="text-[11px] text-slate-400">Ordered: 2026-12-15</span>
                    </td>
                    <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                    <td class="py-4 px-6">
                        <div class="w-36">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                <span>0/1 items</span>
                                <span>2 pcs</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full transition-all" style="width: 0%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-xs font-medium text-slate-600">
                        <span class="text-slate-400">No deadline</span>                                            </td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                            Pending                        </span>
                    </td>
                    <td class="py-4 px-6 text-right space-x-1">
                        <a href="?view=5" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition">
                            Open & Print
                        </a>
                                                    <a href="?edit=5" class="inline-block bg-amber-50 hover:bg-amber-100 text-amber-700 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Edit Incomplete Order">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="?delete_order=5" onclick="return confirm('Delete this incomplete order?')" class="inline-block bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Delete Incomplete Order">
                                <i class="fas fa-trash"></i>
                            </a>
                                            </td>
                </tr>
                                <tr class="queue-row hover:bg-slate-50/80 transition">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-indigo-600">ORD-261215-410</span>
                                                    </div>
                        <span class="text-[11px] text-slate-400">Ordered: 2026-12-15</span>
                    </td>
                    <td class="py-4 px-6 font-semibold text-slate-800">Kapital Life</td>
                    <td class="py-4 px-6">
                        <div class="w-36">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                <span>0/1 items</span>
                                <span>500 pcs</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full transition-all" style="width: 0%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-xs font-medium text-slate-600">
                        <span class="text-slate-400">No deadline</span>                                            </td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                            Pending                        </span>
                    </td>
                    <td class="py-4 px-6 text-right space-x-1">
                        <a href="?view=4" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition">
                            Open & Print
                        </a>
                                                    <a href="?edit=4" class="inline-block bg-amber-50 hover:bg-amber-100 text-amber-700 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Edit Incomplete Order">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="?delete_order=4" onclick="return confirm('Delete this incomplete order?')" class="inline-block bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1.5 rounded-xl text-xs font-bold transition" title="Delete Incomplete Order">
                                <i class="fas fa-trash"></i>
                            </a>
                                            </td>
                </tr>
                                            </tbody>
        </table>
    </div>
</div>

<script>
function filterQueue() {
    const q = document.getElementById('queue-search').value.toLowerCase();
    document.querySelectorAll('.queue-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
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

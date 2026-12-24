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
                    <a href="new_order.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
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
                <span class="capitalize">new order</span>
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
    <h1 class="text-2xl font-extrabold text-slate-900">Create Bulk Corporate Print Order</h1>
    <p class="text-sm text-slate-500">Select the client company and add multiple stationery items. Serial numbers auto-continue from previous orders.</p>
</div>

<form method="POST" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200/80 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 pb-6 border-b border-slate-100">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Client Company *</label>
            <select id="company_select" name="company_id" required class="w-full border-2 border-indigo-200 rounded-xl px-4 py-2.5 text-sm bg-white font-semibold focus:border-indigo-600 outline-none">
                <option value="">-- Select Microfinance / Corporate Client --</option>
                                    <option value="1">Kapital Life</option>
                                    <option value="2">Laya Botanicals (Pvt) Ltd</option>
                            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Delivery Deadline</label>
            <input type="date" name="delivery_date" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Priority</label>
            <select name="priority" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm bg-white font-semibold">
                <option value="Normal">Normal Queue</option>
                <option value="Urgent">Urgent / Express</option>
            </select>
        </div>
        <input type="hidden" name="order_date" value="2026-12-24">
    </div>

    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-slate-900">Order Items Breakdown</h2>
            <button type="button" onclick="addRow()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                + Add Item Row
            </button>
        </div>

        <div id="items-container" class="space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200/80 item-row">
                <div class="md:col-span-5">
                    <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Template *</label>
                    <select name="template_id[]" onchange="fetchLastSerial(this)" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">-- Choose Template --</option>
                                                    <option value="5">
                                [Loan Card] Loan Card                             </option>
                                                    <option value="4">
                                [Loan Card] Loan Card Front                             </option>
                                            </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Quantity *</label>
                    <input type="number" name="quantity[]" value="500" min="1" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm font-bold">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Prefix</label>
                    <input type="text" name="serial_prefix[]" placeholder="LN-" class="prefix-inp w-full border border-slate-200 rounded-xl px-3 py-2 text-sm font-mono">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Start Serial</label>
                    <input type="number" name="serial_start[]" placeholder="1001" class="serial-inp w-full border border-slate-200 rounded-xl px-3 py-2 text-sm font-mono">
                </div>
                <div class="md:col-span-1 flex items-end">
                    <button type="button" onclick="this.closest('.item-row').remove()" class="w-full bg-red-50 hover:bg-red-100 text-red-600 py-2 rounded-xl text-xs font-bold transition">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Finishing & Binding Instructions</label>
        <textarea name="notes" rows="2" placeholder="e.g., 100 sheets per CO book, perforated, hard board cover..." class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm"></textarea>
    </div>

    <div class="flex justify-end pt-2">
        <button type="submit" name="submit_order" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg shadow-indigo-600/25 transition">
            Submit Bulk Order &rarr;
        </button>
    </div>
</form>

<script>
function addRow() {
    const container = document.getElementById('items-container');
    const newRow = container.querySelector('.item-row').cloneNode(true);
    newRow.querySelectorAll('input').forEach(inp => inp.value = inp.name === 'quantity[]' ? '500' : '');
    container.appendChild(newRow);
}

function fetchLastSerial(selectEl) {
    const companyId = document.getElementById('company_select').value;
    const templateId = selectEl.value;
    if (!companyId || !templateId) return;

    const row = selectEl.closest('.item-row');
    fetch(`new_order.php?ajax_last_serial=1&company_id=${companyId}&template_id=${templateId}`)
        .then(r => r.json())
        .then(data => {
            if (data.prefix) row.querySelector('.prefix-inp').value = data.prefix;
            if (data.next) row.querySelector('.serial-inp').value = data.next;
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

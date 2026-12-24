

<!-- ===================================================================== -->
<!--               NORMAL PAGE: CREATE & LIST MASTER TEMPLATES             -->
<!-- ===================================================================== -->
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
                    <a href="templates.php" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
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
                <span class="capitalize">templates</span>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';</script>



<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Master Print Templates</h1>
    <p class="text-sm text-slate-500">Upload a PDF/Image (with auto-size detection) or start directly with a Blank Canvas.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 h-fit">
        <h2 class="font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Create New Template</h2>
        <form id="create-tpl-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="pdf_rendered_data" id="pdf_rendered_data">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Template Name *</label>
                <input type="text" name="template_name" required placeholder="e.g., Microfinance Loan Card A5" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Category *</label>
                <select name="category" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                    <option value="Loan Card">Loan Card</option>
                    <option value="CO Book">CO Book (Collection Officer Book)</option>
                    <option value="Cash Register">Cash Register</option>
                    <option value="Receipt Book">Receipt / Voucher Book</option>
                    <option value="Savings Passbook">Savings Passbook</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Client Assignment</label>
                <select name="company_id" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm bg-white">
                    <option value="">Universal (All Companies Can Use)</option>
                                            <option value="1">Exclusive: Kapital Life</option>
                                            <option value="2">Exclusive: Laya Botanicals (Pvt) Ltd</option>
                                    </select>
            </div>

            <!-- Preset with Custom (Auto-Detect) -->
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Preset</label>
                    <select id="preset_select" name="paper_size" onchange="setPreset(this.value)" class="w-full border border-slate-200 rounded-xl px-2 py-2.5 text-xs bg-white font-semibold">
                        <option value="A5">A5 (148x210)</option>
                        <option value="A4">A4 (210x297)</option>
                        <option value="DL">Card (100x210)</option>
                        <option value="Custom">Custom (Auto)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Width (mm)</label>
                    <input type="number" step="0.1" id="w_mm" name="width_mm" value="148" placeholder="Auto" required class="w-full border border-slate-200 rounded-xl px-2.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Height (mm)</label>
                    <input type="number" step="0.1" id="h_mm" name="height_mm" value="210" placeholder="Auto" required class="w-full border border-slate-200 rounded-xl px-2.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Upload Base PDF or Image (Optional)</label>
                <input type="file" id="bg_file_input" name="bg_image" accept="image/*,.pdf" onchange="handleBaseFileSelect(this)" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs bg-slate-50">
                <p id="pdf-status-msg" class="text-[11px] text-indigo-600 font-semibold mt-1 hidden"></p>
            </div>

            <div class="space-y-2 pt-1">
                <button type="submit" id="create-tpl-btn" name="add_template" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-md transition">
                    Upload & Open Full Studio &rarr;
                </button>
                <button type="submit" name="add_blank_template" formnovalidate onclick="return validateBlankStart()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 font-bold py-2.5 rounded-xl text-xs transition flex items-center justify-center gap-1.5">
                    <i class="far fa-file"></i> Blank (Start with Empty Sheet)
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 h-fit">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700">Loan Card</span>
                    <span class="text-xs font-mono text-slate-400">212.30&times;298.90mm</span>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Loan Card</h3>
                <div class="flex items-center justify-between text-xs text-slate-500 mt-1.5">
                    <span>
                        <i class="fas fa-globe text-emerald-500 mr-1"></i> Universal                    </span>
                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-semibold">4 layers</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                <a href="?delete_template=5" onclick="return confirm('Delete this template permanently?')" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fas fa-trash-can mr-1"></i> Delete
                </a>
                <a href="?edit_fields=5" class="bg-slate-900 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fas fa-expand mr-1.5"></i> Open Full Studio
                </a>
            </div>
        </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700">Loan Card</span>
                    <span class="text-xs font-mono text-slate-400">210.70&times;148.40mm</span>
                </div>
                <h3 class="font-bold text-slate-900 text-base">Loan Card Front</h3>
                <div class="flex items-center justify-between text-xs text-slate-500 mt-1.5">
                    <span>
                        <i class="fas fa-globe text-emerald-500 mr-1"></i> Universal                    </span>
                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-semibold">6 layers</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                <a href="?delete_template=4" onclick="return confirm('Delete this template permanently?')" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fas fa-trash-can mr-1"></i> Delete
                </a>
                <a href="?edit_fields=4" class="bg-slate-900 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fas fa-expand mr-1.5"></i> Open Full Studio
                </a>
            </div>
        </div>
                    </div>
</div>

<script>
function setPreset(val) {
    const wInp = document.getElementById('w_mm');
    const hInp = document.getElementById('h_mm');
    if (val === 'A5') { wInp.value = 148; hInp.value = 210; }
    else if (val === 'A4') { wInp.value = 210; hInp.value = 297; }
    else if (val === 'DL') { wInp.value = 100; hInp.value = 210; }
    else if (val === 'Custom') {
        wInp.value = '';
        hInp.value = '';
        const fileInp = document.getElementById('bg_file_input');
        if (fileInp.files.length > 0) handleBaseFileSelect(fileInp);
    }
}

function validateBlankStart() {
    const name = document.querySelector('input[name="template_name"]').value.trim();
    const w = parseFloat(document.getElementById('w_mm').value);
    const h = parseFloat(document.getElementById('h_mm').value);
    if (!name) { alert('Please enter a Template Name first.'); return false; }
    if (!w || !h) { alert('Please select a Preset or enter custom Width & Height (mm) for the blank sheet.'); return false; }
    return true;
}

async function handleBaseFileSelect(input) {
    const file = input.files[0];
    const statusEl = document.getElementById('pdf-status-msg');
    const btn = document.getElementById('create-tpl-btn');
    const presetVal = document.getElementById('preset_select').value;
    const wInp = document.getElementById('w_mm');
    const hInp = document.getElementById('h_mm');
    document.getElementById('pdf_rendered_data').value = '';

    if (!file) {
        statusEl.classList.add('hidden');
        return;
    }

    if (file.type === 'application/pdf') {
        statusEl.classList.remove('hidden');
        statusEl.textContent = 'Reading PDF dimensions & rendering high-res canvas...';
        btn.disabled = true;

        const arrayBuffer = await file.arrayBuffer();
        const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
        const page = await pdf.getPage(1);

        const baseViewport = page.getViewport({ scale: 1.0 });
        const pdfWidthMm = +(baseViewport.width * 0.352778).toFixed(1);
        const pdfHeightMm = +(baseViewport.height * 0.352778).toFixed(1);

        if (presetVal === 'Custom' || !wInp.value || !hInp.value) {
            wInp.value = pdfWidthMm;
            hInp.value = pdfHeightMm;
        }

        const viewport = page.getViewport({ scale: 3.0 });
        const offCanvas = document.createElement('canvas');
        offCanvas.width = viewport.width;
        offCanvas.height = viewport.height;
        await page.render({ canvasContext: offCanvas.getContext('2d'), viewport }).promise;

        document.getElementById('pdf_rendered_data').value = offCanvas.toDataURL('image/png');
        statusEl.textContent = `Detected PDF Size: ${pdfWidthMm}mm × ${pdfHeightMm}mm. Ready!`;
        btn.disabled = false;
    } else if (file.type.startsWith('image/')) {
        const img = new Image();
        img.onload = function() {
            const imgWmm = +((img.width / 300) * 25.4).toFixed(1);
            const imgHmm = +((img.height / 300) * 25.4).toFixed(1);
            if (presetVal === 'Custom' || !wInp.value || !hInp.value) {
                wInp.value = imgWmm;
                hInp.value = imgHmm;
            }
            statusEl.classList.remove('hidden');
            statusEl.textContent = `Detected Image Size (300 DPI): ${imgWmm}mm × ${imgHmm}mm.`;
        };
        img.src = URL.createObjectURL(file);
    }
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

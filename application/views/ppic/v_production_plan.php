<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HMS - Advanced PPIC Warping Scheduler (5-Day Timeline)</title>
        <link href="<?= base_url('dist/css/bs5/bs5.css'); ?>" rel="stylesheet">
        <link href="<?= base_url('dist/css/fontaws6.5.css'); ?>" rel="stylesheet">
        <link href="<?= base_url('dist/css/vis-timeline-graph2d.min.css'); ?>" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="<?= base_url('plugins/daterangepicker/daterangepicker.css'); ?>" />
        <style>
            :root {
                --bg-body: #f1f5f9;
                --card-bg: #ffffff;
                --card-inner: #f8fafc;
                --text-main: #0f172a;
                --text-muted: #64748b;
                --teal: #0d9488;
                --teal-light: #ccfbf1;
                --gold: #d97706;
                --rose: #e11d48;
                --emerald: #059669;
                --sky: #0284c7;
                --border-color: #cbd5e1;
                --sidebar-width: 300px;
                --sidebar-width-collapsed: 15px;
            }

            body {
                background-color: var(--bg-body);
                color: var(--text-main);
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 0.8rem;
                min-height: 100vh;
                overflow-x: hidden;
            }

            .hms-header {
                background: #ffffff;
                border-bottom: 2px solid var(--teal);
                padding: 10px 20px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            }

            .panel-box {
                background-color: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 12px;
                height: calc(100vh - 120px);
                display: flex;
                flex-direction: column;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            }

            .panel-title {
                font-weight: 700;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 10px;
                padding-bottom: 6px;
                border-bottom: 1px solid var(--border-color);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            /* MO LIST STYLES */
            .mo-scroll-container {
                overflow-y: auto;
                flex-grow: 1;
                padding-right: 4px;
            }

            .mo-card {
                background: var(--card-inner);
                border: 1px solid var(--border-color);
                border-left: 4px solid var(--sky);
                border-radius: 6px;
                padding: 8px 10px;
                margin-bottom: 8px;
                cursor: grab;
                transition: all 0.2s;
            }

            .mo-card:hover {
                border-color: var(--teal);
                background: #ffffff;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
                transform: translateX(3px);
            }

            .mo-card:active {
                cursor: grabbing;
            }

            .mo-card.dragging {
                opacity: 0.3;
            }

            .mo-code {
                font-family: 'JetBrains Mono', monospace;
                font-weight: 700;
                color: var(--teal);
                font-size: 0.82rem;
            }

            /* GANTT CHART STYLES */
            .gantt-wrapper {
                overflow-x: auto;
                overflow-y: auto;
                flex-grow: 1;
                background: #ffffff;
                border: 1px solid var(--border-color);
                border-radius: 6px;
                position: relative;
                cursor: grab;
            }

            .gantt-wrapper:active {
                cursor: grabbing;
            }



            .gantt-row {
                display: flex;
                border-bottom: 1px solid var(--border-color);
                min-height: 58px;
                position: relative;
                width: max-content;
            }



            .gantt-lane {
                display: flex;
                position: relative;
                background-image: linear-gradient(to right, #f1f5f9 1px, transparent 1px);
            }

            .gantt-lane.drag-over {
                background-color: var(--teal-light);
            }

            .ganti-lembar{
                background: linear-gradient(90deg, #0284c7, #2563eb)!important;
            }
            .bongkar-pasang{
                background: linear-gradient(90deg, #6c6c80, #484858)!important;
            }

            .mesin-bar {
                border-radius: 5px;
                width: 160px;
                height: 90px;
                /*background: linear-gradient(to right, rgba(128,128,128,1), rgba(128,128,128,0));*/
                border: 2px solid #A9A9A9;
                color: #0D0C0C;
                padding: 3px;
                font-size: 0.68rem;
                font-family: 'JetBrains Mono', monospace;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-shadow: 0 2px 4px rgba(0,0,0,0.12);
                white-space: nowrap;
                transition: transform 0.1s;
            }

            .gantt-bar {
                border-radius: 5px;
                background: linear-gradient(90deg, #198754, #198754);
                border: 1px solid #1d4ed8;
                color: #ffffff;
                padding: 3px 8px;
                font-size: 0.68rem;
                font-family: 'JetBrains Mono', monospace;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-shadow: 0 2px 4px rgba(0,0,0,0.12);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                /*cursor: grab;*/
                transition: transform 0.1s;
            }

            .gantt-bar:active {
                /*cursor: grabbing;*/
            }

            .gantt-bar:hover {
                transform: scale(1.01);
                border-color: var(--gold);
                z-index: 8;
            }

            .gantt-bar.collision {
                background: linear-gradient(90deg, #dc2626, #ef4444) !important;
                border-color: #991b1b !important;
                animation: pulse-border 1.5s infinite;
            }

            /* DRAG GHOST STYLING */
            #drag-ghost {
                position: absolute;
                top: -1000px;
                left: -1000px;
                height: 44px;
                background: linear-gradient(90deg, rgba(2, 132, 199, 0.85), rgba(37, 99, 235, 0.85));
                border: 2px dashed #f59e0b;
                border-radius: 5px;
                color: #ffffff;
                font-family: 'JetBrains Mono', monospace;
                font-size: 0.7rem;
                font-weight: bold;
                padding: 4px 8px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
                pointer-events: none;
                z-index: 9999;
            }

            @keyframes pulse-border {
                0%, 100% {
                    box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4);
                }
                50% {
                    box-shadow: 0 0 0 6px rgba(220, 38, 38, 0);
                }
            }

            .kpi-card {
                background: var(--card-inner);
                border: 1px solid var(--border-color);
                border-radius: 6px;
                padding: 6px 12px;
            }

            .zoom-controls {
                display: flex;
                align-items: center;
                gap: 4px;
                background: var(--card-inner);
                padding: 2px 6px;
                border-radius: 6px;
                border: 1px solid var(--border-color);
            }



            /* PRINT STYLES */
            @media print {
                body {
                    background: white !important;
                    font-size: 10pt;
                }
                .btn, .zoom-controls, .no-print, #mo-col {
                    display: none !important;
                }
                .panel-box {
                    height: auto !important;
                    border: none !important;
                    box-shadow: none !important;
                }
                .hms-header {
                    border-bottom: 2px solid black !important;
                    padding: 0 0 10px 0 !important;
                }
                #gantt-col {
                    width: 100% !important;
                    flex: 0 0 100% !important;
                    max-width: 100% !important;
                }
                .gantt-wrapper {
                    overflow: visible !important;
                    border: 1px solid #000 !important;
                }
                .no-print {
                    display: none !important;
                }

            }



            /* YARN DEPLETION MARKER IN GANTT */
            .yarn-depleted-marker {
                position: absolute;
                top: 0;
                height: 60px;
                bottom: 0;
                width: 2px;
                background-color: #e11d48;
                z-index: 9;
                pointer-events: none;
                z-index: 10;
            }

            .yarn-depleted-badge {
                position: absolute;
                top: 2px;
                transform: translateX(-50%);
                background: #e11d48;
                color: white;
                font-size: 0.6rem;
                font-weight: bold;
                padding: 2px 6px;
                border-radius: 4px;
                white-space: nowrap;
                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                z-index: 10;
            }


            /* Kontainer utama progress bar (latar belakang abu-abu) */
            .progress-container {
                width: 100%;
                background-color: #e0e0e0;
                position: relative;
                height: 10px;
                overflow: hidden;
                border-radius: 15px;
            }

            /* Isian progress bar (warna biru) */
            .progress-bar {/* Ubah angka ini untuk mengatur persentase */
                height: 100%;
                background-color: #2196F3;
                transition: width 0.5s ease-in-out;
                border-radius: 15px 0 0 15px;
            }

            /* Teks persentase di tengah-tengah kontainer */
            .progress-text {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;     /* Mengetengahkan vertikal */
                justify-content: center;    /* Mengetengahkan horizontal */
                color: #333333;             /* Warna teks */
                font-weight: bold;
                font-family: sans-serif;
                font-size: 10px;
            }




            .sidebar {
                width: var(--sidebar-width);
                height: 100vh;
                /*background: linear-gradient(135deg, #1a1c2e 0%, #16181f 100%);*/
                transition: all 0.3s ease;
            }

            .sidebar.collapsed {
                width: var(--sidebar-width-collapsed);
            }
            .main-content {
                margin-left: var(--sidebar-width);
                background-color: #f8f9fa;
                /*                min-height: 100vh;
                                padding: 20px;*/
                width: 100%;
                transition: all 0.3s ease;
            }

            .collapsed~.main-content {
                margin-left: var(--sidebar-width-collapsed);
            }

            .toggle-btn {
                position: absolute;
                right: -15px;
                top: 20px;
                background: linear-gradient(135deg, #1a1c2e 0%, #16181f 100%);
                border-radius: 50%;
                width: 30px;
                height: 30px;
                border: none;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
                z-index: 9999;
                cursor: pointer;
                color : white;
                transition: transform 0.3s ease;
            }

            .collapsed .toggle-btn {
                transform: rotate(180deg);
            }

            .collapsed .hide-on-collapse {
                opacity: 0;
                visibility: hidden;
            }

            .dddr {
                z-index: -1 !important;
            }
            .vis-item.vis-background.negative {
                background: #e11d48;
            }
        </style>
    </head>

    <body>
        <!-- ELEMENT GHOST DRAG -->
        <div id="drag-ghost">
            <span id="ghost-id">MO</span>
            <span id="ghost-dur" class="text-warning">0m</span>
        </div>
        <!-- HEADER & KPI STRIP -->
        <header class="hms-header  no-print">
            <div class="d-flex justify-content align-items-center mb-2">
                <a href="#"onclick="history.back(); return false;">
                    <div class="fw-bold fs-6 text-white "style="background-color: black;border-radius: 50%; "><i class="fa-solid fa-arrow-left me-2"></i> </div>

                </a>
                <div>
                    <div class="fw-bold fs-6 text-dark text-uppercase">&nbsp;<i class="fa-solid fa-timeline text-teal me-2"></i>PRODUCTION PLANNING - <?= $departmen->nama ?? '' ?></div>

                </div>

            </div>
            <!-- METRICS STRIP -->
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="kpi-card d-flex justify-content-between align-items-center">
                        <span class="text-muted xsmall font-weight-bold">Total Antrean MO Terjadwal</span>
                        <span class="fw-bold text-dark" id="kpi-backlog">0 MO</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="kpi-card d-flex justify-content-between align-items-center">
                        <span class="text-muted xsmall font-weight-bold">Rata-rata Utilitas Mesin</span>
                        <span class="fw-bold text-teal" id="kpi-utilization">0%</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="kpi-card d-flex justify-content-between align-items-center">
                        <span class="text-muted xsmall font-weight-bold">Total Output Terjadwal</span>
                        <span class="fw-bold text-primary" id="kpi-output">0 Mtr</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <!--                        <button class="btn btn-sm btn-outline-warning text-dark border-warning fw-semibold btn-update-benang" type="button">
                                                    <i class="fa-solid fa-wand-magic-sparkles text-warning me-1"></i> Update Benang
                                                </button>-->
                        <button class="btn btn-sm btn-outline-success fw-semibold" onclick="exportToExcel()">
                            <i class="fa-solid fa-file-excel me-1"></i> Export Excel
                        </button>
                    </div>
                </div>
            </div>
        </header>
        <div class="d-flex p-2">

            <nav class="sidebar d-flex flex-column flex-shrink-0 position-fixed">
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="panel-box hide-on-collapse">
                    <div class="panel-title text-dark">
                        <span><i class="fa-solid fa-list-check text-warning me-2"></i>Daftar MO Warping</span>
                        <span class="badge bg-warning text-dark" id="mo-count">0 MO</span>
                    </div>

                    <!-- SEARCH & MULTI-FILTER ELEMENTS -->
                    <div class="mb-2 d-flex flex-column gap-1">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="searchInputMO" class="form-control border-start-0 ps-0" placeholder="Cari MO, Produk, MC, GB...">
                        </div>

                        <div class="row g-1">
                            <div class="col-6">
                                <select id="filterStatus" class="form-select form-select-sm" onchange="moList()">
                                    <option value="unassigned">Belum Terjadwal</option>
                                    <option value="" selected>Semua MO</option>
                                    <option value="assigned">Sudah Terjadwal</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select id="filterMachine" class="form-select form-select-sm" onchange="moList()">
                                    <option value="">Semua MC Target</option>
                                    <!-- Populated dynamically -->
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mo-scroll-container" id="mo-list">
                        <!-- MO ITEMS RENDERED HERE VIA JS -->
                    </div>
                </div>
            </nav>


            <!-- 2. ADVANCED GANTT CHART TIMELINE -->
            <main class="main-content">
                <div class="container-fluid">
                    <div class="panel-title text-dark">
                        <span>
                            <div class="input-group flex-nowrap">
                                <span  class="input-group-text dddr" id="addon-wrapping"><i class="fa-solid fa-chart-gantt text-teal me-2"></i></span>
                                <input type="text" class="form-control" name="tanggal" id="tanggal">
                            </div>
                        </span>
                        <div>
                            <span onclick="toBottom()"><i class="fa-solid fa-arrow-down me-2"></i>Bottom</span>
                        </div>
                        <div>
                            <span style="color: #1B13F5" onclick="refreshVis()"><i class="fa-solid fa-refresh text-warning me-2"></i>Refresh</span>
                        </div>
                        <div class="mo-card" style="border-left: 4px solid #1B13F5"
                             draggable="true" data-total_minute="30" data-tipe="break" data-nama_produk="Ganti Lembar" ondragstart="dragStartTimeBreak(event)" ondragend="dragEnd(event)">
                            <span style="color: #1B13F5"
                                  >Ganti Lembar</span>
                        </div>
                        <div class="mo-card" style="border-left: 4px solid #484858"
                             draggable = "true" data-total_minute="120" data-tipe="break" data-nama_produk="Bongkar Pasang" ondragstart="dragStartTimeBreak(event)" ondragend="dragEnd(event)">
                            <span style="color:#484858">
                                Bongkar Pasang</span>  
                        </div>

                        <!-- CONTROLS ZOOM (25% s/d 200%) -->
                        <div class="zoom-controls">
                            <span class="xsmall text-muted me-1 fw-bold">Zoom:</span>
                            <button class="btn btn-xs btn-outline-secondary py-0 px-2 zoomout" title="Zoom Out (-10%)"><i class="fa-solid fa-minus"></i></button>
                            <div class="input-group">
                                <input type="text" readonly id="zoom-level-text"  class="form-control form-control-sm" style="max-width: 40px;" value="0">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <!--<span class="xsmall fw-bold px-1 text-teal" id="zoom-level-text">0%</span>-->
                            <button class="btn btn-xs btn-outline-secondary py-0 px-2 zoomin"title="Zoom In (+10%)"><i class="fa-solid fa-plus"></i></button>
                            <!--<button class="btn btn-xs btn-outline-dark py-0 px-2 ms-1" onclick="resetZoom()" title="Reset Zoom (100%)"><i class="fa-solid fa-compress"></i></button>-->
                        </div>
                    </div>
                    <div id="visualization"></div>
                </div>
            </main>
        </div>

        <div class="modal fade" id="yarnMasterModalAll" tabindex="-1" aria-labelledby="yarnMasterModalAllLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">

                <div class="modal-content">
                    <div class="modal-header bg-teal text-white py-2">
                        <h6 class="modal-title fw-bold" id="yarnMasterModalAllLabel"><i class="fa-solid fa-boxes-stacked me-2"></i>Master Benang Aktif & Tanggal Naik Mesin</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-content p-3">
                        <p class="xsmall text-muted mb-2">Inputkan jenis benang, sisa stok benang (Kg), dan <strong>Tanggal & Waktu Naik</strong> benang ke mesin. Estimasi habis hanya dihitung untuk MO yang dikerjakan <strong>setelah tanggal/waktu naik tersebut</strong>.</p>
                        <form class="form-horizontal" method="POST" name="form-edit-mesin-all" id="form-edit-mesin-all" action="<?= base_url("ppic/productionplanning/updatemesin") ?>">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="table-light text-center xsmall">
                                    <tr>
                                        <th style="width: 110px;">Mesin</th>
                                        <th>Nama / Kode Benang Aktif</th>
                                        <th style="width: 130px;">Stok Benang (Kg)</th>
                                        <th style="width: 200px;">Waktu Naik Benang</th>
                                        <th style="width: 200px;">Estimasi Kapan Habis</th>
                                    </tr>
                                </thead>
                                <tbody id="yarn-master-tbody">
                                    <!-- POPULATED VIA JS -->
                                </tbody>
                            </table>
                            <button class="btn btn-sm btn-teal text-white btn-edit-mesin-all" style="background-color: var(--teal);">Simpan Master Benang</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="groupConesModal" tabindex="-1" aria-labelledby="groupConesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white py-2">
                    <h6 class="modal-title fw-bold" id="groupConesModalLabel">
                        <i class="fa-solid fa-layer-group text-warning me-2"></i>Group Cones Depletion Tracker - <span id="modal-target-machine" class="text-warning text-uppercase">MC4</span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="row g-3">
                        <div class="col-lg-5">
                            <div class="card border mb-2">
                                <div class="card-header bg-light fw-bold xsmall py-2 text-dark">
                                    <i class="fa-solid fa-boxes-stacked text-warning me-2"></i>1. Setup Creel Mesin
                                </div>
                                <div class="card-body p-2">
                                    <form method="POST" name="form-edit-mesin" id="form-edit-mesin" action="<?= base_url("ppic/productionplanning/updatemesin") ?>">
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <label class="form-label xsmall fw-bold mb-1">Ambil Stok</label>
                                                <button class="btn btn-xs btn-outline-primary" id="btn-get-stock"  type="button" ><i class="fa-solid fa-download me-1"></i>Check Stok</button>
                                            </div>
                                            <div class="col-8">
                                                <label class="form-label xsmall fw-bold mb-1">Tanggal Naik Benang</label>
                                                <input type="text" id="setup-tanggal" name="frm-time[]" class="form-control form-control-sm mono fw-bold text-primary">
                                                <input type="hidden" id="nama-benang" name="frm-bng[]">
                                                <input type="hidden" name="frm-mc[]" id="frm-mc" class="form-control form-control-sm" readonly>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label xsmall fw-bold mb-1">Total Cones Naik</label>
                                                <input type="number" id="setup-total-cones" class="form-control form-control-sm mono fw-bold text-primary" value="0" readonly>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label xsmall fw-bold mb-1">Berat Awal/Cone (Kg)</label>
                                                <input type="number" id="setup-weight-per-cone" class="form-control form-control-sm mono fw-bold text-secondary" value="0" readonly>
                                            </div>
                                            <div class="col-12">
                                                <div class="p-2 bg-light rounded border d-flex justify-content-between align-items-center">
                                                    <label for="setup-total-stock-input" class="xsmall fw-bold text-muted mb-0 me-2">
                                                        <i class="fa-solid fa-pen-to-square text-success me-1"></i>Total Berat Stock Awal (Kg):
                                                    </label>
                                                    <input type="number" name="frm-qty[]" id="setup-total-stock-input" class="form-control form-control-sm mono fw-bold text-success text-end"
                                                           style="width: 140px;" step="0.01" min="0" oninput="calculateGroupDepletion()">
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn btn-xs btn-outline-success"><i class="fa-solid fa-save me-1"></i>Generate</button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn btn-xs btn-outline-primary float-end" type="button" onclick="printPdf()"><i class="fa-solid fa-print me-1"></i>Print PDF</button>
                                            </div>
                                        </div> 
                                    </form>
                                </div>
                            </div>
                            <div class="card border">
                                <div class="card-header bg-light fw-bold xsmall py-2 text-dark d-flex justify-content-between align-items-center">
                                    <span><i class="fa-solid fa-list-check text-primary me-2"></i>2. Urutan MO Timeline</span>
                                    <!--<button class="btn btn-xs btn-outline-primary" onclick="loadMoFromScheduleToTracker()"><i class="fa-solid fa-rotate me-1"></i>Refresh Timeline MO</button>-->
                                </div>
                                <div class="card-body p-2">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered align-middle table-xs mb-2">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>MO</th>
                                                    <th>Jumlah Lembar</th>
                                                    <th>Target Consume (Kg)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="mo-input-tbody">
                                                <!-- POPULATED VIA JS AUTOMATICALLY FROM TIMELINE -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-2 bg-light rounded border d-flex justify-content-between align-items-center">
                                        <span class="xsmall fw-bold text-muted">Total Konsumsi Plan:</span>
                                        <span class="fw-bold text-danger mono" id="label-total-target">0,00 Kg</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card border mb-2">
                                <div class="card-header bg-light fw-bold xsmall py-2 text-dark">
                                    <i class="fa-solid fa-chart-line text-info me-2"></i>3. Detail Sisa per Cones Aktif Setiap MO
                                </div>
                                <div class="card-body p-2">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered table-striped align-middle table-xs mb-0">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>MO</th>
                                                    <th>Lembar</th>
                                                    <th>Total Consume (Kg)</th>
                                                    <th>Consume / Cones (Kg)</th>
                                                    <th>Sisa / Cones (Kg)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="mo-summary-tbody">
                                                <!-- POPULATED VIA JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card border">
                                <div class="card-header bg-light fw-bold xsmall py-2 text-dark">
                                    <i class="fa-solid fa-layer-group text-success me-2"></i>4. Ringkasan Stok Akhir per Group Cones
                                </div>
                                <div class="card-body p-2">
                                    <div class="table-responsive mb-2">
                                        <table class="table table-sm table-bordered align-middle table-xs mb-0">
                                            <thead class="table-dark text-center">
                                                <tr>
                                                    <th>Group Cones</th>
                                                    <th>Posisi Creel</th>
                                                    <th>Jml Cones</th>
                                                    <th>Sisa / Cones (Kg)</th>
                                                    <th>Total Sisa Group (Kg)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="group-summary-tbody">
                                                <!-- POPULATED VIA JS -->
                                            </tbody>
                                            <tfoot class="table-light fw-bold text-end">
                                                <tr>
                                                    <td colspan="2" class="text-start">TOTAL STOK AKHIR CREEL</td>
                                                    <td class="text-center mono" id="label-total-final-cones">0</td>
                                                    <td>-</td>
                                                    <td class="text-end text-success fs-6 mono" id="label-total-final-weight">0,00 Kg</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div class="alert alert-success p-2 mb-0 xsmall d-flex justify-content-between align-items-center">
                                        <span><i class="fa-solid fa-circle-check me-1"></i><strong>Verifikasi Balance:</strong> Stok Awal (<span id="verif-initial">0,00</span> Kg) - Total Konsumsi (<span id="verif-target">0,00</span> Kg)</span>
                                        <span class="fw-bold mono fs-6" id="label-balance-check">0,00 Kg</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view("admin/_partials/js.php") ?>
    <script src="<?= base_url('dist/js/bs5/bs5.bundle.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('dist/js/vis-timeline-graph2d.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('plugins/daterangepicker/daterangepicker.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('dist/js/html2canvas.js') ?>"></script>
    <script type="text/javascript">
                                                    function toBottom() {
                                                        window.scrollTo(0, document.body.scrollHeight);
                                                        window.scrollTo({
                                                            top: document.body.scrollHeight,
                                                            behavior: 'smooth'
                                                        });
                                                    }
                                                    function toggleSidebar() {
                                                        const sidebar = document.querySelector('.sidebar');
                                                        sidebar.classList.toggle('collapsed');
                                                    }

                                                    //            const LOCAL_STORAGE_KEY = "hms_productionplan_schedule_data";
                                                    var startDate = moment().subtract(1, "day").startOf('day').utcOffset('+07:00');
                                                    var endDate = moment().add(3, "day").endOf('day').utcOffset('+07:00');
                                                    let moData = [], mesinData = [], mesinDataVis = [], breaksDef, breaks = [], breaksStatus = {}, moDataCount = 0;
                                                    var timeline;
                                                    var items = new vis.DataSet();
                                                    var containerVis = document.getElementById('visualization');
                                                    // TIMELINE CONFIG: 5 HARI TOTAL (120 JAM)
                                                    const TOTAL_DAYS = 5;
                                                    const TOTAL_HOURS = TOTAL_DAYS * 24; // 120 Jam
                                                    const START_OFFSET_DAYS = -1; // Kemarin (-1 Hari) 
                                                    const YARN_KG_PER_METER = 0.005;
                                                    let yarnMaster = {};
                                                    // UKURAN BASE & STATE ZOOM (%)
                                                    const converMinute = ((minute) => {
                                                        var value = minute;
                                                        var units = {
                                                            "day": 24 * 60,
                                                            "hour": 60,
                                                            "min": 1
                                                        };
                                                        var result = [];
                                                        if (minute >= 1440) {
                                                            const rtf = new Intl.RelativeTimeFormat("en", {numeric: "auto"});
                                                            result.push(rtf.format(0 - Math.floor(minute / 1440), "day"));
                                                        } else {
                                                            for (var name in units) {
                                                                var p = Math.floor(value / units[name]);
                                                                if (p == 1)
                                                                    result.push(" " + p + " " + name);
                                                                if (p >= 2)
                                                                    result.push(" " + p + " " + name + "s");
                                                                value %= units[name];
                                                            }
                                                        }
                                                        return result;
                                                    });
                                                    // CALCULATE DURATION WITH DYNAMIC SETUP TIME
                                                    function calculateDurationMinutes(qty, isSameProductAsPrevious = false) {
                                                        const speedMetersPerMin = 700;
                                                        const setupTimeMinutes = isSameProductAsPrevious ? 15 : 45; // Setup lebih cepat jika produk sama
                                                        return Math.round((Number(qty) / speedMetersPerMin) + setupTimeMinutes);
                                                    }

                                                    const getMo = ((event) => {
                                                        return  $.ajax({
                                                            url: "<?php echo base_url(); ?>ppic/productionplanning/get_mo",
                                                            type: "GET",
                                                            data: {
                                                                dept: "<?= $dep ?>",
                                                                value: $("#searchInputMO").val(),
                                                                status: $("#filterStatus").val(),
                                                                mesin: $("#filterMachine").val()
                                                            }

                                                        });
                                                    });
                                                    const getItems = (() => {
                                                        return  $.ajax({
                                                            url: "<?php echo base_url(); ?>ppic/productionplanning/get_items",
                                                            type: "POST",
                                                            data: {
                                                                dept: "<?= $dep ?>",
                                                                start: startDate.format("YYYY-MM-DD").toString(),
                                                                end: endDate.format("YYYY-MM-DD").toString()
                                                            }

                                                        });
                                                    });
                                                    const MIN_ZOOM_MS = 1000 * 60 * 60; // 1 Hour (100% Zoom / closest look)
                                                    const MAX_ZOOM_MS = 1000 * 60 * 60 * 48; // 1 Year (0% Zoom / widest look)
                                                    const setTimeline = (() => {
                                                        //moment.tz("America/New_York"); 
                                                        var options = {
                                                            format: {
                                                                majorLabels: function (date, scale, step) {
                                                                    return moment(date).locale("id").format('dddd, DD MMMM YYYY');
                                                                }
                                                            },
                                                            maxHeight: '100VH',
                                                            verticalScroll: true,
                                                            zoomKey: 'ctrlKey',
                                                            stack: false,
                                                            editable: true,
                                                            start: startDate.toDate(),
                                                            end: endDate.toDate(),
                                                            min: startDate.toDate(), // Cannot scroll before today
                                                            max: endDate.toDate(),
                                                            zoomMin: MIN_ZOOM_MS, // Min zoom: 1 hour
                                                            zoomMax: MAX_ZOOM_MS, // Max zoom: 24 hours
                                                            stackSubgroups: false,
                                                            orientation: "top",
                                                            template: function (it, element, data) {
                                                                let ctn = "";
                                                                switch (it.tipe) {
                                                                    case "box" :
                                                                        let style = "";
                                                                        if (it.status == 'draft')
                                                                            style = " background : #B29E1E;";
                                                                        ctn = `<div class="gantt-bar" style='${style}'>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                       <a href="<?= base_url('manufacturing/mO/edit') ?>/${it.enc_kode}" target="_blank">
                                                            <span style="color:#ffffff; text-decoration:underline; text-decoration-color: #000000;">${it.kode}</span>
                                                        </a>
                                                    <span style="font-size:0.6rem; opacity:0.9;" title="Waktu Operasi">${it.start_time} - ${it.finish_time}</span>
                                                        </div>
                                                        <div class="text-truncate fw-semibold" style="font-size:0.65rem;" title="${it.nama_produk}">${it.nama_produk}</div>
                                                        <div class="d-flex justify-content-between align-items-center text-light" style="font-size:0.6rem;">
                                                        <span><i class="fa-solid fa-cube me-1"></i>${Number(it.qty).toLocaleString()} ${it.uom}</span>
                                                            <span class="badge bg-dark bg-opacity-50 text-warning" title="">
                                                        <i class="fa-regular fa-clock me-1"></i>${it.duration}
                                                    </span>
                                                    </div>
                                                            
                                                            </div>
                                                            <div class="progress-container">
                                                                                <div class="progress-bar" style="width:${it.progress}%"></div>
                                                                                <div class="progress-text">${it.progress}%</div>
                                                                            </div>
                                                                                `;
                                                                        break;
                                                                    case "break-bng":
                                                                        ctn = `<!-- <div class="yarn-depleted-marker">
    
                                                            </div>
                                                            <div class="yarn-depleted-badge">
                                                            <i class="fa-solid fa-triangle-exclamation me-1"></i>YARN DEPLETED
                                                            </div> -->`;
                                                                        break;
                                                                    default :
                                                                        let nm = it.nama_produk.toLowerCase();
                                                                        nm = nm.replaceAll(" ", "-");
                                                                        ctn = `<div class="gantt-bar ${nm}" title="${it.nama_produk}">
                                                <div class="d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold">${it.nama_produk}</span>
                                                                </div>
                                                 `;
                                                                }
                                                                return ctn;
                                                            },
                                                            groupTemplate: function (gr) {
                                                                return `<div class="mesin-bar mesin-bar-${gr.devid_esp}" >
                                                          <div class="d-flex justify-content-between align-items-center">
                                                          <span class="fw-bold">${gr.content}</span>
                                                                  <div class="d-flex gap-1">
                                                                  <button class="btn btn-xs text-warning p-0" onclick="openGroupConesModal('${gr.id}',event)" 
                                                                    data-lokasi="${gr.lokasi_stock}" data-mc="${gr.id}"  data-benang="${gr.benang}" data-lokasi="${gr.lokasi_stock}"  data-qty="${gr.qty}"  data-time="${gr.time}"  data-est="${gr.est}"
                                                                     title="Group Cones Tracker">
                                                                    <i class="fa-solid fa-layer-group"></i>
                                                                    </button>
                                                                                        </div>
                                                                  </div>
                                                                  
                                                                <div class="text-truncate fw-semibold" style="font-size:0.65rem;" title="${gr.benang}">${gr.benang}</div>
                                                                  <div>
                                                                    <i class="fa-solid fa-clock me-1"></i><span class="fw-bold">${(gr.benang !== '') ? gr.time : ''}</span>
                                                                    </div>
                                                                <div class="d-flex justify-content-between align-items-center" style="font-size:0.6rem;">
                                                                <span><i class="fa-solid fa-cube me-1"></i>${gr.qty} KG &nbsp;</span>
                                                                <span class="text-muted" id="load-${gr.id}">0%</span>    
                                                                    
                                                                          </span>
                                                    </div>
                                                            </div>
                                                                    `;
                                                            },
                                                            onAdd: async function (item, callback) {
                                                                item.end = moment(item.start).add(item.total_minute, "minutes");
                                                                item.start = moment(item.start);
                                                                var overlaps = await overlapCheck(item);
                                                                if (overlaps.length > 0) {
                                                                    alert_notify("fa fa-warning", "Time slot is already booked!", "danger", function () {}, 500);
                                                                    callback(null); // Cancel the drag/move action
                                                                } else {
                                                                    switch (item.tipe) {
                                                                        case "box":
                                                                            const resp = await save({
                                                                                mcid: [item.group],
                                                                                kode: [item.kode],
                                                                                start: [item.start.format("YYYY-MM-DD HH:mm:ss").toString()],
                                                                                finish: [item.end.format("YYYY-MM-DD HH:mm:ss").toString()],
                                                                                start_old: [item.start_time],
                                                                                finish_old: [item.finish_time],
                                                                                mcid_old: [item.mc_id],
                                                                                total_minute: [item.total_minute],
                                                                                tipe: item.tipe,
                                                                                nama: [item.nama_produk]
                                                                            });
                                                                            items.remove(item.kode);
                                                                            items.add({
                                                                                id: item.kode,
                                                                                enc_kode: resp.enc,
                                                                                progress: 0,
                                                                                group: item.group,
                                                                                start: item.start.toDate(),
                                                                                end: item.end.toDate(),
                                                                                nama_produk: item.nama_produk,
                                                                                uom: item.uom,
                                                                                qty: item.qty,
                                                                                duration: item.total_minute,
                                                                                kode: item.kode,
                                                                                start_time: item.start.toString(),
                                                                                finish_time: item.end.toString(),
                                                                                tipe: item.tipe,
                                                                                qty_target: item.qty_target,
                                                                                status: item.status

                                                                            });
                                                                            await moList();
                                                                            break;
                                                                        case undefined:
                                                                            break;
                                                                        default:
                                                                            await save({
                                                                                mcid: [item.group],
                                                                                kode: [item.id],
                                                                                start: [item.start.format("YYYY-MM-DD HH:mm:ss").toString()],
                                                                                finish: [item.end.format("YYYY-MM-DD HH:mm:ss").toString()],
                                                                                total_minute: [item.total_minute],
                                                                                tipe: item.tipe,
                                                                                nama: [item.nama_produk]
                                                                            });
                                                                            items.add({
                                                                                group: item.group,
                                                                                start: item.start.toDate(),
                                                                                end: item.end.toDate(),
                                                                                nama_produk: item.nama_produk,
                                                                                duration: item.total_minute,
                                                                                tipe: item.tipe,
                                                                                id: item.id,
                                                                            });
                                                                    }
//                                                        callback(item);
                                                                    timeline.redraw();
                                                                    $(`#card-${item.kode}`).removeClass('dragging');
                                                                    loadBebanMesin();
                                                                }

                                                            },
                                                            onRemove: async function (item, callback) {
                                                                item.kode = item.id;
                                                                if (item.tipe === 'break-bng')
                                                                    return false;
                                                                remove({kode: [item.kode]}).then(async rst => {
                                                                    //                                                    await moList();
                                                                    callback(item);
//                                                        refreshVis();
                                                                    loadBebanMesin();
                                                                }).catch((e) => {
                                                                    callback(null);
                                                                });
                                                            },
                                                            onMove: async function (item, callback) {
                                                                if (item.tipe === 'break-bng') {
                                                                    callback(null);
                                                                    return false;
                                                                }
                                                                var start = moment(item.start);
                                                                var end = moment(item.end);
                                                                let diffMinute = end.diff(start, "minutes");
                                                                var startTime = moment(item.start).format("YYYY-MM-DD HH:mm:ss").toString();
                                                                var finishTime = moment(item.end).format("YYYY-MM-DD HH:mm:ss").toString();
                                                                if ((item.finish_time !== finishTime) && (item.start_time === startTime)) {
//                                               

                                                                }
                                                                var tempStartTime = item.start_time;
                                                                item.start_time = startTime;
                                                                item.finish_time = finishTime;
                                                                item.total_minute = diffMinute;
                                                                var overlaps = await overlapCheck(item);
                                                                if (overlaps.length > 0) {
                                                                    var dffm = moment(item.end).diff(overlaps[0].start, "minutes");
                                                                    if (dffm > 0) {
                                                                        if (moment(item.start) < moment(tempStartTime)) {
                                                                            alert_notify("fa fa-warning", "Time slot is already booked!", "danger", function () {}, 500);
                                                                            callback(null); // Cancel the drag/move action
                                                                        } else {
                                                                            var itemSelected = items.get({
                                                                                filter: function (it) {
                                                                                    return moment(it.start) > moment(item.start) && it.group === item.group;
                                                                                }
                                                                            });
                                                                            itemSelected.forEach((itt, idx) => {
                                                                                var str = moment(itt.start).add(dffm, "minutes");
                                                                                var en = moment(itt.end).add(dffm, "minutes");
                                                                                itt.start = str.toDate();
                                                                                itt.end = en.toDate();
//                                                        itt.total_minute = parseInt(itt.total_minute) + dffm;
                                                                                itt.start_time = str.format("YYYY-MM-DD HH:mm").toString();
                                                                                itt.finish_time = en.format("YYYY-MM-DD HH:mm").toString();
                                                                                itemSelected[idx] = itt;
                                                                            });
                                                                            itemSelected.push(item);
                                                                            await update(itemSelected).then(async rst => {
                                                                                callback(item);
                                                                                items.update(itemSelected);
                                                                                timeline.redraw();
                                                                                await moList();
                                                                            }).catch(e => {
                                                                                callback(null);
                                                                            });
                                                                        }
                                                                    }
                                                                } else {
                                                                    item.kode = item.id;
                                                                    await update([item]).then(async rst => {
                                                                        callback(item);
                                                                        await moList();
                                                                    }).catch(e => {
                                                                        callback(null);
                                                                    });
                                                                }
                                                            }

                                                        };
                                                        // Create a Timeline
                                                        timeline = new vis.Timeline(containerVis, items, options);
                                                        timeline.setGroups(mesinDataVis);
                                                        timeline.moveTo(new Date(), {animation: false});
                                                        setTimelineItems();
                                                        timeline.redraw();
                                                        timeline.on('rangechanged', () => {
                                                            const currentWindow = timeline.getWindow();
                                                            const currentDuration = currentWindow.end.valueOf() - currentWindow.start.valueOf();
                                                            let calculatedFactor = (MAX_ZOOM_MS - currentDuration) / (MAX_ZOOM_MS - MIN_ZOOM_MS);
                                                            // Constrain boundaries between 0 and 100
                                                            let percentage = Math.max(0, Math.min(100, calculatedFactor * 100));
                                                            percentage = percentage.toFixed(),
                                                                    document.getElementById('zoom-level-text').value = `${percentage}`;
                                                        });
                                                    });
                                                    const getBreaks = ((it) => {
                                                        const gets = breaks.filter((brk, idx) => {
                                                            if (brk.group !== it.mc_id) {
                                                                return false;
                                                            }
                                                            var str = moment(it.start_time);
                                                            var end = moment(it.finish_time);
                                                            var p = JSON.parse(breaksDef);
//                                                console.log(`${it.qty_target} -- ${brk.qty_kg}`);
                                                            if (moment(p[idx].start) < end) {
                                                                var mntEnd = hitungHabisBng(str, end, it.qty_target, brk.qty_kg);
                                                                if ((brk.qty_kg - it.qty_target) < 0) {
                                                                    if (mntEnd < 0)
                                                                        brk.start = str;
                                                                    else
                                                                        brk.start = str.add(mntEnd, "minute");

                                                                    brk.qty_kg -= it.qty_target;
                                                                    return true;
                                                                }
                                                                brk.qty_kg -= it.qty_target;
                                                                return false;
                                                            }
                                                            return false;
                                                        });
                                                        return gets;
                                                    });
                                                    const overlapCheck = ((item) => {
                                                        if (item.tipe === 'break-bng')
                                                            return false;
                                                        var overlaps = items.get({
                                                            filter: function (exs) {
                                                                if (exs.tipe === 'break-bng')
                                                                    return false;
                                                                if (exs.id === item.id)
                                                                    return false;
                                                                if (exs.group !== item.group)
                                                                    return false;
                                                                exs.end = moment(exs.end);
                                                                exs.start = moment(exs.start);
                                                                if (item.end > exs.start && item.end <= exs.end) {
                                                                    return true;
                                                                }
                                                                if (item.start > exs.start && item.start < exs.end) {
                                                                    return true;
                                                                }
                                                                if (exs.start > item.start && exs.start < item.start) {
                                                                    return true;
                                                                }
                                                                if (exs.end > item.start && exs.end < item.end) {
                                                                    return true;
                                                                }

                                                            }
                                                        });
                                                        return overlaps;
                                                    });
                                                    const setTimelineItems = (async () => {
                                                        items.clear();
                                                        await getItems().then(resp => {
                                                            resp.data.forEach(it => {
                                                                var persenProgress = 0;
                                                                if (it.tipe === 'box') {
                                                                    let hsl = (it.qty_hasil / it.qty) * 100;
                                                                    persenProgress = hsl.toFixed();
                                                                }
                                                                let drt = converMinute(it.total_minute);
                                                                items.add({
                                                                    id: it.kode,
                                                                    enc_kode: it.enc_kode,
                                                                    progress: persenProgress,
                                                                    group: it.mc_id,
                                                                    start: it.start_time,
                                                                    end: it.finish_time,
                                                                    nama_produk: it.nama_produk,
                                                                    uom: it.uom,
                                                                    qty: it.qty,
                                                                    duration: drt,
                                                                    kode: it.kode,
                                                                    start_time: it.start_time,
                                                                    finish_time: it.finish_time,
                                                                    total_minute: it.total_minute,
                                                                    tipe: it.tipe,
                                                                    qty_target: it.qty_target,
                                                                    status: it.status
                                                                });
                                                                if (it.tipe === 'box') {

                                                                    getBreaks(it).forEach(brk => {
                                                                        items.add({
                                                                            id: `${brk.id}-${it.kode}`,
                                                                            group: brk.group,
                                                                            start: brk.start,
                                                                            end: it.finish_time,
                                                                            tipe: brk.tipe,
                                                                            type: "background",
                                                                            className: "negative"
                                                                        });
                                                                        breaksStatus[brk.group] = moment(brk.start).format("YYYY-MM-DD HH:mm").toString();
                                                                    });
                                                                }
                                                            });
                                                        });
                                                        //                                                breaks.forEach(brk => {
                                                        //
                                                        //                                                });
                                                        loadBebanMesin();
                                                    });
                                                    const hitungHabisBng = ((start, end, kg_target, qty_kg) => {
                                                        var minutesPassed = end.diff(start, 'minutes');
//                                             console.log(`minute : ${minutesPassed} , kg target : ${kg_target}, qty_kg : ${qty_kg}`);
                                                        var kgPerMenit = kg_target / minutesPassed;
                                                        kgPerMenit = kgPerMenit.toFixed(2);
                                                        var mnt = qty_kg / kgPerMenit;
                                                        if (mnt === Infinity)
                                                            mnt = 0;
//                                                                                    console.log(`minute : ${minutesPassed} , kg/menit : ${kgPerMenit}, hasil : ${mnt}`);
                                                        return Math.round(mnt);
                                                    });
//                                        const setMes
                                                    function populateMachineFilter() {
                                                        const filterEl = document.getElementById('filterMachine');
                                                        if (!filterEl)
                                                            return;
                                                        filterEl.innerHTML = '<option value="">Semua MC Target</option>';
                                                        mesinDataVis.forEach(mc => {
                                                            filterEl.innerHTML += `<option value="${mc.id}">${mc.content}</option>`;
                                                        });
                                                        filterEl.innerHTML += `<option value="UNASSIGNED">UNASSIGNED</option>`;
                                                    }

                                                    const getMesin = (() => {
                                                        $.ajax({
                                                            url: "<?php echo base_url(); ?>ppic/productionplanning/get_mesin",
                                                            type: "GET",
                                                            data: {
                                                                dept: "<?= $dep ?>"
                                                            },
                                                            success: function (data) {
                                                                mesinData = JSON.parse(JSON.stringify(data.data));
                                                                mesinDataVis = [];
                                                                breaks = [];
                                                                mesinData.forEach(mc => {
                                                                    mesinDataVis.push({
                                                                        id: mc.mc_id,
                                                                        content: mc.nama_mesin,
                                                                        time: mc.time,
                                                                        benang: mc.benang,
                                                                        est: mc.est,
                                                                        qty: mc.qty,
                                                                        devid_esp: mc.devid_esp,
                                                                        lokasi_stock: mc.lokasi_stock
                                                                    });
//                                                if (mc.benang != "") {
                                                                    if (mc.qty > 0) {
                                                                        breaks.push({
                                                                            group: mc.mc_id,
                                                                            start: moment(mc.time),
                                                                            tipe: "break-bng",
                                                                            content: "YARN DEPLETED",
                                                                            nm: "YARN DEPLETED",
                                                                            id: mc.ids,
                                                                            qty_max: parseFloat(mc.qty),
                                                                            qty_kg: parseFloat(mc.qty)
                                                                        });
                                                                    }
                                                                });
                                                                breaksDef = JSON.stringify([...breaks]);
                                                                refreshVis();
                                                                populateMachineFilter();
                                                                //                        renderGanttLanes();
                                                            }

                                                        });
                                                    });
                                                    const save = ((data) => {
                                                        return new Promise((resolve, reject) => {
                                                            $.ajax({
                                                                url: "<?php echo base_url(); ?>ppic/productionplanning/save_plan",
                                                                type: "post",
                                                                data: data,
                                                                success: (response) => resolve(response),
                                                                error: (error) => reject(0)

                                                            });
                                                        });
                                                    });
                                                    const update = ((data) => {
                                                        return new Promise((resolve, reject) => {
                                                            $.ajax({
                                                                url: "<?php echo base_url(); ?>ppic/productionplanning/update_plan",
                                                                type: "post",
                                                                data: {
                                                                    dt: data
                                                                },
                                                                success: (response) => resolve(1),
                                                                error: (error) => reject(0)

                                                            });
                                                        });
                                                    });
                                                    const remove = ((data) => {
                                                        return new Promise((resolve, reject) => {
                                                            $.ajax({
                                                                url: "<?php echo base_url(); ?>ppic/productionplanning/rmv_plan",
                                                                type: "post",
                                                                data: data,
                                                                success: (response) => resolve(1),
                                                                error: (error) => reject(0)

                                                            });
                                                        });
                                                    });
                                                    const dbounce = ((func, delay) => {
                                                        let timeout;
                                                        return function (...args) {
                                                            clearTimeout(timeout);
                                                            timeout = setTimeout(() => {
                                                                func.apply(this, args);
                                                            }, delay);
                                                        };
                                                    });
                                                    function dragEnd(e) {
                                                        e.target.classList.remove('dragging');
                                                    }

                                                    function zoomTimeline(deltaPercent) {
                                                        var crt = $("#zoom-level-text").val();
                                                        crt = parseInt(crt);
                                                        currentZoomLevel = Math.max(0, Math.min(100, crt + deltaPercent));
//                                            document.getElementById('zoom-level-text').innerText = `${currentZoomLevel}%`;
                                                        zoomTimelineToPercentage(currentZoomLevel);
                                                    }

                                                    function resetZoom() {
                                                        //                                        timeline.fit({animation: true});
                                                        timeline.moveTo(new Date(), {
                                                            scale: 0.5,
                                                            animation: {
                                                                duration: 1000, // 1 second animation
                                                                easingFunction: 'easeInOutQuad'
                                                            }
                                                        });
                                                        document.getElementById('zoom-level-text').innerText = '100%';
                                                        //                                        renderGanttHeader();
                                                        //                renderGanttLanes();
                                                    }
                                                    function dragStartTimeBreak(e) {
                                                        var data = e.target.dataset;
                                                        data.content = "New Task";
                                                        e.dataTransfer.setData('text', JSON.stringify(data));
                                                        e.target.classList.add('dragging');
                                                    }

                                                    function dragStart(e, moId) {
                                                        const mo = moData.find(m => m.kode === moId);
                                                        var data = e.target.dataset;
                                                        data.content = "New Task";
                                                        data.kode = moId;
                                                        e.dataTransfer.setData('text', JSON.stringify(data));
                                                        e.target.classList.add('dragging');
                                                    }

                                                    const moList = (async (event) => {
                                                        const moListEl = document.getElementById('mo-list');
                                                        moListEl.innerHTML = '';
                                                        const dt = await getMo(event);
                                                        moData = dt.data;
                                                        moDataCount = dt.count;
                                                        moData.forEach(mo => {
                                                            var nm = mo.reff_note;
                                                            var hslnm = nm.split(" | ");
                                                            const card = document.createElement('div');
                                                            card.className = 'mo-card';
                                                            card.draggable = true;
                                                            card.id = `card-${mo.kode}`;
                                                            card.ondragstart = (e) => dragStart(e, mo.kode);
                                                            card.ondragend = dragEnd;
                                                            if (mo.mc) {
                                                                card.style.borderLeftColor = '#059669'; // Emerald if scheduled
                                                            }
                                                            card.dataset.nama_produk = mo.nama_produk;
                                                            card.dataset.start_time = mo.start_time;
                                                            card.dataset.qty = mo.qty;
                                                            card.dataset.uom = mo.uom;
                                                            card.dataset.status = mo.status;
                                                            card.dataset.mc_id = mo.mc_id;
                                                            card.dataset.qty_target = mo.qty_target;
                                                            card.dataset.tipe = "box";
                                                            if (mo.speed_unit !== "") {
                                                                if (mo.speed_unit === "m/menit") {
                                                                    var hslMnt = parseFloat(mo.qty) / parseFloat(mo.speed);
                                                                } else {
                                                                    var hsl = parseFloat(mo.qty) / parseFloat(mo.speed);
                                                                    var hslMnt = hsl * 60;
                                                                }
                                                                hslMnt = hslMnt.toFixed();
//                                            console.log(`${mo.start_time} - ${mo.finish_time}`);
                                                                mo.finish_time = moment(mo.start_time).add(hslMnt, "minutes");
                                                            }
                                                            const diffInMinutes = moment(mo.finish_time).diff(moment(mo.start_time), 'minutes');
                                                            const durHoursFormatted = (diffInMinutes / 60).toFixed(1);
                                                            card.dataset.finish_time = mo.finish_time;
                                                            card.dataset.total_minute = diffInMinutes;
                                                            card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-1">
            <div>
            <span class="mo-code">${mo.kode} </span><span class="badge ${(mo.status === 'draft') ? 'bg-warning text-dark' : 'bg-success'} text-capitalize" style="font-size:0.6rem;">${mo.status}</span>
</div>
                
                <div>
                    ${(mo.total_minute != '0') ? `<span class="badge bg-success me-1" style="font-size:0.6rem">${mo.mc_id}</span>` : ''}
                    <span class="badge bg-secondary text-white" style="font-size:0.65rem" title="Target Mesin Warping">
                        <i class="fa-solid fa-industry me-1"></i>${(mo.total_minute != '0') ? mo.mc : mo.mc_id}
                    </span>
                </div>
            </div>

            <div class="text-truncate fw-bold text-dark mb-1" style="font-size:0.75rem" title="${mo.nama_produk}">
                ${mo.nama_produk}
            </div>

            <div class="d-flex justify-content-between align-items-center text-muted xsmall mb-1">
                <span><i class="fa-solid fa-cube me-1 text-primary"></i>${Number(mo.qty).toLocaleString()} ${mo.uom}</span>
                <span class="text-dark fw-bold" title="Lama Pengerjaan">
                    <i class="fa-regular fa-clock me-1 text-warning"></i>${Number.isNaN(diffInMinutes) ? 0 : diffInMinutes}m (${isNaN(durHoursFormatted) ? 0 : durHoursFormatted}h)
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-1 border-top text-muted" style="font-size:0.65rem;">
                <span><i class="fa-solid me-1 text-info"></i>${hslnm[1] ?? ''} ${hslnm[2] ?? ''}</span>
                <span><i class="fa-solid fa-layer-group me-1 text-success"></i><b>${hslnm[4] ?? 'GB'}</b></span>
            </div>
        `;
                                                            moListEl.appendChild(card);
                                                        });
                                                        updateKPIs();
                                                        return new Promise((resolve, ) => {
                                                            resolve(1);
                                                        });
                                                    });
                                                    const searchMo = dbounce(moList, 700);
                                                    async function resetAllData() {
                                                        const dts = timeline.itemsData.get();
                                                        const mo = dts.map(dt => dt.kode);
                                                        if (mo.length > 0) {
                                                            if (confirm('Apakah Anda yakin ingin mengosongkan semua jadwal dan mengembalikan ke data awal?')) {
                                                                let rmv = await remove({kode: mo});
                                                                if (rmv == 1) {
                                                                    await moList();
                                                                    items.clear();
                                                                    timeline.redraw();
                                                                }

                                                                //                                                renderGanttBars();
                                                            }

                                                        }

                                                    }

                                                    function updateKPIs() {
                                                        const unassignedCount = moDataCount;
                                                        document.getElementById('mo-count').innerText = `${unassignedCount} MO`;
                                                    }

                                                    const loadBebanMesin = (() => {
                                                        var startDate = $('#tanggal').data('daterangepicker').startDate.format('YYYY-MM-DD HH:mm');
                                                        var endDate = $('#tanggal').data('daterangepicker').endDate.format('YYYY-MM-DD HH:mm');
                                                        var pjg = moment(endDate).diff(moment(startDate), "minute");
                                                        var totalMesin = mesinDataVis.length;
                                                        var ratamesin = 0;
                                                        mesinData.forEach(mc => {
                                                            var itm = items.get({
                                                                filter: function (item) {
                                                                    return item.group === mc.mc_id && item.tipe === 'box';
                                                                }
                                                            });
                                                            var totalMinute = 0;
                                                            itm.forEach(it => {
                                                                var mnt = moment(it.end).diff(moment(it.start), "minute");
                                                                totalMinute += mnt;
                                                            });
                                                            var hsl = (totalMinute / pjg) * 100;
                                                            ratamesin += hsl;
                                                            $(`#load-${mc.mc_id}`).html(hsl.toFixed(2) + "%");
                                                        });
                                                        var totalMeter = 0;
                                                        var totalMo = items.get({
                                                            filter: function (item) {
                                                                if (item.tipe === 'box') {
                                                                    totalMeter += parseInt(item.qty);
                                                                    return true;
                                                                }
                                                            }
                                                        });
                                                        document.getElementById('kpi-backlog').innerText = `${totalMo.length} MO`;
                                                        var rata2mesin = ratamesin / totalMesin;
                                                        document.getElementById('kpi-utilization').innerText = `${rata2mesin.toFixed(2)}%`;
                                                        document.getElementById('kpi-output').innerText = `${totalMeter.toLocaleString()} Mtr`;
                                                    });
                                                    const exportToExcel = (() => {
                                                        $.ajax({
                                                            url: "<?php echo base_url(); ?>ppic/productionplanning/export_excel",
                                                            type: "post",
                                                            data: {
                                                                dept: "<?= $dep ?>",
                                                                start: startDate.format("YYYY-MM-DD").toString(),
                                                                end: endDate.format("YYYY-MM-DD").toString()
                                                            },
                                                            success: function (resp) {
                                                                const link = document.createElement('a');
                                                                link.download = resp?.text_name;
                                                                link.href = resp?.data;
                                                                link.click();
                                                            }

                                                        });
                                                    });
                                                    const exportPdf = (() => {
                                                        $.ajax({
                                                            url: "<?= base_url('ppic/productionplanning/export_pdf') ?>",
                                                            type: "POST",
                                                            beforeSend: function (xhr) {
                                                                please_wait(function () {});
                                                            },
                                                            data: {
                                                                dept: "<?= $dep ?>",
                                                                start: startDate.format("YYYY-MM-DD").toString(),
                                                                end: endDate.format("YYYY-MM-DD").toString()
                                                            },
                                                            success: function (data) {
                                                                unblockUI(function () {});
                                                                window.open(data.url, "_blank").focus();
                                                            },
                                                            error: function (req, error) {
                                                                unblockUI(function () {
                                                                    setTimeout(function () {
                                                                        alert_notify('fa fa-close', req?.responseJSON?.message, 'danger', function () {});
                                                                    }, 500);
                                                                });
                                                            }
                                                        });
                                                    });
                                                    const printPdf = (() => {
                                                        var datas = [];
                                                        datas["setupTotalCones"] = $("#setup-total-cones").val();
                                                        datas["setupWeightPcone"] = $("#setup-weight-per-cone").val();
                                                        datas["setupTotalStock"] = $("#setup-total-stock-input").val();
                                                        datas["setupTanggal"] = $("#setup-tanggal").val();
                                                        datas["mo_2"] = [];
                                                        datas["target_2"] = [];
                                                        datas["lembar_2"] = [];
                                                        datas["mo_3"] = [];
                                                        datas["depisit_3"] = [];
                                                        datas["target_3"] = [];
                                                        datas["lembar_3"] = [];
                                                        datas["consume_3"] = [];
                                                        datas["sisa_3"] = [];
                                                        datas["label_4"] = [];
                                                        datas["pos_4"] = [];
                                                        datas["gcount_4"] = [];
                                                        datas["gweight_4"] = [];
                                                        datas["total_4"] = [];

                                                        $('input[name="2_mo\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["mo_2"].push(value);
                                                        });
                                                        $('input[name="2_target\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["target_2"].push(value);
                                                        });
                                                        $('input[name="2_lembar\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["lembar_2"].push(value);
                                                        });

                                                        $('input[name="3_mo\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["mo_3"].push(value);
                                                        });
                                                        $('input[name="3_depisit\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["depisit_3"].push(value);
                                                        });
                                                        $('input[name="3_target\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["target_3"].push(value);
                                                        });
                                                        $('input[name="3_lembar\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["lembar_3"].push(value);
                                                        });
                                                        $('input[name="3_consume\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["consume_3"].push(value);
                                                        });
                                                        $('input[name="3_sisa\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["sisa_3"].push(value);
                                                        });

                                                        $('input[name="4_label\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["label_4"].push(value);
                                                        });
                                                        $('input[name="4_pos\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["pos_4"].push(value);
                                                        });
                                                        $('input[name="4_gcount\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["gcount_4"].push(value);
                                                        });
                                                        $('input[name="4_gweight\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["gweight_4"].push(value);
                                                        });
                                                        $('input[name="4_total\\[\\]"]').each(function (index, element) {
                                                            var value = $(this).val(); // Get current element value
                                                            datas["total_4"].push(value);
                                                        });


                                                        datas["labelTotalTarget"] = $("#label-total-target").html();
                                                        datas["labelTotalFinalCones"] = $("#label-total-final-cones").html();
                                                        datas["labelTotalFinalWeight"] = $("#label-total-final-weight").html();
                                                        datas["verifInitial"] = $("#verif-initial").html();
                                                        datas["verifTarget"] = $("#verif-target").html();
                                                        datas["labelBalanceCheck"] = $("#label-balance-check").html();
                                                        $.ajax({
                                                            url: "<?= base_url('ppic/productionplanning/print_pdf_grup_cons') ?>",
                                                            type: "POST",
                                                            beforeSend: function (xhr) {
                                                                please_wait(function () {});
                                                                console.log(datas);
                                                            },
                                                            data: {
                                                                "data":{ ...datas }
                                                            },
                                                            success: function (data) {
                                                                unblockUI(function () {});
                                                                window.open(data.url, "_blank").focus();
                                                            },
                                                            error: function (req, error) {
                                                                unblockUI(function () {
                                                                    setTimeout(function () {
                                                                        alert_notify('fa fa-close', req?.responseJSON?.message, 'danger', function () {});
                                                                    }, 500);
                                                                });
                                                            }
                                                        });

                                                    });
                                                    const checkStock = ((s) => {
                                                        $('#btn-get-stock').button('loading');
                                                        if (s == "") {
                                                            alert_notify("fa fa-warning", "Lokasi stock belum ditentukan", "danger", function () {});
                                                            return;
                                                        }
                                                        please_wait(function () {});
                                                        $.ajax({
                                                            url: "<?php echo base_url(); ?>ppic/productionplanning/get_stock",
                                                            type: "GET",
                                                            data: {
                                                                dept: "<?= $dep ?>",
                                                                lokasi: s
                                                            },
                                                            success: function (data) {
                                                                if (data.data === null) {
                                                                    return;
                                                                }
                                                                $("#setup-total-stock-input").val(data?.data?.qty);
                                                                $("#nama-benang").val(data?.data?.nama_produk);
                                                                calculateGroupDepletion();
                                                            },
                                                            complete: function (xhr, status) {
                                                                unblockUI(function () {});
                                                            }

                                                        });

                                                    });
                                                    const statusBenang = ((dataMc) => {
                                                        if (breaksStatus[dataMc] == undefined)
                                                            return '<span class="badge bg-success">Stok Mencukupi</span>';
                                                        else
                                                            return '<span class="badge bg-danger">Stok Tidak Mencukupi</span>';
                                                    });
                                                    const formUpdateBenang = ((name, idModal) => {
                                                        const formdo = document.forms.namedItem(name);
                                                        formdo.addEventListener(
                                                                "submit",
                                                                (event) => {
                                                            please_wait(function () {});
                                                            request(name).then(
                                                                    response => {
                                                                        unblockUI(function () {
                                                                            alert_notify(response.data.icon, response.data.message, response.data.type, function () {});
                                                                        }, 100);
                                                                        if (response.status === 200) {
//                                                        getMesin();
//                                                        refreshVis();
//                                                        calculateGroupDepletion();
                                                                            dataBenang.start = moment(response.data.start);
                                                                            dataBenang.end = moment(response.data.end);
                                                                            activeMachineForGroupTracker = response.data.mc;
                                                                            loadMoFromScheduleToTracker();
                                                                        }
                                                                    }

                                                            ).finally(() => {
//                                            $(`${idModal} [data-bs-dismiss="modal"]`).click();
                                                                unblockUI(function () {});
                                                            });
                                                            event.preventDefault();
                                                        }, false
                                                                );
                                                    });
                                                    const refreshVis = (() => {
                                                        $("#visualization").html("");
                                                        breaks = JSON.parse(breaksDef);
                                                        setTimeline();
                                                        moList();
                                                        //                                        timeline.redraw();
                                                    });
                                                    const setDateForm = ((cls) => {
                                                        $(cls).daterangepicker({
                                                            singleDatePicker: true,
                                                            showDropdowns: true,
                                                            minYear: 1901,
                                                            maxYear: parseInt(moment().format('YYYY'), 10),
                                                            locale: {
                                                                format: 'YYYY-MM-DD HH:mm'
                                                            },
                                                            timePicker: true,
                                                            timePicker24Hour: true
                                                        });
                                                    });
                                                    const zoomTimelineToPercentage = ((percentage) => {
// Normalize percentage to a 0-1 scale
                                                        const factor = percentage / 100;
                                                        // Calculate the target window duration (Interval decreases as percentage increases)
                                                        const targetDuration = MAX_ZOOM_MS - (factor * (MAX_ZOOM_MS - MIN_ZOOM_MS));
                                                        // Get current window states to maintain focus center
                                                        const currentWindow = timeline.getWindow();
                                                        const centerTime = (currentWindow.start.valueOf() + currentWindow.end.valueOf()) / 2;
                                                        // Compute the new start and end timestamps centered on the current view
                                                        const newStart = centerTime - (targetDuration / 2);
                                                        const newEnd = centerTime + (targetDuration / 2);
                                                        // Apply the calculated window programmatically
                                                        timeline.setWindow(newStart, newEnd, {animation: false});
                                                    });
                                                    var ipSocket = "<?= $ip_socket ?>";
                                                    const socket = new WebSocket(`${ipSocket}`);
                                                    socket.onopen = function () {
                                                        console.log("Connected to server");
                                                    };
                                                    var stateMesin = JSON.parse('<?= json_encode($state) ?>');
                                                    socket.onmessage = async function (event) {
                                                        var data = JSON.parse(event.data);
                                                        if (data["version"] != undefined && data["version"] == 2) {
                                                            data["data"].forEach(dtt => {
//                                            console.log(dtt);
                                                                $(`.mesin-bar-${dtt.devid}`).css("border-color", stateMesin[dtt.state]["warna"]);
//                                            console.log(stateMesin[dtt.state]);
                                                            });
                                                        }
                                                    };
                                                    var activeMachineForGroupTracker;
                                                    var dataBenang = {};
                                                    const openGroupConesModal = ((mc, event) => {
                                                        const button = event.currentTarget; // Selalu mendapatkan tag <button>
                                                        const dataBng = button.getAttribute('data-benang');
                                                        const dataTime = button.getAttribute('data-time');
                                                        const dataQty = button.getAttribute('data-qty');
                                                        const dataEst = button.getAttribute('data-est');
                                                        const dataLokasi = button.getAttribute('data-lokasi');
                                                        dataBenang.start = moment(dataTime);
                                                        dataBenang.end = moment(dataEst);
                                                        activeMachineForGroupTracker = mc;
                                                        document.getElementById('modal-target-machine').innerText = mc;
                                                        var mmodal = document.getElementById('groupConesModal');
                                                        const trackerModal = new bootstrap.Modal(mmodal);
                                                        $("#btn-get-stock").attr("onclick", `checkStock("${dataLokasi}")`);
                                                        $("#frm-mc").val(mc);
                                                        $("#nama-benang").val(dataBng);
                                                        $("#setup-total-stock-input").val(dataQty);
                                                        $("#setup-tanggal").val(`${dataTime} - ${dataEst}`);
                                                        trackerModal.show();
                                                        mmodal.addEventListener('hidden.bs.modal', () => {
//                                        getMesin();
                                                            refreshVis();
                                                        });
                                                        loadMoFromScheduleToTracker();
                                                    });
                                                    const loadMoFromScheduleToTracker = (() => {
                                                        var mc = activeMachineForGroupTracker;
//                                            document.getElementById('setup-total-stock-input').value = 0;
                                                        var assignedMOs = items.get({
                                                            filter: function (it) {
                                                                return it.group === mc && it.tipe === "box" && (moment(it.start) >= dataBenang.start && moment(it.start) <= dataBenang.end);
                                                            }
                                                        }).sort((a, b) => a.start - b.start);
                                                        const tbody = document.getElementById('mo-input-tbody');
                                                        tbody.innerHTML = '';
                                                        if (assignedMOs.length === 0) {
                                                            tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted p-3">Belum ada MO yang dijadwalkan pada ${mc}</td></tr>`;
                                                            document.getElementById('setup-total-cones').value = 0;
                                                            document.getElementById('setup-weight-per-cone').value = 0;
                                                            calculateGroupDepletion();
                                                            return;
                                                        }
                                                        let maxCones = 0;
                                                        assignedMOs.forEach(mo => {
                                                            let lembar = 0;
                                                            if (mo.nama_produk && mo.nama_produk.includes('/')) {
                                                                const parts = mo.nama_produk.split('/');
                                                                const parsed = parseInt(parts[parts.length - 1].trim());
                                                                if (!isNaN(parsed))
                                                                    lembar = parsed;
                                                            }
                                                            if (lembar > maxCones)
                                                                maxCones = lembar;
                                                            const targetConsume = parseFloat(mo.qty_target);
                                                            const tr = document.createElement('tr');
                                                            tr.innerHTML = `
                                                <td class="fw-bold text-teal mono"> ${mo.id}</td>
                                                <td><input type="number" name="2_lembar[]" class="form-control form-control-sm mono text-center mo-lembar" value="${lembar}" oninput="calculateGroupDepletion()" readonly></td>
                                                <td><input type="number" name="2_target[]" class="form-control form-control-sm mono text-end mo-target" value="${targetConsume.toFixed(2)}" step="0.01" oninput="calculateGroupDepletion()">
                                                    <input type="hidden" name="2_mo[]" value="${mo.id}"></td>
                                                    `;
                                                            tbody.appendChild(tr);
                                                        });
                                                        document.getElementById('setup-total-cones').value = maxCones;
                                                        const masterYarn = mesinDataVis.filter(m => m.id === mc);
                                                        if (masterYarn.length > 0 && parseInt(masterYarn[0].qty) > 0) {
                                                            document.getElementById('setup-total-stock-input').value = masterYarn[0].qty;
                                                        }
                                                        calculateGroupDepletion();
                                                    });
                                                    const calculateGroupDepletion = (() => {
                                                        const totalCones = parseInt(document.getElementById('setup-total-cones').value) || 0;
                                                        // 1. Ambil Total Berat Stock Awal dari input yang bisa diubah
                                                        const totalStock = parseFloat(document.getElementById('setup-total-stock-input').value) || 0;
                                                        // Hitung Berat Awal per Cone
                                                        const weightPerCone = totalCones > 0 ? (totalStock / totalCones) : 0;
                                                        document.getElementById('setup-weight-per-cone').value = weightPerCone.toFixed(4);
                                                        // Ambil Data MO dari Tabel Input
                                                        const lembarInputs = document.querySelectorAll('.mo-lembar');
                                                        const targetInputs = document.querySelectorAll('.mo-target');
                                                        const moRows = document.querySelectorAll('#mo-input-tbody tr');
                                                        let mos = [];
                                                        let totalTargetConsume = 0;
                                                        for (let i = 0; i < moRows.length; i++) {
                                                            const moName = moRows[i].querySelector('td:first-child')?.innerText.split('\n')[0] || `MO${i + 1}`;
                                                            const lembar = parseInt(lembarInputs[i]?.value) || 0;
                                                            const target = parseFloat(targetInputs[i]?.value) || 0;
                                                            mos.push({
                                                                name: moName,
                                                                lembar: lembar,
                                                                target: target
                                                            });
                                                            totalTargetConsume += target;
                                                        }
                                                        document.getElementById('label-total-target').innerText = totalTargetConsume.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Kg';
                                                        // 2. Tracking Deplesi Cones & Deteksi MO tempat benang habis (Warning)
                                                        let currentConesWeight = new Array(totalCones).fill(weightPerCone);
                                                        let runningStockKg = totalStock;
                                                        let firstDepletedMoFound = false;
                                                        const moSummaryTbody = document.getElementById('mo-summary-tbody');
                                                        moSummaryTbody.innerHTML = '';
                                                        mos.forEach((mo, index) => {
                                                            const consumePerCone = mo.lembar > 0 ? (mo.target / mo.lembar) : 0;
                                                            // Cek apakah stok tersisa tidak mencukupi untuk MO ini
                                                            const isDeficit = runningStockKg < mo.target;
                                                            const currentMoRow = moRows[index];
                                                            if (isDeficit && !firstDepletedMoFound) {
                                                                firstDepletedMoFound = true; // Kunci pada MO pertama yang mengalami kehabisan benang
                                                                if (currentMoRow) {
                                                                    currentMoRow.classList.add('table-danger');
                                                                    const tdName = currentMoRow.querySelector('td:first-child');
                                                                    if (tdName) {
                                                                        tdName.innerHTML = `${mo.name} <br><span class="badge bg-danger mo-warning-badge" style="font-size:0.6rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i>BENANG HABIS DI MO INI!</span>`;
                                                                    }
                                                                }
                                                            } else if (currentMoRow) {
                                                                currentMoRow.classList.remove('table-danger');
                                                                const tdName = currentMoRow.querySelector('td:first-child');
                                                                if (tdName)
                                                                    tdName.innerHTML = mo.name;
                                                            }
                                                            // Potong stok per cone aktif
                                                            for (let i = 0; i < mo.lembar && i < totalCones; i++) {
                                                                currentConesWeight[i] -= consumePerCone;
                                                            }
                                                            runningStockKg -= mo.target;
                                                            const activeConeRemaining = mo.lembar > 0 && mo.lembar <= totalCones ? currentConesWeight[mo.lembar - 1] : 0;
                                                            // Render baris Detail Sisa per MO
                                                            const tr = document.createElement('tr');
                                                            if (isDeficit)
                                                                tr.className = 'table-danger';
                                                            tr.innerHTML = `
                <td class="fw-bold text-teal mono text-center"> <input type="hidden" name="3_mo[]" value="${mo.name}"> <input type="hidden" name="3_depisit[]" value="${isDeficit ? `${Math.abs(runningStockKg).toFixed(2)}` : ``}">
                    ${mo.name}
                    ${isDeficit ? `<br><span class="badge bg-danger" style="font-size:0.58rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i>Defisit ${Math.abs(runningStockKg).toFixed(2)} Kg</span>` : ''}
                </td>
                <td class="text-center mono"> <input type="hidden" name="3_lembar[]" value="${mo.lembar}">${mo.lembar}</td>
                <td class="text-end mono ${isDeficit ? 'text-danger fw-bold' : ''}"> <input type="hidden" name="3_target[]" value="${mo.target.toFixed(2)}">${mo.target.toFixed(2)}</td>
                <td class="text-end mono text-muted"> <input type="hidden" name="3_consume[]" value="${consumePerCone.toFixed(2)}"> ${consumePerCone.toFixed(5)}</td>
                <td class="text-end mono fw-bold ${activeConeRemaining < 0 ? 'text-danger' : 'text-primary'}"> <input type="hidden" name="3_sisa[]" value="${Math.max(0, activeConeRemaining).toFixed(5)}"> ${Math.max(0, activeConeRemaining).toFixed(5)}</td>
            `;
                                                            moSummaryTbody.appendChild(tr);
                                                        });
                                                        // 3. Rekapitulasi Group Cones Akhir
                                                        let groups = [];
                                                        let currentGroup = null;
                                                        for (let i = 0; i < totalCones; i++) {
                                                            const w = parseFloat(Math.max(0, currentConesWeight[i]).toFixed(5));
                                                            const position = i + 1;
                                                            if (!currentGroup) {
                                                                currentGroup = {weight: w, startPos: position, endPos: position, count: 1};
                                                            } else if (Math.abs(currentGroup.weight - w) < 0.00001) {
                                                                currentGroup.endPos = position;
                                                                currentGroup.count++;
                                                            } else {
                                                                groups.push(currentGroup);
                                                                currentGroup = {weight: w, startPos: position, endPos: position, count: 1};
                                                            }
                                                        }
                                                        if (currentGroup)
                                                            groups.push(currentGroup);
                                                        const groupSummaryTbody = document.getElementById('group-summary-tbody');
                                                        groupSummaryTbody.innerHTML = '';
                                                        let totalFinalWeight = 0;
                                                        const groupLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
                                                        groups.forEach((g, idx) => {
                                                            const totalGroupWeight = g.count * g.weight;
                                                            totalFinalWeight += totalGroupWeight;
                                                            const label = groupLabels[idx] || `G${idx + 1}`;
                                                            const posText = g.startPos === g.endPos ? `Posisi ${g.startPos}` : `Posisi ${g.startPos} - ${g.endPos}`;
                                                            const tr = document.createElement('tr');
                                                            var totalGroupWeightLcl = totalGroupWeight.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                                            tr.innerHTML = `
                <td class="fw-bold text-center mono"> <input type="hidden" name="4_label[]" value="${label}"> Group ${label}</td>
                <td class="text-center"> <input type="hidden" name="4_pos[]" value="${posText}"> ${posText}</td>
                <td class="text-center mono fw-bold"> <input type="hidden" name="4_gcount[]" value="${g.count}"> ${g.count} cones</td>
                <td class="text-end mono fw-bold text-teal"> <input type="hidden" name="4_gweight[]" value="${g.weight.toFixed(5)}"> ${g.weight.toFixed(5)}</td>
                <td class="text-end mono fw-bold text-dark"> <input type="hidden" name="4_total[]" value="${totalGroupWeightLcl}"> ${totalGroupWeightLcl}</td>
            `;
                                                            groupSummaryTbody.appendChild(tr);
                                                        });
                                                        document.getElementById('label-total-final-cones').innerText = totalCones;
                                                        document.getElementById('label-total-final-weight').innerText = totalFinalWeight.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' Kg';
                                                        // 4. Update Indikator Balance & Warning Alert Card
                                                        const balanceVal = totalStock - totalTargetConsume;
                                                        const balanceEl = document.getElementById('label-balance-check');
                                                        const verifCard = document.getElementById('verif-card');
                                                        document.getElementById('verif-initial').innerText = totalStock.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                                        document.getElementById('verif-target').innerText = totalTargetConsume.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                                        if (balanceVal < 0) {
                                                            balanceEl.innerText = `${balanceVal.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2})} Kg (DEFISIT)`;
                                                            balanceEl.className = "fw-bold mono fs-6 text-danger";
                                                            if (verifCard) {
                                                                verifCard.className = "alert alert-danger p-2 mb-0 xsmall d-flex justify-content-between align-items-center";
                                                            }
                                                        } else {
                                                            balanceEl.innerText = `${balanceVal.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2})} Kg`;
                                                            balanceEl.className = "fw-bold mono fs-6 text-success";
                                                            if (verifCard) {
                                                                verifCard.className = "alert alert-success p-2 mb-0 xsmall d-flex justify-content-between align-items-center";
                                                            }
                                                        }

                                                    });
                                                    $(function () {
                                                        setDateForm(".tanggal-bng");
//                                            formUpdateBenang("form-edit-mesin", "#yarnMasterModal");
                                                        formUpdateBenang("form-edit-mesin", "#groupConesModal");
                                                        $('#setup-tanggal').daterangepicker({
                                                            timePicker: true,
                                                            startDate: startDate,
                                                            endDate: endDate,
                                                            locale: {
                                                                format: 'YYYY-MM-DD HH:mm'
                                                            }
                                                        });
                                                        $('#tanggal').daterangepicker({
                                                            //                    autoUpdateInput: false,
                                                            startDate: startDate,
                                                            endDate: endDate,
                                                            locale: {
                                                                format: 'YYYY-MM-DD'
                                                            }
                                                        });
                                                        $('#tanggal').on('apply.daterangepicker', function (ev, picker) {
                                                            startDate = picker.startDate;
                                                            //                                            startDate = moment()picker.startDate;
                                                            endDate = picker.endDate;
                                                            refreshVis();
                                                            loadBebanMesin();
                                                            //                                            console.log(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
                                                        });
                                                        getMesin();
//                                            moList();
                                                        const srcMO = document.getElementById("searchInputMO");
                                                        srcMO.addEventListener("input", searchMo);
                                                        $(".zoomin").on("click", function () {
//                                                timeline.zoomIn(0.5);
                                                            zoomTimeline(10);
                                                        });
                                                        $(".zoomout").on("click", function () {
//                                                timeline.zoomOut(0.5);
                                                            zoomTimeline(-10);
                                                        });
                                                        formUpdateBenang("form-edit-mesin-all", "#yarnMasterModalAll");
                                                        $(".btn-update-benang").unbind("click").off("click").on("click", function (e) {
                                                            e.preventDefault();
                                                            const tbody = document.getElementById('yarn-master-tbody');
                                                            if (!tbody)
                                                                return;
                                                            tbody.innerHTML = '';
                                                            const modal = new bootstrap.Modal(document.getElementById('yarnMasterModalAll'));
                                                            mesinDataVis.forEach(mc => {
                                                                const tr = document.createElement('tr');
                                                                var stt = "";
                                                                if (mc.qty !== "") {
                                                                    stt = statusBenang(mc.id);
                                                                }
                                                                tr.innerHTML = `
                                                       <td class="fw-bold text-center">${mc.id}
                                                                        <input type="hidden" name="mc[]" value="${mc.id}">
                                    </td>
                                                                   <td>
                                                                    <input type="text" id="yarn-name-${mc.id}" name="frm-bng[]" class="form-control form-control-sm" value="${mc.benang}" placeholder="Contoh: SDY 50-36 SDC">
                                                    </td>
                                                                        <td>
                        <input type="number" id="yarn-qty-${mc.id}" class="form-control form-control-sm text-end" name="frm-qty[]" value="${mc.qty}" min="0" step="10">
                    </td>
                            <td>
                        <input type="text" class="form-control form-control-sm tanggal-bng" name="frm-time[]" value="${mc.time}">
                    </td>
                            <td class="text-center xsmall">
                                ${stt}
                    </td>
                                                      `;
                                                                tbody.appendChild(tr);
                                                            });
                                                            setDateForm(".tanggal-bng");
                                                            modal.show();
                                                        });
                                                    });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>WARPING DASAR - MONITORING BEAM TRICOT</title>
        <link href="<?= base_url('dist/css/bs5/bs5.css'); ?>" rel="stylesheet">
        <link href="<?= base_url('dist/css/fontaws6.5.css'); ?>" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="<?= base_url('plugins/daterangepicker/daterangepicker.css'); ?>" />

        <style>
            :root {
                --bg-app: #f8fafc;
                --card-main: #ffffff;
                --border-color: #e2e8f0;
                --text-main: #0f172a;
                --primary-blue: #0284c7;

                --header-height: 85px;
                --table-header-height: 55px;
            }

            html, body {
                background-color: var(--bg-app);
                color: var(--text-main);
                font-family: 'Plus Jakarta Sans', sans-serif;
                margin: 0;
                padding: 0;
                height: 100vh;
                width: 100vw;
                overflow: hidden;
            }

            /* 1. HEADER ATAS */
            .fixed-top-wrapper {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: calc(var(--header-height) + var(--table-header-height));
                background-color: var(--bg-app);
                z-index: 1000;
                padding: 12px 24px 0 24px;
            }

            .main-header {
                height: var(--header-height);
                border: 1px solid var(--border-color);
                background-color: var(--card-main);
                border-radius: 14px;
                padding: 0 24px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            }

            .dashboard-title {
                font-weight: 800;
                font-size: 1.6rem;
                letter-spacing: -0.5px;
                color: #0f172a;
            }

            .live-clock-wrapper {
                background-color: #f1f5f9;
                border: 1px solid #cbd5e1;
                border-radius: 10px;
                padding: 6px 20px;
                display: inline-block;
            }

            .live-clock-time {
                font-family: 'JetBrains Mono', monospace;
                font-size: 2rem;
                font-weight: 800;
                color: #0369a1;
                line-height: 1;
            }

            /* 2. TABEL HEADER */
            .fixed-table-header {
                height: var(--table-header-height);
                background-color: #0f172a;
                border-top-left-radius: 12px;
                border-top-right-radius: 12px;
                overflow: hidden;
                margin-top: 12px;
            }

            .table-master {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                table-layout: fixed;
                margin: 0;
            }

            .table-master th {
                height: var(--table-header-height);
                color: #94a3b8;
                font-size: 0.85rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                text-align: center;
                vertical-align: middle;
                padding: 0 10px;
                border: none;
            }

            /* 3. CONTAINER DATA DISPLAY */
            .scrollable-data-container {
                margin-top: calc(var(--header-height) + var(--table-header-height) + 20px);
                height: calc(100vh - var(--header-height) - var(--table-header-height) - 32px);
                overflow-y: auto;
                padding: 0 24px 24px 24px;
            }

            .scrollable-data-container::-webkit-scrollbar {
                display: none;
            }
            .scrollable-data-container {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .table-card-body {
                background: var(--card-main);
                border-bottom-left-radius: 12px;
                border-bottom-right-radius: 12px;
                border: 1px solid var(--border-color);
                border-top: none;
                overflow: hidden;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.03);
            }

            .table-master tbody tr {
                height: 95px;
                transition: background-color 0.3s ease;
            }

            /* STYLES ROW */
            .row-darurat {
                background-color: #fff1f2 !important;
                border-left: 8px solid #e11d48;
            }

            .row-awas {
                background-color: #fffbe2 !important;
                border-left: 8px solid #d97706;
            }

            .row-aman {
                background-color: #ffffff !important;
                border-left: 8px solid #10b981;
            }

            .table-master td {
                vertical-align: middle;
                border-bottom: 1px solid var(--border-color);
                font-size: 1.05rem;
                text-align: center;
                padding: 8px 12px;
                font-weight: 700;
                color: #1e293b;
            }

            /* LEBAR KOLOM */
            .col-prio {
                width: 6%;
            }
            .col-countdown {
                width: 17%;
            }
            .col-mesin {
                width: 10%;
            }
            .col-mo {
                width: 15%;
            }
            .col-artikel {
                width: 28%;
            }
            .col-target {
                width: 11%;
            }
            .col-urgensi {
                width: 13%;
            }

            .mono {
                font-family: 'JetBrains Mono', monospace;
            }

            /* TIMER BOX STYLING (DIAM TANPA ANIMASI) */
            .timer-box {
                font-size: 1.45rem;
                font-weight: 800;
                padding: 8px 14px;
                border-radius: 8px;
                background-color: #0f172a;
                color: #38bdf8;
                display: inline-block;
                box-shadow: 0 2px 4px rgba(0,0,0,0.06);
                letter-spacing: -0.5px;
            }

            .timer-expired {
                background-color: #e11d48 !important;
                color: #ffffff !important;
            }

            /* BADGE URGENCY */
            .urgency-badge {
                font-weight: 800;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                display: inline-block;
                width: 100%;
                text-align: center;
            }
            .badge-aman {
                background-color: #d1fae5;
                color: #047857;
            }
            .badge-awas {
                background-color: #fef3c7;
                color: #b45309;
            }
            .badge-darurat {
                background-color: #ffe4e6;
                color: #be123c;
            }

            .mo-block {
                border: 1px solid #cbd5e1;
                background-color: #f8fafc;
                border-radius: 6px;
                padding: 6px 8px;
                text-align: left;
            }
            .mo-label {
                font-size: 0.7rem;
                text-transform: uppercase;
                font-weight: 800;
                color: #64748b;
                display: block;
                line-height: 1;
                margin-bottom: 2px;
            }

            .spec-item {
                font-size: 0.9rem;
                color: #0f172a;
                font-weight: 700;
                line-height: 1.3;
            }
            .reff-item {
                font-size: 0.9rem;
                color: #334155;
                font-weight: 700;
            }
            .data-list {
                height: 100vh;
                /*padding: 1rem;*/
                overflow-y: hidden;
                border: 2px solid #222;
                border-radius: 5px;
                padding-left: 0;
                margin-left: 0;
                list-style-position: inside;
                list-style-type: inherit; /* Removes the bullet points */
            }
            .table-row {
                display: grid;
                grid-template-columns: 6% 17% 10% 15% 28% 11% 13%; /* 3 equal columns */
                list-style: none; /* Removes default bullets */
                padding: 1rem;
                /*height: 100px;*/
            }

        </style>
    </head>
    <body>

        <!-- FIXED HEADER -->
        <div class="fixed-top-wrapper">
            <div class="main-header d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="dashboard-title m-0">COUNTDOWN TIMER - WARPING DASAR</h3>
                    <div class="text-muted fw-bold small">MONITORING SISA WAKTU BEAM MESIN TRICOT HILIR</div>
                </div>

                <div class="live-clock-wrapper">
                    <div class="live-clock-time" id="realtimeClock">00:00:00</div>
                </div>

                <div>
                    <span class="badge bg-danger px-4 py-3 fs-6 fw-bold shadow-sm" id="total-critical-badge">âš ï¸ 0 MESIN CRITICAL</span>
                </div>
            </div>

            <!-- TABEL HEADER -->
            <div class="fixed-table-header">
                <table class="table-master">
                    <thead>
                        <tr>
                            <th class="col-prio">PRIO</th>
                            <th class="col-countdown">Sisa Waktu (Countdown)</th>
                            <th class="col-mesin">Mesin Hilir</th>
                            <th class="col-mo">MO Hilir</th>
                            <th class="text-start col-artikel">Spesifikasi BD</th>
                            <th class="col-target">Reff</th>
                            <th class="col-urgensi">Urgensi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <!-- DATA DISPLAY CONTAINER -->
        <div class="scrollable-data-container" id="scrollContainer">
            <div class="table-card-body" >
                <ul class="data-list" id="data-list-mo">
                </ul>
            </div>
        </div>
        <?php $this->load->view("admin/_partials/js.php") ?>
        <script src="<?= base_url('dist/js/bs5/bs5.bundle.min.js') ?>"></script>
        <script src="<?= base_url('dist/js/jquery.autoscroll.js') ?>"></script>
        <script>
            const nowMs = Date.now();

            let machineData = [
//                {id: "tc04", mesin: "MC25", mo: "MO260700506", bd: ["BD [PH-0301] SDY SDC 150-48/552", "BD [PH-0301] SDY SDC 150-48/552"], reff: ["GB3|2120", "GB4|2120"], targetTime: nowMs - (52 * 60000)},
//                {id: "tc09", mesin: "MC98", mo: "MO260700503", bd: ["BD [PH-3608] SDY 150-48 RECYCLED", "BD [PH-0702] POLYESTER 300"], reff: ["GB2|2140", "GB4|7200"], targetTime: nowMs - (18 * 60000)},
//                {id: "tc02", mesin: "MC52", mo: "MO260700485", bd: ["BD [PH-1906] DTY 100-36/451", "BD [PH-1906] DTY 100-36/451"], reff: ["GB3|1977", "GB4|1977"], targetTime: nowMs + (10 * 60000)},
//                {id: "tc11", mesin: "MC101", mo: "MO260700434", bd: ["BD [NH-0321] NYLON NFY 20-1-S/656"], reff: ["GB1|840"], targetTime: nowMs + (25 * 60000)},
//                {id: "tc01", mesin: "MC82A", mo: "MO260700430", bd: ["BD [PH-3601] PET SDY 50-24 RECYCLED"], reff: ["GB1|2020"], targetTime: nowMs + (42 * 60000)},
//                {id: "tc06", mesin: "MC80A", mo: "MO260700385", bd: ["BD [PH-0210] SDY SBT.75-36/432"], reff: ["GB2|1710"], targetTime: nowMs + (65 * 60000)},
//                {id: "tc15", mesin: "MC12", mo: "MO260700610", bd: ["BD [PH-0504] DTY 75-36/500"], reff: ["GB1|1800"], targetTime: nowMs + (90 * 60000)},
//                {id: "tc08", mesin: "MC44", mo: "MO260700622", bd: ["BD [PH-1201] SDY 100-36/600", "BD [PH-1201] SDY 100-36/600"], reff: ["GB2|2000", "GB3|2000"], targetTime: nowMs + (135 * 60000)},
//                {id: "tc03", mesin: "MC30", mo: "MO260700635", bd: ["BD [NH-0102] NYLON 40-12/480"], reff: ["GB1|1500"], targetTime: nowMs + (180 * 60000)},
//                {id: "tc14", mesin: "MC65", mo: "MO260700641", bd: ["BD [PH-2201] PET SDY 75-72/620"], reff: ["GB4|2100"], targetTime: nowMs + (240 * 60000)},
//                {id: "tc07", mesin: "MC77", mo: "MO260700650", bd: ["BD [PH-0809] DTY 150-144/400"], reff: ["GB2|1900"], targetTime: nowMs + (310 * 60000)},
//                {id: "tc10", mesin: "MC18", mo: "MO260700662", bd: ["BD [PH-0105] SDY 50-24/700"], reff: ["GB1|2200"], targetTime: nowMs + (380 * 60000)}
            ];

            var listData = [];

            const getData = (() => {
                $.ajax({
                    url: "<?php echo base_url(); ?>report/scadacountdown/list_data",
                    type: "GET",
                    data: {
                        dept: "<?= $dept ?>"
                    },
                    success: function (data) {
                        data?.data.forEach(e => {
                            if (e.no_mesin === "") {
                                return;
                            }
                            var dt = {
                                id: e.mc_id,
                                mesin: `MC${e.no_mesin}`,
                                mo: e.kode,
                                bd: e.nama_produk.split(","),
                                reff: e.reff_note.split(","),
                                targetTime: moment(e.start_time).valueOf() + (e.estimasi_menit_habis * 60000)
                            };
                            machineData.push(dt);
                        });
                    }
                });
            });

            // Build Tabel Hanya 1x Saat Aplikasi Dibuka
            function initTableDOM() {
                const tbody = document.getElementById('data-list-mo');
                machineData.sort((a, b) => a.targetTime - b.targetTime);

                tbody.innerHTML = '';
                machineData.forEach((item, index) => {
                    const trHtml = `
                        <li id="row-${item.id}" class="row-aman table-row">
                            <div class="mono fs-5 fw-bold text-muted">#${index + 1}</div>
                            <div class="">
                                <div id="timer-${item.id}" class="timer-box mono">00:00:00</div>
                            </div>
                            <div class=" fs-3 fw-extrabold text-dark">${item.mesin}</div>
                            <div class="">
                                <div class="mo-block">
                                    <span class="mo-label">MO TRICOT</span>
                                    <span class="mono text-dark fw-bold fs-6">${item.mo}</span>
                                </div>
                            </div>
                            <div class="text-start">
                                ${item.bd.map(bdName => `<div class="spec-item">${bdName}</div>`).join('')}
                            </div>
                            <div class="">
                                ${item.reff.map(reffName => `<div class="reff-item mono">${reffName}</div>`).join('')}
                            </div>
                            <div class="">
                                <span id="badge-${item.id}" class="urgency-badge badge-aman">AMAN</span>
                            </div>
                        </li>
                    `;
                    tbody.innerHTML += trHtml;
                });
                $("#data-list-mo").attr("data-autoscroll", "");
                $("#data-list-mo").autoscroll();
            }

            // Update Angka Timer Tanpa Merusak Pergerakan Scroll
            function updateTimerValues() {
                const currentTime = Date.now();
                let criticalCount = 0;

                machineData.forEach((item) => {
                    const rowElem = document.getElementById(`row-${item.id}`);
                    const timerElem = document.getElementById(`timer-${item.id}`);
                    const badgeElem = document.getElementById(`badge-${item.id}`);

                    if (!timerElem)
                        return;

                    const diffMs = item.targetTime - currentTime;
                    const isExpired = diffMs <= 0;

                    const absDiff = Math.abs(diffMs);
                    const hours = Math.floor(absDiff / (1000 * 60 * 60));
                    const minutes = Math.floor((absDiff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((absDiff % (1000 * 60)) / 1000);

                    const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                    if (isExpired) {
                        rowElem.className = 'row-darurat table-row';
                        badgeElem.className = 'urgency-badge badge-darurat';
                        badgeElem.innerText = 'BEAM HABIS';
                        timerElem.className = 'timer-box mono timer-expired';
                        timerElem.innerText = `- ${formattedTime}`;
                        criticalCount++;
                    } else if (diffMs <= 2 * 3600 * 1000) {
                        rowElem.className = 'row-awas table-row';
                        badgeElem.className = 'urgency-badge badge-awas';
                        badgeElem.innerText = 'SEGERA SIAPKAN';
                        timerElem.className = 'timer-box mono';
                        timerElem.innerText = formattedTime;
                    } else {
                        rowElem.className = 'row-aman table-row';
                        badgeElem.className = 'urgency-badge badge-aman';
                        badgeElem.innerText = 'SIAGA';
                        timerElem.className = 'timer-box mono';
                        timerElem.innerText = formattedTime;
                    }
                });

                document.getElementById('total-critical-badge').innerText = `âš ï¸ ${criticalCount} MESIN STOP`;
            }

            // Jam Realtime Top Header
            function updateHeaderClock() {
                const clockElement = document.getElementById('realtimeClock');
                const now = new Date();
                clockElement.innerText = now.toLocaleTimeString('id-ID', {hour12: false});
            }

            // Auto Scroll Ultra Smooth (Fix Desimal Scroll)
            function startAutoScroll() {
                const container = document.getElementById('scrollContainer');
                let currentScroll = 0; // Variabel penampung nilai desimal
                let scrollSpeed = 0.3; // Kecepatan scroll (0.3 sekarang berjalan sempurna)
                let isPaused = true;

                // Jeda 5 detik di awal sebelum mulai scroll
                setTimeout(() => {
                    isPaused = false;
                }, 5000);

                function scrollAnimation() {
                    if (!isPaused) {
                        // Cek jika posisi scroll sudah mencapai batas bawah
                        if ((container.scrollTop + container.clientHeight) >= container.scrollHeight - 2) {
                            isPaused = true;
                            setTimeout(() => {
                                currentScroll = 0;
                                container.scrollTop = 0; // Reset ke posisi paling atas

                                // Mulai scroll lagi setelah jeda 5 detik di atas
                                setTimeout(() => {
                                    isPaused = false;
                                }, 5000);
                            }, 5000);
                        } else {
                            currentScroll += scrollSpeed;
                            container.scrollTop = currentScroll; // Terapkan nilai akumulasi desimal
                        }
                    }
                    requestAnimationFrame(scrollAnimation);
                }

                requestAnimationFrame(scrollAnimation);
            }

            $(function () {
                getData();
            });

            window.onload = function () {

                initTableDOM();
                updateTimerValues();

                setInterval(updateTimerValues, 1000);
                setInterval(updateHeaderClock, 1000);
                updateHeaderClock();

//                        startAutoScroll();
            };
        </script>
    </body>
</html>
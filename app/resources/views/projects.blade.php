<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Client Project Tracker — A digital agency project management tool to track client projects, monitor progress, and manage priorities.">
    <title>Client Project Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Apply saved theme before first paint to avoid flash -->
    <script>
        (function(){
            var m = localStorage.getItem('cpt-theme') || 'system';
            var resolved = m === 'system'
                ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
                : m;
            document.documentElement.setAttribute('data-theme', resolved);
        })();
    </script>
    <style>
        /* ─── Reset & Base ─────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        /* ─── Dark theme (default) ──────────────────────────────── */
        :root,
        [data-theme="dark"] {
            --bg:           #0d0f1a;
            --bg-card:      #131626;
            --bg-modal:     #181c2e;
            --bg-header:    linear-gradient(135deg, #1a1d35 0%, #131626 100%);
            --border:       rgba(255,255,255,0.07);
            --accent:       #7c6af7;
            --accent-light: #a99bf9;
            --accent-glow:  rgba(124,106,247,0.25);
            --success:      #22d3a0;
            --warning:      #f59e0b;
            --danger:       #f43f5e;
            --info:         #38bdf8;
            --text:         #e2e8f0;
            --text-muted:   #64748b;
            --text-dim:     #94a3b8;
            --radius:       12px;
            --radius-sm:    8px;
            --shadow:       0 4px 24px rgba(0,0,0,0.4);
            --transition:   all 0.2s cubic-bezier(0.4,0,0.2,1);
            --select-arrow: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        }

        /* ─── Light theme ───────────────────────────────────────── */
        [data-theme="light"] {
            --bg:           #f1f5fb;
            --bg-card:      #ffffff;
            --bg-modal:     #ffffff;
            --bg-header:    linear-gradient(135deg, #ffffff 0%, #f1f5fb 100%);
            --border:       rgba(0,0,0,0.09);
            --accent:       #6355d6;
            --accent-light: #7c6af7;
            --accent-glow:  rgba(99,85,214,0.15);
            --success:      #059669;
            --warning:      #d97706;
            --danger:       #e11d48;
            --info:         #0284c7;
            --text:         #0f172a;
            --text-muted:   #64748b;
            --text-dim:     #475569;
            --shadow:       0 4px 24px rgba(0,0,0,0.09);
            --select-arrow: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ─── Scrollbar ─────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

        /* ─── Header ────────────────────────────────────────────── */
        header {
            background: var(--bg-header);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            transition: background 0.3s ease, border-color 0.3s ease;
        }
        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .logo-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 0 20px var(--accent-glow);
        }
        .header-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .project-count {
            background: var(--accent-glow);
            border: 1px solid rgba(124,106,247,0.3);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent-light);
        }

        /* ─── Main Layout ────────────────────────────────────────── */
        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* ─── Stats Bar ──────────────────────────────────────────── */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            border-radius: var(--radius) var(--radius) 0 0;
        }
        .stat-card.total::before    { background: linear-gradient(90deg, var(--accent), var(--accent-light)); }
        .stat-card.planning::before { background: linear-gradient(90deg, var(--info), #818cf8); }
        .stat-card.progress::before { background: linear-gradient(90deg, var(--accent), #c084fc); }
        .stat-card.hold::before     { background: linear-gradient(90deg, var(--warning), #fb923c); }
        .stat-card.done::before     { background: linear-gradient(90deg, var(--success), #34d399); }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .stat-label { font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-value { font-size: 2rem; font-weight: 800; margin-top: 4px; letter-spacing: -1px; }
        .stat-card.total .stat-value    { color: var(--accent-light); }
        .stat-card.planning .stat-value { color: var(--info); }
        .stat-card.progress .stat-value { color: #c084fc; }
        .stat-card.hold .stat-value     { color: var(--warning); }
        .stat-card.done .stat-value     { color: var(--success); }

        /* ─── Toolbar ────────────────────────────────────────────── */
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }
        .search-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }
        input[type="search"], input[type="text"], input[type="date"], textarea, select {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: inherit;
            font-size: 0.9rem;
            transition: var(--transition);
            outline: none;
        }
        input[type="search"]:focus, input[type="text"]:focus, input[type="date"]:focus, textarea:focus, select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        #search-input {
            width: 100%;
            padding: 10px 14px 10px 42px;
        }
        select {
            padding: 10px 36px 10px 14px;
            appearance: none;
            background-image: var(--select-arrow);
            background-repeat: no-repeat;
            background-position: right 12px center;
            cursor: pointer;
        }

        /* ─── Theme Toggle ───────────────────────────────────────── */
        .theme-toggle {
            display: flex;
            align-items: center;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3px;
            gap: 2px;
        }
        .theme-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 16px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }
        .theme-btn:hover { color: var(--text); background: rgba(128,128,128,0.1); }
        .theme-btn.active {
            background: linear-gradient(135deg, var(--accent), #6d5ce7);
            color: #fff;
            box-shadow: 0 2px 8px var(--accent-glow);
        }
        [data-theme="light"] .theme-btn.active {
            box-shadow: 0 2px 8px rgba(99,85,214,0.3);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: var(--transition);
            white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #6d5ce7);
            color: #fff;
            box-shadow: 0 4px 16px var(--accent-glow);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px var(--accent-glow); }
        .btn-primary:active { transform: translateY(0); }
        .btn-ghost {
            background: transparent;
            color: var(--text-dim);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.05); color: var(--text); }
        .btn-danger {
            background: rgba(244,63,94,0.12);
            color: var(--danger);
            border: 1px solid rgba(244,63,94,0.25);
        }
        .btn-danger:hover { background: rgba(244,63,94,0.22); }

        /* ─── Table ──────────────────────────────────────────────── */
        .table-wrap {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid var(--border);
        }
        th {
            padding: 14px 16px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-muted);
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        th:hover { color: var(--text); }
        th .sort-icon { margin-left: 4px; opacity: 0.4; }
        th.sorted .sort-icon { opacity: 1; color: var(--accent-light); }
        td {
            padding: 14px 16px;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr {
            transition: var(--transition);
        }
        tbody tr:hover { background: rgba(124,106,247,0.06); }

        /* ─── Badges ─────────────────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-planning  { background: rgba(56,189,248,0.12); color: var(--info); }
        .badge-progress  { background: rgba(192,132,252,0.12); color: #c084fc; }
        .badge-hold      { background: rgba(245,158,11,0.12); color: var(--warning); }
        .badge-completed { background: rgba(34,211,160,0.12); color: var(--success); }
        .badge-low       { background: rgba(100,116,139,0.12); color: var(--text-dim); }
        .badge-medium    { background: rgba(245,158,11,0.12); color: var(--warning); }
        .badge-high      { background: rgba(244,63,94,0.12); color: var(--danger); }

        /* ─── Action Buttons ─────────────────────────────────────── */
        .actions { display: flex; gap: 6px; }
        .icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        .icon-btn:hover { background: rgba(255,255,255,0.08); color: var(--text); }
        .icon-btn.edit:hover  { border-color: var(--accent); color: var(--accent-light); background: var(--accent-glow); }
        .icon-btn.del:hover   { border-color: var(--danger); color: var(--danger); background: rgba(244,63,94,0.1); }

        /* ─── Empty State ─────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }
        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }
        .empty-state h3 { color: var(--text-dim); font-size: 1.1rem; margin-bottom: 0.5rem; }
        .empty-state p  { color: var(--text-muted); font-size: 0.875rem; }

        /* ─── Modal ──────────────────────────────────────────────── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }
        .modal-overlay.open {
            opacity: 1;
            pointer-events: all;
        }
        .modal {
            background: var(--bg-modal);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 64px rgba(0,0,0,0.6);
            transform: scale(0.95) translateY(8px);
            transition: transform 0.2s cubic-bezier(0.34,1.56,0.64,1);
        }
        .modal-overlay.open .modal { transform: scale(1) translateY(0); }
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title { font-size: 1.1rem; font-weight: 700; }
        .modal-close {
            width: 32px; height: 32px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: var(--transition);
            font-size: 1.1rem;
        }
        .modal-close:hover { background: rgba(255,255,255,0.08); color: var(--text); }
        .modal-body { padding: 1.5rem; }
        .modal-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        /* ─── Form ───────────────────────────────────────────────── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        input[type="text"], input[type="date"], textarea {
            padding: 10px 14px;
            width: 100%;
        }
        textarea { resize: vertical; min-height: 80px; }
        .field-error {
            font-size: 0.75rem;
            color: var(--danger);
            display: none;
        }
        .field-error.show { display: block; }
        .form-group input.invalid,
        .form-group select.invalid,
        .form-group textarea.invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(244,63,94,0.15);
        }

        /* ─── Toast ──────────────────────────────────────────────── */
        #toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .toast {
            padding: 12px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.3s ease forwards;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            max-width: 320px;
        }
        .toast-success { background: rgba(34,211,160,0.15); border: 1px solid rgba(34,211,160,0.3); color: var(--success); }
        .toast-error   { background: rgba(244,63,94,0.15); border: 1px solid rgba(244,63,94,0.3); color: var(--danger); }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ─── Confirm Dialog ─────────────────────────────────────── */
        #confirm-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 300;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }
        #confirm-overlay.open { opacity: 1; pointer-events: all; }
        .confirm-box {
            background: var(--bg-modal);
            border: 1px solid rgba(244,63,94,0.25);
            border-radius: var(--radius);
            padding: 2rem;
            max-width: 400px;
            width: 100%;
            text-align: center;
            box-shadow: 0 24px 64px rgba(0,0,0,0.6);
        }
        .confirm-icon { font-size: 2.5rem; margin-bottom: 1rem; }
        .confirm-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; }
        .confirm-text  { color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem; }
        .confirm-actions { display: flex; justify-content: center; gap: 0.75rem; }

        /* ─── Loading ─────────────────────────────────────────────── */
        .skeleton {
            background: linear-gradient(90deg, var(--bg-card) 25%, rgba(255,255,255,0.04) 50%, var(--bg-card) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 4px;
        }
        @keyframes shimmer {
            from { background-position: 200% 0; }
            to   { background-position: -200% 0; }
        }
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.2);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ─── Date Pills ─────────────────────────────────────────── */
        .date-info { font-size: 0.8rem; color: var(--text-muted); }
        .date-overdue { color: var(--danger); }

        /* ─── Responsive ──────────────────────────────────────────── */
        @media (max-width: 900px) {
            .table-wrap { overflow-x: auto; }
            table { min-width: 800px; }
            .form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            main { padding: 1rem; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search-wrap { min-width: 0; }
        }
    </style>
</head>
<body>

<!-- ── Header ─────────────────────────────────────────────────── -->
<header>
    <div class="header-inner">
        <div class="logo">
            <div class="logo-icon">📋</div>
            Client Project Tracker
        </div>
        <div class="header-meta">
            <span class="project-count" id="header-count">0 Projects</span>
            <div class="theme-toggle" role="group" aria-label="Color theme">
                <button class="theme-btn" id="theme-light" onclick="setTheme('light')" title="Light mode">
                    ☀️ Light
                </button>
                <button class="theme-btn" id="theme-system" onclick="setTheme('system')" title="Follow system">
                    💻 System
                </button>
                <button class="theme-btn" id="theme-dark" onclick="setTheme('dark')" title="Dark mode">
                    🌙 Dark
                </button>
            </div>
        </div>
    </div>
</header>

<!-- ── Main ───────────────────────────────────────────────────── -->
<main>

    <!-- Stats -->
    <div class="stats-bar">
        <div class="stat-card total">
            <div class="stat-label">Total Projects</div>
            <div class="stat-value" id="stat-total">—</div>
        </div>
        <div class="stat-card planning">
            <div class="stat-label">Planning</div>
            <div class="stat-value" id="stat-planning">—</div>
        </div>
        <div class="stat-card progress">
            <div class="stat-label">In Progress</div>
            <div class="stat-value" id="stat-progress">—</div>
        </div>
        <div class="stat-card hold">
            <div class="stat-label">On Hold</div>
            <div class="stat-value" id="stat-hold">—</div>
        </div>
        <div class="stat-card done">
            <div class="stat-label">Completed</div>
            <div class="stat-value" id="stat-completed">—</div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <div class="search-wrap">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="search" id="search-input" placeholder="Search projects, clients…" autocomplete="off">
        </div>
        <select id="filter-status" aria-label="Filter by status">
            <option value="">All Statuses</option>
            <option>Planning</option>
            <option>In Progress</option>
            <option>On Hold</option>
            <option>Completed</option>
        </select>
        <select id="filter-priority" aria-label="Filter by priority">
            <option value="">All Priorities</option>
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>
        <button class="btn btn-primary" id="btn-new-project" onclick="openModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            New Project
        </button>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table id="projects-table" role="table">
            <thead>
                <tr>
                    <th onclick="sortBy('client_name')" id="th-client_name">
                        Client <span class="sort-icon">↕</span>
                    </th>
                    <th onclick="sortBy('project_name')" id="th-project_name">
                        Project <span class="sort-icon">↕</span>
                    </th>
                    <th onclick="sortBy('status')" id="th-status">
                        Status <span class="sort-icon">↕</span>
                    </th>
                    <th onclick="sortBy('priority')" id="th-priority">
                        Priority <span class="sort-icon">↕</span>
                    </th>
                    <th onclick="sortBy('due_date')" id="th-due_date">
                        Due Date <span class="sort-icon">↕</span>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="projects-tbody">
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="spinner" style="margin: 0 auto;"></div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<!-- ── Project Modal ───────────────────────────────────────────── -->
<div class="modal-overlay" id="project-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title" id="modal-title-text">New Project</span>
            <button class="modal-close" onclick="closeModal()" aria-label="Close">✕</button>
        </div>
        <div class="modal-body">
            <form id="project-form" novalidate autocomplete="off">
                <input type="hidden" id="project-id">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="field-client-name">Client Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="field-client-name" placeholder="e.g. Acme Corporation" maxlength="255">
                        <span class="field-error" id="err-client-name"></span>
                    </div>
                    <div class="form-group">
                        <label for="field-project-name">Project Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="field-project-name" placeholder="e.g. Website Redesign" maxlength="255">
                        <span class="field-error" id="err-project-name"></span>
                    </div>
                    <div class="form-group full">
                        <label for="field-description">Description</label>
                        <textarea id="field-description" placeholder="Briefly describe the project scope…"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="field-status">Status <span style="color:var(--danger)">*</span></label>
                        <select id="field-status">
                            <option value="">— Select Status —</option>
                            <option>Planning</option>
                            <option>In Progress</option>
                            <option>On Hold</option>
                            <option>Completed</option>
                        </select>
                        <span class="field-error" id="err-status"></span>
                    </div>
                    <div class="form-group">
                        <label for="field-priority">Priority <span style="color:var(--danger)">*</span></label>
                        <select id="field-priority">
                            <option value="">— Select Priority —</option>
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                        </select>
                        <span class="field-error" id="err-priority"></span>
                    </div>
                    <div class="form-group">
                        <label for="field-start-date">Start Date</label>
                        <input type="date" id="field-start-date">
                        <span class="field-error" id="err-start-date"></span>
                    </div>
                    <div class="form-group">
                        <label for="field-due-date">Due Date</label>
                        <input type="date" id="field-due-date">
                        <span class="field-error" id="err-due-date"></span>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
            <button class="btn btn-primary" id="btn-save" onclick="saveProject()">
                <span id="save-label">Create Project</span>
            </button>
        </div>
    </div>
</div>

<!-- ── Confirm Dialog ──────────────────────────────────────────── -->
<div id="confirm-overlay">
    <div class="confirm-box">
        <div class="confirm-icon">🗑️</div>
        <div class="confirm-title">Delete Project?</div>
        <div class="confirm-text" id="confirm-text">This action cannot be undone.</div>
        <div class="confirm-actions">
            <button class="btn btn-ghost" onclick="closeConfirm()">Cancel</button>
            <button class="btn btn-danger" id="btn-confirm-delete" onclick="confirmDelete()">Delete</button>
        </div>
    </div>
</div>

<!-- ── Toast ───────────────────────────────────────────────────── -->
<div id="toast-container" role="status" aria-live="polite"></div>

<script>
// ── State ────────────────────────────────────────────────────────
const API = '/api/projects';
let allProjects = [];
let sortField = 'created_at';
let sortDir   = 'desc';
let deleteTargetId = null;

// ── API Helpers ──────────────────────────────────────────────────
async function apiFetch(url, options = {}) {
    const defaults = {
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    };
    const res = await fetch(url, { ...defaults, ...options, headers: { ...defaults.headers, ...(options.headers || {}) } });
    const data = await res.json();
    return { ok: res.ok, status: res.status, data };
}

// ── Load Projects ────────────────────────────────────────────────
async function loadProjects() {
    const search   = document.getElementById('search-input').value.trim();
    const status   = document.getElementById('filter-status').value;
    const priority = document.getElementById('filter-priority').value;

    const params = new URLSearchParams();
    if (search)   params.set('search', search);
    if (status)   params.set('status', status);
    if (priority) params.set('priority', priority);
    params.set('sort_by', sortField);
    params.set('sort_direction', sortDir);

    const { ok, data } = await apiFetch(`${API}?${params}`);
    if (!ok) { showToast('Failed to load projects.', 'error'); return; }

    allProjects = data.data;
    renderTable(allProjects);
    renderStats(allProjects);
}

// ── Render Table ─────────────────────────────────────────────────
function renderTable(projects) {
    const tbody = document.getElementById('projects-tbody');
    if (!projects.length) {
        tbody.innerHTML = `
            <tr><td colspan="6">
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>No projects found</h3>
                    <p>Try adjusting your filters or create a new project.</p>
                </div>
            </td></tr>`;
        return;
    }
    tbody.innerHTML = projects.map(p => {
        const statusCls  = { 'Planning': 'planning', 'In Progress': 'progress', 'On Hold': 'hold', 'Completed': 'completed' }[p.status] || '';
        const priorityCls = { 'Low': 'low', 'Medium': 'medium', 'High': 'high' }[p.priority] || '';
        const due = p.due_date ? new Date(p.due_date) : null;
        const today = new Date(); today.setHours(0,0,0,0);
        const overdue = due && due < today && p.status !== 'Completed';
        const dueFmt = due ? due.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
        return `<tr>
            <td>
                <div style="font-weight:600">${esc(p.client_name)}</div>
            </td>
            <td>
                <div style="font-weight:500">${esc(p.project_name)}</div>
                ${p.description ? `<div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px">${esc(p.description.substring(0,60))}${p.description.length > 60 ? '…' : ''}</div>` : ''}
            </td>
            <td><span class="badge badge-${statusCls}">${esc(p.status)}</span></td>
            <td><span class="badge badge-${priorityCls}">${esc(p.priority)}</span></td>
            <td class="date-info ${overdue ? 'date-overdue' : ''}">
                ${dueFmt}${overdue ? ' ⚠' : ''}
            </td>
            <td>
                <div class="actions">
                    <button class="icon-btn edit" onclick="editProject(${p.id})" title="Edit" aria-label="Edit project ${esc(p.project_name)}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </button>
                    <button class="icon-btn del" onclick="openDeleteConfirm(${p.id}, '${esc(p.project_name)}')" title="Delete" aria-label="Delete project ${esc(p.project_name)}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    </button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

// ── Stats ─────────────────────────────────────────────────────────
function renderStats(projects) {
    const count = (s) => projects.filter(p => p.status === s).length;
    document.getElementById('stat-total').textContent     = projects.length;
    document.getElementById('stat-planning').textContent  = count('Planning');
    document.getElementById('stat-progress').textContent  = count('In Progress');
    document.getElementById('stat-hold').textContent      = count('On Hold');
    document.getElementById('stat-completed').textContent = count('Completed');
    document.getElementById('header-count').textContent   = `${projects.length} Project${projects.length !== 1 ? 's' : ''}`;
}

// ── Sort ──────────────────────────────────────────────────────────
function sortBy(field) {
    if (sortField === field) {
        sortDir = sortDir === 'asc' ? 'desc' : 'asc';
    } else {
        sortField = field;
        sortDir = 'asc';
    }
    document.querySelectorAll('th').forEach(th => th.classList.remove('sorted'));
    const th = document.getElementById(`th-${field}`);
    if (th) {
        th.classList.add('sorted');
        th.querySelector('.sort-icon').textContent = sortDir === 'asc' ? '↑' : '↓';
    }
    loadProjects();
}

// ── Modal ─────────────────────────────────────────────────────────
function openModal(project = null) {
    clearFormErrors();
    document.getElementById('project-id').value          = project ? project.id : '';
    document.getElementById('field-client-name').value   = project ? project.client_name : '';
    document.getElementById('field-project-name').value  = project ? project.project_name : '';
    document.getElementById('field-description').value   = project ? (project.description || '') : '';
    document.getElementById('field-status').value        = project ? project.status : '';
    document.getElementById('field-priority').value      = project ? project.priority : '';
    document.getElementById('field-start-date').value    = project ? (project.start_date || '') : '';
    document.getElementById('field-due-date').value      = project ? (project.due_date || '') : '';
    document.getElementById('modal-title-text').textContent = project ? 'Edit Project' : 'New Project';
    document.getElementById('save-label').textContent       = project ? 'Save Changes' : 'Create Project';
    document.getElementById('project-modal').classList.add('open');
    setTimeout(() => document.getElementById('field-client-name').focus(), 100);
}

function closeModal() {
    document.getElementById('project-modal').classList.remove('open');
}

async function editProject(id) {
    const { ok, data } = await apiFetch(`${API}/${id}`);
    if (!ok) { showToast('Could not load project.', 'error'); return; }
    openModal(data.data);
}

// ── Save ──────────────────────────────────────────────────────────
async function saveProject() {
    clearFormErrors();
    const id = document.getElementById('project-id').value;
    const payload = {
        client_name:  document.getElementById('field-client-name').value.trim(),
        project_name: document.getElementById('field-project-name').value.trim(),
        description:  document.getElementById('field-description').value.trim(),
        status:       document.getElementById('field-status').value,
        priority:     document.getElementById('field-priority').value,
        start_date:   document.getElementById('field-start-date').value || null,
        due_date:     document.getElementById('field-due-date').value   || null,
    };

    // Client-side validation
    let valid = true;
    if (!payload.client_name)  { showFieldError('client-name', 'Client Name is required.'); valid = false; }
    if (!payload.project_name) { showFieldError('project-name', 'Project Name is required.'); valid = false; }
    if (!payload.status)       { showFieldError('status', 'Please select a status.'); valid = false; }
    if (!payload.priority)     { showFieldError('priority', 'Please select a priority.'); valid = false; }
    if (payload.start_date && payload.due_date && payload.due_date < payload.start_date) {
        showFieldError('due-date', 'Due Date cannot be earlier than Start Date.'); valid = false;
    }
    if (!valid) return;

    const btn = document.getElementById('btn-save');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div>';

    const url    = id ? `${API}/${id}` : API;
    const method = id ? 'PUT' : 'POST';
    const { ok, data } = await apiFetch(url, { method, body: JSON.stringify(payload) });

    btn.disabled = false;
    btn.innerHTML = `<span id="save-label">${id ? 'Save Changes' : 'Create Project'}</span>`;

    if (!ok) {
        if (data.errors) {
            Object.entries(data.errors).forEach(([key, msgs]) => {
                const fieldKey = key.replace('_', '-');
                showFieldError(fieldKey, msgs[0]);
            });
        }
        showToast(data.message || 'Something went wrong.', 'error');
        return;
    }

    showToast(id ? 'Project updated successfully!' : 'Project created successfully!', 'success');
    closeModal();
    loadProjects();
}

// ── Delete ────────────────────────────────────────────────────────
function openDeleteConfirm(id, name) {
    deleteTargetId = id;
    document.getElementById('confirm-text').textContent = `Are you sure you want to delete "${name}"? This cannot be undone.`;
    document.getElementById('confirm-overlay').classList.add('open');
}
function closeConfirm() {
    deleteTargetId = null;
    document.getElementById('confirm-overlay').classList.remove('open');
}
async function confirmDelete() {
    if (!deleteTargetId) return;
    const { ok, data } = await apiFetch(`${API}/${deleteTargetId}`, { method: 'DELETE' });
    closeConfirm();
    if (!ok) { showToast('Failed to delete project.', 'error'); return; }
    showToast('Project deleted.', 'success');
    loadProjects();
}

// ── Form Helpers ──────────────────────────────────────────────────
function showFieldError(fieldKey, msg) {
    const errEl = document.getElementById(`err-${fieldKey}`);
    const inp   = document.getElementById(`field-${fieldKey}`);
    if (errEl) { errEl.textContent = msg; errEl.classList.add('show'); }
    if (inp)   inp.classList.add('invalid');
}
function clearFormErrors() {
    document.querySelectorAll('.field-error').forEach(el => { el.textContent = ''; el.classList.remove('show'); });
    document.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));
}

// ── Toast ─────────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span>${type === 'success' ? '✓' : '✕'}</span> ${esc(msg)}`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

// ── Escape HTML ───────────────────────────────────────────────────
function esc(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

// ── Event Listeners ───────────────────────────────────────────────
let searchTimer;
document.getElementById('search-input').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadProjects, 300);
});
document.getElementById('filter-status').addEventListener('change', loadProjects);
document.getElementById('filter-priority').addEventListener('change', loadProjects);

// Close modal on backdrop click
document.getElementById('project-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
document.getElementById('confirm-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeConfirm();
});

// Keyboard: Escape closes modals
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeModal();
        closeConfirm();
    }
});

// ── Theme Engine ──────────────────────────────────────────────────
const THEME_KEY = 'cpt-theme';   // cpt = client project tracker
const html      = document.documentElement;

function applyTheme(mode) {
    // mode: 'light' | 'dark' | 'system'
    const resolved = mode === 'system'
        ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
        : mode;
    html.setAttribute('data-theme', resolved);

    // Update active button
    ['light', 'system', 'dark'].forEach(m => {
        document.getElementById(`theme-${m}`)?.classList.toggle('active', m === mode);
    });
}

function setTheme(mode) {
    localStorage.setItem(THEME_KEY, mode);
    applyTheme(mode);
}

// React to OS-level preference changes when in System mode
window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', () => {
    const stored = localStorage.getItem(THEME_KEY) || 'system';
    if (stored === 'system') applyTheme('system');
});

// Initialise from stored preference (default: system)
applyTheme(localStorage.getItem(THEME_KEY) || 'system');

// ── Init ──────────────────────────────────────────────────────────
loadProjects();
</script>
</body>
</html>

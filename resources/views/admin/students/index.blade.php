@extends('layouts.admin')

@section('content')

{{-- ═══════════════════════════════════════════════════════════════
     MUSHAF AL NOOR — Students Management Page
     Design: Refined Islamic-inspired dark/light admin UI
     Fonts: Nunito Sans (body) + Playfair Display (headings)
     Color: Deep teal primary, warm amber accent, clean whites
══════════════════════════════════════════════════════════════════ --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap');

    :root {
        --teal-900: #0d3b35;
        --teal-800: #134e45;
        --teal-700: #1a6458;
        --teal-600: #1f7a6b;
        --teal-500: #259280;
        --teal-400: #34b49f;
        --teal-100: #d0f4ee;
        --teal-50:  #edfaf7;

        --amber-500: #d97706;
        --amber-400: #f59e0b;
        --amber-100: #fef3c7;

        --red-500:   #dc2626;
        --red-100:   #fee2e2;

        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-400: #94a3b8;
        --slate-200: #e2e8f0;
        --slate-100: #f1f5f9;
        --slate-50:  #f8fafc;

        --card-bg:    #ffffff;
        --card-border: #e2e8f0;
        --page-bg:    #f0f4f7;
        --text-main:  #1e293b;
        --text-muted: #64748b;
        --radius-lg:  16px;
        --radius-md:  10px;
        --radius-sm:  6px;
        --shadow-card: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
        --shadow-elevated: 0 4px 24px rgba(13,59,53,.10);
    }

    .dark {
        --card-bg:    #1a2535;
        --card-border: #283347;
        --page-bg:    #111827;
        --text-main:  #e8edf3;
        --text-muted: #8fa3bc;
        --shadow-card: 0 1px 3px rgba(0,0,0,.3), 0 4px 16px rgba(0,0,0,.2);
        --shadow-elevated: 0 4px 24px rgba(0,0,0,.35);
    }

    /* ── FONT OVERRIDE for this page ── */
    .students-page, .students-page * {
        font-family: 'Nunito Sans', sans-serif;
    }

    /* ── PAGE WRAPPER ── */
    .students-page { padding: 0; }

    /* ── TOP HERO BAR ── */
    .page-hero {
        background: linear-gradient(135deg, var(--teal-900) 0%, var(--teal-700) 60%, var(--teal-600) 100%);
        border-radius: var(--radius-lg);
        padding: 28px 32px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 80% 50%, rgba(52,180,159,.15) 0%, transparent 60%),
                          radial-gradient(circle at 10% 80%, rgba(25,100,88,.3) 0%, transparent 50%);
    }
    .page-hero::after {
        content: '\0627\0644\0637\0644\0627\0628'; /* Arabic "Al-Tullab" */
        position: absolute;
        right: 32px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 72px;
        color: rgba(255,255,255,.06);
        font-weight: 700;
        letter-spacing: 4px;
        pointer-events: none;
        user-select: none;
    }
    .page-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    .page-hero-left { display: flex; align-items: center; gap: 16px; }
    .page-hero-icon {
        width: 52px; height: 52px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; color: #fff;
        backdrop-filter: blur(4px);
    }
    .page-hero-title {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-weight: 600;
        color: #fff;
        margin: 0 0 2px;
        line-height: 1.2;
    }
    .page-hero-sub {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }
    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #fff;
        color: var(--teal-800);
        font-size: 13.5px;
        font-weight: 600;
        border-radius: var(--radius-md);
        text-decoration: none;
        transition: all .2s;
        box-shadow: 0 2px 8px rgba(0,0,0,.15);
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-add:hover {
        background: var(--teal-50);
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(0,0,0,.18);
    }
    .btn-add i { font-size: 12px; }

    /* ── STATS STRIP ── */
    .stats-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: var(--radius-md);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: var(--shadow-card);
        transition: transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-elevated); }
    .stat-icon {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .stat-icon.teal   { background: var(--teal-50);  color: var(--teal-600); }
    .stat-icon.amber  { background: var(--amber-100); color: var(--amber-500); }
    .stat-icon.green  { background: #ecfdf5; color: #059669; }
    .stat-icon.red    { background: var(--red-100);   color: var(--red-500); }
    .dark .stat-icon.teal   { background: rgba(37,146,128,.15); color: var(--teal-400); }
    .dark .stat-icon.amber  { background: rgba(245,158,11,.12); color: #fbbf24; }
    .dark .stat-icon.green  { background: rgba(5,150,105,.12);  color: #34d399; }
    .dark .stat-icon.red    { background: rgba(220,38,38,.12);   color: #f87171; }
    .stat-num {
        font-size: 22px; font-weight: 700;
        color: var(--text-main); line-height: 1;
    }
    .stat-label {
        font-size: 12px; color: var(--text-muted);
        margin-top: 2px; font-weight: 500;
    }

    /* ── ALERT ── */
    .alert-success {
        display: flex; align-items: center; gap: 10px;
        background: var(--teal-50); border: 1px solid var(--teal-100);
        color: var(--teal-700); border-radius: var(--radius-md);
        padding: 12px 16px; font-size: 13.5px; font-weight: 500;
        margin-bottom: 18px;
    }
    .dark .alert-success {
        background: rgba(37,146,128,.1); border-color: rgba(37,146,128,.25);
        color: var(--teal-400);
    }
    .alert-success i { font-size: 15px; }

    /* ── MAIN TABLE CARD ── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-card);
        overflow: hidden;
    }

    /* ── TABLE TOOLBAR ── */
    .table-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--card-border);
    }
    .toolbar-left { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .filter-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px;
        border: 1px solid var(--card-border);
        background: transparent;
        color: var(--text-muted);
        border-radius: var(--radius-sm);
        font-size: 12.5px; font-weight: 600;
        cursor: pointer; transition: all .15s;
        font-family: 'Nunito Sans', sans-serif;
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--teal-600); border-color: var(--teal-600);
        color: #fff;
    }
    .filter-btn.active { background: var(--teal-700); border-color: var(--teal-700); }
    .search-wrap {
        position: relative; display: flex; align-items: center;
    }
    .search-wrap i {
        position: absolute; left: 11px;
        color: var(--text-muted); font-size: 13px; pointer-events: none;
    }
    #customSearch {
        padding: 8px 14px 8px 34px;
        border: 1px solid var(--card-border);
        border-radius: var(--radius-sm);
        background: var(--page-bg);
        color: var(--text-main);
        font-size: 13px;
        width: 220px;
        transition: border-color .2s, width .3s;
        font-family: 'Nunito Sans', sans-serif;
        outline: none;
    }
    #customSearch:focus {
        border-color: var(--teal-400);
        width: 260px;
        box-shadow: 0 0 0 3px rgba(37,146,128,.12);
    }
    .dark #customSearch { background: var(--slate-800); border-color: var(--card-border); }

    /* ── TABLE ── */
    .students-table { width: 100%; border-collapse: collapse; }
    .students-table thead tr {
        background: var(--page-bg);
        border-bottom: 1px solid var(--card-border);
    }
    .dark .students-table thead tr { background: rgba(255,255,255,.03); }
    .students-table th {
        padding: 11px 16px;
        font-size: 11px; font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .7px;
        white-space: nowrap;
    }
    .students-table th:first-child { padding-left: 20px; }
    .students-table td { padding: 13px 16px; vertical-align: middle; }
    .students-table td:first-child { padding-left: 20px; }
    .students-table tbody tr {
        border-bottom: 1px solid var(--card-border);
        transition: background .12s;
    }
    .students-table tbody tr:last-child { border-bottom: none; }
    .students-table tbody tr:hover { background: rgba(37,146,128,.04); }
    .dark .students-table tbody tr:hover { background: rgba(37,146,128,.06); }

    /* Row number */
    .row-num {
        font-size: 12px; font-weight: 600;
        color: var(--text-muted);
    }

    /* Student name + avatar */
    .student-cell { display: flex; align-items: center; gap: 10px; }
    .student-avatar {
        width: 36px; height: 36px; border-radius: 10px;
        background: linear-gradient(135deg, var(--teal-600), var(--teal-400));
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff;
        flex-shrink: 0; letter-spacing: .5px;
        text-transform: uppercase;
    }
    .student-name { font-size: 13.5px; font-weight: 600; color: var(--text-main); }
    .student-id   { font-size: 11.5px; color: var(--text-muted); }

    /* Email */
    .email-cell {
        font-size: 13px; color: var(--text-muted);
        max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }

    /* Phone */
    .phone-cell { font-size: 13px; color: var(--text-muted); }

    /* Age + gender */
    .meta-cell { font-size: 13px; color: var(--text-main); }
    .gender-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 12px; font-weight: 600; padding: 3px 9px;
        border-radius: 20px;
    }
    .gender-badge.male   { background: #eff6ff; color: #2563eb; }
    .gender-badge.female { background: #fdf2f8; color: #9d174d; }
    .gender-badge.other  { background: var(--teal-50); color: var(--teal-700); }
    .dark .gender-badge.male   { background: rgba(37,99,235,.15); color: #93c5fd; }
    .dark .gender-badge.female { background: rgba(157,23,77,.15);  color: #f9a8d4; }
    .dark .gender-badge.other  { background: rgba(37,146,128,.15); color: var(--teal-400); }

    /* Status pill */
    .status-pill {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11.5px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        letter-spacing: .3px; text-transform: capitalize;
    }
    .status-pill::before {
        content: ''; width: 6px; height: 6px; border-radius: 50%;
    }
    .status-pill.active  { background: #ecfdf5; color: #065f46; }
    .status-pill.active::before  { background: #10b981; box-shadow: 0 0 0 2px #a7f3d0; }
    .status-pill.inactive { background: #fef2f2; color: #991b1b; }
    .status-pill.inactive::before { background: #ef4444; }
    .dark .status-pill.active  { background: rgba(16,185,129,.12); color: #6ee7b7; }
    .dark .status-pill.active::before  { background: #10b981; box-shadow: 0 0 0 2px rgba(16,185,129,.25); }
    .dark .status-pill.inactive { background: rgba(239,68,68,.12); color: #fca5a5; }
    .dark .status-pill.inactive::before { background: #ef4444; }

    /* Action buttons */
    .action-wrap { display: flex; align-items: center; gap: 6px; }
    .action-btn {
        width: 32px; height: 32px; border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; border: 1px solid transparent;
        transition: all .15s; cursor: pointer;
        text-decoration: none; background: transparent;
    }
    .action-btn.view {
        color: var(--teal-600); border-color: var(--teal-100);
        background: var(--teal-50);
    }
    .action-btn.view:hover { background: var(--teal-600); color: #fff; border-color: var(--teal-600); }
    .action-btn.edit {
        color: var(--amber-500); border-color: var(--amber-100);
        background: #fffbeb;
    }
    .action-btn.edit:hover { background: var(--amber-500); color: #fff; border-color: var(--amber-500); }
    .action-btn.delete {
        color: var(--red-500); border-color: var(--red-100);
        background: #fef9f9;
    }
    .action-btn.delete:hover { background: var(--red-500); color: #fff; border-color: var(--red-500); }
    .dark .action-btn.view   { background: rgba(37,146,128,.1); border-color: rgba(37,146,128,.2); color: var(--teal-400); }
    .dark .action-btn.edit   { background: rgba(245,158,11,.1); border-color: rgba(245,158,11,.2); color: #fbbf24; }
    .dark .action-btn.delete { background: rgba(239,68,68,.1);  border-color: rgba(239,68,68,.2);  color: #f87171; }

    /* ── EMPTY STATE ── */
    .empty-state {
        text-align: center; padding: 60px 20px;
    }
    .empty-icon {
        width: 72px; height: 72px; border-radius: 20px;
        background: var(--teal-50); display: inline-flex;
        align-items: center; justify-content: center;
        font-size: 28px; color: var(--teal-400);
        margin-bottom: 16px;
    }
    .dark .empty-icon { background: rgba(37,146,128,.1); }
    .empty-state h3 { font-size: 16px; font-weight: 600; color: var(--text-main); margin: 0 0 6px; }
    .empty-state p  { font-size: 13px; color: var(--text-muted); margin: 0 0 20px; }

    /* ── BOTTOM BAR ── */
    .table-footer {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
        padding: 14px 20px;
        border-top: 1px solid var(--card-border);
        background: var(--page-bg);
    }
    .dark .table-footer { background: rgba(255,255,255,.02); }
    .footer-info { font-size: 12.5px; color: var(--text-muted); }
    .footer-info span { font-weight: 700; color: var(--text-main); }

    /* DataTables: hide default and use custom search */
    .dataTables_wrapper .dataTables_filter { display: none !important; }
    .dataTables_wrapper .dataTables_length { display: none !important; }
    .dataTables_wrapper .dataTables_info   {
        font-size: 12.5px; color: var(--text-muted);
        font-family: 'Nunito Sans', sans-serif; padding: 0 !important;
    }
    .dataTables_wrapper .dataTables_paginate {
        font-family: 'Nunito Sans', sans-serif;
        padding: 0 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 32px; height: 32px; padding: 0 10px !important;
        border-radius: var(--radius-sm) !important;
        font-size: 12.5px !important; font-weight: 600;
        color: var(--text-muted) !important;
        border: 1px solid transparent !important;
        margin: 0 2px; line-height: 32px;
        transition: all .15s;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: var(--teal-50) !important;
        border-color: var(--teal-100) !important;
        color: var(--teal-700) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--teal-600) !important;
        border-color: var(--teal-600) !important;
        color: #fff !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: .35; cursor: not-allowed !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: rgba(37,146,128,.12) !important;
        border-color: rgba(37,146,128,.2) !important;
        color: var(--teal-400) !important;
    }

    /* ── CONFIRM DELETE MODAL ── */
    .modal-overlay {
        position: fixed; inset: 0; z-index: 1000;
        background: rgba(0,0,0,.5); backdrop-filter: blur(4px);
        display: none; align-items: center; justify-content: center; padding: 20px;
    }
    .modal-overlay.show { display: flex; }
    .modal-box {
        background: var(--card-bg); border-radius: var(--radius-lg);
        padding: 32px 28px; max-width: 380px; width: 100%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
        animation: modalIn .25s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes modalIn { from { transform: scale(.88); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .modal-danger-icon {
        width: 60px; height: 60px; border-radius: 16px;
        background: var(--red-100); display: inline-flex;
        align-items: center; justify-content: center;
        font-size: 24px; color: var(--red-500); margin-bottom: 16px;
    }
    .dark .modal-danger-icon { background: rgba(239,68,68,.15); color: #f87171; }
    .modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 19px; font-weight: 600;
        color: var(--text-main); margin: 0 0 8px;
    }
    .modal-text { font-size: 13.5px; color: var(--text-muted); margin: 0 0 24px; line-height: 1.6; }
    .modal-actions { display: flex; gap: 10px; justify-content: center; }
    .modal-btn {
        flex: 1; padding: 10px 0; border-radius: var(--radius-md);
        font-size: 13.5px; font-weight: 700; border: none; cursor: pointer;
        transition: all .15s; font-family: 'Nunito Sans', sans-serif;
    }
    .modal-btn.cancel {
        background: var(--slate-100); color: var(--text-muted);
        border: 1px solid var(--card-border);
    }
    .modal-btn.cancel:hover { background: var(--slate-200); color: var(--text-main); }
    .modal-btn.confirm { background: var(--red-500); color: #fff; }
    .modal-btn.confirm:hover { background: #b91c1c; transform: translateY(-1px); }
    .dark .modal-btn.cancel { background: var(--slate-700); border-color: var(--slate-600); color: var(--text-muted); }

    /* ── ANIMATE ROWS IN ── */
    @keyframes rowFadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .students-table tbody tr {
        animation: rowFadeIn .3s ease both;
    }
    .students-table tbody tr:nth-child(1)  { animation-delay: .03s; }
    .students-table tbody tr:nth-child(2)  { animation-delay: .06s; }
    .students-table tbody tr:nth-child(3)  { animation-delay: .09s; }
    .students-table tbody tr:nth-child(4)  { animation-delay: .12s; }
    .students-table tbody tr:nth-child(5)  { animation-delay: .15s; }
    .students-table tbody tr:nth-child(6)  { animation-delay: .18s; }
    .students-table tbody tr:nth-child(7)  { animation-delay: .21s; }
    .students-table tbody tr:nth-child(8)  { animation-delay: .24s; }
</style>

<div class="students-page">

    {{-- ── HERO BAR ── --}}
    <div class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-left">
                <div class="page-hero-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <h2 class="page-hero-title">Students</h2>
                    <p class="page-hero-sub">Manage enrolled students &amp; track their progress</p>
                </div>
            </div>
            <a href="{{ route('admin.students.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Add New Student
            </a>
        </div>
    </div>

    {{-- ── SUCCESS ALERT ── --}}
    @if(session('success'))
    <div class="alert-success">
        <i class="fas fa-circle-check"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- ── STATS STRIP ── --}}
    <div class="stats-strip">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-num" id="stat-total">{{ $students->count() }}</div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
            <div>
                <div class="stat-num" id="stat-active">{{ $students->where('user.status','active')->count() }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-circle-xmark"></i></div>
            <div>
                <div class="stat-num" id="stat-inactive">{{ $students->where('user.status','inactive')->count() }}</div>
                <div class="stat-label">Inactive</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber"><i class="fas fa-venus-mars"></i></div>
            <div>
                <div class="stat-num">{{ $students->where('gender','female')->count() }}</div>
                <div class="stat-label">Female Students</div>
            </div>
        </div>
    </div>

    {{-- ── TABLE CARD ── --}}
    <div class="table-card">

        {{-- Toolbar --}}
        <div class="table-toolbar">
            <div class="toolbar-left">
                <button class="filter-btn active" onclick="filterTable('all', this)">
                    <i class="fas fa-list-ul"></i> All
                </button>
                <button class="filter-btn" onclick="filterTable('active', this)">
                    <i class="fas fa-circle-check"></i> Active
                </button>
                <button class="filter-btn" onclick="filterTable('inactive', this)">
                    <i class="fas fa-circle-xmark"></i> Inactive
                </button>
                <button class="filter-btn" onclick="filterTable('male', this)">
                    <i class="fas fa-mars"></i> Male
                </button>
                <button class="filter-btn" onclick="filterTable('female', this)">
                    <i class="fas fa-venus"></i> Female
                </button>
            </div>
            <div class="search-wrap">
                <i class="fas fa-magnifying-glass"></i>
                <input type="text" id="customSearch" placeholder="Search students…">
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            @if($students->count())
            <table class="students-table" id="studentsTable">
                <thead>
                    <tr>
                        <th style="width:48px">#</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th style="width:60px">Age</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th style="width:110px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    @php
                        $initials = collect(explode(' ', $student->user->name))->map(fn($w)=>strtoupper(substr($w,0,1)))->take(2)->implode('');
                        $genderClass = strtolower($student->gender ?? 'other');
                        $genderLabel = ucfirst($student->gender ?? 'N/A');
                        $genderIcon  = $genderClass === 'male' ? 'fa-mars' : ($genderClass === 'female' ? 'fa-venus' : 'fa-genderless');
                        $statusClass = strtolower($student->user->status ?? 'inactive');
                    @endphp
                    <tr
                        data-status="{{ $statusClass }}"
                        data-gender="{{ $genderClass }}"
                    >
                        {{-- # --}}
                        <td><span class="row-num">{{ $loop->iteration }}</span></td>

                        {{-- Student name + avatar --}}
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">{{ $initials }}</div>
                                <div>
                                    <div class="student-name">{{ $student->user->name }}</div>
                                    <div class="student-id">ID #{{ $student->id }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td>
                            <span class="email-cell" title="{{ $student->user->email }}">
                                {{ $student->user->email }}
                            </span>
                        </td>

                        {{-- Phone --}}
                        <td>
                            <span class="phone-cell">
                                {{ $student->user->phone ?? '—' }}
                            </span>
                        </td>

                        {{-- Age --}}
                        <td><span class="meta-cell">{{ $student->age ?? '—' }}</span></td>

                        {{-- Gender --}}
                        <td>
                            <span class="gender-badge {{ $genderClass }}">
                                <i class="fas {{ $genderIcon }}" style="font-size:10px"></i>
                                {{ $genderLabel }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="status-pill {{ $statusClass }}">
                                {{ ucfirst($statusClass) }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('admin.students.show', $student) }}"
                                   class="action-btn view" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.students.edit', $student) }}"
                                   class="action-btn edit" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.students.destroy', $student) }}"
                                      method="POST"
                                      onsubmit="return false;"
                                      id="del-form-{{ $student->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="action-btn delete"
                                            title="Delete"
                                            onclick="openDeleteModal({{ $student->id }}, '{{ addslashes($student->user->name) }}')">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-user-graduate"></i></div>
                <h3>No students yet</h3>
                <p>Add your first student to get started with your academy.</p>
                <a href="{{ route('admin.students.create') }}" class="btn-add" style="display:inline-flex; color: var(--teal-800);">
                    <i class="fas fa-plus"></i> Add First Student
                </a>
            </div>
            @endif
        </div>

        {{-- Footer (pagination injected here by DataTables) --}}
        <div class="table-footer">
            <div class="footer-info" id="footerInfo">
                Showing <span>all</span> students
            </div>
            <div id="paginationContainer"></div>
        </div>
    </div>

</div>

{{-- ── DELETE CONFIRMATION MODAL ── --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-danger-icon">
            <i class="fas fa-trash-can"></i>
        </div>
        <h3 class="modal-title">Remove Student?</h3>
        <p class="modal-text">
            You are about to permanently remove
            <strong id="modalStudentName"></strong>
            from the academy. This action cannot be undone.
        </p>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="modal-btn confirm" id="modalConfirmBtn">Yes, Remove</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── DataTables init ─────────────────────────────────────────────
const table = $('#studentsTable').DataTable({
    pageLength: 25,
    responsive: true,
    dom: 'tip',   // info, table, pagination — no search/length (we handle those)
    language: {
        info:      'Showing _START_–_END_ of <span>_TOTAL_</span> students',
        paginate:  { previous: '<i class="fas fa-chevron-left" style="font-size:11px"></i>', next: '<i class="fas fa-chevron-right" style="font-size:11px"></i>' },
        emptyTable:'No students found',
        zeroRecords:'No students match your search',
    },
    drawCallback: function() {
        // Move pagination inside our footer
        const pg = document.querySelector('.dataTables_paginate');
        const info = document.querySelector('.dataTables_info');
        if (pg) document.getElementById('paginationContainer').appendChild(pg);
        if (info) document.getElementById('footerInfo').replaceWith(info);
    }
});

// ── Custom search ───────────────────────────────────────────────
document.getElementById('customSearch').addEventListener('input', function() {
    table.search(this.value).draw();
});

// ── Status / gender filter ──────────────────────────────────────
let activeFilter = 'all';

function filterTable(filter, btn) {
    activeFilter = filter;

    // Update buttons
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Custom search via DataTables column search or row visibility
    $.fn.dataTable.ext.search = [];

    if (filter !== 'all') {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex, rowData, counter) {
            const row = table.row(dataIndex).node();
            if (!row) return true;
            const status = row.getAttribute('data-status') || '';
            const gender = row.getAttribute('data-gender') || '';

            if (filter === 'active')   return status === 'active';
            if (filter === 'inactive') return status === 'inactive';
            if (filter === 'male')     return gender === 'male';
            if (filter === 'female')   return gender === 'female';
            return true;
        });
    }

    table.draw();
}

// ── Delete modal ────────────────────────────────────────────────
let pendingFormId = null;

function openDeleteModal(studentId, studentName) {
    pendingFormId = studentId;
    document.getElementById('modalStudentName').textContent = studentName;
    document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
    pendingFormId = null;
}

document.getElementById('modalConfirmBtn').addEventListener('click', function() {
    if (pendingFormId) {
        document.getElementById('del-form-' + pendingFormId).submit();
    }
});

// Close modal on overlay click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// ESC key
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeDeleteModal();
});
</script>
@endpush
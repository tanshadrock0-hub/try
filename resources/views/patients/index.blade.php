<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Wellmeadows — Patient Management</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --navy:#1B2D5B; --navy-light:#2a4080; --sky:#5B9BD5; --sky-light:#A8CBF0;
    --sky-pale:#D6EAFA; --off-white:#F4F8FC; --muted:#6B7E9F; --border:#C8D9EE;
    --text:#1a2640; --sidebar-w:210px; --error:#D94F4F; --success:#2E8B6A; --warn:#C88000;
  }
  body { font-family:'DM Sans',sans-serif; background:var(--off-white); color:var(--text); display:flex; min-height:100vh; }

  /* SIDEBAR */
  .sidebar { width:var(--sidebar-w); background:var(--navy); display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:100; }
  .sidebar-logo { padding:22px 20px 18px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; gap:10px; }
  .logo-icon-sm { width:34px; height:34px; background:var(--sky); border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
  .logo-icon-sm svg { width:18px; height:18px; fill:white; }
  .logo-text { font-family:'Playfair Display',serif; font-size:13px; color:white; line-height:1.2; }
  .logo-text span { display:block; font-family:'DM Sans',sans-serif; font-size:9px; color:var(--sky-light); letter-spacing:1px; text-transform:uppercase; font-weight:400; }
  .nav-section { padding:16px 12px 8px; font-size:9px; letter-spacing:1.5px; text-transform:uppercase; color:rgba(255,255,255,0.3); font-weight:500; }
  .nav-item { display:flex; align-items:center; gap:10px; padding:10px 16px; margin:1px 8px; border-radius:8px; cursor:pointer; color:rgba(255,255,255,0.55); font-size:13px; font-weight:400; transition:all 0.15s; text-decoration:none; }
  .nav-item:hover { background:rgba(255,255,255,0.08); color:white; }
  .nav-item.active { background:rgba(91,155,213,0.25); color:white; font-weight:500; }
  .nav-item svg { width:16px; height:16px; flex-shrink:0; opacity:0.8; }
  .nav-item.active svg { opacity:1; }
  .sidebar-footer { margin-top:auto; padding:16px 12px; border-top:1px solid rgba(255,255,255,0.08); }
  .avatar { width:32px; height:32px; border-radius:50%; background:var(--sky); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:600; color:white; flex-shrink:0; }
  .user-card { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; }
  .user-name { font-size:12px; font-weight:500; color:white; }
  .user-role { font-size:10px; color:var(--sky-light); }
  .sign-out-btn { width:100%; margin-top:6px; padding:8px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1); border-radius:7px; color:rgba(255,255,255,0.5); font-family:'DM Sans',sans-serif; font-size:12px; cursor:pointer; }
  .sign-out-btn:hover { background:rgba(255,255,255,0.12); color:white; }

  /* MAIN */
  .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }
  .topbar { background:white; border-bottom:1px solid var(--border); padding:0 28px; height:58px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; }
  .topbar-left h2 { font-family:'Playfair Display',serif; font-size:20px; }
  .topbar-right { display:flex; align-items:center; gap:10px; }
  .date-badge { font-size:12px; color:var(--muted); background:var(--off-white); border:1px solid var(--border); border-radius:6px; padding:5px 12px; }
  .add-btn { display:flex; align-items:center; gap:6px; padding:8px 16px; background:var(--navy); color:white; border:none; border-radius:8px; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; cursor:pointer; }
  .add-btn:hover { background:var(--navy-light); }
  .add-btn svg { width:14px; height:14px; fill:none; stroke:white; stroke-width:2; stroke-linecap:round; }

  /* CONTENT */
  .content { padding:24px 28px; flex:1; }
  .stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
  .stat-card { background:var(--navy); border-radius:12px; padding:18px 20px; color:white; }
  .stat-card.light { background:white; border:1px solid var(--border); color:var(--text); }
  .stat-label { font-size:11px; text-transform:uppercase; letter-spacing:1px; opacity:0.65; margin-bottom:8px; }
  .stat-value { font-family:'Playfair Display',serif; font-size:30px; line-height:1; }
  .stat-sub { font-size:11px; opacity:0.55; margin-top:4px; }

  /* TABS */
  .tab-bar { display:flex; border-bottom:1.5px solid var(--border); margin-bottom:20px; }
  .tab { padding:10px 18px; font-size:13px; font-weight:500; color:var(--muted); cursor:pointer; border-bottom:2.5px solid transparent; margin-bottom:-1.5px; transition:all 0.15s; white-space:nowrap; }
  .tab:hover { color:var(--navy); }
  .tab.active { color:var(--navy); border-bottom-color:var(--navy); }
  .panel { display:none; }
  .panel.active { display:block; }

  /* TABLE */
  .table-card { background:white; border:1px solid var(--border); border-radius:12px; overflow:visible; }
  .table-header { display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid var(--border); gap:12px; flex-wrap:wrap; }
  .table-title { font-size:14px; font-weight:500; }

  /* LIVE SEARCH */
  .search-wrap { position:relative; }
  .search-box { display:flex; align-items:center; gap:8px; border:1.5px solid var(--border); border-radius:8px; padding:6px 12px; background:var(--off-white); }
  .search-box svg { width:14px; height:14px; stroke:var(--muted); stroke-width:2; fill:none; flex-shrink:0; }
  .search-box input { border:none; background:transparent; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text); outline:none; width:200px; }
  .search-box input::placeholder { color:var(--muted); }
  .search-dropdown { position:absolute; top:calc(100% + 6px); left:0; right:0; background:white; border:1.5px solid var(--border); border-radius:10px; box-shadow:0 8px 24px rgba(27,45,91,0.12); z-index:300; overflow:hidden; display:none; }
  .search-dropdown.open { display:block; }
  .search-item { display:flex; align-items:center; gap:10px; padding:10px 14px; cursor:pointer; transition:background 0.1s; }
  .search-item:hover { background:var(--off-white); }
  .search-item .s-av { width:28px; height:28px; border-radius:50%; background:#E3EFFE; color:#1B4FA8; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:600; flex-shrink:0; }
  .search-item .s-name { font-size:13px; font-weight:500; }
  .search-item .s-status { font-size:11px; color:var(--muted); }
  .search-no-result { padding:14px; text-align:center; font-size:13px; color:var(--muted); }

  table { width:100%; border-collapse:collapse; font-size:13px; }
  thead th { text-align:left; padding:10px 20px; font-size:11px; text-transform:uppercase; letter-spacing:0.8px; color:var(--muted); font-weight:500; background:var(--off-white); border-bottom:1px solid var(--border); }
  tbody tr { border-bottom:1px solid rgba(200,217,238,0.4); transition:background 0.1s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:var(--off-white); }
  td { padding:12px 20px; vertical-align:middle; }
  .patient-cell { display:flex; align-items:center; gap:10px; }
  .av-sm { width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:600; flex-shrink:0; }
  .status-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500; }
  .status-Admitted { background:#E3F7EF; color:#1B7A54; }
  .status-Discharged { background:#F0F0F0; color:#555; }
  .status-Outpatient { background:#E3EFFE; color:#1B4FA8; }
  .action-btn { padding:4px 10px; border-radius:6px; border:1px solid var(--border); background:white; font-family:'DM Sans',sans-serif; font-size:11px; color:var(--navy); cursor:pointer; font-weight:500; transition:all 0.1s; }
  .action-btn:hover { background:var(--sky-pale); border-color:var(--sky); }
  .action-btn.del { color:var(--error); border-color:#f5c5c5; }
  .action-btn.del:hover { background:#FFF0F0; }
  .action-btn.success { color:var(--success); border-color:#9FE1CB; }
  .action-btn.success:hover { background:#E3F7EF; }
  .pagination-wrap { padding:12px 20px; display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--border); font-size:12px; color:var(--muted); }

  /* MEDICAL RECORDS TAB */
  .record-card { background:white; border:1px solid var(--border); border-radius:12px; padding:18px 20px; margin-bottom:12px; }
  .record-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
  .record-patient { font-weight:500; font-size:14px; }
  .record-date { font-size:11px; color:var(--muted); }
  .record-body { display:grid; grid-template-columns:1fr 1fr; gap:10px; font-size:13px; }
  .record-field label { font-size:10px; text-transform:uppercase; color:var(--muted); letter-spacing:0.5px; display:block; margin-bottom:2px; }

  /* WARDS TAB */
  .ward-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
  .ward-card { background:white; border:1px solid var(--border); border-radius:12px; padding:18px 20px; }
  .ward-name { font-weight:500; font-size:14px; margin-bottom:4px; }
  .ward-stat { font-size:11px; color:var(--muted); margin-bottom:12px; }
  .bed-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:6px; margin-bottom:12px; }
  .bed-pill { padding:4px 0; border-radius:6px; text-align:center; font-size:11px; font-weight:500; }
  .bed-occupied { background:#FDEDEC; color:#C0392B; }
  .bed-available { background:#E3F7EF; color:#1B7A54; }

  /* ADMISSION TAB */
  .admission-row { background:white; border:1px solid var(--border); border-radius:10px; padding:14px 18px; display:flex; align-items:center; gap:16px; margin-bottom:10px; flex-wrap:wrap; }
  .adm-info { flex:1; min-width:160px; }
  .adm-name { font-weight:500; font-size:13px; }
  .adm-sub { font-size:11px; color:var(--muted); }

  /* FLASH */
  .flash { padding:12px 20px; border-radius:8px; margin-bottom:16px; font-size:13px; font-weight:500; }
  .flash.success { background:#E3F7EF; color:#1B7A54; border:1px solid #9FE1CB; }
  .flash.error { background:#FDEDEC; color:#C0392B; border:1px solid #F5C6C6; }

  /* MODAL */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(10,18,40,0.55); z-index:200; align-items:center; justify-content:center; padding:20px; overflow-y:auto; }
  .modal-overlay.open { display:flex; }
  .modal { background:white; border-radius:14px; padding:28px 32px; width:100%; max-width:520px; position:relative; margin:auto; }
  .modal h3 { font-family:'Playfair Display',serif; font-size:20px; margin-bottom:6px; }
  .modal-sub { font-size:12px; color:var(--muted); margin-bottom:20px; }
  .modal-fields { display:flex; flex-direction:column; gap:14px; }
  .modal-row { display:flex; gap:12px; }
  .modal-row .mfield { flex:1; }
  .mfield { display:flex; flex-direction:column; gap:5px; }
  .mfield label { font-size:11px; font-weight:500; text-transform:uppercase; letter-spacing:0.5px; color:var(--text); }
  .mfield input, .mfield select, .mfield textarea { border:1.5px solid var(--border); border-radius:7px; padding:8px 12px; font-family:'DM Sans',sans-serif; font-size:13px; outline:none; width:100%; }
  .mfield input:focus, .mfield select:focus, .mfield textarea:focus { border-color:var(--sky); }
  .modal-actions { display:flex; gap:10px; justify-content:flex-end; margin-top:22px; }
  .btn-cancel { padding:9px 18px; border:1.5px solid var(--border); border-radius:8px; background:white; font-family:'DM Sans',sans-serif; font-size:13px; cursor:pointer; color:var(--muted); }
  .btn-save { padding:9px 18px; border:none; border-radius:8px; background:var(--navy); color:white; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; cursor:pointer; }
  .close-modal { position:absolute; top:18px; right:20px; background:none; border:none; cursor:pointer; color:var(--muted); font-size:20px; line-height:1; }
  .confirm-box { background:#FDEDEC; border:1px solid #F5C6C6; border-radius:8px; padding:14px; margin-bottom:16px; font-size:13px; color:#7A1010; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon-sm">
      <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
    </div>
    <div class="logo-text">Wellmeadows <span>Hospital System</span></div>
  </div>
  <div class="nav-section">Main Menu</div>
  <a class="nav-item" href="#">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    Dashboard
  </a>
  <a class="nav-item" href="#">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
    Staff & Depts
  </a>
  <a class="nav-item" href="#">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Schedules
  </a>
  <a class="nav-item" href="#">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    Wards
  </a>
  <a class="nav-item" href="#">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
    Appointment
  </a>
  <a class="nav-item active" href="{{ route('patients.index') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    Patient Care
  </a>
  <a class="nav-item" href="#">
  <!-- Updated Billing Icon -->
  <svg viewBox="0 0 32 32" fill="currentColor">
    <path d="M15.002,8l-0.998,0c-0.552,0 -1,0.448 -1,1c0,0.552 0.448,1 1,1l1.002,-0l0.002,1.002c0.001,0.552 0.45,0.999 1.002,0.998c0.552,-0.001 0.999,-0.45 0.998,-1.002l-0.002,-0.998l0.998,0c0.552,0 1,-0.448 1,-1c0,-0.552 -0.448,-1 -1,-1l-1.002,0l-0.002,-1.002c-0.001,-0.552 -0.45,-0.999 -1.002,-0.998c-0.552,0.001 -0.999,0.45 -0.998,1.002l0.002,0.998Z"></path>
    <path d="M26,9l-0,-4c-0,-0.796 -0.316,-1.559 -0.879,-2.121c-0.562,-0.563 -1.325,-0.879 -2.121,-0.879c-3.463,0 -10.537,0 -14,-0c-0.796,-0 -1.559,0.316 -2.121,0.879c-0.563,0.562 -0.879,1.325 -0.879,2.121l0,22c0,0.796 0.316,1.559 0.879,2.121c0.562,0.563 1.325,0.879 2.121,0.879c2.6,-0 10.316,0 13.999,0c0.552,0 1,-0.448 1,-1c0,-0.552 -0.448,-1 -1,-1c-3.683,0 -11.399,-0 -13.999,-0c-0.265,0 -0.52,-0.105 -0.707,-0.293c-0.188,-0.187 -0.293,-0.442 -0.293,-0.707c-0,-0 -0,-22 -0,-22c0,-0.265 0.105,-0.52 0.293,-0.707c0.187,-0.188 0.442,-0.293 0.707,-0.293l14,0c0.265,-0 0.52,0.105 0.707,0.293c0.188,0.187 0.293,0.442 0.293,0.707c-0,-0 -0,4 -0,4c-0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1Z"></path>
    <path d="M23.982,14.206c-1.159,0.414 -1.99,1.523 -1.99,2.825c0,1.659 1.333,2.987 2.992,2.987c0.553,0 1.008,0.448 1.008,1.001c0,0.552 -0.448,1 -1,1c-0.552,-0 -1,-0.448 -1,-1c0,-0.552 -0.448,-1 -1,-1c-0.552,-0 -1,0.448 -1,1c0,1.302 0.832,2.412 1.993,2.826l-0.005,1.163c-0.002,0.552 0.444,1.002 0.996,1.004c0.552,0.003 1.002,-0.444 1.004,-0.996l0.005,-1.166c1.168,-0.41 2.007,-1.523 2.007,-2.831c0,-1.655 -1.354,-3.001 -3.008,-3.001c-0.549,0 -0.992,-0.438 -0.992,-0.987c0,-0.552 0.448,-1 1,-1c0.55,0 0.997,0.445 1,0.994l0,0.013c0.004,0.548 0.45,0.993 1,0.993c0.552,0 1,-0.448 1,-1c0,-1.309 -0.84,-2.423 -2.01,-2.832l0.01,-1.179c0.004,-0.552 -0.44,-1.003 -0.992,-1.008c-0.552,-0.004 -1.004,0.441 -1.008,0.992l-0.01,1.202Z"></path>
    <path d="M11,17.019l8,-0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-8,-0c-0.552,-0 -1,0.448 -1,1c-0,0.552 0.448,1 1,1Z"></path>
    <path d="M11,21.031l8,-0c0.552,-0 1,-0.448 1,-1c-0,-0.552 -0.448,-1 -1,-1l-8,-0c-0.552,-0 -1,0.448 -1,1c-0,0.552 0.448,1 1,1Z"></path>
    <path d="M11,25.012l8,0c0.552,0 1,-0.448 1,-1c0,-0.552 -0.448,-1 -1,-1l-8,0c-0.552,0 -1,0.448 -1,1c0,0.552 0.448,1 1,1Z"></path>
  </svg>
  Billing & Reporting
</a>
  <div class="nav-section">System</div>
<a class="nav-item" href="#">
  <svg viewBox="0 0 24 24" fill="none"
       xmlns="http://www.w3.org/2000/svg"
       stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round">
    <!-- outer gear ring -->
    <path d="M12 8.5a3.5 3.5 0 1 0 0 7a3.5 3.5 0 0 0 0-7z"/>
    <!-- gear body simplified -->
    <path d="M19.4 15a7.8 7.8 0 0 0 .1-2l2-1.2-2-3.4-2.3.6a7.6 7.6 0 0 0-1.7-1L15 5h-6l-.5 2a7.6 7.6 0 0 0-1.7 1L4.5 7.4l-2 3.4 2 1.2a7.8 7.8 0 0 0 .1 2l-2 1.2 2 3.4 2.3-.6a7.6 7.6 0 0 0 1.7 1L9 21h6l.5-2a7.6 7.6 0 0 0 1.7-1l2.3.6 2-3.4-2-1.2z"/>
  </svg>
  Settings
</a>
  <div class="sidebar-footer">
    <div class="user-card">
      <div class="avatar">DS</div>
      <div>
        <div class="user-name">Dr. Shadrock Tan</div>
        <div class="user-role">Admin</div>
      </div>
    </div>
    <button class="sign-out-btn">Sign Out</button>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <div class="topbar-left"><h2>Patient Management</h2></div>
    <div class="topbar-right">
      <div class="date-badge">{{ now()->format('F d, Y') }}</div>
      <button class="add-btn" onclick="openModal('add')">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Register Patient
      </button>
    </div>
  </div>

  <div class="content">

    @if(session('success'))
      <div class="flash success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="flash error">{{ $errors->first() }}</div>
    @endif

    {{-- STAT CARDS --}}
    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-label">Total Patients</div>
        <div class="stat-value">{{ $counts['total'] }}</div>
        <div class="stat-sub">All registered</div>
      </div>
      <div class="stat-card" style="background:var(--sky)">
        <div class="stat-label">Admitted</div>
        <div class="stat-value">{{ $counts['admitted'] }}</div>
        <div class="stat-sub">Currently in hospital</div>
      </div>
      <div class="stat-card" style="background:#2E7D9B">
        <div class="stat-label">Discharge Today</div>
        <div class="stat-value">{{ $counts['discharged'] }}</div>
        <div class="stat-sub">Total discharged</div>
      </div>
      <div class="stat-card light">
        <div class="stat-label">Available Beds</div>
        <div class="stat-value">{{ $counts['beds'] }}</div>
        <div class="stat-sub">Ready for admission</div>
      </div>
    </div>

    {{-- TABS --}}
    <div class="tab-bar">
      <div class="tab active" onclick="switchTab('all-patients',this)">All Patients</div>
      <div class="tab" onclick="switchTab('medical-records',this)">Medical Records</div>
      <div class="tab" onclick="switchTab('wards-beds',this)">Wards & Beds</div>
      <div class="tab" onclick="switchTab('admission',this)">Admission & Discharge</div>
    </div>

    {{-- ===== TAB 1: ALL PATIENTS ===== --}}
    <div class="panel active" id="panel-all-patients">
      <div class="table-card">
        <div class="table-header">
          <div class="table-title">Patients Record</div>
          {{-- LIVE SEARCH --}}
          <div class="search-wrap">
            <div class="search-box">
              <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" id="live-search" placeholder="Search patient…" autocomplete="off">
            </div>
            <div class="search-dropdown" id="search-dropdown"></div>
          </div>
        </div>
        <table>
          <thead>
            <tr>
              <th>Patient</th><th>ID</th><th>Ward/Bed</th><th>Status</th>
              <th>Admission Date</th><th>Attending Doctor</th><th>Actions</th>
            </tr>
          </thead>
          <tbody id="patient-tbody">
            @forelse($patients as $p)
            @php
              $colors = [['#E3EFFE','#1B4FA8'],['#E3F7EF','#1B7A54'],['#EDE7FE','#7B3FA0'],['#FFF3E0','#A06000'],['#FDEDEC','#C0392B'],['#D6EAFA','#185FA5']];
              $c = $colors[$p->id % 6];
              $adm = $p->latestAdmission;
              $ward = $p->wardAssignment;
            @endphp
            <tr>
              <td>
                <div class="patient-cell">
                  <div class="av-sm" style="background:{{ $c[0] }};color:{{ $c[1] }}">{{ $p->initials }}</div>
                  <span style="font-weight:500">{{ $p->full_name }}</span>
                </div>
              </td>
              <td style="color:var(--muted)">#{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</td>
              <td>{{ $ward ? $ward->ward . ' / ' . $ward->bed : '—' }}</td>
              <td><span class="status-badge status-{{ $p->status }}">{{ $p->status }}</span></td>
              <td style="color:var(--muted)">{{ $adm ? $adm->admission_date->format('M d, Y') : '—' }}</td>
              <td>
                    {{ $p->medicalRecords->last()?->attending_doctor 
                    ?? $adm?->attending_doctor 
                    ?? '—' }}
                </td>
              <td>
                <div style="display:flex;gap:5px;flex-wrap:wrap">
                  <button class="action-btn" onclick="openEditModal({{ $p->id }})">Edit</button>
                  <button class="action-btn" onclick="openViewModal({{ $p->id }})">View</button>
                  <button class="action-btn del" onclick="openDeleteModal({{ $p->id }}, '{{ $p->full_name }}')">Remove</button>
                </div>
              </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--muted)">No patients found.</td></tr>
            @endforelse
          </tbody>
        </table>
        <div class="pagination-wrap">
          <span>Showing {{ $patients->firstItem() }}–{{ $patients->lastItem() }} of {{ $patients->total() }}</span>
          {{ $patients->links('pagination::simple-bootstrap-4') }}
        </div>
      </div>
    </div>

    {{-- ===== TAB 2: MEDICAL RECORDS ===== --}}
    <div class="panel" id="panel-medical-records">
      <div style="display:flex;justify-content:flex-end;margin-bottom:14px">
        <button class="add-btn" onclick="openModal('medical')">
          <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Medical Record
        </button>
      </div>
      @foreach($allPatients as $p)
        @if($p->medicalRecords->count() > 0)
        @php $c = $colors[$p->id % 6]; @endphp
        <div class="record-card">
          <div class="record-header">
            <div style="display:flex;align-items:center;gap:10px">
              <div class="av-sm" style="background:{{ $c[0] }};color:{{ $c[1] }};width:34px;height:34px">{{ $p->initials }}</div>
              <div>
                <div class="record-patient">{{ $p->full_name }}</div>
                <div class="record-date">{{ $p->status }}</div>
              </div>
            </div>
            <button class="action-btn" onclick="openModal('medical');document.getElementById('med-patient').value='{{ $p->id }}'">+ Add Record</button>
          </div>
          @foreach($p->medicalRecords as $r)
          <div style="border:1px solid var(--border);border-radius:8px;padding:12px 14px;margin-top:8px">
            <div class="record-body">
              <div class="record-field"><label>Diagnosis</label>{{ $r->diagnosis }}</div>
              <div class="record-field"><label>Doctor</label>{{ $r->attending_doctor }}</div>
              <div class="record-field"><label>Date</label>{{ $r->record_date->format('M d, Y') }}</div>
              <div class="record-field"><label>Prescription</label>{{ $r->prescription ?? '—' }}</div>
              @if($r->notes)
              <div class="record-field" style="grid-column:1/-1"><label>Notes</label>{{ $r->notes }}</div>
              @endif
            </div>
            <form method="POST" action="{{ route('patients.medical.destroy', $r->id) }}" style="margin-top:8px;text-align:right">
              @csrf @method('DELETE')
              <button class="action-btn del" type="submit" onclick="return confirm('Delete this record?')">Delete Record</button>
            </form>
          </div>
          @endforeach
        </div>
        @endif
      @endforeach
    </div>

    {{-- ===== TAB 3: WARDS & BEDS ===== --}}
    <div class="panel" id="panel-wards-beds">
      <div class="ward-grid">
        @foreach($wards as $ward)
        @php
          $assignments = \App\Models\WardAssignment::where('ward', $ward)->get();
          $occupied = $assignments->where('status','Occupied')->count();
          $total = max($assignments->count(), 6);
        @endphp
        <div class="ward-card">
          <div class="ward-name">{{ $ward }}</div>
          <div class="ward-stat">{{ $occupied }} occupied · {{ $total - $occupied }} available</div>
          <div class="bed-grid">
            @for($i = 1; $i <= $total; $i++)
            @php $bedOccupied = $assignments->where('bed','Bed '.$i)->where('status','Occupied')->count() > 0; @endphp
            <div class="bed-pill {{ $bedOccupied ? 'bed-occupied' : 'bed-available' }}">B{{ $i }}</div>
            @endfor
          </div>
          <button class="action-btn" style="font-size:12px" onclick="openWardModal('{{ $ward }}')">Assign Patient</button>
        </div>
        @endforeach
      </div>
    </div>

    {{-- ===== TAB 4: ADMISSION & DISCHARGE ===== --}}
    <div class="panel" id="panel-admission">
      <div style="display:flex;justify-content:flex-end;margin-bottom:14px">
        <button class="add-btn" onclick="openAdmitModal()">
          <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Admit Patient
        </button>
      </div>
      @foreach($allPatients as $p)
      @php $adm = $p->latestAdmission; $c = $colors[$p->id % 6]; @endphp
      <div class="admission-row">
        <div class="av-sm" style="background:{{ $c[0] }};color:{{ $c[1] }}">{{ $p->initials }}</div>
        <div class="adm-info">
          <div class="adm-name">{{ $p->full_name }}</div>
          <div class="adm-sub">
            {{ $adm ? $adm->department . ' · Dr. ' . $adm->attending_doctor : 'No admission record' }}
          </div>
        </div>
        @if($adm)
        <div style="font-size:12px;color:var(--muted)">
          Admitted: {{ $adm->admission_date->format('M d, Y') }}<br>
          @if($adm->discharge_date) Discharged: {{ $adm->discharge_date->format('M d, Y') }} @endif
        </div>
        @endif
        <span class="status-badge status-{{ $p->status }}">{{ $p->status }}</span>
        <div style="display:flex;gap:6px">
          @if($p->status === 'Admitted')
          <form method="POST" action="{{ route('patients.discharge', $p->id) }}">
            @csrf
            <button class="action-btn success" type="submit" onclick="return confirm('Discharge {{ $p->full_name }}?')">Discharge</button>
          </form>
          @else
          <button class="action-btn" onclick="openAdmitModalFor({{ $p->id }}, '{{ $p->full_name }}')">Re-Admit</button>
          @endif
        </div>
      </div>
      @endforeach
    </div>

  </div>
</main>

{{-- ===== MODAL: REGISTER PATIENT ===== --}}
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <button class="close-modal" onclick="closeModal('add')">✕</button>
    <h3>Register Patient</h3>
    <p class="modal-sub">Fill in patient details to register.</p>
    <form method="POST" action="{{ route('patients.store') }}">
      @csrf
      <div class="modal-fields">
        <div class="modal-row">
          <div class="mfield"><label>First Name</label><input type="text" name="first_name" required placeholder="Juan"></div>
          <div class="mfield"><label>Last Name</label><input type="text" name="last_name" required placeholder="Dela Cruz"></div>
        </div>
        <div class="modal-row">
          <div class="mfield"><label>Date of Birth</label><input type="date" name="date_of_birth" required></div>
          <div class="mfield"><label>Gender</label>
            <select name="gender" required>
              <option value="">Select</option>
              <option>Male</option><option>Female</option><option>Other</option>
            </select>
          </div>
        </div>
        <div class="modal-row">
          <div class="mfield"><label>Phone</label><input type="text" name="phone" placeholder="09xxxxxxxxx"></div>
          <div class="mfield"><label>Blood Type</label>
            <select name="blood_type">
              <option value="">Unknown</option>
              <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
              <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
            </select>
          </div>
        </div>
        <div class="mfield"><label>Email</label><input type="email" name="email" placeholder="patient@email.com"></div>
        <div class="mfield"><label>Address</label><textarea name="address" rows="2" placeholder="Home address"></textarea></div>
        <div class="modal-row">
          <div class="mfield"><label>Emergency Contact</label><input type="text" name="emergency_contact" placeholder="Name"></div>
          <div class="mfield"><label>Emergency Phone</label><input type="text" name="emergency_phone" placeholder="09xxxxxxxxx"></div>
        </div>
        <div class="mfield"><label>Status</label>
          <select name="status">
            <option value="Admitted">Admitted</option>
            <option value="Outpatient">Outpatient</option>
            <option value="Discharged">Discharged</option>
          </select>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('add')">Cancel</button>
        <button type="submit" class="btn-save">Register</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: EDIT PATIENT ===== --}}
<div class="modal-overlay" id="modal-edit">
  <div class="modal">
    <button class="close-modal" onclick="closeModal('edit')">✕</button>
    <h3>Edit Patient</h3>
    <p class="modal-sub">Update patient information.</p>
    <form method="POST" id="edit-form">
      @csrf @method('PUT')
      <div class="modal-fields">
        <div class="modal-row">
          <div class="mfield"><label>First Name</label><input type="text" name="first_name" id="edit-first" required></div>
          <div class="mfield"><label>Last Name</label><input type="text" name="last_name" id="edit-last" required></div>
        </div>
        <div class="modal-row">
          <div class="mfield"><label>Date of Birth</label><input type="date" name="date_of_birth" id="edit-dob" required></div>
          <div class="mfield"><label>Gender</label>
            <select name="gender" id="edit-gender">
              <option>Male</option><option>Female</option><option>Other</option>
            </select>
          </div>
        </div>
        <div class="modal-row">
          <div class="mfield"><label>Phone</label><input type="text" name="phone" id="edit-phone"></div>
          <div class="mfield"><label>Blood Type</label>
            <select name="blood_type" id="edit-blood">
              <option value="">Unknown</option>
              <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
              <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
            </select>
          </div>
        </div>
        <div class="mfield"><label>Email</label><input type="email" name="email" id="edit-email"></div>
        <div class="mfield"><label>Address</label><textarea name="address" id="edit-address" rows="2"></textarea></div>
        <div class="modal-row">
          <div class="mfield"><label>Emergency Contact</label><input type="text" name="emergency_contact" id="edit-ec"></div>
          <div class="mfield"><label>Emergency Phone</label><input type="text" name="emergency_phone" id="edit-ep"></div>
        </div>
        <div class="mfield"><label>Status</label>
          <select name="status" id="edit-status">
            <option value="Admitted">Admitted</option>
            <option value="Outpatient">Outpatient</option>
            <option value="Discharged">Discharged</option>
          </select>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('edit')">Cancel</button>
        <button type="submit" class="btn-save">Update</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: VIEW PATIENT ===== --}}
<div class="modal-overlay" id="modal-view">
  <div class="modal">
    <button class="close-modal" onclick="closeModal('view')">✕</button>
    <h3 id="view-name">Patient Details</h3>
    <p class="modal-sub" id="view-sub"></p>
    <div id="view-body" style="font-size:13px"></div>
    <div class="modal-actions">
      <button type="button" class="btn-cancel" onclick="closeModal('view')">Close</button>
    </div>
  </div>
</div>

{{-- ===== MODAL: DELETE ===== --}}
<div class="modal-overlay" id="modal-delete">
  <div class="modal" style="max-width:420px">
    <button class="close-modal" onclick="closeModal('delete')">✕</button>
    <h3>Remove Patient</h3>
    <p class="modal-sub">This will permanently delete the patient record.</p>
    <div class="confirm-box">You are about to remove <strong id="delete-name"></strong>.</div>
    <form method="POST" id="delete-form">
      @csrf @method('DELETE')
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('delete')">Cancel</button>
        <button type="submit" class="btn-save" style="background:var(--error)">Yes, Remove</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: ADD MEDICAL RECORD ===== --}}
<div class="modal-overlay" id="modal-medical">
  <div class="modal">
    <button class="close-modal" onclick="closeModal('medical')">✕</button>
    <h3>Add Medical Record</h3>
    <p class="modal-sub">Enter diagnosis and treatment details.</p>
    <form method="POST" id="medical-form" action="">
      @csrf
      <div class="modal-fields">
        <div class="mfield"><label>Patient</label>
          <select name="patient_id" id="med-patient" required onchange="updateMedAction(this.value)">
            <option value="">Select patient</option>
            @foreach($allPatients as $p)
            <option value="{{ $p->id }}">{{ $p->full_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mfield"><label>Diagnosis</label><input type="text" name="diagnosis" required placeholder="e.g. Hypertension"></div>
        <div class="modal-row">
          <div class="mfield"><label>Attending Doctor</label><input type="text" name="attending_doctor" required placeholder="Dr. Name"></div>
          <div class="mfield"><label>Date</label><input type="date" name="record_date" required></div>
        </div>
        <div class="mfield"><label>Prescription</label><input type="text" name="prescription" placeholder="Medication details"></div>
        <div class="mfield"><label>Notes</label><textarea name="notes" rows="2" placeholder="Additional notes"></textarea></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('medical')">Cancel</button>
        <button type="submit" class="btn-save">Save Record</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: ASSIGN WARD ===== --}}
<div class="modal-overlay" id="modal-ward">
  <div class="modal" style="max-width:420px">
    <button class="close-modal" onclick="closeModal('ward')">✕</button>
    <h3>Assign to Ward</h3>
    <p class="modal-sub" id="ward-modal-sub">Select patient and bed.</p>
    <form method="POST" id="ward-form">
      @csrf
      <input type="hidden" name="ward" id="ward-input">
      <div class="modal-fields">
        <div class="mfield"><label>Patient</label>
          <select name="patient_id" id="ward-patient" required onchange="updateWardAction(this.value)">
            <option value="">Select patient</option>
            @foreach($allPatients as $p)
            <option value="{{ $p->id }}">{{ $p->full_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mfield"><label>Bed Number</label>
          <select name="bed" required>
            @for($i=1; $i<=8; $i++)<option>Bed {{ $i }}</option>@endfor
          </select>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('ward')">Cancel</button>
        <button type="submit" class="btn-save">Assign</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: ADMIT PATIENT ===== --}}
<div class="modal-overlay" id="modal-admit">
  <div class="modal">
    <button class="close-modal" onclick="closeModal('admit')">✕</button>
    <h3>Admit Patient</h3>
    <p class="modal-sub" id="admit-sub">Fill in admission details.</p>
    <form method="POST" id="admit-form">
      @csrf
      <div class="modal-fields">
        <div class="mfield"><label>Patient</label>
          <select name="patient_id" id="admit-patient" required onchange="updateAdmitAction(this.value)">
            <option value="">Select patient</option>
            @foreach($allPatients as $p)
            <option value="{{ $p->id }}">{{ $p->full_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="modal-row">
          <div class="mfield"><label>Admission Date</label><input type="date" name="admission_date" required value="{{ now()->toDateString() }}"></div>
          <div class="mfield"><label>Department</label>
            <select name="department" required>
              @foreach($departments as $d)<option>{{ $d }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="mfield"><label>Attending Doctor</label><input type="text" name="attending_doctor" required placeholder="Dr. Name"></div>
        <div class="mfield"><label>Reason for Admission</label><textarea name="reason" rows="2" placeholder="Chief complaint / reason"></textarea></div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal('admit')">Cancel</button>
        <button type="submit" class="btn-save">Confirm Admission</button>
      </div>
    </form>
  </div>
</div>

<script>
  const allPatientsData = @json($patientJson);

  // ---- TABS ----
  function switchTab(name, el) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('panel-' + name).classList.add('active');
  }

  // ---- MODALS ----
  function openModal(id) { document.getElementById('modal-' + id).classList.add('open'); }
  function closeModal(id) { document.getElementById('modal-' + id).classList.remove('open'); }
  document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', function(e) { if(e.target===this) this.classList.remove('open'); });
  });

  // ---- EDIT ----
  function openEditModal(id) {
    const p = allPatientsData.find(x => x.id === id);
    if (!p) return;
    document.getElementById('edit-form').action = '/patients/' + id;
    document.getElementById('edit-first').value   = p.first_name;
    document.getElementById('edit-last').value    = p.last_name;
    document.getElementById('edit-dob').value     = p.date_of_birth;
    document.getElementById('edit-gender').value  = p.gender;
    document.getElementById('edit-phone').value   = p.phone || '';
    document.getElementById('edit-email').value   = p.email || '';
    document.getElementById('edit-blood').value   = p.blood_type || '';
    document.getElementById('edit-address').value = p.address || '';
    document.getElementById('edit-ec').value      = p.emergency_contact || '';
    document.getElementById('edit-ep').value      = p.emergency_phone || '';
    document.getElementById('edit-status').value  = p.status;
    openModal('edit');
  }

  // ---- VIEW ----
  function openViewModal(id) {
    const p = allPatientsData.find(x => x.id === id);
    if (!p) return;
    document.getElementById('view-name').textContent = p.full_name;
    document.getElementById('view-sub').textContent  = p.status + ' · Age ' + p.age;
    document.getElementById('view-body').innerHTML = `
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Date of Birth</div><div>${p.date_of_birth}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Gender</div><div>${p.gender}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Phone</div><div>${p.phone || '—'}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Blood Type</div><div>${p.blood_type || '—'}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Email</div><div>${p.email || '—'}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Status</div><div>${p.status}</div></div>
        <div style="grid-column:1/-1"><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Address</div><div>${p.address || '—'}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Emergency Contact</div><div>${p.emergency_contact || '—'}</div></div>
        <div><div style="font-size:10px;color:var(--muted);margin-bottom:2px;text-transform:uppercase">Emergency Phone</div><div>${p.emergency_phone || '—'}</div></div>
      </div>
    `;
    openModal('view');
  }

  // ---- DELETE ----
  function openDeleteModal(id, name) {
    document.getElementById('delete-name').textContent = name;
    document.getElementById('delete-form').action = '/patients/' + id;
    openModal('delete');
  }

  // ---- MEDICAL RECORD ----
  function updateMedAction(id) {
    if (id) document.getElementById('medical-form').action = '/patients/' + id + '/medical-records';
  }

  // ---- WARD ----
  function openWardModal(ward) {
    document.getElementById('ward-input').value = ward;
    document.getElementById('ward-modal-sub').textContent = 'Assigning to: ' + ward;
    openModal('ward');
  }

  function updateWardAction(id) {
    if (id) document.getElementById('ward-form').action = '/patients/' + id + '/assign-ward';
  }

  // ---- ADMIT ----
  function openAdmitModal() { openModal('admit'); }
  function openAdmitModalFor(id, name) {
    document.getElementById('admit-patient').value = id;
    document.getElementById('admit-sub').textContent = 'Re-admitting: ' + name;
    updateAdmitAction(id);
    openModal('admit');
  }

  function updateAdmitAction(id) {
    if (id) document.getElementById('admit-form').action = '/patients/' + id + '/admit';
  }

  // ──────────────────────────────────────────────
  // LIVE SEARCH — results appear as you type
  // ──────────────────────────────────────────────
  const searchInput    = document.getElementById('live-search');
  const searchDropdown = document.getElementById('search-dropdown');
  let searchTimeout;

  searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    const q = this.value.trim();

    if (q.length === 0) {
      searchDropdown.classList.remove('open');
      searchDropdown.innerHTML = '';
      return;
    }

    // Debounce — wait 250ms after user stops typing
    searchTimeout = setTimeout(() => {
      fetch(`/patients/search?q=${encodeURIComponent(q)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(r => r.json())
      .then(results => {
        if (results.length === 0) {
          searchDropdown.innerHTML = '<div class="search-no-result">No patients found for "<strong>' + q + '</strong>"</div>';
        } else {
          searchDropdown.innerHTML = results.map(p => `
            <div class="search-item" onclick="selectPatient(${p.id}, '${p.full_name}')">
              <div class="s-av">${p.initials}</div>
              <div>
                <div class="s-name">${highlightMatch(p.full_name, q)}</div>
                <div class="s-status">${p.status}</div>
              </div>
            </div>
          `).join('');
        }
        searchDropdown.classList.add('open');
      });
    }, 250);
  });

  // Highlight matching letters
  function highlightMatch(text, query) {
    const regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
    return text.replace(regex, '<strong style="color:var(--navy)">$1</strong>');
  }

  // Click on a result — open their view modal
  function selectPatient(id, name) {
    searchDropdown.classList.remove('open');
    searchInput.value = name;
    openViewModal(id);
  }

  // Close dropdown when clicking outside
  document.addEventListener('click', function (e) {
    if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
      searchDropdown.classList.remove('open');
    }
  });
</script>
</body>
</html>
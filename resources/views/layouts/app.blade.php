<!doctype html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="light">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title',__('Student Management System'))</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--primary:#4f46e5;--sidebar:#111827;--page-bg:#f4f6fb;--surface:#fff;--text:#1f2937;--muted:#64748b}
    body{font-family:Inter,"Noto Sans Khmer",sans-serif;background:var(--page-bg);color:var(--text)}
    .skip-link{position:fixed;top:-100px;left:1rem;z-index:2000;padding:.75rem 1rem;background:#fff;color:#111827;border-radius:.5rem}
    .skip-link:focus{top:1rem}
    .sidebar{width:260px;height:100vh;overflow-y:auto;background:var(--sidebar);position:fixed;inset:0 auto 0 0;z-index:1050;transition:transform .2s ease}
    .sidebar a{color:#cbd5e1;text-decoration:none;border-radius:.65rem;padding:.75rem 1rem;margin:.15rem .7rem;display:flex;align-items:center;gap:.75rem}
    .sidebar a.active,.sidebar a:hover{background:rgba(99,102,241,.18);color:#fff}
    .sidebar a:focus-visible,.btn:focus-visible,.form-control:focus-visible,.form-select:focus-visible{outline:3px solid #a5b4fc;outline-offset:2px}
    .sidebar-backdrop{display:none}
    .main{min-height:100vh;margin-left:260px}
    .topbar{position:sticky;top:0;z-index:1020;min-height:72px;background:var(--surface);border-bottom:1px solid #e5e7eb}
    .card{border:0;border-radius:16px;background:var(--surface);box-shadow:0 8px 25px rgba(31,41,55,.06)}
    .stat-icon{width:48px;height:48px;flex:0 0 48px;border-radius:14px;display:grid;place-items:center}
    .content{padding:28px}
    .table{--bs-table-bg:transparent}
    .table th{font-size:.75rem;text-transform:uppercase;color:var(--muted);white-space:nowrap}
    .table td{vertical-align:middle}
    .btn-primary{background:var(--primary);border-color:var(--primary)}
    .language-switcher select{min-width:150px}
    .alert{border:0;border-radius:12px}
    [data-bs-theme=dark] body{--page-bg:#0f172a;--surface:#1e293b;--text:#e2e8f0;--muted:#94a3b8;color-scheme:dark}
    [data-bs-theme=dark] .topbar{border-color:#334155}
    [data-bs-theme=dark] .table{--bs-table-color:#e2e8f0;--bs-table-border-color:#334155}
    [data-bs-theme=dark] .form-control,[data-bs-theme=dark] .form-select{background-color:#0f172a;border-color:#475569;color:#e2e8f0}
    [data-bs-theme=dark] .form-control::placeholder{color:#94a3b8}
    [data-bs-theme=dark] .btn-light{--bs-btn-bg:#334155;--bs-btn-border-color:#475569;--bs-btn-color:#e2e8f0;--bs-btn-hover-bg:#475569;--bs-btn-hover-border-color:#64748b;--bs-btn-hover-color:#fff}
    @media(max-width:991.98px){
      .sidebar{transform:translateX(-100%)}
      .sidebar.show{transform:translateX(0)}
      .sidebar-backdrop:not([hidden]){display:block;position:fixed;inset:0;z-index:1040;border:0;background:rgba(15,23,42,.55)}
      .main{margin-left:0}
      .topbar{padding:.5rem 1rem!important;gap:.5rem}
      .content{padding:20px}
      .language-switcher select{min-width:118px}
      body.sidebar-open{overflow:hidden}
    }
    @media(max-width:575.98px){
      .topbar{flex-wrap:wrap}
      .topbar>.d-flex:last-child{flex:1;justify-content:flex-end;gap:.35rem!important}
      .language-switcher select{min-width:105px}
      .topbar .dropdown .fw-semibold{display:inline-block;max-width:6rem;overflow:hidden;text-overflow:ellipsis;vertical-align:middle;white-space:nowrap}
      .content{padding:16px}
      .table-responsive{border-radius:.5rem}
      .pagination{flex-wrap:wrap}
    }
    @media(prefers-reduced-motion:reduce){.sidebar{transition:none}}
  </style>
</head>
<body>
<a class="skip-link" href="#main-content">{{__('Skip to content')}}</a>
<aside class="sidebar p-3" id="sidebar">
  <div class="text-white fw-bold px-3 py-3 mb-3"><i class="bi bi-mortarboard-fill text-primary fs-4 me-2"></i>EduManage</div>
  <nav aria-label="{{__('Main navigation')}}">
    @php($role = auth()->user()->role)
    <a class="{{request()->routeIs('dashboard')?'active':''}}" href="{{route('dashboard')}}"><i class="bi bi-grid"></i>{{__('Dashboard')}}</a>
    @if(in_array($role,['super_admin','school_admin','teacher'],true))
    <a class="{{request()->routeIs('students.*')?'active':''}}" href="{{route('students.index')}}"><i class="bi bi-person-badge"></i>{{__('Students')}}</a>
    <a class="{{request()->routeIs('classes.*')?'active':''}}" href="{{route('classes.index')}}"><i class="bi bi-building"></i>{{__('Classes')}}</a>
    <a class="{{request()->routeIs('subjects.*')?'active':''}}" href="{{route('subjects.index')}}"><i class="bi bi-book"></i>{{__('Subjects')}}</a>
    @endif
    @if(in_array($role,['super_admin','school_admin'],true))
    <a class="{{request()->routeIs('teachers.*')?'active':''}}" href="{{route('teachers.index')}}"><i class="bi bi-person-workspace"></i>{{__('Teachers')}}</a>
    <a class="{{request()->routeIs('academic-years.*')?'active':''}}" href="{{route('academic-years.index')}}"><i class="bi bi-calendar3"></i>{{__('Academic Years')}}</a>
    <a class="{{request()->routeIs('parents.*')?'active':''}}" href="{{route('parents.index')}}"><i class="bi bi-person-hearts"></i>{{__('Parents')}}</a>
    @endif
    @if(in_array($role,['super_admin','school_admin','teacher'],true))
    <a class="{{request()->routeIs('attendance.*')?'active':''}}" href="{{route('attendance.index')}}"><i class="bi bi-calendar-check"></i>{{__('Attendance')}}</a>
    <a class="{{request()->routeIs('examinations.*')?'active':''}}" href="{{route('examinations.index')}}"><i class="bi bi-clipboard-data"></i>{{__('Examinations')}}</a>
    <a class="{{request()->routeIs('grades.*')?'active':''}}" href="{{route('grades.scales')}}"><i class="bi bi-award"></i>{{__('Grading System')}}</a>
    @endif
    @if(in_array($role,['super_admin','school_admin','accountant'],true))
    <a class="{{request()->routeIs('payments.*')?'active':''}}" href="{{route('payments.index')}}"><i class="bi bi-cash-stack"></i>{{__('Finance')}}</a>
    <a class="{{request()->routeIs('fee-categories.*')?'active':''}}" href="{{route('fee-categories.index')}}"><i class="bi bi-tags"></i>{{__('Fee Categories')}}</a>
    <a class="{{request()->routeIs('student-fees.*')?'active':''}}" href="{{route('student-fees.index')}}"><i class="bi bi-receipt"></i>{{__('Student Fees')}}</a>
    @endif
    <a class="{{request()->routeIs('reports.*')?'active':''}}" href="{{route('reports.index')}}"><i class="bi bi-bar-chart"></i>{{__('Reports')}}</a>
    @if(in_array($role,['super_admin','school_admin'],true))
    <a class="{{request()->routeIs('certificates.*')?'active':''}}" href="{{route('certificates.index')}}"><i class="bi bi-award"></i>{{__('Graduation Certificates')}}</a>
    <a class="{{request()->routeIs('settings.*')?'active':''}}" href="{{route('settings.index')}}"><i class="bi bi-gear"></i>{{__('Settings')}}</a>
    @endif
  </nav>
</aside>
<button class="sidebar-backdrop" id="sidebarBackdrop" type="button" aria-label="{{__('Close navigation menu')}}" hidden></button>
<main class="main">
  <header class="topbar d-flex align-items-center justify-content-between px-4">
    <button class="btn d-lg-none" id="sidebarToggle" type="button" aria-label="{{__('Open navigation menu')}}" aria-expanded="false" aria-controls="sidebar" data-close-label="{{__('Close navigation menu')}}"><i class="bi bi-list fs-4" aria-hidden="true"></i></button>
    <div class="text-muted small d-none d-md-block">@yield('breadcrumb',__('Administration'))</div>
    <div class="d-flex align-items-center gap-3">
      @include('partials.language-switcher')
      <button class="btn btn-light" id="themeToggle" type="button" aria-label="{{__('Toggle color theme')}}" title="{{__('Toggle color theme')}}"><i class="bi bi-moon-stars" aria-hidden="true"></i></button>
      <div class="dropdown"><button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><span class="fw-semibold">{{auth()->user()->name}}</span></button><div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="{{route('profile')}}">{{__('Profile')}}</a>@if(in_array(auth()->user()->role,['super_admin','school_admin'],true))<a class="dropdown-item" href="{{route('settings.index')}}">{{__('Settings')}}</a>@endif<hr class="dropdown-divider"><form method="POST" action="{{route('logout')}}">@csrf<button class="dropdown-item">{{__('Logout')}}</button></form></div></div>
    </div>
  </header>
  <div class="content" id="main-content" tabindex="-1">
    @if(session('success'))<div class="alert alert-success" role="status" aria-live="polite">{{__(session('success'))}}</div>@endif
    @yield('content')
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const root=document.documentElement;
  const themeToggle=document.getElementById('themeToggle');
  const themeIcon=themeToggle.querySelector('i');
  const applyTheme=theme=>{root.dataset.bsTheme=theme;themeIcon.classList.toggle('bi-sun',theme==='dark');themeIcon.classList.toggle('bi-moon-stars',theme!=='dark');themeToggle.setAttribute('aria-label',theme==='dark'?'{{__('Switch to light theme')}}':'{{__('Switch to dark theme')}}');themeToggle.title=themeToggle.getAttribute('aria-label')};
  const savedTheme=localStorage.getItem('theme');
  if(savedTheme==='light'||savedTheme==='dark')applyTheme(savedTheme);
  else applyTheme(root.dataset.bsTheme);
  themeToggle.addEventListener('click',()=>{const theme=root.dataset.bsTheme==='dark'?'light':'dark';applyTheme(theme);localStorage.setItem('theme',theme)});
  const sidebar=document.getElementById('sidebar');
  const sidebarToggle=document.getElementById('sidebarToggle');
  const sidebarBackdrop=document.getElementById('sidebarBackdrop');
  const setSidebarOpen=open=>{sidebar.classList.toggle('show',open);sidebarBackdrop.hidden=!open;sidebarToggle.setAttribute('aria-expanded',String(open));sidebarToggle.setAttribute('aria-label',open?sidebarToggle.dataset.closeLabel:'{{__('Open navigation menu')}}');document.body.classList.toggle('sidebar-open',open)};
  sidebarToggle.addEventListener('click',()=>setSidebarOpen(!sidebar.classList.contains('show')));
  sidebarBackdrop.addEventListener('click',()=>setSidebarOpen(false));
  sidebar.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{if(window.matchMedia('(max-width: 991.98px)').matches)setSidebarOpen(false)}));
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&sidebar.classList.contains('show'))setSidebarOpen(false)});
</script>
</body>
</html>

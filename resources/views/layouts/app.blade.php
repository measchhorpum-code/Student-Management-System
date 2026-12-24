<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Student Management System')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--primary:#4f46e5;--sidebar:#111827} body{background:#f4f6fb;color:#1f2937}.sidebar{width:260px;background:var(--sidebar);min-height:100vh;position:fixed;z-index:100}.sidebar a{color:#cbd5e1;text-decoration:none;border-radius:.65rem;padding:.75rem 1rem;margin:.15rem .7rem;display:flex;gap:.75rem}.sidebar a.active,.sidebar a:hover{background:rgba(99,102,241,.18);color:#fff}.main{margin-left:260px}.topbar{height:72px;background:#fff;border-bottom:1px solid #e5e7eb}.card{border:0;border-radius:16px;box-shadow:0 8px 25px rgba(31,41,55,.06)}.stat-icon{width:48px;height:48px;border-radius:14px;display:grid;place-items:center}.content{padding:28px}.table th{font-size:.75rem;text-transform:uppercase;color:#64748b}.btn-primary{background:var(--primary);border-color:var(--primary)}@media(max-width:991px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:translateX(0)}.main{margin-left:0}}[data-bs-theme=dark] body{background:#0f172a;color:#e2e8f0}[data-bs-theme=dark] .topbar,[data-bs-theme=dark] .card{background:#1e293b}[data-bs-theme=dark] .table{color:#e2e8f0}
  </style>
</head>
<body>
<aside class="sidebar p-3" id="sidebar">
  <div class="text-white fw-bold px-3 py-3 mb-3"><i class="bi bi-mortarboard-fill text-primary fs-4 me-2"></i>EduManage</div>
  <nav>
    <a class="{{request()->routeIs('dashboard')?'active':''}}" href="{{route('dashboard')}}"><i class="bi bi-grid"></i>Dashboard</a>
    <a class="{{request()->routeIs('students.*')?'active':''}}" href="{{route('students.index')}}"><i class="bi bi-person-badge"></i>Students</a>
    <a class="{{request()->routeIs('teachers.*')?'active':''}}" href="{{route('teachers.index')}}"><i class="bi bi-person-workspace"></i>Teachers</a>
    <a class="{{request()->routeIs('classes.*')?'active':''}}" href="{{route('classes.index')}}"><i class="bi bi-building"></i>Classes</a>
    <a class="{{request()->routeIs('subjects.*')?'active':''}}" href="{{route('subjects.index')}}"><i class="bi bi-book"></i>Subjects</a>
    <a class="{{request()->routeIs('academic-years.*')?'active':''}}" href="{{route('academic-years.index')}}"><i class="bi bi-calendar3"></i>Academic Years</a>
    <a class="{{request()->routeIs('parents.*')?'active':''}}" href="{{route('parents.index')}}"><i class="bi bi-person-hearts"></i>Parents</a>
    <a class="{{request()->routeIs('attendance.*')?'active':''}}" href="{{route('attendance.index')}}"><i class="bi bi-calendar-check"></i>Attendance</a>
    <a class="{{request()->routeIs('examinations.*')?'active':''}}" href="{{route('examinations.index')}}"><i class="bi bi-clipboard-data"></i>Examinations</a>
    <a class="{{request()->routeIs('grades.*')?'active':''}}" href="{{route('grades.scales')}}"><i class="bi bi-award"></i>Grading System</a>
    <a class="{{request()->routeIs('payments.*')?'active':''}}" href="{{route('payments.index')}}"><i class="bi bi-cash-stack"></i>Finance</a>
    <a class="{{request()->routeIs('fee-categories.*')?'active':''}}" href="{{route('fee-categories.index')}}"><i class="bi bi-tags"></i>Fee Categories</a>
    <a class="{{request()->routeIs('student-fees.*')?'active':''}}" href="{{route('student-fees.index')}}"><i class="bi bi-receipt"></i>Student Fees</a>
    <a class="{{request()->routeIs('reports.*')?'active':''}}" href="{{route('reports.index')}}"><i class="bi bi-bar-chart"></i>Reports</a>
    <a class="{{request()->routeIs('settings.*')?'active':''}}" href="{{route('settings.index')}}"><i class="bi bi-gear"></i>Settings</a>
  </nav>
</aside>
<main class="main">
  <header class="topbar d-flex align-items-center justify-content-between px-4">
    <button class="btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list fs-4"></i></button>
    <div class="text-muted small d-none d-md-block">@yield('breadcrumb','Administration')</div>
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-light" id="themeToggle"><i class="bi bi-moon-stars"></i></button>
      <div class="dropdown"><button class="btn dropdown-toggle" data-bs-toggle="dropdown"><span class="fw-semibold">{{auth()->user()->name}}</span></button><div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="{{route('profile')}}">Profile</a><a class="dropdown-item" href="{{route('settings.index')}}">Settings</a><hr class="dropdown-divider"><form method="POST" action="{{route('logout')}}">@csrf<button class="dropdown-item">Logout</button></form></div></div>
    </div>
  </header>
  <div class="content">
    @if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
    @yield('content')
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>document.getElementById('themeToggle').onclick=()=>{const h=document.documentElement,hMode=h.dataset.bsTheme==='dark'?'light':'dark';h.dataset.bsTheme=hMode;localStorage.theme=hMode};if(localStorage.theme)document.documentElement.dataset.bsTheme=localStorage.theme;</script>
</body>
</html>

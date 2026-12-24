@extends('layouts.app')
@section('title','Dashboard')
@section('breadcrumb','Dashboard / Overview')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h2 class="fw-bold mb-1">Good {{date('H')<12?'morning':(date('H')<18?'afternoon':'evening')}}!</h2><p class="text-muted mb-0">Here is today's school overview.</p></div><button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Quick Action</button></div>
<div class="row g-3 mb-4">
@foreach([
['Students',$totalStudents,'person-badge','primary'],['Teachers',$totalTeachers,'person-workspace','success'],['Classes',$totalClasses,'building','warning'],['Subjects',$totalSubjects,'book','info'],['Present',$presentToday,'check-circle','success'],['Absent',$absentToday,'x-circle','danger'],['Revenue','$'.number_format($totalRevenue),'cash-stack','primary'],['Pending','$'.number_format($pendingPayments),'hourglass','warning']
] as $stat)<div class="col-6 col-xl-3"><div class="card p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon bg-{{$stat[3]}} bg-opacity-10 text-{{$stat[3]}}"><i class="bi bi-{{$stat[2]}} fs-5"></i></div><div><div class="text-muted small">{{$stat[0]}}</div><div class="fs-4 fw-bold">{{$stat[1]}}</div></div></div></div></div>@endforeach
</div>
<div class="row g-3"><div class="col-lg-8"><div class="card p-4"><h5 class="fw-bold mb-3">Recent Students</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Student</th><th>ID</th><th>Class</th><th>Status</th></tr></thead><tbody>@forelse($recentStudents as $student)<tr><td>{{$student->full_name}}</td><td>{{$student->student_id}}</td><td>{{$student->schoolClass?->name??'-'}}</td><td><span class="badge bg-success">{{$student->status}}</span></td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-4">No students yet</td></tr>@endforelse</tbody></table></div></div></div><div class="col-lg-4"><div class="card p-4"><h5 class="fw-bold">Gender Distribution</h5><div class="text-center py-5 text-muted"><i class="bi bi-pie-chart fs-1"></i><div class="mt-2">Student data overview</div></div></div></div></div>
@endsection

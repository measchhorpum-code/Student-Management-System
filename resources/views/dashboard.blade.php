@extends('layouts.app')
@section('title',__('Dashboard'))
@section('breadcrumb',__('Dashboard').' / '.__('Overview'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">{{__(date('H')<12?'Good morning!':(date('H')<18?'Good afternoon!':'Good evening!'))}}</h2>
        <p class="text-muted mb-0">{{__("Here is today's school overview.")}}</p>
    </div>
    @if(in_array(auth()->user()->role,['super_admin','school_admin','teacher','accountant'],true))
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{__('Quick Action')}}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @if(in_array(auth()->user()->role,['super_admin','school_admin'],true))
                    <li><a class="dropdown-item" href="{{route('students.create')}}">{{__('Add Student')}}</a></li>
                @endif
                @if(in_array(auth()->user()->role,['super_admin','school_admin','teacher'],true))
                    <li><a class="dropdown-item" href="{{route('attendance.index')}}">{{__('Mark Attendance')}}</a></li>
                @endif
                @if($canViewFinance)
                    <li><a class="dropdown-item" href="{{route('payments.index')}}">{{__('Record Payment')}}</a></li>
                @endif
            </ul>
        </div>
    @endif
</div>
<div class="row g-3 mb-4">
@foreach([
['Students',$totalStudents,'person-badge','primary'],['Teachers',$totalTeachers,'person-workspace','success'],['Classes',$totalClasses,'building','warning'],['Subjects',$totalSubjects,'book','info'],['Present',$presentToday,'check-circle','success'],['Absent',$absentToday,'x-circle','danger'],['Revenue','$'.number_format($totalRevenue),'cash-stack','primary'],['Pending','$'.number_format($pendingPayments),'hourglass','warning']
] as $stat)@if((!$isTeacher || $stat[0] !== 'Teachers') && ($canViewFinance || !in_array($stat[0],['Revenue','Pending'],true)))<div class="col-6 col-xl-3"><div class="card p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon bg-{{$stat[3]}} bg-opacity-10 text-{{$stat[3]}}"><i class="bi bi-{{$stat[2]}} fs-5"></i></div><div><div class="text-muted small">{{__($stat[0])}}</div><div class="fs-4 fw-bold">{{$stat[1]}}</div></div></div></div></div>@endif @endforeach
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">{{__('Recent Students')}}</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>{{__('Student')}}</th><th>{{__('ID')}}</th><th>{{__('Class')}}</th><th>{{__('Status')}}</th></tr></thead>
                    <tbody>
                    @forelse($recentStudents as $student)
                        <tr><td>{{$student->full_name}}</td><td>{{$student->student_id}}</td><td>{{$student->schoolClass?->name??'-'}}</td><td><span class="badge bg-success">{{__($student->status==='active'?'Active':ucfirst($student->status))}}</span></td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">{{__('No students yet')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">{{__('Gender Distribution')}}</h5>
            @forelse($genderDistribution as $gender)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">{{$gender['label']}}</span>
                        <span class="fw-semibold">{{$gender['count']}} <small class="text-muted">({{number_format($gender['percentage'], 1)}}%)</small></span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="{{$gender['label']}}" aria-valuenow="{{$gender['percentage']}}" aria-valuemin="0" aria-valuemax="100" style="height:8px">
                        <div class="progress-bar bg-{{$gender['color']}}" style="width: {{$gender['percentage']}}%"></div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-pie-chart fs-1" aria-hidden="true"></i>
                    <div class="mt-2">{{__('No student gender data')}}</div>
                </div>
            @endforelse
            <div class="border-top pt-3 mt-1 d-flex justify-content-between fw-semibold">
                <span>{{__('Total students')}}</span>
                <span>{{$totalStudents}}</span>
            </div>
        </div>
    </div>
</div>
@endsection

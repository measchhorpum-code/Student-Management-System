<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$certificateTitle}} - {{$studentName}}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; color: #1f2937; font-family: Georgia, "Times New Roman", serif; background: #f3f4f6; }
        .actions { max-width: 1120px; margin: 0 auto 16px; text-align: right; }
        .actions button { padding: 10px 18px; border: 0; border-radius: 6px; color: #fff; background: #2563eb; font: 600 15px Arial, sans-serif; cursor: pointer; }
        .template-controls { max-width: 1120px; margin: 0 auto 16px; padding: 18px 20px; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff; font-family: Arial, sans-serif; }
        .template-controls form { display: flex; align-items: end; gap: 12px; }
        .template-controls label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; }
        .template-controls select { width: min(100%, 520px); min-height: 42px; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; background: #fff; }
        .template-controls button { min-height: 42px; padding: 9px 16px; border: 0; border-radius: 6px; color: #fff; background: #1e3a5f; font: 600 14px Arial, sans-serif; cursor: pointer; }
        .template-note { margin: 10px 0 0; color: #6b7280; font: 13px Arial, sans-serif; }
        .certificate { position: relative; display: flex; min-height: 720px; max-width: 1120px; margin: 0 auto; padding: 56px; flex-direction: column; align-items: center; justify-content: center; border: 12px double #b08d3c; outline: 1px solid #b08d3c; outline-offset: -24px; background: #fff; text-align: center; }
        .watermark { position: absolute; z-index: 0; top: 44%; left: 50%; color: rgba(185, 28, 28, .12); font: 700 58px Arial, sans-serif; letter-spacing: 8px; white-space: nowrap; transform: translate(-50%, -50%) rotate(-18deg); pointer-events: none; }
        .certificate > *:not(.watermark) { position: relative; z-index: 1; }
        .school-name { margin: 0 0 8px; color: #1e3a5f; font-size: 28px; letter-spacing: 2px; text-transform: uppercase; }
        .school-logo { display: block; max-width: 180px; max-height: 90px; margin: 0 auto 18px; object-fit: contain; }
        .school-address { margin: 0 0 28px; color: #6b7280; font: 14px Arial, sans-serif; }
        .eyebrow { margin: 0 0 12px; color: #9a7629; font: 700 15px Arial, sans-serif; letter-spacing: 5px; text-transform: uppercase; }
        h1 { margin: 0; color: #1e3a5f; font-size: clamp(34px, 5vw, 54px); }
        .intro { margin: 32px 0 12px; font-size: 19px; }
        .student-name { margin: 0; padding: 0 16px 8px; color: #111827; font-size: clamp(30px, 4vw, 44px); border-bottom: 1px solid #b08d3c; }
        .statement { max-width: 760px; margin: 26px 0 12px; font-size: 19px; line-height: 1.7; }
        .student-details { display: flex; margin-top: 14px; gap: 44px; font: 15px Arial, sans-serif; }
        .student-details strong { display: block; margin-top: 5px; color: #1e3a5f; }
        .issued { margin: 28px 0 0; font: 15px Arial, sans-serif; }
        .signatures { display: flex; width: 100%; margin-top: auto; padding: 52px 32px 0; justify-content: space-between; gap: 48px; font: 14px Arial, sans-serif; }
        .signature { width: 260px; padding-top: 10px; border-top: 1px solid #4b5563; }
        .signature strong { display: block; margin-bottom: 5px; color: #1e3a5f; }
        .signature span { display: block; }
        @media(max-width: 640px) {
            body { padding: 10px; }
            .template-controls form { align-items: stretch; flex-direction: column; }
            .certificate { min-height: 620px; padding: 42px 28px; }
            .student-details { flex-direction: column; gap: 14px; }
            .signatures { padding: 36px 0 0; gap: 24px; }
        }
        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            body { padding: 0; background: #fff; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .actions, .template-controls { display: none; }
            .certificate { width: 100%; max-width: none; min-height: 180mm; border-width: 10px; }
        }
    </style>
</head>
<body>
    @if($isTemplate)
        <section class="template-controls">
            @if($students->isNotEmpty())
                <form method="GET" action="{{route('certificates.template')}}">
                    <div>
                        <label for="student_id">{{__('Choose a student')}}</label>
                        <select id="student_id" name="student_id" required>
                            <option value="" disabled @selected(!$selectedStudent)>{{__('Select')}}</option>
                            @foreach($students as $student)
                                <option value="{{$student->id}}" @selected($selectedStudent?->id === $student->id)>{{$student->full_name}} ({{$student->student_id}})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit">{{__('Preview with selected student')}}</button>
                </form>
            @else
                <p class="mb-0">{{__('No students are available for preview.')}}</p>
            @endif
            <p class="template-note">{{__('This preview remains a sample and does not issue a certificate.')}}</p>
        </section>
    @endif
    <div class="actions"><button type="button" onclick="window.print()">{{__('Print / Save as PDF')}}</button></div>
    <main class="certificate">
        @if($isTemplate)<div class="watermark">SAMPLE TEMPLATE</div>@endif
        <p class="eyebrow">{{$certificateEyebrow}}</p>
        <h2 class="school-name">{{$schoolName}}</h2>
        @if($schoolLogo)<img src="{{asset('storage/'.$schoolLogo)}}" alt="{{$schoolName}}" class="school-logo">@endif
        @if($schoolAddress)<p class="school-address">{{$schoolAddress}}</p>@endif
        <h1>{{$certificateTitle}}</h1>
        <p class="intro">{{$certificateIntro}}</p>
        <h2 class="student-name">{{$studentName}}</h2>
        <p class="statement">{{$certificateStatement}}</p>
        <div class="student-details">
            <div>{{__('Student ID')}}<strong>{{$studentId}}</strong></div>
            <div>{{__('Class')}}<strong>{{$className}}</strong></div>
            <div>{{__('Academic Year')}}<strong>{{$academicYearName}}</strong></div>
        </div>
        <p class="issued">{{$isTemplate ? $issuedDate : __('Issued on :date', ['date' => $issuedDate])}}</p>
        <div class="signatures">
            <div class="signature">@if($principalName)<strong>{{$principalName}}</strong>@endif<span>{{$certificateSignatoryTitle}}</span></div>
            <div class="signature"><strong>{{$issuedDate}}</strong><span>{{__('Date')}}</span></div>
        </div>
    </main>
</body>
</html>

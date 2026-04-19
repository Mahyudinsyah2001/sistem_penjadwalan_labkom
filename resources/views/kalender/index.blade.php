@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0" style="background: linear-gradient(135deg, #fffde7 60%, #ffd600 100%); border-left: 8px solid #ffd600;">
        <div class="card-body py-4 px-4">
            <h1 class="mb-4" style="color:#ffd600;">Kalender Akademik</h1>
            <div class="text-center mb-4">
                <img src="{{ asset('assets/img/kalender-akademik-aktif.png') }}" alt="Kalender Aktif" style="max-width:100%;height:auto;box-shadow:0 2px 12px #ffd600;border-radius:12px;">
            </div>
            <div id="calendar"></div>
        </div>
    </div>
</div>
<!-- FullCalendar.io CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 600,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: [
                {
                    title: 'Semester Genap Aktif',
                    start: '2025-02-10',
                    end: '2025-06-30',
                    color: '#43b26c'
                },
                {
                    title: 'UTS',
                    start: '2025-04-01',
                    end: '2025-04-05',
                    color: '#1976d2'
                },
                {
                    title: 'UAS',
                    start: '2025-06-10',
                    end: '2025-06-15',
                    color: '#ff9800'
                }
            ]
        });
        calendar.render();
    });
</script>
@endsection

@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/evo-calendar.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/evo-calendar.midnight-blue.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/calendario.css') }}">
@endpush

@section('title','Calendario')

@section('content')

<div class="calendar-container">
    <div id="calendar"></div>
</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/jquery@3.4.1/dist/jquery.min.js"></script>
<script src="{{ asset('js/evo-calendar.min.js') }}"></script>

<script>
$(document).ready(function(){

    $('#calendar').evoCalendar({
        theme: "Midnight Blue",
        language: "es",
        calendarDate: "2026-03-20",
        calendarEvents: [
            {
                id: 'evento1',
                name: "Examen de Matemática",
                date: "2026-03-20",
                type: "event",
                color: "#ff0000"
            }
        ]
    });

});
</script>

@endpush
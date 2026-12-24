@extends('layouts.pdf')

@section('content')
    <div class="max-w-full px-4">
        <p class="font-semibold text-xl uppercase text-center">laboratory request form</p>
    </div>
    <div class="max-w-full px-4">
        <p><b>Patient name:</b> {{ $visit->patient->name }}</p>
        <p><b>Hospital No:</b> {{ $visit->patient->card_number }}</p>
        <p><b>Sex:</b> {{ $visit->patient->gender }}</p>
        <p><b>Date:</b> {{ $visit->created_at->format('Y-m-d') }}</p>
    </div>

    <div class="max-w-full px-4 py-2">
        @unless ($visit->diagnoses->isEmpty())
            <p><b>Provisional diagnosis:</b> {{ $visit->diagnoses->map(fn($d) => $d->diagnoses)->join(', ') }} </p>
        @endunless

        @include('components.reports.encounter.tests')
    </div>

    <div class="max-w-full p-4">
        {{-- <p><b>Name of Doctor:</b> {{ $visit->doctor->name }}</p> --}}
    </div>
@endsection

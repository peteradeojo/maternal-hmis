<p class="text-2xl bold">Medical Report</p>

<x-patient-profile :patient="$visit->patient" />

<div class="col-6">
    <p>Vitals</p>
    <livewire:nurses.vitals :event="$visit" :form="false" />
</div>

<div class="pt-4">
    <p class="text-lg bold">Patient History</p>

    <p>First doctor to see: {{ $visit->firstDoctor() }}</p>

    <table class="table">
        <tbody>
            @forelse ($visit->histories->merge($visit->visit->histories) as $history)
                {{-- @dump($history->auditLogs) --}}
                <tr>
                    <td>{{ $history->presentation }}</td>
                    <td>{{ $history->duration }}</td>
                    <td>{{ $history->recorder?->recorder }}</td>
                </tr>
            @empty
                <p>No records</p>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pt-4 grid gap-y-4">
    <p class="text-lg bold">Diagnoses</p>
@empty($visit->diagnoses->toArray())
    <p>No records</p>
@else
    @foreach ($visit->diagnoses as $diagnosis)
        <p class='p-2 bg-gray-100'>
            {{ $diagnosis->diagnoses }}<br />
            <small>{{ $diagnosis->consultant->name }}</small>
        </p>
    @endforeach
@endempty
</div>

<div class="pt-4">
<p class="text-lg bold">Tests</p>
@include('doctors.components.test-results', [
    'tests' => $visit->tests->merge($visit->visit->tests),
    'cancellable' => false,
])
</div>

<div class="pt-4">
<p class="text-lg bold">Scans</p>
@empty($visit->radios->toArray())
<p>No records</p>
@else
<div class="p-2 bg-gray-100">
    @foreach ($visit->radios as $radio)
        <div>
            <p class="text-md bold">{{ $radio->name }}</p>
            @unless ($radio->comment || $radio->path)
                <p class="text-sm">No result</p>
            @else
                <p class="text-sm">{{ $radio->comment }}</p>
            @endunless
        </div>
    @endforeach
</div>
@endempty
</div>

<div class="pt-4">
<p class="text-lg bold">Treatments & Prescriptions</p>
@empty($visit->prescriptions->toArray())
<p>No records</p>
@else
<table class="table">
<thead>
    <tr>Item</tr>
    <tr>Dosage</tr>
    <tr>Duration</tr>
</thead>
<tbody>
    @foreach ($visit->treatments as $treatment)
        <tr>
            <td>{{ $treatment->name }}</td>
            <td>{{ $treatment->dosage }}</td>
            <td>{{ $treatment->duration }}</td>
        </tr>
    @endforeach
</tbody>
</table>
@endempty
</div>

<div class="pt-4">
<p class="text-lg bold">Treatment Plans</p>
@empty($visit->treatment_plans->toArray())
<p>No treatment plan</p>
@else
<div class="grid gap-y-2">
@foreach ($visit->treatment_plans as $plan)
<p class="bg-gray-100 p-2">
    {!! nl2br($plan) !!}
    <br />
    <span class="text-xs text-red-500">Consultant: {{ $plan->user->name }}
        <br />
        {{ $plan->created_at->format('Y-m-d h:i A') }}</span>
</p>
@endforeach
</div>
@endempty
</div>

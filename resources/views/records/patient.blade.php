@extends('layouts.app')
@section('title', $patient->name)

@php
    $btnColor = 'btn btn-red';
@endphp

@section('content')
    <x-back-link />
    <x-modal id="patient-archive-modal">
        <div class="grid py-4 gap-x-4 grid-cols-3">
            <div class="grid gap-y-4 col-span-1">
                <p>Data Archive for <b>{{ $patient->pname }}</b></p>

                <form method="post" action="{{ route('records.save-to-archive', $patient) }}" enctype="multipart/form-data">
                    @csrf
                    <!-- File Input -->
                    <div class="form-group">
                        <input type="file" class="form-control" name="file" accept=".pdf" required />
                    </div>

                    <div class="form-group">
                        <span x-data="{ text_length: 0 }">
                            <textarea required @keyup="text_length = $event.target.value.length" name="description" max="255"
                                placeholder="Enter a short description" class="form-control"></textarea>
                            <small x-text="`${text_length}/255`"></small>
                        </span>
                    </div>

                    <button type='submit' class='btn justify-self-start bg-primary'>Submit</button>
                </form>

                <div class="grid gap-y-2">
                    <div class="font-semibold text-lg">Saved Documents</div>
                    <div id="archive-list" class="grid grid-cols-3 gap-4">No saved documents</div>
                </div>
            </div>

            {{-- Display section --}}
            <div id="archive-display-view" class="col-span-2">
                <iframe id="pdf-frame" style="width:100%; height:80vh; border:0"></iframe>
            </div>
        </div>
    </x-modal>

    <div class="p-8 bg-white">
        <div class="header">
            {{-- <a href="#" id="checkIn" data-id="{{ $patient->id }}" class="{{ $btnColor }}">Check In</a> --}}
            <p class="text-lg font-semibold underline">{{ $patient->name }}</p>
        </div>
        <div class="body py-2">
            <div class="grid grid-cols-2 justify-center">
                <div class="grid gap-y-2">
                    <p><b>Category:</b> {{ $patient->category->name }}</p>
                    <p><b>Card Number:</b> {{ $patient->card_number }}</p>
                    <p><b>Registration Date:</b> {{ $patient->created_at?->format('Y-m-d') }}</p>
                    <p><b>Age: </b> {{ floor($patient->dob?->diffInYears()) }} ({{ $patient->dob?->format('Y-m-d') }})</p>
                    <p><b>Gender:</b> {{ $patient->gender_value }}</p>
                    <p><b>Phone number: </b> {{ $patient->phone }}</p>
                    <p><b>E-mail address: </b> {{ $patient->email }}</p>
                    <p><b>Marital status: </b> {{ $patient->marital_status }}</p>
                    <p><b>Address: </b> {{ $patient->address }}</p>
                    <p><b>Occupation: </b> {{ $patient->occupation }}</p>
                    <p><b>Religion: </b> {{ $patient->religion }}</p>
                </div>

                @role('record')
                    <div class="grid grid-cols-3 grid-rows-2 p-2 gap-2 no-print">
                        {{-- Edit Patient Details --}}
                        <button
                            class="rounded col-span-1 col-start-2 bg-teal-400 hover:text-white hover:scale-[1.04] duration-200"
                            id="edit-patient">
                            Update patient details <i class="fa fa-edit"></i>
                        </button>

                        {{-- Patient Data Archive --}}
                        <a href="#" @click.prevent="$dispatch('open-patient-archive-modal')"
                            class="grid place-items-center rounded bg-yellow-400 hover:text-white hover:scale-[1.04] duration-200">
                            <span>View Patient Archive <i class="fa fa-archive"></i></span>
                        </a>

                        {{-- Start Visit --}}
                        <button
                            class="col-span-1 row-start-1 col-start-1 border rounded bg-green-400 hover:text-white hover:scale-[1.04] duration-200"
                            id="start-visit">
                            Start a visit <i class="fa fa-user-circle"></i>
                        </button>


                        <button
                            class="border row-start-2 col-span-1 col-start-1 rounded bg-blue-200 hover:text-white hover:scale-[1.04] duration-200">
                            Print patient profile <i class="fa fa-address-card"></i>
                        </button>
                        <button
                            class="rounded col-span-2 col-start-2 border-4 flex flex-col justify-center items-center hover:scale-[1.04] duration-200">
                            <span>Visits this year</span>
                            <span class="text-xl font-semibold">
                                {{ $patient->visits->where('created_at', '>=', date('Y-01-01'))->count() }}
                            </span>
                            <span>
                                Last visit: {{ $patient->visits->first()?->created_at }}
                            </span>
                        </button>
                        {{-- <button class="border rounded">
                    </button> --}}
                    </div>
                @endrole
            </div>
        </div>
    </div>

    {{-- Antenatal Profile --}}
    @if ($patient->category->name == 'Antenatal')
        <div class="sm:p-8 bg-white my-3">
            <div class="header flex items-center gap-x-2">
                <p class="text-lg font-semibold">Antenatal Profile</p>

                @if (!isset($patient->antenatalProfiles[0]) || $patient->antenatalProfiles[0]->status != Status::active->value)
                    <button id="add-anc-profile">
                        <i class="fa fa-plus-circle inline-block py-5 px-2 text-lg text-yellow-600"></i>
                    </button>
                @endif
            </div>

            <div class="body">
                <div class="py">
                    @if (!isset($patient->antenatalProfiles[0]))
                        <p class="text-danger">No antenatal profile found for this patient.
                        </p>
                    @else
                        <p><b>Category:</b>
                            {{ preg_replace('/_/', ' ', $patient->antenatalProfiles[0]?->card_type ?? '') }}</p>
                        <p><b>Registration Date:</b> {{ $patient->antenatalProfiles[0]?->created_at->format('Y-m-d') }}</p>
                        <p><b>Gestational Age:</b> {{ $patient->anc_profile->maturity() }} <b>LMP:</b>
                            {{ $patient->anc_profile->lmp?->format('Y-m-d') ?? 'No LMP' }}</p>
                        <p><b>Status: </b> {{ Status::tryFrom($patient->anc_profile->status)?->name }} | <a href="#"
                                class="link" id="close-anc-profile"
                                data-id="{{ $patient->antenatalProfiles[0]->id }}">Delete this profile</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="p-8 bg-white my-3">
        <div class="header">
            <div class="flex gap-x-2 items-center text-lg">
                <p class="font-semibold">Health Insurance</p>
                <button><i class="fa fa-plus-circle text-green-500"
                        @click.stop="$dispatch('open-set-insurance')"></i></button>
            </div>
            <x-overlay-modal id="set-insurance" title="Insurance Profile">
                <form action="{{ route('api.records.insurance', $patient) }}" id="insurance-profile-form" method="post">
                    {{-- <div class="form-group"> --}}
                    {{--     <label>Provider Name</label> --}}
                    {{--     <input type="text" name="hmo_name" class="form-control" required /> --}}
                    {{-- </div> --}}
                    {{-- <div class="form-group"> --}}
                    {{--     <label>Company Name</label> --}}
                    {{--     <input type="text" name="hmo_company" class="form-control" /> --}}
                    {{-- </div> --}}
                    {{-- <div class="form-group"> --}}
                    {{--     <label>Insurance Policy Number</label> --}}
                    {{--     <input type="text" name="hmo_id_no" class="form-control" required /> --}}
                    {{-- </div> --}}
                    {{-- --}}
                    {{-- <p>Authentication</p> --}}
                    {{-- <div class="flex items-center gap-x-8"> --}}
                    {{--     <div class="form-group"> --}}
                    {{--         <label>From</label> --}}
                    {{--         <input type="date" name="auth_from" class='form-control w-full' --}}
                    {{--             min="{{ now()->format('Y-m-d') }}" /> --}}
                    {{--     </div> --}}
                    {{--     <div class="form-group"> --}}
                    {{--         <label>To</label> --}}
                    {{--         <input type="date" name-"auth_to" class='form-control' min="{{ now()->format('Y-m-d') }}" /> --}}
                    {{--     </div> --}}
                    {{-- </div> --}}
                    @include('records.components.hmi-form')
                    <div class="form-group">
                        <button class="btn bg-blue-400 text-white">Save <i class="fa fa-save"></i></button>
                    </div>
                </form>
            </x-overlay-modal>
        </div>
        <div class="grid grid-cols-3 gap-4">
            @forelse ($patient->insurance as $insurance)
                <div class="p-2 bg-gray-100 flex justify-between items-start">
                    <span>
                        <p><b>HMO:</b> {{ $insurance->hmo_name }}

                            @isset($insurance->organization)
                                - <b>
                                    {!! $insurance->organization?->is_public
                                        ? 'Public/NHIA ' . $insurance->organization::publicIcon
                                        : 'Private ' . $insurance->organization::privateIcon !!}</b>
                            @else
                                <i class='fa fa-shield'></i>
                            @endisset
                        </p>
                        <p><b>Company:</b> {{ $insurance->hmo_company }}</p>
                        <p><b>ID No:</b> {{ $insurance->hmo_id_no }}</p>
                        <p><b>Updated on:</b> {{ $insurance->updated_at?->format('Y-m-d h:i A') }}</p>
                        <p><b>Status:</b> {{ ucfirst($insurance->status->name) }}</p>
                    </span>
                    @if ($insurance->status != Status::cancelled)
                        <span>
                            @role(['record', 'admin', 'nhis'])
                                <button data-id="{{ $insurance->id }}"
                                    class="cancel-insurance btn bg-red-500 text-white">Cancel <i
                                        class="fa fa-trash"></i></button>
                                <button data-id="{{ $insurance->id }}" class="edit-insurance btn bg-blue-500 text-white">Edit
                                    <i class="fa fa-edit"></i></button>
                            @endrole
                        </span>
                    @endif
                </div>
            @empty
                <div class="p-2">
                    No insurance profiles have been added for this patient.
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(() => {
            $("#add-anc-profile").on("click", () => {
                useGlobalModal(async (a) => {
                    a.find("#global-modal-title").text("Add Antenatal profile");

                    axios.get("{{ route('records.new-anc', $patient) }}").then(({
                        data
                    }) => {
                        a.find("#global-modal-content").html(data);
                    }).catch((err) => {
                        a.find("#global-modal-content").html(err.response.data);
                    });
                });
            });

            $("#edit-patient").on("click", () => {
                useGlobalModal(async (a) => {
                    a.find("#global-modal-title").text("Edit Patient Information");
                    axios.get("{{ route('records.patient.edit', $patient) }}").then(({
                        data
                    }) => {
                        a.find("#global-modal-content").html(data);
                    }).catch((err) => {
                        a.find("#global-modal-content").html(err.response.data);
                    });
                });
            });

            $("#start-visit").on("click", () => {
                useGlobalModal((a) => {
                    a.find("#global-modal-title").text("Check-In for Consultation");
                    axios.get("{{ route('records.start-visit', $patient) }}").then(({
                        data
                    }) => {
                        a.find("#global-modal-content").html(data);
                    }).catch((err) => {
                        a.find("#global-modal-content").html(err.response.data);
                    })
                });
            });

            $("#close-anc-profile").on("click", function() {
                useGlobalModal((a) => {
                    a.find("#global-modal-title").text("Close Antenatal Profile")
                    axios.get("{{ route('records.close-anc', ':profile') }}".replace(":profile", $(
                        this).attr('data-id'))).then(({
                        data
                    }) => {
                        a.find("#global-modal-content").html(data);
                    }).catch((err) => a.find("#global-modal-content").html(err.response.data))
                });
            })

            asyncForm('#insurance-profile-form', "{{ route('api.records.insurance', $patient->id) }}", function(
                e, {
                    data
                }) {
                notifySuccess("HMO Profile created");
                removeGlobalModal();
            });

            $(".cancel-insurance").on('click', async function(e) {
                const target = e.target;

                const a = confirm('Are you sure? This action cannot be undone');
                if (!a) return;

                const {
                    id
                } = $(target).data();
                const res = await axios.post("{{ route('api.nhi.cancel-insurance-profile') }}", {
                    id,
                });

                if (res.status == 200) {
                    window.location.reload();
                    return;
                }

                notifyError("An error occurred. Please contact IT.");
            })

            $(".edit-insurance").on('click', async function(e) {
                const {
                    id
                } = $(this).data();
                useGlobalModal((a) => {
                    a.find("#global-modal-title").text("Check-In for Consultation");
                    axios.get("{{ route('nhi.edit-insurance', ':id') }}".replace(':id', id))
                        .then(({
                            data
                        }) => {
                            a.find("#global-modal-content").html(data);
                        }).catch((err) => {
                            a.find("#global-modal-content").html(err.response.data);
                        })
                });
            });
        });


        function armFirstOpen() {
            $(document).one('patient-archive-modal-first-open', loadModalData);
        }

        function loadModalData() {
            $.ajax({
                    url: "{{ route('records.fetch-archive', ':id') }}".replace(':id', {{ $patient->id }})
                })
                .done(data => {
                    const el = $("#archive-list");
                    el.html('');
                    data.data?.forEach((a) => {
                        el.append(`<div data-url="${a.public_url}" data-id="${a.id}" class="patient-archive cursor-pointer rounded border-2 border-black p-2 hover:bg-gray-500/50">
                        <p>${a.id}</p>
                        <p>${a.description}</p>
<small>${formatUTCDate(a.created_at)}</small>
                        </div>`);
                    })
                })
                .fail(() => armFirstOpen());
        }

        armFirstOpen();

        let pdfUrl = null;
        $(document).on('click', '.patient-archive', async function(e) {
            const data = $(this).data();
            const res = await axios.get(data.url, {
                responseType: 'blob',
            });

            const type = res.headers['content-type'] || '';
            if (!type.includes('application/pdf')) {
                throw new Error('Response is not a PDF');
            }

            if (pdfUrl) URL.revokeObjectURL(pdfUrl);
            pdfUrl = URL.createObjectURL(new Blob([res.data], {
                type: 'application/pdf'
            }));

            document.getElementById('pdf-frame').src = pdfUrl;
        });
    </script>
@endpush

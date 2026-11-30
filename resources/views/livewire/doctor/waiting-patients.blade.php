<div>
    <div class="card py px">
        <div class="header card-header">
            <p>Patients</p>
        </div>
        <div class="body py">
            <x-datatables id="patients">
                <x-slot:thead>
                    <th>Name</th>
                    <th>Card Number</th>
                    <th>Card type</th>
                    <th>Visit Type</th>
                    <th>Date & Time</th>
                </x-slot:thead>
                <tbody></tbody>
            </x-datatables>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(() => {
            $("#patients").DataTable({
                processing: true,
                ordering: false,
                serverSide: true,
                ajax: "{{ route('api.doctor.consultations') }}",
                columns: [{
                        // data: 'patient.p_name',
                        data: (row) =>
                            `<a href="{{ route('doctor.treat', ':id') }}" class="link">${row.patient.p_name}</a>`
                            .replace(':id', row.id),
                        name: 'patient.name'
                    },
                    {
                        data: 'patient.card_number',
                        name: 'patient.card_number'
                    },
                    {
                        data: 'patient.category.name',
                        name: 'patient.category.name'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: (row) => parseDateFromSource(row.created_at),
                        name: 'created_at'
                    }
                ],
                responsive: true,
            });
        })
    </script>
@endpush

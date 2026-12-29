<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="flex gap-x-2 align-bottom">
        <div class="form-group w-1/2">
            <label>Name</label>
            <input type="search" name="" id="" class="form-input form-control" placeholder="Search name"
                wire:keyup.debounce="search" wire:model="name_query" />
        </div>

        <div class="w-1/2 form-group">
            <label>Card Number</label>
            <input type="search" name="" id="" class="form-input form-control"
                placeholder="Card Number" wire:keyup.debounce="search" wire:model="number_query" />
        </div>

        <div class="flex w-full gap-x-2">
            <div class="form-group"><label>From</label><input class="form-control" type='date'
                    wire:model.change="from" />
            </div>
            <div class="form-group"><label>To</label><input class="form-control" type='date'
                    wire:model.change="to" /></div>
        </div>
    </div>

    @if (!empty($visits))
        <div class="overflow-x-auto max-w-full py-2">
            <table class="table">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Name</th>
                        <th>Card Number</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($visits as $n => $visit)
                        <tr>
                            <td>{{ $n + 1 }}</td>
                            <td>{!! $visit->patient->p_name !!}</td>
                            <td>{{ $visit->patient->card_number }}</td>
                            <td>{{ $visit->readable_visit_type }}</td>
                            <td>{{ $visit->created_at->format('Y-m-d h:i A') }}</td>
                            <td><a href="#" data-visit="{{ $visit->id }}" class="show-visit link">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        $(() => {
            $(document).on('click', '.show-visit', function(e) {
                var link = $(this);
                const id = link.data('visit');

                useGlobalModal((a) => {
                    a.find(MODAL_TITLE).text(id);
                    axios.get("{{ route('doctor.visit', ':id') }}?brief".replace(':id', id)).then((
                        data) => {
                        a.find(MODAL_BODY).html(data.data);
                    }).catch((err) => {
                        console.error(err);
                        a.find(MODAL_BODY).html(
                            "<p class='text-red-500 text-xl font-semibold'>Oops</p>"
                        );
                    });
                });
            });
        });
    </script>
@endpush

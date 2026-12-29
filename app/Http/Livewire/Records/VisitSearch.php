<?php

namespace App\Http\Livewire\Records;

use App\Models\Visit;
use Livewire\Component;

class VisitSearch extends Component
{
    public $name_query;

    public $number_query;

    public $visits = [];

    public $from;

    public $to;

    public function mount()
    {
        $this->from = now()->format('Y-m-d');

        /* $this->from = '2026-12-07'; */
        /* $this->to = '2026-12-28'; */
        $this->search();
    }

    public function search()
    {
        $this->visits = Visit::with(['patient'])
            ->whereHas('patient', function ($q) {
                $q->when(! empty($this->name_query), fn ($q) => $q->where('name', 'ilike', "{$this->name_query}%"));
                $q->when(! empty($this->number_query), fn ($q) => $q->where('name', 'ilike', "{$this->number_query}%"));
            })
            ->when(! empty($this->from), function ($query) {
                $query->whereRaw("to_char(created_at, 'yyyy-mm-dd') >= ?", [$this->from]);
            })
            ->when(! empty($this->to), function ($query) {
                $query->whereRaw("to_char(created_at, 'yyyy-mm-dd') <= ?", [$this->to]);
            })
            ->get();
    }

    public function updatedFrom()
    {
        $this->search();
    }

    public function updatedTo()
    {
        $this->search();
    }

    public function render()
    {
        return view('livewire.records.visit-search');
    }
}

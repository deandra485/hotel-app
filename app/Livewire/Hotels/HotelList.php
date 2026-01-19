<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class HotelList extends Component
{
    use WithPagination;
    #[Title('Hotel List')]

    public $search;

    public function render()
    {
        return view('livewire.hotels.hotel-list', [
            'hotels' => Hotel::where('name', 'like', '%' . $this->search . '%')
                ->orWhere('address', 'like', '%' . $this->search . '%')->paginate(10),
        ]);
    }

    public function updatingSearch()
    {
        $this->gotoPage(1);
    }

    public function confirmDelete($id)
    {
        $this->dispatch('swal:confirm', id: $id);
    }

    public function delete($id)
    {
        $hotel = Hotel::find($id);
        $hotel->delete();
        $this->dispatch('swal:deleted');
    }
}

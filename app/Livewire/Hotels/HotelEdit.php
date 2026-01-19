<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class HotelEdit extends Component
{
    #[Title('Edit Hotel')]

    #[Validate('required|min:3')]
    public $name;
    #[Validate('required|email')]
    public $email;
    #[Validate('required|numeric')]
    public $phone;
    #[Validate('required')]
    public $address;
    #[Validate('required|numeric')]
    public $stars;
    #[Validate('required')]
    public $check_in_time;
    #[Validate('required')]
    public $check_out_time;

    public $hotel;

    public function render()
    {
        return view('livewire.hotels.hotel-edit');
    }

    public function mount($id)
    {
        $this->hotel = Hotel::find($id);
        $this->name = $this->hotel->name;
        $this->email = $this->hotel->email;
        $this->phone = $this->hotel->phone;
        $this->address = $this->hotel->address;
        $this->stars = $this->hotel->stars;
        $this->check_in_time = $this->hotel->check_in_time;
        $this->check_out_time = $this->hotel->check_out_time;
    }

    public function update()
    {
        $this->validate();
        $this->hotel->update([
            'name'           => $this->name,
            'email'          => $this->email,
            'phone'          => $this->phone,
            'address'        => $this->address,
            'stars'          => $this->stars,
            'check_in_time'  => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
        ]);
        $this->redirect('/hotels', navigate: true);
    }
}

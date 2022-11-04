<?php

namespace App\Http\Livewire\Stores;

use App\Models\Store;
use App\Models\StoreImages;
use Livewire\Component;

class View extends Component
{

    public $store, $store_images;

    public function mount($id)
    {
        $this->store = Store::find($id);
        $this->store_images = StoreImages::where('store_id',$id)->get();
    }
    public function render()
    {
        return view('livewire.stores.view');
    }
}

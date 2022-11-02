<?php

namespace App\Http\Livewire\Stores;

use App\Models\Store;
use App\Models\StoreImages;
use Livewire\Component;

class ManageStores extends Component
{
    public $stores, $store_images, $search;

    public function render()
    {
        $query = Store::latest();
        if($this->search){
            $query->where('name','like','%'.$this->search);
        }
        $this->stores = $query->get();
        $this->store_images = StoreImages::all();
        
        return view('livewire.stores.manage-stores');
    }
}

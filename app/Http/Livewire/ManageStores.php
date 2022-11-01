<?php

namespace App\Http\Livewire;

use App\Models\Store;
use App\Models\StoreImages;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Intervention\Image\Facades\Image;

class ManageStores extends Component
{
    use WithFileUploads;
    public $name, $address, $email, $search, $stores;
    public $counter=0, $var=[], $image=[];

    public function render()
    {
        $query = Store::latest();
        if ($this->search != '') {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        $this->stores = $query->get();
        return view('livewire.manage-stores');
    }

    public function add()
    {
        array_push($this->var, $this->counter);
        $this->image[$this->counter] = null;
        $this->counter++;
    }

    public function remove($counter)
    {
        unset($this->var[$counter]);
        unset($this->image[$counter]);
        return $counter--;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'mobile' => 'required|numeric',
        ]);

        $store = new Store();
        $store->name = $this->name;
        $store->email = $this->email;
        $store->password = Hash::make($this->password);
        $store->address = $this->address;
        $store->save();
        
        foreach ($this->image as $key => $value) {
            $store_image = new StoreImages();
            $store_image->store_id = $store->id;
            if ($this->avatar) {
                $file = $this->avatar;
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $path = 'uploads/customer/';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $imagefile = Image::make($file->getRealPath());
                $imagefile->save($path . $filename);
                $customer->avatar = $path . $filename;
            }
            $customer->save();
        }
        $this->emit('closemodal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => 'Customer added Successfully!'
        ]);
    }
}

<?php

namespace App\Http\Livewire\Stores;

use App\Models\Store;
use App\Models\StoreImages;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Intervention\Image\Facades\Image;

class StoresAdd extends Component
{
    use WithFileUploads;
    public $name, $address, $email, $password, $favicon, $search, $stores;
    public $counter = 0, $var = [], $image = [];

    public function render()
    {
        $query = Store::latest();
        if ($this->search != '') {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        $this->stores = $query->get();
        return view('livewire.stores.stores-add');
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
            'email' => 'required|email',
            'password' => 'required',
            'image.*' => 'required'
        ]);

        if ($this->image == []) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => 'Store images required'
            ]);
        } else {
            $store = new Store();
            $store->name = $this->name;
            $store->email = $this->email;
            $store->password = Hash::make($this->password);
            $store->address = $this->address;
            if ($this->favicon) {
                $file = $this->favicon;
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $path = 'uploads/store_image/favicon/';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $imagefile = Image::make($file->getRealPath());
                $imagefile->save($path . $filename);
                $store->favicon = $path . $filename;
            }
            $store->save();

            foreach ($this->image as $key => $value) {
                $store_image = new StoreImages();
                $store_image->store_id = $store->id;
                if ($value) {
                    $file = $value;
                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $path = 'uploads/store_image/' . $store->id . '/';
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }
                    $imagefile = Image::make($file->getRealPath());
                    $imagefile->save($path . $filename);
                    $store_image->image = $path . $filename;
                }
                $store_image->save();
            }
            $this->reset();
            $this->dispatchBrowserEvent('alert', [
                'type' => 'success',
                'message' => 'Customer added Successfully!'
            ]);
            $this->redirect('stores');
        }
    }
}

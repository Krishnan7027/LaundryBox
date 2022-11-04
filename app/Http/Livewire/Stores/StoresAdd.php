<?php

namespace App\Http\Livewire\Stores;

use App\Models\Store;
use App\Models\StoreImages;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Intervention\Image\Facades\Image;
use Livewire\Component;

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

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required',
            'image.*' => 'required|image'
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

            if($this->image)
            {
                foreach($this->image as $row)
                {

                    $name=uniqid().'.'.$row->getClientOriginalExtension();
                    $path = 'uploads/store_image/';

                    if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                    }

                    Image::make($row->getRealPath())->resize(100,100)->save($path.$name,100);

                    $file=new StoreImages();
                    $file->store_id=$store->id;
                    $file->image=$path.$name;
                    $file->save();
                }
            }

            $this->reset();
            $this->dispatchBrowserEvent('alert', [
                'type' => 'success',
                'message' => 'Store added Successfully!'
            ]);
            return redirect('stores');
        }
    }
}
                        
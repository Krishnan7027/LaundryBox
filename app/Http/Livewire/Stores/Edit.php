<?php

namespace App\Http\Livewire\Stores;

use App\Models\Store;
use App\Models\StoreImages;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Intervention\Image\Facades\Image;
use Livewire\Component;

class Edit extends Component
{
    use WithFileUploads;
    public $store, $store_images, $image = [], $files = [], $counter = 0;
    public $name, $email, $password, $favicon, $address;
    
    public function mount($id)
    {
        $this->store = Store::find($id);
        $this->name = $this->store->name;
        $this->email = $this->store->email;
        $this->password = $this->store->password;
        $this->address = $this->store->address;
    }

    public function render()
    {
        $this->store_images = StoreImages::where('store_id', $this->store->id)->get();                          
        
        return view('livewire.stores.edit');
    }

    public function remove($counter)
    {                     
        $var = StoreImages::find($counter);                                         
            if (file_exists(public_path($var->image)) && $var->image)  {
                unlink(public_path($var->image));
                $var->delete();
            }
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => 'Image removed successfully'
        ]);
        return $counter--;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required',
            'files.*' => 'image'
        ]);

            $this->store->name = $this->name;
            $this->store->email = $this->email;
            $this->store->password = Hash::make($this->password);
            $this->store->address = $this->address;
            if ($this->favicon) {
                $file = $this->favicon;
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $path = 'uploads/store_image/favicon/';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $imagefile = Image::make($file->getRealPath());
                $imagefile->save($path . $filename);
                $this->store->favicon = $path . $filename;
            }
            $this->store->save();

            if($this->files)
            {
                foreach($this->files as $row)
                {
                    $name=uniqid().'.'.$row->getClientOriginalExtension();
                    $path = 'uploads/store_image/';
                    if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                    }
                    Image::make($row->getRealPath())->resize(100,100)->save($path.$name,100);

                    $file=new StoreImages();
                    $file->store_id=$this->store->id;
                    $file->image=$path.$name;
                    $file->save();
                }
            }
            $this->reset();
            $this->dispatchBrowserEvent('alert', [
                'type' => 'success',
                'message' => 'Store updated Successfully!'
            ]);
            return redirect('stores');
        
    }
}

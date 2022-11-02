<?php

namespace App\Http\Livewire;

use Livewire\WithFileUploads;
use App\Models\Customer;
use Livewire\Component;
use Intervention\Image\Facades\Image;

class Customers extends Component
{
    use WithFileUploads;
    public $name, $address, $email, $tax_number, $avatar, $is_active, $mobile, $customers, $customer, $search;

    public function render()
    {
        $query = Customer::latest();
        if ($this->search != '') {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        $this->customers = $query->get();
        return view('livewire.customers');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'mobile' => 'required|numeric',
        ]);
                                                                                   
        $customer = new Customer();
        $customer->name = $this->name;
        $customer->address = $this->address;
        $customer->mobile = $this->mobile;
        $customer->tax_number = $this->tax_number;
        $customer->email = $this->email;
        $customer->is_active = $this->is_active;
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
        $this->emit('notify', $customer);
        $this->emit('closemodal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => 'Customer added Successfully!'
        ]);
    }

    public function toggleStatus($id)
    {
        $customer = Customer::find($id);
        if ($customer->is_active == 1) {
            $customer->is_active = 0;
        } else {
            $customer->is_active = 1;
        }
        $customer->save();
    }

    public function resetInput()
    {
        $this->name = null;
        $this->mobile = null;
        $this->email = null;
        $this->tax_number = null;
        $this->address = null;
        $this->is_active = 1;
        $this->resetErrorBag();
    }

    public function view($id)
    {
        $this->resetErrorBag();
        $this->customer = Customer::find($id);
        $this->name = $this->customer->name;
        $this->mobile = $this->customer->mobile;
        $this->email = $this->customer->email;
        $this->tax_number = $this->customer->tax_number;
        $this->address = $this->customer->address;
        $this->is_active = $this->customer->is_active;
        $this->avatar = $this->customer->avatar;
    }

    public function edit($id)
    {
        $this->resetErrorBag();
        $this->customer = Customer::find($id);
        $this->name = $this->customer->name;
        $this->mobile = $this->customer->mobile;
        $this->email = $this->customer->email;
        $this->tax_number = $this->customer->tax_number;
        $this->address = $this->customer->address;
        $this->is_active = $this->customer->is_active;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|min:4',
            'mobile' => 'required|numeric',
        ]);

        $this->customer->name = $this->name;
        $this->customer->address = $this->address;
        $this->customer->mobile = $this->mobile;
        $this->customer->tax_number = $this->tax_number;
        $this->customer->email = $this->email;
        $this->customer->is_active = $this->is_active;
        if ($this->avatar) {
            $file = $this->avatar;
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = 'uploads/customer/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $imagefile = Image::make($file->getRealPath());
            $imagefile->save($path . $filename);
            if ($this->avatar && file_exists(public_path($this->customer->avatar)) && $this->customer->avatar) {
                unlink(public_path($this->customer->avatar));
            }
            $this->customer->avatar = $path . $filename;
        }
        $this->customer->save();

        $this->emit('closemodal');
        $this->dispatchBrowserEvent(
            'alert',
            ['type' => 'success',  'message' => 'Customer updated Successfully!']
        );
    }

    public function delete($id)
    {
        Customer::find($id)->delete();
        $this->dispatchBrowserEvent(
            'alert',
            ['type' => 'success',  'message' => 'Customer removed Successfully!']
        );
    }
}

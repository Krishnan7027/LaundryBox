<div>
    
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">Edit Store</h5>
        </div>
        <div class="col-auto">
            <a href="{{url('stores')}}" class="btn btn-icon btn-3 btn-white text-primary mb-0">
                <i class="fa fa-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form enctype="multipart/form-data">
                    <div class="card-body p-3 mb-1 mt-2">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Store Name</label>
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter store Name">
                                @error('name')
                                    <span class="invalid-feedback">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Store Email</label>
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter store email">
                                @error('email')
                                    <span class="invalid-feedback">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                @error('password')
                                    <span class="invalid-feedback">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Favicon</label>
                                <input type="file" wire:model="favicon" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <textarea wire:model="address" class="form-control" placeholder="Enter store address"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" wire:model="files" multiple>
                            </div>
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                                <div wire:loading wire:target="files">Uploading...</div>
                                @if ($files)
                                    @foreach ($files as $img)
                                            <img src="{{ $img->temporaryUrl() }}" class="img-thumbnail" width="50" height="50">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xs opacity-7">#</th>
                                        <th class="text-uppercase text-secondary text-xs opacity-7 ps-3"></th>
                                        <th class="text-uppercase text-secondary text-xs opacity-7 ps-3"></th>
                                        <th class="text-secondary opacity-7"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @foreach ($store_images as $item)
                                            <tr>
                                                <td>
                                                    <p class="text-sm px-3 mb-0">{{$loop->index+1}}</p>
                                                </td>
                                                <td class="avatar">
                                                    <img src="{{asset($item->image)}}">
                                                </td>
                                                <td class="align-middle">
                                                    <a href="#" wire:click.prevent="remove({{$item->id}})" class="text-danger fw-600 px-10">
                                                        <i class="fa fa-times"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                </tbody>
                            </table>         
                        </div>
                    </div>
                    <hr>
                    <div class="card-footer p-2 mx-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <button type="reset" class="btn btn-secondary">Cancel</button>
                                <button type="submit" wire:click.prevent="save" class="btn btn-primary ms-4">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</div>
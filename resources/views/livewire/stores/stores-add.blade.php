<div>
    
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">Add Store</h5>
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
                                <textarea wire:model="address" class="form-control @error('address') is-invalid @enderror" placeholder="Enter store address"></textarea>
                                @error('address')
                                    <span class="invalid-feedback">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" wire:model="image" multiple>
                            </div>
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                                <div wire:loading wire:target="image">Uploading...</div>
                                @if ($image)
                                    @foreach ($image as $img)
                                            <img src="{{ $img->temporaryUrl() }}" class="img-thumbnail" width="50" height="50">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer p-3 mx-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <button type="reset" class="btn btn-secondary">Cancel</button>
                                <button type="submit" wire:click.prevent="save" class="btn btn-primary ms-4">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</div>
<div>
    
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">View Store</h5>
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
                        <div class="row p-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Store Name</label>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{$store->name}}</label>
                            </div>
                        </div>
                        <div class="row p-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{$store->email}}</label>
                            </div>
                        </div>
                        <div class="row p-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Favicon</label>
                            </div>
                            <div class="col-md-6">
                            @if (($store->favicon) && file_exists(public_path($store->favicon)))
                                <img src="{{asset($store->favicon)}}" height="40" width="40" style="border-radius: 50%;">
                            @else
                                <img src="{{asset('assets/img/xfortech.png')}}" class="bg-dark" height="40" width="40" style="border-radius: 50%;">
                            @endif
                            </div>
                        </div>
                        <div class="row p-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                            </div>
                            <div class="col-md-6">
                                <address>{{$store->address}}</address>
                            </div>
                        </div>
                        <div class="row p-3 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label">Store Images</label>
                            </div>
                            <div class="col-md-6">
                                @foreach ($store_images as $img)
                                    <a type="button" class="avatar" data-bs-toggle="modal" data-bs-target="#image">
                                        <img src="{{asset($img->image)}}" class=" h-100">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</div>
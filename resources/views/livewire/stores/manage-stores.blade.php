<div>

    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">Stores</h5>
        </div>
        <div class="col-auto">
            <a type="button" href="{{url('stores/add')}}" class="btn btn-icon btn-3 btn-white text-primary mb-0">
                <i class="fa fa-plus me-2"></i> Add New Store
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="text" class="form-control" placeholder="Search Here" wire:model="search">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table wire:poll class="table align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xs opacity-7">Store Name</th>
                                    <th class="text-uppercase text-secondary text-xs opacity-7">Contact</th>
                                    <th class="text-uppercase text-secondary text-xs opacity-7">Store Images</th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stores as $data)
                            
                                <tr>
                                    <td>
                                        <p class="text-sm px-3 mb-0">{{$loop->index+1}}</p>
                                    </td>
                                    <td>
                                        <p class="text-sm mb-0">
                                        @if (($data->favicon) && file_exists(public_path($data->favicon)))
                                            <img src="{{asset($data->favicon)}}" height="50" width="50" style="border-radius: 50%;">
                                        @else
                                            <img src="{{asset('assets/img/xfortech.png')}}" class="bg-dark" height="50" width="50" style="border-radius: 50%;">
                                        @endif
                                        <span style="padding-left:10px;">{{$data->name}}</span></p>
                                    </td>
                                    <td>
                                        <p class="text-sm px-3 mb-0">{{$data->email}}</p>
                                        <p class="text-sm px-3 mb-0">{{Str::limit($data->address,15)}}</p>
                                    </td>
                                    <td>
                                        <div class="avatar-group">
                                            @foreach ($store_images as $img)
                                                @if($img->store_id == $data->id)
                                                <a type="button" class="avatar" data-bs-toggle="modal" data-bs-target="#image">
                                                    <img src="{{asset($img->image)}}" class="h-100">
                                                </a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{url('stores/view/'.$data->id)}}" type="button" class="badge badge-xs badge-primary text-xs fw-600">
                                            View
                                        </a>
                                        <a href="{{url('stores/edit/'.$data->id)}}" type="button" class="ms-2 badge badge-xs badge-warning fw-600 text-xs">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>   
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

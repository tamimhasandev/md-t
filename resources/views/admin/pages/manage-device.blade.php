@extends('admin.layout')
@section('content') 
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl p-0">
        
        <nav id="orders-table-tab" class="orders-table-tab app-nav-tabs nav shadow-sm flex-column flex-sm-row mb-2">
            <a class="flex-sm-fill text-sm-center nav-link active" id="orders-all-tab" data-bs-toggle="tab" href="#orders-all" role="tab" aria-controls="orders-all" aria-selected="true">All Device</a>
            <a class="flex-sm-fill text-sm-center nav-link" id="orders-paid-tab" data-bs-toggle="tab" href="#orders-paid" role="tab" aria-controls="orders-paid" aria-selected="false">Most Viewd</a>
            <a class="flex-sm-fill text-sm-center nav-link" id="orders-pending-tab" data-bs-toggle="tab" href="#orders-pending" role="tab" aria-controls="orders-pending" aria-selected="false">Not Sure</a>
            <a class="flex-sm-fill text-sm-center nav-link" id="orders-cancelled-tab" data-bs-toggle="tab" href="#orders-cancelled" role="tab" aria-controls="orders-cancelled" aria-selected="false">Cancelled</a>
        </nav>
        <div class="tab-content" id="orders-table-tab-content">
            <div class="tab-pane fade active show" id="orders-all" role="tabpanel" aria-labelledby="orders-all-tab">
                <div class="app-card app-card-orders-table shadow-sm mb-5">
                    <div class="app-card-body">
                        <div class="table-responsive">
                            <table class="table app-table-hover mb-0 text-left">
                                <thead>
                                    <tr>
                                        <th class="cell">ID</th>
                                        <th class="cell">Device</th>
                                        <th class="cell">Image</th>
                                        <th class="cell">Views</th>
                                        <th class="cell">Date</th>
                                        <th class="cell">Status</th>
                                        <th class="cell">Price</th>
                                        <th class="cell">Edit/Delete</th>
                                        <th class="cell">Affiliate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $info)									
                                    <tr>
                                        <td class="cell">#{{$info->id}}</td>
                                        <td class="cell">{{$info->title}}</td>
                                        <td><img class="admin_img" src="{{ asset('uploads') }}/{{ $info->product_image }}" alt=""></td>
                                        <td class="cell">{{ number_format($info->Views) }}</td>
                                        <td class="cell"><span class="cell-data">{{Carbon\Carbon::parse($info->created_at)->format('d F y')}}</span><span class="note">{{Carbon\Carbon::parse($info->created_at)->format('g:i A')}}</span></td>
                                        <td class="cell"><?php if($info->cat_id==1){echo '<span class="badge bg-success">Available</span>';}elseif($info->cat_id==2){
                                            echo '<span class="badge bg-warning">Upcoming</span>';
                                        }else{
                                            echo '<span class="badge bg-danger">Not Sure</span>';
                                        } ?></td>
                                        <td class="cell">${{$info->USD}}</td>
                                        <td class="cell"><a style="color: #00a0dd; border: 1px solid #00a0dd;" class="btn-sm app-btn-secondary mr-1" href="device-edit/{{$info->id}}"><i class="fas fa-edit"></i></a>
                                        <a onclick="return confirm('Are You Sure?')" style="color: red;border: 1px solid;" class="btn-sm app-btn-secondary" href="/exe/device-delete/{{$info->id}}"><i class="fas fa-trash-alt"></i></a>
                                        <a style="border: 1px solid;" class="btn-sm app-btn-secondary" href="/exe/device-clone/{{$info->id}}"><i class="fas fa-clone"></i></a>
                                    </td>
                                    <td class="cell"><a style="border: 1px solid; color:tomato;display: inline-block;margin-left: 13px;font-size: 15px;" class="btn-sm app-btn-secondary mr-1" href="affiliate/{{$info->id}}"><i class="fa-solid fa-store"></i></a></td>
                                    </tr>
                                    @endforeach	
                                </tbody>
                            </table>
                        </div><!--//table-responsive-->
                       
                    </div><!--//app-card-body-->		
                </div><!--//app-card-->
                <nav class="app-pagination">
                    {{ $data->links() }}
                </nav><!--//app-pagination-->
                
            </div><!--//tab-pane-->
            
            <div class="tab-pane fade" id="orders-paid" role="tabpanel" aria-labelledby="orders-paid-tab">
                <div class="app-card app-card-orders-table mb-5">
                    <div class="app-card-body">
                        <div class="table-responsive">
                            
                            <table class="table mb-0 text-left">
                                <thead>
                                    <tr>
                                        <th class="cell">ID</th>
                                        <th class="cell">Device</th>
                                        <th class="cell">Image</th>
                                        <th class="cell">Views</th>
                                        <th class="cell">Date</th>
                                        <th class="cell">Status</th>
                                        <th class="cell">Price</th>
                                        <th class="cell">Affiliate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                     @foreach ($most_viewd as $view)
                                    <tr>
                                        <td class="cell">#{{$view->id}}</td>
                                        <td class="cell">{{$view->title}}</td>
                                        <td><img class="admin_img" src="{{ asset('uploads') }}/{{ $view->product_image }}" alt=""></td>
                                        <td class="cell">{{ number_format($view->Views) }}</td>
                                        <td class="cell"><span class="cell-data">{{Carbon\Carbon::parse($view->created_at)->format('d F y')}}</span><span class="note">{{Carbon\Carbon::parse($view->created_at)->format('g:i A')}}</span></td>
                                        <td class="cell"><?php if($view->cat_id==1){echo '<span class="badge bg-success">Available</span>';}elseif($view->cat_id==2){
                                            echo '<span class="badge bg-warning">Upcoming</span>';
                                        }else{
                                            echo '<span class="badge bg-danger">Not Sure</span>';
                                        } ?></td>
                                        <td class="cell">${{$view->USD}}</td>
                                        <td class="cell"><a style="border: 1px solid; color:tomato;display: inline-block;margin-left: 13px;font-size: 15px;" class="btn-sm app-btn-secondary mr-1" href="affiliate/{{$info->id}}"><i class="fa-solid fa-store"></i></a></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div><!--//table-responsive-->
                    </div><!--//app-card-body-->		
                </div><!--//app-card-->
                <nav class="app-pagination">
                    {{ $most_viewd->links() }}
                </nav><!--//app-pagination-->
            </div><!--//tab-pane-->
            
            <div class="tab-pane fade" id="orders-pending" role="tabpanel" aria-labelledby="orders-pending-tab">
                <div class="app-card app-card-orders-table mb-5">
                    <div class="app-card-body">
                        <div class="table-responsive">
                            <table class="table mb-0 text-left">
                                <thead>
                                    <tr>
                                        <th class="cell">Order</th>
                                        <th class="cell">Product</th>
                                        <th class="cell">Customer</th>
                                        <th class="cell">Date</th>
                                        <th class="cell">Status</th>
                                        <th class="cell">Total</th>
                                        <th class="cell"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cell">#15345</td>
                                        <td class="cell"><span class="truncate">Consectetur adipiscing elit</span></td>
                                        <td class="cell">Dylan Ambrose</td>
                                        <td class="cell"><span class="cell-data">16 Oct</span><span class="note">03:16 AM</span></td>
                                        <td class="cell"><span class="badge bg-warning">Pending</span></td>
                                        <td class="cell">$96.20</td>
                                        <td class="cell"><a class="btn-sm app-btn-secondary" href="#">View</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div><!--//table-responsive-->
                    </div><!--//app-card-body-->		
                </div><!--//app-card-->
            </div><!--//tab-pane-->
            <div class="tab-pane fade" id="orders-cancelled" role="tabpanel" aria-labelledby="orders-cancelled-tab">
                <div class="app-card app-card-orders-table mb-5">
                    <div class="app-card-body">
                        <div class="table-responsive">
                            <table class="table mb-0 text-left">
                                <thead>
                                    <tr>
                                        <th class="cell">Order</th>
                                        <th class="cell">Product</th>
                                        <th class="cell">Customer</th>
                                        <th class="cell">Date</th>
                                        <th class="cell">Status</th>
                                        <th class="cell">Total</th>
                                        <th class="cell"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <tr>
                                        <td class="cell">#15342</td>
                                        <td class="cell"><span class="truncate">Justo feugiat neque</span></td>
                                        <td class="cell">Reina Brooks</td>
                                        <td class="cell"><span class="cell-data">12 Oct</span><span class="note">04:23 PM</span></td>
                                        <td class="cell"><span class="badge bg-danger">Cancelled</span></td>
                                        <td class="cell">$59.00</td>
                                        <td class="cell"><a class="btn-sm app-btn-secondary" href="#">View</a></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div><!--//table-responsive-->
                    </div><!--//app-card-body-->		
                </div><!--//app-card-->
            </div><!--//tab-pane-->
        </div><!--//tab-content-->
    </div><!--//container-fluid-->
</div><!--//app-content-->
@endsection
@extends('admin.layout')
@section('content')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        
        <div class="row g-3 mb-4 align-items-center justify-content-between">
            <div class="col-auto">
                <h1 class="app-page-title mb-0">Brands</h1>
            </div>
            <div class="col-auto">
                 <div class="page-utilities">
                    <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
                        <div class="col-auto">    
                        </div><!--//col-->
                    </div><!--//row-->
                </div><!--//table-utilities-->
            </div><!--//col-auto-->
        </div><!--//row-->    
        <div class="tab-content" id="orders-table-tab-content">
            <div class="tab-pane fade active show" id="orders-all" role="tabpanel" aria-labelledby="orders-all-tab">
                <div class="app-card app-card-orders-table shadow-sm mb-5">
                    <div class="app-card-body">
                        <div class="table-responsive">
                            <table class="table app-table-hover mb-0 text-left">
                                <thead>
                                    <tr>
                                        <th class="cell"></th>
                                        <th class="cell">Name</th>
                                        <th class="cell">Description</th>
                                        <th class="cell">Update/Delete</th>
                                    </tr>
                                </thead>
                                <tbody>	
                                    @foreach ($data as $list)
                                    <tr>
                                        <td class="cell"></td>
                                        <td class="cell">{{$list->brand_name}}</td>
                                        <td class="cell"><span class="truncate">{{$list->brand_des}}</span></td>
                                        
                                        <td class="cell"><a style="color: green;border: 1px solid green;" class="btn-sm app-btn-secondary mr-1" href="add-brands/{{$list->id}}"><i class="fas fa-edit"></i><!-- <i class="fas fa-edit"></i> Font Awesome fontawesome.com --></a>
                                        <a onclick="return confirm('Are You Sure?')" href="brand/delete/{{$list->id}}" style="color: red; border: 1px solid red;" class="btn-sm app-btn-secondary" href="#"><i class="fas fa-trash-alt"></i><!-- <i class="fas fa-trash"></i> Font Awesome fontawesome.com --></a></td>
                                    </tr>
                                    @endforeach										
                                </tbody>
                            </table>
                        </div><!--//table-responsive-->
                    </div><!--//app-card-body-->		
                </div><!--//app-card-->
                <nav class="app-pagination">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav><!--//app-pagination-->   
            </div><!--//tab-pane-->
        </div><!--//tab-content-->
    </div><!--//container-fluid-->
</div><!--//app-content-->
@endsection
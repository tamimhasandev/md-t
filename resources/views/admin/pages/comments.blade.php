<style>
    body { padding-top:30px; }
.widget .panel-body { padding:0px; }
.widget .list-group { margin-bottom: 0; }
.widget .panel-title { display:inline }
.widget .label-info { float: right; }
.widget li.list-group-item:hover { background-color: rgb(255 171 27 / 10%); }
.widget .mic-info { color: #666666;font-size: 14px; }
.widget .action { margin-top:5px; }
.widget .comment-text { font-size: 16px; }
.widget .btn-block { border-top-left-radius:0px;border-top-right-radius:0px; }
</style>
@extends('admin.layout')
@section('content')
<div class="container">
    <div class="row">
        <div class="panel panel-default widget">
            <div class="panel-heading">
                <span class="glyphicon glyphicon-comment"></span>
                <h3 class="panel-title mt-3 d-block">Comments</h3>
            </div>
            <div class="panel-body">
                <ul class="list-group">
                    @foreach ($comments as $comment)
                    
                    <li class="list-group-item">
                        <div class="row">
                            <div style="display: flex;
                            justify-content: center;
                            align-items: center;" class="col-xs-2 col-md-1">
                                <i style="font-size: 45px;" class="fa fa-user"></i></div>
                            <div class="col-xs-10 col-md-11 action-warp">
                                <div>
                                    <a href="{{ url('/mobiles').'/'. $comment->device_slug }}">
                                        {{ $comment->device_title }}    </a>
                                    <div class="mic-info">
                                        By: <a href="#">{{ $comment->user_name }}</a> on {{ $comment->created_at->format('g:i A : d F y') }}
                                    </div>
                                </div>
                                <div class="comment-text mt-2">
                                   {{ $comment->user_comment }}
                                </div>
                                <div class="action">
                                    <button type="button" class="btn btn-success approve-comment btn-xs" title="Approved">
                                        <span class="glyphicon glyphicon-ok"><i class="fa-solid fa-check"></i></span>
                                        <input type="hidden" value="{{ $comment->id }}">
                                    </button>
                                    <button href="#myModal" type="button" class="btn btn-danger delete-comment btn-xs trigger-btn" title="Delete" data-toggle="modal">
                                        <span class="glyphicon glyphicon-trash"><i class="fa-sharp fa-solid fa-trash"></i></span>
                                        <input type="hidden" value="{{ $comment->id }}">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                    
                </ul>
                <div class="mt-3">{{ $comments->links() }}</div>
            </div>
        </div>
    </div>
</div>
<div class="text-center">
    <!-- Button HTML (to Trigger Modal) -->
   
  </div>
  
  <!-- Modal HTML -->
  <div id="myModal" class="modal fade">
    <div class="modal-dialog modal-confirm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Are you sure?</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div class="modal-body">
          <p>Do you really want to delete these records? This process cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cancel</button>
          <button id="deleteClick" type="button" class="btn btn-danger" data-dismiss="modal">Delete</button>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('script')
    <script>
        let DELETECOMMENT = "{{ route('comment.delete') }}";
        let UPADTECOMMENT = "{{ route('comment.update') }}";
    </script>
@endsection
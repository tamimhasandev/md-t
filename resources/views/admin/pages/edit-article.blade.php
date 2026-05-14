@extends('admin.layout')
@section('content')
@foreach ($article as $item)
<div class="container-xl">
    <h4 class="app-page-title mb-2 mt-1">Add Post</h4>
    @if (session('massage'))
    <div class="alert alert-primary p-2" role="alert">
        {{session('massage')}}
    </div>
    @endif
    <div class="">
       <form enctype="multipart/form-data" action="{{route('edit.push')}}" method="POST">
        @csrf
        <small>Category<span style="color: red;font-size:16px;">*</span></small>
        <select name="category" class="form-select form-select-sm mt-2" name="" id="" required>
            <option value="" disabled selected>Select Category</option>
            @foreach ($category as $ctg)
                    <option @if ($ctg->catName==$item->category)
                        {{ 'selected' }}
                    @endif value="{{$ctg->catName}}">{{$ctg->catName}}</option>
                @endforeach
        </select>
        <small>Title<span style="color: red;font-size:16px;">*</span></small>
        <input value="{{ $item->title }}" name="title" class="form-control" type="text" placeholder="Type here" required>
        <input name="id" type="hidden" value="{{ $item->id }}">
        <small style="display: block" class="mt-2">Featured Image<span style="color: red;font-size:16px;">*</span></small>
        <input name="image" class="hidden_image" type="hidden" value="{{ $item->image }}">
        <button id="Upload-thumb" type="button" class="btn btn-primary btn-upload-thumb-article mb-2" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i></button>
        <textarea id="editor" class="form-control "  name="description" cols="30" rows="10">{{ $item->description }}</textarea>
        <input style="color: white;" class="btn btn-success mt-2" type="submit" value="Update">
        @error('brand_name')
        <div class="alert alert-danger p-2">
            {{'Something Wrong'}}
        @enderror
    </div>
       </form>
    </div>
</div>
<div class="image-view">
    <img id="device_image" src="{{ asset('/uploads') }}/{{ $item->image }}">
  </div>
 {{-- Image Uploading Modal --}}
 <div class="modal fade modal-xl" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header p-2">
          <h5 class="modal-title" id="exampleModalLabel">Media Libary</h5>
          <span class="upload">Upload</span>
          <div style="margin-left: 775px;"><input class="form-control image-search" type="text" placeholder="Image Search"></div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body p-0">
            <form style="display: none;margin: 20px !important;" id="dropzone" class="dropzone m-0 p-0 border-0"  action="{{ route('img.dropzone') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="uploader-inline">
            <div class="uploader-inline-content">
              <div class="upload-ui">
                <h2 class="upload-instructions drop-instructions">Drop files to upload</h2>
                <p class="upload-instructions drop-instructions">or</p>
                <button type="button" class="gbup-btn" id="gb-uploader" style="position: relative; z-index: 1;">Select Files</button>
              </div>
              <div class="upload-inline-status"></div>
              <div class="post-upload-ui">
                <p class="max-upload-size">Maximum upload file size: 5 MB.</p>
              </div>
            </div>
          </div>
          </form>
          
         <div class="attachments-wrapper">
          <ul class="attachments ui-sortable ui-sortable-disabled overflow-hidden p-1">
            @foreach ($images as $img)
            <li data-path="{{ $img->path }}" data-full-path="{{ asset('uploads') }}/{{ $img->path }}"  class="attachment save-ready item-x">
              <div class="attachment-preview js--select-attachment type-image subtype-jpeg landscape">
                <div class="thumbnail">
                  <div class="centered">
                    <img src="{{ asset('uploads') }}/{{ $img->path }}" alt="">
                  </div>
                </div>
              </div>
            </li>
            @endforeach
          </ul>
         </div>
        </div>
        <div class="modal-footer p-1">
         <div class="clipboard">
          <input style="height: 2.4rem;cursor: text;" type="text" class="form-control clip-board" disabled id="copy-links">
         </div>
          <button style="height: 2.2rem" id="Insert" type="button" class="btn btn-primary mb-4" data-dismiss="modal">Insert</button>
          <button style="height: 2.2rem" id="Insert-all" type="button" class="btn btn-primary mb-4" data-dismiss="modal">Insert All</button>
        </div>
      </div>
    </div>
  </div>
  {{-- Image Uploading Modal --}}
  @endforeach
@endsection
@section('script')
<script type="text/javascript">

$("#dropzone").dropzone({ 
        url: "{{ route('img.dropzone') }}",
        maxFilesize: 3,
        acceptedFiles: ".jpeg,.jpg,.png,.webp",
        init: function() {
            this.on("success", function(file, response) {
               // var obj = jQuery.parseJSON(response)
               $('.attachments').html(response);
            });
        }
    });
</script>
<script>
  CKEDITOR.replace( 'editor' );
  </script>
@endsection
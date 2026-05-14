@extends('admin.layout')
@section('content')
<div class="app-content pt-3 p-md-3 p-lg-4">
  @if (session('massage'))
        <div class="alert alert-primary p-2" role="alert">
            {{session('massage')}}
            @endif
        </div>
    <div class="container-xl">   
    <div class="container">
        <div class="row clearfix">
            <div class="col-md-12 column">
              @foreach ($device as $item)
              <div class="device-info">
                <div class="device-image">
                  <img src="{{ asset('/uploads') }}/{{ $item->product_image }}" alt="">
                </div>
                <div class="d-title"><h1>{{ $item->title }}</h1></div>
              </div>
              @endforeach
                <table class="table table-bordered table-hover" id="tab_logic">
                    <thead class="table-head-aff">
                        <tr>
                            
                            <th class="text-center">Store Name</th>
                            <th class="text-center">icon</th>
                            <th class="text-center">Image</th>
                            <th class="text-center">Product Link</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Allowd Country</th>
                            <th class="text-center">Disallowd Country</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Save</th>
                            {{-- <th class="text-center">Remove</th>
                            <th class="text-center">Add</th> --}}
                        </tr>
                    </thead>
                    <tbody class="table-body">
                      <form action="{{ route('affiliate.store') }}" method="POST">
                        @csrf
                        <tr id='addr0'>
                            <td>
                            <input name="store_name" id="store-name" type="text"  placeholder='Store Name' class="form-control" required>
                            </td>
                            <td style="position: relative;">
                                <button data-toggle="modal" data-target="#exampleModal" class="form-control store-icon">+</button>
                                <input name="store_icon" id="icon" type="hidden" >
                                <input name="device_id" value="{{ $item->id }}" id="device_id" type="hidden">
                            </td>
                            <td class="image-icon-preview">
                              <div class="aff-store-icon">
                                <img class="store-icon-view" src="" alt="">
                              </div>
                            </td>
                            <td>
                            <input name="product_link" id="link" type="text" placeholder='Enter Link' class="form-control" required>
                            </td>
                            <td><input name="price" id="price" type="number" placeholder='Enter Price' class="form-control" required></td>
                            <td style="position: relative">
                                <select name="AllowdCountry[]" id="allow" class="select allow-country" multiple multiselect-search="true" multiselect-select-all="true" multiselect-hide-x = "true">
                                    @foreach ($country as $item)
                                    <option value="{{ $item->id }}">{{ $item->CountryName }}</option>
                                    @endforeach
                                  </select>
                            </td>
                            <td><select name="DisallowdCountry[]" id="disallow" class="select allow-country" multiple multiselect-search="true" multiselect-select-all="true" multiselect-hide-x = "true">
                                @foreach ($country as $item)
                                <option value="{{ $item->id }}">{{ $item->CountryName }}</option>
                                @endforeach
                              </select></td>
                              <td><label style="display:block !important" class="switch">
                                <input name="status" id="" type="checkbox" class="checkbox" checked>
                                <span class="slider round"></span>
                              </label></td>
                              <td><input id="save" class="btn btn-success" type="submit" value="Save"></td>
                        </tr>
                      </form>
                        @foreach ($affiliates as $device)
                      <div class="innerup-x">
                        <tr id='addr' class="parent-addr">
                          <td>
                          <input value="{{ $device->store_name }}" id="store-name-loaded" type="text"  placeholder='Enter Store Name' class="form-control" disabled>
                          </td>
                          <td style="position: relative;" class="meta">
                              <button class="form-control store-icon"></button>
                              <input value="{{ $device->store_icon }}" id="icon-loaded" type="hidden" name="">
                              <input value="{{ $device->id }}" id="aff-id-loaded" type="hidden" name="">
                              <input value="{{ $device->device_id }}" id="device-id-loaded" type="hidden" name="">
                          </td>
                          <td class="image-icon-preview">
                            <div class="aff-store-icon">
                              <img class="store-icon-view-loaded" src="{{ asset('uploads') }}/{{ $device->store_icon }}" alt="">
                            </div>
                          </td>
                          <td>
                          <input value="{{ $device->link }}" id="link" type="text" placeholder='Enter Link' class="form-control" disabled>
                          </td>
                          <td><input value="{{ $device->price }}" id="link" type="text" placeholder='Enter Price' class="form-control" disabled></td>
                          <td style="position: relative">
                            @php
                              $country_check_allowd = unserialize($device->AllowdCountry);
                              //$x = in_array("1",$country_check);
                              // var_dump($country_check);
                            @endphp
                              <select id="allow" class="select allow-country" multiple multiselect-search="true" multiselect-select-all="true" multiselect-hide-x = "true">
                                  @foreach ($country as $item)
                                  <option value="{{ $item->id }}"
                                    @if (!$country_check_allowd == NULL)
                                    @if (in_array($item->id,$country_check_allowd))
                                    {{ 'selected' }}
                                    @endif 
                                    @endif >
                                      {{ $item->CountryName }}</option>
                                  @endforeach
                                </select>
                          </td>
                          <td><select id="disallow" class="select allow-country" multiple multiselect-search="true" multiselect-select-all="true" multiselect-hide-x = "true">
                            @php
                                $country_check_disallowd = unserialize($device->DisallowdCountry);
                            @endphp
                              @foreach ($country as $item)
                              <option value="{{ $item->id }}"
                                @if (!$country_check_disallowd == NULL)
                                @if (in_array($item->id,$country_check_disallowd))
                                {{ 'selected' }}
                                @endif 
                                @endif >
                                  {{ $item->CountryName }}</option>
                              @endforeach
                            </select></td>
                            <td><label class="switch">
                              @if ($device->status == 'on')
                              <input id="" type="checkbox" class="checkbox" checked>
                              <span class="slider round"></span>
                            </label> 
                            @else
                            <input id="" type="checkbox" class="checkbox">
                              <span class="slider round"></span>
                            </label>
                              @endif
                              </td>
                            <td><input onclick="return confirm('Are You Sure?')" class="delete btn btn-danger" type="button" value="Delete"></td>
                      </tr>
                    </div>
                      @endforeach
                    </tbody>
                </table>
            </div>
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
              <button style="height: 2.2rem" id="Insert-icon" type="button" class="btn btn-primary mb-4" data-dismiss="modal">Insert</button>
            </div>
          </div>
        </div>
      </div>
      {{-- Image Uploading Modal --}}
    </div>
    </div>
</div>
@endsection
@section('script')
<script>
  const AFFILIATE = "{{ route('affiliate.store') }}";
</script>
<script>
    var style = document.createElement('style');
style.setAttribute("id","multiselect_dropdown_styles");
style.innerHTML = `
.multiselect-dropdown{
  display: inline-block;
  padding: 2px 5px 0px 5px;
  border-radius: 4px;
  border: solid 1px #ced4da;
  background-color: white;
  position: relative;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right .75rem center;
  background-size: 16px 12px;
}
.multiselect-dropdown span.optext, .multiselect-dropdown span.placeholder{
  margin-right:0.5em; 
  margin-bottom:2px;
  padding:1px 0; 
  border-radius: 4px; 
  display:inline-block;
}
.multiselect-dropdown span.optext{
  background-color:lightgray;
  padding:1px 0.75em; 
}
.multiselect-dropdown span.optext .optdel {
  float: right;
  margin: 0 -6px 1px 5px;
  font-size: 0.7em;
  margin-top: 2px;
  cursor: pointer;
  color: #666;
}
.multiselect-dropdown span.optext .optdel:hover { color: #c66;}
.multiselect-dropdown span.placeholder{
  color:#ced4da;
}
.multiselect-dropdown-list-wrapper{
  box-shadow: gray 0 3px 8px;
  z-index: 100;
  padding:2px;
  border-radius: 4px;
  border: solid 1px #ced4da;
  display: none;
  margin: -1px;
  position: absolute;
  top:0;
  left: 0;
  right: 0;
  background: white;
}
.multiselect-dropdown-list-wrapper .multiselect-dropdown-search{
  margin-bottom:5px;
}
.multiselect-dropdown-list{
  padding:2px;
  height: 15rem;
  overflow-y:auto;
  overflow-x: hidden;
}
.multiselect-dropdown-list::-webkit-scrollbar {
  width: 6px;
}
.multiselect-dropdown-list::-webkit-scrollbar-thumb {
  background-color: #bec4ca;
  border-radius:3px;
}

.multiselect-dropdown-list div{
  padding: 5px;
}
.multiselect-dropdown-list input{
  height: 1.15em;
  width: 1.15em;
  margin-right: 0.35em;  
}
.multiselect-dropdown-list div.checked{
}
.multiselect-dropdown-list div:hover{
  background-color: #ced4da;
}
.multiselect-dropdown span.maxselected {width:100%;}
.multiselect-dropdown-all-selector {border-bottom:solid 1px #999;}
`;
document.head.appendChild(style);

function MultiselectDropdown(options){
  var config={
    search:true,
    height:'15rem',
    placeholder:'select',
    txtSelected:'selected',
    txtAll:'All',
    txtRemove: 'Remove',
    txtSearch:'search',
    ...options
  };
  function newEl(tag,attrs){
    var e=document.createElement(tag);
    if(attrs!==undefined) Object.keys(attrs).forEach(k=>{
      if(k==='class') { Array.isArray(attrs[k]) ? attrs[k].forEach(o=>o!==''?e.classList.add(o):0) : (attrs[k]!==''?e.classList.add(attrs[k]):0)}
      else if(k==='style'){  
        Object.keys(attrs[k]).forEach(ks=>{
          e.style[ks]=attrs[k][ks];
        });
       }
      else if(k==='text'){attrs[k]===''?e.innerHTML='&nbsp;':e.innerText=attrs[k]}
      else e[k]=attrs[k];
    });
    return e;
  }

  
  document.querySelectorAll("select[multiple]").forEach((el,k)=>{
    
    var div=newEl('div',{class:'multiselect-dropdown',style:{width:config.style?.width??el.clientWidth+'px',padding:config.style?.padding??''}});
    el.style.display='none';
    el.parentNode.insertBefore(div,el.nextSibling);
    var listWrap=newEl('div',{class:'multiselect-dropdown-list-wrapper'});
    var list=newEl('div',{class:'multiselect-dropdown-list',style:{height:config.height}});
    var search=newEl('input',{class:['multiselect-dropdown-search'].concat([config.searchInput?.class??'form-control']),style:{width:'100%',display:el.attributes['multiselect-search']?.value==='true'?'block':'none'},placeholder:config.txtSearch});
    listWrap.appendChild(search);
    div.appendChild(listWrap);
    listWrap.appendChild(list);

    el.loadOptions=()=>{
      list.innerHTML='';
      
      if(el.attributes['multiselect-select-all']?.value=='true'){
        var op=newEl('div',{class:'multiselect-dropdown-all-selector'})
        var ic=newEl('input',{type:'checkbox'});
        op.appendChild(ic);
        op.appendChild(newEl('label',{text:config.txtAll}));
  
        op.addEventListener('click',()=>{
          op.classList.toggle('checked');
          op.querySelector("input").checked=!op.querySelector("input").checked;
          
          var ch=op.querySelector("input").checked;
          list.querySelectorAll(":scope > div:not(.multiselect-dropdown-all-selector)")
            .forEach(i=>{if(i.style.display!=='none'){i.querySelector("input").checked=ch; i.optEl.selected=ch}});
  
          el.dispatchEvent(new Event('change'));
        });
        ic.addEventListener('click',(ev)=>{
          ic.checked=!ic.checked;
        });
  
        list.appendChild(op);
      }

      Array.from(el.options).map(o=>{
        var op=newEl('div',{class:o.selected?'checked':'',optEl:o})
        var ic=newEl('input',{type:'checkbox',checked:o.selected});
        op.appendChild(ic);
        op.appendChild(newEl('label',{text:o.text}));

        op.addEventListener('click',()=>{
          op.classList.toggle('checked');
          op.querySelector("input").checked=!op.querySelector("input").checked;
          op.optEl.selected=!!!op.optEl.selected;
          el.dispatchEvent(new Event('change'));
        });
        ic.addEventListener('click',(ev)=>{
          ic.checked=!ic.checked;
        });
        o.listitemEl=op;
        list.appendChild(op);
      });
      div.listEl=listWrap;

      div.refresh=()=>{
        div.querySelectorAll('span.optext, span.placeholder').forEach(t=>div.removeChild(t));
        var sels=Array.from(el.selectedOptions);
        if(sels.length>(el.attributes['multiselect-max-items']?.value??5)){
          div.appendChild(newEl('span',{class:['optext','maxselected'],text:sels.length+' '+config.txtSelected}));          
        }
        else{
          sels.map(x=>{
            var c=newEl('span',{class:'optext',text:x.text, srcOption: x});
            if((el.attributes['multiselect-hide-x']?.value !== 'true'))
              c.appendChild(newEl('span',{class:'optdel',text:'🗙',title:config.txtRemove, onclick:(ev)=>{c.srcOption.listitemEl.dispatchEvent(new Event('click'));div.refresh();ev.stopPropagation();}}));

            div.appendChild(c);
          });
        }
        if(0==el.selectedOptions.length) div.appendChild(newEl('span',{class:'placeholder',text:el.attributes['placeholder']?.value??config.placeholder}));
      };
      div.refresh();
    }
    el.loadOptions();
    
    search.addEventListener('input',()=>{
      list.querySelectorAll(":scope div:not(.multiselect-dropdown-all-selector)").forEach(d=>{
        var txt=d.querySelector("label").innerText.toUpperCase();
        d.style.display=txt.includes(search.value.toUpperCase())?'block':'none';
      });
    });

    div.addEventListener('click',()=>{
      div.listEl.style.display='block';
      search.focus();
      search.select();
    });
    
    document.addEventListener('click', function(event) {
      if (!div.contains(event.target)) {
        listWrap.style.display='none';
        div.refresh();
      }
    });    
  });
}

window.addEventListener('load',()=>{
  MultiselectDropdown(window.MultiselectDropdownOptions);
});
</script>

@endsection
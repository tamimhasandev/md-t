@extends('admin.layout')
@section('content')
@include('admin.dom.simple-html-dom')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        <h1 class="app-page-title">Add Device</h1>
        <div class="">
            @if (session('massage'))
            <div class="alert alert-success" role="alert">
                {{session('massage')}}
              </div>
            @endif
            {{-- CURL Start --}}
            <form action="" method="GET">
                <input id="clink" name="clink" class="form-control mb-2" type="text" placeholder="URL">
                <button style="color: white" name="clinkdub" type="submit" class="btn btn-primary mb-3">Scan</button>
            </form>
            {{-- CURL End --}}
            <?php 
            if(isset($_GET['clinkdub'])){
                $x = $_GET['clink'];
                $html = file_get_html($x);

                $table = $html->find('table', 0);
                $title = $html->find('h1.detail1',0)->plaintext;
                $rowData = array();
               foreach($table->find('tr') as $row) {
                        // initialize array to store the cell data from each row
                        $flight = array();
                        foreach($row->find('td') as $cell) {
                            // push the cell's text to the array
                            $flight[] = $cell->plaintext;
                        }
                        $rowData[] = $flight;
                    }

                // Basic Info Start
                if(preg_replace('/\s+/', '', $rowData[2][0]) == "Model"){
                  $Model = $rowData[2][1];
                }else{
                 $Model = "-";
                }if(preg_replace('/\s+/', '', $rowData[3][0]) == "Status"){
                  $Status = $rowData[3][1];
                }else{
                  $Status = "-";
                }if(preg_replace('/\s+/', '', $rowData[4][0]) == "ReleaseDate"){
                  $ReleaseDate = $rowData[4][1];
                }else{
                  $ReleaseDate = "-";
                }
                // Basic Info End
                // BODY
                if(preg_replace('/\s+/', '', $rowData[6][0]) == "Dimensions"){
                  $Dimensions = $rowData[6][1];
                }else{
                  $Dimensions = "-";
                }if(preg_replace('/\s+/', '', $rowData[7][0]) == "Weight"){
                  $Weight = $rowData[7][1];
                }else{
                  $Weight = "-";
                }if(preg_replace('/\s+/', '', $rowData[8][0]) == "Colors"){
                  $Colors = $rowData[8][1];
                }else{
                  $Colors = "-";
                }if(preg_replace('/\s+/', '', $rowData[9][0]) == "BodyMaterial"){
                  $BodyMaterial = $rowData[9][1];
                }else{
                  $BodyMaterial = "-";
                }if(preg_replace('/\s+/', '', $rowData[10][0]) == "SIMs"){
                  $SIMs = $rowData[10][1];
                }else{
                  $SIMs = "-";
                }if(preg_replace('~[^\pL\d]+~u', '-', $rowData[11][0]) == "-Water-amp-Dust-"){
                  $WaterDust = $rowData[11][1];
                }else{
                $WaterDust = "-";
                
                }
                // BODY
                // Display
                if(preg_replace('/\s+/', '', $rowData[13][0]) == "Size"){
                  $Size = $rowData[13][1];
                }else{
                  $Size = "-";
                }if(preg_replace('/\s+/', '', $rowData[14][0]) == "Type"){
                  $dType = $rowData[14][1];
                }else{
                  $dType = "-";
                }if(preg_replace('/\s+/', '', $rowData[15][0]) == "Resolutions"){
                  $Resolutions = $rowData[15][1];
                }else{
                  $Resolutions = "-";
                }if(preg_replace('/\s+/', '', $rowData[16][0]) == "PPI"){
                  $PPI = $rowData[16][1];
                }else{
                  $PPI = "-";
                }if(preg_replace('/\s+/', '', $rowData[17][0]) == "Multitouch"){
                  $Multitouch = $rowData[17][1];
                }else{
                  $Multitouch = "-";
                }if(preg_replace('/\s+/', '', $rowData[18][0]) == "Protection"){
                  $Protection = $rowData[18][1];
                }else{
                  $Protection = "-";
                }
                // Display
                //NETWORKS
                if(preg_replace('/\s+/', '', $rowData[20][0]) == "2G"){
                  $towG = $rowData[20][1];
                }else{
                  $towG = "-";
                }if(preg_replace('/\s+/', '', $rowData[21][0]) == "3G"){
                  $threeG = $rowData[21][1];
                }else{
                  $threeG = "-";
                }if(preg_replace('/\s+/', '', $rowData[22][0]) == "4G"){
                  $fourG = $rowData[22][1];
                }else{
                  $fourG = "-";
                }if(preg_replace('/\s+/', '', $rowData[23][0]) == "5G"){
                  $fiveG = $rowData[23][1];
                }else{
                  $fiveG = "-";
                }if(preg_replace('/\s+/', '', $rowData[24][0]) == "Speed"){
                  $Speed = $rowData[24][1];
                }else{
                 $Speed = "-";
                }if(preg_replace('/\s+/', '', $rowData[25][0]) == "GPRS"){
                  $GPRS = $rowData[25][1];
                }else{
                  $GPRS = "-";
                }if(preg_replace('/\s+/', '', $rowData[26][0]) == "EDGE"){
                  $EDGE = $rowData[26][1];
                }else{
                  $EDGE = "-";
                }
                //NETWORKS
                //Camera
                if(str_contains($rowData[28][0], 'Rear')){
                  $back =$rowData[28][1];
                }else{
                  $back = "-";
                }if(preg_replace('/\s+/', '', $rowData[29][0]) == "Features"){
                  $Features = $rowData[29][1];
                }else{
                  $Features = "-";
                }if(preg_replace('/\s+/', '', $rowData[30][0]) == "Videos"){
                  $Videos = $rowData[30][1];
                }else{
                  $Videos = "-";
                }if(str_contains($rowData[31][0], 'Front')){
                  $Front = $rowData[31][1];
                }else{
                  $Front = "-";
                }
                //Camera
                //HARDWARE
                if(preg_replace('/\s+/', '', $rowData[33][0]) == "OS"){
                  $OS = $rowData[33][1];
                }else{
                  $OS = "-";
                }if(preg_replace('/\s+/', '', $rowData[34][0]) == "Chipset"){
                  $Chipset = $rowData[34][1];
                }else{
                  $Chipset = "-";
                }if(preg_replace('/\s+/', '', $rowData[35][0]) == "CPU"){
                  $CPU = $rowData[35][1];
                }else{
                  $CPU = "-";
                }if(preg_replace('/\s+/', '', $rowData[36][0]) == "GPU"){
                  $GPU = $rowData[36][1];
                }else{
                  $GPU = "-";
                }if(preg_replace('/\s+/', '', $rowData[37][0]) == "RAM"){
                  $RAM = $rowData[37][1];
                }else{
                  $RAM = "-";
                }if(preg_replace('/\s+/', '', $rowData[38][0]) == "Storage"){
                  $Storage = $rowData[38][1];
                }else{
                  $Storage = "-";
                }if(preg_replace('/\s+/', '', $rowData[39][0]) == "CardSlot"){
                  $CardSlot = $rowData[39][1];
                }else{
                  $CardSlot = "-";
                }
                //HARDWARE
                //BATTERY
                if(preg_replace('/\s+/', '', $rowData[41][0]) == "Type"){
                  $Type = $rowData[41][1];
                }else{
                  $Type = "-";
                }if(preg_replace('/\s+/', '', $rowData[42][0]) == "Capacity"){
                  $Capacity = $rowData[42][1];
                }else{
                  $Capacity = "-";
                }if(str_contains($rowData[43][0], 'Removable')){
                  $Removable = $rowData[43][1];
                }else{
                  $Removable = "-";
                }if(preg_replace('/\s+/', '', $rowData[44][0]) == "TalkTime"){
                  $TalkTime = $rowData[44][1];
                }else{
                  $TalkTime = "-";
                }if(preg_replace('/\s+/', '', $rowData[45][0]) == "StandBy"){
                  $StandBy = $rowData[45][1];
                }else{
                  $StandBy = "-";
                }if(preg_replace('/\s+/', '', $rowData[46][0]) == "FastCharging"){
                  $Charging = $rowData[46][1];
                }else{
                 $Charging = "-";
                }
                //COMMONS
                if(preg_replace('/\s+/', '', $rowData[49][0]) == "Sound"){
                  $Sound = $rowData[49][1];
                }else{
                 $Sound = "-";
                }if(preg_replace('/\s+/', '', $rowData[50][0]) == "Sensors"){
                  $Sensors = $rowData[50][1];
                }else{
                 $Sensors = "-";
                }if(preg_replace('/\s+/', '', $rowData[51][0]) == "Bluetooth"){
                  $Bluetooth = $rowData[51][1];
                }else{
                 $Bluetooth = "-";
                }if(preg_replace('/\s+/', '', $rowData[52][0]) == "GPS"){
                  $GPS = $rowData[52][1];
                }else{
                 $GPS = "-";
                }if(preg_replace('/\s+/', '', $rowData[53][0]) == "USB"){
                  $USB = $rowData[53][1];
                }else{
                 $USB = "-";
                }if(preg_replace('/\s+/', '', $rowData[54][0]) == "WiFi"){
                  $WiFi = $rowData[54][1];
                }else{
                 $WiFi = "-";
                }
            }
            ?>
           <form action="{{route('device.pub')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input value="<?php if(isset($title)){
              echo $title;
          } ;?>" id="title" name="title" class="form-control" type="text" placeholder="Title" required>
            {{-- <input name="slug" class="form-control  mt-2" type="text" placeholder="Slug"> --}}
            <select name="brand_id" class="form-select form-select-sm mt-2 form-control" name="" id="" required>
                <option value="" disabled selected>Select Brands</option>
                @foreach ($brands as $item)
                    <option value="{{$item->id}}">{{$item->brand_name}}</option>
                @endforeach
            </select>
            <select name="cat_id" class="form-select form-select-sm mt-2 form-control" name="" id="" required>
                <option value="" disabled selected>Select Category</option>
                @foreach ($category as $ctg)
                    <option value="{{$ctg->id}}">{{$ctg->name}}</option>
                @endforeach
            </select>
            
            <div>
              <h6 class="mt-2">MAIN THUMBNAIL</h6>
              <button id="Upload" type="button" class="btn btn-primary btn-upload-thumb" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i></button>
              <h6 class="mt-2">DEVICE MORE IMAGES</h6>
              <button id="UploadAll" type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i></button>
            </div>
            <input class="hidden_image" type="hidden" name="image" required>
            <input class="hidden_image_all" type="hidden" name="all_image">
            <div class="image-view">
              <img id="device_image" src="">
            </div>
            <div class="all-image mt-2"></div>
            <small>Device Color</small>
            <div><input value="#43a9ee" style="width: 90px;height: 90px;border: none;" name="bg_color" class="form" type="color"></div>
            <h4 class="mt-2">GENERAL</h4>
            <small>Device Type</small>
            <input value="Smartphone" name="DeviceType" class="form-control" type="text" placeholder="Device Type">
            <small>Device Model</small>
            <input name="DeviceModel" class="form-control" value="<?php if(isset($Model)){
                echo $Model;
            } ;?>" type="text" placeholder="Device Model">
            <small>Availability</small>
            <input name="Availability" class="form-control" value="<?php if(isset($Status)){
                echo $Status;
            } ;?>" type="text" placeholder="Availability">
            <small>Released</small>
            <input name="Released" class="form-control" value="<?php if(isset($ReleaseDate)){
                echo $ReleaseDate;
            } ;?>" type="text"  placeholder="Released">
            <h4 class="mt-2">DESIGN</h4>
            <small>Dimensions</small>
            <input name="Dimensions" class="form-control" value="<?php if(isset($Dimensions)){
                echo $Dimensions;
            } ;?>" type="text" placeholder="Dimensions">
            <small>Weight</small>
            <input name="Weight" class="form-control" value="<?php if(isset($Weight)){
                echo $Weight;
            } ;?>" type="text" placeholder="Weight">
            <small>Colors</small>
            <input name="Colors" class="form-control" value="<?php if(isset($Colors)){
                echo $Colors;
            } ;?>" type="text" placeholder="Colors">
            <small>Body Material</small>
            <input name="BodyMaterial" class="form-control" value="<?php if(isset($BodyMaterial)){
                echo $BodyMaterial;
            } ;?>" type="text" placeholder="Body Material">
            <span>SIMs</span>
            <input name="SIMs" class="form-control" value="<?php if(isset($SIMs)){
                echo $SIMs;
            } ;?>" type="text" placeholder="SIMs">
            <small>Water & Dust</small>
            <input name="WaterDust" class="form-control" value="<?php if(isset($WaterDust)){
                echo $WaterDust;
            } ;?>" type="text" placeholder="Water & Dust">
            <h4 class="mt-2">DISPLAY</h4>
            <small>Size</small>
            <input name="Size" class="form-control" value="<?php if(isset($Size)){
                echo $Size;
            } ;?>" type="text" placeholder="Size">
            <small>Display Type</small>
            <input name="DisplayType" class="form-control" value="<?php if(isset($dType)){
                echo $dType;
            } ;?>" type="text" placeholder="Display Type">
            <small>Resolution</small>
            <input name="Resolution" class="form-control" value="<?php if(isset($Resolutions)){
                echo $Resolutions;
            } ;?>" type="text" placeholder="Resolution">
            <small>Pixel Density</small>
            <input name="PixelDensity" class="form-control" value="<?php if(isset($PPI)){
                echo $PPI;
            } ;?>"  type="text" placeholder="Pixel Density">
            <small>Multitouch</small>
            <input name="Multitouch" class="form-control" value="<?php if(isset($Multitouch)){
                echo $Multitouch;
            } ;?>"  type="text" placeholder="Multitouch">
            <small>Display Protection</small>
            <input name="DisplayProtection" class="form-control" value="<?php if(isset($Protection)){
                echo $Protection;
            } ;?>" type="text" placeholder="Display Protection">
            <h4 class="mt-2">NETWORK</h4>
            <small>2G Network</small>
            <input name="2GNetwork" class="form-control" value="<?php if(isset($towG)){
                echo $towG;
            } ;?>" type="text" placeholder="2G Network">
            <small>3G Network</small>
            <input name="3GNetwork" class="form-control" value="<?php if(isset($threeG)){
                echo $threeG;
            } ;?>" type="text" placeholder="3G Network">
            <small>4G Network</small>
            <input name="4GNetwork" class="form-control" value="<?php if(isset($fourG)){
                echo $fourG;
            } ;?>"  type="text" placeholder="4G Network">
            <small>5G Network</small>
            <input name="5GNetwork" class="form-control" value="<?php if(isset($fiveG)){
                echo $fiveG;
            } ;?>"  type="text" placeholder="5G Network">
            <small>Speed</small>
            <input name="Speed" class="form-control" value="<?php if(isset($Speed)){
                echo $Speed;
            } ;?>" type="text" placeholder="Speed">
            <small>GPRS</small>
            <input name="GPRS" class="form-control" value="<?php if(isset($GPRS)){
                echo $GPRS;
            } ;?>" type="text" placeholder="GPRS">
            <small>EDGE</small>
            <input name="EDGE" class="form-control" value="<?php if(isset($EDGE)){
                echo $EDGE;
            } ;?>" type="text" placeholder="EDGE">
            <h4 class="mt-2">CAMERA</h4>
            <small>Back Camera</small>
            <input name="BackCamera" class="form-control" value="<?php if(isset($back)){
                echo $back;
            } ;?>" type="text" placeholder="Back Camera">
            <small>Features</small>
            <input name="Features" class="form-control" value="<?php if(isset($Features)){
                echo $Features;
            } ;?>" type="text" placeholder="Features">
            <small>Video</small>
            <input name="Video" class="form-control" value="<?php if(isset($Videos)){
                echo $Videos;
            } ;?>" type="text" placeholder="Video">
            <small>Front</small>
            <input name="Front" class="form-control" value="<?php if(isset($Front)){
                echo $Front;
            } ;?>" type="text" placeholder="Front">
            <h4 class="mt-2">PERFORMANCE</h4>
            <small>Operating System</small>
            <input name="OperatingSystem" class="form-control" value="<?php if(isset($OS)){
                echo $OS;
            } ;?>" type="text" placeholder="Operating System">
            <small>Chipset</small>
            <input name="Chipset" class="form-control" value="<?php if(isset($Chipset)){
                echo $Chipset;
            } ;?>" type="text" placeholder="Chipset">
            <small>CPU</small>
            <input name="CPU" class="form-control" value="<?php if(isset($CPU)){
                echo $CPU;
            } ;?>" type="text" placeholder="CPU">
            <small>GPU</small>
            <input name="GPU" class="form-control" value="<?php if(isset($GPU)){
                echo $GPU;
            } ;?>" type="text" placeholder="GPU">
            <small>RAM</small>
            <input name="RAM" class="form-control" value="<?php if(isset($RAM)){
                echo $RAM;
            } ;?>" type="text" placeholder="RAM">
            <small>Storage</small>
            <input name="Storage" class="form-control" value="<?php if(isset($Storage)){
                echo $Storage;
            } ;?>" type="text" placeholder="Storage">
            <small>Card Slot</small>
            <input name="CardSlot" class="form-control" value="<?php if(isset($CardSlot)){
                echo $CardSlot;
            } ;?>" type="text" placeholder="Card Slot">
            <h4 class="mt-2">BATTERY</h4>
            <small>Battery Type</small>
            <input name="BatteryType" class="form-control" value="<?php if(isset($Type)){
                echo $Type;
            } ;?>" type="text" placeholder="Battery Type">
            <small>Capacity</small>
            <input name="Capacity" class="form-control" value="<?php if(isset($Capacity)){
                echo $Capacity;
            } ;?>" type="text" placeholder="Capacity">
            <small>Placement</small>
            <input name="Placement" class="form-control" value="<?php if(isset($Removable)){
                echo $Removable;
            } ;?>" type="text" placeholder="Placement">
            <small>Talk Time</small>
            <input name="TalkTime" class="form-control" value="<?php if(isset($TalkTime)){
                echo $TalkTime;
            } ;?>" type="text" placeholder="Talk Time">
            <small>tand By</small>
            <input name="StandBy" class="form-control" value="<?php if(isset($StandBy)){
                echo $StandBy;
            } ;?>" type="text" placeholder="Stand By">
            <small>Fast Charging</small>
            <input name="FastCharging" class="form-control" value="<?php if(isset($Charging)){
                echo $Charging;
            } ;?>" type="text" placeholder="Fast Charging">
            <small>Wireless Charging</small>
            <input name="WirelessCharging" class="form-control" type="text" placeholder="Wireless Charging">
            <h4 class="mt-2">COMMONS</h4>
            <span>Sound</span>
            <input name="Sound" value="<?php if(isset($Sound)){
                echo $Sound;
            } ;?>" class="form-control" type="text" placeholder="Sound">
            <span>Sensors</span>
            <input value="<?php if(isset($Sensors)){
                echo $Sensors;
            } ;?>" name="Sensors" class="form-control" type="text" placeholder="Sensors">
            <span>Bluetooth</span>
            <input value="<?php if(isset($Bluetooth)){
                echo $Bluetooth;
            } ;?>" name="Bluetooth" class="form-control" type="text" placeholder="Bluetooth">
            <span>GPS</span>
            <input value="<?php if(isset($GPS)){
                echo $GPS;
            } ;?>" name="GPS" class="form-control" type="text" placeholder="GPS">
            <span>USB</span>
            <input value="<?php if(isset($USB)){
                echo $USB;
            } ;?>" name="USB" class="form-control" type="text" placeholder="USB">
            <span>Wi Fi</span>
            <input value="<?php if(isset($WiFi)){
                echo $WiFi;
            } ;?>" name="WiFi" class="form-control" type="text" placeholder="Wi Fi">
            <span>NFC</span>
            <input value="<?php if(isset($NFC)){
                echo $NFC;
            } ;?>" name="NFC" class="form-control" type="text" placeholder="NFC">
            <h4 class="mt-2">PRICE</h4>
            <input name="USD" class="form-control  mt-2 mb-2" type="number" placeholder="USD">
            <textarea class="form-control " name="description" id="editor"></textarea>
            <button id="submit" style="color: white" type="submit" class="btn btn-success mt-2">PUBLISH</button>
           </form>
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
        </div>
    </div>
</div>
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
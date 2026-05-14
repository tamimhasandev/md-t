@extends('admin.layout')
@section('content')
@include('admin.dom.simple-html-dom')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        {{-- CURL CHECK --}}
        <form action="" method="GET">
            <input id="clink" name="clink" class="form-control mb-2" type="text" placeholder="URL">
            <button style="color: white"name="clinkdub" type="submit" class="btn btn-primary mb-3">Check</button>
        </form>
        {{-- CURL CHECK --}}
        <?php 
            if(isset($_GET['clinkdub'])){
                $html = file_get_html($_GET['clink']);
                
                $table = $html->find('table', 0);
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
            {{-- CURL PHP END --}}
        <h1 class="app-page-title">Edit Product</h1>
        <div class="">
            @if (session('massage'))
            <div class="alert alert-success" role="alert">
                {{session('massage')}}
              </div>
            @endif
           <form action="{{route('edit.pub')}}" method="POST" enctype="multipart/form-data">
            @csrf
            @foreach ($device as $products)
            <div class="pb-2"><b>{{$products->slug}}</b></div>
            <input name="id" type="hidden" value="{{$products->id}}">
            <input value="{{$products->title}}" id="title" name="title" class="form-control" type="text" placeholder="Title" required>
            {{-- <input name="slug" class="form-control  mt-2" type="text" placeholder="Slug"> --}}
            <select name="brand_id" class="form-select form-select-sm mt-2" name="" id="">
                <option value="" disabled selected>Select Brands</option>
                @foreach ($brands as $item)
                    <option @if ($item->id==$products->brand_id)
                        {{ 'selected' }}
                    @endif value="{{$item->id}}">{{$item->brand_name}}</option>
                @endforeach
            </select>
            <select name="cat_id" class="form-select form-select-sm mt-2" name="" id="">
                <option value="" disabled selected>Select Category</option>
                @foreach ($category as $ctg)
                    <option @if ($ctg->id==$products->cat_id)
                        {{ 'selected' }}
                    @endif value="{{$ctg->id}}">{{$ctg->name}}</option>
                @endforeach
            </select>
            <div>
              <h6 class="mt-2">MAIN THUMBNAIL</h6>
              <button id="Upload" type="button" class="btn btn-primary btn-upload-thumb" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i></button>
              <h6 class="mt-2">DEVICE MORE IMAGES</h6>
              <button id="UploadAll" type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i></button>
            </div>
            <input value="{{$products->product_image}}" class="hidden_image" type="hidden" name="image">
            <input value="{{$products->product_all_image}}" class="hidden_image_all" type="hidden" name="all_image">
            <div class="image-view">
              <img id="device_image" src="{{ asset('uploads')}}/{{$products->product_image}}">
            </div>
            <div class="all-image mt-2">
              @php
                    $images_all = explode('|',$products->product_all_image);
                    echo "<img>" 
              @endphp
              @foreach ($images_all as $item)
                  <img src="{{ asset('uploads')}}/{{$item}}" >
              @endforeach
            </div>
            <small>Device Color</small>
            <div><input value="@php
              if($products->Color == NULL){
                echo "#43a9ee";
              }else{
               echo $products->Color;
              }
            @endphp" style="width: 90px;height: 90px;border: none;" name="bg_color" class="form" type="color"></div>
            <h4 class="mt-2">GENERAL</h4>
            <small>Device Type</small>
            <input name="DeviceType" class="form-control  mb-1" type="text" placeholder="Device Type" value="{{$products->DeviceType}}">
            <small>Device Model</small>
            <input name="DeviceModel" class="form-control  mb-1" type="text" placeholder="Device Model" value="<?php if(isset($Model)){
                echo $Model;
                }else{
                  echo $products->DeviceModel;
                }?>">
            <small>Availability</small>
            <input value="<?php if(isset($Status)){
                echo $Status;
                }else{
                  echo $products->Availability;
                }?>" name="Availability" class="form-control  mb-1" type="text" placeholder="Availability">
            <small>Released</small>
            <input value="<?php if(isset($ReleaseDate)){
                echo $ReleaseDate;
                }else{
                  echo $products->Released;
                }?>" name="Released" class="form-control  mb-1" type="text" placeholder="Released">
            <h4 class="mt-2">DESIGN</h4>
            <small>Dimensions</small>
            <input value="<?php if(isset($Dimensions)){
                echo $Dimensions;
                }else{
                  echo $products->Dimensions;
                }?>" name="Dimensions" class="form-control  mb-1" type="text" placeholder="Dimensions">
            <small>Weight</small>
            <input value="<?php if(isset($Weight)){
                echo $Weight;
                }else{
                  echo $products->Weight;
                }?>" name="Weight" class="form-control  mb-1" type="text" placeholder="Weight">
            <small>Colors</small>
            <input value="<?php if(isset($Colors)){
                echo $Colors;
                }else{
                  echo $products->Colors;
                }?>" name="Colors" class="form-control  mb-1" type="text" placeholder="Colors">
            <small>Body Material</small>
            <input value="<?php if(isset($BodyMaterial)){
                echo $BodyMaterial;
                }else{
                  echo $products->BodyMaterial;
                }?>" name="BodyMaterial" class="form-control  mb-1" type="text" placeholder="Body Material">
            <small>SIMs</small>
            <input value="<?php if(isset($SIMs)){
                echo $SIMs;
                }else{
                  echo $products->SIMs;
                }?>"  name="SIMs" class="form-control  mb-1" type="text" placeholder="SIMs">
            <small>Water & Dust</small>
            <input value="<?php if(isset($WaterDust)){
                echo $WaterDust;
                }else{
                  echo $products->WaterDust;
                }?>" name="WaterDust" class="form-control  mb-1" type="text" placeholder="Water & Dust">
            <h4 class="mt-2">DISPLAY</h4>
            <small>Size</small>
            <input value="<?php if(isset($Size)){
                echo $Size;
                }else{
                  echo $products->Size;
                }?>" name="Size" class="form-control  mb-1" type="text" placeholder="Size">
            <small>Display Type</small>
            <input value="<?php if(isset($dType)){
                echo $dType;
                }else{
                  echo $products->DisplayType;
                }?>" name="DisplayType" class="form-control  mb-1" type="text" placeholder="Display Type">
            <small>Resolution</small>
            <input value="<?php if(isset($Resolutions)){
                echo $Resolutions;
                }else{
                  echo $products->Resolution;
                }?>" name="Resolution" class="form-control  mb-1" type="text" placeholder="Resolution">
            <small>Pixel Density</small>
            <input value="<?php if(isset($PPI)){
                echo $PPI;
                }else{
                  echo $products->PixelDensity;
                }?>"  name="PixelDensity" class="form-control  mb-1" type="text" placeholder="Pixel Density">
            <small>Multitouch</small>
            <input value="<?php if(isset($Multitouch)){
                echo $Multitouch;
                }else{
                  echo $products->Multitouch;
                }?>" name="Multitouch" class="form-control  mb-1" type="text" placeholder="Multitouch">
            <small>Display Protection</small>
            <input value="<?php if(isset($Protection)){
                echo $Protection;
                }else{
                  echo $products->DisplayProtection;
                }?>"  name="DisplayProtection" class="form-control  mb-1" type="text" placeholder="Display Protection">
            <h4 class="mt-2">NETWORK</h4>
            <small>2G Network</small>
            <input value="<?php if(isset($towG)){
                echo $towG;
                }else{
                  echo $products->towGNetwork;
                }?>" name="2GNetwork" class="form-control  mb-1" type="text" placeholder="2G Network">
            <small>3G Network</small>
            <input value="<?php if(isset($threeG)){
                echo $threeG;
                }else{
                  echo $products->threeGNetwork;
                }?>" name="3GNetwork" class="form-control  mb-1" type="text" placeholder="3G Network">
            <small>4G Network</small>
            <input value="<?php if(isset($fourG)){
                echo $fourG;
                }else{
                  echo $products->fourGNetwork;
                }?>"  name="4GNetwork" class="form-control  mb-1" type="text" placeholder="4G Network">
            <small>5G Network</small>
            <input value="<?php if(isset($fiveG)){
                echo $fiveG;
                }else{
                  echo $products->fiveNetwork;
                }?>" name="5GNetwork" class="form-control  mb-1" type="text" placeholder="5G Network">
            <small>Speed</small>
            <input value="<?php if(isset($Speed)){
                echo $Speed;
                }else{
                  echo $products->Speed;
                }?>"  name="Speed" class="form-control  mb-1" type="text" placeholder="Speed">
            <small>GPRS</small>
            <input value="<?php if(isset($GPRS)){
                echo $GPRS;
                }else{
                  echo $products->GPRS;
                }?>" name="GPRS" class="form-control  mb-1" type="text" placeholder="GPRS">
            <small>EDGE</small>
            <input value="<?php if(isset($EDGE)){
                echo $EDGE;
                }else{
                  echo $products->EDGE;
                }?>" name="EDGE" class="form-control  mb-1" type="text" placeholder="EDGE">
            <h4 class="mt-2">CAMERA</h4>
            <small>Back Camera</small>
            <input value="<?php if(isset($back)){
                echo $back;
                }else{
                  echo $products->BackCamera;
                }?>" name="BackCamera" class="form-control  mb-1" type="text" placeholder="Back Camera">
            <small>Features</small>
            <input value="<?php if(isset($Features)){
                echo $Features;
                }else{
                  echo $products->Features;
                }?>" name="Features" class="form-control  mb-1" type="text" placeholder="Features">
            <small>Video</small>
            <input value="<?php if(isset($Videos)){
                echo $Videos;
                }else{
                  echo $products->Video;
                }?>" name="Video" class="form-control  mb-1" type="text" placeholder="Video">
            <small>Front</small>
            <input value="<?php if(isset($Front)){
                echo $Front;
                }else{
                  echo $products->Front;
                }?>" name="Front" class="form-control  mb-1" type="text" placeholder="Front">
            <h4 class="mt-2">PERFORMANCE</h4>
            <small>Operating System</small>
            <input value="<?php if(isset($OS)){
                echo $OS;
                }else{
                  echo $products->OperatingSystem;
                }?>" name="OperatingSystem" class="form-control  mb-1" type="text" placeholder="Operating System">
            <small>Chipset</small>
            <input value="<?php if(isset($Chipset)){
                echo $Chipset;
                }else{
                  echo $products->Chipset;
                }?>" name="Chipset" class="form-control  mb-1" type="text" placeholder="Chipset">
            <small>CPU</small>
            <input value="<?php if(isset($CPU)){
                echo $CPU;
                }else{
                  echo $products->CPU;
                }?>" name="CPU" class="form-control  mb-1" type="text" placeholder="CPU">
            <small>GPU</small>
            <input value="<?php if(isset($GPU)){
                echo $GPU;
                }else{
                  echo $products->GPU;
                }?>" name="GPU" class="form-control  mb-1" type="text" placeholder="GPU">
            <small>RAM</small>
            <input value="<?php if(isset($RAM)){
                echo $RAM;
                }else{
                  echo $products->RAM;
                }?>" name="RAM" class="form-control  mb-1" type="text" placeholder="RAM">
            <small>Storage</small>
            <input value="<?php if(isset($Storage)){
                echo $Storage;
                }else{
                  echo $products->Storage;
                }?>" name="Storage" class="form-control  mb-1" type="text" placeholder="Storage">
            <small>Card Slot</small>
            <input value="<?php if(isset($CardSlot)){
                echo $CardSlot;
                }else{
                  echo $products->CardSlot;
                }?>" name="CardSlot" class="form-control  mb-1" type="text" placeholder="Card Slot">
            <h4 class="mt-2">BATTERY</h4>
            <small>Battery Type</small>
            <input value="<?php if(isset($Type)){
                echo $Type;
                }else{
                  echo $products->BatteryType;
                }?>" name="BatteryType" class="form-control  mb-1" type="text" placeholder="Battery Type">
            <small>Capacity</small>
            <input value="<?php if(isset($Capacity)){
                echo $Capacity;
                }else{
                  echo $products->Capacity;
                }?>" name="Capacity" class="form-control  mb-1" type="text" placeholder="Capacity">
            <small>Placement</small>
            <input value="<?php if(isset($Removable)){
                echo $Removable;
                }else{
                  echo $products->Placement;
                }?>" name="Placement" class="form-control  mb-1" type="text" placeholder="Placement">
            <small>Talk Time</small>
            <input value="<?php if(isset($TalkTime)){
                echo $TalkTime;
                }else{
                  echo $products->TalkTime;
                }?>" name="TalkTime" class="form-control  mb-1" type="text" placeholder="Talk Time">
            <small>Stand By</small>
            <input value="<?php if(isset($StandBy)){
                echo $StandBy;
                }else{
                  echo $products->StandBy;
                }?>" name="StandBy" class="form-control  mb-1" type="text" placeholder="Stand By">
            <small>Fast Charging</small>
            <input value="<?php if(isset($Charging)){
                echo $Charging;
                }else{
                  echo $products->FastCharging;
                }?>" name="FastCharging" class="form-control  mb-1" type="text" placeholder="Fast Charging">
            <small>Wireless Charging</small>
            <input value="{{$products->WirelessCharging}}"  name="WirelessCharging" class="form-control  mb-1" type="text" placeholder="Wireless Charging">
            <h4 class="mt-2">COMMONS</h4>
            <small>Sound</small>
            <input value="<?php if(isset($Sound)){
                echo $Sound;
            }else {
               echo $products->Sound; 
            } ;?>" name="Sound" class="form-control  mb-1" type="text" placeholder="Sound">
            <small>Sensors</small>
            <input value="<?php if(isset($Sensors)){
                echo $Sensors;
            }else {
                echo $products->Sensors;
            } ;?>" name="Sensors" class="form-control  mb-1" type="text" placeholder="Sensors">
            <small>Bluetooth</small>
            <input value="<?php if(isset($Bluetooth)){
                echo $Bluetooth;
            }else {
               echo $products->Bluetooth;
            } ;?>" name="Bluetooth" class="form-control  mb-1" type="text" placeholder="Bluetooth">
            <small>GPS</small>
            <input value="<?php if(isset($GPS)){
                echo $GPS;
            }else {
               echo $products->GPS; 
            } ;?>" value="{{}}" name="GPS" class="form-control  mb-1" type="text" placeholder="GPS">
            <small>USB</small>
            <input value="<?php if(isset($USB)){
                echo $USB;
            }else {
                echo $products->USB;
            } ;?>" name="USB" class="form-control  mb-1" type="text" placeholder="USB">
            <small>Wi Fi</small>
            <input value="<?php if(isset($WiFi)){
                echo $WiFi;
            }else {
                echo $products->WiFi;
            } ;?>" name="WiFi" class="form-control  mb-1" type="text" placeholder="Wi Fi">
            <small>NFC</small>
            <input value="<?php if(isset($NFC)){
                echo $NFC;
            }else {
               echo $products->NFC;
            } ;?>" name="NFC" class="form-control  mb-1" type="text" placeholder="NFC">
            <h4 class="mt-2">PRICE</h4>
            <small>USD</small>
            <input value="{{$products->USD}}" name="USD" class="form-control  mb-1" type="number" placeholder="USD">
            
            <textarea class="form-control " name="description" id="editor">{{$products->description}}</textarea>
            <button style="color: white" type="submit" class="btn btn-success mt-2">UPDATE</button>
            @endforeach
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
<script>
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
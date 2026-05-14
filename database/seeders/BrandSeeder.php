<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $old_product = DB::connection('mysql2')->table('products')->where('brand_id',6)->get();

foreach ($old_product as $product) {
     DB::connection('mysql')->table('devices-off')->insert([
         'id'     => $product->id,
         'title'     => $product->title,
         'slug'    => $product->slug,
         'brand_id'    => 20,
         'brand_name'    => 'htc',
         'cat_id'    => $product->cat_id,
         'product_image'    => $product->product_image,
         'DeviceType'    => $product->DeviceType,
         'DeviceModel'    => $product->DeviceModel,
         'Availability'    => $product->Availability,
         'Released'    => $product->Released,
         'Dimensions'    => $product->Dimensions,
         'Weight'    => $product->Weight,
         'Colors'    => $product->Colors,
         'BodyMaterial'    => $product->BodyMaterial,
         'SIMs'    => $product->SIMs,
         'WaterDust'    => $product->WaterDust,
         'Size'    => $product->Size,
         'DisplayType'    => $product->DisplayType,
         'Resolution'    => $product->Resolution,
         'PixelDensity'    => $product->PixelDensity,
         'Multitouch'    => $product->Multitouch,
         'DisplayProtection'    => $product->DisplayProtection,
         'towGNetwork'    => $product->towGNetwork,
         'threeGNetwork'    => $product->threeGNetwork,
         'fourGNetwork'    => $product->fourGNetwork,
         'fiveNetwork'    => $product->fiveNetwork,
         'Speed'    => $product->Speed,
         'GPRS'    => $product->GPRS,
         'EDGE'    => $product->EDGE,
         'BackCamera'    => $product->BackCamera,
         'Features'    => $product->Features,
         'Video'    => $product->Video,
         'Front'    => $product->Front,
         'OperatingSystem'    => $product->OperatingSystem,
         'Chipset'    => $product->Chipset,
         'CPU'    => $product->CPU,
         'GPU'    => $product->GPU,
         'RAM'    => $product->RAM,
         'Storage'    => $product->Storage,
         'CardSlot'    => $product->CardSlot,
         'BatteryType'    => $product->BatteryType,
         'Capacity'    => $product->Capacity,
         'Placement'    => $product->Placement,
         'TalkTime'    => $product->TalkTime,
         'StandBy'    => $product->StandBy,
         'FastCharging'    => $product->FastCharging,
         'WirelessCharging'    => $product->WirelessCharging,
         'Sound'    => $product->Sound,
         'Sensors'    => $product->Sensors,
         'Bluetooth'    => $product->Bluetooth,
         'GPS'    => $product->GPS,
         'USB'    => $product->USB,
         'WiFi'    => $product->WiFi,
         'NFC'    => $product->NFC,
         'USD'    => $product->USD,
         'created_at'    => $product->created_at,
         'updated_at'    => $product->updated_at,
     ]);
}
    }
}

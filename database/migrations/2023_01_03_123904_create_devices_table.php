<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('brand_name')->nullable();
            $table->integer('brand_id');
            $table->integer('cat_id');
            $table->string('product_image');
            $table->string('product_all_image')->nullable();
            $table->string('DeviceType')->nullable();
            $table->string('DeviceModel')->nullable();
            $table->string('Availability')->nullable();
            $table->string('Released')->nullable();
            $table->string('Dimensions')->nullable();
            $table->string('Weight')->nullable();
            $table->string('Colors')->nullable();
            $table->string('BodyMaterial')->nullable();
            $table->string('SIMs')->nullable();
            $table->string('WaterDust')->nullable();
            $table->string('Size')->nullable();
            $table->string('DisplayType')->nullable();
            $table->string('Resolution')->nullable();
            $table->string('PixelDensity')->nullable();
            $table->string('Multitouch')->nullable();
            $table->string('DisplayProtection')->nullable();
            $table->text('towGNetwork')->nullable();
            $table->text('threeGNetwork')->nullable();
            $table->text('fourGNetwork')->nullable();
            $table->text('fiveNetwork')->nullable();
            $table->text('Speed')->nullable();
            $table->string('GPRS')->nullable();
            $table->string('EDGE')->nullable();
            $table->text('BackCamera')->nullable();
            $table->text('Features')->nullable();
            $table->string('Video')->nullable();
            $table->text('Front')->nullable();
            $table->string('OperatingSystem')->nullable();
            $table->string('Chipset')->nullable();
            $table->string('CPU')->nullable();
            $table->string('GPU')->nullable();
            $table->string('RAM')->nullable();
            $table->string('Storage')->nullable();
            $table->string('CardSlot')->nullable();
            $table->string('BatteryType')->nullable();
            $table->string('Capacity')->nullable();
            $table->string('Placement')->nullable();
            $table->string('TalkTime')->nullable();
            $table->string('StandBy')->nullable();
            $table->string('FastCharging')->nullable();
            $table->string('WirelessCharging')->nullable();
            $table->string('Sound')->nullable();
            $table->text('Sensors')->nullable();
            $table->string('Bluetooth')->nullable();
            $table->string('GPS')->nullable();
            $table->string('USB')->nullable();
            $table->string('WiFi')->nullable();
            $table->string('NFC')->nullable();
            $table->string('Color')->nullable();
            $table->string('USD')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('devices');
    }
};

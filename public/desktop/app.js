const search_input = document.querySelector("#live-text-x");
const search_x = document.querySelector(".search-x-auto");
window.addEventListener("click", function (e) {
    if (document.getElementById("live-text-x").contains(e.target)) {
        search_x.classList.add("block");
    } else {
        $(".search-x-auto").addClass("none");
        $(".search-x-auto").removeClass("block");
    }
});

$(document).ready(function () {
    $("#live-text-x").keyup(function (e) {
        var searchQuery = $(this).val();
        $.ajax({
            type: "GET",
            url: LIVE_SEARCH,
            data: { searchQuery },
            success: function (res) {
                $(".list-phone-res").html(res.data);
            },
        });
    });
});

$(".comapre-input").click(function (e) {
    e.preventDefault();
    $(".compare-x").removeClass("block");
    $(this)
        .parent(".device-search")
        .parent(".compare-devices")
        .siblings(".compare-x")
        .addClass("block");
});

$(document).on("click", function (e) {
    var COMPARE_BLOCK = $(".compare-x").hasClass("block");
    if (COMPARE_BLOCK == true) {
        if ($(e.target).closest(".compare-x,.comapre-input").length == 0) {
            $(".compare-x").removeClass("block");
        }
    }
});

if (typeof COMPARE_SEARCH !== "undefined") {
    $(".comapre-input").keyup(function (e) {
        var searchQueryCompare = $(this).val();
        var _html = $(this)
            .parent(".device-search")
            .parent(".compare-devices")
            .siblings(".compare-x")
            .children(".results-x-live")
            .children(".list-phone-res");
        $.ajax({
            type: "get",
            url: COMPARE_SEARCH,
            data: { searchQueryCompare },
            success: function (response) {
                $(_html).html(response.data);
            },
        });
    });
}

if (typeof COMPARE_DEVICE !== "undefined") {
    $(".list-phone-res").on("click", ".compare-items", function () {
        $(".compare-x ").removeClass("block");
        var Slug = $(this).data("slug");
        var GET_PARENT = $(this).parent("li").parent("ul").attr("id");
        $.ajax({
            type: "get",
            url: COMPARE_DEVICE,
            data: { Slug },
            success: function (response) {
                var data = JSON.parse(response.data);
                var origin = window.location.origin;
                if (GET_PARENT == "1st") {
                    var img = data[0].product_image;
                    $(".1st-device-image").attr(
                        "src",
                        origin + "/uploads/" + img
                    );
                    $(".1st-link-com").attr(
                        "href",
                        origin + "/mobiles/" + data[0].slug
                    );
                    //GENERAL
                    $(".1st-device-name").text(data[0].title);
                    $(".1st-Device-Type").text(data[0].DeviceType);
                    $(".1st-Model").text(data[0].DeviceModel);
                    $(".1st-Availability").text(data[0].Availability);
                    $(".1st-Released").text(data[0].Released);
                    //NewtWork
                    $(".1st-2g").text(data[0].towGNetwork);
                    $(".1st-3g").text(data[0].threeGNetwork);
                    $(".1st-4g").text(data[0].fourGNetwork);
                    $(".1st-5g").text(data[0].fiveNetwork);
                    $(".1st-Speed").text(data[0].Speed);
                    $(".1st-GPRS").text(data[0].GPRS);
                    $(".1st-EDGE").text(data[0].EDGE);
                    // PERFORMANCE
                    $(".1st-os").text(data[0].OperatingSystem);
                    $(".1st-Chipset").text(data[0].Chipset);
                    $(".1st-CPU").text(data[0].CPU);
                    $(".1st-GPU").text(data[0].GPU);
                    $(".1st-RAM").text(data[0].RAM);
                    $(".1st-Storage").text(data[0].Storage);
                    $(".1st-Card-Slot").text(data[0].CardSlot);
                    //DESIGN
                    $(".1st-Dimensions").text(data[0].Dimensions);
                    $(".1st-Weight").text(data[0].Weight);
                    $(".1st-Colors").text(data[0].Colors);
                    $(".1st-Body-Material").text(data[0].BodyMaterial);
                    $(".1st-SIMs").text(data[0].SIMs);
                    $(".1st-Water-Dust").text(data[0].WaterDust);
                    //DISPLAY
                    $(".1st-Size").text(data[0].Size);
                    $(".1st-Display-Type").text(data[0].DisplayType);
                    $(".1st-Resolution").text(data[0].Resolution);
                    $(".1st-Pixel-Density").text(data[0].PixelDensity);
                    $(".1st-Multitouch").text(data[0].Multitouch);
                    $(".1st-Display-Protection").text(
                        data[0].DisplayProtection
                    );
                    //CAMERA
                    $(".1st-Back-Camera").text(data[0].BackCamera);
                    $(".1st-Features").text(data[0].Features);
                    $(".1st-Video").text(data[0].Video);
                    $(".1st-Front").text(data[0].Front);
                    //BATTERY
                    $(".1st-Battery-Type").text(data[0].BatteryType);
                    $(".1st-Capacity").text(data[0].Capacity);
                    $(".1st-Placement").text(data[0].Placement);
                    $(".1st-Talk-Time").text(data[0].TalkTime);
                    $(".1st-Stand-By").text(data[0].StandBy);
                    $(".1st-Fast-Charging").text(data[0].FastCharging);
                    $(".1st-Wireless-Charging").text(data[0].WirelessCharging);
                    //COMMONS
                    $(".1st-Sound").text(data[0].Sound);
                    $(".1st-Sensors").text(data[0].Sensors);
                    $(".1st-Bluetooth").text(data[0].Bluetooth);
                    $(".1st-GPS").text(data[0].GPS);
                    $(".1st-USB").text(data[0].USB);
                    $(".1st-Wi-Fi").text(data[0].WiFi);
                    $(".1st-NFC").text(data[0].NFC);
                } else if (GET_PARENT == "2nd") {
                    var img = data[0].product_image;
                    $(".2st-device-image").attr(
                        "src",
                        origin + "/uploads/" + img
                    );
                    $(".2st-link-com").attr(
                        "href",
                        origin + "/mobiles/" + data[0].slug
                    );
                    //GENERAL
                    $(".2st-device-name").text(data[0].title);
                    $(".2st-Device-Type").text(data[0].DeviceType);
                    $(".2st-Model").text(data[0].DeviceModel);
                    $(".2st-Availability").text(data[0].Availability);
                    $(".2st-Released").text(data[0].Released);
                    //NewtWork
                    $(".2st-2g").text(data[0].towGNetwork);
                    $(".2st-3g").text(data[0].threeGNetwork);
                    $(".2st-4g").text(data[0].fourGNetwork);
                    $(".2st-5g").text(data[0].fiveNetwork);
                    $(".2st-Speed").text(data[0].Speed);
                    $(".2st-GPRS").text(data[0].GPRS);
                    $(".2st-EDGE").text(data[0].EDGE);
                    // PERFORMANCE
                    $(".2st-os").text(data[0].OperatingSystem);
                    $(".2st-Chipset").text(data[0].Chipset);
                    $(".2st-CPU").text(data[0].CPU);
                    $(".2st-GPU").text(data[0].GPU);
                    $(".2st-RAM").text(data[0].RAM);
                    $(".2st-Storage").text(data[0].Storage);
                    $(".2st-Card-Slot").text(data[0].CardSlot);
                    //DESIGN
                    $(".2st-Dimensions").text(data[0].Dimensions);
                    $(".2st-Weight").text(data[0].Weight);
                    $(".2st-Colors").text(data[0].Colors);
                    $(".2st-Body-Material").text(data[0].BodyMaterial);
                    $(".2st-SIMs").text(data[0].SIMs);
                    $(".2st-Water-Dust").text(data[0].WaterDust);
                    //DISPLAY
                    $(".2st-Size").text(data[0].Size);
                    $(".2st-Display-Type").text(data[0].DisplayType);
                    $(".2st-Resolution").text(data[0].Resolution);
                    $(".2st-Pixel-Density").text(data[0].PixelDensity);
                    $(".2st-Multitouch").text(data[0].Multitouch);
                    $(".2st-Display-Protection").text(
                        data[0].DisplayProtection
                    );
                    //CAMERA
                    $(".2st-Back-Camera").text(data[0].BackCamera);
                    $(".2st-Features").text(data[0].Features);
                    $(".2st-Video").text(data[0].Video);
                    $(".2st-Front").text(data[0].Front);
                    //BATTERY
                    $(".2st-Battery-Type").text(data[0].BatteryType);
                    $(".2st-Capacity").text(data[0].Capacity);
                    $(".2st-Placement").text(data[0].Placement);
                    $(".2st-Talk-Time").text(data[0].TalkTime);
                    $(".2st-Stand-By").text(data[0].StandBy);
                    $(".2st-Fast-Charging").text(data[0].FastCharging);
                    $(".2st-Wireless-Charging").text(data[0].WirelessCharging);
                    //COMMONS
                    $(".2st-Sound").text(data[0].Sound);
                    $(".2st-Sensors").text(data[0].Sensors);
                    $(".2st-Bluetooth").text(data[0].Bluetooth);
                    $(".2st-GPS").text(data[0].GPS);
                    $(".2st-USB").text(data[0].USB);
                    $(".2st-Wi-Fi").text(data[0].WiFi);
                    $(".2st-NFC").text(data[0].NFC);
                } else if (GET_PARENT == "3rd") {
                    var img = data[0].product_image;
                    $(".3st-device-image").attr(
                        "src",
                        origin + "/uploads/" + img
                    );
                    $(".3st-link-com").attr(
                        "href",
                        origin + "/mobiles/" + data[0].slug
                    );
                    //GENERAL
                    $(".3st-device-name").text(data[0].title);
                    $(".3st-Device-Type").text(data[0].DeviceType);
                    $(".3st-Model").text(data[0].DeviceModel);
                    $(".3st-Availability").text(data[0].Availability);
                    $(".3st-Released").text(data[0].Released);
                    //NewtWork
                    $(".3st-2g").text(data[0].towGNetwork);
                    $(".3st-3g").text(data[0].threeGNetwork);
                    $(".3st-4g").text(data[0].fourGNetwork);
                    $(".3st-5g").text(data[0].fiveNetwork);
                    $(".3st-Speed").text(data[0].Speed);
                    $(".3st-GPRS").text(data[0].GPRS);
                    $(".3st-EDGE").text(data[0].EDGE);
                    // PERFORMANCE
                    $(".3st-os").text(data[0].OperatingSystem);
                    $(".3st-Chipset").text(data[0].Chipset);
                    $(".3st-CPU").text(data[0].CPU);
                    $(".3st-GPU").text(data[0].GPU);
                    $(".3st-RAM").text(data[0].RAM);
                    $(".3st-Storage").text(data[0].Storage);
                    $(".3st-Card-Slot").text(data[0].CardSlot);
                    //DESIGN
                    $(".3st-Dimensions").text(data[0].Dimensions);
                    $(".3st-Weight").text(data[0].Weight);
                    $(".3st-Colors").text(data[0].Colors);
                    $(".3st-Body-Material").text(data[0].BodyMaterial);
                    $(".3st-SIMs").text(data[0].SIMs);
                    $(".3st-Water-Dust").text(data[0].WaterDust);
                    //DISPLAY
                    $(".3st-Size").text(data[0].Size);
                    $(".3st-Display-Type").text(data[0].DisplayType);
                    $(".3st-Resolution").text(data[0].Resolution);
                    $(".3st-Pixel-Density").text(data[0].PixelDensity);
                    $(".3st-Multitouch").text(data[0].Multitouch);
                    $(".3st-Display-Protection").text(
                        data[0].DisplayProtection
                    );
                    //CAMERA
                    $(".3st-Back-Camera").text(data[0].BackCamera);
                    $(".3st-Features").text(data[0].Features);
                    $(".3st-Video").text(data[0].Video);
                    $(".3st-Front").text(data[0].Front);
                    //BATTERY
                    $(".3st-Battery-Type").text(data[0].BatteryType);
                    $(".3st-Capacity").text(data[0].Capacity);
                    $(".3st-Placement").text(data[0].Placement);
                    $(".3st-Talk-Time").text(data[0].TalkTime);
                    $(".3st-Stand-By").text(data[0].StandBy);
                    $(".3st-Fast-Charging").text(data[0].FastCharging);
                    $(".3st-Wireless-Charging").text(data[0].WirelessCharging);
                    //COMMONS
                    $(".3st-Sound").text(data[0].Sound);
                    $(".3st-Sensors").text(data[0].Sensors);
                    $(".3st-Bluetooth").text(data[0].Bluetooth);
                    $(".3st-GPS").text(data[0].GPS);
                    $(".3st-USB").text(data[0].USB);
                    $(".3st-Wi-Fi").text(data[0].WiFi);
                    $(".3st-NFC").text(data[0].NFC);
                }
            },
        });
    });
}
$('.read-more-sum').click(function (e) {
    e.preventDefault();
    $('.summary').css('height', 'auto');
    $('.summary-hidden').css('display', 'none');
});

$(window).scroll(function () {
    if ($(window).scrollTop() >= 200) {
        $('#header').addClass('smooth-slide');
    }
    else {
        $('#header').removeClass('smooth-slide');
    }
});
$('.specs-fans').click(function (e) { 
    e.preventDefault();
    let likeCount = $('.like-count').html();
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: LIKE,
        data: { deviceId },
        success: function (response) {
            if(response == 200){
                $('.icon-heart').css('color', '#e50202');
                $('.like-inf').text('Liked Device');
                $('.like-count').html(parseInt(likeCount)+1);
            }else if(response == 100){
                $('.icon-heart').css('color', '#fff');
                $('.like-inf').text('Like Device');
                $('.like-count').html(likeCount-1);
            }else{
                $('.login-alert').text(response);
            }  
        }
    });
});
$('.icon-arrow-up').click(function (e) { 
    e.preventDefault();
    comment = $('.comment-box').val();
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: COMMENT,
        data: `comment=${comment}&deviceId=${LIKE_ID}`,
        success: function (response) {
            if(response == 200){
                $('.comment-alert').html('Thanks for your comment we will review it soon');
            }else if(response == 'errorLen'){
                $('.comment-alert').html('Your comment should be more than 5 or less than 512 characters');
            }else if(response == 'empty'){
                $('.comment-alert').html('Please write something');
            }else if(response == 401){
                $('.comment-alert').html('Please Login');
            }
        }
    });
    $('.comment-box').val('')
});
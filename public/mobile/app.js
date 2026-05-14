const menu = document.querySelector(".open-mobile-menu");
const hidden = document.querySelector(".hidden-mobile-menu");
const bar = document.querySelector("#lines");

menu.addEventListener("click", function () {
    hidden.classList.toggle("open-menu");
    bar.classList.toggle("open");
});
function compare(){
    const compare_item_left = document.querySelector("#left-plus");
    const compare_item_rihgt = document.querySelector("#right-plus");
    const compare_search = document.querySelector(".device-search");
    const header = document.querySelector(".header");
    const html = document.querySelector("html");
    const body = document.querySelector("body");
    const _input = document.querySelector("#m-search");
    compare_item_left.addEventListener("click", function () {
        compare_search.classList.add("open-popup");
        header.classList.add('stack','bg-shadow');
        html.classList.add('bg-shadow');
        _input.classList.remove("right-clicked");
        _input.classList.add("left-clicked");
        body.classList.add("scroll-disable");
    });
    compare_item_rihgt.addEventListener("click", function () {
        compare_search.classList.add("open-popup");
        header.classList.add('stack','bg-shadow');
        html.classList.add('bg-shadow');
        _input.classList.add("right-clicked");
        _input.classList.remove("left-clicked");
        body.classList.add("scroll-disable");
    });
    const popup_close = document.querySelector(".icon-close");
    popup_close.addEventListener("click", function () {
        compare_search.classList.remove("open-popup");
        body.classList.remove("scroll-disable");
        header.classList.remove('stack','bg-shadow');
        html.classList.remove('bg-shadow');
        _input.classList.remove("left-clicked");
        _input.classList.remove("right-clicked");
    });
    
    const search_inp = document.querySelector("#m-search");
    
    if (typeof COMPARE_SEARCH_MOBILE !== "undefined") {
        search_inp.addEventListener("keyup", function () {
            const q = search_inp.value;
            const searchItems = document.querySelector(".compare-seach-items");
            $.ajax({
                type: "GET",
                url: COMPARE_SEARCH_MOBILE,
                data: { q },
                success: function (response) {
                    $(searchItems).html(response);
                }
            });
    
        });
    }
    
    const theParent = document.querySelector(".compare-seach-items");
    theParent.addEventListener("click", devFunc);
    function devFunc(e) {
        if (e.target !== e.currentTarget) {
            const Slug = e.target.dataset.slug;
            var ClassCheckLeft = _input.classList.contains("left-clicked");
            var ClassCheckRight = _input.classList.contains("right-clicked");
            compare_search.classList.remove("open-popup");
            body.classList.remove("scroll-disable",'bg-shadow');
            header.classList.remove('stack','bg-shadow');
            html.classList.remove('bg-shadow');
            const origin = window.location.origin;
            if (typeof COMPARE_DEVICE !== "undefined") {
                $.ajax({
                    type: "GET",
                    url: COMPARE_DEVICE,
                    data: { Slug },
                    success: function (response) {
                        const data = JSON.parse(response.data);
                        const img = data[0].product_image;
                        if (ClassCheckLeft == true) {
                            $('#left-plus').removeClass('block');
                            $('#left-plus').addClass('none');
                            $('.gnt1').addClass('block');
                            $(".left-link").attr("href",origin + "/mobiles/" + data[0].slug)
                            $(".left-img").attr("src",origin + "/uploads/" + img)
                            $(".left-title").text(data[0].title);
                            document.querySelector("[class='1st-Device-Type']").innerText = (data[0].DeviceType);
                            document.querySelector("[class='1st-Model']").innerText = (data[0].DeviceModel);
                            document.querySelector("[class='1st-Availability']").innerText = (data[0].Availability);
                            document.querySelector("[class='1st-Released']").innerText = (data[0].Released);
                            //NewtWork
                            document.querySelector("[class='1st-2g']").innerText = (data[0].towGNetwork);
                            document.querySelector("[class='1st-3g']").innerText = (data[0].threeGNetwork);
                            document.querySelector("[class='1st-4g']").innerText = (data[0].fourGNetwork);
                            document.querySelector("[class='1st-5g']").innerText = (data[0].fiveNetwork);
                            document.querySelector("[class='1st-Speed']").innerText = (data[0].Speed);
                            document.querySelector("[class='1st-GPRS']").innerText = (data[0].GPRS);
                            document.querySelector("[class='1st-EDGE']").innerText = (data[0].EDGE);
                            // PERFORMANCE
                            document.querySelector("[class='1st-os']").innerText = (data[0].OperatingSystem);
                            document.querySelector("[class='1st-Chipset']").innerText = (data[0].Chipset);
                            document.querySelector("[class='1st-CPU']").innerText = (data[0].CPU);
                            document.querySelector("[class='1st-GPU']").innerText = (data[0].GPU);
                            document.querySelector("[class='1st-RAM']").innerText = (data[0].RAM);
                            document.querySelector("[class='1st-Storage']").innerText = (data[0].Storage);
                            document.querySelector("[class='1st-Card-Slot']").innerText = (data[0].CardSlot);
                            //DESIGN
                            document.querySelector("[class='1st-Dimensions']").innerText = (data[0].Dimensions);
                            document.querySelector("[class='1st-Weight']").innerText = (data[0].Weight);
                            document.querySelector("[class='1st-Colors']").innerText = (data[0].Colors);
                            document.querySelector("[class='1st-Body-Material']").innerText = (data[0].BodyMaterial);
                            document.querySelector("[class='1st-SIMs']").innerText = (data[0].SIMs);
                            document.querySelector("[class='1st-Water-Dust']").innerText = (data[0].WaterDust);
                            //DISPLAY
                            document.querySelector("[class='1st-Size']").innerText = (data[0].Size);
                            document.querySelector("[class='1st-Display-Type']").innerText = (data[0].DisplayType);
                            document.querySelector("[class='1st-Resolution']").innerText = (data[0].Resolution);
                            document.querySelector("[class='1st-Pixel-Density']").innerText = (data[0].PixelDensity);
                            document.querySelector("[class='1st-Multitouch']").innerText = (data[0].Multitouch);
                            document.querySelector("[class='1st-Display-Protection']").innerText = (
                                data[0].DisplayProtection
                            );
                            //CAMERA
                            document.querySelector("[class='1st-Back-Camera']").innerText = (data[0].BackCamera);
                            document.querySelector("[class='1st-Features']").innerText = (data[0].Features);
                            document.querySelector("[class='1st-Video']").innerText = (data[0].Video);
                            document.querySelector("[class='1st-Front']").innerText = (data[0].Front);
                            //BATTERY
                            document.querySelector("[class='1st-Battery-Type']").innerText = (data[0].BatteryType);
                            document.querySelector("[class='1st-Capacity']").innerText = (data[0].Capacity);
                            document.querySelector("[class='1st-Placement']").innerText = (data[0].Placement);
                            document.querySelector("[class='1st-Talk-Time']").innerText = (data[0].TalkTime);
                            document.querySelector("[class='1st-Stand-By']").innerText = (data[0].StandBy);
                            document.querySelector("[class='1st-Fast-Charging']").innerText = (data[0].FastCharging);
                            document.querySelector("[class='1st-Wireless-Charging").innerText = (data[0].WirelessCharging);
                            //COMMONS
                            document.querySelector("[class='1st-Sound']").innerText = (data[0].Sound);
                            document.querySelector("[class='1st-Sensors']").innerText = (data[0].Sensors);
                            document.querySelector("[class='1st-Bluetooth']").innerText = (data[0].Bluetooth);
                            document.querySelector("[class='1st-GPS']").innerText = (data[0].GPS);
                            document.querySelector("[class='1st-USB']").innerText = (data[0].USB);
                            document.querySelector("[class='1st-Wi-Fi']").innerText = (data[0].WiFi);
                            document.querySelector("[class='1st-NFC']").innerText = (data[0].NFC);
                        } else if (ClassCheckRight == true) {
                            $('#right-plus').removeClass('block');
                            $(".right-link").attr("href",origin + "/mobiles/" + data[0].slug)
                            $('#right-plus').addClass('none');
                            $('.gnt2').addClass('block');
                            $(".right-img").attr("src",origin + "/uploads/" + img)
                            $(".right-title").text(data[0].title);
                            document.querySelector("[class='2st-Device-Type']").innerText = (data[0].DeviceType);
                            document.querySelector("[class='2st-Model']").innerText = (data[0].DeviceModel);
                            document.querySelector("[class='2st-Availability']").innerText = (data[0].Availability);
                            document.querySelector("[class='2st-Released']").innerText = (data[0].Released);
                            //NewtWork
                            document.querySelector("[class='2st-2g']").innerText = (data[0].towGNetwork);
                            document.querySelector("[class='2st-3g']").innerText = (data[0].threeGNetwork);
                            document.querySelector("[class='2st-4g']").innerText = (data[0].fourGNetwork);
                            document.querySelector("[class='2st-5g']").innerText = (data[0].fiveNetwork);
                            document.querySelector("[class='2st-Speed']").innerText = (data[0].Speed);
                            document.querySelector("[class='2st-GPRS']").innerText = (data[0].GPRS);
                            document.querySelector("[class='2st-EDGE']").innerText = (data[0].EDGE);
                            // PERFORMANCE
                            document.querySelector("[class='2st-os']").innerText = (data[0].OperatingSystem);
                            document.querySelector("[class='2st-Chipset']").innerText = (data[0].Chipset);
                            document.querySelector("[class='2st-CPU']").innerText = (data[0].CPU);
                            document.querySelector("[class='2st-GPU']").innerText = (data[0].GPU);
                            document.querySelector("[class='2st-RAM']").innerText = (data[0].RAM);
                            document.querySelector("[class='2st-Storage']").innerText = (data[0].Storage);
                            document.querySelector("[class='2st-Card-Slot']").innerText = (data[0].CardSlot);
                            //DESIGN
                            document.querySelector("[class='2st-Dimensions']").innerText = (data[0].Dimensions);
                            document.querySelector("[class='2st-Weight']").innerText = (data[0].Weight);
                            document.querySelector("[class='2st-Colors']").innerText = (data[0].Colors);
                            document.querySelector("[class='2st-Body-Material']").innerText = (data[0].BodyMaterial);
                            document.querySelector("[class='2st-SIMs']").innerText = (data[0].SIMs);
                            document.querySelector("[class='2st-Water-Dust']").innerText = (data[0].WaterDust);
                            //DISPLAY
                            document.querySelector("[class='2st-Size']").innerText = (data[0].Size);
                            document.querySelector("[class='2st-Display-Type']").innerText = (data[0].DisplayType);
                            document.querySelector("[class='2st-Resolution']").innerText = (data[0].Resolution);
                            document.querySelector("[class='2st-Pixel-Density']").innerText = (data[0].PixelDensity);
                            document.querySelector("[class='2st-Multitouch']").innerText = (data[0].Multitouch);
                            document.querySelector("[class='2st-Display-Protection']").innerText = (
                                data[0].DisplayProtection
                            );
                            //CAMERA
                            document.querySelector("[class='2st-Back-Camera']").innerText = (data[0].BackCamera);
                            document.querySelector("[class='2st-Features']").innerText = (data[0].Features);
                            document.querySelector("[class='2st-Video']").innerText = (data[0].Video);
                            document.querySelector("[class='2st-Front']").innerText = (data[0].Front);
                            //BATTERY
                            document.querySelector("[class='2st-Battery-Type']").innerText = (data[0].BatteryType);
                            document.querySelector("[class='2st-Capacity']").innerText = (data[0].Capacity);
                            document.querySelector("[class='2st-Placement']").innerText = (data[0].Placement);
                            document.querySelector("[class='2st-Talk-Time']").innerText = (data[0].TalkTime);
                            document.querySelector("[class='2st-Stand-By']").innerText = (data[0].StandBy);
                            document.querySelector("[class='2st-Fast-Charging']").innerText = (data[0].FastCharging);
                            document.querySelector("[class='2st-Wireless-Charging").innerText = (data[0].WirelessCharging);
                            //COMMONS
                            document.querySelector("[class='2st-Sound']").innerText = (data[0].Sound);
                            document.querySelector("[class='2st-Sensors']").innerText = (data[0].Sensors);
                            document.querySelector("[class='2st-Bluetooth']").innerText = (data[0].Bluetooth);
                            document.querySelector("[class='2st-GPS']").innerText = (data[0].GPS);
                            document.querySelector("[class='2st-USB']").innerText = (data[0].USB);
                            document.querySelector("[class='2st-Wi-Fi']").innerText = (data[0].WiFi);
                            document.querySelector("[class='2st-NFC']").innerText = (data[0].NFC);
                        }
                    }
                });
            }
        }
    }
    
    $('#cross-left').click(function (e) { 
        e.preventDefault();
        $('.gnt1').removeClass('block');
        $('.gnt1').addClass('none');
        $('#left-plus').addClass('block');
    });
    $('#cross-right').click(function (e) { 
        e.preventDefault();
        $('.gnt2').removeClass('block');
        $('.gnt2').addClass('none');
        $('#right-plus').addClass('block');
    });
    
}

function likedevice(){
    document.querySelector('#Like').addEventListener('click',function (){
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                if(this.responseText == 200){
                    document.querySelector('.liked').innerText = 'Liked';
                    document.querySelector('.icon-heart').style.color = 'red';
                }else if(this.responseText == 100){
                    document.querySelector('.liked').innerText = 'Like';
                    document.querySelector('.icon-heart').style.color = 'var(--specs-color)';
                }else{
                   document.querySelector('.login_alert').innerText = this.responseText;
                }
            }
        xhttp.open("POST", LIKE,true);
        xhttp.setRequestHeader('X-CSRF-Token', document.querySelector('meta[name="csrf-token"]').content);
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded; charset=UTF-8");
        xhttp.send(`deviceId=${LIKE_ID}`);
    });
    document.querySelector('.specs-fans').addEventListener('click',function(){
        
    document.querySelector('.social-share').classList.toggle('block');
        
    });
    document.querySelector('.icon-clipboard').addEventListener('click',function(){
         let copyText = document.querySelector(".copy").value;
        // alert(copyText);
        navigator.clipboard.writeText(copyText).then(() => {
            //console.log('Content copied to clipboard');
            document.querySelector('.icon-clipboard').classList.add('icon-clipboard-check');
            document.querySelector('.icon-clipboard').classList.remove('icon-clipboard');
            /* Resolved - text copied to clipboard successfully */
          },() => {
            console.error('Failed to copy');
            /* Rejected - text failed to copy to the clipboard */
          });
        });
}
if(typeof COMMENT !== 'undefined'){
    document.querySelector('.icon-up').addEventListener('click',function (){
        let comment = document.querySelector('#new-cmnt').value;
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                if(this.responseText == 200){
                    document.querySelector('#new-cmnt').value = '';
                    document.querySelector('.comment-noti').innerText = 'Thanks for your comment we will review it soon';

                }else if(this.responseText == 'errorLen'){
                    document.querySelector('.comment-noti').innerText = 'Your comment should be more than 5 or less than 512 characters';
                }else if(this.responseText == 'empty'){
                    document.querySelector('.comment-noti').innerText = 'Please write something';
                }else if( this.responseText == 401){
                    document.querySelector('.comment-noti').innerText = 'Please Login';
                }
            }
        xhttp.open("POST", COMMENT,true);
        xhttp.setRequestHeader('X-CSRF-Token', document.querySelector('meta[name="csrf-token"]').content);
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded; charset=UTF-8");
        xhttp.send(`comment=${comment}&deviceId=${LIKE_ID}`);
    });

    document.querySelector('#new-cmnt').addEventListener('keyup',function(){
        let commentValidtor = document.querySelector('#new-cmnt').value.length;
        if(commentValidtor>0){
            document.querySelector('.icon-up').style.color = '#118ab2';
        }else{
            document.querySelector('.icon-up').style.color = '#d2d6dc';
        }
    })
    
}
"use strict";

/* ===== Enable Bootstrap Popover (on element  ====== */

var popoverTriggerList = [].slice.call(
    document.querySelectorAll('[data-toggle="popover"]')
);
var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
});

/* ==== Enable Bootstrap Alert ====== */
var alertList = document.querySelectorAll(".alert");
alertList.forEach(function (alert) {
    new bootstrap.Alert(alert);
});

/* ===== Responsive Sidepanel ====== */
const sidePanelToggler = document.getElementById("sidepanel-toggler");
const sidePanel = document.getElementById("app-sidepanel");
const sidePanelDrop = document.getElementById("sidepanel-drop");
const sidePanelClose = document.getElementById("sidepanel-close");

window.addEventListener("load", function () {
    responsiveSidePanel();
});

window.addEventListener("resize", function () {
    responsiveSidePanel();
});

function responsiveSidePanel() {
    let w = window.innerWidth;
    if (w >= 1200) {
        // if larger
        //console.log('larger');
        sidePanel.classList.remove("sidepanel-hidden");
        sidePanel.classList.add("sidepanel-visible");
    } else {
        // if smaller
        //console.log('smaller');
        sidePanel.classList.remove("sidepanel-visible");
        sidePanel.classList.add("sidepanel-hidden");
    }
}

sidePanelToggler.addEventListener("click", () => {
    if (sidePanel.classList.contains("sidepanel-visible")) {
        console.log("visible");
        sidePanel.classList.remove("sidepanel-visible");
        sidePanel.classList.add("sidepanel-hidden");
    } else {
        console.log("hidden");
        sidePanel.classList.remove("sidepanel-hidden");
        sidePanel.classList.add("sidepanel-visible");
    }
});

sidePanelClose.addEventListener("click", (e) => {
    e.preventDefault();
    sidePanelToggler.click();
});

sidePanelDrop.addEventListener("click", (e) => {
    sidePanelToggler.click();
});

/* ====== Mobile search ======= */
const searchMobileTrigger = document.querySelector(".search-mobile-trigger");
const searchBox = document.querySelector(".app-search-box");

searchMobileTrigger.addEventListener("click", () => {
    searchBox.classList.toggle("is-visible");

    let searchMobileTriggerIcon = document.querySelector(
        ".search-mobile-trigger-icon"
    );

    if (searchMobileTriggerIcon.classList.contains("fa-search")) {
        searchMobileTriggerIcon.classList.remove("fa-search");
        searchMobileTriggerIcon.classList.add("fa-times");
    } else {
        searchMobileTriggerIcon.classList.remove("fa-times");
        searchMobileTriggerIcon.classList.add("fa-search");
    }
});

$("#Upload").click(function (e) {
    e.preventDefault();
    $(".attachment").addClass("item-x");
    $("#Insert-all").css("display", "none");
    $("#Insert").css("display", "block");
    $(".save-ready").removeClass("selected-img");
    $(".save-ready").removeClass("selected-img-x");
    $(".attachment").removeClass("item-x-select");
    $(".attachments").on("click", ".item-x", function () {
        $(".save-ready").removeClass("selected-img-x");
        $(".save-ready").removeClass("selected-img");
        $(this).addClass("selected-img");
        $("#copy-links").val($(this).data("full-path"));
        $("#Insert").click(function (e) {
            e.preventDefault();
           // console.log($(".selected-img").data("path"));
            $(".hidden_image").val($(".selected-img").data("path"));
            $("#device_image").attr(
                "src",
                $(".selected-img").data("full-path")
            );
            // $(".save-ready").removeClass("selected-img");
        });
    });
});

$("#UploadAll").click(function (e) {
    e.preventDefault();
    $("#Insert-all").css("display", "block");
    $("#Insert").css("display", "none");
    $(".attachments").addClass("attachments-multi");
    $(".attachment").addClass("item-x-select");
    $(".save-ready").removeClass("selected-img");
    $(".save-ready").removeClass("selected-img-x");
    $(".attachment").removeClass("item-x");
    $(".attachments-multi").on("click", ".item-x-select", function () {
        // const checkClassSelected = $(this).hasClass("selected-img");
        if ($(this).hasClass("selected-img-x")) {
            $(this).removeClass("selected-img-x");
        }
        $(this).addClass("selected-img-x");
        $("#Insert-all").click(function (e) {
            var dataValueArray = $(".selected-img-x")
                .map(function () {
                    return $(this).data("path");
                })
                .get();
            $(".hidden_image_all").val(dataValueArray.join("|"));
            $(".all-image").html('<img src"' + dataValueArray + '">');
            $(".selected-img-x").map(function () {
                var dataValue = $(this).data("full-path");
                var imgTag = '<img src="' + dataValue + '">';
                $(".all-image").append(imgTag);
            });
        });
    });
});

$(".image-search").keyup(function image_search(e) {
    const serach_value = $(this).val();
    $.ajax({
        type: "GET",
        url: IMAGE_SEARCH,
        data: { serach_value },
        success: function (response) {
            $(".attachments").html(response);
        },
    });
});

$(".upload").click(function (e) {
    e.preventDefault();
    $(".dropzone").toggleClass("block");
});

$("#submit").click(function (e) {
    if ($(".hidden_image").val().length === 0) {
        e.preventDefault();
        alert("Image is Required");
    }
});



$('.store-icon').click(function (e) { 
    e.preventDefault();
    $(".attachment").addClass("item-x-select");
    $(".save-ready").removeClass("selected-img");
    $('.attachment').removeClass('item-x');
    $('.attachments').on('click','.attachment', function () {
        $(".save-ready").removeClass("selected-img")
        $(this).addClass("selected-img");

        $("#Insert-icon").click(function (e) {
            e.preventDefault();
            $("#icon").val($(".selected-img").data("path"));
            $('.store-icon-view').attr('src', $(".selected-img").data("full-path"));
        });
    });
});

// $('.switch').click(function (e) {
//     e.preventDefault();
//     $(this).children('.checkbox').toggleClass('checked');
//     $('.checkbox').toggle().val('1');
//     $(this).children('.slider').toggleClass('checked-x');
//  });

//  $('#save').click(function (e) {
//     e.preventDefault();
//    let device_id = $('#device_id').val();
//    let storename = $('#store-name').val();
//    let icon = $('#icon').val();
//    let link = $('#link').val();
//    let price = $('#price').val();
//    let checkbox = $('.checkbox').hasClass('checked');;
//    let allowd = $('#allow').val();
//    let disallowd = $('#disallow').val();
//    if(storename.length === 0 || icon.length === 0 || link.length === 0){
//     alert('Please Check');
//    }else{
//     $.ajax({
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         type: "POST",
//         url: AFFILIATE,
//         data: {device_id:device_id, store_name:storename, store_icon:icon, status:checkbox, allowd_country:allowd, disallowd_country:disallowd, link:link, price:price},
//         success: function (response) {
//             $('.innerup-x').html(response);
//         }
//     });
//    }
    
// });
$('.delete').click(function (e) { 
    e.preventDefault();
  var aff_id = $(this).parent('td').siblings(".meta").children("#aff-id-loaded").val();
  var remove = $(this).parent('td').parent('tr');
  $.ajax({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "DELETE",
    url: AFFILIATE_DELETE,
    data: { aff_id },
    success: function (response) {
        remove.remove();
    }
  });
});

$('.approve-comment').click(function (e) { 
    e.preventDefault();
    let id = $(this).children('input').val();
    let remove = $(this).parent('.action').parent('.action-warp').parent('.row').parent('.list-group-item');
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: UPADTECOMMENT,
        data: { id },
        success: function (response) {
            $(remove).remove();
        }
    });
});
$('.delete-comment').click(function (e) { 
   let id = $(this).children('input').val();
   let remove = $(this).parent('.action').parent('.action-warp').parent('.row').parent('.list-group-item');
    $('#deleteClick').click(function (e) { 
        e.preventDefault();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "DELETE",
            url: DELETECOMMENT,
            data: { id },
            success: function (response) {
               $(remove).remove();
            }
        });
    });
});
$('#Upload-thumb').click(function (e) { 
    e.preventDefault();
    $(".attachment").addClass("item-x");
    $("#Insert-all").css("display", "none");
    $("#Insert").css("display", "block");
    $(".save-ready").removeClass("selected-img");
    $(".save-ready").removeClass("selected-img-x");
    $(".attachment").removeClass("item-x-select");
    $(".attachments").on("click", ".item-x", function () {
        $(".save-ready").removeClass("selected-img-x");
        $(".save-ready").removeClass("selected-img");
        $(this).addClass("selected-img");
        $("#copy-links").val($(this).data("full-path"));
        $("#Insert").click(function (e) {
            e.preventDefault();
           // console.log($(".selected-img").data("path"));
            $(".hidden_image").val($(".selected-img").data("path"));
            $("#device_image").attr(
                "src",
                $(".selected-img").data("full-path")
            );
            // $(".save-ready").removeClass("selected-img");
        });
    });
});
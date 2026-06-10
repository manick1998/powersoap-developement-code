<?php
include "config.php";
include "$api_path/config/core.php";
if ($cookie_admin_name == "") {
    header("Location:login.php");
} else {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Live Tracking</title>
        <link rel="shortcut icon" href="assets/favi.png">
        <!-- bootstrap css  -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <!-- css files -->
        <link rel="stylesheet" href="css/fonts.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/common.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/header.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/custom-table.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/live.css?v=aski0">
        <link rel="stylesheet" href="css/mediaquery.css<?php echo $js_cache_string; ?>">
    <style>
        .delearlist ul li {
            text-transform: capitalize;
            font: 18px/30px var(--medium-font);
            padding: 10px 5px;
            margin: 5px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        .delearlist ul li:hover {
            background-color: #f6f8fa;
        }
        .detailofdealer {
            display: none;
        }
        .dealerdetail{
            display: none;
        }

        .dateval {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 10px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .dealerdetail_2 {
    margin: 10px;
    padding: 10px;
    border: 1px solid #dfdfdf;
    border-radius: 2px;
    width: auto;
   
}
/* Hide Google Maps InfoWindow close button */
.gm-ui-hover-effect {
    display: none !important;
}
    </style>
    </head>
    <body>
        <div class="se-pre-con" style="display: none;"></div>
        <header id="main-dash-header" class="dash-header">
        </header>
        <input type="checkbox" id="sidebar-toggle">
        <div class="sidebar" >
            <div class="sidebar-header">
                <label for="sidebar-toggle" class="side-togglebar">
                    <img src="assets/next.svg" alt="">
                </label>
            </div>
            <h2 class="project-head">Live Tracking</h2>
            <div class="sidebar-menu" >
                 <ul id = 'li_state'>
                   
                    <!-- <li>
                        <a href="javascript:void(0)" class="greenline sidebar-link active-sidemenu" id="">
                            <span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"  class="greenline1 sidebar-link" id="">
                            <span>Tamil Nadu</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"  class="greenline1 sidebar-link" id="">
                            <span>Kerala</span>
                        </a>
                    </li>
                    <li>
                        <a  href="javascript:void(0)" class="greenline1 sidebar-link" id="">
                            <span>Andhra Pradesh</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"  class="greenline1 sidebar-link" id="">
                            <span>Karnataka</span>
                        </a>
                    </li> -->
                </ul> 
            </div>
        </div>

        <!-- main-contents -->
        <main class="main-contents">
            <section class="bg-white brad-4 full-height">
                <div class="header_container">
                    <h1 class="header_main">Live Tracking</h1>
                </div>
                <div class="trackpage">
                    <div class="statevise">
                        <div class="listofstate">
                            <h2>Overall Details</h2>
                          <div id="state" >
                            <!-- <div class="box-field">
                                <h4 ></h4>
                                <div class="orderval">
                                    <p>Order Value <span>:</span></p>
                                    <h5>INR 3,49800</h5>
                                </div>
                            </div> -->
                         </div>  
                            <!-- <div class="box-field">
                                <h4></h4>
                                <div class="orderval">
                                    <p>Order Value <span>:</span></p>
                                    <h5>INR 3,49800</h5>
                                </div>
                            </div> -->
                            <!-- <div class="box-field">
                                <h4>Andhra Pradesh</h4>
                                <div class="orderval">
                                    <p>Order Value <span>:</span></p>
                                    <h5>INR 3,49800</h5>
                                </div>
                            </div> -->
                            <!-- <div class="box-field">
                                <h4>Karnataka</h4>
                                <div class="orderval">
                                    <p>Order Value <span>:</span></p>
                                    <h5>INR 3,49800</h5>
                                </div>
                            </div> -->
                        </div>
                        <div class="detailofdealer" >
                            <h2>Sales Representatives</h2>
                            <div class="delearlist">
                                <ul id='rep'>
                                    <!-- <li>Senthil </li>
                                    <li>Hariprasad </li>
                                    <li>Vinoth Kumar </li>
                                    <li>Swaminathan </li>
                                    <li>Rajini </li>
                                    <li>Karthikeyan </li> -->
                                </ul>
                            </div>
                        </div>
                        <div class="dealerdetail">
                            <h2>Details</h2>
                            <div id = 'details'>
                                
                            </div>
                            <!-- <div class="orderval">
                                <p>Start Time <span>:</span></p>
                                <h5>9:00 AM</h5>
                            </div>
                            <div class="orderval">
                                <p>Mobile Number <span>:</span></p>
                                <h5>+91 9787654490</h5>
                            </div>
                            <div class="orderval">
                                <p>Visited shoos count <span>:</span></p>
                                <h5>230</h5>
                            </div>
                            <div class="orderval">
                                <p>Total no of leave <span>:</span></p>
                                <h5>9</h5>
                            </div>
                            <div class="orderval">
                                <p>Total no of order <span>:</span></p>
                                <h5>103</h5>
                            </div>
                            <div class="orderval">
                                <p>Order Value <span>:</span></p>
                                <h5>INR 1,60300</h5>
                            </div> -->
                        </div>
                    </div>
                    <div class="mapapikeys">
                        <!-- date field -->
                        <div class="dateflex" id='overall_data'>
                            <!-- <div class="dateval">
                                <p>Date <span>:</span></p>
                                <h5>22 May 2023</h5>
                            </div>
                            <div class="dateval">
                                <p>Total no of order <span>:</span></p>
                                <h5>425</h5>
                            </div>
                            <div class="dateval">
                                <p>Order Value <span>:</span></p>
                                <h5>INR 13,49800</h5>
                            </div> -->
                        </div>
                        <div class="dateflex">
                        <!-- Map Api key -->
                        <div id="map-canvas"></div>
                       

                        </div>
                        <div class="dateflex" id='hide_class'>
                        <!-- total field -->
                            <div class="dateval" id='all_rep_leave'>
                                <p>Total no of leave <span>:</span></p>
                                <h5>-</h5>
                            </div>
                            <div class="dateval">
                            </div>
                            <div class="dateval">
                            </div>
                        </div>
                        <div class="dateflex">
                        <!-- total field -->
                            <div id = "distributor">
                                <!-- <div class="dateval">
                                    <p>District <span>:</span></p>
                                    <h5>kanchipuram</h5>
                                </div>
                                <div class="dateval">
                                    <p>Area <span>:</span></p>
                                    <h5>Velachery</h5>
                                </div> 
                                <div class="dateval">
                                    <p>Distributor Name <span>:</span></p>
                                    <h5>Rama Agency</h5>
                                </div> -->
                            </div> 
                        </div>
                    </div>
                    
                </div>
            </section>
        </main>
        <script>
            var gl_admin_name = "<?php echo $cookie_admin_name; ?>";
        </script>
        <script src="js/jquery.min.js<?php echo $js_cache_string; ?>"></script>
        <!-- <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false" type="text/javascript"></script>
        datepicker -->
        <script src="js/jquery-ui.js<?php echo $js_cache_string; ?>"></script>
        <!-- jquery CDN -->
        <script src="js/bootstrap.min.js<?php echo $js_cache_string; ?>"></script>
        <!-- datatable -->
        <script src="js/datatables.min.js<?php echo $js_cache_string; ?>"></script>
        <script src="js/needed_jquerys.js<?php echo $js_cache_string; ?>"></script>
        <!-- js file -->
        <script src="js/header.js<?php echo $js_cache_string; ?>"></script>
        <script src="js/sweetalert.min.js<?php echo $js_cache_string; ?>"></script>
        <script src="js/function.js<?php echo $js_cache_string; ?>"></script>
        <script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBbV6guze9AOGJf91eU07rfrrK0qnICW1E&callback=initMap&v=weekly"
      defer
    ></script>
        <script>

            // $(document).ready(function(){
            //     $(".greenline1").click(function(){
            //             $(".listofstate").hide();
            //             $(".detailofdealer").show();
            //             $(".dealerdetail").show();
            //     });

            //     $(".greenline").click(function(){
            //         $(".detailofdealer").hide();
            //         $(".dealerdetail").hide();
            //         $(".listofstate").show();
            //     });
            // });

    // necessary variables
        var map;
        var infoWindow;
        var api_path = "<?php echo $api_path; ?>";
        $(document).ready(function() {
            // Consolidated Dashboard Stats Fetch
            let consolidatedData = {
                type: "total_live_info"
            };
            $.ajax({
                type: "POST",
                dataType: "json",
                url: api_path + "/admin/live_tracking_state.php",
                data: JSON.stringify(consolidatedData),
            }).done(function(response) {
                // 1. Process Overall Stats
                var overall = '';
                const d = new Date();
                var date = `${d.getFullYear()}-${d.getMonth()+1}-${d.getDate()}`;
                if (response.overall_stats && Array.isArray(response.overall_stats)) {
                    response.overall_stats.forEach(function(item) {
                        overall += `<div class="dateval"><p>Date <span>:</span></p><h5>${date}</h5></div>
                                   <div class="dateval"><p>Total no of order <span>:</span></p><h5>${item.orders_count}</h5></div>
                                   <div class="dateval"><p>Order Value <span>:</span></p><h5>${item.total_order_value}</h5></div>`;
                    });
                }
                $("#overall_data").html(overall);

                // 2. Process State Data
                var statedate = '';
                if (response.state_data && Array.isArray(response.state_data)) {
                    response.state_data.forEach(function(item) {
                        statedate += `<div class="box-field">
                                        <h4 id='token_sate' data-state_token='${item.state_token}'>${item.state_name}</h4> 
                                        <div class="orderval"><p>Order Value <span>:</span></p><h5 class="amount">INR </h5></div>
                                      </div>`;
                    });
                }
                $("#state").html(statedate);

                // 3. Process Sidebar State Data
                var sidebarHtml = '';
                if (response.sidebar_statedata && Array.isArray(response.sidebar_statedata)) {
                    response.sidebar_statedata.forEach(function(item, i) {
                        sidebarHtml += `<li class='project-menu'>
                                            <a href="javascript:void(0)" class="greenline1 sidebar-link ${i==0 ? 'active-sidemenu':''}" id='state_click' data-token="${item.token}">
                                                <span>${item.state_name}</span>
                                            </a>
                                        </li>`;
                    });
                }
                $('#li_state').html(sidebarHtml);

                // 4. Process Total Leave Count
                var leaveHtml = '';
                if (response.leave_count && Array.isArray(response.leave_count)) {
                    response.leave_count.forEach(function(item) {
                        leaveHtml += `<p>Total no of leave <span>:</span></p><h5>${item.total_count_leave}</h5>`;
                    });
                }
                $('#all_rep_leave').html(leaveHtml);
            });
        });

                
                $(document).on('click','#state',function(e){
                    const state = e.target.closest('.box-field');
                    const stateName = state.querySelector('#token_sate');
                    const amount = state.querySelector('.amount');
                    console.log(state,stateName);
                    var token = $(stateName).attr('data-state_token');
                    var data = {
                        "state_token" :token
                    };
                    var json_data = JSON.stringify(data);
                    // console.log(json_data);
                    $.ajax({
                            type : 'POST',
                            dataType : 'JSON',
                            url : api_path + "/admin/individual_state_amount.php",
                            data : json_data,
                    }).done(function(datas){
                            
                            amount.textContent='';
                            
                            datas.forEach(function(itme,index){
                                // console.log(itme.state_amount);
                            //     html += ` <div class="orderval  ">
                            //       <p>Order Value <span>:</span></p>
                            //      <h5>INR ₹${itme.state_amount}</h5>
                            //  </div>`;
                            amount.textContent = '₹'+itme.state_amount;
                             
                            });
                            // $(amount_box).append(html);
                            
                    });
                    //return false;
                });

                $(document).on('click','#ind_rep',function(){
                    var rep_token = $(this).attr('data-sales_rep_token');
                    var reptoken = {
                        "type" : "sales_details",
                        "rep_token" : rep_token
                    }
                    let json_data = JSON.stringify(reptoken);
                        // console.log(json_data);
                        $.ajax({
                            type : 'POST',
                            dataType : 'JSON',
                            url: api_path + "/admin/rep_sales_details.php",
                            data:json_data,
                        }).done(function(repdata){
                                 console.log("repdatas",repdata);
                                var html = '';
                                repdata.deatils.forEach(function(item,index){
                                    // console.log(item);
                                    html += `
                                    <div class="orderval">
                                        <p>Mobile Number <span>:</span></p>
                                        <h5>${item.mobile_number}</h5>
                                    </div>
                                    <div class="orderval">
                                        <p>Total no of order <span>:</span></p>
                                        <h5>${item.shop_count}</h5>
                                    </div>
                                    <div class="orderval">
                                        <p>Order Value <span>:</span></p>
                                        <h5>${item.total_amount}</h5>
                                    </div>`;    
                                });
                                repdata.total_shop_read.forEach(function(item,index){
                                    html +=`<div class="orderval">
                                        <p>Total Shop <span>:</span></p>
                                        <h5>${item.total_shop_count}</h5>
                                    </div>`
                                });
                                repdata.order_taken_total.forEach(function(item,index){
                                    html += `<div class="orderval">
                                        <p>Total Shop Order<span>:</span></p>
                                        <h5>${item.total_shop_order}</h5>
                                    </div>`
                                });
                                repdata.total_take_order_no_order_read.forEach(function(item,index){
                                        html +=`<div class="orderval">
                                        <p>Shop closed/No order <span>:</span></p>
                                        <h5>${item.type_count}</h5>
                                    </div>` 
                                });
                                $("#details").html(html);
                        });

                        var reptoken1 = {
                        "type" : "allocate_distributor",
                        "rep_token" : rep_token
                    }
                    let json_data1 = JSON.stringify(reptoken1);
                        console.log(json_data);
                        $.ajax({
                            type : 'POST',
                            dataType : 'JSON',
                            url: api_path + "/admin/rep_sales_details.php",
                            data:json_data1,
                        }).done(function(repdata1){
                                console.log(repdata1);
                                var html = '';
                                var html1 = '';
                                repdata1.distributor_data2.forEach(function(item,index){
                                    
                                    html += `<p>District <span>:</span>${item.region_name}</p>`
                                    
                                })
                                //distributor_name
                                repdata1.distributor_data.forEach(function(item,index){
                                    // console.count("hai",item.region_name);
                                   html += `
                                   
                                   <div class="dealerdetail_2" style="display: block;">
                                        <h5>Distributor Name</h5>
                                        <div id="">
                                          <h5>${item.distributor_name}</h5>
                                                
                                        </div>
                          
                                   </div> `
                                });
                                //distributor_Area
                                repdata1.distributor_data1.forEach(function(item,index){
                                  html +=  `<div class="dealerdetail_2" style="display: block;">
                                    <h5>Area Name</h5>
                                    <div id="">
                                    <h5>${item.area_name}</h5>
                                            
                                    </div>
                                
                                </div>`
                                });
                                // //distributor_region
                                // repdata1.distributor_data1.forEach(function(item,index){})
                                
                                $("#distributor").html(html);
                                // $("#distributor").html(html1);
                        });
                        
                })

                
            function initMap() {
                var option = {
                    zoom: 6,
                    center : { lat: 13.768015, lng: 77.707550 }
                }
                var map = new google.maps.Map(document.getElementById("map-canvas"),option);
                
                var data = {"type" : "all_sales_rep_latlong"};
                var json_data = JSON.stringify(data);
                // let json_data1 = JSON.stringify(reptoken1);
                console.log(json_data);
                var arr = [];
                
                $.ajax({
                    type : 'POST',
                    dataType : 'JSON',
                    url: api_path + "/admin/latlang.php",
                    data:json_data,
                }).done(function(res_data){
                        console.log("res_data",res_data);
                        var h = new Date().getHours();
                        var m = new Date().getMinutes();
                        var js_date = `${h}:${m}`;
                        
                        
                        res_data.data.forEach(function(item,index){
                            arr.push({
                                coord: { 'lat': parseFloat(item.lat), 'lng': parseFloat(item.lang) },
                                rep_schedule_token: item.schedule_token,
                                rep_token: item.rep_token,
                                img: {
                                    url: item.rep_image,
                                    scaledSize: new google.maps.Size(50, 50),
                                    labelOrigin: new google.maps.Point(25, 65)
                                },
                                rep_name: item.rep_name,
                                area_name: item.area_name
                            });
                        });
                        console.log(arr.length);

                        for (let i = 0; i < arr.length; i++) {
                            var element = arr[i];
                            setdata(element);
                        }
                        function setdata(props){
                            
                            var marker = new google.maps.Marker({
                                map,
                                position: props.coord,
                                icon: props.img,
                                animation: google.maps.Animation.DROP,
                            });

                            var infoWindow = new google.maps.InfoWindow({
                                content: `<div style="text-align:center; padding:5px; font-family: sans-serif;">
                                            <div style="font-size:14px; font-weight:700; color:#333; margin-bottom:5px; text-transform: uppercase;">${props.rep_name}</div>
                                            <div style="font-size:12px; color:#555; background:#eef2f7; border-radius:15px; padding:4px 10px; display:inline-block; border:1px solid #d1d9e6;">${props.area_name || "N/A"}</div>
                                          </div>`
                            });

                            marker.addListener("mouseover", function() {
                                infoWindow.open(map, marker);
                            });

                            marker.addListener("mouseout", function() {
                                infoWindow.close();
                            });

                        google.maps.event.addListener(marker,"click",function(){
                            infoWindow.open(map, marker);
                            map.panTo(this.getPosition());
                                map.setZoom(13);
                                var rep_schedule_token = props.rep_schedule_token;
                               var rep_token = props.rep_token;
                               var data_name = {
                                "type" : "rep_name",
                                "rep_token" : rep_token
                               }
                               var json_data7 = JSON.stringify(data_name);
                                console.log('json_data7',json_data7);
                                $.ajax ({
                                    type : "POST",
                                    dataType : "JSON",
                                    url : api_path + "/admin/latlang.php",
                                    data:json_data7,
                                }).done(function(named_data){
                                        console.log('named_data',named_data);
                                        var date_arr = [];
                                        named_data.name_data1.forEach( function(item){
                                            console.log(item.rep_name);
                                            date_arr.push(item.rep_name);
                                        });
                                        for (let index = 0; index < date_arr.length; index++) {
                                            const element12 = date_arr[index];
                                            repname(element12)
                                        }
                                            function repname(element12){
                                        var infowindow12 = new google.maps.InfoWindow({
                                            content: element12,
                                            ariaLabel: "Uluru",
                                            
                                        });
                                        infowindow12.open({
                                                anchor: marker,
                                                map,
                                            });
                                        
                                    }
                                            
                                });

                               //shops latlangs
                               var data1 = {
                                    "type" : "shop_latlang",
                                    "rep_token" : rep_token
                                }
                                var json_data1 = JSON.stringify(data1);
                                console.log('json_data1',json_data1);
                                var shop_arr = [];
                                $.ajax({
                                        type : "POST",
                                        dataType : "JSON",
                                        url : api_path + "/admin/latlang.php",
                                        data:json_data1,
                                }).done(function(shop_res_data){
                                    // console.log(shop_res_data);
                                    shop_res_data.rep_shop_lat_data.forEach(function(item,index){
                                        // console.log("haiai",typeof );
                                        // console.log(item);
                                        // var latlng1 = new google.maps.LatLng(item.lats);
                                        // console.log(latlng1);
                                       
                                        var lat = item.lats.split(',')[0];
                                        var lang = item.lats.split(',')[1];
                                        
                                        shop_arr.push({coords :{'lat': parseFloat(lat), 'lng': parseFloat(lang)} ,meters : 10,rep_schedule_token : item.shop_name});
                                    });
                                    for (let index = 0; index < shop_arr.length; index++) {
                                        var element_data = shop_arr[index];
                                        shops(element_data);
                                    }
                                    function shops(param) {
                                        var shop_image = {
                                            url : "assets/shop.png",
                                            scaledSize : new google.maps.Size(50, 50),
                                        };
                                        var shop_maker = new google.maps.Marker({
                                            map : map,
                                            icon : shop_image,
                                            position : param.coords,
                                            animation: google.maps.Animation.DROP,
                                        });

                                        const cityCircle = new google.maps.Circle({
                                        strokeColor: "#FF0000",
                                        strokeOpacity: 0.8,
                                        strokeWeight: 2,
                                        fillColor: "#FF0000",
                                        fillOpacity: 0.35,
                                        map,
                                        center: param.coords,
                                        radius : param.meters,
                                        });
                                    }
                                });

                                // sales rep latlangs 

                                var data = {
                                    "type" : "particulor_rep_latlang",
                                    "rep_schedule_token"  : rep_schedule_token,
                                    "rep_token" : rep_token
                                }
                                var json_data = JSON.stringify(data);
                                // console.log(json_data);
                                var array_lat = [];
                                $.ajax({
                                        type : "POST",
                                        dataType : "JSON",
                                        url : api_path + "/admin/latlang.php",
                                        data:json_data,
                                }).done(function(res_data1){
                                    //  console.log(res_data1);
                                     var image = {
                                    url: 'assets/green.svg',
                                    scaledSize : new google.maps.Size(35, 35),
                                    
                                };  
                                var image1 = {
                                     url: 'assets/blue.svg',
                                    scaledSize : new google.maps.Size(30,30),
                                    
                                };    
                                    res_data1.data1.forEach(function(item,index){
                                        if (item.type == '2') {
                                           
                                        array_lat.push({coords : {'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang)},rep_lat:item.rep_lat,rep_lang:item.rep_lang,rep_schedule_token : item.rep_schedule_token,rep_token : item.rep_token,img :image});
                                            
                                        }else if(item.type == '3'){
                                        array_lat.push({coords : {'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang)},rep_lat:item.rep_lat,rep_lang:item.rep_lang,rep_schedule_token : item.rep_schedule_token,rep_token : item.rep_token,img :image});
                                        }
                                        else{
                                        array_lat.push({coords : {'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang)},rep_lat:item.rep_lat,rep_lang:item.rep_lang,rep_schedule_token : item.rep_schedule_token,rep_token : item.rep_token});
                                        // img :image1
                                        }
                                    })
                                    var polyarrays = [];
                                    for (let i = 0; i < array_lat.length; i++) {
                                        var elements = array_lat[i];
                                        // console.log("jaj",elements);
                                        polyarrays.push(elements.coords);
                                        setlatlang(elements)
                                        
                                    }
                                    
                                    function setlatlang(elements){
                                        
                                        var marker1 = new google.maps.Marker({
                                        map:map,
                                        icon : elements.img,
                                        position:elements.coords,
                                        animation: google.maps.Animation.DROP,
                                        });
                                        const flightPath = new google.maps.Polyline({
                                                path: polyarrays,
                                                geodesic: true,
                                                strokeColor: "#0587FA",
                                                strokeOpacity: 1.0,
                                                strokeWeight: 2,
                                            });

                                            flightPath.setMap(map);

                                            
                                            google.maps.event.addListener(marker1,"click",function(){
                                                    var lat = elements.rep_lat;
                                                    var lang = elements.rep_lang ;  
                                                    var data = {
                                                    "type" : "lat_lang_date_and_time",
                                                    "lat"  : lat,
                                                    "lang" : lang
                                                }
                                               
                                                var json_data2 = JSON.stringify(data);
                                                console.log("lat",json_data2);
                                                $.ajax ({
                                                    type : "POST",
                                                    dataType : "JSON",
                                                    url : api_path + "/admin/latlang.php",
                                                    data:json_data2,
                                                }).done(function(date_data){
                                                        console.log(date_data);
                                                        var date_arr = [];
                                                        date_data.read_date_lang.forEach( function(item){
                                                            console.log(item.date_time);
                                                            date_arr.push(item.date_time);
                                                        });
                                                        for (let index = 0; index < date_arr.length; index++) {
                                                            const element1 = date_arr[index];
                                                            date(element1)
                                                        }
                                                            function date(element1){
                                                        var infowindow = new google.maps.InfoWindow({
                                                            content: element1,
                                                            ariaLabel: "Uluru",
                                                           
                                                        });
                                                        infowindow.open({
                                                                anchor: marker1,
                                                                map,
                                                            });
                                                        
                                                    }
                                                            
                                                });
                                         })
                                    }

                                })
                                
                        });

                    } 
                    

                });      
        }
        // window.initMap = initMap;

        // =================individule state data

        $(".sidebar-menu").on("click","#state_click",function(){ 
                var option = {
                    zoom: 6,
                    center : { lat: 13.768015, lng: 77.707550 }
                }
                
                var map = new google.maps.Map(document.getElementById("map-canvas"),option);                    
                        var state_token = $(this).attr('data-token');
                    if (state_token == 0) {
                         $(".detailofdealer").hide();
                         $(".dealerdetail").hide();
                         $(".listofstate").show();
                         window.location.reload();
                    }
                    else{
                        $(".listofstate").hide();
                        $(".detailofdealer").show();
                        $(".dealerdetail").show();
                        
                        $("#hide_class").hide();
                        
                        
                        let statetoken = {
                            "state_token" : state_token 
                        };
                       let json_data = JSON.stringify(statetoken);
                        $.ajax({
                            type : 'POST',
                            dataType : 'JSON',
                            url: api_path + "/admin/individual_state_rep.php",
                            data:json_data,
                        }).done(function(res_repdata){
                            console.log("res_repdata",res_repdata);
                                var html = '';
                                res_repdata.individual_state_rep_read.forEach(function(item,index){
                                    
                                    //  if(res_repdata.status_code == '400'){
                                    //     html +=` `;
                                    // }else if(res_repdata.status_code == '200'){
                                        html += `<li id= 'ind_rep' data-sales_rep_token = '${item.rep_token}'>${item.rep_name}</li>`;
                                    // }
                                   
                                });
                                
                                $("#rep").html(html);
                        });
                        //praticular state order and amount details
                        let statetoken2 = {
                            "type" : "particular_state_order_value",
                            "state_token" : state_token 
                        };
                       
                        var json_data2 = JSON.stringify(statetoken2);
                        $.ajax({
                                type : "POST",
                                dataType : "JSON",
                                url : api_path + "/admin/live_tracking_state.php",
                                data:json_data2
                        }).done(function(result_data){
                            // console.log(result_data);
                            var overall = '';
                            const d = new Date();
                          var date = `${d.getFullYear()}-${d.getMonth()+1}-${d.getDate()}  ${d.toLocaleTimeString().replace(/:\d+ /, ' ')}`;
                            result_data.particular_state_order_read.forEach(function(item) {
                                        overall += `<div class="dateval">
                                                <p>Date <span>:</span></p>
                                                <h5>${date}</h5>
                                            </div>
                                            <div class="dateval">
                                                <p>Total no of order <span>:</span></p>
                                                <h5>${item.count_order}</h5>
                                            </div>
                                            <div class="dateval">
                                                <p>Order Value <span>:</span></p>
                                                <h5>${item.total_order_value == null ? '-': item.total_order_value}</h5>
                                            </div>`
                                });

                                    $("#overall_data").html(overall);
                        });

                        //particular sales rep lat lang
                
                        
                    let statetoken1 = {
                            "type" : "particular_state_latlang",
                            "state_token" : state_token 
                        };
                        let json_data1 = JSON.stringify(statetoken1);
                    $.ajax({
                            type : 'POST',
                            dataType : 'JSON',
                            url : api_path + "/admin/latlang.php",
                            data:json_data1,
                    }).done(function(get_data){
                                console.log("get_data",get_data);
                                var aar = [];
                                
                                var h = new Date().getHours();
                                var m = new Date().getMinutes();
                                var js_date = `${h}:${m}`;
                                
                                get_data.stmt_state_lat_data.forEach(function(item,index){
                                    // console.log('img',item.rep_image);
                                    var date_times = new Date(item.date_time);
                                    var db_time = `${date_times.getHours()}:${date_times.getMinutes()}`;
                                    
                                    if (db_time == js_date) {
                                        
                                        aar.push({
                                            coord: { 'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang) },
                                            rep_schedule_token: item.rep_schedule_token,
                                            rep_token: item.rep_token,
                                            img: {
                                                url: item.rep_image,
                                                scaledSize: new google.maps.Size(50, 50),
                                                labelOrigin: new google.maps.Point(25, 65)
                                            },
                                            rep_name: item.rep_name,
                                            area_name: item.area_name
                                        });
                                    }
                                    else if (db_time < js_date) {
                                        aar.push({
                                            coord: { 'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang) },
                                            rep_schedule_token: item.rep_schedule_token,
                                            rep_token: item.rep_token,
                                            img: {
                                                url: item.rep_image,
                                                scaledSize: new google.maps.Size(50, 50),
                                                labelOrigin: new google.maps.Point(25, 65)
                                            },
                                            rep_name: item.rep_name,
                                            area_name: item.area_name
                                        });
                                    }
                                });
                                for (let i = 0; i < aar.length; i++) {
                                    const element = aar[i];
                                    ind_state_rep_marker_fun(element);
                                }
                            function ind_state_rep_marker_fun(state_props){
                                
                                var ind_state_rep_marker = new google.maps.Marker({
                                map,
                                position:state_props.coord,
                                icon: state_props.img,
                                animation: google.maps.Animation.DROP,
                                });

                                var infoWindow = new google.maps.InfoWindow({
                                    content: `<div style="text-align:center; padding:5px; font-family: sans-serif;">
                                                <div style="font-size:14px; font-weight:700; color:#333; margin-bottom:5px; text-transform: uppercase;">${state_props.rep_name}</div>
                                                <div style="font-size:12px; color:#555; background:#eef2f7; border-radius:15px; padding:4px 10px; display:inline-block; border:1px solid #d1d9e6;">${state_props.area_name || "N/A"}</div>
                                              </div>`
                                });

                                ind_state_rep_marker.addListener("mouseover", function() {
                                    infoWindow.open(map, ind_state_rep_marker);
                                });

                                ind_state_rep_marker.addListener("mouseout", function() {
                                    infoWindow.close();
                                });

                                //particular state sales rep shop lat lang

                                google.maps.event.addListener(ind_state_rep_marker,"click",function(){
                                    map.panTo(this.getPosition());
                                    map.setZoom(13);
                                    var rep_schedule_token = state_props.rep_schedule_token;
                                    var rep_token = state_props.rep_token;
                                    console.log("rep_token",rep_token);
                                    var data1 = {
                                    "type" : "shop_latlang",
                                    "rep_token" : rep_token
                                }
                                var json_data1 = JSON.stringify(data1);
                                console.log(json_data1);
                                var shop_arr = [];
                                $.ajax({
                                        type : "POST",
                                        dataType : "JSON",
                                        url : api_path + "/admin/latlang.php",
                                        data:json_data1,
                                }).done(function(shop_res_data){
                                    console.log(shop_res_data);
                                    shop_res_data.rep_shop_lat_data.forEach(function(item,index){
                                        var lat = item.lats.split(',')[0];
                                        var lang = item.lats.split(',')[1];
                                        shop_arr.push({coords :{'lat': parseFloat(lat), 'lng': parseFloat(lang)} ,meters : 100,rep_schedule_token : item.shop_name});
                                    });
                                    for (let index = 0; index < shop_arr.length; index++) {
                                        var element_data = shop_arr[index];
                                        shops(element_data);
                                    }
                                    function shops(param) {
                                        var shop_image = {
                                            url : "assets/shop.png",
                                            scaledSize : new google.maps.Size(50, 50),
                                        };
                                        var shop_maker = new google.maps.Marker({
                                            map : map,
                                            icon : shop_image,
                                            position : param.coords,
                                            animation: google.maps.Animation.DROP,
                                        });
                                        const cityCircle = new google.maps.Circle({
                                        strokeColor: "#FF0000",
                                        strokeOpacity: 0.8,
                                        strokeWeight: 2,
                                        fillColor: "#FF0000",
                                        fillOpacity: 0.35,
                                        map,
                                        center: param.coords,
                                        radius : param.meters,
                                        });
                                    }
                                });

                            //particular state sales rep lat lang

                                    var data = {
                                    "type" : "particulor_rep_latlang",
                                    "rep_schedule_token"  : rep_schedule_token,
                                    "rep_token" : rep_token
                                }
                                var json_data = JSON.stringify(data);
                                // console.log(json_data);
                                var array_lat = [];
                                $.ajax({
                                        type : "POST",
                                        dataType : "JSON",
                                        url : api_path + "/admin/latlang.php",
                                        data:json_data,
                                }).done(function(res_data1){
                                    // console.log(res_data1.data1);
                                    res_data1.data1.forEach(function(item,index){
                                        array_lat.push({coords : {'lat': parseFloat(item.rep_lat), 'lng': parseFloat(item.rep_lang)},rep_schedule_token : item.rep_schedule_token,rep_token : item.rep_token});
                                    })
                                    var polyarrays = [];
                                    for (let i = 0; i < array_lat.length; i++) {
                                        var elements = array_lat[i];
                                        // console.log("jaj",elements);
                                        polyarrays.push(elements.coords);
                                        setlatlang(elements)
                                        
                                    }
                                    
                                    function setlatlang(elements){
                                        var image = {
                                    url: 'assets/red.svg',
                                    scaledSize : new google.maps.Size(30, 30),
                                    
                                };   
                                        var marker1 = new google.maps.Marker({
                                        map:map,
                                        icon : image,
                                        position:elements.coords,
                                        animation: google.maps.Animation.DROP,
                                        });
                                        const flightPath = new google.maps.Polyline({
                                                path: polyarrays,
                                                geodesic: true,
                                                strokeColor: "#0587FA",
                                                strokeOpacity: 1.0,
                                                strokeWeight: 2,
                                            });

                                            flightPath.setMap(map);
                                    }

                                })

                                })
                            }  
                            
                        });  
                        
                    }
                
                 });
        // markersData variable stores the information necessary to each marker
        // var markersDataLeft = [
        // {
        //     lat: 55.696032, 
        //     lng: 12.552076,
        //     name: "Idrætsplads 1",
        //     address1:"Stevnsgade 26-34",
        //     address2: "",
        //     image: "data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMSEhUSEhMWFhUVFRUVFRUVFxcXFRcVFxYWFhUXFRUYHSggGBolHRUVITEhJSkrLi4uFx8zODMsNygtLisBCgoKDg0OGhAQGy0lHR0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKy0tLS0tLS0tLS0tKy0tLf/AABEIALcBEwMBIgACEQEDEQH/xAAbAAABBQEBAAAAAAAAAAAAAAACAAEDBAUGB//EAEMQAAEDAQUEBgcHAgMJAAAAAAEAAhEDBBIhMVEFQWGBBhNxkaGxFCJSksHR8BUyQnKCouEzYkPS8SMkY5OjssLT4v/EABkBAQEBAQEBAAAAAAAAAAAAAAEAAgMEBf/EACIRAQADAAEEAwADAAAAAAAAAAABAhEDEhMhURQxQQRhof/aAAwDAQACEQMRAD8A9La5pEeajqNQQkAvq5jw6fq9Cia4gwUMpnOStO+iMwo2MnsT3inDDon6RhWa0wFIKmEpvs9xyViz7OOE4cFm1qR+tRFkTKZO5WrPSAzVltCFG6hiuM311iuJC0KqahlNaJCrtrBVa+FNllxUlErP9KkwFYoVkzWYhRaJa1NyMlVKdVEaq881dokqrVWeFOXqJ6cCs9Vnq28KBzFqBKq5AWK2KKTaS31MYp9WipiFebST+jhHUekrK6cFcFNVqTIUzamMrEy1Ai3FSBRF6AvQU7nqvUegdUUL6yoAar1UqPRVaqrPeutYc5JzkF5Rl6i67tW2Vq8kqjbSDqmR1QemXWWbZ5fjMBXBs0N49qKyXxmCFfIwXn5OW2/ZpSuMn7LBE5IDswggxhotcYKKrXVHNdrt1Y9WiA6Ig96u2enuz7UFoF7tVihUjArd7TNWa1yVptMAZJOhKmUNZwXn/XZE8hA+FWr2kBVn2peivHMuc3hJaagGCyn0RemeSG1VjMyqb6p1Xt4+KYh5r8kNei5m5PI3LFa8jGVPTr4ymeERyw1rxRscSq1N4O9XKTl57Rj0VnTyVLcKWCnY9cbS6QquolCKatvqBRF6zpA2km6pSComdUUjAIXQhc9QuqKSQlCXqu+qonVU4NWi9RvqKo6soX10xWRNll9VQPrKu6qo5K6RRibJH1FC96PqidyY0CulaSxN0JKpWm0hpOByzAJGm5adKgXZLI2iLoxcG55icccAcMZCOaIirXF5sibaGkTeHI/yksCrTfeN0uIkwZdrxSXze9L2dD328iUNJ0qVMxjlAXiVA6gp3OVWrWxWq7+CTdTCZ7VE+ugFoXaIlnwme90YKKhecTfw4J22gJGsE/XjFhWixtIyWZ9nuO+FqNrBA8aLdL2r4ZtStmPV2c4cRqoqlhK27xyUdWy3sZgrtXnt+uVuGPxzj6JBgomUCtd+zCTmpm7NC7T/ACK59uUcE6jsdgbmZWjSoNG5DTowjK8V7zaft7K1iPwZaEDgEDnqGpUWYhrSeVE6ohqPVWoV0isMTZM+0AJekBZteVEXOz3LvHBEw4TzTE+Wk+0BQvrKnTY5xwBKv2SwPvAuiFW4q1+5UctrfUIHVFE562zYWzJH12IK1kYdyxFqNzWzDmUbLI47lq2aysaZhX2YKtyRH0a0mftz7NnP0WjYtmhpxx04LSc4KLrVieWZhqOOD1aIAWPa6Z0BGoPHeP5WpVrLE2nVcASAdDljpiZx5bxosxaYM1iUFa1NbESYwcGB14DDE3cogYnceC5TbFoBeRfwkZxGORJhWLXb2MFxzDIMFwF4AR94vP3TOEwM+7mbSWucRdMOEkkycTuAwjLNePm5Jn9enjri0+oJzI3eqSG4YSBPNJVzQf8A6zMbt6S8vXLt0w9/eyckTcM0VOIwTholevfx48A+nKrPspV5MqLzBxkVbI5Vn0XBbxdCB4BG5dY5JHS59wIQyVo2loG5Ytr2pRZgarJ0DgT7okrpFmZhcFQKQVeK5mv0gpj7oc7ldH7sfBVR0ie4wymCdwBNQnk2CmbV9iIt6dl1iNtcrnrJ6fUgig1o1e0s7w54Pgtux2C0/wCL1QGrC8n3SPis9VfbWSlNdP6QrLdmauPIKVuzmDMT2lE3qclT9KSFQnIE8losoNGTQOMKQLHc9NdLL6l5yaeeHmn9CdvgLTvJijuSeiGY7Zx3u8P5QHZg9o+C07spFiu5Y9FWQdmtG8nu+SkfRaRF0QtHqpTOop7tvY7cMmlRDRA1UwerTqCiqUI3J7kz9joiPpEaijc9J4UFTj3haiwmB30Qqqo58cRqjaZyWvtlK6qoH10FUFQRqtRXWZsN9oVeo+cZx3aBE5gVevhnlr81vpY6nL9IqxBwGY0wGBHLM6rnbM/HHKcO3vmAdNTxXW7T2eXt9d0jMkRLeZ/DlkuUdYy15bOeMR2xJC+Xz1mLbL38c7HgTxOOPIAjvhJX6dnJAxSXmdsexMe4KenVcvNKO3rUxt3r3Hi4Mc73rsqnarbUqf1Kj38HOJHdML6c2ifx4Yq9Ttm2aFP79ZjTpeF73RisS0dN7Oz7t+p+VsD95C89PZCErBdja+n7zhToNHF7i79oA81jWnpVa3/4gYNKbWjxMu8VjZ/HQdqt7G2dVtNTq6LZA+/Ud91vbx4fxJpQWm0uf/VqPfJyc5zpOgBJ8FsbK6KWmsAYFFhyLx60cGD5rtdg9E6Nm9ci/U9t2Mfl0+slu55KTltn9CaDINQuqu/uMN9xsA85XR2SxMpi7TY1g0aAB4KyGp0atCGorqRSCkSaE6SAFMUZTAJOhDUrqOEJeBmR3q06V1CWpnWlg/E3vCjNupj8U9gKNUanuprirHabND3D5oH7TG5p5lWrythiiqBUqm037g3nJ+Kq/atTRvcfmrWo1eqUlWdRj5KE7UdvYO8hEdrznT/d/C1FhMIK9HRZznlpw5hXqm0W+y4dxVHaFrYR6mJ7o7ZXWt2LVM60HNRh8lZjbW6cY7FdstqBwK9NLQ4WqsupSFkWqs9hzngcJ0I13LZL+1Yu1HSCBzBBwP1vWea05p4qxE4zqm0ZyIacJIndnhlrmsio0F8x24Zb/knc4ku/tw/ViT5EqFrsTzlfJ5bzL6HHELTGAiQ4eHxST0W4bt+up0KS443qYoSow4xOP1h8UJf9fRXu15Et1NGhA3k6DU/WKhYy8YAxPZ5q3ZbE6s8UKYmT6xg568MO4aFyo8pe6P7CfbHQ2W0gcXb3amfrQREj1KwWOlZqYpsAa0Dv1JWNZqdKxUgzOBiePwWeOkZqVG0mtEPJEiZkAkY6SAnPSdcKwf8AdcCBnBUge0bx3hZtmsoY2N+88VMKUI09K2bSz2ggdbWDf4FU+rQ9UjV0rfpzdD3IDtAbmnnCrlicUwArT0wKptF25o8So6lufuIHYPmguzioqjUacgXpdQ4Xj3D5JjWf7Tu8oaTcJ1+gndgo4idJOJKcNRsGE6/QSIQkbgiiE7UzypAkKOpVOYBPkudsW1K9dz3inDAbrBLcM5OJzM5/NaJtlo3U28y34K1K1s2y5pgYQrmx7cKwO5zcx25Fc1tomadRwANRgJE79/L+E3Rq3Xa7tLonxXTxMeGNmJ8u2dTUTmKdrgQCN4lC4Lm0pVKaz7UzeMD4Fa72qnWZJhaiRMMS0MnEZqk6vGPeFrV6d08N6xdpUSMQusWYmrVsO07wuu/S7UaHilaqggfOCOwgLmKFqiQTEGQiNpkRTxl2UXj62gPYO9FuacEUjUgJi0EwIdIjMkt/+deSyrE8l2OsK4Kjoqh8YNbhcY0ghxEYNBnE9ixNj2gFzp1wXktE2da36Yb4fG5JVnPxx8z8CnXDHo1pCwPuk3fwkzwHrHLcACeS0+jexL9ZnXA3TeluUkNLgC4Gcc8ln1tv0SxzA/HqyM2wQ4XCM997xXSdD69+pTcDN5jidP6cfwvZEvNhxVY4BzbNSpzIi4DhAyMDDEjkns9q6qTTp02E53WxOM4wdVNbdlMst1jHVHB155NSo6oQXHENLsm4fdGGJWfVeulfEZImFPbe03vIa7JgERORnVLofTNS0B/4WE9+U98BZW1SS+63MhonQS6SV1nQ54pODfwkRz3fHvWvzGf13VxIskdqOg+RKkXM9Uq1zPDLDI6Thrml1cQNeHnorJUVKoSXzENdAjS6048ZJUuqUDacns801ZhLRhBMYHMTqrjGwnhWHqU32cgCATkN2A1xVSrRkhuvlvWwoxS9Yu4QrF1Mx7DOAnHdGHHFRVmSQNSthtIKq6j6xP1ijGonVKoDGA7Agcr1VirPbOGuCCjLYaOOKq1ASSMIII45GVo2oiYVJ4mYzgx2nAeJUmFsQQzQXn9we5o8A1SbJtdSrTD6tF1FxLgabiHEAGAZGGKHZtMgRuvPH7j8lehTDlekw+4PZBjsk/ysvozTJNR+riB+n1fMFafSupEE7muOH5jA4lbXQ/ZYpMZeiWsLj+YDP3itVnDLVslEtaAf9OCle0yMcBmIz57kROKG8skLwoKLJc46DzP8FWgEBETx+H+qizrXRlYtqpfgP6fkukexU69IZ6b0xIeb7Zo9WZOvgs3Z9tPWAQTJiAuj6Y0vVvAOIdk6JBxOW/ccclzhYKVPAf7SqYGobvI+syqY1j6lerW43XANzAGGOTg7joud2c+KnPwK2rPZzAAHcorVsN7jea1084wXOsdJtE2aV3SeYk96St0dmVbrbzIJAJBLQQSJylOuE5v27RMZ9FRoU2GWsuxkWhjfJqvWa2dW69TL2ux9Zrmh2Ocm4s7rD/b7o+EJg8zMAjhIjsx855YrHds9fYq6Crt57h6xe46uLXearO2lOYd3AeIcsoOGjubwfANHmnlv93ujzvFHev7/ANa7FPTRolgJIa0TiSamJJ1xOKu09oXcnMB4Pk+LVgOaPabzD/g2PFIA7i332jwJnwR3b+z2KenRu6QVwfVrYaA0o/c2VYp9J7RueOb6Q8yuU6t+hPYJHgmLXDce5Xdv7XYo7AdKrTul3ZDh+0pDpZVBnHcTIdEgAZchmuNjWO9p8AZU7bS4fjPYC4judAT3rD41HYDp28Zlvj8VKzp27Vvh8lxrdoP4H9FNp94CULrbP4RzLz5OA8E9+3sfFr6dy3pzrHe1St6bcB3j5Lz/ANL/ALGHtDvO8l6R/wAOl3P/AM6vkWHxKvRW9NJ/COSd3SxucGdAPLH5LzV1YH/Do/8AU/8AYo7xmQ2n2DrvMVU/IsviVeks6VtcTNNzRum5jya8oh0hp6HuH+ZecelO9gcnvHmSjFuduYP+Y75BPfZ+K9GO3KZ17h81BV22Jhrb2R+81uRyxM6LhG2x2kcyf/IKX0t2E4DXADvc+Exzif4rsrJaWgesQ03iYvB2eeI7SrbbQw/jbzIHmvPztDjP5Qc+JcR4ShG0H7mwOLiT5hHyB8T+27tkg1qYcBcFS89xJN4AlzW0w0G9nJGHgukbtFkgzm2NNDEZ7tFwAt79DOoKL7SqDcfFXyoPw59vQW2phxvt7wPNN6Qz22e8PmvP27VfvB7ypPtQ+04cyn5MD4lneOtA3Pb7wUPWXsnNPYQfJcT9qH2z3ofT3e0e8q+TB+JZ2b6rshHgjpWW+L1S6WAONyQbxHtDQY4bznkFxrbed58Ujb+Ku/DPxrOtt7/95dBIaymxoaJDS4lznEjeYuYnLmsq3UGOeXmm0kwZIbOQHwWO62zvnkCnG0jGBn9P8Inl0diYbNFucDSIACZ7iNJ4gLEqWu9n5FC1wj7pI3CT4DJZnkiGo4bS2gHn2fdCSyBb3NwbUqNAyAe8AcgcEldfGO1ZmBp9l3bBjvTxxHvA+AMqqHk44HnPjCla9cnsSgDXuB+ICaBxPbDfGXeSAuTEoKS8NO8k+UJi/sHIH/ulRlya+opA86nsBIHcMEyC8mLkId5IvUYKcPRpyRh3FKUEpjCNOJZSvcUnWcj73q/mIae0NOJ5Aob7RvLvyiG+86CD+kpyVsDvIqdJzjDQSQJIaCTHYFEa5/C1o4n1j3H1T7qF7y4Q4kjSfVHY3IIyDspi0DNzRzvcobMHgYSBG4E9sNHcJkcwoAQiDkaUpqHdA/LgeTj6w70BOM7+OJ5nemvJpRJiIFeTh/HvQ3kggjDkhUOg7kEjilPFBGa51QGodUMcUrqCe+kHJBiMNUji8iDuxOyoRh4Is9Ow/NWrAg8E/WnhywQ3eCWe7zVsrpgTaplWqT5CrsJzhSl/EBZmwmuQcs+sEk3W8PFJXVLn0wpm2uM3wypxe2Hc6jC155uSv0jmKjDwu1G8mm4Wjtc5VAnhezXCFsUJ/p1Kb90Xurd3Vbsng0uUdopvpn/aNcycr7S2eyRjyVe6FNZrQ+nhTe5oOYa4hp/M3J3MI8NeTXklYpVr+BoseRn1bSx3dShvMtKKpSoxPWFjvYJZWnh1lOLvYWBGejuKqdK+0bnO4mGDuF4kc2pded11v5Rj2hzpcORCsOpG0iRIHq+1k3m44eKH1Rm4djRePfgw8nFQO9YySSdXEk95TgI8Lyl60fhbPF5Me6yCD+ohI137nFv5YZyN0AnnKjTI30cO2mBknATSlKy0dJK8hJURSleQymQR3kxdxQSlKkMkpgSgJTSgikpXkIKRKFow5GHKEIkStlM2qpW1AqrVI1RTSnUdR7QWgEkkSYY6GmYi9kThPNSMEqMDa7dJHiEz2OGQnu81Iymd6ma6AhSiYHHQdqVx2+D3qR9TihFXVZlAIP0CkrIqj6JSVjGz6Ykqc2Zw+8Ln5yGHk0+seQKi9MfHqm4NGAMkaEtgu5kqBoGi9vh5dWpYM3F3BghvvvxHuJvSR+FjRxd655h3qftCgCdGtJK1Vz8HEkaE4DsbkOQQBNKSCe8nxTBMXKWjCUoLyUoa0d5IlBKaVHUkpryCU15C1JeTSgDk0ow6IuTyhQkoWpC5CXISUi1S0QKdR3UYRJ00pSnKV1GLTgogUwaiajGhAI2oCpGMVhgTWqbIYfXJIBORKsOk2od4Se6VFkcVJ1oRKMHcSkXcUL3jz+pUR7ViTo4GvgkgulJGMs4VIUjakpJL2vFEiDkrydJDRpTSkkrCe8lKSSlBJSkkpo0pXkkkIxKRcmSUglycO8EkkIQSlJJH6dEUgUkk4tFKcJJLLcHupEJJIaPCNqSSCnaApQ1MkpDAScUklALn6/UKMkFJJUmAmnxSLCkksygFp1SSSWTr/9k=",
        //     postalCode: "2200 København" // don't insert comma in the last item of each marker
        // },
        // {
        //     lat: 55.682725, 
        //     lng: 12.531919,
        //     name: "Idrætsplads 2",
        //     address1:"Nyelandsvej 21-19",
        //     address2: "",
        //     image:"data:image/jpeg;base64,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",
        //     postalCode: "2000 Frederiksberg" // don't insert comma in the last item of each marker
        // },
        // {
        //     lat: 55.687081, 
        //     lng: 12.462096,
        //     name: "Idrætsplads 3",
        //     address1:"Grønlunds Alle 10",
        //     address2: "",
        //     image: "data:image/jpeg;base64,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",
        //     postalCode: "2610 Rødovre" // don't insert comma in the last item of each marker
        // } // don't insert comma in the last item
        // ];

        // // if HTML DOM Element that contains the map is found...
        // if (document.getElementById('map-canvas')){ 
        
        //     // Coordinates to center the map
        //     var myLatlng = new google.maps.LatLng(55.696032, 12.552076);
        
        //     // Other options for the map, pretty much selfexplanatory
        //     var mapOptions = {
        //         zoom: 12,
        //         center: myLatlng,
        //         mapTypeId: google.maps.MapTypeId.ROADMAP
        //     };
        
        //     // Attach a map to the DOM Element, with the defined settings
        //     var map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
        
        // // a new Info Window is created
        //     infoWindow = new google.maps.InfoWindow();
            
        //     // Event that closes the Info Window with a click on the map
        //     google.maps.event.addListener(map, 'click', function() {
        //         infoWindow.close();
        //     });

        // }

        // // Finally displayMarkers() function is called to begin the markers creation
        // displayMarkers(map);

        // function displayMarkers(map) {
        // var markersData;
        // var map;
        // markersData = markersDataLeft;
        //     map = map;
        
        // // this variable sets the map bounds according to markers position
        // var bounds = new google.maps.LatLngBounds();
        
        // // for loop traverses markersData array calling createMarker function for each marker 
        // for (var i = 0; i < markersData.length; i++){

        //     var latlng = new google.maps.LatLng(markersData[i].lat, markersData[i].lng);
        //     var name = markersData[i].name;
        //     var address1 = markersData[i].address1;
        //     var address2 = markersData[i].address2;
        //     var image = markersData[i].image;
        //     var postalCode = markersData[i].postalCode;

        //     createMarker(map, latlng, name, address1, address2, image, postalCode);

        //     // marker position is added to bounds variable
        //     bounds.extend(latlng);  
        // }
        
        // // Finally the bounds variable is used to set the map bounds
        // // with fitBounds() function
        // map.fitBounds(bounds);

        
        // }

        // // This function creates each marker and it sets their Info Window content
        // function createMarker(map, latlng, name, address1, address2, image, postalCode){
        
        
        
        // var marker = new google.maps.Marker({
        //     map: map,
        //     position: latlng,
        //     title: name
        // });

        // // This event expects a click on a marker
        // // When this event is fired the Info Window content is created
        // // and the Info Window is opened.
        // google.maps.event.addListener(marker, 'click', function() {
            
        //     // Creating the content to be inserted in the infowindow
        //     var iwContent = '<div id="iw_container">' +
        //             '<div class="iw_title">' + name + '<img src="' + image +'" width="150" class="infoimage" />' +'</div>' +
        //         '<div class="iw_content">' + address1 + '<br />' +
        //         address2 + '<br />' +
        //         postalCode + '</div></div>';
            
        //     // including content to the Info Window.
        //     infoWindow.setContent(iwContent);

        //     // opening the Info Window in the current map and at the current marker location.
        //     infoWindow.open(map, marker);
        // });
        // }

        </script>
    </body>

    </html>
<?php
}
mysqli_close($link);
?>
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
        <title>Home</title>
        <link rel="shortcut icon" href="assets/favi.png">
        <!-- bootstrap css  -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <!-- css files -->
        <link rel="stylesheet" href="css/fonts.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/common.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/header.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/mediaquery.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/custom-table.css<?php echo $js_cache_string; ?>">
        <link rel="stylesheet" href="css/home.css<?php echo $js_cache_string; ?>">


        <script src="js/jquery.min.js<?php echo $js_cache_string; ?>"></script>
        <!-- js file -->
        <script src="js/header.js<?php echo $js_cache_string; ?>"></script>
        <!-- jquery CDN -->
        <script src="js/bootstrap.min.js<?php echo $js_cache_string; ?>"></script>
        <!-- datatable -->
        <script src="js/datatables.min.js<?php echo $js_cache_string; ?>"></script>
        <script src="js/sweetalert.min.js<?php echo $js_cache_string; ?>"></script>
    </head>

    <body>
        <header id="main-dash-header" class="dash-header">
        </header>
        <main class="home-main">
            <section>
                <div class="flex-grid moduleselect">
        
                </div>
            </section>
        </main>
        <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
        <script>
        var verfication_code = "<?php echo $verification_code; ?>";
        var api_path = "<?php echo $api_path; ?>";

        var gl_admin_name = "<?php echo $cookie_admin_name; ?>";
        let token = "<?php echo $token; ?>";

        let value = {
            token : token
        }
        let data = JSON.stringify(value);
        if(token != ""){
         $.ajax({
                type: "POST",
                dataType: "json",
                url : api_path+"/admin/home_module_list.php",
                data: data,
                success:function(response){
                    if(response.length > 0){
                    let moduleList = "";
                    response.forEach(function(item,index){
                        moduleList +=`<div class="flex-box" data-value="${item.file_name}">
                                            <div class="home-widget-box">
                                                <img src="${item.image}" class="home-widget" alt="">
                                            </div>
                                            <div class="module-box">
                                                <span>${item.module_name}</span>
                                            </div>
                                        </div>`
                    })
                    $(".moduleselect").html(moduleList);
                }else{
                    swal({
                                title: "Error!",
                                text: response.message,
                                icon: "error",
                                button: "Ok",
                            });
                }
                }
         });
        }

        $(document).ready(function(){
            setTimeout(() => {
                $('body').on('click','.flex-box',function(){
               // $('.flex-box').on('click',function(){
            var url_link = $(this).attr('data-value');
            //window.open(url_link,'_self');
             if(url_link == "working"){
                
                swal("Work in progress!", "");
                
            }else{
                
                window.open(url_link,'_self');
            }
        });
            }, 500);
            
        });

            
        </script>

        <script>
            var gl_admin_name = "<?php echo $cookie_admin_name; ?>";
        </script>
    </body>

    </html>

<?php
}
mysqli_close($link);
?>
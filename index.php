<?php require_once 'stage/database_credentials.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="keywords" content="" />
    <meta name="description" content="">
    <!-- Primary Meta Tags -->
    <title>Power Soaps</title>
    <!-- ===== css ===== -->
    <link rel="shortcut icon" href="stage/assets/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.css" />
    <link rel="stylesheet" href="stage/fonts.css">
    <link rel="stylesheet" href="stage/login.css">
    <link rel="stylesheet" href="stage/login-mediaquery.css">

    <style>
        .mail_img {
            width: 24px;
            position: relative;
            top: 15px;
            left: 10px;
            z-index: 99;
        }

        .pass_img {
            width: 20px;
            position: relative;
            top: 15px;
            left: 10px;
            z-index: 99;
        }

        @media screen and (max-width:1175px) {
            .login-form {
                background-size: cover;

            }
        }
    </style>
</head>

<body>
    <div class="login-form">
        <form action="" class="form">
            <div class="login-logo">
                <img class="logo_big" src="stage/assets/svg/logo@2x.png" alt="logo">
            </div>
            <div class="lending-set">
                <a href="<?php echo BASE_URL; ?>admin_dashboard/login">
                    <div class="administor-set">
                        <div class="admin-img">
                            <img src="stage/assets/admin@2x.png" alt="admin">
                        </div>
                        <div class="cont-set">
                            <small>Power Soaps</small>
                            <p>Administrator</p>
                        </div>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>distributor_dashboard/login">
                    <div class="distributer-set">
                        <div class="distr-img">
                            <img src="stage/assets/distributor@2x.png" alt="di">
                        </div>
                        <div class="cont-set">
                            <small>Power Soaps</small>
                            <p>Distributor</p>
                        </div>
                    </div>
                </a>
            </div>
        </form>
    </div>
    <script src="stage/js/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-latest.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        var verfication_code = "<?php echo $verification_code; ?>";
        var api_path = "<?php echo $api_path; ?>";
//        $(".toggle-password").click(function() {
//            var id = this.classList[0];
//            $(this).toggleClass("fa-eye-slash fa-eye");
//            if ($('#' + id).attr("type") == "password") {
//                $('#' + id).attr("type", "text");
//            } else {
//                $('#' + id).attr("type", "password");
//            }
//        });

//        function login() {
//            $('#login_button').prop('disabled', true);
//            var user_email = $("#user_email").val();
//            var user_password = $("#user_password").val();
//            if (user_email != "" && user_password != "") {
//                var datas = {
//                    'user_email': user_email,
//                    'user_password': user_password,
//                    'dashboard_code': verfication_code
//                }
//                var json_data = JSON.stringify(datas);
//                $.ajax({
//                    type: "POST",
//                    dataType: "json",
//                    url: api_path + "/admin/login.php",
//                    data: json_data,
//                }).done(function(data) {
//                    $('#login_button').prop('disabled', false);
//                    if (data.code == 503) {
//                        swal(data.message);
//                    } else if (data.code == 201) {
//                        $("#user_password").val('');
//                        window.location.href = "home.php";
//                    }
//                });
//            } else {
//                $('#login_button').prop('disabled', false);
//                if (user_email == "" && user_password == "") {
//                    swal("Please enter Employee id/Email address and Password!");
//                } else if (user_email == "") {
//                    swal("Please enter Employee id/Email address!");
//                } else if (user_password == "") {
//                    swal("Please enter the Password!!");
//                }
//            }
//        }
    </script>
</body>

</html>
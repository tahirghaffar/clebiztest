
<!-- saved from url=(0036)https://app.clebiz.dk/ -->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="da-DK" lang="da-DK"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body cz-shortcut-listen="true">﻿﻿





<meta http-equiv="Content-Language" content="da">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<link rel="stylesheet" href="https://app.clebiz.dk/assets_old/login/css/b7fdc65bf39ca5aa7c146814f889de3a.css">

<link href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet">
<link href="https://app.clebiz.dk/assets_old/login/css/style.css" rel="stylesheet" type="text/css">

<link href="https://app.clebiz.dk/assets_old/login/img/favicon.ico" rel="shortcut icon">
<link href="https://app.clebiz.dk/assets_old/login/img/apple-touch-icon.png" rel="apple-touch-icon">
<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
@javascript  html5shiv respond.min
<![endif]-->

<script src="https://app.clebiz.dk/assets_old/login/js1/jquery.min.js"></script>
<script src="https://app.clebiz.dk/assets_old/login/js2/jquery-ui.min.js"></script>


<title>Clebiz login</title>






<!-- LOGIN KODE HTML -->

<div class="all-wrapper no-menu-wrapper light-bg">
    <div style="height:100px;"></div>
    <div class="row">
        <div class="col-md-4 col-md-offset-4">

            <div class="widget widget-blue">
                <div class="widget-title">
                    <h3 class="text-center"><i class="icon-lock"></i> Clebiz: Login</h3>
                </div>
                <div class="widget-content">
                    <form id="myform2" method="POST" action="{{ secure_url('/login') }}" role="form">

                        @csrf
                        <div class="form-group relative-w">
                            <input id="email" type="email" class="form-control" placeholder="E-mail" name="email" value="{{ $email }}" required autocomplete="email" autofocus>
                            <i class="icon-user input-abs-icon"></i>
                        </div>
                        <div class="form-group relative-w">
                            <input id="password" type="password" class="form-control" placeholder="Kodeord" value="{{ $password }}" name="password" required autocomplete="current-password">
                            <i class="icon-lock input-abs-icon"></i>
                        </div>


                        <button type="submit" class="btn btn-primary btn-rounded btn-iconed">
                            <span>Log ind</span>
                            <i class="icon-arrow-right"></i>
                        </button>


                        <br><br>
                        <ul  class="alerts-list">
                        </ul>


                    </form>
                </div>
                <script>
                    //document.getElementById('myform2').submit();
                </script>
            </div>
        </div>
    </div>
</div>


</body>
</html>
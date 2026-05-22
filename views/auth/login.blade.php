

<!-- saved from url=(0036)https://app.clebiz.dk/ -->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="da-DK" lang="da-DK"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body cz-shortcut-listen="true">﻿﻿




  
    <meta http-equiv="Content-Language" content="da"> 
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
      <link rel="stylesheet" href="{{ asset('/assets_old/login/css/b7fdc65bf39ca5aa7c146814f889de3a.css')}}">
    
      <link href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet">
      <link href="{{ asset('/assets_old/login/css/style.css')}}" rel="stylesheet" type="text/css">
    
      <link href="{{ asset('/assets_old/login/img/favicon.ico')}}" rel="shortcut icon">
      <link href="{{ asset('/assets_old/login/img/apple-touch-icon.png')}}" rel="apple-touch-icon">
      <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!--[if lt IE 9]>
        @javascript html5shiv respond.min
      <![endif]-->
        
          <script src="{{ asset('/assets_old/login/js1/jquery.min.js')}}"></script>
        <script src="{{ asset('/assets_old/login/js2/jquery-ui.min.js')}}"></script>
       
        
      <title>Clebiz login</title>
      <style>
          .close{
            display:none !important;
          }
        </style>  
    
    
    <script type="text/javascript">
      $(document).ready(function() {
              $('#btnLogin').click(function(){
                $('#hideAlert').hide();
                var email = $('#email').val();
                if(IsEmail(email)==false){
                  $('#hideAlert').show();
                  return false;
                }
                return true;
              });
      });

      function IsEmail(email) {
        var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if(!regex.test(email)) {
           return false;
        }else{
           return true;
        }
      }
    </script>
    
    <style type="text/css">
      .col-md-offset-4 {
        margin-left: 29%;
      }
    </style>
    <!-- LOGIN KODE HTML -->
    
    <div class="all-wrapper no-menu-wrapper light-bg">
      @if(!empty($stage) && $stage == 'newuser')
      <div style="height:10%;"></div>
      <div class="row">
        <div class="col-md-5 col-md-offset-4">
          <h3 style="font-weight: bold;">Velkommen til clebiz, din bruger er nu oprettet. </h3>
          Du vil inden for få minutter modtage en email med dine login oplysninger – tjek evt. din spam-mappe.<br><br>
          Første gang du logger ind, skal du benytte linket i mailen, hvorefter du vil blive bedte om at udfylde dine firma oplysninger.<br><br>
          Har du nogen spørgsmål, eller har du brug for assistance til at komme i gang – så sidder vi klar på chatten her <a class="" style="color: #6d6d6d;" href="https://clebiz.dk/support/" target="_blank">https://clebiz.dk/support/</a><br><br> 
        </div>
      </div>
      @else
      <div style="height:20%;"></div>
      @endif
      <div class="row">
        <div class="col-md-5 col-md-offset-4">
    
          <div class="widget widget-blue">
            <div class="widget-title">
              <h3 class="text-center"><i class="icon-lock"></i> Clebiz: Login</h3>
            </div>
            <div class="widget-content">
              <form method="POST" action="{{ route('login') }}" role="form">
                @csrf
                <div class="form-group relative-w">
                    @include('layouts.oldtemplate.alert')
                </div>
                <div class="form-group relative-w">
                  <input id="email" type="text" class="form-control" placeholder="E-mail" name="email"  value="{{ old('email') }}" autocomplete="email" autofocus>
                  <i class="icon-user input-abs-icon"></i>
                </div>
                <div class="form-group relative-w">
                  <input id="password" type="password" class="form-control" placeholder="Kodeord" name="password" required autocomplete="current-password">
                  <i class="icon-lock input-abs-icon"></i>
                </div>
                
                {{-- <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> --}}

                  <div class="form-group relative-w">
                      <div style="float: left;">
                        <button id="btnLogin" type="submit" class="btn btn-primary btn-rounded btn-iconed">
                            <span>Log på</span>
                            <i class="icon-arrow-right"></i>
                        </button>
                      </div>
                @if (Route::has('password.request'))
                    <div style="float: left;line-height: 17px; padding-left: 20px;"><br>
                                    <a class="" href="{{ route('password.request') }}">
                                        {{ __('Glemt kodeord?') }}
                                    </a>
                    </div>
                @endif
                <div style="float: right; text-align: center;">
                  <a class="" style="color: #6d6d6d;" href="https://clebiz.dk/priser/">
                                        Ikke bruger endnu?<br>Opret en gratis bruger her.
                                    </a>
                </div>
                      </div>
                      <br><br>
                        <ul  class="alerts-list">
                          <li id="hideAlert" style="display:none;">
                              <div class="alert alert-danger alert-dismissable">
                                  <i class="icon-remove-sign"></i> 
                                  Indtast venligst en gyldig e-mail. 
                                  
                              </div>
                          </li>
                          @error('email')
                            <li>
                                <div class="alert alert-danger alert-dismissable">
                                    <i class="icon-remove-sign"></i> 
                                    {{ $message }} 
                                    {{-- Der skete en fejl med dit login, kontroller kodeordet               --}}
                                </div>
                              </li>
                          @enderror
                          @error('password')
                            <li>
                                <div class="alert alert-danger alert-dismissable">
                                    <i class="icon-remove-sign"></i> 
                                    {{ $message }} 
                                    {{-- Der skete en fejl med dit login, kontroller kodeordet               --}}
                                </div>
                              </li>
                          @enderror
                        </ul>
                                      
                                           
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    </body></html>
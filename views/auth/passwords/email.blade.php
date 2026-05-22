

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
       
        
      <title>Clebiz reset password</title>
    
    
    
    
    
    
    <!-- LOGIN KODE HTML -->
    
    <div class="all-wrapper no-menu-wrapper light-bg">
      <div style="height:100px;"></div>
      <div class="row">
        <div class="col-md-4 col-md-offset-4">
    
          <div class="widget widget-blue">
            <div class="widget-title">
              <h3 class="text-center"><i class="icon-lock"></i>Nulstil adgangskode</h3>
            </div>
            <div class="widget-content"> <!-- {{ route('password.email') }} -->
              <form method="POST" action="{{ route('password.email') }}" role="form">
                @csrf
                <div class="form-group relative-w">
                    <label>Indtast din e-mail-adresse for at nulstille din adgangskode:</label>
                  <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="E-mail" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert" style="color: #b50200;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                @if(Session::has('status'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ Session::get('status') }}</strong>
                                    </span>
                                @endif

                </div>
                
                
                {{-- <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> --}}
                <button type="submit" class="btn btn-primary btn-rounded btn-iconed">
                <span>{{ __('Send link til nulstilling af adgangskode') }}</span>
                  <i class="icon-arrow-right"></i>
                </button>
                
    
                      <br><br>
                        <ul  class="alerts-list">
                        @if(session()->has('error'))
                            <li>
                                <div class="alert alert-danger alert-dismissable">
                                    <i class="icon-remove-sign"></i> 
                                    {{ session()->get('error') }}
                                    {{-- Der skete en fejl med dit login, kontroller kodeordet               --}}
                                </div>
                            </li>
                        @endif
                        </ul>
                                      
                                           
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    
    </body></html>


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
                    <h3 class="text-center"><i class="icon-lock"></i> {{ __('Vælg adgangskode') }}</h3>
                </div>
                <div class="widget-content">
                    <form method="POST" action="{{ route('password.update') }}" role="form">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <div class="form-group relative-w">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" readonly="readonly" required autocomplete="email" autofocus>

                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>

                        <div class="form-group relative-w">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="Ny adgangskode">

                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>

                        <div class="form-group relative-w">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required placeholder="Gentag ny adgangskode">
                        </div>


                        <button type="submit" class="btn btn-primary btn-rounded btn-iconed">
                            <span>{{ __('Indstil adgangskode') }}</span>
                            <i class="icon-arrow-right"></i>
                        </button>


                        <br><br>
                        <ul  class="alerts-list">
                            @if(isset($message))
                                <li>
                                    <div class="alert alert-danger alert-dismissable">
                                        <i class="icon-remove-sign"></i>
                                        {{ $message }}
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







<?php /* ?>

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Reset Password') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<?php */ ?>
@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/indstillinger') }}"> Indstillinger</a></li>
        <li class='current'><a class='current' href="{{ secure_url('/profil') }}"> Profil</a></li>
        <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('profil-logout-form').submit();"> {{ __('Log ud') }}</a></li>
        <form id="profil-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </ul>
</div>
</div>
<div class="main-content">
<!--<h2>Profil</h2>-->
@include('layouts.oldtemplate.alert')
<br /><br />
<div class="row">
    <div class="col-md-4 overblik">
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i> Stamdata</h3>
            </div>
            <div class="widget-content">
                <b>{{ $fetchCompany->c_name }}</b><br>
                <i>CVR: {{ $fetchCompany->c_cvr }}</i><br>
                {{ $fetchCompany->c_adress }}<br>
                {{ $fetchCompany->c_zip }} {{ $fetchCompany->c_city }}<br><br>
                <b>Telefon: </b>{{ $fetchCompany->c_phone }}<br>
                <b>E-mail: {{ $fetchCompany->c_email }}</b>
            </div>
        </div>
    </div>
    <div class="col-md-4 overblik">
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i> Opdater Navn</h3>
            </div>
            <div class="widget-content">
                <form method="post" action="{{ secure_url('/profil/meta_data') }}" id="meta_data">
                @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Fornavn</label>
                        <div class="col-md-8">
                            <input type="text" name="fornavn" id="fornavn" class="form-control" value="<?= $first_name; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Efternavn</label>
                        <div class="col-md-8">
                            <input type="text" name="efternavn"  class="form-control" value="<?= $last_name; ?>">
                        </div>
                    </div>
                    <input type="submit" value="Opdater Navn" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4 overblik">
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3>
                    <i class="icon-gear"></i>
                    @if($count_subscription > 0 && $fetchCompany->member_ship == 'pro')
                        Anmod om ændrings email
                    @else
                        Ret E-mail
                    @endif
                </h3>
            </div>
            <div class="widget-content">
            @if($count_subscription > 0 && $fetchCompany->member_ship == 'pro')
                <!--<form method="post" action="{{ secure_url('/abonnement/cancel') }}" id="emailForm">-->
            @else
              <!--<form method="post" action="{{ secure_url('/profil/email') }}" id="emailForm">-->
            @endif
            <form method="post" action="{{ secure_url('/profil/email') }}" id="emailForm">
            @csrf
            <div class="form-group">
                <label class="col-md-4 control-label">E-mail</label>
                <div class="col-md-8">
                    <input type="text" name="email" class="form-control"  value="{{ Auth::user()->email }}">
                </div>
            </div>
            <input type="hidden" value="profil" name="ret_url"/>
            <input type="hidden" value="2" name="cancel_reason"/>
            <input type="submit" value="Ret email" name="submit" class="col-md-12 btn btn-primary btn-lg" />
            <!--@if($count_subscription > 0 && $fetchCompany->member_ship == 'pro') 
                                            Anmod om ændrings email
                                        @else
                                            Ret email
                                        @endif-->
                </form>
            </div>
        </div>	
    </div>
    <div class="col-md-4 overblik">
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i> Ret kodeord</h3>
            </div>
            <div class="widget-content">
                <form method="post" action="{{ secure_url('profil/password') }}" id="passwordForm">
                @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Kodeord</label>
                        <div class="col-md-8">
                            <input type="password" name="password" id="password" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Gentag</label>
                        <div class="col-md-8">
                            <input type="password" name="confirm_password"  class="form-control">
                        </div>
                    </div>
                        <input type="submit" value="Ret kodeord" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>
        </div>	
    </div>
</div>
<style>
.error{
    color: red;
}
</style>

        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
        
<script>

$(document).ready(function() {
    

    $("#meta_data").validate({
		rules: {
			
			fornavn: "required",
			efternavn: "required",
			
		},
	});
		$("#passwordForm").validate({
		rules: {
			
			password: {
				required: true,
				minlength: 5
			},
			confirm_password: {
				required: true,
				minlength: 5,
				equalTo: "#password"
			},
			
		},
	});
	$("#emailForm").validate({
		rules: {

			email: {
				required: true,
				email: true
			},
		},
	});	
		
	
});
</script>
</div>
@endsection
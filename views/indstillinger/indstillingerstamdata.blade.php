@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/indstillinger') }}"> Se indstillinger</a></li>
        <li><a href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></li>
        <li class='current'><a class='current'  href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></li>
        <li><a href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></li>
        <li><a href="{{ secure_url('/indstillinger/medarbejder') }}"> Tilføj medarbejder</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret virksomhedsinformation</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/indstillinger/stamdata') }}" id="priForm">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Firma navn</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="firma" value="{{ $fetchCompany->c_name }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">CVR nr.</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="cvr" value="{{ $fetchCompany->c_cvr }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Adresse</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="adresse" value="{{ $fetchCompany->c_adress }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Postnummer</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="postnummer" value="{{ $fetchCompany->c_zip }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">By</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="by" value="{{ $fetchCompany->c_city }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Firma telefon nr.</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="telefon" value="{{ $fetchCompany->c_phone }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Firma E-mail</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="email" value="{{ $fetchCompany->c_email }}">
                        </div>
                    </div>
                    <input type="submit" value="Ret virksomhedsinformation" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<style>
.error{
    color:red;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {

$("#priForm").validate({
    rules: {
        firma: "required",
        cvr: "required",
        adresse: "required",
        telefon: "required",
        by: "required",
        postnummer: {
            required: true,
            minlength: 4,
            maxlength: 4
        },
        email: {
            required: true,
            email: true
        },
    },
});

$('#priForm').dumbFormState({ 
    persistPasswords : false, // default is false, recommended to NOT do this
    persistLocal : false, // default is false, persists in sessionStorage or to localStorage
    skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
    autoPersist : true, // true by default, false will only persist on form submit
});

$('#priForm').submit(function(e) {
    $('#priForm').dumbFormState('remove');
    remove_all = window.setTimeout(function () { $('#priForm').dumbFormState('remove'); }, 250);
});

});
</script>
@endsection
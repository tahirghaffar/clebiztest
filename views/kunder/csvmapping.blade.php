@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/kunder') }}"> Se kunder</a></li>
        <li><a href="{{ secure_url('/kunder/opret') }}"> Opret kunde</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Slettes og er</h2>
@include('layouts.oldtemplate.alert')
<div class="alert alert-success">
<a class="close" data-dismiss="alert" href="#">×</a>
<h5><strong>Bemærk:</strong> Her kan du matche dine kolonner med de prædefinerede kolonner i clebiz, så alle dine oplysninger er på det rigtige sted. Juster din .CSV fil  så de passer til clebiz' kolonnedata. </h5>
</div>
    <div class="row">
        <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="widget widget-orange">
                <form method="post" class="widget-content" action="{{ secure_url('kunder/imported') }}" id="priForm">
                    <div class="widget-title">
                        <h3><i class="icon-gear"></i> .CSV kolonnepatch </h3>
                    </div>
                    @csrf
                    <div class="widget-content">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                        <h4><b>CSV-overskrifter</b></h4>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                        <h4> <b>Kolonnedata</b> </h4>
                                </div>
                            </div>
                        </div>
                        <hr/>
                        @foreach($csv_headings as $csv_header)
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        {{ $csv_header }}
                                        <input type="hidden" name="csv_headings[]" value="{{ strtolower($csv_header) }}" />
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <select name="fields[]" class="form-control">
                                            <option value=""> - Ignorer - </option>
                                            @foreach($headings as $index => $tbheader)
                                                <option value="{{ $index }}" 
                                                @if($csv_header == $tbheader) 
                                                selected 
                                                @endif
                                                > {{ $tbheader }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr/>
                        @endforeach
                    </div>
                    <br/>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <a href="{{ secure_url('kunder') }}" class="btn btn-default btn-lg pull-left" >
                                <i class=" icon-circle-arrow-left"></i> Tilbage </a>
                        </div>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                            <center>
                                <input type="submit" class="btn btn-primary btn-lg" value="Godkend">
                            </center>
                        </div>
                    </div>
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
	$(document).ready(function() {
	$("#priForm").validate({
		rules: {

			adresse: "required",

			by: "required",
			postnummer: {
				required: true,
				minlength: 4,
				maxlength: 4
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
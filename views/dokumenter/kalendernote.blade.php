@extends('layouts.oldtemplate')

@section('content')
<style type="text/css">
    .fc-header h2{
        font-weight: 600 !important;
    }
</style>

<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/kalender') }}"> Se  kalender</a></li>
        <li class='current'><a href="{{ secure_url('/kalendernote') }}"> Tilføj påmindelse</a></li>
    </ul>
</div>
</div>

<div class="main-content">
@php
//include('layouts.oldtemplate.alert')
@endphp
<div class="row ">
    <div class="col-lg-12 col-md-12 col-sm-12">

<?php
$kunder = DB::table('kunder')->where('company_id','=',$fetchCompany->id)->where('deaktiveret','=',0);
if (auth()->user()->role === 'salg') {
		$kunder->where('salg_assign_user_idFk', auth()->user()->id);
}
$kunder =$kunder->get();
$besked = session('message','');
?>

@if(strlen($besked) >= 2)
<div class="alert alert-info alert-dismissable">
  <i class="icon-lightbulb"></i> <strong>{{ $besked }}</strong> 
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
</div>
@endif

<br/><br/>

<div class="row">
	<div class="col-md-12 overblik">
		<div class="widget widget-orange">
          <div class="widget-title">

            <h3><i class="icon-gear"></i> Tilføj påmindelse</h3>
          </div>
          
          <div class="widget-content">
          	  
		<form method="post"  class="widget-content" action="" id="priForm">
        @csrf
		<div class="form-group">
		<select  id="form_select">
          
          <option value="">Vælg kunde</option>
          @foreach($kunder as $k)
          @if(!empty($k->navn))
          	<option value="{{ $k->id }}">
					{{stripslashes($k->navn) }}
          	</option>
              @endif
          	@endforeach
          </select>
          </div>
          <div id="form" style="display:none">
              	<div class="form-group" >
	                <label class="col-md-4 control-label">Prioritet</label>
	                <div class="col-md-8">
	                	<select name="prioritet" class="form-control">
	                		<option value="Meget lav">Meget lav</option>
	                		<option value="Lav">Lav</option>
	                		<option value="Normal">Normal</option>
	                		<option value="Høj">Høj</option>
	                		<option value="Meget høj">Meget høj</option>
	                	</select>
						
	                </div>
              	</div>
              	
             
              	<div class="form-group">
	                <label class="col-md-4 control-label">Dato</label>
	                <div class="col-md-8">
						 	<div class="input-group">
			                  <input type="text" name="dato" class="form-control datepicker " autocomplete="off">
			                  <span class="input-group-addon"><i class="icon-calendar"></i></span>
			                </div>
	                </div>
              	</div>
              	<div class="form-group">
	                <label class="col-md-4 control-label">Tidspunkt</label>
	                <div class="col-md-8">
						<div class="input-group">
		                  <input type="text" name="tidspunkt" class="form-control timepicker" autocomplete="off">
		                  <span class="input-group-addon"><i class="icon-time"></i></span>
		                </div>
	                </div>
              	</div>
              	<div class="form-group">
	                <label class="col-md-4 control-label">Note</label>
	                <div class="col-md-8">
						<textarea name="note" rows="5" class="form-control"></textarea>
	                </div>
              	</div>
              	
              	<input type="hidden" name="kalendernote" value="1">
              	<input type="submit" value="Tilføj påmindelse" name="submit" class="col-md-12 btn btn-primary btn-lg" />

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
<script type="text/javascript" src="{{ asset('/assets_old/page/js/datatable.js')}}"></script>
<script type="text/javascript" src="{{ asset('/assets_old/page/js1/jquery-ui-1.9.2.custom.min.js')}}"></script>
<script type="text/javascript">

        $('#form').hide();
    	$('#form_select').change(function() {
            console.log("wl")
  	 		if(this.value !=''){
  	 			var url='{{ secure_url("/kalender/submitKalenderEvent") }}/'+this.value;
  	 			$("form").attr("action",url);
  	 			//alert(url);
  	 			$('#form').show();
  			}else{
  				$('#form').hide();
  			}
		});

	$(document).ready(function() {
	$("#priForm").validate({
		rules: {
			dato: "required",
			tidspunkt: "required",
			note: "required",
		},
	});

	$('.datepicker').datepicker({
		format: 'dd-mm-yyyy',
		weekStart: 1,
		
	});
	$('.icon-calendar').click(function() {
		$('.datepicker').focus();
	});
	$('.timepicker').timepicker({ 'timeFormat': 'H:i:s',  'step': 15});
	$('.icon-time').click(function() {
		$('.timepicker').focus();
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



    </div>
</div>


</div>

@endsection
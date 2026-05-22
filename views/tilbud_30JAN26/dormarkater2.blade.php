@extends('layouts.oldtemplate')
@section('content')
<style type="text/css">
	#div_sticker{
		margin-left: 10px;
		width: 100%;
    	overflow: auto;
	}
	#print_sticker{
		display: none;
	}
	@media print {
		.pCheckBox{
			visibility: hidden !important;
		}
	}
	@media only screen and (min-width: 200px) and (max-width: 1024px) {
        #div_sticker{
			margin-left: 0px;
		}
    }
    #submit_loader{
		text-align: center; 
		font-weight: bold;
		font-size: 15px;
		height: 200px;
		padding-top: 55px;
	}
	#sticker{
		min-height: 200px;
	}
</style>
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class='current'><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
        <li><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Dørmærkater</h2>
@include('layouts.oldtemplate.alert')
<div class="row ">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="widget widget-orange">
            <div class="widget-title">
				<h3><i class="icon-gear"></i> lave dørmærkater</h3>
			</div>
            <div class="widget-content">
                <div id="alert"></div>
                <form id="frmSticker" method="post">
                @csrf
                    <div class="row">
						<div class="col-lg-8 col-md-8 col-sm-8">
							<label>
								Tilbud
							</label>
							<input type="text" name="tilbud" id="tilbud" class="form-control" readonly="" value="{{ (isset($title) && !empty($title)) ? $title : '' }}">
						</div>
					</div>
					<br/>
                    <div class="row">
						<div class="col-lg-8 col-md-8 col-sm-8">
							<div class="form-group">
				              	<label>Oprettelses dato</label>
				              	<div class="input-group">
				                	<input type="text" name="dato" id="dato" class="form-control datepicker " value="{{ date('d.m.Y') }}">
				                	<span class="input-group-addon">
				                		<i class="icon-calendar"></i>
				                	</span>
				              	</div>
				            </div>
			            </div>
					</div>
                    <hr/>
                    <div class="row">
						<div class="controls">
							<div class="col-lg-3 col-md-3 col-sm-3">
								<label class="radio"> 
									<input type="radio" class="days" name="daysno" value="5"> 5 Dage 
								</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3">
								<label class="radio"> 
									<input type="radio" class="days" name="daysno" value="6"> 6 Dage 
								</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3">
								<label class="radio"> 
									<input type="radio" class="days" name="daysno" value="7"> 7 Dage 
								</label>
							</div>
						</div>
					</div>
                    <div class="row" style="display: none;">
						<div class="controls">
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="monday" name="days[0]" value="1"> Mandag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="tuesday" name="days[1]" value="2"> Tirsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="wednesday" name="days[2]" value="3"> Onsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="thursday" name="days[3]" value="4"> Torsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="friday" name="days[4]" value="5"> Friday  
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="saturday" name="days[5]" value="6"> Lørdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="sunday" name="days[6]" value="7"> Søndag 
								</label>
							</div>
						</div>
					</div>
                    <hr/>
                    <div class="row">
						<div id="alert_msg" style="display:none;" class="alert alert-danger alert-dismissable"></div>
						<input type="button" id="show_sticker" class="col-md-12 btn btn-primary btn-lg " name="show_sticker" value="Vis dørmærkater">
						<input type="hidden" id="export" name="export" value="0">
						<input type="hidden" id="id" name="id" value="{{ $id }}">
						<input type="hidden" id="gemmes" name="gemmes" value="">
						<div id='divHiddenCodeFields'>
							
						</div>
					</div>
                </form>
                <div id="sticker" style="display:none;">
                    <div id="submit_loader">
						<div>Indl&#230;ser</div>
					  	<div><img src="{{ secure_url('/assets_old/images/ajax-loader2.gif') }}" style="background: transparent;"></div>
					</div>
                    <div class="row" id="div_sticker"></div>
                    <hr/>

                    <form method="post" action="{{ secure_url('/tilbud/table') }}">
                    @csrf
                    <div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<input type="submit" id="submitHent" class="col-md-12 btn btn-primary btn-lg " name="" value="Hent dørmærkater">

							<input type="hidden" name="tilbud" id="tilbud2" class="form-control" readonly="" value="{{ (isset($title) && !empty($title)) ? $title : '' }}">
							<input type="hidden" name="dato" id="dato2" class="form-control" value="{{ date('d.m.Y') }}">
							<input type="hidden" id="daysno" name="daysno" value="">
							<div class="row" style="display: none;">
						<div class="controls">
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="monday2" name="days[0]" value="1"> Mandag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="tuesday2" name="days[1]" value="2"> Tirsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="wednesday2" name="days[2]" value="3"> Onsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="thursday2" name="days[3]" value="4"> Torsdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="friday2" name="days[4]" value="5"> Friday  
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="saturday2" name="days[5]" value="6"> Lørdag 
								</label>
							</div>
							<div class="col-lg-2 col-md-2 col-sm-2">
								<label class="checkbox inline">
									<input type="checkbox" id="sunday2" name="days[6]" value="7"> Søndag 
								</label>
							</div>
						</div>
					</div>
							<input type="hidden" id="checkbox_value" name="checkbox_value" value="">

							<input type="hidden" id="export2" name="export" value="0">
							<input type="hidden" id="id2" name="id" value="{{ $id }}">
							<input type="hidden" id="gemmes2" name="gemmes" value="">
							<div id='divHiddenCodeFields2'>
								
							</div>
						</div>
						<!-- <div class="col-lg-6 col-md-6 col-sm-12">
							<a href="#" id="btnPrint"><input type="button" class="col-md-12 btn btn-success btn-lg " name="" value="Udskriv klistermærke"></a>
						</div> -->
					</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row" id="print_stricker"></div>
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script type="text/javascript" src="{{ asset('/assets_old/page/js1/jquery-ui-1.9.2.custom.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('/assets_old/page/js2/jquery-ui.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('/assets_old/page/js/datatable.js')}}"></script>
<script>
$(document).ready(function() {
	$('.datepicker').datepicker({
	    	format: 'dd.mm.yyyy',
	    	weekStart: 1,
		});
});
		$('#submitHent').on('click', function(){
		// var selectDays = document.getElementsByClassName('ch_day');
		// var txt = "";
		// var i;
		// for (i = 0; i < selectDays.length; i++) {
		// 	if (selectDays[i].checked) {
		// 		txt = txt + i + ":" + selectDays[i].value + ",";
		// 	}
		// }
		//  alert(txt);
		var total = "";
		var i=0;
		$('.ch_day:checked').each(function() {
    		if(i == 0)
    		{

    			total += $(this).attr("indexvalue")+':'+$(this).val();
    		}
    		else
    		{
    			total += ","+$(this).attr("indexvalue")+':'+$(this).val();
    		}
    		i++;
  		});
  		$('#checkbox_value').val(total);
		// alert(total);
		// console.log(total);
		// return false;
	});

	$('.days').on('click', function(){
		var radVal = $(this).val();
		if(radVal == 5){
			$("#monday").prop('checked', 'checked');
			$("#tuesday").prop('checked', 'checked');
			$("#wednesday").prop('checked', 'checked');
			$("#thursday").prop('checked', 'checked');
			$("#friday").prop('checked', 'checked');
			$("#saturday").prop('checked', false);
			$("#sunday").prop('checked', false);

			$("#monday2").prop('checked', 'checked');
			$("#tuesday2").prop('checked', 'checked');
			$("#wednesday2").prop('checked', 'checked');
			$("#thursday2").prop('checked', 'checked');
			$("#friday2").prop('checked', 'checked');
			$("#saturday2").prop('checked', false);
			$("#sunday2").prop('checked', false);
		}
		else if(radVal == 6){
			$("#monday").prop('checked', 'checked');
			$("#tuesday").prop('checked', 'checked');
			$("#wednesday").prop('checked', 'checked');
			$("#thursday").prop('checked', 'checked');
			$("#friday").prop('checked', 'checked');
			$("#saturday").prop('checked', 'checked');
			$("#sunday").prop('checked', false);

			$("#monday2").prop('checked', 'checked');
			$("#tuesday2").prop('checked', 'checked');
			$("#wednesday2").prop('checked', 'checked');
			$("#thursday2").prop('checked', 'checked');
			$("#friday2").prop('checked', 'checked');
			$("#saturday2").prop('checked', 'checked');
			$("#sunday2").prop('checked', false);
		}
		else if(radVal == 7){
			$("#monday").prop('checked', 'checked');
			$("#tuesday").prop('checked', 'checked');
			$("#wednesday").prop('checked', 'checked');
			$("#thursday").prop('checked', 'checked');
			$("#friday").prop('checked', 'checked');
			$("#saturday").prop('checked', 'checked');
			$("#sunday").prop('checked', 'checked');

			$("#monday2").prop('checked', 'checked');
			$("#tuesday2").prop('checked', 'checked');
			$("#wednesday2").prop('checked', 'checked');
			$("#thursday2").prop('checked', 'checked');
			$("#friday2").prop('checked', 'checked');
			$("#saturday2").prop('checked', 'checked');
			$("#sunday2").prop('checked', 'checked');
		}
		$('#export').val(0);
		$('#daysno').val(radVal);
		$('#export2').val(0);
		$('#show_sticker').show();
		$('#sticker').hide();
		$('#div_sticker').html("");
	});

	$('#dato').on('click', function(){
		$('#export').val(0);
		$('#export2').val(0);
		$('#show_sticker').show();
		$('#sticker').hide();
		$('#div_sticker').html("");
	});

	$("#monday,#tuesday,#wednesday,#thursday,#friday,#saturday,#sunday").on('change', function(){
		$('#export').val(0);
		$('#export2').val(0);
		$('#show_sticker').show();
		$('#sticker').hide();
		$('#div_sticker').html("");
	});

	$("#all").click(function () {
	    $('.check').not(this).prop('checked', this.checked);
	});

	

	function myTimer() {
	  var d = new Date();
	  document.getElementById("alert").innerHTML = d.toLocaleTimeString();
	}
	$('#show_sticker').on('click', function(){
		// $dayval=0;
		// if($('#monday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#tuesday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#wednesday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#thursday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#friday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#saturday').prop("checked") == true){
		// 	$dayval=1;
		// } else if($('#sunday').prop("checked") == true){
		// 	$dayval=1;
		// }
		var days = $("input[name='daysno']:checked").val();
		if(days == null){
			//alert('Please select any day');
			$('#alert').html('<label style="color: #ff0000"><b>Fejl:</b> Vælg et vilkårligt antal dage</label>');
			setTimeout(function(){
				$('#alert').html('');
			}, 3000);
			//$('#alert').html('<label style="color: #ff0000"><b>Error:</b> Vælg en hvilken som helst dag</label>');
			//$('#alert').html(myVar);
			return false;
		}
		$('#sticker').show();
		$('#submit_loader').show();
		$(this).hide();
		var codeField = '';
		var codeField2 = '';
		$('#divHiddenCodeFields').html(codeField);
		$('#divHiddenCodeFields2').html(codeField2);
        @foreach($codes as $i=>$info)
			codeField = codeField + '<input type="hidden" name="codes[]" id="code_{{ $i }}" value="{{ (isset($info) && !empty($info)) ? $info : '' }}" class="hiddenCodes">';
			codeField2 = codeField2 + '<input type="hidden" name="codes[]" id="code_second_{{ $i }}" value="{{ (isset($info) && !empty($info)) ? $info : '' }}" class="hiddenCodes">';
		@endforeach
		@foreach($codes as $i=>$info)
			codeField = codeField + '<input type="hidden" name="hiddenCodes[]" id="hiddenCode_{{ $i }}" value="{{ (isset($info) && !empty($info)) ? $info : '' }}" class="hiddenCodes">';
			codeField2 = codeField2 + '<input type="hidden" name="hiddenCodes[]" id="hiddenCode_second_{{ $i }}" value="{{ (isset($info) && !empty($info)) ? $info : '' }}" class="hiddenCodes">';
		@endforeach
		$gemme_str = "";
		<?php
		$gemme_index = 0;
		?>
		@foreach($gemmes as $i=>$gemme)
			@if($gemme_index == 0)
				$gemme_str = $gemme_str + '{{ (isset($gemme) && !empty($gemme)) ? $i : '' }}';
			@else
				$gemme_str = $gemme_str + ',{{ (isset($gemme) && !empty($gemme)) ? $i : '' }}';
			@endif
			<?php
			$gemme_index++;
			?>
		@endforeach
    
        
		$('#divHiddenCodeFields').html(codeField);
		$('#divHiddenCodeFields2').html(codeField2);
		$('#gemmes').val($gemme_str);
		$('#gemmes2').val($gemme_str);
		var dato_val = $('#dato').val();
		$('#dato2').val(dato_val);
		// var url = window.location.href;
        var url = '{{ secure_url("/tilbud/table2/".$id) }}';
       
		$.ajax({
			type: 'POST',
			url: url,
			data: $('#frmSticker').serialize(),
			success: function (data) {
               // console.log(data);
                //console.log('Submission was successful.');
				//console.log(data);
				if(data != '' && data != null && data != undefined && data != NaN)
				{
					$('#export').val(1);
					$('#export2').val(1);
					$('#div_sticker').hide();
					$('#div_sticker').html(data);
					setTimeout(function(){
						$('#submit_loader').hide();
						$('#div_sticker').show();
					}, 3000);
				}
				else
				{
					setTimeout(function(){
						$('#sticker').hide();
						$('#submit_loader').hide();
						$('#show_sticker').show();
						$('#alert_msg').html('<i class="icon-check-sign"></i> Optegnelser er ikke tilgængelige');
						$('#alert_msg').show();
						// $('#alert_msg').fadeOut(5000);
					}, 3000);
				}
                // $('#print_stricker').html(data);
                // $('#print_stricker').hide();
                //$('.hiddenCodes').val('');
            },
            error: function (data) {
                console.log('An error occurred.');
                console.log(data);
            },
		});
	});

	// $("#btnPrint").click(function(){
	// 		$('#print_stricker .pCheckBox').hide();
	// 		$("#print_stricker").printMe();
	// 	});
</script>
<!-- <script src="{{ asset('/assets/js/jquery-printme.min.js')}}"></script> -->
@endsection
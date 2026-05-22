@extends('layouts.oldtemplate')
@section('content')

@if($fetchCompany->member_ship == 'pro')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js" defer></script>
@endif
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
            <li><a href="{{ secure_url('/indstillinger') }}"> Se indstillinger</a></li>
            <li><a href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></li>
            <li><a href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></li>
            <li class='current'><a class='current' href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></li>
            <li><a href="{{ secure_url('/indstillinger/medarbejder') }}"> Tilføj medarbejder</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret Stamdata</h2>
@include('layouts.oldtemplate.alert')
    @if($fetchCompany->member_ship == 'pro')
        <div id="alert_msg"></div>
    @endif
    <div class="row">
        <div class="col-md-12">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/indstillinger/prisertilbud/opret') }}" id="secForm">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Timepris</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="timeloen" class="form-control"  value="{{ (isset($tilbud->timeloen) ? $tilbud->timeloen : 0) }}">
                                <span class="input-group-addon">kr.</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Materiale procent</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="materiale" class="form-control"  value="{{ (isset($tilbud->materiale) ? $tilbud->materiale : 0) }}">
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Løntillæg</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="loentillaeg" class="form-control"  value="{{ (isset($tilbud->loentillaeg) ? $tilbud->loentillaeg : 0) }}">
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Medarbejder timeløn</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="medarbjeder" class="form-control"  value="{{ (isset($tilbud->medarbjeder) ? $tilbud->medarbjeder : 0) }}">
                                <span class="input-group-addon">kr./time</span>
                            </div>
                            <span class="help-block" id="statusMedarbjederOmk"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Aftentillæg</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="aften" class="form-control"  value="{{ (isset($tilbud->aften) ? $tilbud->aften : 0) }}">
                                <span class="input-group-addon">kr./time</span>	
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Nattillæg</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="nat" class="form-control"  value="{{ (isset($tilbud->nat) ? $tilbud->nat : 0) }}">
                                <span class="input-group-addon">kr./time</span>	
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Weekend tillæg</label>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <input type="text" name="weekend" class="form-control"  value="{{ (isset($tilbud->weekend) ? $tilbud->weekend : 0) }}">
                                <span class="input-group-addon">kr./time</span>	
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                            <label class="col-md-4 control-label">Helligdagstillæg</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="helligdagstillaeg" class="form-control"  value="{{ (isset($tilbud->helligdagstillaeg) ? $tilbud->helligdagstillaeg : 0) }}">
                                    <span class="input-group-addon">kr./time</span>	
                                </div>
                            </div>
                        </div>
                    @if($fetchCompany->member_ship == 'pro')
                        <div>
                            @foreach($lokaletypes as $k=>$lokaletype)
                                <input type="hidden" name="txtLokalerId[{{$k}}]" id='txtLokalerId_{{$k}}' value="{{$k}}"/>
                                <input type="hidden" name="txtLokalerValue[{{$k}}]" id='txtLokalerValue_{{$k}}' class="form-control"  value="{{$lokaletype}}">
                            @endforeach
                            <div id="divResult"></div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">Lokaletype</label>
                                <label class="col-md-4 control-label">
                                    <select name="lokaletype" id="lokaletype_lokaltid" class="input-sm form-control col-md-12" ></select>
                                </label>
                                <div class="col-md-2">
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="lokaletypeValue" id="lokaletypeValue" class="form-control"  value="">
                                        <span class="input-group-addon">%</span>  
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <input type="button" style="margin-bottom: 5px;" value="Ret n&#248;gletal procent" id="btnSubmitLokaletype" name="btnSubmitLokaletype" class="col-md-12 btn btn-primary btn-lg" />
                                </div>
                            </div>
                        </div>
                    

                    <div>
                        @foreach($lokaletypes2 as $k2=>$lokaletype2)
                            <input type="hidden" name="txtLokalerId2[{{$k2}}]" id='txtLokalerId2_{{$k2}}' value="{{$k2}}"/>
                            <input type="hidden" name="txtProgramCode[{{$k2}}]" id='txtProgramCode_{{$k2}}' class="form-control"  value="{{$lokaletype2}}">
                        @endforeach
                        <div id="divResult2"></div>
                       <div class="form-group">
                            <label class="col-md-4 control-label">Programkode</label>
                            <label class="col-md-4 control-label">
                                <select name="lokaletype2" id="lokaletype_lokaltid2" class="input-sm form-control col-md-12" ></select>
                            </label>
                            <div class="col-md-2">
                                <div class="input-group input-group-sm">
                                    <select name="program" id="program" class="input-sm form-control col-md-12" ></select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input type="button" style="margin-bottom: 5px;" value="Ret programkode" id="btnSubmitProgramCode" name="btnSubmitProgramCode" class="col-md-12 btn btn-primary btn-lg" />
                            </div>
                        </div>
                    </div>
                    @endif

                    <input type="submit" value="Ret stamdata" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                    
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<style>
.error{
    color:red;
}
#program{
    width:130px;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
    function update_medarbejderomkostning()
	{
		var tillaeg = 1;
		var kr = 0;
		if(parseFloat($('input[name=loentillaeg]').val().replace(",", ".")) >= 0)
		{
			tillaeg = (parseFloat($('input[name=loentillaeg]').val().replace(",", "."))/100)+1;
		}
		else
		{
			$('input[name=loentillaeg]').val('0');
		}
		if(parseFloat($('input[name=medarbjeder]').val().replace(",", ".")) >= 0)
		{
			kr = parseFloat($('input[name=medarbjeder]').val().replace(",", "."))*tillaeg;
		}
		else
		{
			$('input[name=medarbjeder]').val('0');
		}
	
		$('#statusMedarbjederOmk').text('Samlet medarbejder omkostning er: ' + Math.round(kr * 100) / 100 +' kr.');
	}
	$(document).on('change', 'input[name=loentillaeg]', function() {
	 	update_medarbejderomkostning();
	
	});
	$(document).on('change', 'input[name=medarbjeder]', function() {
	 	update_medarbejderomkostning();
	
	});
	$(document).ready(function() {
        update_medarbejderomkostning();
        $('#secForm').dumbFormState({ 
            persistPasswords : false, // default is false, recommended to NOT do this
            persistLocal : false, // default is false, persists in sessionStorage or to localStorage
            skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
            autoPersist : true, // true by default, false will only persist on form submit
        });

        $('#secForm').submit(function(e) {
            $('#secForm').dumbFormState('remove');
            remove_all = window.setTimeout(function () { $('#secForm').dumbFormState('remove'); }, 250);
        });

    });
</script>
@if($fetchCompany->member_ship == 'pro')
    <script>
    $(document).on('click', 'input[name=btnSubmitLokaletype]', function() {
	var lokaletype = $('#lokaletype_lokaltid').val();
    var lokaletypeValue = $('#lokaletypeValue').val();
    
    // alert(lokaletype+' ======= '+lokaletypeValue);

	var regex = /^\d*[,]?\d*$/;
	if(lokaletype == '')
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>V&#230;lg en hvilken som helst v&#230;relsestype</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}
	if(lokaletypeValue == '')
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast venligst v&#230;relsestypens procentv&#230;rdi</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}
	if(!regex.test(lokaletypeValue))
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast kun nummerv&#230;rdien i v&#230;relsestypens v&#230;rdi</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}
	// if(eval(lokaletypeValue) > 100)
	// {
	// 	$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast mindre end eller lig med 100-v&#230;rdien</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
	// 	window.scrollTo(0, 0);
	// 	return false;
	// }
	if(eval(lokaletypeValue) <= 0)
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast mindre end eller lig med 100-v&#230;rdien</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}
	$('#alert_msg').html('');

    // alert(lokaletype+' ======= '+lokaletypeValue);

    $.get(
            '{{ secure_url("/indstillinger/opretLokaleType") }}',
            { lokaletype: lokaletype, lokaletypeValue: lokaletypeValue },
            function(data)
            {
                response = data.split('__');
                if($.trim(response[0]) == 'Y')
				{
					var divResult = $('#divResult').html();
					divResult = divResult + response[1];
					$('#divResult').html(divResult);
					// $('#lokaletype_lokaltid').val('');
					// $('#lokaletypeValue').val('');
                }
                else
				if($.trim(response[0]) == 'C')
				{
					var lokaletype = $('#lokaletype_lokaltid').val();
					$('#txtLokalerValue_'+lokaletype).val(response[1]);
					// $('#lokaletype_lokaltid').val('');
					// $('#lokaletypeValue').val('');
					// $('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>'+response[1]+'</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
					
                }
                
                $('#lokaletype_lokaltid').select2({
                                            placeholder: "V\u00e6lg lokaletype",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getLokalType',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        }).empty();
                $('#lokaletypeValue').val('');
            }
        
        );
	
	});

	$(document).ready(function() {
        $(document).on('change', '#lokaletype_lokaltid', function() {
            var lokaletype_id = $(this).val();
            $.get(
                    '{{ secure_url("/indstillinger/getLokaleTypeVal") }}',
                    { lokaletypeId: lokaletype_id },
                    function(data)
                    {
                        response = data.split('__');
                        if($.trim(response[0]) == 'Y')
                        {
                            $('#lokaletypeValue').val(response[1]);
                        }
                    }
                );
        });
        $('#lokaletype_lokaltid').select2({
                                            placeholder: "V\u00e6lg lokaletype",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getLokalType',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        });
        
        
                                    });
</script>

<script>
$(document).ready(function() {

    $('#lokaletype_lokaltid2').select2({
                                            placeholder: "V\u00e6lg lokaletype",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getLokalType',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        });
$(document).on('click', 'input[name=btnSubmitProgramCode]', function() {
	var lokaletype_lokaltid2 = $('#lokaletype_lokaltid2').val();
    var program = $('#program').val();
    
    // alert(lokaletype+' ======= '+lokaletypeValue);

	var regex = /^\d*[,]?\d*$/;
	if(lokaletype_lokaltid2 == '')
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>V&#230;lg en hvilken som helst v&#230;relsestype</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}
	if(program == '')
	{
		$('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast venligst v&#230;relsestypens procentv&#230;rdi</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
		window.scrollTo(0, 0);
		return false;
	}

	$('#alert_msg').html('');

    // alert(lokaletype+' ======= '+lokaletypeValue);

    $.get(
            '{{ secure_url("/indstillinger/opretLokaleTypeProgramCode") }}',
            { lokaletype: lokaletype_lokaltid2, programCode: program },
            function(data)
            {
                response = data.split('__');
                if($.trim(response[0]) == 'Y')
				{
					var divResult = $('#divResult2').html();
					divResult = divResult + response[1];
					$('#divResult2').html(divResult);
					// $('#lokaletype_lokaltid').val('');
					// $('#lokaletypeValue').val('');
                }
                else
				if($.trim(response[0]) == 'C')
				{
					var lokaletype = $('#lokaletype_lokaltid2').val();
					$('#txtProgramCode_'+lokaletype).val(response[1]);
					// $('#lokaletype_lokaltid').val('');
					// $('#lokaletypeValue').val('');
					// $('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>'+response[1]+'</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
					
                }
                
                $('#lokaletype_lokaltid2').select2({
                                            placeholder: "V\u00e6lg lokaletype",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getLokalType',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        }).empty();
                $('#program').select2({
                                            placeholder: "V\u00e6lg program",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getProgramCode") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getProgramCode',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        }).empty();
            }
        
        );
	
	});

        $('#program').select2({
                                            placeholder: "V\u00e6lg program",
                                            allowClear: true,
                                            ajax: {
                                                    url: '{{ secure_url("/indstillinger/getProgramCode") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            for: 'getProgramCode',
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }     
                                                            }
                                                },
                                            cache: true 
                                        });

    });


    </script>
@endif
@endsection
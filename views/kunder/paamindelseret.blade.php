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
        <li><a href="{{ secure_url('/kunder/vis/'.$kunde->id) }}"> <b>{{  $kunde->navn }}</b></a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/rediger/'.$kunde->id) }}"> Ret {{  $kunde->navn }}</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/tilbud/opretnew/'.$kunde->id) }}"> Opret tilbud</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/kontaktopret/'.$kunde->id) }}"> Tilføj kontaktperson</a></li>
            
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
            <li class='current' style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseret/'.$kunde->id.'/'.$uid) }}"> Ret påmindelse</a></li>
        
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
            <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ secure_url('/kunder/deaktiver/'.$kunde->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $kunde->navn }}</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret påmindelse</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/kunder/paamindelseret/'.$kunde->id.'/'.$uid) }}" id="priForm">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Prioritet</label>
                        <div class="col-md-8">
                            <select name="prioritet" class="form-control">
                               <option value="Meget lav" {{ (optional($paamindelse)->status == 'Meget lav') ? 'selected' : '' }}>Meget lav</option>
                                <option value="Lav" {{ (optional($paamindelse)->status == 'Lav') ? 'selected' : '' }}>Lav</option>
                                <option value="Normal" {{ (optional($paamindelse)->status == 'Normal') ? 'selected' : '' }}>Normal</option>
                                <option value="Høj" {{ (optional($paamindelse)->status == 'Høj') ? 'selected' : '' }}>Høj</option>
                                <option value="Meget høj" {{ (optional($paamindelse)->status == 'Meget høj') ? 'selected' : '' }}>Meget høj</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Dato</label>
                        <div class="col-md-8">
                            <div class="input-group">
                                <input type="text" name="dato" class="form-control datepicker " value="{{ isset($paamindelse->tidspunkt) ? date("d-m-Y", $paamindelse->tidspunkt) : '' }}">
                                <span class="input-group-addon"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Tidspunkt</label>
                        <div class="col-md-8">
                                <div class="input-group">
                                  <input type="text" name="tidspunkt" class="form-control timepicker" value="{{ isset($paamindelse->tidspunkt) ? date("H:i:s", $paamindelse->tidspunkt) : '' }}">
                                  <span class="input-group-addon"><i class="icon-time"></i></span>
                                </div>
                            </div>
                          </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Note</label>
                        <div class="col-md-8">
                            <textarea name="note" rows="5" class="form-control">{{ $paamindelse->note ?? '' }}</textarea>
                        </div>
                    </div>
                    <input type="submit" value="Ret påmindelse" name="submit" class="col-md-12 btn btn-primary btn-lg" />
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
<script>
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
	$('.timepicker').timepicker({ 'timeFormat': 'H:i:s',  'step': 15});
	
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
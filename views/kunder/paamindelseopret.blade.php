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
            <li class='current' style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
            <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ secure_url('/kunder/deaktiver/'.$kunde->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $kunde->navn }}</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Tilføj påmindelse</h2>
@include('layouts.oldtemplate.alert')
    @if($fetchCompany->member_ship == "pro")
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}" id="priForm">
                    @csrf
                    <div class="form-group">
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
                                <input type="text" name="dato" class="form-control datepicker ">
                                <span class="input-group-addon"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Tidspunkt</label>
                        <div class="col-md-8">
                            <div class="input-group">
                                <input type="text" name="tidspunkt" class="form-control timepicker">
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
                    <input type="submit" value="Tilføj påmindelse" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>	    
        </div>    
    </div>
    @else
		Du benytter en gratis profil.<br><br>
        Dagens påmindelser-funktionen er en del af CRM-pakken og tilegnet Pro abonnement.<br>
        Funktionen tillader dig at oprette uendelige påmindelser på kunder & tilbud således du altid bliver gjort opmærksom på igangværende tilbud på forsiden når du logger ind.  <br>
        Påmindelsesfunktionen sender også en direkte E-mail til dig dagen før for at påminde dig om næste dages opgaver.<br><br>
 
        Kontakt Clebiz for mere information om Pro abonnement <br><b><u>695,00 kr. eks moms pr mdr.</u></b>
        <br><br>
        <div class="row" style="margin-left: 0px;">
            <div class="col">
                <a href="{{ secure_url('/kunder/subscribe') }}" class="col-md-4 btn btn-primary btn-lg">Opgrader til pro</a>
            </div>
        </div>
        <br>
        <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>   		          				          
	@endif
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
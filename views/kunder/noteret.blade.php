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
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseret/'.$kunde->id.'/'.$uid) }}"> Ret påmindelse</a></li>
        
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
            <li class='current' style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteret/'.$kunde->id.'/'.$uid) }}"> Ret note</a></li>
            <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ secure_url('/kunder/deaktiver/'.$kunde->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $kunde->navn }}</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret note</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/kunder/noteret/'.$kunde->id.'/'.$uid) }}" id="priForm">
                    @csrf
                    <!--
              	    <div class="form-group">
	                    <label class="col-md-4 control-label">Titel</label>
	                    <div class="col-md-8">
						    <input type="text" name="titel" class="form-control" value="{{ $note->titel }}">
	                    </div>
              	    </div>
              	    -->
              	    <div class="form-group">
                        <label class="col-md-4 control-label">Aktivitet</label>
                        <div class="col-md-8">
                            <select name="aktivitet" class="form-control">
                                <option value="Ringet op, Ikke truffet" {{ ($note->aktivitet == 'Ringet op, Ikke truffet') ? 'selected="selected"' : '' }}>Ringet op, Ikke truffet</option>
                                <option value="Ringet op og talt med beslutningstager" {{ ($note->aktivitet == 'Ringet op og talt med beslutningstager') ? 'selected="selected"' : '' }}>Ringet op og talt med beslutningstager</option>
                                <option value="Sendt email – Uopfordret" {{ ($note->aktivitet == 'Sendt email – Uopfordret') ? 'selected="selected"' : '' }}>Sendt email – Uopfordret</option>
                                <option value="Sendt email – Ifølge aftale" {{ ($note->aktivitet == 'Sendt email – Ifølge aftale') ? 'selected="selected"' : '' }}>Sendt email – Ifølge aftale</option>
                                <option value="Sendt email – Tilbud afsendt" {{ ($note->aktivitet == 'Sendt email – Tilbud afsendt') ? 'selected="selected"' : '' }}>Sendt email – Tilbud afsendt</option>
                                <option value="Indgående email" {{ ($note->aktivitet == 'Indgående email') ? 'selected="selected"' : '' }}>Indgående email</option>
                                <option value="Indgående opkald" {{ ($note->aktivitet == 'Indgående opkald') ? 'selected="selected"' : '' }}>Indgående opkald</option>
                                <option value="Kundemøde" {{ ($note->aktivitet == 'Kundemøde') ? 'selected="selected"' : '' }}>Kundemøde</option>
                                <option value="Anden Aktivitet" {{ ($note->aktivitet == 'Anden Aktivitet') ? 'selected="selected"' : '' }}>Anden Aktivitet</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Note</label>
                        <div class="col-md-8">
                            <textarea name="note" rows="5" class="form-control">{{ $note->notat }}</textarea>
                        </div>
                    </div>
                    <input type="submit" value="Ret note" name="submit" class="col-md-12 btn btn-primary btn-lg" />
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
<script type="text/javascript">
$(document).ready(function() {
    $("#priForm").validate({
		rules: {
            note: "required",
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
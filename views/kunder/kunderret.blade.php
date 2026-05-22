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
        <li><a href="{{ secure_url('/kunder/vis/'.$glData->id) }}"> <b>{{  $glData->navn }}</b></a></li>
            <li class='current' style="margin-left: 20px"><a class='current' style="padding: 5px" href="{{ secure_url('/kunder/rediger/'.$glData->id) }}"> Ret {{  $glData->navn }}</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/tilbud/opretnew/'.$glData->id) }}"> Opret tilbud</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/kontaktopret/'.$glData->id) }}"> Tilføj kontaktperson</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$glData->id) }}"> Tilføj påmindelse</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$glData->id) }}"> Tilføj note</a></li>
            <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ secure_url('/kunder/deaktiver/'.$glData->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $glData->navn }}</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret {{  $glData->navn }}</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/kunder/rediger/'.$glData->id) }}" id="priForm">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Firmanavn</label>
                        <div class="col-md-8">
                            <input type="text" name="firma" class="form-control" value="{{ $glData->navn }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">CVR</label>
                        <div class="col-md-8">
                            <input type="text" name="cvr" class="form-control" value="{{ $glData->cvr }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Adresse</label>
                        <div class="col-md-8">
                            <input type="text" name="adresse" class="form-control" value="{{ $glData->adresse }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Postnummer</label>
                        <div class="col-md-8">
                            <input type="text" name="postnummer" class="form-control" value="{{ $glData->postnummer }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">By</label>
                        <div class="col-md-8">
                            <input type="text" name="by" class="form-control" value="{{ $glData->by }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Telefon</label>
                        <div class="col-md-8">
                            <input type="text" name="telefon" class="form-control" value="{{ $glData->telefon }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Mobil</label>
                        <div class="col-md-8">
                            <input type="text" name="mobil" class="form-control" value="{{ $glData->mobiltelefon }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">E-mail</label>
                        <div class="col-md-8">
                            <input type="text" name="email" class="form-control" value="{{ $glData->email }}">
                        </div>
                    </div>
                    <input type="submit" value="Ret {{  $glData->navn }}" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<style>
.error
{
    color:red;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {
    $("#priForm").validate({
        rules: {
            firma: {
                        required: true,
                        maxlength:199
                    },
            postnummer: {
                            required: false,
                            minlength: 4,
                            maxlength: 4
                    },
            telefon: {
                        required: false,
                        number: true,
                        minlength: 8,
                        maxlength: 8
                    },
            mobil: {
                        required: false,
                        number: true,
                        minlength: 8,
                        maxlength: 8
                    },
            // cvr: "required",
            // adresse: "required",
            // postnummer: {
            //                 required: true,
            //                 minlength: 4,
            //                 maxlength: 4
            //             },
            // by: "required",
            // telefon: "required",
            // mobil: "required",
            email: {
                        required: false,
                        email: true
                    },
        },
        messages: {
            firma: {
                    required: "Indtast venligst firmanavn",
                    maxlength:"I firmanavnsfeltet er det ikke tilladt at indtaste mere end 199 ord."
                  },
            postnummer: {
                            required: "",
                            minlength: 'I feltet er kun 4 numre tilladt.',
                            maxlength: 'I feltet er kun 4 numre tilladt.'
                        },
            telefon:    {
                            required: "",
                            number: "Indtast kun talværdier i feltet.",
                            minlength: "I feltet er kun 8 numre tilladt.",
                            maxlength: "I feltet er kun 8 numre tilladt."
                        },
            mobil:      {
                            required: "",
                            number: "Indtast kun talværdier i feltet.",
                            minlength: "I feltet er kun 8 numre tilladt.",
                            maxlength: "I feltet er kun 8 numre tilladt."
                        },
            email: {
                        required: "Indtast venligst virksomhedens e-mail",
                        email: "Indtast venligst en gyldig e-mailadresse."
                    }
        }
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
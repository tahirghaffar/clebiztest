<script type="text/javascript">
	/*function validateForm(){
        
		// var value=document.getElementById('email').value;
        if(value)
        {
                //return false;
                // var pattern =/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
                var pattern = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                var pet= pattern.test(value);  // returns a boolean 
                if(pet==false){
                    document.getElementById('comment').innerHTML='Indtast venligst vaild e-mail adresse';
                    return false;
                }else{
                    return true;
                }
                return false;
        }
	}*/

    function validateForm()
    {
        var error_counter = 0;
        var values = $("input[name='email_ids[]']")
                        .map(function(index){
                                    var userEmail = '';
                                    var userId = '';
                                    userId = $(this).val();
                                    userEmail = $("#email_"+userId).val();
                                    $('#email_'+userId).removeAttr("style");
                                    $('#comment_'+userId).hide();
                                    
                                    if(userEmail == '' || userEmail == undefined)
                                    {
                                        document.getElementById('comment_'+userId).innerHTML='Indtast venligst e-mailadresse';
                                        $('#email_'+userId).attr('style','color: red !important;');
                                        $('#comment_'+userId).show();
                                        error_counter=error_counter+1;
                                    }
                                    else
                                    {
                                        var pattern = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                                        var pet= pattern.test(userEmail);
                                        if(pet==false){
                                            document.getElementById('comment_'+userId).innerHTML='Indtast venligst en gyldig e-mailadresse.';
                                            $('#email_'+userId).attr('style','color: red !important;');
                                            $('#comment_'+userId).show();
                                            error_counter=error_counter+1;
                                            
                                        }
                                    }

                                    return $(this).val();
                                }).get();
        if(error_counter > 0)
        {
            return false;
        }
        else
        {
            return true;
        }
    }
</script>
@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('admin/kunder') }}"> Se kunder</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/kunder/opret') }}"> Opret kunder</a></li>
        <li class="current" style="margin-left: 20px"><a class="current" href="{{ secure_url('admin/kunder/ret'.$id) }}"> Ret kunder</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Ret kunde</h2>
@include('layouts.oldtemplate.adminalert')
<?php
if(!empty($GLOBALS['error']))
{
?>
<script  type="text/javascript">
window.onload = function() {
        alertFun();
        function alertFun() 
        {
<?php
            $errorArr = [];
            $errorArr = json_decode(@$GLOBALS['error'], true);
            foreach($errorArr as $i=>$error)
            {
                if(!empty($error['user_id']) && $error['user_id'] == 'Firma')
                {
?>
                    document.getElementById('comment').innerHTML='<?php echo $error["msg"]; ?>';
                    document.getElementById('email').value = '<?php echo $error["user_email"]; ?>'
                    document.getElementById('email').style.color='red';
<?php
                }
                elseif(!empty($error['user_id']))
                {
?>
                    document.getElementById('comment_<?php echo $error["user_id"]; ?>').innerHTML='<?php echo $error["msg"]; ?>';
                    document.getElementById('email_<?php echo $error["user_id"]; ?>').value = '<?php echo $error["user_email"]; ?>'
                    document.getElementById('email_<?php echo $error["user_id"]; ?>').style.color='red';
<?php
                }
            }
?>
        }
    }
</script>
@php
} 
@endphp

<div class="row ">
    <div class="col-md-8  ">
        <div class="widget" >
            <form method="post"  class="widget-content" id="priForm" onsubmit="return validateForm()">
                @csrf
                <h3>Firma informationer</h3>
                <div class="form-group">
                    <div class="col-md-12">
                        <input type="hidden" name="fornavn" class="form-control" value="{{ isset($data->first_name)?$data->first_name:'' }}" >
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <input type="hidden" name="efternavn" class="form-control" value="{{ isset($data->last_name)?$data->last_name:'' }}" >
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Firma <span style="color:red;"><big><big> * </big></big></span></label>
                    <div class="col-md-8">
                        <input type="text" name="firma" class="form-control" value="{{ isset($c->c_name)?$c->c_name:'' }}" required="required">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">CVR</label>
                    <div class="col-md-8">
                        <input type="text" name="cvr" class="form-control" value="{{ isset($c->c_cvr)?$c->c_cvr:'' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Adresse</label>
                    <div class="col-md-8">
                        <input type="text" name="adresse" class="form-control" value="{{ isset($c->c_adress)?$c->c_adress:'' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Postnummer</label>
                    <div class="col-md-8">
                        <input type="text" name="postnummer" class="form-control" value="{{ isset($c->c_zip)?$c->c_zip:'' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">By</label>
                    <div class="col-md-8">
                        <input type="text" name="by" class="form-control" value="{{ isset($c->c_city)?$c->c_city:'' }}">
                    </div>
                </div>
                <h3>Kontakt informationer</h3>
                <div class="form-group">
                    <label class="col-md-4 control-label">Telefon<span style="color:red;"><big><big> * </big></big></span></label>
                    <div class="col-md-8">
                        <input type="text" name="telefon" class="form-control" value="{{ isset($c->c_phone)?$c->c_phone:'' }}" required="required">
                    </div>
                </div>
                {{--<div class="form-group">--}}
                    {{--<label class="col-md-4 control-label">Bruger E-mail (login)<span style="color:red;"><big><big> * </big></big></span></label>--}}
                    {{--<div class="col-md-8">--}}
                        {{--<input type="text" name="email_u" class="form-control" value="{{ isset($data_u->email)?$data_u->email:'' }}" id="email_u" required="required">--}}
                    {{--<div id="comment"> </div>--}}
                    {{--</div>--}}
                {{--</div>--}}
                <div class="form-group">
                    <label class="col-md-4 control-label">Firma E-mail<span style="color:red;"><big><big> * </big></big></span></label>
                    <div class="col-md-8">
                        <input type="text" name="email" class="form-control" value="{{ isset($c->c_email)?$c->c_email:'' }}" id="email" required="required">
                    <div id="comment"> </div>
                    </div>
                </div>
                <h3>Bruger E-mail (login)</h3>
                    @foreach($fetchUsers as $fetchUser)
                    <div class="form-group">
                        <label class="col-md-4 control-label">
                            @php 
                            echo $fetchUser->first_name.' '.$fetchUser->last_name; @endphp
                            <span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="email_u[]" class="form-control"
                             value="@php echo isset($fetchUser->email)?$fetchUser->email:''; @endphp" id="email_@php echo $fetchUser->id @endphp">
                            <div class="error" style="font-weight: bold;" id="comment_@php echo $fetchUser->id @endphp"> </div>
                        </div>
                    </div>
                    <input type="hidden" name="email_ids[]" class="form-control" value="@php echo isset($fetchUser->id)?$fetchUser->id:''; @endphp" id="email_id_@php echo $fetchUser->id @endphp">
                    <div style="clear:both;"></div>
                    @endforeach
                <div id="div_moduler">
                <h3>Moduler</h3>
                <div class="form-group">
                    <label class="col-md-4 control-label">Translation</label>
                    <div class="col-md-8">
                        <input type="checkbox" name="moduler" value="1" <?php if($c->c_modul_translate==1) { echo 'checked="checked"';} ?> >
                        <input type="hidden" name="pakke" value="{{ isset($c->member_ship)?$c->member_ship:'' }}" />                    
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="form-group">
                        <label class="col-md-4 control-label">Opdateret funktion</label>
                        <div class="col-md-8">
                            <input type="checkbox" name="moduler_updated_feature" value="1" <?php if(isset($c->c_modul_new_feature) && ($c->c_modul_new_feature==1)) { echo 'checked="checked"';} ?> >                   
                        </div>
                </div>
                <div class="clearfix"></div>
                <div class="form-group">
                        <label class="col-md-4 control-label">Basisydelse</label>
                        <div class="col-md-8">
                            <input type="checkbox" name="moduler_basisydelse" value="1" <?php if(isset($c->c_modul_basisydelse) && ($c->c_modul_basisydelse==1)) { echo 'checked="checked"';} ?> >                   
                        </div>
                </div>
                <!--<div class="clearfix"></div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Kraftigt pro</label>
                    <div class="col-md-8">
                        <input type="checkbox" name="moduler_forcefully_pro" value="1" <?php if(isset($c->c_modul_forcefully_pro) && ($c->c_modul_forcefully_pro==1)) { echo 'checked="checked"';} ?> >                   
                    </div>
                </div>-->
            </div>
                <div class="clearfix"></div> 
                <h3>Abonnement informationer</h3>
                <p>{{ $info->prove }}</p>
                <div class="form-group">
	                <label class="col-md-4 control-label">Abonnement</label>
	                <div class="col-md-8">
						<select name="pakke" id="pakke" class="form-control">
						{{-- @if($info->prove == "" && $c->member_ship == "pro") --}}
                            <option value="pro" 
                            @if(isset($c->member_ship) && $c->member_ship == "pro")
                            selected="selected"
                            @endif>Pro</option>
						{{-- @else
							<option value="pro">Pro</option>
						@endif --}}

						{{-- @if($info->prove == "" && $c->member_ship == "basis") --}}
                            <option value="basis" 
                            @if(isset($c->member_ship) && $c->member_ship == "basis")
                            selected="selected"
                            @endif
                            >Basis</option>
                            {{-- <option value="prox" 
                            @if(isset($c->member_ship) && $c->member_ship == "prox")
                            selected="selected"
                            @endif
                            >Pro X</option>
                            <option value="basisx" 
                            @if(isset($c->member_ship) && $c->member_ship == "basisx")
                            selected="selected"
                            @endif
                            >Basis X</option> --}}
						{{-- @else
							<option value="basis">Basis</option>
						@endif --}}

						{{-- @if($info->prove > "" && $c->member_ship == "pro")
							<option value="prove" selected="selected">Prøve</option>
						@else
							<option value="prove">Prøve</option>
						@endif --}}
						</select>
	                </div>
                  </div> 
                  
             
              	{{-- <div class="form-group" id="slut" {{ ($info->prove > "") ? '' : 'style="display:none;"' }}>
	                <label class="col-md-4 control-label">Antal dage i prøveperioden</label>
	                <div class="col-md-8">
						        <input type="text" name="prove" id="prove" class="form-control" value="<?php echo $dage ?>">
	                </div>
              	</div>
              	<div class="form-group">
	                <label class="col-md-4 control-label">Faktureringsdag</label>
	                <div class="col-md-8">
						        <input type="text" name="fakturering" class="form-control" value="{{ $info->fakturering }}">
	                </div>
              	</div>  --}}
                <br/><br/><br/>
                <input type="submit" value="Ret kunde" name="submit" class="col-md-12 btn btn-primary btn-lg" />
            </form>
            </div>
            
        </div>  
</div>
<style>
.error{ 
    color: red; 
}
#comment{
    color: red !important;
    font-weight: bold !important;
}
.main-content{
    min-height: 1165px !important;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {

    @if(isset($c->member_ship) && $c->member_ship == "basis")
        $("#div_moduler").hide();
    @else
        $("#div_moduler").show();
    @endif
    $('#pakke').change(function( ){
        let val = $(this).val();
        if(val == 'pro')
        {
            $("#div_moduler").show();
            // console.log('Show');
        }
        else
        {
            $("#div_moduler").hide();
            // console.log('Hide');
        }
    });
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
                    /*fornavn: {
                        required: true,
                        maxlength:199
                    },
                    efternavn: {
                        required: true,
                        maxlength:199
                    },*/
                    telefon: {
                        required: true,
                        number: true,
                        minlength: 8,
                        maxlength: 8
                    },
                    email: {
                        required: true,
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
                            required: "Indtast venligst telefon",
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

    // console.log('AAAAA ==== '+error_counter);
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
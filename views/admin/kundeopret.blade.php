<script type="text/javascript">
	function validateForm(){
		var value=document.getElementById('email').value;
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
        <li class="current" style="margin-left: 20px"><a class="current" href="{{ secure_url('admin/kunder/opret') }}"> Opret kunder</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/clebizstats') }}"> Clebiz statistik </a></li>
        <li><a href="{{ secure_url('admin/stripe/payments') }}"> Betaling historie</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Opret kunde</h2>
@include('layouts.oldtemplate.alert')
<div class="row ">
    <div class="col-md-8  ">
        <div class="widget" >
            <form method="post"  class="widget-content" id="priForm">
                @csrf
                <h3>Firma informationer</h3>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Firma<span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="firma" class="form-control" required x-moz-errormessage="Indtast venligst din Compay navn"  value="{{ $firma }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">CVR</label>
                        <div class="col-md-8">
                            <input type="text" name="cvr" class="form-control" value="{{ $cvr }}">
                        </div>
                    </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Adresse</label>
                        <div class="col-md-8">
                            <input type="text" name="adresse" class="form-control" value="{{ $adresse }}">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Postnummer</label>
                        <div class="col-md-8">
                            <input type="text" name="postnummer" class="form-control" value="{{ $postnummer }}">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">By</label>
                        <div class="col-md-8">
                            <input type="text" name="by" class="form-control" value="{{ $by }}">
                        </div>
                      </div>
                      <h3>Kontakt informationer</h3>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Fornavn <span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="fornavn" class="form-control" required x-moz-errormessage="Indtast dine fornavn" value="{{ $fornavn }}">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Efternavn <span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="efternavn" class="form-control" required x-moz-errormessage="Indtast dine efternavn " value="{{ $efternavn }}">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Telefon<span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="telefon" id="telefon" class="form-control" required=""  x-moz-errormessage="Skal du indtaste din telefon" value="{{ $telefon }}">
                            <div id="comment_tel" style="color: red;"> </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">E-mail<span style="color:red;"><big><big> * </big></big></span></label>
                        <div class="col-md-8">
                            <input type="text" name="email" class="form-control" id="email" required x-moz-errormessage="Skal du indtaste din e-mail" value="{{ $email }}">
                            <div id="comment" style="color: red;"> </div>
                        </div>
                      </div>
    <div id="div_moduler">
    <h3>Moduler</h3>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Translation</label>
                        <div class="col-md-8">
                                <input type="checkbox" name="moduler" value="1">
                                <input type="hidden" name="pakke" id="pakke" value="basis" />
                        </div>
                      </div><div class="clearfix"></div>
                      <div class="form-group">
                            <label class="col-md-4 control-label">Opdateret funktion</label>
                            <div class="col-md-8">
                                <input type="checkbox" name="moduler_updated_feature" value="1">
                            </div>
                          </div><div class="clearfix"></div> 
                     <div class="form-group">
                            <label class="col-md-4 control-label">Basisydelse</label>
                            <div class="col-md-8">
                                <input type="checkbox" name="moduler_basisydelse" value="1">
                            </div>
                          </div><div class="clearfix"></div>     
    </div>
                      <br/><br/><br/>
                      <input type="submit" value="Opret kunde" name="submit" class="col-md-12 btn btn-primary btn-lg" />
    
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
    min-height: 900px !important;
}   
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {
    $('#div_moduler').hide();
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
                    fornavn: {
                        required: true,
                        maxlength:199
                    },
                    efternavn: {
                        required: true,
                        maxlength:199
                    },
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
            fornavn: {
                        required: "Indtast venligst fornavn",
                        maxlength:"I fornavnsfeltet er det ikke tilladt at indtaste mere end 199 ord."
                    },
            efternavn: {
                        required: "Indtast venligst efternavn",
                        maxlength:"I efternavnsfeltet er det ikke tilladt at indtaste mere end 199 ord."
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
	// $("#priForm").validate({
	// 		rules: {
    //             firma: "required",
    //             cvr: "required",
	// 			adresse: "required",
    //             postnummer: {
    //                             required: true,
    //                             minlength: 4,
    //                             maxlength: 4
    //                         },
    //             by: "required",
    //             fornavn: "required",
    //             efternavn: "required",
    //             telefon: "required",
    //             telefon: "required",
    //             email: {
    //                         required: true
                            
    //                     },	
	// 		},
	// 	});

    // $('#priForm').dumbFormState({ 
    //     persistPasswords : false, // default is false, recommended to NOT do this
    //     persistLocal : false, // default is false, persists in sessionStorage or to localStorage
    //     skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
    //     autoPersist : true, // true by default, false will only persist on form submit
    // });

    // $('#priForm').submit(function(e) {
    //     $('#priForm').dumbFormState('remove');
    //     remove_all = window.setTimeout(function () { $('#priForm').dumbFormState('remove'); }, 250);
    // });
    
});
</script>
@endsection
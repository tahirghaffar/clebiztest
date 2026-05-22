
@extends('layouts.oldtemplatetilbud')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js" defer></script> -->
<link href="{{ secure_url('/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ secure_url('/assets/plugins/select2/js/select2.min.js') }}" defer></script>

<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        @if(isset($kunde) && $kunde != null)
            <li><a href="{{ secure_url('/tilbud') }}"> Se alle tilbud</a></li>
            <li><a href="{{ secure_url('/kunder/vis/'.$kunde->id) }}"><b>{{  $kunde->navn }}</b></a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/rediger/'.$kunde->id) }}"> Ret {{  $kunde->navn }}</a></li>
            <li class="{{ request()->is('tilbud/opretnew/'.$kunde->id) ? 'current' : '' }}" style="margin-left: 20px">
                <a class="{{ request()->is('tilbud/opretnew/'.$kunde->id) ? 'current' : '' }}" style="padding: 5px"
                href="{{ secure_url('/tilbud/opretnew/'.$kunde->id) }}">Opret tilbud</a>
            </li>

            <li class="{{ request()->is('tilbud/vinduespolering/'.$kunde->id) ? 'current' : '' }}" style="margin-left: 20px">
                <a class="{{ request()->is('tilbud/vinduespolering/'.$kunde->id) ? 'current' : '' }}" style="padding: 5px"
                href="{{ secure_url('/tilbud/vinduespolering/'.$kunde->id) }}">vinduespolering</a>
            </li>

            <li class="{{ request()->is('tilbud/hovedrengoring/'.$kunde->id) ? 'current' : '' }}" style="margin-left: 20px">
                <a class="{{ request()->is('tilbud/hovedrengoring/'.$kunde->id) ? 'current' : '' }}" style="padding: 5px"
                href="{{ secure_url('/tilbud/hovedrengoring/'.$kunde->id) }}">Hovedrengøring</a>
            </li>

            <li class="{{ request()->is('tilbud/gulv/'.$kunde->id) ? 'current' : '' }}" style="margin-left: 20px">
                <a class="{{ request()->is('tilbud/gulv/'.$kunde->id) ? 'current' : '' }}" style="padding: 5px"
                href="{{ secure_url('/tilbud/gulv/'.$kunde->id) }}">Gulv</a>
            </li>
            {{-- <li class='current' style="margin-left: 20px"><a class='current' style="padding: 5px" href="{{ secure_url('/tilbud/opretnew/?kunde='.$kunde->id) }}"> Opret tilbud 2</a></li>             --}}
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/kontaktopret/'.$kunde->id) }}"> Tilføj kontaktperson</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
        @else 
            <li><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
            {{-- <li ><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li> --}}
            <!-- <li class='current'><a class='current' href="{{ secure_url('/tilbud/opretnew') }}"> Opret tilbud</a></li>
            <li><a href="{{ secure_url('/tilbud/vinduespolering') }}"> vinduespolering</a></li> -->
            <li class="{{ request()->is('tilbud/opretnew') ? 'current' : '' }}">
                <a class="{{ request()->is('tilbud/opretnew') ? 'current' : '' }}" href="{{ secure_url('/tilbud/opretnew') }}">Opret tilbud</a>
            </li>
            <li class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}">
                <a class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}" href="{{ secure_url('/tilbud/vinduespolering') }}">vinduespolering</a>
            </li>
            <li class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}">
            <a class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}" href="{{ secure_url('/tilbud/hovedrengoring') }}">Hovedrengøring</a>
        </li>
        <li class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}">
            <a class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}" href="{{ secure_url('/tilbud/gulv') }}">Gulv</a>
        </li>

  
        @endif
    </ul>
</div>
</div>
<div class="main-content">
<div class="sub-main-content" style="width: auto;">
<script>
var defaultProgramValSelected = -1 ;
var mytghcloneablecount=1;
var myajaxes=[];
var readyToStart = 1;
function do_ajax() {

    //check to make sure there are more requests to make
    if(myajaxes.length == 0) {
        $("#DoAjaxInProcess").val(0);
    } else {
        $("#DoAjaxInProcess").val(1);
    }
    if (myajaxes.length > 0) {

        //make the AJAX request with the given info from the array of objects
        $.ajax({
            //url      : myajaxes[current].url,
            type     : myajaxes[0].type,
            url      : myajaxes[0].url,
            data     : myajaxes[0].objData,
            success  : function (serverResponse, textStatus, xhr) {

                //once a successful response has been received,
                //no HTTP error or timeout reached,
                //run the callback for this request
                //myajaxes[current].callback(serverResponse);
                myajaxes[0].callback(serverResponse, textStatus, xhr);

            },
            error: function (serverResponse, textStatus, xhr) {

                //once a successful response has been received,
                //no HTTP error or timeout reached,
                //run the callback for this request
                //myajaxes[current].callback(serverResponse);
                myajaxes[0].callbackerror(serverResponse, textStatus, xhr);

                },
            complete : function () {

                //increment the `current` counter
                //and recursively call our do_ajax() function again.
                // console.log(myajaxes);
                myajaxes.splice(0, 1);
                // console.log(myajaxes);
                do_ajax();

                //note that the "success" callback will fire
                //before the "complete" callback

            }
        });
    } 
}

</script>
<h2>Opret Tilbud</h2>
@include('layouts.oldtemplate.alert')
<!--<div id="msg"></div>-->
@if($fetchCompany->member_ship == 'pro')
    <div id="alert_msg"></div>
@endif
<form method="post" id="opret_tilbud" action="{{ secure_url('/tilbud/oprettetnewTilbud') }}" onsubmit="return validateForm()">
    @csrf
    <input type="hidden" id="DoAjaxInProcess" value="0"/>
    <input type="hidden" id="tilbudId" name="tilbudId" value="0"/>
    <input type="hidden" id="tilbudType" value="C"/>
    <div class="row">
        <div class="col-md-6">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-book"></i> Generelle indstillinger</h3>
                </div>
                <div class="widget-content">
                    <div class="row">
                        <div class="form-group">
                            <label>Titel på tilbud</label>
                            <input type="text" class="form-control" name="titel" id="txttitel" placeholder="Skriv titel">
                            <div id="diverrortitel" style="display:none;" class="alert alert-danger alert-dismissable">
                                <i class="icon-remove-sign"></i> 
                                <label></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Kundedd</label>
                            <div id="kundeOld">
                                <select name="kunde" id="kunde_select"  class="form-control kunde_select">
                                    @if(isset($input['kunde']) && $input['kunde'] != 0)
                                        @foreach($kunder as $k)
                                            <option value="{{ $k->id }}" {{ (isset($tilbud->kundeid) && ($tilbud->kundeid  == $k->id)) ? 'selected="selected"' : '' }}>{{ $k->navn }}</option>
                                        @endforeach
                                    @else 
                                        <option value="0">Ingen kunde endnu</option>
                                    @endif
                                </select>
                                <div id="diverrorkunde_select" style="display:none;" class="alert alert-danger alert-dismissable">
                                    <i class="icon-remove-sign"></i> 
                                    <label></label>
                                </div>
                                <span class="help-block progress progress-bar-info" id="makeNewKunde" style="color: #000000; padding: 1px; font-weight: bold">
                                    <center>
                                    Ny kunde? Tryk her for at oprette en kunde
                                    </center>
                                </span>
                            </div>
                            <div id="kundeNew">
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label>Firmanavn</label>
                                            <input type="text" class="form-control input-sm" id="firma" name="firma">
                                            
                                            <div id="diverrorfirma_select" style="display:none;" class="alert alert-danger alert-dismissable">
                                                <i class="icon-remove-sign"></i> 
                                                <label></label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>CVR</label>
                                            <input type="text" class="form-control input-sm" name="cvr">
                                        </div>
                                        <div class="form-group">
                                            <label>Adresse</label>
                                            <input type="text" class="form-control input-sm" name="adresse">
                                        </div>
                                        <div class="form-group">
                                            <label>Postnummer</label>
                                            <input type="text" class="form-control input-sm" name="postnummer">
                                        </div>
                                        <div class="form-group">
                                            <label>By</label>
                                            <input type="text" class="form-control input-sm" name="by">
                                        </div>
                                        <div class="form-group">
                                            <label>Telefon</label>
                                            <input type="text" class="form-control input-sm" name="telefon">
                                        </div>
                                        <div class="form-group">
                                            <label>E-mail</label>
                                            <input type="text" class="form-control input-sm" name="email">
                                        </div>
                                        <div class="form-group">
                                            <label>Kontaktperson</label>
                                            <input type="text" class="form-control input-sm" name="kontaktperson">
                                        </div>
                                        <span class="help-block progress progress-bar-info" id="selectOldKunde" style="color: #000000; padding: 1px; font-weight: bold"><center>Fortrudt? Så vælg en eksisterende kunde</center></span>
                                    </div>
                                </div>
                            </div>
                            <input name="kundeNewOrOld" id="kundeNewOrOld" value="kundeOld" type="hidden">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="selstatus" class="form-control">
                                <option value="Igangværende">Igangværende</option>
                                <option value="Afsendt">Afsendt</option>
                                <option value="Accept">Accept</option>
                                <option value="Afslag">Afslag</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Rengøringsfrekvens</label>  
                            <select name="ren_hverdag" id="hverdageBase"  class="form-control">
                                <option hverdageBaseVal=""  value="xxx">Vælg antal dage</option>
                            @if($fetchCompany->member_ship == 'pro')        
                                <option hverdageBaseVal="1" value="1">1 dages uge (52 dage/år)</option>
                                <option hverdageBaseVal="2" value="6">2 dages uge (104 dage/år)</option>
                                <option hverdageBaseVal="3" value="15">3 dages uge (152 dage/år)</option>
                                <option hverdageBaseVal="4" value="29">4 dages uge (207 dage/år)</option>
                                <option hverdageBaseVal="5" value="49">5 dages uge (252 dage/år)</option>
                                <option hverdageBaseVal="6" value="76">6 dages uge (303 dage/år)</option>
                                <option hverdageBaseVal="7" value="111">7 dages uge (354 dage/år)</option>
                                <option hverdageBaseVal="5" value="I">Institutioner (200 dage/år)</option>
                            @else 
                                <option hverdageBaseVal="1" value="1">1 dages uge</option>
                                <option hverdageBaseVal="2" value="6">2 dages uge</option>
                                <option hverdageBaseVal="3" value="15">3 dages uge</option>
                                <option hverdageBaseVal="4" value="29">4 dages uge</option>
                                <option hverdageBaseVal="5" value="49">5 dages uge</option>
                                <option hverdageBaseVal="6" value="76">6 dages uge</option>
                                <option hverdageBaseVal="7" value="111">7 dages uge</option>
                                <option hverdageBaseVal="8" value="I">Institutioner</option>
                            @endif
                            </select>
                            <div id="diverrorhverdagebase_select" style="display:none;" class="alert alert-danger alert-dismissable"><i class="icon-remove-sign"></i> <label></label></div>
                        </div>
                        <div class="form-group">
                            <label>Oprettelses dato</label>
                            <div class="input-group">
                                <input type="text" name="dato" class="form-control datepicker " value="{{ date("d-m-Y") }}">
                                <span class="input-group-addon"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="widget widget-orange">
                <div class="widget-title">
                <h3><i class="icon-gear"></i> Stamdata</h3>
                </div>

                <div class="widget-content">
                    <div class="row">
                        <div class="form-group">
                            <label>Timepris</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="timeloen" class="form-control changecalculated"  value="{{ (isset($tilbud->timeloen) ? $tilbud->timeloen : 0) }}">
                                <span class="input-group-addon">kr.</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Materiale procent</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="materiale" value="{{ (isset($tilbud->materiale) ? $tilbud->materiale : 0) }}">
                                <span class="input-group-addon">%</span>  
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Løntillæg</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="loentillaeg" value="{{ (isset($tilbud->loentillaeg) ? $tilbud->loentillaeg : 0) }}">
                                <span class="input-group-addon">%</span>  
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Medarbejder timeløn</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="medarbjeder" class="form-control changecalculated"  value="{{ (isset($tilbud->medarbjeder) ? $tilbud->medarbjeder : 0) }}">
                                <span class="input-group-addon">kr./time</span> 
                            </div>
                            <span class="help-block" id="statusMedarbjederOmk"></span>
                            <input type="hidden" id="statusMedarbjederOmk_field" value="0" />
                        </div>
                        <div class="form-group">
                            <label>Aftentillæg</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="aften" value="{{ (isset($tilbud->aften) ? $tilbud->aften : 0) }}">
                                <span class="input-group-addon">kr./time</span> 
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nattillæg</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="nat" value="{{ (isset($tilbud->nat) ? $tilbud->nat : 0) }}">
                                <span class="input-group-addon">kr./time</span> 
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Weekend tillæg</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="weekend" value="{{ (isset($tilbud->weekend) ? $tilbud->weekend : 0) }}">
                                <span class="input-group-addon">kr./time</span> 
                            </div>
                        </div>
                        @if($fetchCompany->member_ship == 'pro')
                        <div class="form-group">
                            <label>Helligdagstillæg</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control changecalculated" type="text" name="helligdagstillaeg" value="{{ (isset($tilbud->helligdagstillaeg) ? $tilbud->helligdagstillaeg : 0) }}">
                                <span class="input-group-addon">kr./time</span> 
                            </div>
                        </div>
                        @endif
                        <!-- Start lokaletypes -->
                        @if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_new_feature == 1)
                            <div class="form-group">
                                <label>Lokaletype - obs. &#230;ndrer samtlige r&#230;kker</label>
                                <div class="input-group-sm">
                                    <select name="lokaletype" id="lokaletype_default_lokaltid" class="form-control"></select> 
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="lokaletypeValue" id="lokaletypeValue" class="form-control " value="">
                                    <span class="input-group-addon">%</span> 
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group-sm">
                                    <input type="button" value="Ret n&#248;gletalprocenter" id="btnSubmitLokaletype" name="btnSubmitLokaletype" class="btn btn-primary btn-lg" />
                                </div>
                            </div>

                            <div class="form-group">
                                    <label>Programkode</label>
                                    <div class="input-group-sm">
                                        <select name="lokaletype2" id="lokaletype_default_lokaltid2" class="form-control"></select> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group-sm">
                                        <select name="program" id="program" class="input-sm form-control col-md-12" ></select> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group-sm">
                                        <input type="button" value="Ret programkode" id="btnSubmitLokaletypeProgramCode" name="btnSubmitLokaletypeProgramCode" class="btn btn-primary btn-lg" />
                                    </div>
                                </div>    
                        @endif
                        <!-- End lokaletypes -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@if($fetchCompany->member_ship == 'pro'  && $fetchCompany->c_modul_new_feature == 1)

   
    <div id="divLokaletyperField">
        
        @foreach($lokaletypes as $k=>$lokaletype)
        <input type="hidden" name="txtLokalerId[{{$k}}]" id="txtLokalerId_{{$k}}" class="form-control" value="{{$k}}">
        <input type="hidden" name="txtLokalerValue[{{$k}}]" id="txtLokalerValue_{{$k}}" class="form-control" lokaletype="{{$lokaletypesstatus[$k]}}" value="{{$lokaletype}}">
        @endforeach
    </div>
    <div id="divLokaletyperProgramCodeField">
        @foreach($lokaletypes2 as $k2=>$lokaletype2)
            <input type="hidden" name="txtLokalerId2[{{$k2}}]" id='txtLokalerId2_{{$k2}}' value="{{$k2}}"/>
            <input type="hidden" name="txtProgramCode[{{$k2}}]" id='txtProgramCode_{{$k2}}' class="form-control" lokaletype2="{{$lokaletypesstatus2[$k2]}}"  value="{{$lokaletype2}}">
        @endforeach
    </div>
@endif
    @php $i= 0; @endphp
    <div class="row">
        <div class="col-md-12">
            <div class="widget widget-green">
                <div class="widget-title">
                    <h3><i class="icon-building"></i> Lokaler</h3>
                </div>
                <input type="hidden" name="lokalerSorted" id="lokalerSorted">
                <div class="widget-content">
                    <div class="row headerTable">
                        <ul id="tilbud-header">
                            <li>
                                <div class="row headerTable">
                                    <div class="tilbud-lokalebeskrivelse">
                                        Lokalebeskrivelse
                                    </div>
                                    <div class="tilbud-lokaletype">
                                        Lokaletype
                                    </div>
                                    <div class="tilbud-kvm" style="margin-left: -5px !important;">
                                        Kvm
                                    </div>
                                    <div class="tilbud-program">
                                        Program
                                    </div>
                                    <div class="tilbud-procent" style="margin-left: -5px !important;">
                                        &nbsp;%
                                    </div>
                                    <div class="tilbud-floortype" style="margin-left: -5px !important;">
                                        Lokalekode
                                    </div>
                                    <div class="tilbud-floorcode" style="margin-left: -5px !important;">
                                        Nummer
                                    </div>
                                    <div class="tilbud-bemaerkning" style="margin-left: -8px !important;">
                                        Bemærkning
                                    </div>
                                    <div class="tilbud-tid" style="margin-left: -5px !important;">
                                        Tid
                                    </div>
                                    <div class="tilbud-kvmydelse" style="margin-left: -18px !important;">
                                        Kvm.<br>Ydelse
                                    </div>
                                    @if($fetchCompany->member_ship == 'pro')
                                    <div class="tilbud-slet" style="margin-left: -18px !important;">
                                        Uge/<br>dage 
                                    </div>
                                    <div class="tilbud-slet" style="margin-left: -18px !important;">
                                    Dørmærk
                                    </div>
                                    @endif
                                    <div class="tilbud-slet" style="margin-left: 3px !important;">
                                        Slet
                                    </div>
                                    <div class="tilbud-kopier" style="margin-left: -25px !important;">
                                        Kopier
                                    </div>
                                    <div class="tilbud-sideskift" style="margin-left: 3px !important;">
                                        Side<br>skift
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <div>
                            <ul id="lokalerSort">
                                <li id="row_lokaltid" data-key="lokaltid" data-id="lokaltid" class="clonable">
                                    <div class="row">
                                        <div class="tilbud-lokalebeskrivelse" style="padding-right: 0px !important;">
                                            <input type="text" name="lokalebetegnelse[lokaltid]" style="width: 100%; min-width: 110px;" id="lokalebetegnelse_lokaltid" class="lokalebetegnelse input-sm form-control col-md-12">
                                            {{-- @if($fetchCompany->c_modul_translate == 1) --}}
                                            @if($fetchCompany->c_modul_translate == 1)
                                                <label name="lokalebetegnelse_eng[lokaltid]" class="lokalebetegnelse_eng"  id="lokalebetegnelse_eng_lokaltid"></label>
                                                <input type="hidden" name="lokalebetegnelse_trans[lokaltid]" class="lokalebetegnelse_trans" id="lokalebetegnelse_trans_lokaltid">
                                            @endif 
                                            <label class="tilbud_msg3" id="tilbud_msg3_lokaltid"></label>   
                                        </div>
                                        <div class="tilbud-lokaletype"><!-- NB "tilbud-" -->
                                            <select name="lokaletype[lokaltid]" id="lokaletype_lokaltid" data-localid="lokaltid" class="updateLineValue lokaletype_lokaltid lokaletype input-sm form-control col-md-12" onchange="update_lineTime('lokaltid', 1, 1, 1);">
                                            @foreach($lokaletyper as $l)
                                                @if($fetchCompany->member_ship == 'pro')
                                                    @if(isset($lokaletypes[$l->id]) && $lokaletypes[$l->id] != '')
                                                    @php $lokaletypeVal = $lokaletypes[$l->id]; @endphp
                                                    @else 
                                                    @php $lokaletypeVal = 100; @endphp
                                                    @endif
                                                    <option value="{{ $l->id }}">{{ $l->lokale_navn }} ({{ $lokaletypeVal }}%)</option>
                                                @else
                                                    <option value="{{ $l->id }}">{{ $l->lokale_navn }}</option> 
                                                @endif
                                            @endforeach
                                            </select>        
                                        </div>
                                        <div class="tilbud-kvm" style="margin-left: -10px !important;">
                                            <input type="text" name="kvm[lokaltid]"  class="updateLineValue kvm_lokaltid kvm input-sm form-control col-md-12"  data-localid="lokaltid" value="0" style="min-width: 80px" min="0" onchange="update_lineTime('lokaltid', 0, 1);">
                                            <input type="hidden" name="rowindex[lokaltid]" id="rowindex_lokaltid" class="rowindex input-sm form-control col-md-12" value="1">
                                        </div>
                                        <div class="tilbud-program">
                                            <select name="hverdag[lokaltid]" id="hverdag_lokaltid"  class="updateLineValue hverdag_lokaltid hverdag input-sm form-control col-md-12"  data-localid="lokaltid" style="min-width:70px"  onchange="update_lineTime('lokaltid', 0, 1);">
                                                <option value="xxx">Ingen</option>
                                            </select>
                                        </div>
                                        <div class="tilbud-procent" style="margin-left: -5px !important;">
                                            <input type="text" name="procent[lokaltid]" class="updateLineValue procent_lokaltid procent input-sm form-control col-md-12"  data-localid="lokaltid" style="min-width: 60px" value="100" min="1" onchange="update_lineTime('lokaltid', 0, 1);">
                                        </div>
                                        <div class="tilbud-floortype" style="margin-left: -5px !important;">
                                            <input type="text" name="floortype[lokaltid]" class="floortype field-floortype input-sm form-control col-md-12" placeholder="BS">
                                        </div>
                                        <div class="tilbud-floorcode" style="margin-left: -5px !important;">
                                            <input type="text" name="floorcode[lokaltid]" class="floorcode input-sm form-control col-md-12" value="001">
                                        </div>
                                        <div class="tilbud-bemaerkning" style="margin-left: -5px !important;">
                                            <input type="text" name="bemaerkning[lokaltid]" class="bemaerkning input-sm form-control col-md-12">
                                            {{-- @if($fetchCompany->c_modul_translate == 1) --}}
                                            @if($fetchCompany->c_modul_translate == 1)
                                                <label name="bemaerkning_eng[lokaltid]" class="bemaerkning_eng" ></label>
                                                <input type="hidden" name="bemaerkning_trans[lokaltid]" class="bemaerkning_trans">
                                            @endif
                                            <div class="div_lokalerDay">
                                            </div>
                                        </div>
                                        <div class=" timesum tilbud-tid" id="tid_lokaltid" >
                                            0 m
                                        </div>
                                        <div class="moneysum tilbud-kvmydelse" id="ydelse_lokaltid" style="margin-left: -15px !important;">
                                            0,00
                                        </div>
                                        @if($fetchCompany->member_ship == 'pro')
                                        <div class="tilbud-slet" style="width:4.5% !important; margin-left: -22px !important;">
                                            <input type="hidden" class="hiddenSmallSvgfield" id="hiddenSmallSvgfield_lokaltid" value="">
                                            <div class="smallSvgDiv" style="display:none;" data-localid="lokaltid"  data-toggle="modal" data-target="#modalDays" id="smallSvgDiv_lokaltid"></div>
                                            <!--<img src="{{ secure_url('images/calendar_27.png') }}" class="smallCheckBox" data-localid="lokaltid"  data-toggle="modal" data-target="#modalCheckBoxDays" id="smallCheckBox_lokaltid"/>-->
                                            <!-- class="smallCheckBox" data-localid="lokaltid"  data-toggle="modal" data-target="#modalCheckBoxDays" id="smallCheckBox_lokaltid" -->
                                            <div class="div_uge_dage"  id="div_uge_dage_lokaltid" style="width:24px;">
                                            </div>
                                            <style>
                                            .cb_input{
                                                width: 7px !important;
                                                height: 7px !important;
                                                margin: 0px !important;
                                                display: inline-block;
                                                float: left !important;
                                                background-color: !#ccc;
                                            }    
                                            </style>

                                        </div>
                                        <div class="tilbud-slet">
                                            <div  class="smallCheckBox" data-localid="lokaltid"  data-toggle="modal" data-target="#modalCheckBoxDays" id="smallCheckBox_lokaltid">
                                                <i class="icon-calendar"></i>
                                            </div>
                                            <div style="width:100%; clear:both !important; margin-left:-9px; margin-top:5px;" class="tilbud-msg2">
                                                <label id="tilbud_msg2_lokaltid"></label>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="tilbud-slet">
                                            <i class="icon-trash deleteLine" data-localid="lokaltid" title="Slet linje" onclick="deleteLine('lokaltid');"></i>
                                        </div>
                                        <div class="tilbud-kopier" style="margin-left:-25px !important;">
                                            <i class="icon-tags dublicateLine" data-localid="lokaltid" title="Kopier linje" onclick="dublicateLine('lokaltid', NULL, 2);"></i>
                                        </div>
                                        <div class="tilbud-sideskift" style="margin-left: 0px !important;">
                                            <input type="checkbox" name="sideskift[lokaltid]" value="1" onclick="allow_sideskift('lokaltid');" class="sideskift input-sm form-control col-md-12" style="width: 14px;">
                                            <input type="hidden" name="sideskift_val[lokaltid]" value="0" class="sideskift_val input-sm form-control col-md-12">
                                        </div>
                                        <div class="tilbud-msg">
                                            <label id="tilbud_msg_lokaltid"></label>
                                        </div>
                                    </div>
                                    <div class="row sideskift_div" style="width: 100%;">
                                        <div class="tilbud-lokalebeskrivelse" style="margin: auto 14PX; width: 100%;">
                                            <div class="tilbud-lokalebeskrivelse" style="margin: auto 14px; width: 100%; text-align: center; color: red; font-size: 10px !important;">
                                                <!--  <hr style="border: 0; height: 2px; margin: 0; background-image: linear-gradient(180deg,#ccc,#000); border-radius: 5px;"> -->
                                                ------------------ Sideskift ----------------------
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="no_of_rows" id="no_of_rows" value="1" class="sideskift_val input-sm form-control col-md-12">
                        <input type="hidden" name="row_index" id="row_index" value="1" class="sideskift_val input-sm form-control col-md-12">
                        
                        <div class="row" style="margin-top: 10px">
                            <div class="col-md-3">
                                <button type="button" class="btn btn-iconed btn-default col-md-12"  onclick="dublicateLine('lokaltid');"><i class="icon-plus icon-left"></i> Tilføj linje</button>
                            </div>
                            @php $c = 1; @endphp
                            @foreach($lokaletyper as $l)
                            @php $set = json_decode($l->regler_json); @endphp
                                @if($set->hurtig == 1)
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-iconed btn-info col-md-12 dubtrans" id="btn_lokal_{{@$l->id}}"  onclick="dublicateLine('lokaltid',{{ $l->id }});">
                                        <i class="icon-plus icon-left"></i> {{ $l->lokale_navn }}
                                        </button>
                                    </div>
                                    @php $c++; @endphp
                                    @if($c%4 == 0)
                                        </div>
                                        <div class="row">
                                    @endif
                                @endif
                            @endforeach
                            @php $i = 0; @endphp
                        </div>
                        <div id="status" style="margin-top: 10px"></div>
                    </div>
                </div>
            </div>
        </div>
        <input value="0" id="lokalerIndex" type="hidden"/>
        <select id="hiddenList" style="display:none;">
            <option value="xxx">Ingen</option>
            @foreach($koder as $index_koder=>$k)
               {{-- @if($i != 112) --}}
               <option value="{{ $index_koder }}">{{ $k }}</option>
               {{-- @endif --}}
                @php $i++; @endphp
            @endforeach
        </select>
        <h3>Udspecifer tilkøb</h3>    
        <div class="row" style="padding-right:15px !important;">
            <div class="col-md-4" style="float:right;">
                <div class="widget widget-blue">
                <div class="widget-title">
                    <h3><i class="icon-plus-sign"></i> Vinduespolering</h3>
                </div>
                
                <div class="widget-content">
                    <div class="row">
                    <div id="status_vinduespudsning">Der er ikke valgt vinduespolering</div>
                        <button class="btn btn-info btn-lg col-md-12" data-toggle="modal" data-target="#modalVindue">
                        Ret info for vinduespolering
                        </button>
                    </div>
                </div>
                </div>
                <div class="widget widget-blue">
                <div class="widget-title">
                    <h3><i class="icon-plus-sign"></i> Gulv</h3>
                </div>
                
                <div class="widget-content">
                    <div class="row">
                    <div id="status_gulv">Der er ikke valgt opgave for gulv</div>
                        <button class="btn btn-info btn-lg col-md-12" data-toggle="modal" data-target="#modalGulv">
                        Ret info for gulv
                        </button>
                    </div>
                </div>
                </div>

                <div class="widget widget-blue">
                    <div class="widget-title">
                        <h3><i class="icon-plus-sign"></i> Hovedrengøring</h3>
                    </div>
                    
                    <div class="widget-content">
                    @if($fetchCompany->member_ship == 'pro')
                        <div class="row">
                            <div id="status_hovedrengoring">Der er ikke valgt opgave for hovedrengøring</div>
                            <input class="form-control" type="hidden" id="extraHoved" name="extraHoved">
                            <button class="btn btn-info btn-lg col-md-12" data-toggle="modal" data-target="#modalHovedrengoring">
                            Ret info for hovedrengøring
                            </button>
                        </div>
                    @else 
                        <div class="form-group">
                            <label>Hovedrengøring</label>
                            <div class="input-group input-group-sm">
                                <input class="form-control" type="text" name="extraHoved">
                                <span class="input-group-addon">kr.</span>  
                            </div>
                            <div class="help-block">
                                <textarea name="extraHovedNote" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    @endif
                    </div>
                </div>

                <!--<div class="widget widget-blue">
                <div class="widget-title">
                    <h3><i class="icon-plus-sign"></i> Hovedrengøring</h3>
                </div>
                
                <div class="widget-content">
                    <div class="form-group">
                    <label>Hovedrengøring</label>
                    <div class="input-group input-group-sm">
                        <input class="form-control" type="text" name="extraHoved">
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <div class="help-block">
                        <textarea name="extraHovedNote" class="form-control" rows="2"></textarea>
                    </div>
                    </div>
                </div>

                </div>-->
            </div>
            <div class="col-md-8" style="float:left; padding-left: 0px; padding-right: 0px;">
                <div class="col-md-6"  style="float:right;">
                    <div class="widget widget-blue">
                        <div class="widget-title">
                            <h3><i class="icon-plus-sign"></i> Ekstra pr. måned</h3>
                        </div>
                        
                        <div class="widget-content">
                            <div class="row">
                                <div class="form-group">
                                    <label>Kørsel</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" type="text" name="extraKoersel" value="0"  min="0">
                                        <span class="input-group-addon">kr</span> 
                                    </div>
                                    <div class="help-block"><textarea name="extraKoerselNote" class="form-control" rows="2"></textarea></div>
                                </div>
                                <div class="form-group">
                                    <label>Maskinleje</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" type="text" name="extraRent" value="0"  min="0">
                                        <span class="input-group-addon">kr.</span>  
                                    </div>
                                    <div class="help-block"><textarea name="extraRentNote" class="form-control" rows="2"></textarea></div>
                                </div>
                                <div class="form-group">
                                    <label>Øvrige</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" type="text" name="extraOevrige" value="0"  min="0">
                                        <span class="input-group-addon">kr.</span>  
                                    </div>
                                    <div class="help-block">
                                    <textarea name="extraOevrigeNote" class="form-control" rows="2"></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Periodisk tid</label>
                                        <div class="input-group input-group-sm">
                                            <input class="form-control changecalculated" type="text" name="extraPeriod" value="">
                                            <span class="input-group-addon">timer</span>  
                                        </div>
                                        <div class="help-block">
                                            <textarea name="extraPeriodNote" class="form-control" rows="2"></textarea>
                                        </div>
                                    </div>
                                @if($fetchCompany->member_ship == 'pro') 
                                    <div class="form-group">
                                        <label>Inkludere Helligdag</label>
                                        <div class="input-group input-group-sm">
                                            <input class="form-control  changecalculated" id="extraHelligdagstillaeg" type="text" name="extraHelligdagstillaeg" value="">
                                            <span class="input-group-addon">dag</span> 
                                        </div>
                                        <div class="help-block">
                                            <textarea id="extraHelligdagstillaegNote" name="extraHelligdagstillaegNote" class="form-control" rows="2"></textarea>
                                        </div>
                                    </div>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" style="float:left;">
                    <div class="widget widget-blue">
                        <div class="widget-title">
                            <h3><i class="icon-plus-sign"></i> Ekstra pr. gang</h3>
                        </div>
                        <div class="widget-content">
                            <div class="row">
                                <div class="form-group">
                                    <label>Ekstra tid</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" type="text" name="extraTime" value="">
                                        <span class="input-group-addon">minutter</span> 
                                    </div>
                                    <div class="help-block">
                                        <textarea name="extraTimeNote" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Gå tid</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" type="text" name="extraWalking" value="">
                                        <span class="input-group-addon">minutter</span> 
                                    </div>
                                    <div class="help-block">
                                        <textarea name="extraWalkingNote" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="widget widget-blue">
                        <div class="widget-title">
                            <h3><i class="icon-plus-sign"></i> Kommentar</h3>
                        </div>
                        <div class="widget-content">
                            <div class="row">
                                <div class="form-group">
                                
                                    <div class="help-block">
                                        <textarea id="opretcommentNote" name="opretcommentNote" class="form-control" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--<div class="widget widget-blue">
                        <div class="widget-title">
                            <h3><i class="icon-plus-sign"></i> Ekstra pr. år</h3>
                        </div>
                        <div class="widget-content">
                            <div class="row">
                                <div class="form-group">
                                    <label>Helligdagstillæg</label>
                                    <div class="input-group input-group-sm">
                                        <input class="form-control changecalculated" id="extraHelligdagstillaeg" type="text" name="extraHelligdagstillaeg" value="">
                                        <span class="input-group-addon">kr.</span> 
                                    </div>
                                    <div class="help-block">
                                        <textarea id="extraHelligdagstillaegNote" name="extraHelligdagstillaegNote" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>-->

                </div>
            </div>
        </div>
        <h3>Tilpas tilbud</h3>
        @php
        $info=json_decode($fetchCompany->setting_payment);
        $trail=false;
    
        if(isset($info->prove) && $info->prove > ""){
          $trail=true;
        }
      @endphp
        <div class="row" style="padding-right:15px !important;">
            <div class="col-md-4">
                <div class="widget widget-red">
                <div class="widget-title">
                    <h3><i class="icon-check"></i> Tilpas tiden</h3>
                </div>
        
                <div class="widget-content">
                    <div class="row">
                    <div class="form-group">
                        <label>Beregnet tid</label>
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="timeTotal"  id="timeTotal" data-calculatedtimeHour="0" data-calculatedtimeMin="0">
                        <span class="input-group-addon">pr. gang</span> 
                        </div>    
                    </div>
                    
                    <div class="form-group">
                        <label>Beregnet ekstra tid</label>
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="timeExtraTotal"  id="timeExtraTotal" data-calculatedtimeHour="0" data-calculatedtimeMin="0">
                        <span class="input-group-addon">pr. gang</span> 
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Afrundet tid</label>
                        <div class="input-group input-group-sm">
                        <input type="text" data-calculatedtimeHour="0" id="calculatedtimeHour" name="calculatedtimeHour" class="changecalculated form-control" placeholder="0" min="0">
                        <span class="input-group-addon">timer</span>
                        <input type="text" data-calculatedtimeMin="0" min="0" max="59"  class="changecalculated form-control" id="calculatedtimeMin" name="calculatedtimeMin" placeholder="0">
                        <span class="input-group-addon">min</span>
                                    
                        </div>
                        <span class="help-block" id="statusCalculated"></span>
                    </div>
                    <span  id="statusCalculatedMonth"></span>
                    @if($fetchCompany->member_ship == 'pro')
                    <br>
                    <span  id="statusCalculatedHelligdagstillag"></span>
                    @endif
                    </div>
                </div>
                </div>
            
                <div class="widget widget-red">
                    <div class="widget-title">
                        <h3><i class="icon-check"></i> Fordel tiden</h3>
                    </div>
                    <div class="widget-content">
                        <div class="row">
                        <div class="form-group">
                            <label>Aften tid pr. gang</label>
                            <div class="input-group input-group-sm">
                            <input class="form-control changecalculated" min="0"  type="text" name="timeBonusAften"  id="timeBonusAften">
                            <span class="input-group-addon">timer</span>  
                            </div>
                        </div>
            
                        <div class="form-group">
                            <label>Nat tid pr. gang</label>
                            <div class="input-group input-group-sm">
                            <input class="form-control changecalculated" min="0" type="text" name="timeBonusNat"  id="timeBonusNat">
                            <span class="input-group-addon">timer</span>  
                            </div>    
                        </div>
            
                        <div class="form-group">
                            <label>Weekend tid pr uge</label>
                            <div class="input-group input-group-sm">
                            <input class="form-control changecalculated" min="0" type="text" name="timeBonusWeekend"  id="timeBonusWeekend">
                            <span class="input-group-addon">timer</span>  
                            </div>    
                        </div>
            
                        </div>
                    </div>
                </div>
                <!-- {{ $has_admin }} -->
                @if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                <div class="widget widget-red">
                    <div class="widget-title">
                        <h3><i class="icon-check"></i> Basisydelse</h3>
                    </div>
                    <div class="widget-content">
                        <div class="row">
                        <div class="form-group">
                            <label>
                                <div style="display: inline-block; float: left; margin-top: -10px;">
                                    <input type="checkbox" name="basisydelse1_cb" value="1" id="basisydelse1_cb" class="input-sm form-control" style="width: 14px;"  checked="checked" disabled></div> 
                                <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                    Basisydelse 1
                                </div>
                            </label>
                            <div class="input-group input-group-sm">
                            <input class="form-control" min="0"  type="text" name="basisydelse1_txt"  id="basisydelse1_txt" value=""  readonly="readonly">
                            <span class="input-group-addon">kr.</span>  
                            </div>
                            <div class="help-block">
                            <textarea name="basisydelse1_detail" id="basisydelse1_detail" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
            
                        <div class="form-group">
                            <label>
                                <div style="display: inline-block; float: left; margin-top: -10px;">
                                    <input type="checkbox" name="basisydelse2_cb" value="1" id="basisydelse2_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                    Basisydelse 2
                                </div>
                            </label>
                            <div class="input-group input-group-sm">
                            <input class="form-control" min="0" type="text" name="basisydelse2_txt"  id="basisydelse2_txt" value="">
                            <span class="input-group-addon">kr.</span>  
                            </div> 
                            <div class="help-block">
                            <textarea name="basisydelse2_detail" id="basisydelse2_detail" class="form-control" rows="2"></textarea>
                            </div>   
                        </div>
            
                        <div class="form-group">
                            <label>
                                <div style="display: inline-block; float: left; margin-top: -10px;">
                                    <input type="checkbox" name="basisydelse3_cb" value="1" id="basisydelse3_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                    Basisydelse 3
                                </div>
                            </label>
                            <div class="input-group input-group-sm">
                            <input class="form-control" min="0" type="text" name="basisydelse3_txt"  id="basisydelse3_txt" value="">
                            <span class="input-group-addon">kr.</span>  
                            </div>
                            <div class="help-block">
                            <textarea name="basisydelse3_detail" id="basisydelse3_detail" class="form-control" rows="2"></textarea>
                            </div>    
                        </div>
            
                        </div>
                    </div>
                </div>
                @endif
            </div>
            
            <div class="col-md-4">
                <div class="widget widget-red">
                <div class="widget-title">
                    <h3><i class="icon-check"></i> Tilpas prisen</h3>
                </div>
                
                <div class="widget-content">
                    <div class="row">
                    <div class="form-group">
                        <label>Månedligt vederlag</label>
                        @if($fetchCompany->member_ship == 'pro')
                            <span id="div_helligdagstillag" style="margin-top: -5px !important; margin-bottom: 5px !important;" class="help-block"></span>
                            <input id="helligdagKr" name="helligdagKr" value="0" type="hidden" />
                        @endif        
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="vederlagKr"  id="vederlagKr">
                        <span class="input-group-addon">kr.</span>  
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label>Medarbejder udgift</label>
                        @if($fetchCompany->member_ship == 'pro')
                        <span id="div_medarbejderUdgiftKr" style="margin-top: -5px !important; margin-bottom: 5px !important;" class="help-block"></span>
                        <input id="medarbejderUdgiftKr" name="medarbejderUdgiftKr" value="" type="hidden" />
                        @endif
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="medarbejderKr"  id="medarbejderKr" >
                        <span class="input-group-addon">kr.</span>  
                        </div>
                    </div>
                    
                    <div class="form-group">
                            <label>Materiale udgifter</label>
                            <div class="input-group input-group-sm">
                            <input class="form-control changecalculated" disabled="disabled" type="text" name="materialeKr"  id="materialeKr" >
                            <span class="input-group-addon">kr.</span>  
                            </div>
                            <span class="help-block" id="globalMaterialeUdgifterText"></span>
                        </div>
                    
                    <div class="form-group">
                        <label>Samlede udgifter</label>
                        <span class="help-block">Medarbejder udgift + Materiale udgifter</span>
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="udgifterKr"  id="udgifterKr" >
                        <span class="input-group-addon">kr.</span>  
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Afrundet pris</label>
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated"  type="text" name="calculatedprice"  id="calculatedprice"  placeholder="0" min="0" autocomplete="off">
                        <span class="input-group-addon">kr.</span>  
                        </div>
                        <span class="help-block" id="statusCalculatedPrice"></span>
                        <span class="help-block" id="statusDaekningsbidrag"></span>
                    </div>
                    </div>
                </div>
                </div>
            @if($fetchCompany->member_ship == 'pro')
                <div class="widget widget-red">
                    <div class="widget-title">
                        <h3><i class="icon-check"></i> Indexregulering</h3>
                    </div>
                    
                    <div class="widget-content">
                        <div class="row">
                            <div id="indexregulering">
                                <div class="form-group">
                                    <div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">
                                        <input class="form-control" type="text" id="indexreguleringYear_0" name="indexreguleringYear[]" value='<?=date('Y')+1; ?>'>
                                    </div>
                                    <div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">
                                    <input class="form-control" percentageindex="0" id="indexreguleringPercentage_0" type="text" name="indexreguleringPercentage[]" placeholder="0,00" onblur="blurIndexreguleringPercentage(0, 0)">
                                        <span class="input-group-addon">%</span>  
                                    </div>
                                    <div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">
                                        <input class="form-control" type="text" id="indexreguleringTotal_0" name="indexreguleringTotal[]" onblur="blurIndexreguleringPercentage(0, 1)">
                                    </div>
                                    <div style="clear:both !important;"></div>
                                    <div class="help-block" id="samlede_udgifter_0"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group input-group-sm col-md-12" style="text-align: right;">
                                    <a href="#" id="addIndexreguleringFields" onclick="return false;" addYear="<?=date('Y')+1; ?>" style="color:#00b5da !important;">+ tilføje år</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>    
            @endif



            @if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                    <div class="widget widget-red" style="margin-top: -36px;" id="dasisydelse_facility_service">
                        <div class="widget-title">
                            <h3><i class="icon-check"></i> Økonomi facility service</h3>
                        </div>
                        <div class="widget-content">
                            <div class="row">
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="elektriker_cb" value="1" id="elektriker_cb"  checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Elektriker (1000)
                                    </div>
                                </label>  
                            </div>
                
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="vvs_cb" value="1" id="vvs_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        VVS (1001)
                                    </div>
                                </label>
                            </div>
                
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="kloak_service_cb" value="1" checked="checked" id="kloak_service_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Kloak-service (1002)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="tomrer_cb" value="1" checked="checked" id="tomrer_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Tømrer (1003)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="ventilation_cb" value="1" checked="checked" id="ventilation_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Ventilation (1004)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="maler_cb" value="1" checked="checked" id="maler_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Maler (1006)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="murer_cb" value="1" id="murer_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Murer (1006)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="facaderensFliserens_cb" value="1" checked="checked" id="facaderensFliserens_cb" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Facaderens & Fliserens (1008)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="glarmester_cb" value="1" id="glarmester_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Glarmester (1009)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="Porte_cb" value="1" id="Porte_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Porte/Døre & Læsseramper (Montør) (1010)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="gulve_cb" value="1" id="gulve_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Gulve Epoxy og Industri (1011)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="rengoring_cb" value="1" id="rengoring_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Rengøring inde/ude Byggeplads (1012)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="Vicevrt_cb" value="1" id="Vicevrt_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Vicevært (1013)
                                    </div>
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <div style="display: inline-block; float: left; margin-top: -10px;">
                                        <input type="checkbox" name="materialer_cb" value="1" id="materialer_cb" checked="checked" class="input-sm form-control" style="width: 14px;"></div> 
                                    <div style="display: inline-block; float: left;  padding-top:10px; margin-top:-10px; margin-left: 6px;">
                                        Materialer (1111)
                                    </div>
                                </label>
                            </div>
                            
                
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            
        
            <div class="col-md-4">
                <div class="widget widget-red">
                <div class="widget-title">
                    <h3><i class="icon-check"></i> Vælg dokumenter</h3>
                </div>
                
                <div class="widget-content">
                    <div class="form-group">
                    <label>Vælg skabelon</label>
                    <select name="skabelon" id="skabelon" class="form-control" onchange="DragSelect(this.value)">
                        @if($fetchCompany->member_ship == "pro")
                        @if($trail==false)
                            <option value="premium">Premium skabelon</option>
                        @endif
                        @endif
                        <option value="basis">Basis skabelon</option>
                        @foreach($skabeloner as $s)
                        <option value="{{ $s->id }}">{{ $s->titel }}</option>
                        @endforeach
                    </select>
                    </div>
                    @if($fetchCompany->member_ship == 'pro')
                        <div id="need_lokalekode" class="form-group"> 
                            <input type="checkbox" id="need_lokalekode_val" name="need_lokalekode_val" value="1">
                            <label style="font-weight: normal !important;">Skjul kvadratmeter i tilbud</label>
                        </div>
                    @endif

                    <div class="row">
                    <input type="hidden" name="dokumenterSorted" id="dokumenterSorted" value="" />
                    <input type="hidden" name="dokumenterSorted_cus" id="dokumenterSorted_cus" value="" />
                    <input type="hidden" name="dokumenterSorted_cus_smp_new" id="dokumenterSorted_cus_smp_new" value="" />
                    
                    <div>
                        <h4>Dokumenter til tilbudsgenerering</h4>
                        
                        <div id="hide_show">
                            <ul id="sortable1" class="droptrue" style="min-height: 50px">
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_forside">
                                Forside (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                                Introduktionsbrev (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_tilbud">
                                Tilbudsspecifikation (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_service">
                                Servicebeskrivelse (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                                Rengøringsinskruktion (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="aftale" id="skab_aftale">
                                Serviceaftale (Fra skabelon)
                                </li>
                            </ul>
                        </div>
        
                        <div id="show_hide" >
                            <ul id="sortable3" class="droptrue_cus" style="min-height: 50px">
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_forside">
                                Forside (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                                Index (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_tilbud">
                                Intro (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_service">
                                Økonomi (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_rengoring">
                                Resumé (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_nservice">
                                Service (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_bleg">
                                Bilag (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="aftale" id="skab_eservice">
                                Serviceaftale (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_kviltest">
                                Kvalitet (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_miljo">
                                Miljø (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_personal">
                                Personale (Fra skabelon)
                                </li>
                            </ul>
                        </div>
                        <!-- Rengo Template -->
                        <div id="rengo_container" style="display: none;" >
                            <ul id="sortable4" class="droptrue_cus_smp_new" style="min-height: 50px">
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="forside" id="skab_forside">
                                Forside (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="index" id="skab_index">
                                Index (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                                Intro (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="profil" id="skab_profil">
                                Profilbrochure (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_service">
                                Økonomi (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                                Resumé (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="nservice" id="skab_nservice">
                                Service (Fra skabelon)
                                </li>
                                
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="eservice" id="skab_eservice">
                                Serviceaftale (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="kviltest" id="skab_kviltest">
                                Kvalitet (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="miljo" id="skab_miljo">
                                Miljø (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="personal" id="skab_personal">
                                Personale (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="ydelser" id="skab_ydelser">
                                Ydelser (Fra skabelon)
                                </li>    
                            </ul>
                    </div>
                    <!-- End Rengo Template -->
                    <!-- Landsdaekkende Aftaler -->
                    <div id="landsdaekkende_aftaler_container" >
                        <ul id="sortable4" class="droptrue_cus_landsdaekkende" style="min-height: 50px">
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="forside" id="skab_forside">
                            Forside (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="index" id="skab_index">
                            Index (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                            Intro (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="profil" id="skab_profil">
                            Profil (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                            Kundecenter (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_service">
                            Økonomi (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_nservice">
                            Serviceplan (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="aftale" id="skab_eservice">
                            Serviceaftale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_kviltest">
                            Kvalitet (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_miljo">
                            Miljø (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_personal">
                            Personale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="ydelser" id="skab_ydelser">
                            Ydelser (Fra skabelon)
                            </li>
                        </ul>
                    </div>
                    <!-- End Landsdaekkende Aftaler -->
                    <!-- Simpel -->
                    <div id="simpel_container" >
                        <ul id="sortable4" class="droptrue_cus_simpel" style="min-height: 50px">
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="forside" id="skab_forside">
                            Forside (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="index" id="skab_index">
                            Index (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                            Intro (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="profil" id="skab_profil">
                            Profil (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                            Kundecenter (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_service">
                            Økonomi (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_nservice">
                            Serviceplan (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="aftale" id="skab_eservice">
                            Serviceaftale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="ydelser" id="skab_ydelser">
                            Ydelser (Fra skabelon)
                            </li>
                        </ul>
                    </div>
                    <!-- End Simpel -->
                    <!-- Udvidet -->
                    <div id="udvidet_container" >
                        <ul id="sortable4" class="droptrue_cus_udvidet" style="min-height: 50px">
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="forside" id="skab_forside">
                            Forside (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="index" id="skab_index">
                            Index (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                            Intro (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="profil" id="skab_profil">
                            Profil (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                            Kundecenter (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_service">
                            Økonomi (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_nservice">
                            Serviceplan (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="aftale" id="skab_eservice">
                            Serviceaftale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_kviltest">
                            Kvalitet (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_miljo">
                            Miljø (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_personal">
                            Personale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="ydelser" id="skab_ydelser">
                            Ydelser (Fra skabelon)
                            </li>
                        </ul>
                    </div>
                    <!-- End Udvidet -->
                     <!-- Facilty Service -->
 
                    <div id="facility_service_container" >
                        <ul id="sortable4" class="droptrue_cus_facility_service" style="min-height: 50px">
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="forside" id="skab_forside">
                            Forside (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="index" id="skab_index">
                            Index (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_intro">
                            Intro (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="profil" id="skab_profil">
                            Profil (Fra skabelon)
                            </li>
                             
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="hotline2" id="skab_hotline2">
                            Økonomi (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="rengoring" id="skab_rengoring">
                            Kundecenter (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="servicecenter" id="skab_servicecenter">
                            Servicecenter (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="hotline" id="skab_hotline">
                            Hotline (Fra skabelon)
                            </li>
                            
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="service" id="skab_nservice">
                            Serviceplan (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="hotline3" id="skab_hotline3">
                            Serviceplanhaveservice (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="serviceplanejendomsservice" id="skab_serviceplanejendomsservice">
                            Serviceplanejendomsservice (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="serviceplanvintertjeneste" id="skab_serviceplanvintertjeneste">
                            Servicevintertjeneste (Fra skabelon)
                            </li>
                         
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="serviceaftalefacility" id="skab_serviceaftalefacility">
                            Serviceaftale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_kviltest">
                            Kvalitet (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_miljo">
                            Miljø (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="tilbud" id="skab_personal">
                            Personale (Fra skabelon)
                            </li>
                            <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="ydelser" id="skab_ydelser">
                            Ydelser (Fra skabelon)
                            </li>
                            
                        </ul>
                    </div>
                    </div>
                    </div>
        
                    <div>
                    <h4>Dokumenter du kan tilføje tilbudsgenerering</h4>
                    <ul id="sortable2" class="droptrue" style="min-height: 50px">
                        @foreach($dokumenter as $d)
                        <li class="ui-state-highlight finger btn-info btn-sm" data-type="dokument" data-id="{{  $d->id }}" id="doc_{{  $d->id }}">
                            {{ $d->titel }}
                        </li>
                        @endforeach
                    </ul>
                    </div>
                </div>
                </div>
            </div>  
        </div>
   
    </div>
    <div class="row">
        <input type="hidden" name="priceNormal" id="priceNormal" value="0">
        <input type="hidden" name="priceVindueIndvendige" id="priceVindueIndvendige" value="0">
        <input type="hidden" name="priceVindueUdvendige" id="priceVindueUdvendige" value="0">
        <input type="hidden" name="priceVindueInterne" id="priceVindueInterne" value="0">
        <input type="hidden" name="priceVindueAfrensning" id="priceVindueAfrensning" value="0">
        <input type="hidden" name="priceVindueAndet" id="priceVindueAndet" value="0">
        <input type="hidden" name="priceGulv" id="priceGulv" value="0">
        <input type="submit" class="col-md-12 btn btn-primary btn-lg se-tilbud-knap" value="Opret tilbud og tilpas dine tilbudsdokumenter" name="submit">
    </div>
    <div class="modal fade" id="modalVindue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Vinduespolering</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                <div class="form-group">
                    <label class="col-md-4 control-label">Fortjeneste</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueFortjeneste" value="{{ isset($data->extraVindueFortjeneste)?$data->extraVindueFortjeneste:'' }}">
                        <span class="input-group-addon">%</span>  
                    </div>
                    </div>

                </div>

                <div  class="form-group" style="border-bottom: 2px solid #CCCCCC"><hr></div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Indvendig polering</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueIndvendige" value="{{ isset($data->extraVindueIndvendige)?$data->extraVindueIndvendige:'' }}">
                        <span class="input-group-addon">kr</span> 
                    </div>

                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Afrundet pris</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue"  type="text" name="extraVindueIndvendigecalculatedprice"  id="extraVindueIndvendigecalculatedprice"  placeholder="0" min="0"  {{ (isset($data->extraVindueIndvendigecalculatedprice) && strlen($data->extraVindueIndvendigecalculatedprice) >= 1) ? 'value="'.$data->extraVindueIndvendigecalculatedprice.'"' : '' }}>
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <span class="help-block" id="statusextraVindueIndvendigecalculatedprice">+0 kr</span>
                    <span class="help-block" id="statusDaekningsbidragextraVindueIndvendigecalculatedprice">Dækningsgrad ikke beregnet</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Udvendig polering</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueUdvendige" value="{{ isset($data->extraVindueUdvendige)?$data->extraVindueUdvendige:'' }}">
                        <span class="input-group-addon">kr</span> 
                    </div>

                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Afrundet pris</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue"  type="text" name="extraVindueUdvendigecalculatedprice"  id="extraVindueUdvendigecalculatedprice"  placeholder="0" min="0"  {{ (isset($data->extraVindueUdvendigecalculatedprice) && strlen($data->extraVindueUdvendigecalculatedprice) >= 1) ? 'value="'.$data->extraVindueUdvendigecalculatedprice.'"' : '' }}>
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <span class="help-block" id="statusextraVindueUdvendigecalculatedprice">+0 kr</span>
                    <span class="help-block" id="statusDaekningsbidragextraVindueUdvendigecalculatedprice">Dækningsgrad ikke beregnet</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Intern polering</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueInterne" value="{{ isset($data->extraVindueInterne)?$data->extraVindueInterne:'' }}">
                        <span class="input-group-addon">kr</span> 
                    </div>

                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Afrundet pris</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue"  type="text" name="extraVindueInternecalculatedprice"  id="extraVindueInternecalculatedprice"  placeholder="0" min="0"  {{ (isset($data->extraVindueInternecalculatedprice) && strlen($data->extraVindueInternecalculatedprice) >= 1) ? 'value="'.$data->extraVindueInternecalculatedprice.'"' : '' }}>
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <span class="help-block" id="statusextraVindueInternecalculatedprice">+0 kr</span>
                    <span class="help-block" id="statusDaekningsbidragextraVindueInternecalculatedprice">Dækningsgrad ikke beregnet</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Afrensning</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueAfrensning" value="{{ isset($data->extraVindueAfrensning)?$data->extraVindueAfrensning:'' }}">
                        <span class="input-group-addon">kr</span> 
                    </div>

                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Afrundet pris</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue"  type="text" name="extraVindueAfrensningcalculatedprice"  id="extraVindueAfrensningcalculatedprice"  placeholder="0" min="0"  {{ (isset($data->extraVindueAfrensningcalculatedprice) && strlen($data->extraVindueAfrensningcalculatedprice) >= 1) ? 'value="'.$data->extraVindueAfrensningcalculatedprice.'"' : '' }}>
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <span class="help-block" id="statusextraVindueAfrensningcalculatedprice">+0 kr</span>
                    <span class="help-block" id="statusDaekningsbidragextraVindueAfrensningcalculatedprice">Dækningsgrad ikke beregnet</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Andet</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue" type="text" name="extraVindueAndet" value="{{ isset($data->extraVindueAndet)?$data->extraVindueAndet:'' }}">
                        <span class="input-group-addon">kr</span> 
                    </div>

                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Afrundet pris</label>
                    <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <input class="form-control changecalculatedVindue"  type="text" name="extraVindueAndetcalculatedprice"  id="extraVindueAndetcalculatedprice"  placeholder="0" min="0"  {{ (isset($data->extraVindueAndetcalculatedprice) && strlen($data->extraVindueAndetcalculatedprice) >= 1) ? 'value="'.$data->extraVindueAndetcalculatedprice.'"' : '' }}>
                        <span class="input-group-addon">kr.</span>  
                    </div>
                    <span class="help-block" id="statusextraVindueAndetcalculatedprice">+0 kr</span>
                    <span class="help-block" id="statusDaekningsbidragextraVindueAndetcalculatedprice">Dækningsgrad ikke beregnet</span>
                    </div>
                </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Gem ændringer</button>
            </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalGulv" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel">Gulv</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group">
                            <label class="col-md-4 control-label">Polish</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvPolish" value="">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Oliebehandling</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvOliering" value="">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Opskuring</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvOpskuring" value="">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Polering</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvPolering" value="">
                                    <span class="input-group-addon">kr</span> 
                                  </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrensning</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvAfrensning" value="">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Fortjeneste</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                <input class="form-control changecalculatedGulv" type="text" name="extraGulvFortjeneste" value="">
                                <span class="input-group-addon">%</span>  
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv"  type="text" name="calculatedpriceGulv"  id="calculatedpriceGulv"  placeholder="0" min="0">
                                    <span class="input-group-addon">kr.</span>  
                                </div>
                                <span class="help-block" id="statusCalculatedPriceGulv"></span>
                                <span class="help-block" id="statusDaekningsbidragGulv"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Gem ændringer</button>
                </div>
            </div>
        </div>
    </div>
    

    <div class="modal fade" id="modalHovedrengoring" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel">Hovedrengøring</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group" style="padding-left:20px;"><input type="radio" id="block1" class="block" name="block" value="1"></div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Antal kvadratmeter</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control extraCalculatedHovedrengoring1" type="text" id="extraAntalKvadratmeter" name="extraAntalKvadratmeter" value="">
                                    <span class="input-group-addon">m<sup>2</sup></span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">kvadratmeter pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control extraCalculatedHovedrengoring1" type="text" id="extraKvadratmeterPris" name="extraKvadratmeterPris" value="">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                                <label class="col-md-4 control-label">Fortjeneste</label>
                                <div class="col-md-8">
                                    <div class="input-group input-group-sm">
                                        <input class="form-control extraCalculatedHovedrengoring1" type="text" id="extraFortjenesteHovedrengoring1" name="extraFortjenesteHovedrengoring1" value="">
                                        <span class="input-group-addon">%</span> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                    <label class="col-md-4 control-label">Afrundet pris</label>
                                    <div class="col-md-8">
                                        <div class="input-group input-group-sm">
                                            <input class="form-control extraCalculatedHovedrengoring11" type="text" id="extraCalculatedHovedrengoring1" name="extraCalculatedHovedrengoring1" value="">
                                            <span class="input-group-addon">kr.</span> 
                                        </div>
                                    </div>
                                </div>
                        <div class="form-group">
                                <label class="col-md-4 control-label">&nbsp;</label>
                                <div class="col-md-8">
                                        <div id="result_hovedrengoring1" class="input-group input-group-sm" style="color:#46A31A">
                                            +0,00 kr.
                                        </div>
                                        <span class="help-block" style="display:none;" id="statusDaekningsbidraghovedrengoring1">Dækningsbidrag: 2,50kr. (9.09) %</span>
                                </div>
                            </div>
                        <div class="form-group">&nbsp;</div>
                        <div class="form-group" style="padding-left:20px;"><input type="radio" id="block2" class="block" name="block" value="2"></div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Tidsforbrug</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control extraCalculatedHovedrengoring2" type="text" id="extraTidsforbrug" name="extraTidsforbrug" value="">
                                    <span class="input-group-addon">timer</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Timepris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control extraCalculatedHovedrengoring2" type="text" id="extraTimepris" name="extraTimepris" value="">
                                    <span class="input-group-addon">kr</span> 
                                    </div>
                            </div>
                        </div>
                        <div class="form-group">
                                <label class="col-md-4 control-label">Fortjeneste</label>
                                <div class="col-md-8">
                                    <div class="input-group input-group-sm">
                                        <input class="form-control extraCalculatedHovedrengoring2" type="text" id="extraFortjenesteHovedrengoring2" name="extraFortjenesteHovedrengoring2" value="">
                                        <span class="input-group-addon">%</span> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                    <label class="col-md-4 control-label">Afrundet pris</label>
                                    <div class="col-md-8">
                                        <div class="input-group input-group-sm">
                                            <input class="form-control extraCalculatedHovedrengoring22" type="text" id="extraCalculatedHovedrengoring2" name="extraCalculatedHovedrengoring2" value="">
                                            <span class="input-group-addon">kr.</span> 
                                        </div>
                                    </div>
                                </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">&nbsp;</label>
                            <div class="col-md-8">
                                    <div id="result_hovedrengoring2" class="input-group input-group-sm" style="color:#46A31A">
                                        +0,00 kr.
                                    </div>
                                    <span class="help-block" style="display:none;" id="statusDaekningsbidraghovedrengoring2">Dækningsbidrag: 2,50kr. (9.09) %</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Gem ændringer</button>
                </div>
            </div>
        </div>
    </div>

    

    <div class="modal fade" style="display:none;" id="modalCheckBoxDays" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-days-cb">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myModalLabel">Ugedage for rengøring</h4>
                    </div>
                    <div class="modal-body  modal-body-days">
                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <div id="chMsg" style="font-size: 10px; color: red;">&nbsp;</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12" style="text-align: left; margin-left:25%; margin-right:25%;">
                                    <table style="font-size: 7pt; font-family:calibri; -ms-transform: translate(0px); -webkit-transform: translate(0px); transform: translate(0px); margin-bottom: 0.2in;">
                                    <tbody>
                                    <tr>
                                        <td class="top_0" style="width: 1.14in; height: 0.27in;">
                                            <p id="popup_title" style="font-size: 6pt; word-wrap: break-word;">&nbsp;</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="top2_0" style="height: 0.2in;">
                                            <p id="popup_date"></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="middel_0" style="height: 1.35in; vertical-align: top; padding: 0in; padding-top: 0.07in; ">
                                            <table style="font-size: 7pt;  margin: 0in;">
                                            <tbody>
                                            <tr>
                                                <td style="width: 0.38in;">&nbsp;</td>
                                                <td style="width: 0.21in; text-align: center; font-family: calibri;">S</td>
                                                <td style="width: 0.21in; text-align: center; font-family: calibri;">G</td>
                                                <td style="width: 0.21in; text-align: center; font-family: calibri;">I</td>
                                            </tr>
                                            <tr class="mon_line">
                                                <td style="text-align: right;">M</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="mon[]" id="mon_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="mon[]" id="mon_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="mon[]" id="mon_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="tue_line">
                                                <td style="text-align: right;">T</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="tue[]" id="tue_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="tue[]" id="tue_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="tue[]" id="tue_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="wed_line">
                                                <td style="text-align: right;">O</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="wed[]" id="wed_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="wed[]" id="wed_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="wed[]" id="wed_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="thu_line">
                                                <td style="text-align: right;">T</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="thu[]" id="thu_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="thu[]" id="thu_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="thu[]" id="thu_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="fri_line">
                                                <td style="text-align: right;">F</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="fri[]" id="fri_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="fri[]" id="fri_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="fri[]" id="fri_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="sat_line">
                                                <td style="text-align: right;">L</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sat[]" id="sat_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sat[]" id="sat_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sat[]" id="sat_2" class="ch_day"></td>
                                            </tr>
                                            <tr class="sun_line">
                                                <td style="text-align: right;">S</td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sun[]" id="sun_0" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sun[]" id="sun_1" class="ch_day"></td>
                                                <td style="text-align: center;"><input type="checkbox" value="1" name="sun[]" id="sun_2" class="ch_day"></td>
                                            </tr>
                                            </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="bottom_0" style="height: 0.30in; font-size: 5pt;">
                                            <p>Periodiske opgaver: 1 x mdl. <br> (se rengøringsplan)</p>
                                        </td>
                                    </tr>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
    
                        </div>
                    </div>
                    <div class="modal-footer  modal-footer-days">
                        <button type="button" class="btn btn-primary" id="btnCBSubmit" data-dismiss="modal">Gem ændringer</button>
                        <input type ="hidden" name = 'cb_hverdagval_modaldays' id="cb_hverdagval_modaldays" />
                        <input type ="hidden" name = 'cb_localid_modaldays' id="cb_localid_modaldays" />
                        <input type ="hidden" name = 'cb_firstVal' id="cb_firstVal" />
                        <input type ="hidden" name = 'cb_secondVal' id="cb_secondVal" />
                        <input type ="hidden" name = 'cb_thirdVal' id="cb_thirdVal" />
                    </div>
                </div>
            </div>
        </div>
</form>
<input type="hidden" name="changeEditor" id="changeEditor" value="0">
<input type="hidden" id="rowVal" value="" floor-values="" floor-type-values="">
<input type="hidden" name="materialerOrgValue" id="materialerOrgValue" value="0">
<input type="hidden" name="materialerValue" id="materialerValue" value="0">
<input type="hidden" name="screen_width" id="screen_width" value="0">
<input type="hidden" name="full_screen_width" id="full_screen_width" value="0">
</div>
</div>
@if($fetchCompany->member_ship == 'pro')
<div id="slideTilbudDiv" style=" background: #2d3032; width: 792px; height: 100%; z-index: 1029; top: 60px; position: fixed; right: -764px;">
    <div style="width:28px; height: 100%;  float:left; display: block;">  
        <div id="openTilbud" style="background: #2d3032; float: left; display: block; padding: 6px; color: white; font-size: 22px; ">
        <i class="icon-chevron-left"></i>
        </div>
        <div id="closeTilbud" style="background: #2d3032; float: left; display: block; padding: 6px; color: white; font-size: 22px; display:none;">
        <i class="icon-remove"></i>
        </div>
        <div id="reloadTilbud" style="background: #2d3032; float: left; display: block; padding: 6px; color: white; font-size: 22px; display:none; ">
        <i class="icon-refresh"></i>
        </div>
    </div>
    <div style="width:764px; height: 100%; float:left; display: block; background: #F4F4F4; text-align: center;">
        <img id="loaderPopup" src="{{ secure_url('images/loader2.gif') }}" style="margin-top: 10%;" />
        <iframe id="docPopup" style="display:none;" title="description" width="100%" height="100%"></iframe>
    </div>
</div>
@endif     
        <script>
        function update_lineTime(id,clone, call=0, call2=0, call3=0, dont_trans=0, onpageload=0, call_update=0, dont_call_select=0, call_focusout=0)
        {
            //Update text:
            var called_update_lineTimeYdelse = 0;
            if(clone == "clone")//NYT!!
            {
                console.log('Call update_alllines');
                @php
                if($fetchCompany->member_ship == 'pro')
                {
                @endphp
                    if(dont_trans==0)
                    {
                        var lokaletype_txt = $("#lokaletype_"+id+"  option:selected").text();
                        var lokaletype_arr = [];
                        lokaletype_arr = lokaletype_txt.split(" (");
                        $("#lokalebetegnelse_"+id).attr('data-old',lokaletype_arr[0]).val(lokaletype_arr[0]);    
                        @php 
                        if($fetchCompany->c_modul_translate == 1) 
                        { 
                        @endphp
                            var lokale = ''; 
                            var trans_val ='';
                            lokale = lokaletype_arr[0];
                            if(lokale=='Aktivitetsrum')
                            {
                                trans_val = 'Activity room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Alrum')
                            {
                                trans_val = 'Family room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Arkiv')
                            {
                                trans_val = 'File';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Aula')
                            {
                                trans_val = 'Auditorium';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bad')
                            {
                                trans_val = 'Bath';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bibliotek')
                            {
                                trans_val = 'Library';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bodybike')
                            {
                                trans_val = 'Body bike';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Butik')
                            {
                                trans_val = 'Store';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnegarderobe')
                            {
                                trans_val = 'Children`s wardrobe';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnehaveklasse')
                            {
                                trans_val = 'Kindergarten class';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnetoilet')
                            {
                                trans_val = 'Children`s toilet';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Depot')
                            {
                                trans_val = 'Depot';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Dobbeltværelse')
                            {
                                trans_val = 'Double room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='EDB-lokale')
                            {
                                trans_val = 'Computer room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Enkeltværelse')
                            {
                                trans_val = 'Single room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fittness')
                            {
                                trans_val = 'Fitness';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Formning')
                            {
                                trans_val = 'Shaping';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Forrum')
                            {
                                trans_val = 'anteroom';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Frokoststue')
                            {
                                trans_val = 'Lunch Ground';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fysik')
                            {
                                trans_val = 'Physics';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fællesrum')
                            {
                                trans_val = 'Common room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Gang')
                            {
                                trans_val = 'walk';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Garderobe')
                            {
                                trans_val = 'Wardrobe';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Grupperum')
                            {
                                trans_val = 'Group room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Gymnastiksal')
                            {
                                trans_val = 'Gym hall';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hal')
                            {
                                trans_val = 'Hall';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Handicaptoilet')
                            {
                                trans_val = 'Handicap toilet';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hjemmekundskab')
                            {
                                trans_val = 'Home knowledge';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hobbyrum')
                            {
                                trans_val = 'Hobby room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hvilerum')
                            {
                                trans_val = 'Rest room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Håndarbejde')
                            {
                                trans_val = 'Needlework';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Institutionskøkken')
                            {
                                trans_val = 'Institutional kitchen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kantine')
                            {
                                trans_val = 'Canteen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Klasse')
                            {
                                trans_val = 'Grade';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Klinik')
                            {
                                trans_val = 'Clinic';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kontor')
                            {
                                trans_val = 'Office';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kontorlandskab')
                            {
                                trans_val = 'office Landscape';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Køkken')
                            {
                                trans_val = 'Kitchen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Køl/Frost')
                            {
                                trans_val = 'Cool/Freeze';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Laboratorie')
                            {
                                trans_val = 'Laboratory';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Legerum')
                            {
                                trans_val = 'Playroom';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Lærerforberedelse')
                            {
                                trans_val = 'Teacher preparation';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Lærerværelse')
                            {
                                trans_val = 'Teacher`s room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Musik')
                            {
                                trans_val = 'Music';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Møderum')
                            {
                                trans_val = 'meeting Room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Omklædning')
                            {
                                trans_val = 'Changing room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Personalerum')
                            {
                                trans_val = 'Crew';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Pissoire')
                            {
                                trans_val = 'Pissoire';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Print/Kopi')
                            {
                                trans_val = 'Print / Copy';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Produktionsområde')
                            {
                                trans_val = 'Production area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Puderum')
                            {
                                trans_val = 'Pillow room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Puslerum')
                            {
                                trans_val = 'Puzzle room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Pædagogiskværksted')
                            {
                                trans_val = 'Educational workshop';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Reception')
                            {
                                trans_val = 'Reception';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Restaurantsområde')
                            {
                                trans_val = 'Restaurant area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Rygerum')
                            {
                                trans_val = 'Smoking room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='SFO')
                            {
                                trans_val = 'Kindergarten';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Sløjd')
                            {
                                trans_val = 'Crafting';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Specialklasse')
                            {
                                trans_val = 'Special class';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Styrketræning')
                            {
                                trans_val = 'Strength training';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Tekøkken')
                            {
                                trans_val = 'Kitchenette';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Toiletområde')
                            {
                                trans_val = 'Toilet Area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Trappe')
                            {
                                trans_val = 'Stairs';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Venteværelse')
                            {
                                trans_val = 'Waiting room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Vindfang')
                            {
                                trans_val = 'Porches';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='WC')
                            {
                                trans_val = 'WC';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else
                            {
                                trans_val = '';
                                // lokaleTypeTranslate("#lokalebetegnelse_"+id, 1, call2, call_update);
                                lokaleTypeTranslate("#lokalebetegnelse_"+id, 1, call2, call_update);
                            }
                            if(trans_val != '' || trans_val != undefined || trans_val != NaN)
                            {
                                modifiedTilbudLokler(id, call2,'',0,0,1,call_focusout);
                                called_update_lineTimeYdelse = 1;
                                // console.log('lokaleTypeTranslate ==== '+1111111111111);
                            } 
                        @php 
                        }
                        @endphp
                    }
                @php
                }
                @endphp
            }
            else
            {
                // console.log('100. I m called from here');
                //NYT!!
                //$("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
            }
            // console.log("clone --------- " + clone);
            if(clone > 0) 
            {
                //  Slow issue 1
                // $("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
                var lokaletype_txt = $("#lokaletype_"+id+"  option:selected").text();
                var lokaletype_arr = [];
                lokaletype_arr = lokaletype_txt.split(" (");
                $("#lokalebetegnelse_"+id).attr('data-old',lokaletype_arr[0]).val(lokaletype_arr[0]);
                
                @php
                if($fetchCompany->member_ship == 'pro')
                {
                @endphp
                    if(dont_trans==0)
                    {
                        @php 
                        if($fetchCompany->c_modul_translate == 1) 
                        { 
                        @endphp
                            var lokale = ''; 
                            var trans_val ='';
                            lokale = lokaletype_arr[0];
                            if(lokale=='Aktivitetsrum')
                            {
                                trans_val = 'Activity room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Alrum')
                            {
                                trans_val = 'Family room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Arkiv')
                            {
                                trans_val = 'File';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Aula')
                            {
                                trans_val = 'Auditorium';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bad')
                            {
                                trans_val = 'Bath';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bibliotek')
                            {
                                trans_val = 'Library';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Bodybike')
                            {
                                trans_val = 'Body bike';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Butik')
                            {
                                trans_val = 'Store';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnegarderobe')
                            {
                                trans_val = 'Children`s wardrobe';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnehaveklasse')
                            {
                                trans_val = 'Kindergarten class';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Børnetoilet')
                            {
                                trans_val = 'Children`s toilet';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Depot')
                            {
                                trans_val = 'Depot';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Dobbeltværelse')
                            {
                                trans_val = 'Double room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='EDB-lokale')
                            {
                                trans_val = 'Computer room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Enkeltværelse')
                            {
                                trans_val = 'Single room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fittness')
                            {
                                trans_val = 'Fitness';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Formning')
                            {
                                trans_val = 'Shaping';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Forrum')
                            {
                                trans_val = 'anteroom';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Frokoststue')
                            {
                                trans_val = 'Lunch Ground';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fysik')
                            {
                                trans_val = 'Physics';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Fællesrum')
                            {
                                trans_val = 'Common room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Gang')
                            {
                                trans_val = 'walk';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Garderobe')
                            {
                                trans_val = 'Wardrobe';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Grupperum')
                            {
                                trans_val = 'Group room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Gymnastiksal')
                            {
                                trans_val = 'Gym hall';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hal')
                            {
                                trans_val = 'Hall';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Handicaptoilet')
                            {
                                trans_val = 'Handicap toilet';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hjemmekundskab')
                            {
                                trans_val = 'Home knowledge';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hobbyrum')
                            {
                                trans_val = 'Hobby room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Hvilerum')
                            {
                                trans_val = 'Rest room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Håndarbejde')
                            {
                                trans_val = 'Needlework';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Institutionskøkken')
                            {
                                trans_val = 'Institutional kitchen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kantine')
                            {
                                trans_val = 'Canteen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Klasse')
                            {
                                trans_val = 'Grade';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Klinik')
                            {
                                trans_val = 'Clinic';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kontor')
                            {
                                trans_val = 'Office';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Kontorlandskab')
                            {
                                trans_val = 'office Landscape';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Køkken')
                            {
                                trans_val = 'Kitchen';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Køl/Frost')
                            {
                                trans_val = 'Cool/Freeze';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Laboratorie')
                            {
                                trans_val = 'Laboratory';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Legerum')
                            {
                                trans_val = 'Playroom';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Lærerforberedelse')
                            {
                                trans_val = 'Teacher preparation';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Lærerværelse')
                            {
                                trans_val = 'Teacher`s room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Musik')
                            {
                                trans_val = 'Music';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Møderum')
                            {
                                trans_val = 'meeting Room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Omklædning')
                            {
                                trans_val = 'Changing room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Personalerum')
                            {
                                trans_val = 'Crew';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Pissoire')
                            {
                                trans_val = 'Pissoire';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Print/Kopi')
                            {
                                trans_val = 'Print / Copy';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Produktionsområde')
                            {
                                trans_val = 'Production area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Puderum')
                            {
                                trans_val = 'Pillow room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Puslerum')
                            {
                                trans_val = 'Puzzle room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Pædagogiskværksted')
                            {
                                trans_val = 'Educational workshop';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Reception')
                            {
                                trans_val = 'Reception';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Restaurantsområde')
                            {
                                trans_val = 'Restaurant area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Rygerum')
                            {
                                trans_val = 'Smoking room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='SFO')
                            {
                                trans_val = 'Kindergarten';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Sløjd')
                            {
                                trans_val = 'Crafting';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Specialklasse')
                            {
                                trans_val = 'Special class';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Styrketræning')
                            {
                                trans_val = 'Strength training';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Tekøkken')
                            {
                                trans_val = 'Kitchenette';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Toiletområde')
                            {
                                trans_val = 'Toilet Area';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Trappe')
                            {
                                trans_val = 'Stairs';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Venteværelse')
                            {
                                trans_val = 'Waiting room';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='Vindfang')
                            {
                                trans_val = 'Porches';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else if(lokale=='WC')
                            {
                                trans_val = 'WC';
                                $('#lokalebetegnelse_eng_'+id).html(trans_val);
                                $('#lokalebetegnelse_trans_'+id).val(trans_val);
                            }
                            else
                            {
                                trans_val = '';
                                // lokaleTypeTranslate("#lokalebetegnelse_"+id, 1, call2, call_update);
                                lokaleTypeTranslate("#lokalebetegnelse_"+id, 1, call2, call_update);
                            }
                            call = 0;
                            if(trans_val != '' || trans_val != undefined || trans_val != NaN)
                            {
                                modifiedTilbudLokler(id, call2,'',0,0,1,call_focusout);
                                called_update_lineTimeYdelse = 1;
                                // console.log('lokaleTypeTranslate ==== '+2222222222222222);
                            }
                        @php 
                        }
                        @endphp
                    }
                @php
                }
                else
                {
                @endphp
                
                    $("#lokalebetegnelse_"+id).attr('data-old',$("#lokaletype_"+id+"  option:selected").text()).val($("#lokaletype_"+id+"  option:selected").text());
                @php
                }
                @endphp

            }
            

            if(onpageload==1)
            {
                // on page loading we don't call update_sum() and update_livechange() bcz we run 
                // them separately at the end of update_allLines22(); that's why we don't do here if this func is called
                // at the time of page loading.
            } 
            else 
            {
                // loadPrices();
                // update_sum();
                // update_livechange();
            }
            if(call == 1)
            {
                setTimeout(function(){
                    if(call_update == 1)
                    {
                        // console.log('2. savedTilbudLokler');
                        savedTilbudLokler(id, call2, clone);
                    }
                    else
                    {
                        if(clone == 1 && call == 1)
                        {
                            // console.log('AAAAAAA Update_lineTime 111111 ======= '+clone);
                            // console.log('22. modifiedTilbudLokler');
                            modifiedTilbudLokler(id,call2,'',0,0,1,call_focusout);
                            called_update_lineTimeYdelse = 1;
                        }
                        else
                        {
                            // console.log('AAAAAAA Update_lineTime 222222 ======= '+clone);
                            // console.log('2. modifiedTilbudLokler');
                            modifiedTilbudLokler(id,call2,clone,0,1,1,call_focusout);
                            called_update_lineTimeYdelse = 1;
                        }
                    }
                }, 500);
                
            }
            @php
            if($fetchCompany->member_ship == 'pro')
            {
            @endphp
            if(call2 == 1)
            {
                if(dont_call_select == 0)
                {
                    selectedUgeORDage(id, 1, 2);
                }
                else
                {
                    selectedUgeORDage(id, 1, 1);
                }
            }
            else
            {
                if(call2 != 2)
                {
                    // console.log('12: selectedUgeORDage : ' + id);
                    selectedUgeORDage(id, 1);
                }
            }
            @php
            }
            @endphp
            if(called_update_lineTimeYdelse == 0)
            {
                setTimeout(function(){
                    // console.log("I am called for : " + id);
                    update_lineTimeYdelse(id);
                }, 300); 
            }
          
        }
        function update_lineTimeYdelse(id)
        {
            // console.log("I am called22 for : " + id);
            var time = 0;
            var ydelse = 0;
            var kvm = parseFloat($(".kvm_"+id).val().replace(",", "."));
            if(kvm >= 0)
            {
            
            }  
            else
            {
                kvm = 0;
            }
            var printKvm = parseFloat(Math.round(kvm * 100) / 100).toFixed(2).replace(".", ",");
            $(".kvm_"+id).val(printKvm);
            var procent = parseFloat($(".procent_"+id).val().replace(",", "."));
            if($(".hverdag_"+id).val()%1 == 0 && $("#lokaletype_"+id).val()%1 == 0)
            {
                time = Math.round((kvm*procent/100)*(globalNumbers[$("#lokaletype_"+id).val()][$(".hverdag_"+id).val()]));  
                ydelse = (kvm*(3600/time));
            }
            if(ydelse <= 0)
            {
                ydelse = 0;
            }
            var minutes =time/60;
            // console.log('time ==== '+time);
            if(time > 0 && time != undefined && time != NaN)
            {
                $("#tid_"+id).text(parseFloat(Math.round(minutes * 100) / 100).toFixed(2).replace(".", ",") + " m/gang");
                $("#tid_"+id).attr('data-timetotal',time);
            }
            else
            {
                $("#tid_"+id).text("0,00 m/gang");
                $("#tid_"+id).attr('data-timetotal',0);
            }

            // $("#tid_"+id).text(parseFloat(Math.round(minutes * 100) / 100).toFixed(2).replace(".", ",") + " m/gang");
            // $("#tid_"+id).attr('data-timetotal',time);
            ydelse = Math.round(ydelse * 100) / 100;
            if(ydelse >= 0)
            {
            
            }
            else
            {
                ydelse = 0;
            }
            $("#ydelse_"+id).text(parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ","));   
        }
       @if($fetchCompany->member_ship == 'pro')
       $('.extraCalculatedHovedrengoring1').blur(function(){
                // alert('AAAAAAAAAAAAAA');
                var counter_error = 0;
                $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                if(parseInt($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0 && $('#extraAntalKvadratmeter').val() != undefined && $('#extraAntalKvadratmeter').val() != NaN && $('#extraAntalKvadratmeter').val() != '')
                {
                    var extraAntalKvadratmeter = parseFloat($('#extraAntalKvadratmeter').val().replace(",", "."));
                    var extraAntalKvadratmeter_val = parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraAntalKvadratmeter = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0 && $('#extraKvadratmeterPris').val() != undefined && $('#extraKvadratmeterPris').val() != NaN && $('#extraKvadratmeterPris').val() != '')
                {
                    var extraKvadratmeterPris = parseFloat($('#extraKvadratmeterPris').val().replace(",", "."));
                    var extraKvadratmeterPris_val = parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraKvadratmeterPris = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring1').val() != undefined && $('#extraFortjenesteHovedrengoring1').val() != NaN && $('#extraFortjenesteHovedrengoring1').val() != '')
                {
                    var extraFortjenesteHovedrengoring1 = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", "."));
                    var extraFortjenesteHovedrengoring1_val = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');    
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraFortjenesteHovedrengoring1 = 0;
                    $('#status_hovedrengoring').append('');
                }
                var localPrice = 0;
                var localOmk = 1;
                var calcPrice = 0;
                var Prefix = "";
                var diff = 0;
                var daekning = 0;
                var color = "BA1616";

                if(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0)
	            {

                    // $('#extraCalculatedHovedrengoring1').val("");
                    if(parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")));

                    }
                    if(parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")));

                    }
                    localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")))/ 100);
                    localPrice = localOmk + localPrice; 
                    if(localPrice != 0)
                    {
                        calcPrice = localPrice;
                        $("#extraCalculatedHovedrengoring1").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                        
                        if(parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", ".")) >= 0)
                        {
                            localPrice = parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", "."));
                        }
                        else
                        {
                            $('#extraCalculatedHovedrengoring1').val("");
                        }

                        $("#extraCalculatedHovedrengoring1").attr('data-calculatedprice',localPrice);
                        $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                        $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                        
                        if(localPrice >= calcPrice)
                        {
                            Prefix = "+";
                            diff = localPrice-calcPrice;
                            color = "46A31A";
                        }
                        else
                        {
                            Prefix = "-";
                            diff = calcPrice-localPrice;
                        }

                        $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        
                        daekning = localPrice-localOmk;

                        $("#statusDaekningsbidraghovedrengoring1").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();

                        // console.log('YYYYYYYYYYYYYY ==== '+ localPrice);
                    }
                    
                }
                if(counter_error == 0)
                {
                    // console.log('22222 - 22222222');
                    $('#extraCalculatedHovedrengoring1').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                    $('#extraHoved').val('');
                    Prefix = "+";
                    diff = 0;
                    color = "46A31A";
                    $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#statusDaekningsbidraghovedrengoring1").hide();
                }
                if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                {
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                }

        });

        $('.extraCalculatedHovedrengoring11').blur(function(){
                // alert('AAAAAAAAAAAAAA');
                var counter_error = 0;
                $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                if(parseInt($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0 && $('#extraAntalKvadratmeter').val() != undefined && $('#extraAntalKvadratmeter').val() != NaN && $('#extraAntalKvadratmeter').val() != '')
                {
                    var extraAntalKvadratmeter = parseFloat($('#extraAntalKvadratmeter').val().replace(",", "."));
                    var extraAntalKvadratmeter_val = parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraAntalKvadratmeter = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0 && $('#extraKvadratmeterPris').val() != undefined && $('#extraKvadratmeterPris').val() != NaN && $('#extraKvadratmeterPris').val() != '')
                {
                    var extraKvadratmeterPris = parseFloat($('#extraKvadratmeterPris').val().replace(",", "."));
                    var extraKvadratmeterPris_val = parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraKvadratmeterPris = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring1').val() != undefined && $('#extraFortjenesteHovedrengoring1').val() != NaN && $('#extraFortjenesteHovedrengoring1').val() != '')
                {
                    var extraFortjenesteHovedrengoring1 = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", "."));
                    var extraFortjenesteHovedrengoring1_val = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');    
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraFortjenesteHovedrengoring1 = 0;
                    $('#status_hovedrengoring').append('');
                }
                var localPrice = 0;
                var localOmk = 1;
                var calcPrice = 0;
                var Prefix = "";
                var diff = 0;
                var daekning = 0;
                var color = "BA1616";

                if(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0)
	            {
                    // $('#extraCalculatedHovedrengoring1').val("");
                    if(parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")));

                    }
                    if(parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")));

                    }
                    localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")))/ 100);
                    localPrice = localOmk + localPrice; 
                    if(localPrice != 0)
                    {
                        calcPrice = localPrice;
                        $("#extraCalculatedHovedrengoring1").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                        
                        if(parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", ".")) >= 0)
                        {
                            localPrice = parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", "."));
                        }
                        else
                        {
                            $('#extraCalculatedHovedrengoring1').val("");
                        }

                        $("#extraCalculatedHovedrengoring1").attr('data-calculatedprice',localPrice);
                        $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                        $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                        
                        if(localPrice >= calcPrice)
                        {
                            Prefix = "+";
                            diff = localPrice-calcPrice;
                            color = "46A31A";
                        }
                        else
                        {
                            Prefix = "-";
                            diff = calcPrice-localPrice;
                        }

                        $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        
                        daekning = localPrice-localOmk;

                        $("#statusDaekningsbidraghovedrengoring1").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();

                        // console.log('YYYYYYYYYYYYYY ==== '+ localPrice);
                    }
                    
                }
                if(counter_error == 0)
                {
                    // console.log('1111111 - 111111');
                    $('#extraCalculatedHovedrengoring1').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                    $('#extraHoved').val('');
                    Prefix = "+";
                    diff = 0;
                    color = "46A31A";
                    $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#statusDaekningsbidraghovedrengoring1").hide();
                }
                if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                {
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                }

        });

        $('.extraCalculatedHovedrengoring2').blur(function(){
                var counter_error = 0;
                $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                if(parseInt($('#extraTidsforbrug').val().replace(",", ".")) >= 0 && $('#extraTidsforbrug').val() != undefined && $('#extraTidsforbrug').val() != NaN && $('#extraTidsforbrug').val() != '')
                {
                    var extraTidsforbrug = parseFloat($('#extraTidsforbrug').val().replace(",", "."));
                    var extraTidsforbrug_val = parseFloat($('#extraTidsforbrug').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraTidsforbrug = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraTimepris').val().replace(",", ".")) >= 0 && $('#extraTimepris').val() != undefined && $('#extraTimepris').val() != NaN && $('#extraTimepris').val() != '')
                {
                    var extraTimepris = parseFloat($('#extraTimepris').val().replace(",", "."));
                    var extraTimepris_val = parseFloat($('#extraTimepris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Timepris: '+extraTimepris_val+' kr.');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraTimepris = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring2').val() != undefined && $('#extraFortjenesteHovedrengoring2').val() != NaN && $('#extraFortjenesteHovedrengoring2').val() != '')
                {
                    var extraFortjenesteHovedrengoring2 = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", "."));
                    var extraFortjenesteHovedrengoring2_val = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraFortjenesteHovedrengoring2 = 0;
                    $('#status_hovedrengoring').append('');
                }
                var localPrice = 0;
                var localOmk = 1;
                var calcPrice = 0;
                var Prefix = "";
                var diff = 0;
                var daekning = 0;
                var color = "BA1616";
                if(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0)
                {
                    // $('#extraCalculatedHovedrengoring2').val("");
                    if(parseFloat($('#extraTidsforbrug').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraTidsforbrug').val().replace(",", ".")));
                    }
                    if(parseFloat($('#extraTimepris').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraTimepris').val().replace(",", ".")));
                    }
                    localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")))/ 100);
                    localPrice = localOmk + localPrice; 
                    if(localPrice != 0)
                    {
                        calcPrice = localPrice;
                        $("#extraCalculatedHovedrengoring2").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                        
                        if(parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", ".")) >= 0)
                        {
                            localPrice = parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", "."));
                        }
                        else
                        {
                            $('#extraCalculatedHovedrengoring2').val("");
                        }

                        $("#extraCalculatedHovedrengoring2").attr('data-calculatedprice',localPrice);
                        $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                        $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                        if(localPrice >= calcPrice)
                        {
                            Prefix = "+";
                            diff = localPrice-calcPrice;
                            color = "46A31A";
                        }
                        else
                        {
                            Prefix = "-";
                            diff = calcPrice-localPrice;
                        }

                        $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        
                        daekning = localPrice-localOmk;

                        $("#statusDaekningsbidraghovedrengoring2").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();


                        
                    }
                }
                if(counter_error == 0)
                {
                    // console.log('3333333 - 3333333');
                    $('#extraCalculatedHovedrengoring2').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                    $('#extraHoved').val('');
                    Prefix = "+";
                    diff = 0;
                    color = "46A31A";
                    $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#statusDaekningsbidraghovedrengoring2").hide();
                }
                if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                {
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                }
        });

        $('.extraCalculatedHovedrengoring22').blur(function(){
                var counter_error = 0;
                $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                if(parseInt($('#extraTidsforbrug').val().replace(",", ".")) >= 0 && $('#extraTidsforbrug').val() != undefined && $('#extraTidsforbrug').val() != NaN && $('#extraTidsforbrug').val() != '')
                {
                    var extraTidsforbrug = parseFloat($('#extraTidsforbrug').val().replace(",", "."));
                    var extraTidsforbrug_val = parseFloat($('#extraTidsforbrug').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraTidsforbrug = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraTimepris').val().replace(",", ".")) >= 0 && $('#extraTimepris').val() != undefined && $('#extraTimepris').val() != NaN && $('#extraTimepris').val() != '')
                {
                    var extraTimepris = parseFloat($('#extraTimepris').val().replace(",", "."));
                    var extraTimepris_val = parseFloat($('#extraTimepris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Timepris: '+extraTimepris_val+' kr.');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraTimepris = 0;
                    $('#status_hovedrengoring').append('');
                }
                if(parseInt($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring2').val() != undefined && $('#extraFortjenesteHovedrengoring2').val() != NaN && $('#extraFortjenesteHovedrengoring2').val() != '')
                {
                    var extraFortjenesteHovedrengoring2 = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", "."));
                    var extraFortjenesteHovedrengoring2_val = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")).toFixed(2).replace(".", ",");
                    // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                    {
                        $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    }
                    else
                    {
                        $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                    }
                    counter_error = counter_error + 1;
                }
                else
                {
                    var extraFortjenesteHovedrengoring2 = 0;
                    $('#status_hovedrengoring').append('');
                }
                var localPrice = 0;
                var localOmk = 1;
                var calcPrice = 0;
                var Prefix = "";
                var diff = 0;
                var daekning = 0;
                var color = "BA1616";
                if(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0)
                {
                    // $('#extraCalculatedHovedrengoring2').val("");
                    if(parseFloat($('#extraTidsforbrug').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraTidsforbrug').val().replace(",", ".")));
                    }
                    if(parseFloat($('#extraTimepris').val().replace(",", ".")) >= 0)
                    {
                        localOmk = localOmk * Math.round( parseFloat($('#extraTimepris').val().replace(",", ".")));
                    }
                    localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")))/ 100);
                    localPrice = localOmk + localPrice; 
                    if(localPrice != 0)
                    {
                        calcPrice = localPrice;
                        $("#extraCalculatedHovedrengoring2").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                        
                        if(parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", ".")) >= 0)
                        {
                            localPrice = parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", "."));
                        }
                        else
                        {
                            $('#extraCalculatedHovedrengoring2').val("");
                        }

                        $("#extraCalculatedHovedrengoring2").attr('data-calculatedprice',localPrice);
                        $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                        $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                        if(localPrice >= calcPrice)
                        {
                            Prefix = "+";
                            diff = localPrice-calcPrice;
                            color = "46A31A";
                        }
                        else
                        {
                            Prefix = "-";
                            diff = calcPrice-localPrice;
                        }

                        $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        
                        daekning = localPrice-localOmk;

                        $("#statusDaekningsbidraghovedrengoring2").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();


                        
                    }
                }
                if(counter_error == 0)
                {
                    // console.log('444444 - 44444444');
                    $('#extraCalculatedHovedrengoring2').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                    $('#extraHoved').val('');
                    Prefix = "+";
                    diff = 0;
                    color = "46A31A";
                    $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#statusDaekningsbidraghovedrengoring2").hide();
                }
                if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                {
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                }
        });
        
        $('input[name="helligdagstillaeg"]').blur(function()
        {
            var timeloen = 0;
            var helligdagstillaeg = 0;
            var minutes = 0;
            var calculatedtimeHour = 0;
            var calculatedtimeMin = 0;
            var extraHelligdagstillaegCalculate = 0;
            var extraHelligdagstillaeg = 0;
            var statusMedarbjederOmk_field = 0;
            var weekend = 0;
            var extraMedarbejderUdgiftCalculate = 0;

            timeloen = parseFloat($('input[name="timeloen"]').val().replace(",", "."));
            helligdagstillaeg = parseFloat($('input[name="helligdagstillaeg"]').val().replace(",", "."));
            
            statusMedarbjederOmk_field = parseFloat($('#statusMedarbjederOmk_field').val());
            weekend = parseFloat($('input[name="weekend"]').val().replace(",", "."));

            if(parseFloat($('#calculatedtimeHour').val()) >= 0)
            {
                calculatedtimeHour = (parseFloat($('#calculatedtimeHour').val()) * 60);
            }
            else
            {
                calculatedtimeHour = (parseFloat($('#calculatedtimeHour').attr('data-calculatedtimehour')) * 60);
            }
            if(parseFloat($('#calculatedtimeMin').val()) >= 0)
            {
                calculatedtimeMin = parseFloat($('#calculatedtimeMin').val());
            }
            else
            {
                calculatedtimeMin = parseFloat($('#calculatedtimeMin').attr('data-calculatedtimemin'));
            }
            // extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val());
            extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(extraHelligdagstillaeg != undefined)
                extraHelligdagstillaeg = extraHelligdagstillaeg.replace(",", ".");
            extraHelligdagstillaeg = parseFloat(extraHelligdagstillaeg);
            if(extraHelligdagstillaeg > 0)
            {
                minutes = calculatedtimeHour + calculatedtimeMin;
                // console.log(timeloen);
                // console.log(helligdagstillaeg);
                // console.log(timeloen+helligdagstillaeg);
                // console.log((timeloen+helligdagstillaeg)/60);
                // console.log(minutes);
                // console.log(((timeloen+helligdagstillaeg)/60)*minutes);
                // console.log(extraHelligdagstillaeg);
                // console.log((((timeloen+helligdagstillaeg)/60)*minutes) * extraHelligdagstillaeg);

                extraHelligdagstillaegCalculate = parseFloat((((timeloen + helligdagstillaeg)/60) * minutes) * extraHelligdagstillaeg);
                extraMedarbejderUdgiftCalculate = parseFloat((((statusMedarbjederOmk_field + weekend) / 60) * minutes) * extraHelligdagstillaeg);

                // console.log('extraMedarbejderUdgiftCalculate ==== '+extraMedarbejderUdgiftCalculate);

                var dag = 0;
                dag = $(this).val();

                if(extraHelligdagstillaegCalculate > 0)
                {
                    var extraHelligdagstillaegCalculate_dag = 0;
                    extraHelligdagstillaegCalculate_dag = extraHelligdagstillaegCalculate.toFixed(2) / 12;
                    $("#div_helligdagstillag").html(dag+" &#215; Helligdags: "+extraHelligdagstillaegCalculate.toFixed(2).replace(".", ",")+" / 12 = "+extraHelligdagstillaegCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_helligdagstillag").show();
                    var vederlagKr = 0;
                    var t_vederlagKr = 0;
                    vederlagKr = parseFloat($('#vederlagKr').attr('data-globalvederlag'));
                    t_vederlagKr = vederlagKr + extraHelligdagstillaegCalculate_dag;
                    $('#helligdagKr').val(extraHelligdagstillaegCalculate_dag.toFixed(2));
                    $('#vederlagKr').attr('data-globalvederlag', t_vederlagKr.toFixed(2)).val(t_vederlagKr.toFixed(2).replace(".", ","));
                    // console.log('ANS ==== '+t_vederlagKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_helligdagstillag").hide();
                    $('#helligdagKr').val(0);
                }

                if(extraMedarbejderUdgiftCalculate > 0)
                {
                    var extraMedarbejderUdgiftCalculate_dag = 0;
                    extraMedarbejderUdgiftCalculate_dag = extraMedarbejderUdgiftCalculate.toFixed(2) / 12;
                    $("#div_medarbejderUdgiftKr").html(dag+" &#215; Helligdags: "+extraMedarbejderUdgiftCalculate.toFixed(2).replace(".", ",")+" / 12 = "+extraMedarbejderUdgiftCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_medarbejderUdgiftKr").show();

                    var medarbejderKr = 0;
                    var t_medarbejderKr = 0;
                    medarbejderKr = parseFloat($('#medarbejderKr').attr('data-medarbejderkr'));
                    t_medarbejderKr = medarbejderKr + extraMedarbejderUdgiftCalculate_dag;
                    $('#medarbejderUdgiftKr').val(extraMedarbejderUdgiftCalculate_dag.toFixed(2));
                    $('#medarbejderKr').attr('data-medarbejderkr', t_medarbejderKr.toFixed(2)).val(t_medarbejderKr.toFixed(2).replace(".", ","));
                    // console.log('ANS 222222 ==== '+t_medarbejderKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_medarbejderUdgiftKr").hide();
                    $('#medarbejderUdgiftKr').val(0);
                }
            }
            else
            {
                $("#div_helligdagstillag").hide();
                $('#helligdagKr').val(0);
                $("#div_medarbejderUdgiftKr").hide();
                $('#medarbejderUdgiftKr').val(0);
            }
            update_globalpricing();
        });    
       
        $("#extraHelligdagstillaeg").blur(function()
        {
            var timeloen = 0;
            var helligdagstillaeg = 0;
            var minutes = 0;
            var calculatedtimeHour = 0;
            var calculatedtimeMin = 0;
            var extraHelligdagstillaegCalculate = 0;
            var extraHelligdagstillaeg = 0;
            var statusMedarbjederOmk_field = 0;
            var weekend = 0;
            var extraMedarbejderUdgiftCalculate = 0;

            timeloen = parseFloat($('input[name="timeloen"]').val().replace(",", "."));
            helligdagstillaeg = parseFloat($('input[name="helligdagstillaeg"]').val().replace(",", "."));
            
            statusMedarbjederOmk_field = parseFloat($('#statusMedarbjederOmk_field').val());
            weekend = parseFloat($('input[name="weekend"]').val().replace(",", "."));

            if(parseFloat($('#calculatedtimeHour').val()) >= 0)
            {
                calculatedtimeHour = (parseFloat($('#calculatedtimeHour').val()) * 60);
            }
            else
            {
                calculatedtimeHour = (parseFloat($('#calculatedtimeHour').attr('data-calculatedtimehour')) * 60);
            }
            if(parseFloat($('#calculatedtimeMin').val()) >= 0)
            {
                calculatedtimeMin = parseFloat($('#calculatedtimeMin').val());
            }
            else
            {
                calculatedtimeMin = parseFloat($('#calculatedtimeMin').attr('data-calculatedtimemin'));
            }
            // extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val());
            extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(extraHelligdagstillaeg != undefined)
                extraHelligdagstillaeg = extraHelligdagstillaeg.replace(",", ".");
            extraHelligdagstillaeg = parseFloat(extraHelligdagstillaeg);
            if(extraHelligdagstillaeg > 0)
            {
                minutes = calculatedtimeHour + calculatedtimeMin;
                // console.log(timeloen);
                // console.log(helligdagstillaeg);
                // console.log(timeloen+helligdagstillaeg);
                // console.log((timeloen+helligdagstillaeg)/60);
                // console.log(minutes);
                // console.log(((timeloen+helligdagstillaeg)/60)*minutes);
                // console.log(extraHelligdagstillaeg);
                // console.log((((timeloen+helligdagstillaeg)/60)*minutes) * extraHelligdagstillaeg);

                extraHelligdagstillaegCalculate = parseFloat((((timeloen + helligdagstillaeg)/60) * minutes) * extraHelligdagstillaeg);
                extraMedarbejderUdgiftCalculate = parseFloat((((statusMedarbjederOmk_field + weekend) / 60) * minutes) * extraHelligdagstillaeg);

                // console.log('extraMedarbejderUdgiftCalculate ==== '+extraMedarbejderUdgiftCalculate);

                var dag = 0;
                dag = $(this).val();

                if(extraHelligdagstillaegCalculate > 0)
                {
                    var extraHelligdagstillaegCalculate_dag = 0;
                    extraHelligdagstillaegCalculate_dag = extraHelligdagstillaegCalculate.toFixed(2) / 12;   
                    $("#div_helligdagstillag").html(dag+" &#215; Helligdags: "+extraHelligdagstillaegCalculate.toFixed(2).replace(".", ",")+" / 12 = "+extraHelligdagstillaegCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_helligdagstillag").show();
                    var vederlagKr = 0;
                    var t_vederlagKr = 0;
                    vederlagKr = parseFloat($('#vederlagKr').attr('data-globalvederlag'));
                    t_vederlagKr = vederlagKr + extraHelligdagstillaegCalculate_dag;
                    $('#helligdagKr').val(extraHelligdagstillaegCalculate_dag.toFixed(2));
                    $('#vederlagKr').attr('data-globalvederlag', t_vederlagKr.toFixed(2)).val(t_vederlagKr.toFixed(2).replace(".", ","));
                    // console.log('ANS ==== '+t_vederlagKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_helligdagstillag").hide();
                    $('#helligdagKr').val(0);
                }

                if(extraMedarbejderUdgiftCalculate > 0)
                {
                    var extraMedarbejderUdgiftCalculate_dag = 0;
                    extraMedarbejderUdgiftCalculate_dag = extraMedarbejderUdgiftCalculate.toFixed(2) / 12;
                    $("#div_medarbejderUdgiftKr").html(dag+" &#215; Helligdags: "+extraMedarbejderUdgiftCalculate.toFixed(2).replace(".", ",")+" / 12 = "+extraMedarbejderUdgiftCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_medarbejderUdgiftKr").show();

                    var medarbejderKr = 0;
                    var t_medarbejderKr = 0;
                    medarbejderKr = parseFloat($('#medarbejderKr').attr('data-medarbejderkr'));
                    t_medarbejderKr = medarbejderKr + extraMedarbejderUdgiftCalculate_dag;
                    $('#medarbejderUdgiftKr').val(extraMedarbejderUdgiftCalculate_dag.toFixed(2));
                    $('#medarbejderKr').attr('data-medarbejderkr', t_medarbejderKr.toFixed(2)).val(t_medarbejderKr.toFixed(2).replace(".", ","));
                    // console.log('ANS 222222 ==== '+t_medarbejderKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_medarbejderUdgiftKr").hide();
                    $('#medarbejderUdgiftKr').val(0);
                }
            }
            else
            {
                $("#div_helligdagstillag").hide();
                $('#helligdagKr').val(0);
                $("#div_medarbejderUdgiftKr").hide();
                $('#medarbejderUdgiftKr').val(0);
            }
            update_globalpricing();
        });
        let indexreguleringFields_index = 0;
        $("#addIndexreguleringFields").click(function() 
        {
            try 
            {
                indexreguleringFields_index = indexreguleringFields_index + 1;
                let curYear = parseInt($(this).attr('addYear'))+1;
                let fields = '';
                fields = fields + '<div class="form-group">';
                fields = fields + '<div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">';
                fields = fields + '<input class="form-control" type="text" id="indexreguleringYear_'+indexreguleringFields_index+'" name="indexreguleringYear[]" value="'+curYear+'">';
                fields = fields + '</div>';
                fields = fields + '<div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">';
                fields = fields + '<input class="form-control" type="text" percentageindex="'+indexreguleringFields_index+'" id="indexreguleringPercentage_'+indexreguleringFields_index+'" name="indexreguleringPercentage[]" placeholder="0,00" onblur="blurIndexreguleringPercentage('+indexreguleringFields_index+', 0)">';
                fields = fields + '<span class="input-group-addon">%</span>';
                fields = fields + '</div>';
                fields = fields + '<div class="input-group input-group-sm col-md-4" style="padding-left: 5px !important; padding-right: 5px !important;">';
                fields = fields + '<input class="form-control" type="text" id="indexreguleringTotal_'+indexreguleringFields_index+'" name="indexreguleringTotal[]" onblur="blurIndexreguleringPercentage('+indexreguleringFields_index+', 1)">';
                fields = fields + '</div>';
                fields = fields + '<div style="clear:both !important;"></div><div class="help-block" id="samlede_udgifter_'+indexreguleringFields_index+'"></div>';
                fields = fields + '</div>';
                $('#indexregulering').append(fields);
                $(this).attr('addYear', curYear);
            }
            catch(err) 
            {
                // console.log('Error');
            }
        });

        function blurIndexreguleringPercentage(i, t){
            if(i == 0)
            {
                if(t == 0)
                {
                    if(parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")) > 0)
                    {
                        let calculatedprice = 0;
                        let indexreguleringPercentage = 0;
                        let total = 0;
                        let udgifterKr = $('#udgifterKr').val();
                        let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                        let samlede_udgifter = 0;
                        let samlede_udgifter_total = 0;
                        let samlede_udgifter_total_percentage = 0;

                        if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                        {
                            calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        }
                        indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                        total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                        total = (total.toFixed(2));

                        samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));
                        samlede_udgifter = (samlede_udgifter.toFixed(3));
                        samlede_udgifter_total = total - samlede_udgifter;

                        samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                        if(samlede_udgifter_total > 0)
                        {
                            samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                        }
                        else
                        {
                            samlede_udgifter_total_percentage = '0,00';
                        }
                               
                        samlede_udgifter = samlede_udgifter.replace(".", ",");
                        total = total.replace(".", ",");
                        samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                        // if(!isNaN(total))
                        var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                        $('#indexreguleringTotal_'+i).val(total);
                        $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                    }
                    else
                    {
                        $('#indexreguleringTotal_'+i).val('0,00');
                        $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                    }
                }
                else
                {
                    if(parseFloat($('#indexreguleringTotal_'+i).val().replace(",", ".")) > 0)
                    {
                        let indexreguleringTotal = 0;
                        let calculatedprice = 0;
                        let re_indexreguleringTotal = 0;
                        let total_percent = 0;
                        indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                        if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                        {
                            calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        }
                        re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                        total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                        // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                        total_percent = total_percent.toFixed(2).replace(".", ",");
                        // if(!isNaN(total_percent))
                        $('#indexreguleringPercentage_'+i).val(total_percent);

                        let udgifterKr = $('#udgifterKr').val();
                        let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                        let indexreguleringPercentage = total_percent;
                        let samlede_udgifter = 0;
                        let samlede_udgifter_total = 0;
                        let samlede_udgifter_total_percentage = 0;
                        var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                        indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                        samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                        samlede_udgifter = (samlede_udgifter.toFixed(3));

                        samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                        samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                        if(samlede_udgifter_total > 0)
                        {
                            samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                        }
                        else
                        {
                            samlede_udgifter_total_percentage = '0,00';
                        }

                        samlede_udgifter = samlede_udgifter.replace(".", ",");
                        samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                        str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                        str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                        $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
                    }
                    else
                    {
                        $('#indexreguleringPercentage_'+i).val('0,00');
                        $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                    }
                }
            }
            else
            {
                if(t == 0)
                {
                    if(parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")) > 0)
                    {
                        let prev_i = i - 1;
                        let calculatedprice = 0;
                        let indexreguleringPercentage = 0;
                        let total = 0;
                        let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                        let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                        let samlede_udgifter = 0;
                        let samlede_udgifter_total = 0;
                        let samlede_udgifter_total_percentage = 0;

                        calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                        indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                        total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                        total = (total.toFixed(2));
                        samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));

                        samlede_udgifter = (samlede_udgifter.toFixed(3));
                        samlede_udgifter_total = total - samlede_udgifter;
                               
                        samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                        if(samlede_udgifter_total > 0)
                        {
                            samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                        }
                        else
                        {
                            samlede_udgifter_total_percentage = '0,00';
                        }
                        samlede_udgifter = samlede_udgifter.replace(".", ",");
                        total = total.replace(".", ",");
                        samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                        // if(!isNaN(total))
                        var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                        $('#indexreguleringTotal_'+i).val(total);
                        $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                    }
                    else
                    {
                        $('#indexreguleringTotal_'+i).val('0,00');
                        $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                    }


                }
                else
                {
                    if(parseFloat($('#indexreguleringTotal_'+i).val().replace(",", ".")) > 0)
                    {
                        let prev_i = i - 1;
                        let indexreguleringTotal = 0;
                        let calculatedprice = 0;
                        let re_indexreguleringTotal = 0;
                        let total_percent = 0;
                        indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                        calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                        re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                        total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                        // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                        total_percent = total_percent.toFixed(2).replace(".", ",");
                        // if(!isNaN(total_percent))
                        $('#indexreguleringPercentage_'+i).val(total_percent);

                        let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                        let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                        let indexreguleringPercentage = total_percent;
                        let samlede_udgifter = 0;
                        let samlede_udgifter_total = 0;
                        let samlede_udgifter_total_percentage = 0;
                        var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                        indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                        samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                        samlede_udgifter = (samlede_udgifter.toFixed(3));

                        samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                        samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                        if(samlede_udgifter_total > 0)
                        {
                            samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                            samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                        }
                        else
                        {
                            samlede_udgifter_total_percentage = '0,00';
                        }

                        samlede_udgifter = samlede_udgifter.replace(".", ",");
                        samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                        str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                        str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                        $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
                       
                    }
                    else
                    {
                        $('#indexreguleringPercentage_'+i).val('0,00');
                        $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                    }
                }
            }
            
            // alert('AAAAAAAAAAAAAAAAA ==== '+i+" ======== "+calculatedprice+" ===== "+indexreguleringPercentage);

            $("input[name='indexreguleringYear[]']").each(function(i){
                                            var year_all = indexreguleringPercentage_all = indexreguleringTotal_all = 0;
                                            year_all = $(this).val();
                                            indexreguleringPercentage_all = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                            indexreguleringTotal_all = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                            // console.log(i+' ======= '+year_all+' ==== '+indexreguleringPercentage_all+' ======== '+indexreguleringTotal_all);
                                            if(i == 0)
                                            {
                                                if(indexreguleringPercentage_all > 0)
                                                {
                                                    let calculatedprice = 0;
                                                    let indexreguleringPercentage = 0;
                                                    let total = 0;
                                                    if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                    }
                                                    else
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                    }
                                                    
                                                    indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                    total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                    total = (total.toFixed(2)).replace(".", ",");
                                                    $('#indexreguleringTotal_'+i).val(total);
                                                }
                                                else if(indexreguleringTotal_all > 0)
                                                {
                                                    let indexreguleringTotal = 0;
                                                    let calculatedprice = 0;
                                                    let re_indexreguleringTotal = 0;
                                                    let total_percent = 0;
                                                    indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                    if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                    }
                                                    else
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                    }
                                                    re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                    total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                    // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                    total_percent = total_percent.toFixed(2).replace(".", ",");
                                                    $('#indexreguleringPercentage_'+i).val(total_percent);
                                                }
                                                else
                                                {
                                                    $('#indexreguleringTotal_'+i).val('0,00');
                                                    $('#indexreguleringPercentage_'+i).val('0,00');
                                                }
                                            }
                                            else
                                            {
                                                if(indexreguleringPercentage_all > 0)
                                                {
                                                    let prev_i = i - 1;
                                                    let calculatedprice = 0;
                                                    let indexreguleringPercentage = 0;
                                                    let total = 0;
                                                    calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                    indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                    total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                    total = (total.toFixed(2)).replace(".", ",");
                                                    $('#indexreguleringTotal_'+i).val(total);
                                                }
                                                else if(indexreguleringTotal_all > 0)
                                                {
                                                    let prev_i = i - 1;
                                                    let indexreguleringTotal = 0;
                                                    let calculatedprice = 0;
                                                    let re_indexreguleringTotal = 0;
                                                    let total_percent = 0;
                                                    indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                    calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                    re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                    total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                    // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                    total_percent = total_percent.toFixed(2).replace(".", ",");
                                                    $('#indexreguleringPercentage_'+i).val(total_percent); 
                                                }
                                                else
                                                {
                                                    $('#indexreguleringTotal_'+i).val('0,00');
                                                    $('#indexreguleringPercentage_'+i).val('0,00');
                                                }
                                            }
                                            i = i + 1;
                                        });

        }
    @endif
</script>
@if($fetchCompany->member_ship == 'pro')
<script type="text/javascript">
        $("#openTilbud").click(function() 
        {
            var result = validateForm();
            if(result)
            {
                // updatedTilbudLokler();
                
                $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                $("#closeTilbud").show();
                $("#reloadTilbud").show();
                $("#openTilbud").hide();
                $('#loaderPopup').show();
                $('#changeEditor').val(0);

                setTimeout(function()
                {
                    var screen = $(window).width();
                    screen = parseInt(screen);
                    screen = screen-792-260+18;
                    // console.log('Screen === '+screen);
                    $('.main-content').attr('style', '');
                    $('.sub-main-content').attr('style', '');
                    $('.main-content').attr('style', 'width:'+screen+'px; overflow:scroll;position:relative; height:100%;');
                    var full_screen = screen+792-18;
                    $('.sub-main-content').attr('style', 'width:'+full_screen+'px;');
                    $('#screen_width').val(screen);
                    $('#full_screen_width').val(full_screen);
                }, 1000);

                var tilbudId = $('#tilbudId').val();
                if(parseInt(tilbudId) <= 0)
                {
                    return false;
                }

                var lokalerTypeArr = [];
                var lokalerTypeArr2 = [];
                lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
                lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
                
                var dataArray = {};
                dataArray['kundeid'] = $('#kunde_select').val();
                dataArray['titel'] = $('#txttitel').val();
                dataArray['opretcommentNote'] = $('#opretcommentNote').val();
                dataArray['status'] = $('select[name="status"]').val();
                dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
                dataArray['ren_hverdag'] = $('#hverdageBase').val();
                dataArray['dato'] = $('input[name="dato"]').val();
                dataArray['timeloen'] = $('input[name="timeloen"]').val();
                dataArray['materiale'] = $('input[name="materiale"]').val();
                dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
                dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
                dataArray['aften'] = $('input[name="aften"]').val();
                dataArray['nat'] = $('input[name="nat"]').val();
                dataArray['weekend'] = $('input[name="weekend"]').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
                dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
                dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
                dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
                dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
                dataArray['extraRent'] = $('input[name="extraRent"]').val();
                dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
                dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
                dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
                dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
                dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
                dataArray['extraTime'] = $('input[name="extraTime"]').val();
                dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
                dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
                dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
                dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
                dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
                dataArray['timeBonusAften'] = $('#timeBonusAften').val();
                dataArray['timeBonusNat'] = $('#timeBonusNat').val();
                dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
                dataArray['calculatedprice'] = $('#calculatedprice').val();
                dataArray['skabelon'] = $('select[name="skabelon"]').val();
                dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
                dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
                dataArray['old_template_selected'] = $('#old_template_selected').val();
                dataArray['new_template_selected'] = $('#new_template_selected').val();
                dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();

                dataArray['priceNormal'] = $('#priceNormal').val();
                dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
                dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
                dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
                dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
                dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
                dataArray['priceGulv'] = $('#priceGulv').val();
                dataArray['submit'] = $('input[name="submit"]').val();
                dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
                dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
                dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
                dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
                dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
                dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
                dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
                dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
                dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
                dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
                dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
                dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
                dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
                dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
                dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
                dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
                dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
                dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
                dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
                dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['block'] = $('input[name="block"]:checked').val();
                if(dataArray['block'] == '1')
                {
                    dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
                    dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
                }
                else
                {
                    dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
                    dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
                    dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
                    dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
                }

                let indexreguleringPercentageArray = [];
                let indexreguleringTotalArray = [];
                let indexreguleringYearArray = [];
                indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();
     
                dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
                dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
                dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

                dataArray['firma'] = $('input[name="firma"]').val();
                dataArray['cvr'] = $('input[name="cvr"]').val();
                dataArray['adresse'] = $('input[name="adresse"]').val();
                dataArray['postnummer'] = $('input[name="postnummer"]').val();
                dataArray['by'] = $('input[name="by"]').val();
                dataArray['telefon'] = $('input[name="telefon"]').val();
                dataArray['email'] = $('input[name="email"]').val();
                dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();
                
                dataArray['txtLokalerValue'] = lokalerTypeArr;
                dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

                if ($('#need_lokalekode_val').prop('checked')==true)
                { 
                    dataArray['need_lokalekode_val'] = 1;
                }
                else
                {
                    dataArray['need_lokalekode_val'] = 0;
                }

                if ($('#basisydelse1_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse1_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse1_cb'] = 0;
                }
                dataArray['basisydelse1_txt'] = $('#basisydelse1_txt').val();
                dataArray['basisydelse1_detail'] = $('#basisydelse1_detail').val();

                if ($('#basisydelse2_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse2_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse2_cb'] = 0;
                }
                dataArray['basisydelse2_txt'] = $('#basisydelse2_txt').val();
                dataArray['basisydelse2_detail'] = $('#basisydelse2_detail').val();

                if ($('#basisydelse3_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse3_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse3_cb'] = 0;
                }
                dataArray['basisydelse3_txt'] = $('#basisydelse3_txt').val();
                dataArray['basisydelse3_detail'] = $('#basisydelse3_detail').val();
                
                if ($('#elektriker_cb').prop('checked')==true)
                { 
                    dataArray['elektriker_cb'] = 1;
                }
                else
                {
                    dataArray['elektriker_cb'] = 0;
                }
                
                if ($('#vvs_cb').prop('checked')==true)
                { 
                    dataArray['vvs_cb'] = 1;
                }
                else
                {
                    dataArray['vvs_cb'] = 0;
                }
                if ($('#kloak_service_cb').prop('checked')==true)
                { 
                    dataArray['kloak_service_cb'] = 1;
                }
                else
                {
                    dataArray['kloak_service_cb'] = 0;
                }
                
                if ($('#tomrer_cb').prop('checked')==true)
                { 
                    dataArray['tomrer_cb'] = 1;
                }
                else
                {
                    dataArray['tomrer_cb'] = 0;
                }
                if ($('#ventilation_cb').prop('checked')==true)
                { 
                    dataArray['ventilation_cb'] = 1;
                }
                else
                {
                    dataArray['ventilation_cb'] = 0;
                }
                
                if ($('#maler_cb').prop('checked')==true)
                { 
                    dataArray['maler_cb'] = 1;
                }
                else
                {
                    dataArray['maler_cb'] = 0;
                }
                
                if ($('#murer_cb').prop('checked')==true)
                { 
                    dataArray['murer_cb'] = 1;
                }
                else
                {
                    dataArray['murer_cb'] = 0;
                }

                if ($('#facaderensFliserens_cb').prop('checked')==true)
                { 
                    dataArray['facaderensFliserens_cb'] = 1;
                }
                else
                {
                    dataArray['facaderensFliserens_cb'] = 0;
                }
                
                if ($('#glarmester_cb').prop('checked')==true)
                { 
                    dataArray['glarmester_cb'] = 1;
                }
                else
                {
                    dataArray['glarmester_cb'] = 0;
                }

                
                if ($('#Porte_cb').prop('checked')==true)
                { 
                    dataArray['Porte_cb'] = 1;
                }
                else
                {
                    dataArray['Porte_cb'] = 0;
                }
                
                if ($('#gulve_cb').prop('checked')==true)
                { 
                    dataArray['gulve_cb'] = 1;
                }
                else
                {
                    dataArray['gulve_cb'] = 0;
                }
                if ($('#rengoring_cb').prop('checked')==true)
                { 
                    dataArray['rengoring_cb'] = 1;
                }
                else
                {
                    dataArray['rengoring_cb'] = 0;
                }
                
                if ($('#Vicevrt_cb').prop('checked')==true)
                { 
                    dataArray['Vicevrt_cb'] = 1;
                }
                else
                {
                    dataArray['Vicevrt_cb'] = 0;
                }
                if ($('#materialer_cb').prop('checked')==true)
                { 
                    dataArray['materialer_cb'] = 1;
                }
                else
                {
                    dataArray['materialer_cb'] = 0;
                }
                
                json = JSON.stringify(dataArray);

                var tilbudType = '';
                tilbudType = $('#tilbudType').val();
                // console.log($('#dokumenterSorted_cus_smp_new').val());
                $.post("{{URL::to('/')}}/tilbud/saveline",
                {
                    _token : "{{ csrf_token() }}",
                    tilbud_id: tilbudId,
                    tilbud_type: tilbudType,
                    update_skabeloner: 1,
                    data: dataArray
                },
                function(data){
                    const myArray = data.split("__");
                    if(myArray[0] == 1)
                    {
                        // if(myArray[2] == 'add')
                        // {

                        // }
                        $('#tilbudId').val(myArray[3]);
                        $('.tilbud_msg3').show();
                        var tilbudId2 = parseInt($('#tilbudId').val());
                        if(tilbudId2 > 0)
                        {
                            var tilbudType = $('#tilbudType').val();
                            document.getElementById('docPopup').src = "@php  echo secure_url('/tilbud/tekstpopup'); @endphp"+"/"+tilbudId2+"/"+tilbudType;
                            // document.getElementById('docPopup').src = "https://localhost/clebiz/public/tilbud/tekstpopup/"+tilbudId;
                            $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                            $("#closeTilbud").show();
                            $("#reloadTilbud").show();
                            $("#openTilbud").hide();
                            // setTimeout(function(){
                                    $('#docPopup').show();
                                    $('#loaderPopup').hide();
                            
                                // }, 3000);
                        }
                        else
                        {
                            // $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                            // $("#closeTilbud").show();
                            // $("#openTilbud").hide();
                            
                        }

                    }
                    else
                    {
                        $('.tilbud_msg3').hide();
                    }
                }).fail(function(){
                            $('.tilbud_msg3').hide();
                            alert('3. Internal Server Error');
                        });
            }    
        });

        $("#reloadTilbud").click(function() 
        {
                // updatedTilbudLokler();
                $('#loaderPopup').show();
                $('#docPopup').hide();
                document.getElementById('docPopup').src = '';
                $('#changeEditor').val(0);

                setTimeout(function()
                {
                    var screen = ($('#screen_width').val().length > 0 && $('#screen_width').val() != undefined)?$('#screen_width').val():0;
                    var full_screen = ($('#full_screen_width').val().length > 0 && $('#full_screen_width').val() != undefined)?$('#full_screen_width').val():0;
                    $('.main-content').attr('style', '');
                    $('.sub-main-content').attr('style', '');
                    $('.main-content').attr('style', 'width:'+screen+'px; overflow:scroll; position:relative; height:100%;');
                    $('.sub-main-content').attr('style', 'width:'+full_screen+'px;');
                }, 1000);

                var tilbudId = $('#tilbudId').val();
                if(parseInt(tilbudId) <= 0)
                {
                    return false;
                }

                var lokalerTypeArr = [];
                var lokalerTypeArr2 = [];
                lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
                lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
                
                var dataArray = {};
                dataArray['kundeid'] = $('#kunde_select').val();
                dataArray['titel'] = $('#txttitel').val();
                dataArray['opretcommentNote'] = $('#opretcommentNote').val();

                dataArray['status'] = $('select[name="status"]').val();
                dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
                dataArray['ren_hverdag'] = $('#hverdageBase').val();
                dataArray['dato'] = $('input[name="dato"]').val();
                dataArray['timeloen'] = $('input[name="timeloen"]').val();
                dataArray['materiale'] = $('input[name="materiale"]').val();
                dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
                dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
                dataArray['aften'] = $('input[name="aften"]').val();
                dataArray['nat'] = $('input[name="nat"]').val();
                dataArray['weekend'] = $('input[name="weekend"]').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
                dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
                dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
                dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
                dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
                dataArray['extraRent'] = $('input[name="extraRent"]').val();
                dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
                dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
                dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
                dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
                dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
                dataArray['extraTime'] = $('input[name="extraTime"]').val();
                dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
                dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
                dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
                dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
                dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
                dataArray['timeBonusAften'] = $('#timeBonusAften').val();
                dataArray['timeBonusNat'] = $('#timeBonusNat').val();
                dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
                dataArray['calculatedprice'] = $('#calculatedprice').val();
                dataArray['skabelon'] = $('select[name="skabelon"]').val();
                dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
                dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
                dataArray['old_template_selected'] = $('#old_template_selected').val();
                dataArray['new_template_selected'] = $('#new_template_selected').val();
                dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();

                dataArray['priceNormal'] = $('#priceNormal').val();
                dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
                dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
                dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
                dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
                dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
                dataArray['priceGulv'] = $('#priceGulv').val();
                dataArray['submit'] = $('input[name="submit"]').val();
                dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
                dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
                dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
                dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
                dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
                dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
                dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
                dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
                dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
                dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
                dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
                dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
                dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
                dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
                dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
                dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
                dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
                dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
                dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
                dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['block'] = $('input[name="block"]:checked').val();
                if(dataArray['block'] == '1')
                {
                    dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
                    dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
                }
                else
                {
                    dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
                    dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
                    dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
                    dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
                } 

                let indexreguleringPercentageArray = [];
                let indexreguleringTotalArray = [];
                let indexreguleringYearArray = [];
                indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();
     
                dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
                dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
                dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

                dataArray['firma'] = $('input[name="firma"]').val();
                dataArray['cvr'] = $('input[name="cvr"]').val();
                dataArray['adresse'] = $('input[name="adresse"]').val();
                dataArray['postnummer'] = $('input[name="postnummer"]').val();
                dataArray['by'] = $('input[name="by"]').val();
                dataArray['telefon'] = $('input[name="telefon"]').val();
                dataArray['email'] = $('input[name="email"]').val();
                dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();
                
                dataArray['txtLokalerValue'] = lokalerTypeArr;
                dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

                if ($('#need_lokalekode_val').prop('checked')==true)
                { 
                    dataArray['need_lokalekode_val'] = 1;
                }
                else
                {
                    dataArray['need_lokalekode_val'] = 0;
                }
                if ($('#basisydelse1_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse1_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse1_cb'] = 0;
                }
                dataArray['basisydelse1_txt'] = $('#basisydelse1_txt').val();
                dataArray['basisydelse1_detail'] = $('#basisydelse1_detail').val();

                if ($('#basisydelse2_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse2_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse2_cb'] = 0;
                }
                dataArray['basisydelse2_txt'] = $('#basisydelse2_txt').val();
                dataArray['basisydelse2_detail'] = $('#basisydelse2_detail').val();

                if ($('#basisydelse3_cb').prop('checked')==true)
                { 
                    dataArray['basisydelse3_cb'] = 1;
                }
                else
                {
                    dataArray['basisydelse3_cb'] = 0;
                }
                dataArray['basisydelse3_txt'] = $('#basisydelse3_txt').val();
                dataArray['basisydelse3_detail'] = $('#basisydelse3_detail').val();
                
                if ($('#elektriker_cb').prop('checked')==true)
                { 
                    dataArray['elektriker_cb'] = 1;
                }
                else
                {
                    dataArray['elektriker_cb'] = 0;
                }

                if ($('#vvs_cb').prop('checked')==true)
                { 
                    dataArray['vvs_cb'] = 1;
                }
                else
                {
                    dataArray['vvs_cb'] = 0;
                }
                if ($('#kloak_service_cb').prop('checked')==true)
                { 
                    dataArray['kloak_service_cb'] = 1;
                }
                else
                {
                    dataArray['kloak_service_cb'] = 0;
                }

                if ($('#tomrer_cb').prop('checked')==true)
                { 
                    dataArray['tomrer_cb'] = 1;
                }
                else
                {
                    dataArray['tomrer_cb'] = 0;
                }

                if ($('#ventilation_cb').prop('checked')==true)
                { 
                    dataArray['ventilation_cb'] = 1;
                }
                else
                {
                    dataArray['ventilation_cb'] = 0;
                }

                if ($('#maler_cb').prop('checked')==true)
                { 
                    dataArray['maler_cb'] = 1;
                }
                else
                {
                    dataArray['maler_cb'] = 0;
                }
                if ($('#murer_cb').prop('checked')==true)
                { 
                    dataArray['murer_cb'] = 1;
                }
                else
                {
                    dataArray['murer_cb'] = 0;
                }

                if ($('#facaderensFliserens_cb').prop('checked')==true)
                { 
                    dataArray['facaderensFliserens_cb'] = 1;
                }
                else
                {
                    dataArray['facaderensFliserens_cb'] = 0;
                }
                if ($('#glarmester_cb').prop('checked')==true)
                { 
                    dataArray['glarmester_cb'] = 1;
                }
                else
                {
                    dataArray['glarmester_cb'] = 0;
                }

                if ($('#Porte_cb').prop('checked')==true)
                { 
                    dataArray['Porte_cb'] = 1;
                }
                else
                {
                    dataArray['Porte_cb'] = 0;
                }
                if ($('#gulve_cb').prop('checked')==true)
                { 
                    dataArray['gulve_cb'] = 1;
                }
                else
                {
                    dataArray['gulve_cb'] = 0;
                }

                if ($('#rengoring_cb').prop('checked')==true)
                { 
                    dataArray['rengoring_cb'] = 1;
                }
                else
                {
                    dataArray['rengoring_cb'] = 0;
                }
                if ($('#Vicevrt_cb').prop('checked')==true)
                { 
                    dataArray['Vicevrt_cb'] = 1;
                }
                else
                {
                    dataArray['Vicevrt_cb'] = 0;
                }
                if ($('#materialer_cb').prop('checked')==true)
                { 
                    dataArray['materialer_cb'] = 1;
                }
                else
                {
                    dataArray['materialer_cb'] = 0;
                }
                json = JSON.stringify(dataArray);

                var tilbudType = '';
                tilbudType = $('#tilbudType').val();
                        
                $.post("{{URL::to('/')}}/tilbud/saveline",
                {
                    _token : "{{ csrf_token() }}",
                    tilbud_id: tilbudId,
                    tilbud_type: tilbudType,
                    update_skabeloner: 1,
                    data: dataArray
                },
                function(data){
                    const myArray = data.split("__");
                    if(myArray[0] == 1)
                    {
                        // if(myArray[2] == 'add')
                        // {

                        // }
                        $('#tilbudId').val(myArray[3]);
                        var tilbudId2 = parseInt($('#tilbudId').val());
                        if(tilbudId2 > 0)
                        {
                            var tilbudType = $('#tilbudType').val();
                            document.getElementById('docPopup').src = "@php  echo secure_url('/tilbud/tekstpopup'); @endphp"+"/"+tilbudId2+"/"+tilbudType;
                            // document.getElementById('docPopup').src = "https://localhost/clebiz/public/tilbud/tekstpopup/"+tilbudId;
                           
                            // setTimeout(function(){
                                    $('#docPopup').show();
                                    $('#loaderPopup').hide();
                                // }, 3000);
                        }
                        else
                        {
                            // $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                            // $("#closeTilbud").show();
                            // $("#openTilbud").hide();
                        }

                    }
                }).fail(function(){
                            alert('35. Internal Server Error');
                        });  
        });

        $("#closeTilbud").click(function() 
        {
            var changeEditor = 0;
            changeEditor = $('#changeEditor').val();
            if(changeEditor == 0)
            {
                $("#slideTilbudDiv").animate({right: "-764px"}, 1000);
                $("#closeTilbud").hide();
                $("#reloadTilbud").hide();
                $("#openTilbud").show();
                $('.tilbud_msg3').hide();

                $('.main-content').attr('style', '');
                $('.sub-main-content').attr('style', '');
                $('.main-content').attr('style', 'width:auto; overflow:auto; height:auto;');
                $('.sub-main-content').attr('style', 'width:100%;');
                $('#changeEditor').val(0);

                setTimeout(function()
                {
                    $('#docPopup').hide();
                    $('#loaderPopup').show();
                    document.getElementById('docPopup').src = '';
                }, 2000);
            }
            else
            {
                let text = "Er du sikker på, at du vil lukke den?\nHvis du lukker den uden at gemme, vil alle dine data blive overskrevet med de gamle data.";
                if(confirm(text) == true)
                {
                    $("#slideTilbudDiv").animate({right: "-764px"}, 1000);
                    $("#closeTilbud").hide();
                    $("#reloadTilbud").hide();
                    $("#openTilbud").show();
                    $('.tilbud_msg3').hide();

                    $('.main-content').attr('style', '');
                    $('.sub-main-content').attr('style', '');
                    $('.main-content').attr('style', 'width:auto; overflow:auto; height:auto;');
                    $('.sub-main-content').attr('style', 'width:100%;');
                    $('#changeEditor').val(0);
                    
                    setTimeout(function()
                    {
                        $('#docPopup').hide();
                        $('#loaderPopup').show();
                        document.getElementById('docPopup').src = '';
                    }, 2000);
                }
            }
        });
</script>
@endif

<script type="text/javascript">
function validateForm() {
    $('#diverrortitel').hide();
    $('#diverrorkunde_select').hide();
    $('#diverrorfirma_select').hide();
    $('#diverrorhverdagebase_select').hide();
    let vartitel = $('#txttitel').val();
    var error = 0;
    if (vartitel == "") {
        $('#diverrortitel').show();
        $('#diverrortitel label').text('Påkrævet tilbuds titel');
        $( "#txttitel" ).focus();
        error = 1;
    }
    if (vartitel.length >= 199) {
        $('#diverrortitel').show();
        $('#diverrortitel label').text('I tilbudstitlen er der ikke mere end 199 ord tilladt');
        $( "#txttitel" ).focus();
        error = 1;
    }
    let kunde_select = $('#kunde_select').val();
    let kundeNewOrOld = $('#kundeNewOrOld').val();
    let firma = $('#firma').val();
    // id="kundeNewOrOld" value="kundeOld"
    if ((kunde_select == "" || kunde_select == "0") && kundeNewOrOld == 'kundeOld' ) {
        $('#diverrorkunde_select').show();
        $('#diverrorkunde_select label').text('Vælg venligst en kunde');
        $( "#kunde_select" ).focus();
        error = 1;
    }

    if(kundeNewOrOld == 'kundeNew' && firma == "")
    {
        $('#diverrorfirma_select').show();
        $('#diverrorfirma_select label').text('Vælg venligst en kunde');
        $( "#firma" ).focus();
        error = 1;
    }

    let hverdageBase_select = $('#hverdageBase').val();

    if (hverdageBase_select == "" || hverdageBase_select == "xxx"){
        $('#diverrorhverdagebase_select').show();
        $('#diverrorhverdagebase_select label').text('Vælg venligst en rengøringsfrekvens');
        $( "#hverdageBase" ).focus();
        error = 1;
    }
    
    if(error == 1)
    {
        setTimeout(function(){
            $('#diverrortitel').fadeOut("slow");
            $('#diverrorkunde_select').fadeOut("slow");
            $('#diverrorhverdagebase_select').fadeOut("slow");
        }, 2000);
        return false;
    }
    else
    {
        return true;
    }
}
var call_second = 2000;
function make_ltdv(lokaletype_id, lokaletype_val)
        {
            // console.log(lokaletype_id);
            // console.log(lokaletype_val);
            // return false;
            $( ".procent" ).each(function( ) {
                var frmProcent = $(this).attr('data-localid');
                var frmLokaleType = $('#lokaletype_'+frmProcent).val();
                // console.log(frmLokaleType);
                
                if(frmLokaleType == lokaletype_id)
                {
                    $('.procent_'+frmProcent).val(lokaletype_val);
                    setTimeout(function(){
                        $('.procent_'+frmProcent).trigger('change');
                        console.log("i m called after " + call_second);
                        // call_second = call_second + 200;
                    }, call_second);
                    // update_lineTime(frmProcent);
                }
                var lokaletype_selected_val = $('#lokaletype_'+frmProcent).val();  
                
                $.post(
                        '{{ secure_url("/tilbud/getLokaleTypeandVal") }}',
                        $("#opret_tilbud input[name^=txtLokalerValue]").serialize()+'&lokaletype_selected_val='+lokaletype_selected_val+'&_token={{ csrf_token() }}',
                        function(data)
                        {
                            $('#lokaletype_'+frmProcent).html($.trim(data));
                        }
                    ).fail(function(){
                            alert('4. Internal Server Error');
                        });
            });
        }
        function make_ltdv2(lokaletype_id, lokaletype_val)
        {
            // console.log(lokaletype_id);
            // console.log(lokaletype_val);
            // return false;
            $( ".hverdag" ).each(function( ) {
                var frmHverdag = $(this).attr('data-localid');
                // console.log(frmHverdag);
                // var frmLokaleType = $('#lokaletype_'+frmHverdag).val();
                // console.log(frmLokaleType);
                
                // if(frmLokaleType == lokaletype_id)
                // {
                //     console.log(frmLokaleType);
                //     // $('.procent_'+frmHverdag).val(lokaletype_val);
                //     // update_lineTime(frmHverdag);
                // }
                // var lokaletype_selected_val = $('#lokaletype_'+frmHverdag).val();  
                
            });
        }
        function lokaleTypeTranslate(field, call=0, call2=0, call_update=0)
        {
            var bemaerkning_val = $(field).val();
            var bem_id = $(field).attr('name');
            var bem_id_arr = bem_id.split("[");
            var bem_id_unique = bem_id_arr[1];
            bem_id_unique = bem_id_unique.substring(0, bem_id_unique.length - 1);

            
            
            var txt = bemaerkning_val;
            if(txt.length > 0)
            {
                $(field).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}" />');
                $(field).next('input').html('');
                $(field).next('.lokalebetegnelse_eng').val();
                var v = field;
                if(txt != '' && txt != NaN && txt != undefined)
                {
                    txt = txt.replace("&", "og");
                    txt = txt.replace("#", "nr.");
                }
                setTimeout(function(){
                    setTimeout(function() {
                        $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                        if(result.length <= 0)
                                        {

                                        }
                                        else
                                        {
                                            // $('#lokalebetegnelse_eng_hidden_'+bem_id_unique).html(result);
                                            $('#lokalebetegnelse_eng_'+bem_id_unique).html(result);
                                            $('[name="lokalebetegnelse_trans[' + bem_id_unique + ']"]').val(result);
                                           
                                        }
                                }});
                        if(call == 1)
                        {
                            // console.log('In lokaleTypeTranslate()');
                            if(call_update == 1)
                            {
                                // console.log('1. savedTilbudLokler');
                                savedTilbudLokler(bem_id_unique, call2);
                            }
                            else
                            {
                                // console.log('1. modifiedTilbudLokler');
                                modifiedTilbudLokler(bem_id_unique, call2);
                            }
                        }
                    }, 2500);

                }, 500);
            }
        }
        $(document).ready(function(){

            $( "#sortable1, #sortable3,#sortable4" ).disableSelection();
            // $(document).ready(function() {
            $( "#lokalerSort" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    update_lokalerlist();
                }
            });
            $( "ul.droptrue" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    //setTimeout(function(){
                    update_documentlist();
                    // $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
                    //},100);
                }
            });
            $( "ul.droptrue_cus" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_smp_new" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_landsdaekkende" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#landsdaekkende_aftaler_container").val($('ul.droptrue_cus_landsdaekkende').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_simpel" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#simpel_container").val($('ul.droptrue_cus_simpel').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_udvidet" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#udvidet_container").val($('ul.droptrue_cus_udvidet').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_facility_service" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                        update_documentlist();
                    // },100);
                    // $("#facility_service_container").val($('ul.droptrue_cus_facility_service').sortable('toArray').toString());
                }
            });
            $( "ul.dropfalse" ).sortable({
                connectWith: "ul",
                dropOnEmpty: false
            });


        });

        var globalNumbers = new Array();
        var lineTime = new Array();
        var linePrice = new Array();
        @php
        $setting = json_decode($fetchCompany->setting_offers); 
        foreach($lokaletyper as $l)
        {
            $set = json_decode($l->regler_json);
            echo  '//'.$set->areal;
            echo  '//'.$set->keynumber_0;
            echo "\n";
            echo 'globalNumbers['.@$l->id.'] = ['.@$set->keynumber_0/@$set->areal.','
					.@$set->keynumber_1/@$set->areal.','
                    .@$set->keynumber_2/@$set->areal.','
                    .@$set->keynumber_3/@$set->areal.','
                    .@$set->keynumber_4/@$set->areal.','
                    .@$set->keynumber_5/@$set->areal.','
                    .@$set->keynumber_6/@$set->areal.','
                    .@$set->keynumber_7/@$set->areal.','
                    .@$set->keynumber_8/@$set->areal.','
                    .@$set->keynumber_9/@$set->areal.','
                    .@$set->keynumber_10/@$set->areal.','
                    .@$set->keynumber_11/@$set->areal.','
                    .@$set->keynumber_12/@$set->areal.','
                    .@$set->keynumber_13/@$set->areal.','
                    .@$set->keynumber_14/@$set->areal.','
                    .@$set->keynumber_15/@$set->areal.','
                    .@$set->keynumber_16/@$set->areal.','
                    .@$set->keynumber_17/@$set->areal.','
                    .@$set->keynumber_18/@$set->areal.','
                    .@$set->keynumber_19/@$set->areal.','
                    .@$set->keynumber_20/@$set->areal.','
                    .@$set->keynumber_21/@$set->areal.','
                    .@$set->keynumber_22/@$set->areal.','
                    .@$set->keynumber_23/@$set->areal.','
                    .@$set->keynumber_24/@$set->areal.','
                    .@$set->keynumber_25/@$set->areal.','
                    .@$set->keynumber_26/@$set->areal.','
                    .@$set->keynumber_27/@$set->areal.','
                    .@$set->keynumber_28/@$set->areal.','
                    .@$set->keynumber_29/@$set->areal.','
                    .@$set->keynumber_30/@$set->areal.','
                    .@$set->keynumber_31/@$set->areal.','
                    .@$set->keynumber_32/@$set->areal.','
                    .@$set->keynumber_33/@$set->areal.','
                    .@$set->keynumber_34/@$set->areal.','
                    .@$set->keynumber_35/@$set->areal.','
                    .@$set->keynumber_36/@$set->areal.','
                    .@$set->keynumber_37/@$set->areal.','
                    .@$set->keynumber_38/@$set->areal.','
                    .@$set->keynumber_39/@$set->areal.','
                    .@$set->keynumber_40/@$set->areal.','
                    .@$set->keynumber_41/@$set->areal.','
                    .@$set->keynumber_42/@$set->areal.','
                    .@$set->keynumber_43/@$set->areal.','
                    .@$set->keynumber_44/@$set->areal.','
                    .@$set->keynumber_45/@$set->areal.','
                    .@$set->keynumber_46/@$set->areal.','
                    .@$set->keynumber_47/@$set->areal.','
                    .@$set->keynumber_48/@$set->areal.','
                    .@$set->keynumber_49/@$set->areal.','
                    .@$set->keynumber_50/@$set->areal.','
                    .@$set->keynumber_51/@$set->areal.','
                    .@$set->keynumber_52/@$set->areal.','
                    .@$set->keynumber_53/@$set->areal.','
                    .@$set->keynumber_54/@$set->areal.','
                    .@$set->keynumber_55/@$set->areal.','
                    .@$set->keynumber_56/@$set->areal.','
                    .@$set->keynumber_57/@$set->areal.','
                    .@$set->keynumber_58/@$set->areal.','
                    .@$set->keynumber_59/@$set->areal.','
                    .@$set->keynumber_60/@$set->areal.','
                    .@$set->keynumber_61/@$set->areal.','
                    .@$set->keynumber_62/@$set->areal.','
                    .@$set->keynumber_63/@$set->areal.','
                    .@$set->keynumber_64/@$set->areal.','
                    .@$set->keynumber_65/@$set->areal.','
                    .@$set->keynumber_66/@$set->areal.','
                    .@$set->keynumber_67/@$set->areal.','
                    .@$set->keynumber_68/@$set->areal.','
                    .@$set->keynumber_69/@$set->areal.','
                    .@$set->keynumber_70/@$set->areal.','
                    .@$set->keynumber_71/@$set->areal.','
                    .@$set->keynumber_72/@$set->areal.','
                    .@$set->keynumber_73/@$set->areal.','
                    .@$set->keynumber_74/@$set->areal.','
                    .@$set->keynumber_75/@$set->areal.','
                    .@$set->keynumber_76/@$set->areal.','
                    .@$set->keynumber_77/@$set->areal.','
                    .@$set->keynumber_78/@$set->areal.','
                    .@$set->keynumber_79/@$set->areal.','
                    .@$set->keynumber_80/@$set->areal.','
                    .@$set->keynumber_81/@$set->areal.','
                    .@$set->keynumber_82/@$set->areal.','
                    .@$set->keynumber_83/@$set->areal.','
                    .@$set->keynumber_84/@$set->areal.','
                    .@$set->keynumber_85/@$set->areal.','
                    .@$set->keynumber_86/@$set->areal.','
                    .@$set->keynumber_87/@$set->areal.','
                    .@$set->keynumber_88/@$set->areal.','
                    .@$set->keynumber_89/@$set->areal.','
                    .@$set->keynumber_90/@$set->areal.','
                    .@$set->keynumber_91/@$set->areal.','
                    .@$set->keynumber_92/@$set->areal.','
                    .@$set->keynumber_93/@$set->areal.','
                    .@$set->keynumber_94/@$set->areal.','
                    .@$set->keynumber_95/@$set->areal.','
                    .@$set->keynumber_96/@$set->areal.','
                    .@$set->keynumber_97/@$set->areal.','
                    .@$set->keynumber_98/@$set->areal.','
                    .@$set->keynumber_99/@$set->areal.','
                    .@$set->keynumber_100/@$set->areal.','
                    .@$set->keynumber_101/@$set->areal.','
                    .@$set->keynumber_102/@$set->areal.','
                    .@$set->keynumber_103/@$set->areal.','
                    .@$set->keynumber_104/@$set->areal.','
                    .@$set->keynumber_105/@$set->areal.','
                    .@$set->keynumber_106/@$set->areal.','
                    .@$set->keynumber_107/@$set->areal.','
                    .@$set->keynumber_108/@$set->areal.','
                    .@$set->keynumber_109/@$set->areal.','
                    .@$set->keynumber_110/@$set->areal.','
                    .@$set->keynumber_111/@$set->areal.','
                    .@$set->keynumber_112/@$set->areal.','
                    .@$set->keynumber_113/@$set->areal.','
                    .@$set->keynumber_114/@$set->areal.','
                    .@$set->keynumber_115/@$set->areal.','
                    .@$set->keynumber_116/@$set->areal.','
                    .@$set->keynumber_117/@$set->areal.','
                    .@$set->keynumber_118/@$set->areal.','
                    .@$set->keynumber_119/@$set->areal.','
                    .@$set->keynumber_120/@$set->areal.','
                    .@$set->keynumber_121/@$set->areal.','
                    .@$set->keynumber_122/@$set->areal.','
                    .@$set->keynumber_123/@$set->areal.','
                    .@$set->keynumber_124/@$set->areal.','
                    .@$set->keynumber_125/@$set->areal.','
                    .@$set->keynumber_126/@$set->areal.','
                    .@$set->keynumber_127/@$set->areal.','
                    .@$set->keynumber_128/@$set->areal.','
                    .@$set->keynumber_129/@$set->areal.','
                    .@$set->keynumber_130/@$set->areal.','
                    .@$set->keynumber_131/@$set->areal.','
                    .@$set->keynumber_132/@$set->areal.','
                    .@$set->keynumber_133/@$set->areal.','
                    .@$set->keynumber_134/@$set->areal.','
                    .@$set->keynumber_135/@$set->areal.','
                    .@$set->keynumber_136/@$set->areal.','
                    .@$set->keynumber_137/@$set->areal.','
                    .@$set->keynumber_138/@$set->areal.','
                    .@$set->keynumber_139/@$set->areal.','
                    .@$set->keynumber_140/@$set->areal.','
                    .@$set->keynumber_141/@$set->areal.','
                    .@$set->keynumber_142/@$set->areal.','
                    .@$set->keynumber_143/@$set->areal.','
                    .@$set->keynumber_144/@$set->areal.','
                    .@$set->keynumber_145/@$set->areal.','
                    .@$set->keynumber_146/@$set->areal.','
                    .@$set->keynumber_147/@$set->areal.','
                    .@$set->keynumber_148/@$set->areal.','
                    .@$set->keynumber_149/@$set->areal.','
                    .@$set->keynumber_150/@$set->areal.','
                    .@$set->keynumber_151/@$set->areal.','
                    .@$set->keynumber_152/@$set->areal.','
                    .@$set->keynumber_153/@$set->areal.','
                    .@$set->keynumber_154/@$set->areal.','
                    .@$set->keynumber_155/@$set->areal.','
                    .@$set->keynumber_156/@$set->areal.','
                    .@$set->keynumber_157/@$set->areal.','
                    .@$set->keynumber_158/@$set->areal.','
                    .@$set->keynumber_159/@$set->areal.','
                    .@$set->keynumber_160/@$set->areal.','
                    .@$set->keynumber_161/@$set->areal.','
                    .@$set->keynumber_162/@$set->areal.','
                    .@$set->keynumber_163/@$set->areal.','
                    .@$set->keynumber_164/@$set->areal.','
                    .@$set->keynumber_165/@$set->areal.','
                    .@$set->keynumber_166/@$set->areal.','
                    .@$set->keynumber_167/@$set->areal.','
                    .@$set->keynumber_168/@$set->areal.','
                    .@$set->keynumber_169/@$set->areal.','
                    .@$set->keynumber_170/@$set->areal.','
                    .@$set->keynumber_171/@$set->areal.','
                    .@$set->keynumber_172/@$set->areal.','
                    .@$set->keynumber_173/@$set->areal.','
                    .@$set->keynumber_174/@$set->areal.','
                    .@$set->keynumber_175/@$set->areal.'];';
            
                                                
            echo "\n";
        }
        @endphp
        var localTimeLoenprTime = 0;
        var localLoenTillaegprTime = 0;
        var localMaterialeProcent = 0;
        var localMedarbejderOMKprTime = 0;
        var localAftentillaegprTime =0;
        var localNattillaegprTime = 0;
        var localWeekendtillaegprTime = 0;
        // }
        function loadPrices()
        {
            localTimeLoenprTime = parseFloat($('input[name=timeloen]').val().replace(",", "."));
            localLoenTillaegprTime = parseFloat($('input[name=loentillaeg]').val().replace(",", "."));
            localMaterialeProcent = parseFloat($('input[name=materiale]').val().replace(",", "."));
            localMedarbejderTimeLoen = parseFloat($('input[name=medarbjeder]').val().replace(",", "."));
            localMedarbejderOMKprTime = localMedarbejderTimeLoen+localLoenTillaegprTime;
            localAftentillaegprTime = parseFloat($('input[name=aften]').val().replace(",", "."));
            localNattillaegprTime = parseFloat($('input[name=nat]').val().replace(",", "."));
            localWeekendtillaegprTime = parseFloat($('input[name=weekend]').val().replace(",", "."));
        }
        function update_sum()
        {
            loadPrices();
            var time = 0;
            var antal = 0;
            var kvm = 0;
            var ydelse = 0;
            var timeExtra = 0;
            var numbersWeek = 0;
            var timeEach = 0; //Pr uge
            var timeMonth = 0;
            var adjTime = 0;
            if($("#hverdageBase").val() == 1)
            {
                numbersWeek = 1;
            }
            else if($("#hverdageBase").val() == 6)
            {
                numbersWeek = 2;
            }
            else if($("#hverdageBase").val() == 15)
            {
                numbersWeek = 3;
            }
            else if($("#hverdageBase").val() == 29)
            {
                numbersWeek = 4;
            }
            else if($("#hverdageBase").val() == 49 || $("#hverdageBase").val() == "I")
            {
                numbersWeek = 5;
            }
            else if($("#hverdageBase").val() == 76)
            {
                numbersWeek = 6;
            }
            else if($("#hverdageBase").val() == 111)
            {
                numbersWeek = 7;
            }
            $( ".clonable" ).each(function( ) {
                if($( this ).find('.hverdag').attr('data-localid') != "lokaltid")
                { 
                    time = time + (Math.round(parseInt($( this ).find('.timesum').attr('data-timetotal'))* 100) / 100);
                    if($( this ).find('.hverdag').val() == "xxx")
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*0;
                    }
                    else if($( this ).find('.hverdag').val() <= 1)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*1;
                    }
                    else if($( this ).find('.hverdag').val() <= 6)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*2;
                    }
                    else if($( this ).find('.hverdag').val() <= 15)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*3;
                    }
                    else if($( this ).find('.hverdag').val() <= 29)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*4;
                    }
                    else if($( this ).find('.hverdag').val() <= 49)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*5;
                    }
                    else if($( this ).find('.hverdag').val() <= 76)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*6;
                    }
                    else if($( this ).find('.hverdag').val() <= 111)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*7;
                    }
                    else if($( this ).find('.hverdag').val() <= 175)
                    {
                        timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*0;
                    }
                    antal = antal + 1;
                    kvm = kvm+parseFloat($( this ).find('.kvm').val().replace(",", "."));
                }
            });
            ydelse = Math.round(kvm*3600/time);
            if(parseInt(ydelse)%1 != 0)
            {
                ydelse = 0;
            }
            //time = timeEach/numbersWeek;
            if(timeEach/numbersWeek >= 0.01)
            {
                time = Math.round(timeEach/numbersWeek);
            }
            else
            {
                time = 0;
            }

            var hours = Math.floor( time / 3600);          
            var minutes =Math.floor(time/60)-(hours*60);
            var secounds =(time - (hours*3600) - (minutes*60));

            $("#status").html("Der er "+ antal+" lokaler, samlet "+parseFloat(Math.round(kvm * 100) / 100).toFixed(2).replace(".", ",")+" kvm.  -  Til en gennemsnitlig ydelse  på "+parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ",")+"kvm pr. time<br>Gennemsnitlig tid pr. gang for alle lokaler:"+hours+" timer,"+minutes+" minutter og "+secounds+" sekunder");
            if(parseFloat($('input[name=extraWalking]').val().replace(",", ".")) >= 0)
            {
                timeExtra = timeExtra + parseFloat($('input[name=extraWalking]').val().replace(",", "."));
                timeEach = timeEach + parseFloat($('input[name=extraWalking]').val().replace(",", "."));
            }
            if(parseFloat($('input[name=extraTime]').val().replace(",", ".")) >= 0)
            {
                timeExtra = timeExtra + parseFloat($('input[name=extraTime]').val().replace(",", "."));
                timeEach = timeEach + parseFloat($('input[name=extraTime]').val().replace(",", "."));
            }
            timeExtra = timeExtra;
            // minutes = Math.round(((minutes*60)+secounds)/60);
            $("#timeExtraTotal").val(Math.floor( timeExtra / 60)+" timer og "+Math.ceil(timeExtra % 60)+" minutter").attr('data-calculatedtimeHour',Math.floor( timeExtra / 60)).attr('data-calculatedtimeMin',Math.ceil(timeExtra % 60));
            $("#timeTotal").val(Math.floor( hours)+" timer og "+minutes+" minutter").attr('data-calculatedtimeHour',hours).attr('data-calculatedtimeMin',minutes);
            titalTime = (hours)*60+minutes+timeExtra;
            $("#calculatedtimeHour").attr('data-calculatedtimeHour',Math.floor( (titalTime) / 60)).attr('placeholder',Math.floor( (titalTime) / 60));
            $("#calculatedtimeMin").attr('data-calculatedtimeMin',Math.floor( (titalTime) % 60)).attr('placeholder',Math.floor( (titalTime) % 60));
            //Find ud af om tiden er afrundet...
            update_livechange();
            update_globalpricing2();
            // $('#calculatedprice').trigger('change');
            calculateIndexregulering();
        }

        function update_globalpricing2()
        {
            // alert('11 11 11 11 11 11 11 11 11');
            // alert('3333333333333');
            loadPrices();
            var minutes = parseInt($("#statusCalculatedMonth").attr('usethisTime'));
            var kr = 0;
            var globalVederlag = 0;
            var globalMaterialeUdgifter = 0;
            var globalMaterialeUdgifterText = "";
            var globalEkstraVederlag = 0;

            var globalEkstraUdgifter = 0;
            var diff = 0;
            var Prefix = "-";
            var numbersWeek = 0;
            var timeEach = 0; //Pr uge
            
            if($("#hverdageBase").val() == 1)
            {
              numbersWeek = 1;
            }
            else if($("#hverdageBase").val() == 6)
            {
              numbersWeek = 2;
            }
            else if($("#hverdageBase").val() == 15)
            {
              numbersWeek = 3;
            }
            else if($("#hverdageBase").val() == 29)
            {
              numbersWeek = 4;
            }
            else if($("#hverdageBase").val() == 49 || $("#hverdageBase").val() == "I")
            {
              numbersWeek = 5;
            }
            else if($("#hverdageBase").val() == 76)
            {
              numbersWeek = 6;
            }
            else if($("#hverdageBase").val() == 111)
            {
              numbersWeek = 7;
            }
            
            // console.log('AAA ==== '+localTimeLoenprTime);
            globalVederlag = localTimeLoenprTime*minutes/60;

            globalMaterialeUdgifter = globalVederlag/100*localMaterialeProcent;
            if(isNaN(globalMaterialeUdgifter))
            {
                globalMaterialeUdgifter = 0;
            }
            var materialerValue =  parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100);
            $('#materialerValue').val(materialerValue);
            $('#materialerOrgValue').val(materialerValue);
            globalMaterialeUdgifterText += "Materialer: "+parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
            kr = localMedarbejderTimeLoen*minutes/60*(1+(localLoenTillaegprTime/100));
            if(parseFloat($('#timeBonusWeekend').val().replace(",", ".")) >= 0)
            {
              kr = kr+parseFloat($('#timeBonusWeekend').val().replace(",", "."))*localWeekendtillaegprTime*4.33;
            }
            if(parseFloat($('#timeBonusNat').val().replace(",", ".")) >= 0)
            {
              kr = kr+parseFloat($('#timeBonusNat').val().replace(",", "."))*localNattillaegprTime*4.33*numbersWeek;
            }
            if(parseFloat($('#timeBonusAften').val().replace(",", ".")) >= 0)
            {
              kr = kr+parseFloat($('#timeBonusAften').val().replace(",", "."))*localAftentillaegprTime*4.33*numbersWeek;
            }
            
            /*if(parseFloat($('#timeBonusWeekend').val().replace(",", ".")) >= 0)
            {
              kr = kr+parseFloat($('#timeBonusWeekend').val().replace(",", "."))*localWeekendtillaegprTime*4.33;
            }*/
            
            //Ekstra materiale udgifter:
            if(parseFloat($('input[name=extraKoersel]').val().replace(",", ".")) > 0)
            {
              globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraKoersel]').val().replace(",", "."));
              globalMaterialeUdgifterText += "<br>Kørsel: "+parseFloat(Math.round(parseFloat($('input[name=extraKoersel]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
              globalVederlag = globalVederlag+parseFloat($('input[name=extraKoersel]').val().replace(",", "."));
            }
            if(parseFloat($('input[name=extraRent]').val().replace(",", ".")) > 0)
            {
              globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraRent]').val().replace(",", "."));
              globalMaterialeUdgifterText += "<br>Maskinleje: "+parseFloat(Math.round(parseFloat($('input[name=extraRent]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
              globalVederlag = globalVederlag+parseFloat($('input[name=extraRent]').val().replace(",", "."));
            }
            if(parseFloat($('input[name=extraOevrige]').val().replace(",", ".")) > 0)
            {
              globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraOevrige]').val().replace(",", "."));
              globalMaterialeUdgifterText += "<br>Øvrige: "+parseFloat(Math.round(parseFloat($('input[name=extraOevrige]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
              globalVederlag = globalVederlag+parseFloat($('input[name=extraOevrige]').val().replace(",", "."));
            }

            
            //   globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraHelligdagstillaeg]').val().replace(",", "."));
            @php
            if($fetchCompany->member_ship == 'pro')
            {
            @endphp
            if(parseFloat($('input[name=extraHelligdagstillaeg]').val().replace(",", ".")) > 0)
            {
            //   globalMaterialeUdgifterText += "<br>Helligdagstillæg: "+calculateHelligdagstillaeg()+" kr.";
            }
            @php
            }
            @endphp
            //   globalVederlag = globalVederlag+parseFloat($('input[name=extraHelligdagstillaeg]').val().replace(",", "."));
            
            
            globalEkstraUdgifter = globalMaterialeUdgifter+kr;
            if(isNaN(globalEkstraUdgifter))
            {
                globalEkstraUdgifter = 0;
            }

            var fun_timeloen = 0;
            var fun_helligdagstillaeg = 0;
            var fun_minutes = 0;
            var fun_calculatedtimeHour = 0;
            var fun_calculatedtimeMin = 0;
            var fun_extraHelligdagstillaegCalculate = 0;
            var fun_extraHelligdagstillaeg = 0;
            var fun_statusMedarbjederOmk_field = 0;
            var fun_weekend = 0;
            var fun_extraMedarbejderUdgiftCalculate = 0;

            // fun_extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val());
            fun_extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(fun_extraHelligdagstillaeg != undefined)
                fun_extraHelligdagstillaeg = fun_extraHelligdagstillaeg.replace(",", ".");
            fun_extraHelligdagstillaeg = parseFloat(fun_extraHelligdagstillaeg);
            if(fun_extraHelligdagstillaeg > 0)
            {
                fun_timeloen = parseFloat($('input[name="timeloen"]').val().replace(",", "."));
                fun_helligdagstillaeg = parseFloat($('input[name="helligdagstillaeg"]').val().replace(",", "."));
                
                update_medarbejderomkostningSimpleCalculate();
                fun_statusMedarbjederOmk_field = parseFloat($('#statusMedarbjederOmk_field').val());
                fun_weekend = parseFloat($('input[name="weekend"]').val().replace(",", "."));

                if(parseFloat($('#calculatedtimeHour').val()) >= 0)
                {
                    fun_calculatedtimeHour = (parseFloat($('#calculatedtimeHour').val()) * 60);
                }
                else
                {
                    fun_calculatedtimeHour = (parseFloat($('#calculatedtimeHour').attr('data-calculatedtimehour')) * 60);
                }
                if(parseFloat($('#calculatedtimeMin').val()) >= 0)
                {
                    fun_calculatedtimeMin = parseFloat($('#calculatedtimeMin').val());
                }
                else
                {
                    fun_calculatedtimeMin = parseFloat($('#calculatedtimeMin').attr('data-calculatedtimemin'));
                }
                fun_minutes = fun_calculatedtimeHour + fun_calculatedtimeMin;
                
                fun_extraHelligdagstillaegCalculate = parseFloat((((fun_timeloen + fun_helligdagstillaeg)/60) * fun_minutes) * fun_extraHelligdagstillaeg);
                fun_extraMedarbejderUdgiftCalculate = parseFloat((((fun_statusMedarbjederOmk_field + fun_weekend) / 60) * fun_minutes) * fun_extraHelligdagstillaeg);
                
                // console.log('fun_statusMedarbjederOmk_field 22222 ===== '+fun_extraMedarbejderUdgiftCalculate);
                
                var fun_dag = 0;
                fun_dag = $('#extraHelligdagstillaeg').val();
                

                if(fun_extraHelligdagstillaegCalculate > 0)
                {
                    var fun_extraHelligdagstillaegCalculate_dag = 0;
                    fun_extraHelligdagstillaegCalculate_dag = fun_extraHelligdagstillaegCalculate.toFixed(2)/12;   
                    $("#div_helligdagstillag").html(fun_dag+" &#215; Helligdags: "+fun_extraHelligdagstillaegCalculate.toFixed(2).replace(".", ",")+" / 12 = "+fun_extraHelligdagstillaegCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_helligdagstillag").show();
                    
                    var fun_vederlagKr = 0;
                    var fun_t_vederlagKr = 0;
                    fun_vederlagKr = parseFloat($('#vederlagKr').attr('data-globalvederlag'));
                    // fun_t_vederlagKr = fun_vederlagKr + fun_extraHelligdagstillaegCalculate;
                    fun_t_vederlagKr = fun_vederlagKr + fun_extraHelligdagstillaegCalculate_dag;
                    $('#helligdagKr').val(fun_extraHelligdagstillaegCalculate_dag.toFixed(2));
                    $('#vederlagKr').attr('data-globalvederlag', fun_t_vederlagKr.toFixed(2)).val(fun_t_vederlagKr.toFixed(2).replace(".", ","));
                                                                    
                }
                else
                {
                    $("#div_helligdagstillag").hide();
                    $('#helligdagKr').val(0);
                }
                if(fun_extraMedarbejderUdgiftCalculate > 0)
                {
                    var fun_extraMedarbejderUdgiftCalculate_dag = 0;
                    fun_extraMedarbejderUdgiftCalculate_dag = fun_extraMedarbejderUdgiftCalculate.toFixed(2)/12; 
                    $("#div_medarbejderUdgiftKr").html(fun_dag+" &#215; Helligdags: "+fun_extraMedarbejderUdgiftCalculate.toFixed(2).replace(".", ",")+" / 12 = "+fun_extraMedarbejderUdgiftCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_medarbejderUdgiftKr").show();

                    var fun_medarbejderKr = 0;
                    var fun_t_medarbejderKr = 0;

                    fun_medarbejderKr = parseFloat($('#medarbejderKr').attr('data-medarbejderkr'));
                    // fun_t_medarbejderKr = fun_medarbejderKr + fun_extraMedarbejderUdgiftCalculate;
                    fun_t_medarbejderKr = fun_medarbejderKr + fun_extraMedarbejderUdgiftCalculate_dag;
                    $('#medarbejderUdgiftKr').val(fun_extraMedarbejderUdgiftCalculate_dag.toFixed(2));
                    $('#medarbejderKr').attr('data-medarbejderkr', fun_t_medarbejderKr.toFixed(2)).val(fun_t_medarbejderKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_medarbejderUdgiftKr").hide();
                    $('#medarbejderUdgiftKr').val(0);
                }
            }
            else
            {
                $("#div_helligdagstillag").hide();
                $('#helligdagKr').val(0);
                $("#div_medarbejderUdgiftKr").hide();
                $('#medarbejderUdgiftKr').val(0);
            }

            if(parseFloat($('#medarbejderUdgiftKr').val()) > 0)
            {
                kr = kr + parseFloat($('#medarbejderUdgiftKr').val());
                globalEkstraUdgifter = globalEkstraUdgifter + parseFloat($('#medarbejderUdgiftKr').val());
            }
            
            $("#udgifterKr").val(parseFloat(Math.round(globalEkstraUdgifter * 100) / 100).toFixed(2).replace(".", ","));
            if(isNaN(globalVederlag))
            {
                globalVederlag = 0;
            }
            if(isNaN(kr))
            {
                kr = 0;
            }
            if(isNaN(globalMaterialeUdgifter))
            {
                globalMaterialeUdgifter = 0 ;
            }

            @php
            if(isset($tilbud->extraHelligdagstillaeg) && $tilbud->extraHelligdagstillaeg > 0)
            {
            @endphp
                // var helligdagKr = 0;
                // helligdagKr = parseFloat($('#helligdagKr').val());
                // globalVederlag = globalVederlag + helligdagKr;
            @php
            }
            @endphp

            // helligdagKr

            $("#medarbejderKr").val(parseFloat(Math.round(kr * 100) / 100).toFixed(2).replace(".", ",")).attr('data-medarbejderkr',Math.round(kr * 100) / 100);
            if(parseFloat($('#helligdagKr').val()) > 0)
            {
                // console.log('ANSSS === '+globalVederlag);
                globalVederlag = globalVederlag + parseFloat($('#helligdagKr').val());
                
            }
            
            $("#vederlagKr").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",") ).attr('data-globalVederlag',Math.round(globalVederlag * 100) / 100);
            $("#materialeKr").val(parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")).attr('data-materialeKr',Math.round(globalMaterialeUdgifter * 100) / 100);
            $("#globalMaterialeUdgifterText").html(globalMaterialeUdgifterText);
            // $('#calculatedprice').attr('placeholder',parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",")).attr('data-calculatedprice',Math.round((globalVederlag) * 100) / 100);
            $('#calculatedprice').attr('placeholder',parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ","));
            $('#calculatedprice').attr('data-calculatedprice',Math.round((globalVederlag) * 100) / 100);
            if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
            {
                $("#basisydelse1_txt").val($("#calculatedprice").val());
            }
            else
            {
                $('#calculatedprice').val('');
                $("#basisydelse1_txt").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ","));
            }
            $("#indexreguleringVal").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2));
            update_livechangePrice();
        }

        function update_livechange()
        {
            loadPrices();
            var calculatedTime = 60*parseInt($("#calculatedtimeHour").attr('data-calculatedtimeHour'))+parseInt($("#calculatedtimeMin").attr('data-calculatedtimeMin'));
            var newTime = 0;
            var Prefix = "-";
            var diff = 0;
            var color = "BA1616";
            if((parseInt($("#calculatedtimeMin").val()) >= 60) && $("#calculatedtimeMin").val().length >= 1)
            {
                $("#calculatedtimeMin").val('59');
            }
            if((parseInt($("#calculatedtimeMin").val()) < 0) && $("#calculatedtimeMin").val().length >= 1)
            {
                $("#calculatedtimeMin").val('');
            }
            if((parseInt($("#calculatedtimeHour").val()) < 0) && $("#calculatedtimeHour").val().length >= 1)
            {
                $("#calculatedtimeHour").val('');
            }
            if(($("#calculatedtimeHour").val() != $("#calculatedtimeHour").attr('data-calculatedtimeHour')) && $("#calculatedtimeHour").val().length >= 1)
            {
                newTime = newTime + 60*parseInt($("#calculatedtimeHour").val());
            }
            else
            {
                newTime = newTime + 60*parseInt($("#calculatedtimeHour").attr('data-calculatedtimeHour'));
            }
            if(($("#calculatedtimeMin").val() != $("#calculatedtimeMin").attr('data-calculatedtimeMin')) && $("#calculatedtimeMin").val().length >= 1)
            {
                newTime = newTime + parseInt($("#calculatedtimeMin").val());
            }
            else
            {
                newTime = newTime + parseInt($("#calculatedtimeMin").attr('data-calculatedtimeMin'));
            }
            if(newTime >= calculatedTime)
            {
                Prefix = "+";
                diff = newTime-calculatedTime;
                color = "46A31A";
            }
            else  
            {
                diff = calculatedTime-newTime;
            }
            $("#statusCalculated").text(Prefix + " " + Math.floor( diff / 60)+" timer og "+Math.ceil(diff % 60)+" minutter").attr('usethisTime',newTime).css('color',color);;
            var numbersWeek = 0;
            if($("#hverdageBase").val() == 1)
            {
                numbersWeek = 4.33;
            }
            else if($("#hverdageBase").val() == 6)
            {
                numbersWeek = 8.66;
            }
            else if($("#hverdageBase").val() == 15)
            {
                numbersWeek = 12.6;
            }
            else if($("#hverdageBase").val() == 29)
            {
                numbersWeek = 17.3;
            }
            else if($("#hverdageBase").val() == 49)
            {
                numbersWeek = 21;
            }
            else if($("#hverdageBase").val() == 76)
            {
                numbersWeek = 25.3;
            }
            else if($("#hverdageBase").val() == 111)
            {
                // numbersWeek = 29.5;
                numbersWeek = 30.25;
            }
            else if($("#hverdageBase").val() == "I")
            {
                numbersWeek = 16.66;
            }
            var timeMonth = newTime*numbersWeek;
            if(parseFloat($('input[name=extraPeriod]').val().replace(",", ".")) >= 0)
            {
                timeMonth = timeMonth + (parseFloat($('input[name=extraPeriod]').val().replace(",", "."))*60);
                var boosttime = parseFloat($('input[name=extraPeriod]').val().replace(",", "."))*60;
            }
            else
            {
                var boosttime = 0;
            }
            //Minutter
            $("#statusCalculatedMonth").html(Math.floor( timeMonth / 60)+' timer og '+Math.ceil(timeMonth % 60)+' minutter (Beregnet tid pr. md.)<br>heraf er '+Math.floor( boosttime / 60)+' timer og '+Math.ceil(boosttime % 60)+' minutter periodisk tid').attr('usethisTime',timeMonth);
            var extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(extraHelligdagstillaeg != undefined)
                extraHelligdagstillaeg = extraHelligdagstillaeg.replace(",", ".");
            extraHelligdagstillaeg = parseFloat(extraHelligdagstillaeg);
            if(extraHelligdagstillaeg > 0)
            {
                if(parseFloat($('#calculatedtimeHour').val()) >= 0)
                {
                    calculatedtimeHour_helligdags = (parseFloat($('#calculatedtimeHour').val()) * 60);
                }
                else 
                {
                    calculatedtimeHour_helligdags = (parseFloat($('#calculatedtimeHour').attr('data-calculatedtimehour')) * 60);
                }
                if(parseFloat($('#calculatedtimeMin').val()) >= 0)
                {
                    calculatedtimeMin_helligdags = parseFloat($('#calculatedtimeMin').val());
                }
                else
                {
                    calculatedtimeMin_helligdags = parseFloat($('#calculatedtimeMin').attr('data-calculatedtimemin'));
                }
                var minutes_helligdags=0;
                minutes_helligdags=parseFloat((calculatedtimeHour_helligdags+calculatedtimeMin_helligdags)*extraHelligdagstillaeg);
                
                hours_helligdags = Math.floor(minutes_helligdags / 60); 
                min_helligdags = Math.ceil(minutes_helligdags%60);
                
                $("#statusCalculatedHelligdagstillag").html('Der er '+hours_helligdags+' timer og '+min_helligdags+' minutter helligdag pr. år.');
            }
            else
            {
                $("#statusCalculatedHelligdagstillag").html('');
            }
            update_livechangePrice();
        }

        function update_globalpricing()
        {
            loadPrices();
            var minutes = parseInt($("#statusCalculatedMonth").attr('usethisTime'));
            var kr = 0;
            var globalVederlag = 0;
            var globalMaterialeUdgifter = 0;
            var globalMaterialeUdgifterText = "";
            var globalEkstraVederlag = 0;
            var globalEkstraUdgifter = 0;
            var diff = 0;
            var Prefix = "-";
            var numbersWeek = 0;
            var timeEach = 0; //Pr uge
            if($("#hverdageBase").val() == 1)
            {
                numbersWeek = 1;
            }
            else if($("#hverdageBase").val() == 6)
            {
                numbersWeek = 2;
            }
            else if($("#hverdageBase").val() == 15)
            {
                numbersWeek = 3;
            }
            else if($("#hverdageBase").val() == 29)
            {
                numbersWeek = 4;
            }
            else if($("#hverdageBase").val() == 49 || $("#hverdageBase").val() == "I")
            {
                numbersWeek = 5;
            }
            else if($("#hverdageBase").val() == 76)
            {
                numbersWeek = 6;
            }
            else if($("#hverdageBase").val() == 111)
            {
                numbersWeek = 7;
            }            
            globalVederlag = localTimeLoenprTime*minutes/60;
            globalMaterialeUdgifter = globalVederlag/100*localMaterialeProcent;

            if(isNaN(globalMaterialeUdgifter))
            {
                globalMaterialeUdgifter = 0;
            }
            var materialerValue =  parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100);
            $('#materialerValue').val(materialerValue);
            $('#materialerOrgValue').val(materialerValue);

            globalMaterialeUdgifterText += "Materialer: "+parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
            kr = localMedarbejderTimeLoen*minutes/60*(1+(localLoenTillaegprTime/100));
            if(parseFloat($('#timeBonusWeekend').val().replace(",", ".")) >= 0)
            {
                kr = kr+parseFloat($('#timeBonusWeekend').val().replace(",", "."))*localWeekendtillaegprTime*4.33;
            }
            if(parseFloat($('#timeBonusNat').val().replace(",", ".")) >= 0)
            {
                kr = kr+parseFloat($('#timeBonusNat').val().replace(",", "."))*localNattillaegprTime*4.33*numbersWeek;
            }
            if(parseFloat($('#timeBonusAften').val().replace(",", ".")) >= 0)
            {
                kr = kr+parseFloat($('#timeBonusAften').val().replace(",", "."))*localAftentillaegprTime*4.33*numbersWeek;
            }
            if(parseFloat($('#timeBonusWeekend').val().replace(",", ".")) >= 0)
            {
                kr = kr+parseFloat($('#timeBonusWeekend').val().replace(",", "."))*localWeekendtillaegprTime*4.33;
            }
            //Ekstra materiale udgifter:
            if(parseFloat($('input[name=extraKoersel]').val().replace(",", ".")) > 0)
            {
                globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraKoersel]').val().replace(",", "."));
                globalMaterialeUdgifterText += "<br>Kørsel: "+parseFloat(Math.round(parseFloat($('input[name=extraKoersel]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
                globalVederlag = globalVederlag+parseFloat($('input[name=extraKoersel]').val().replace(",", "."));
            }
            if(parseFloat($('input[name=extraRent]').val().replace(",", ".")) > 0)
            {
                globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraRent]').val().replace(",", "."));
                globalMaterialeUdgifterText += "<br>Maskinleje: "+parseFloat(Math.round(parseFloat($('input[name=extraRent]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
                globalVederlag = globalVederlag+parseFloat($('input[name=extraRent]').val().replace(",", "."));
            }
            if(parseFloat($('input[name=extraOevrige]').val().replace(",", ".")) > 0)
            {
                globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraOevrige]').val().replace(",", "."));
                globalMaterialeUdgifterText += "<br>Øvrige: "+parseFloat(Math.round(parseFloat($('input[name=extraOevrige]').val().replace(",", ".")) * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
                globalVederlag = globalVederlag+parseFloat($('input[name=extraOevrige]').val().replace(",", "."));
            }
            globalEkstraUdgifter = globalMaterialeUdgifter+kr;
            @if($fetchCompany->member_ship == 'pro')
            // extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val());
            extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(extraHelligdagstillaeg != undefined)
                extraHelligdagstillaeg = extraHelligdagstillaeg.replace(",", ".");
            extraHelligdagstillaeg = parseFloat(extraHelligdagstillaeg);
            var helligdagKr = 0;
            if(extraHelligdagstillaeg > 0)
            {
                // var helligdagkr = 0;
                // helligdagkr = parseFloat($("#helligdagKr").attr('data-helligdagkr'));
                // globalEkstraUdgifter = globalEkstraUdgifter + helligdagkr;
                helligdagKr = parseFloat($('#helligdagKr').val());
                if(helligdagKr > 0)
                {
                    globalVederlag = globalVederlag + helligdagKr;
                }
                else
                {
                    globalVederlag = globalVederlag + helligdagKr;
                }
            }
            else
            {
                globalVederlag = globalVederlag + helligdagKr;
                // $("#helligdagKr").attr('data-helligdagkr', 0.00).val('0,00');
            }
            @endif
            var fun_timeloen = 0;
            var fun_helligdagstillaeg = 0;
            var fun_minutes = 0;
            var fun_calculatedtimeHour = 0;
            var fun_calculatedtimeMin = 0;
            var fun_extraHelligdagstillaegCalculate = 0;
            var fun_extraHelligdagstillaeg = 0;
            var fun_statusMedarbjederOmk_field = 0;
            var fun_weekend = 0;
            var fun_extraMedarbejderUdgiftCalculate = 0;

            // fun_extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val());
            fun_extraHelligdagstillaeg = $('#extraHelligdagstillaeg').val();
            if(fun_extraHelligdagstillaeg != undefined)
                fun_extraHelligdagstillaeg = fun_extraHelligdagstillaeg.replace(",", ".");
            fun_extraHelligdagstillaeg = parseFloat(fun_extraHelligdagstillaeg);
            if(fun_extraHelligdagstillaeg > 0)
            {
                fun_timeloen = parseFloat($('input[name="timeloen"]').val().replace(",", "."));
                fun_helligdagstillaeg = parseFloat($('input[name="helligdagstillaeg"]').val().replace(",", "."));
                
                update_medarbejderomkostningSimpleCalculate();
                fun_statusMedarbjederOmk_field = parseFloat($('#statusMedarbjederOmk_field').val());
                fun_weekend = parseFloat($('input[name="weekend"]').val().replace(",", "."));

                if(parseFloat($('#calculatedtimeHour').val()) >= 0)
                {
                    fun_calculatedtimeHour = (parseFloat($('#calculatedtimeHour').val()) * 60);
                }
                else
                {
                    fun_calculatedtimeHour = (parseFloat($('#calculatedtimeHour').attr('data-calculatedtimehour')) * 60);
                }
                if(parseFloat($('#calculatedtimeMin').val()) >= 0)
                {
                    fun_calculatedtimeMin = parseFloat($('#calculatedtimeMin').val());
                }
                else
                {
                    fun_calculatedtimeMin = parseFloat($('#calculatedtimeMin').attr('data-calculatedtimemin'));
                }
                fun_minutes = fun_calculatedtimeHour + fun_calculatedtimeMin;
                
                fun_extraHelligdagstillaegCalculate = parseFloat((((fun_timeloen + fun_helligdagstillaeg)/60) * fun_minutes) * fun_extraHelligdagstillaeg);
                fun_extraMedarbejderUdgiftCalculate = parseFloat((((fun_statusMedarbjederOmk_field + fun_weekend) / 60) * fun_minutes) * fun_extraHelligdagstillaeg);
                
                // console.log('fun_statusMedarbjederOmk_field 22222 ===== '+fun_extraMedarbejderUdgiftCalculate);
                
                var fun_dag = 0;
                fun_dag = $('#extraHelligdagstillaeg').val();

                if(fun_extraHelligdagstillaegCalculate > 0)
                {
                    var fun_extraHelligdagstillaegCalculate_dag = 0;
                    fun_extraHelligdagstillaegCalculate_dag = fun_extraHelligdagstillaegCalculate.toFixed(2)/12;            
                    $("#div_helligdagstillag").html(fun_dag+" &#215; Helligdags: "+fun_extraHelligdagstillaegCalculate.toFixed(2).replace(".", ",")+" / 12 = "+fun_extraHelligdagstillaegCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_helligdagstillag").show();
                    
                    var fun_vederlagKr = 0;
                    var fun_t_vederlagKr = 0;
                    fun_vederlagKr = parseFloat($('#vederlagKr').attr('data-globalvederlag'));
                    fun_t_vederlagKr = fun_vederlagKr + fun_extraHelligdagstillaegCalculate_dag;
                    $('#helligdagKr').val(fun_extraHelligdagstillaegCalculate_dag.toFixed(2));
                    $('#vederlagKr').attr('data-globalvederlag', fun_t_vederlagKr.toFixed(2)).val(fun_t_vederlagKr.toFixed(2).replace(".", ","));                                                 
                }
                else
                {
                    $("#div_helligdagstillag").hide();
                    $('#helligdagKr').val(0);
                }
                if(fun_extraMedarbejderUdgiftCalculate > 0)
                {
                    var fun_extraMedarbejderUdgiftCalculate_dag = 0;
                    fun_extraMedarbejderUdgiftCalculate_dag = fun_extraMedarbejderUdgiftCalculate.toFixed(2)/12;
                    $("#div_medarbejderUdgiftKr").html(fun_dag+" &#215; Helligdags: "+fun_extraMedarbejderUdgiftCalculate.toFixed(2).replace(".", ",")+" / 12 = "+fun_extraMedarbejderUdgiftCalculate_dag.toFixed(3).replace(".", ",")+" kr.");
                    $("#div_medarbejderUdgiftKr").show();

                    var fun_medarbejderKr = 0;
                    var fun_t_medarbejderKr = 0;

                    fun_medarbejderKr = parseFloat($('#medarbejderKr').attr('data-medarbejderkr'));
                    fun_t_medarbejderKr = fun_medarbejderKr + fun_extraMedarbejderUdgiftCalculate_dag;
                    $('#medarbejderUdgiftKr').val(fun_extraMedarbejderUdgiftCalculate_dag.toFixed(2));
                    $('#medarbejderKr').attr('data-medarbejderkr', fun_t_medarbejderKr.toFixed(2)).val(fun_t_medarbejderKr.toFixed(2).replace(".", ","));
                }
                else
                {
                    $("#div_medarbejderUdgiftKr").hide();
        	        $('#medarbejderUdgiftKr').val(0);
                }
            }
            else
            {
                $("#div_helligdagstillag").hide();
                $('#helligdagKr').val(0);
                $("#div_medarbejderUdgiftKr").hide();
        	    $('#medarbejderUdgiftKr').val(0);
            }

            if(parseFloat($('#medarbejderUdgiftKr').val()) > 0)
            {
                kr = kr + parseFloat($('#medarbejderUdgiftKr').val());
                globalEkstraUdgifter = globalEkstraUdgifter + parseFloat($('#medarbejderUdgiftKr').val());
            }
            if(parseFloat($('#helligdagKr').val()) > 0)
            {
                // console.log('ANSSS === '+globalVederlag);
                // globalVederlag = globalVederlag + parseFloat($('#helligdagKr').val());   
            }

            // console.log('Check ==== '+globalVederlag);
            $("#udgifterKr").val(parseFloat(Math.round(globalEkstraUdgifter * 100) / 100).toFixed(2).replace(".", ","));
            $("#medarbejderKr").val(parseFloat(Math.round(kr * 100) / 100).toFixed(2).replace(".", ",")).attr('data-medarbejderkr',Math.round(kr * 100) / 100);
            $("#vederlagKr").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",") ).attr('data-globalVederlag',Math.round(globalVederlag * 100) / 100);
            $("#materialeKr").val(parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")).attr('data-materialeKr',Math.round(globalMaterialeUdgifter * 100) / 100);
            $("#globalMaterialeUdgifterText").html(globalMaterialeUdgifterText);
            

            $('#calculatedprice').attr('placeholder',parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",")).attr('data-calculatedprice',Math.round((globalVederlag) * 100) / 100);
            
            $("#basisydelse1_txt").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ","))
            update_livechangePrice();
        }

        function update_livechangePrice()
        {
            loadPrices();
            var calculatedPrice = 0;
            var newTime = 0;
            var Prefix = "-";
            var diff = 0;
            var omk = 0;
            var color = "BA1616";

            // calculateMateriale2();

            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
            {
                calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
            }
            
            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
            {
                $('#calculatedprice').val('');
                if($("#calculatedprice").attr('placeholder').length >= 1)
                {
                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                }
                else
                {
                    $("#basisydelse1_txt").val('');
                }
            }
            
            
            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
            {
                newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
            }
            else
            {
                newTime = calculatedPrice;
            }

            if(newTime >= calculatedPrice)
            {
                Prefix = "+";
                diff = newTime-calculatedPrice;
                color = "46A31A";
            }
            else  
            {
                diff = calculatedPrice-newTime;
            }

            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
            $("#priceNormal").val(newTime);
            //find dækningsgrad <div id="statusDaekningsbidrag"></div>
            if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
            {
                omk = omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
            }
            
            if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
            {
                omk = omk + parseFloat($("#materialeKr").attr('data-materialekr'));
            }
            @if($fetchCompany->member_ship == 'pro')
            // if(parseFloat($("#helligdagKr").attr('data-helligdagkr')) >= 0)
            // {
            //     omk = omk + parseFloat($("#helligdagKr").attr('data-helligdagkr'));
            // }
            @endif
            var daekning = Math.round(((newTime-omk)/newTime*100) * 100) / 100;
            if(daekning >= 0)
            {
            
            }
            else
            {
                daekning = 0;
            }
            @if($fetchCompany->member_ship == 'pro')
                // $("#calculatedpriceprocent").val(daekning.toFixed(2).replace(".", ","));
            @endif
            // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>"+parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "</div> kr. (<div id='span_calculatedpriceprocent'>" + (daekning.toFixed(2).replace(".", ",")) + "</div>) %");
            if($('#statusDaekningsbidrag #span_calculatedprice').length > 0)
            {
                if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                {
                    $('#calculatedpricenormal').val(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ","));            
                }
                else
                {
                   $('#span_calculatedprice').html(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ","));
                }
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                }
                else
                {
                    $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                }
            }
            else
            {
                var statusDaekningsbidrag_field = '';
                statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                {
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",")+'">';            
                }
                else
                {
                    statusDaekningsbidrag_field =  statusDaekningsbidrag_field + parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",");
                }

                statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpriceprocent"  placeholder="0"';
                    statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+(daekning.toFixed(2).replace(".", ","))+'">';
                }
                else
                {
                    statusDaekningsbidrag_field =  statusDaekningsbidrag_field + (daekning.toFixed(2).replace(".", ","));
                }

                statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
            }
        }
        @if($fetchCompany->member_ship == 'pro')
            $("body").on("blur", '#calculatedprice', function(){
                var calculatedPrice = 0;
                var newTime = 0;
                var Prefix = "-";
                var diff = 0;
                var omk = 0;
                var color = "BA1616";
 
                // calculateMateriale();
                // calculateMateriale2();

                if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                {
                    calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                }
                
                if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                {
                    $('#calculatedprice').val('');
                    if($("#calculatedprice").attr('placeholder').length >= 1)
                    {
                        $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                    }
                    else
                    {
                        $("#basisydelse1_txt").val('');
                    }
                }
                
                
                if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                {
                    newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                }
                else
                {
                    newTime = calculatedPrice;
                }

                var newTime_str='';
                newTime_str = newTime.toString();
                newTime_str = newTime_str.replace(".", ",");
                $('#basisydelse1_txt').val(newTime_str);

                if(newTime >= calculatedPrice)
                {
                    Prefix = "+";
                    diff = newTime-calculatedPrice;
                    color = "46A31A";
                }
                else  
                {
                    diff = calculatedPrice-newTime;
                }

                $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                $("#priceNormal").val(newTime);
                //find dækningsgrad <div id="statusDaekningsbidrag"></div>
                if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                {
                    omk = omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                }
                
                if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                {
                    omk = omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                }

                // if(parseFloat($("#helligdagKr").attr('data-helligdagkr')) >= 0)
                // {
                //     omk = omk + parseFloat($("#helligdagKr").attr('data-helligdagkr'));
                // }

                var daekning = Math.round(((newTime-omk)/newTime*100) * 100) / 100;
                if(daekning >= 0)
                {
                
                }
                else
                {
                    daekning = 0;
                }
                // $("#calculatedpriceprocent").val(daekning.toFixed(2).replace(".", ","));
                // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>"+parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "</div> kr. (<div id='span_calculatedpriceprocent'>" + (daekning.toFixed(2).replace(".", ",")) + "</div>) %");

                // var statusDaekningsbidrag_field = '';
                // statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                {
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",")+'">';            
                    $('#calculatedpricenormal').val(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ","));
                }
                else
                {
                    $('#span_calculatedprice').html(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ","));
                    // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",");
                }

                // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpriceprocent"  placeholder="0"';
                    // statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+(daekning.toFixed(2).replace(".", ","))+'">';
                    $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                }
                else
                {
                    $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                    // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + (daekning.toFixed(2).replace(".", ","));
                }

                // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                // $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
                
                $("input[name='indexreguleringYear[]']").each(function(i){
                                            var year_all = indexreguleringPercentage_all = indexreguleringTotal_all = 0;
                                            year_all = $(this).val();
                                            indexreguleringPercentage_all = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                            indexreguleringTotal_all = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                            // console.log(i+' ======= '+year_all+' ==== '+indexreguleringPercentage_all+' ======== '+indexreguleringTotal_all);
                                            if(i == 0)
                                            {
                                                if(indexreguleringPercentage_all > 0)
                                                {
                                                    let calculatedprice = 0;
                                                    let indexreguleringPercentage = 0;
                                                    let total = 0;
                                                    let udgifterKr = $('#udgifterKr').val();
                                                    let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                    let samlede_udgifter = 0;
                                                    let samlede_udgifter_total = 0;
                                                    let samlede_udgifter_total_percentage = 0;
                                                    if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                    }
                                                    else
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                    }
                                                    
                                                    indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                    total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                    total = (total.toFixed(2));
                                                    samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));
                                                    samlede_udgifter = (samlede_udgifter.toFixed(3));
                                                    samlede_udgifter_total = total - samlede_udgifter;

                                                    samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                    if(samlede_udgifter_total > 0)
                                                    {
                                                        samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                    }
                                                    else
                                                    {
                                                        samlede_udgifter_total_percentage = '0,00';
                                                    }
                                                           
                                                    samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                    total = total.replace(".", ",");
                                                    samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                                                    var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                                                    
                                                    $('#indexreguleringTotal_'+i).val(total);

                                                    $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                                                }
                                                else if(indexreguleringTotal_all > 0)
                                                {
                                                    let indexreguleringTotal = 0;
                                                    let calculatedprice = 0;
                                                    let re_indexreguleringTotal = 0;
                                                    let total_percent = 0;
                                                    indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                    if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                    }
                                                    else
                                                    {
                                                        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                    }
                                                    re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                    total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                    // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                    total_percent = total_percent.toFixed(2).replace(".", ",");
                                                    $('#indexreguleringPercentage_'+i).val(total_percent);

                                                    let udgifterKr = $('#udgifterKr').val();
                                                    let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                    let indexreguleringPercentage = total_percent;
                                                    let samlede_udgifter = 0;
                                                    let samlede_udgifter_total = 0;
                                                    let samlede_udgifter_total_percentage = 0;
                                                    var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                                                    indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                                                    samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                                                    samlede_udgifter = (samlede_udgifter.toFixed(3));

                                                    samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                                                    samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                    if(samlede_udgifter_total > 0)
                                                    {
                                                        samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                    }
                                                    else
                                                    {
                                                        samlede_udgifter_total_percentage = '0,00';
                                                    }

                                                    samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                    samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                                                    str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                                                    str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                                                    $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
                                                            
                                                }
                                                else
                                                {
                                                    $('#indexreguleringTotal_'+i).val('0,00');
                                                    $('#indexreguleringPercentage_'+i).val('0,00');
                                                    $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                                                }
                                            }
                                            else
                                            {
                                                if(indexreguleringPercentage_all > 0)
                                                {
                                                    let prev_i = i - 1;
                                                    let calculatedprice = 0;
                                                    let indexreguleringPercentage = 0;
                                                    let total = 0;
                                                    let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                                                    let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                    let samlede_udgifter = 0;
                                                    let samlede_udgifter_total = 0;
                                                    let samlede_udgifter_total_percentage = 0;
                                                    calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                    indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                    total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                    total = (total.toFixed(2));
                                                    samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));

                                                    samlede_udgifter = (samlede_udgifter.toFixed(3));
                                                    samlede_udgifter_total = total - samlede_udgifter;
                                                           
                                                    samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                    if(samlede_udgifter_total > 0)
                                                    {
                                                        samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                    }
                                                    else
                                                    {
                                                        samlede_udgifter_total_percentage = '0,00';
                                                    }
                                                    samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                    total = total.replace(".", ",");
                                                    samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                                                    $('#indexreguleringTotal_'+i).val(total);

                                                    var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                                                    $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                                    }
                                                else if(indexreguleringTotal_all > 0)
                                                {
                                                    let prev_i = i - 1;
                                                    let indexreguleringTotal = 0;
                                                    let calculatedprice = 0;
                                                    let re_indexreguleringTotal = 0;
                                                    let total_percent = 0;
                                                    indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                    calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                    re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                    total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                    // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                    total_percent = total_percent.toFixed(2).replace(".", ",");
                                                    $('#indexreguleringPercentage_'+i).val(total_percent); 
                                                    let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                                                    let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                    let indexreguleringPercentage = total_percent;
                                                    let samlede_udgifter = 0;
                                                    let samlede_udgifter_total = 0;
                                                    let samlede_udgifter_total_percentage = 0;
                                                    var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                                                    indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                                                    samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                                                    samlede_udgifter = (samlede_udgifter.toFixed(3));

                                                    samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                                                    samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                    if(samlede_udgifter_total > 0)
                                                    {
                                                        samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                        samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                    }
                                                    else
                                                    {
                                                        samlede_udgifter_total_percentage = '0,00';
                                                    }

                                                    samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                    samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                                                    str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                                                    str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                                                    $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
                                                }
                                                else
                                                {
                                                    $('#indexreguleringTotal_'+i).val('0,00');
                                                    $('#indexreguleringPercentage_'+i).val('0,00');
                                                    $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                                                }
                                            }
                                            i = i + 1;
                                        });
            });
            $("body").on("dblclick", "#span_calculatedpriceprocent", function(){
                var val = $(this).text();
                $(this).text('');
                var field = '';
                field = field+'<input class="form-control sizeoffield" type="text" ';
                field = field+'id="calculatedpriceprocent"  placeholder="0"';
                field = field+' min="0" value="'+val+'">';
                val = val.replace(",", ".");
                val = parseFloat(val);
                $(this).attr('old_calculatedpriceprocent', $.trim(val));
                var afrundetpris = '';
                afrundetpris = $('#calculatedprice').val();
                // console.log(afrundetpris);
                // calculatedprice = calculatedprice.replace(",", ".");
                $(this).attr('old_afrundetpris', afrundetpris);
                var statusCalculatedPrice = '';
                statusCalculatedPrice = $('#statusCalculatedPrice').text();
                $(this).attr('old_statusCalculatedPrice', $.trim(statusCalculatedPrice));
                var statusCalculatedPrice_style = '';
                statusCalculatedPrice_style = $('#statusCalculatedPrice').attr('style');
                $(this).attr('old_statusCalculatedPrice_style', $.trim(statusCalculatedPrice_style));
                var statusCalculatedPrice_usethisprice = '';
                statusCalculatedPrice_usethisprice = $('#statusCalculatedPrice').attr('usethisprice');
                $(this).attr('old_statusCalculatedPrice_usethisprice', $.trim(statusCalculatedPrice_usethisprice));
                var calculatedprice = '';
                if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                {
                    calculatedprice = $('#calculatedpricenormal').val();
                }
                else
                {
                    calculatedprice = $('#span_calculatedprice').text();
                }

                $(this).attr('old_calculatedprice', calculatedprice);
                $(this).html(field);
                $('#calculatedpriceprocent').focus();
            });

            $("body").on("dblclick", "#calculatedpriceprocent", function(){
                $(this).focus();
                // console.log('focus::');
                return false;
            });

            /*$("body").on('keyup', "#calculatedpriceprocent", function(e){

                var calculatedpriceprocent = 0;
                calculatedpriceprocent = $(this).val();
                calculatedpriceprocent = calculatedpriceprocent.replace(",", ".");
                calculatedpriceprocent = parseFloat(calculatedpriceprocent);
                if(calculatedpriceprocent > 0)
                {
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    if(udgifterKr != '' && udgifterKr != undefined && udgifterKr != 'NaN')
                    {
                        udgifterKr = udgifterKr.replace(",", ".");
                        udgifterKr = parseFloat(udgifterKr).toFixed(2);
                        var calculatedprice = 0;
                        calculatedprice=parseFloat((udgifterKr/((100/calculatedpriceprocent)-1))*(100/calculatedpriceprocent));
                        // calculatedprice = Math.round(calculatedprice);
                        calculatedprice = calculatedprice.toFixed(2);

                        // console.log('calculatedprice ==== '+calculatedprice);
                        $('#calculatedprice').val(calculatedprice.replace(".", ","));
                        $("#basisydelse1_txt").val(calculatedprice.replace(".", ","));
                        var fun_calculatedPrice = 0;
                        var fun_newTime = 0;
                        var fun_Prefix = "-";
                        var fun_diff = 0;
                        var fun_omk = 0;
                        var fun_color = "BA1616";

                        if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                        {
                            fun_calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                        }
                        
                        if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                        }
                        
                        
                        if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                        {
                            fun_newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            fun_newTime = fun_calculatedPrice;
                        }

                        if(fun_newTime >= fun_calculatedPrice)
                        {
                            fun_Prefix = "+";
                            fun_diff = fun_newTime-fun_calculatedPrice;
                            fun_color = "46A31A";
                        }
                        else  
                        {
                            fun_diff = fun_calculatedPrice-fun_newTime;
                        }
                        $("#statusCalculatedPrice").text(fun_Prefix + " " + parseFloat(Math.round(fun_diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',fun_newTime).css('color',fun_color);
                        $("#priceNormal").val(fun_newTime);
                        if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                        {
                            fun_omk = fun_omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                        }
                        
                        if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                        {
                            fun_omk = fun_omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                        }

                        var fun_daekning = Math.round(((fun_newTime-fun_omk)/fun_newTime*100) * 100) / 100;
                        if(fun_daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            fun_daekning = 0;
                        }

                        var fun_normal = parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100);
                        if(fun_normal >= 0)
                        {
                        
                        }
                        else
                        {
                            fun_normal = 0;
                        }

                        $('#calculatedpriceprocent').val($(this).val()); 
                        if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        {
                            $('#calculatedpricenormal').val(fun_normal);
                        }
                        else
                        {
                            $('#span_calculatedprice').html(fun_normal);
                        }                   
                    }
                }
                else
                {

                }

                if (e.key == "Enter")
                {
                    var calculatedpriceprocent = 0;
                    calculatedpriceprocent = $(this).val();
                    calculatedpriceprocent = calculatedpriceprocent.replace(",", ".");
                    calculatedpriceprocent = parseFloat(calculatedpriceprocent);
                    if(calculatedpriceprocent > 0)
                    {
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        if(udgifterKr != '' && udgifterKr != undefined && udgifterKr != 'NaN')
                        {
                            udgifterKr = udgifterKr.replace(",", ".");
                            udgifterKr = parseFloat(udgifterKr).toFixed(2);
                            var calculatedprice = 0;
                            calculatedprice=parseFloat((udgifterKr/((100/calculatedpriceprocent)-1))*(100/calculatedpriceprocent));
                            // calculatedprice = Math.round(calculatedprice);
                            calculatedprice = calculatedprice.toFixed(2);
                            $('#calculatedprice').val(calculatedprice.replace(".", ","));
                            $("#basisydelse1_txt").val(calculatedprice.replace(".", ","));
                            var fun_calculatedPrice = 0;
                            var fun_newTime = 0;
                            var fun_Prefix = "-";
                            var fun_diff = 0;
                            var fun_omk = 0;
                            var fun_color = "BA1616";

                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                fun_calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }
                            
                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                            }
                            
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                fun_newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                fun_newTime = fun_calculatedPrice;
                            }

                            if(fun_newTime >= fun_calculatedPrice)
                            {
                                fun_Prefix = "+";
                                fun_diff = fun_newTime-fun_calculatedPrice;
                                fun_color = "46A31A";
                            }
                            else  
                            {
                                fun_diff = fun_calculatedPrice-fun_newTime;
                            }
                            $("#statusCalculatedPrice").text(fun_Prefix + " " + parseFloat(Math.round(fun_diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',fun_newTime).css('color',fun_color);
                            $("#priceNormal").val(fun_newTime);
                            if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                            }
                            
                            if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                            }

                            // if(parseFloat($("#helligdagKr").attr('data-helligdagkr')) >= 0)
                            // {
                            //     fun_omk = fun_omk + parseFloat($("#helligdagKr").attr('data-helligdagkr'));
                            // }

                            // var fun_daekning = Math.round(((fun_newTime-fun_omk)/fun_newTime*100) * 100) / 100;
                            var fun_daekning = calculatedpriceprocent;
                            if(fun_daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                fun_daekning = 0;
                            }
                            fun_daekning = fun_daekning.toFixed(2);
                            fun_daekning = fun_daekning.toString();
                            fun_daekning = fun_daekning.replace(".", ",");

                            if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                            {
                                $('#calculatedpricenormal').val(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));            
                            }
                            else
                            {
                                $('#span_calculatedprice').html(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));
                            }
                            $('#span_calculatedpriceprocent').html(fun_daekning);


                            // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>"+parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",") + "</div> kr. (<div id='span_calculatedpriceprocent'>" + (fun_daekning.toFixed(2).replace(".", ",")) + "</div>) %");

                            // var statusDaekningsbidrag_field = '';
                            // statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                            // if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                            // {
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",")+'">';            
                            // }
                            // else
                            // {
                            //     statusDaekningsbidrag_field =  statusDaekningsbidrag_field + parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",");
                            // }

                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + fun_daekning;
                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                            // $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
                        }
                    }
                    else
                    {
                        if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                        {
                            var calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                            var calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        }
                        
                        calculatedprice = calculatedprice.toFixed(2).replace(".", ",");
                        $('#calculatedprice').attr('data-calculatedprice', calculatedprice);
                        fun_Prefix = "+";
                        fun_diff = "0,00";
                        fun_color = "46A31A";
                        $("#statusCalculatedPrice").text(fun_Prefix + " " + fun_diff  +" kr").attr('usethisPrice',0).css('color',fun_color);
                        $("#priceNormal").val(0);
                            
                        // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>0,00</div> kr. (<div id='span_calculatedpriceprocent'>0</div>) %");

                        if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        {
                            $('#calculatedpricenormal').val('0,00');            
                        }
                        else
                        {
                            $('#span_calculatedprice').html('0,00');
                        }
                        $('#span_calculatedpriceprocent').html('0,00');

                        // var statusDaekningsbidrag_field = '';
                        // statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                        // if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        // {
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="0,00">';            
                        // }
                        // else
                        // {
                        //     statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        // }

                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0';
                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                        // $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
                    }
                }
                if (e.key == "Escape")
                {
                    var calculatedpriceprocent = 0;
                    calculatedpriceprocent = $("#span_calculatedpriceprocent").attr('old_calculatedpriceprocent');
                    calculatedpriceprocent = calculatedpriceprocent.replace(",", ".");
                    calculatedpriceprocent = parseFloat(calculatedpriceprocent);
                    if(calculatedpriceprocent > 0)
                    {
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        if(udgifterKr != '' && udgifterKr != undefined && udgifterKr != 'NaN')
                        {
                            udgifterKr = udgifterKr.replace(",", ".");
                            udgifterKr = parseFloat(udgifterKr).toFixed(2);
                            var calculatedprice = 0;
                            calculatedprice=parseFloat((udgifterKr/((100/calculatedpriceprocent)-1))*(100/calculatedpriceprocent));
                            // calculatedprice = Math.round(calculatedprice);
                            calculatedprice = calculatedprice.toFixed(2);
                            $('#calculatedprice').val(calculatedprice.replace(".", ","));
                            $("#basisydelse1_txt").val(calculatedprice.replace(".", ","));
                            var fun_calculatedPrice = 0;
                            var fun_newTime = 0;
                            var fun_Prefix = "-";
                            var fun_diff = 0;
                            var fun_omk = 0;
                            var fun_color = "BA1616";

                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                fun_calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }
                            
                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                            }
                            
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                fun_newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                fun_newTime = fun_calculatedPrice;
                            }

                            if(fun_newTime >= fun_calculatedPrice)
                            {
                                fun_Prefix = "+";
                                fun_diff = fun_newTime-fun_calculatedPrice;
                                fun_color = "46A31A";
                            }
                            else  
                            {
                                fun_diff = fun_calculatedPrice-fun_newTime;
                            }
                            $("#statusCalculatedPrice").text(fun_Prefix + " " + parseFloat(Math.round(fun_diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',fun_newTime).css('color',fun_color);
                            $("#priceNormal").val(fun_newTime);
                            if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                            }
                            
                            if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                            }

                            // if(parseFloat($("#helligdagKr").attr('data-helligdagkr')) >= 0)
                            // {
                            //     fun_omk = fun_omk + parseFloat($("#helligdagKr").attr('data-helligdagkr'));
                            // }

                            // var fun_daekning = Math.round(((fun_newTime-fun_omk)/fun_newTime*100) * 100) / 100;
                            var fun_daekning = calculatedpriceprocent;
                            if(fun_daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                fun_daekning = 0;
                            }
                            fun_daekning = fun_daekning.toFixed(2);
                            fun_daekning = fun_daekning.toString();
                            fun_daekning = fun_daekning.replace(".", ",");


                            // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>"+parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",") + "</div> kr. (<div id='span_calculatedpriceprocent'>" + (fun_daekning.toFixed(2).replace(".", ",")) + "</div>) %");
                            if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                            {
                                $('#calculatedpricenormal').val(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));            
                            }
                            else
                            {
                                $('#span_calculatedprice').html(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));
                            }
                            $('#span_calculatedpriceprocent').html(fun_daekning);

                            // var statusDaekningsbidrag_field = '';
                            // statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                            // if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                            // {
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                            //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="'+parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",")+'">';            
                            // }
                            // else
                            // {
                            //     statusDaekningsbidrag_field =  statusDaekningsbidrag_field + parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ",");
                            // }

                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + fun_daekning;
                            // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                            // $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
                        }
                    }
                    else
                    {
                        var old_calculatedpriceprocent = '';
                        var old_afrundetpris = '';
                        var old_statuscalculatedprice = '';
                        var old_statuscalculatedprice_style = '';
                        var old_statusCalculatedPrice_usethisprice = '';
                        var old_calculatedprice = '';

                        old_calculatedpriceprocent = $('#span_calculatedpriceprocent').attr('old_calculatedpriceprocent');
                        old_calculatedpriceprocent = parseFloat(old_calculatedpriceprocent);
                        old_calculatedpriceprocent = old_calculatedpriceprocent.toFixed(2);
                        old_calculatedpriceprocent = old_calculatedpriceprocent.toString();
                        old_calculatedpriceprocent = old_calculatedpriceprocent.replace(".", ",");
                        // 
                        old_afrundetpris = $('#span_calculatedpriceprocent').attr('old_afrundetpris');
                        old_statuscalculatedprice = $('#span_calculatedpriceprocent').attr('old_statuscalculatedprice');
                        old_statuscalculatedprice_style = $('#span_calculatedpriceprocent').attr('old_statuscalculatedprice_style');
                        old_statusCalculatedPrice_usethisprice = $('#span_calculatedpriceprocent').attr('old_statusCalculatedPrice_usethisprice');
                        old_calculatedprice = $('#span_calculatedpriceprocent').attr('old_calculatedprice');

                        $('#calculatedprice').val(old_afrundetpris);
                        $("#basisydelse1_txt").val(old_afrundetpris);
                        $('#statusCalculatedPrice').html(old_statuscalculatedprice);
                        $('#statusCalculatedPrice').attr('style', old_statuscalculatedprice_style);
                        $('#statusCalculatedPrice').attr('usethisprice', old_statusCalculatedPrice_usethisprice);
                        if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        {
                            $('#calculatedpricenormal').val(old_calculatedprice);
                        }
                        else
                        {
                            $('#span_calculatedprice').html(old_calculatedprice);
                        }
                        $('#span_calculatedpriceprocent').html(old_calculatedpriceprocent);
                        // if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                        // {
                        //     var calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                        // }
                        // else
                        // {
                        //     $('#calculatedprice').val('');
                        //     var calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        // }
                        
                        // calculatedprice = calculatedprice.toFixed(2).replace(".", ",");
                        // $('#calculatedprice').attr('data-calculatedprice', calculatedprice);
                        // fun_Prefix = "+";
                        // fun_diff = "0,00";
                        // fun_color = "46A31A";
                        // $("#statusCalculatedPrice").text(fun_Prefix + " " + fun_diff  +" kr").attr('usethisPrice',0).css('color',fun_color);
                        // $("#priceNormal").val(0);
                            
                        // // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>0,00</div> kr. (<div id='span_calculatedpriceprocent'>0</div>) %");

                        // var statusDaekningsbidrag_field = '';
                        // statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                        // if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        // {
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpricenormal"  placeholder="0"';
                        //     statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="0,00">';            
                        // }
                        // else
                        // {
                        //     statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        // }

                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0';
                        // statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                        // $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);
                    }
                }

                
            });*/
            function fun_indexregulering(){
                $("input[name='indexreguleringYear[]']").each(function(i)
                                                    {
                                                        var year_all = indexreguleringPercentage_all = indexreguleringTotal_all = 0;
                                                        year_all = $(this).val();
                                                        indexreguleringPercentage_all = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                        indexreguleringTotal_all = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                        // console.log(i+' ======= '+year_all+' ==== '+indexreguleringPercentage_all+' ======== '+indexreguleringTotal_all);
                                                        if(i == 0)
                                                        {
                                                            if(indexreguleringPercentage_all > 0)
                                                            {
                                                                let calculatedprice = 0;
                                                                let indexreguleringPercentage = 0;
                                                                let total = 0;
                                                                let udgifterKr = $('#udgifterKr').val();
                                                                let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                                let samlede_udgifter = 0;
                                                                let samlede_udgifter_total = 0;
                                                                let samlede_udgifter_total_percentage = 0;
                                                                if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                                {
                                                                    calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                                }
                                                                else
                                                                {
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                                }
                                                                
                                                                indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                                total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                                total = (total.toFixed(2))
                                                                samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));
                                                                samlede_udgifter = (samlede_udgifter.toFixed(3));
                                                                samlede_udgifter_total = total - samlede_udgifter;

                                                                samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                                if(samlede_udgifter_total > 0)
                                                                {
                                                                    samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                                }
                                                                else
                                                                {
                                                                    samlede_udgifter_total_percentage = '0,00';
                                                                }
                                                                       
                                                                samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                                total = total.replace(".", ",");
                                                                samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                                                                var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                                                                $('#indexreguleringTotal_'+i).val(total);
                                                                $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                                                            }
                                                            else if(indexreguleringTotal_all > 0)
                                                            {
                                                                let indexreguleringTotal = 0;
                                                                let calculatedprice = 0;
                                                                let re_indexreguleringTotal = 0;
                                                                let total_percent = 0;
                                                                indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                                if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                                                                {
                                                                    calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                                                                }
                                                                else
                                                                {
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                                }
                                                                re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                                total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                                // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                                total_percent = total_percent.toFixed(2).replace(".", ",");
                                                                $('#indexreguleringPercentage_'+i).val(total_percent);

                                                                let udgifterKr = $('#udgifterKr').val();
                                                                let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                                let indexreguleringPercentage = total_percent;
                                                                let samlede_udgifter = 0;
                                                                let samlede_udgifter_total = 0;
                                                                let samlede_udgifter_total_percentage = 0;
                                                                var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                                                                indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                                                                samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                                                                samlede_udgifter = (samlede_udgifter.toFixed(3));

                                                                samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                                                                samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                                if(samlede_udgifter_total > 0)
                                                                {
                                                                    samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                                }
                                                                else
                                                                {
                                                                    samlede_udgifter_total_percentage = '0,00';
                                                                }

                                                                samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                                samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                                                                str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                                                                str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                                                                $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
                                                            }
                                                            else
                                                            {
                                                                $('#indexreguleringTotal_'+i).val('0,00');
                                                                $('#indexreguleringPercentage_'+i).val('0,00');
                                                                $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                                                            }
                                                        }
                                                        else
                                                        {
                                                            if(indexreguleringPercentage_all > 0)
                                                            {
                                                                let prev_i = i - 1;
                                                                let calculatedprice = 0;
                                                                let indexreguleringPercentage = 0;
                                                                let total = 0;
                                                                let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                                                                let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                                let samlede_udgifter = 0;
                                                                let samlede_udgifter_total = 0;
                                                                let samlede_udgifter_total_percentage = 0;
                                                                calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                                indexreguleringPercentage = parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", "."));
                                                                total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));
                                                                total = (total.toFixed(2));
                                                                samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));

                                                                samlede_udgifter = (samlede_udgifter.toFixed(3));
                                                                samlede_udgifter_total = total - samlede_udgifter;
                                                                       
                                                                samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                                if(samlede_udgifter_total > 0)
                                                                {
                                                                    samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                                }
                                                                else
                                                                {
                                                                    samlede_udgifter_total_percentage = '0,00';
                                                                }
                                                                samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                                total = total.replace(".", ",");
                                                                samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");
                                                                $('#indexreguleringTotal_'+i).val(total);

                                                                var indexreguleringPercentage2 =  parseFloat($('#indexreguleringPercentage_'+i).val().replace(",", ".")).toFixed(2).toString().replace(".", ",");
                                                                $('#samlede_udgifter_'+i).html('Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage2+'% = '+samlede_udgifter+' kr.<br>'+samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">');
                                                            }
                                                            else if(indexreguleringTotal_all > 0)
                                                            {
                                                                let prev_i = i - 1;
                                                                let indexreguleringTotal = 0;
                                                                let calculatedprice = 0;
                                                                let re_indexreguleringTotal = 0;
                                                                let total_percent = 0;
                                                                indexreguleringTotal = parseFloat($('#indexreguleringTotal_'+i).val().replace(",", "."));
                                                                calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));
                                                                re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                                total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                                // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                                total_percent = total_percent.toFixed(2).replace(".", ",");
                                                                $('#indexreguleringPercentage_'+i).val(total_percent);
                                                                let udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
                                                                let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
                                                                let indexreguleringPercentage = total_percent;
                                                                let samlede_udgifter = 0;
                                                                let samlede_udgifter_total = 0;
                                                                let samlede_udgifter_total_percentage = 0;
                                                                var str_samlede_udgifter = 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
                                                                indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
                                                                samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100)); 
                                                                samlede_udgifter = (samlede_udgifter.toFixed(3));

                                                                samlede_udgifter_total = indexreguleringTotal - samlede_udgifter;
                                                                samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
                                                                if(samlede_udgifter_total > 0)
                                                                {
                                                                    samlede_udgifter_total_percentage = (samlede_udgifter_total / indexreguleringTotal) * 100;
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                                                                    samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
                                                                }
                                                                else
                                                                {
                                                                    samlede_udgifter_total_percentage = '0,00';
                                                                }

                                                                samlede_udgifter = samlede_udgifter.replace(".", ",");
                                                                samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

                                                                str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';
                                                                str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total+' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">';

                                                                $('#samlede_udgifter_'+i).html(str_samlede_udgifter); 
                                                            }
                                                            else
                                                            {
                                                                $('#indexreguleringTotal_'+i).val('0,00');
                                                                $('#indexreguleringPercentage_'+i).val('0,00');
                                                                $('#samlede_udgifter_'+i).html('<input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="0">');
                                                            }
                                                        }
                                                        i = i + 1;
                                                    });  
            }
            
            $("body").on('blur', "#calculatedpriceprocent", function(e) {

                var calculatedpriceprocent = 0;
                calculatedpriceprocent = $(this).val();
                calculatedpriceprocent = calculatedpriceprocent.replace(",", ".");
                calculatedpriceprocent = parseFloat(calculatedpriceprocent);
                if(calculatedpriceprocent > 0)
                {
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    if(udgifterKr != '' && udgifterKr != undefined && udgifterKr != 'NaN')
                    {
                        // console.log('11111111111111111111111111111');
                        udgifterKr = udgifterKr.replace(",", ".");
                        udgifterKr = parseFloat(udgifterKr).toFixed(2);
                        var calculatedprice = 0;
                        calculatedprice=parseFloat((udgifterKr/((100/calculatedpriceprocent)-1))*(100/calculatedpriceprocent));
                        // calculatedprice = Math.round(calculatedprice);
                        calculatedprice = calculatedprice.toFixed(2);

                        // console.log('calculatedprice ==== '+calculatedprice);
                        $('#calculatedprice').val(calculatedprice.replace(".", ","));
                        $("#basisydelse1_txt").val(calculatedprice.replace(".", ","));

                        // calculateMateriale2();
                        
                        var fun_calculatedPrice = 0;
                        var fun_newTime = 0;
                        var fun_Prefix = "-";
                        var fun_diff = 0;
                        var fun_omk = 0;
                        var fun_color = "BA1616";

                        if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                        {
                            fun_calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                        }
                        
                        if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                            // calculateMateriale2();
                        }
                        
                        
                        if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                        {
                            fun_newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            fun_newTime = fun_calculatedPrice;
                        }

                        if(fun_newTime >= fun_calculatedPrice)
                        {
                            fun_Prefix = "+";
                            fun_diff = fun_newTime-fun_calculatedPrice;
                            fun_color = "46A31A";
                        }
                        else  
                        {
                            fun_diff = fun_calculatedPrice-fun_newTime;
                        }
                        $("#statusCalculatedPrice").text(fun_Prefix + " " + parseFloat(Math.round(fun_diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',fun_newTime).css('color',fun_color);
                        $("#priceNormal").val(fun_newTime);
                        if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                        {
                            fun_omk = fun_omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                        }
                        
                        if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                        {
                            fun_omk = fun_omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                        }

                        var fun_daekning = Math.round(((fun_newTime-fun_omk)/fun_newTime*100) * 100) / 100;
                        if(fun_daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            fun_daekning = 0;
                        }

                        var fun_normal = parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100);
                        if(fun_normal >= 0)
                        {
                        
                        }
                        else
                        {
                            fun_normal = 0;
                        }

                        $('#calculatedpriceprocent').val($(this).val()); 
                        if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        {
                            $('#calculatedpricenormal').val(fun_normal);
                        }
                        else
                        {
                            $('#span_calculatedprice').html(fun_normal);
                        }                   
                    }
                }
                else
                {

                }

                // if (e.key == "Enter")
                // {
                    var calculatedpriceprocent = 0;
                    calculatedpriceprocent = $(this).val();
                    calculatedpriceprocent = calculatedpriceprocent.replace(",", ".");
                    calculatedpriceprocent = parseFloat(calculatedpriceprocent);
                    if(calculatedpriceprocent > 0)
                    {
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        if(udgifterKr != '' && udgifterKr != undefined && udgifterKr != 'NaN')
                        {
                            // console.log('2222222222222222222');
                            udgifterKr = udgifterKr.replace(",", ".");
                            udgifterKr = parseFloat(udgifterKr).toFixed(2);
                            var calculatedprice = 0;
                            calculatedprice=parseFloat((udgifterKr/((100/calculatedpriceprocent)-1))*(100/calculatedpriceprocent));
                            // calculatedprice = Math.round(calculatedprice);
                            calculatedprice = calculatedprice.toFixed(2);
                            $('#calculatedprice').val(calculatedprice.replace(".", ","));
                            $("#basisydelse1_txt").val(calculatedprice.replace(".", ","));

                            // calculateMateriale2();

                            var fun_calculatedPrice = 0;
                            var fun_newTime = 0;
                            var fun_Prefix = "-";
                            var fun_diff = 0;
                            var fun_omk = 0;
                            var fun_color = "BA1616";

                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                fun_calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }
                            
                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                            }
                            // calculateMateriale2();
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                fun_newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                fun_newTime = fun_calculatedPrice;
                            }

                            if(fun_newTime >= fun_calculatedPrice)
                            {
                                fun_Prefix = "+";
                                fun_diff = fun_newTime-fun_calculatedPrice;
                                fun_color = "46A31A";
                            }
                            else  
                            {
                                fun_diff = fun_calculatedPrice-fun_newTime;
                            }
                            $("#statusCalculatedPrice").text(fun_Prefix + " " + parseFloat(Math.round(fun_diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',fun_newTime).css('color',fun_color);
                            $("#priceNormal").val(fun_newTime);
                            if(parseFloat($("#medarbejderKr").attr('data-medarbejderkr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#medarbejderKr").attr('data-medarbejderkr'));
                            }
                            
                            if(parseFloat($("#materialeKr").attr('data-materialekr')) >= 0)
                            {
                                fun_omk = fun_omk + parseFloat($("#materialeKr").attr('data-materialekr'));
                            }

                            var fun_daekning = calculatedpriceprocent;
                            if(fun_daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                fun_daekning = 0;
                            }
                            fun_daekning = fun_daekning.toFixed(2);
                            fun_daekning = fun_daekning.toString();
                            fun_daekning = fun_daekning.replace(".", ",");

                            if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                            {
                                $('#calculatedpricenormal').val(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));            
                            }
                            else
                            {
                                $('#span_calculatedprice').html(parseFloat(Math.round((fun_newTime-fun_omk) * 100) / 100).toFixed(2).replace(".", ","));
                            }
                            $('#span_calculatedpriceprocent').html(fun_daekning);
                        }
                    }
                    else
                    {
                        if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
                        {
                            var calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                            var calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        }
                        
                        // calculateMateriale2();

                        calculatedprice = calculatedprice.toFixed(2).replace(".", ",");
                        $('#calculatedprice').attr('data-calculatedprice', calculatedprice);
                        fun_Prefix = "+";
                        fun_diff = "0,00";
                        fun_color = "46A31A";
                        $("#statusCalculatedPrice").text(fun_Prefix + " " + fun_diff  +" kr").attr('usethisPrice',0).css('color',fun_color);
                        $("#priceNormal").val(0);
                            
                        if($('#statusDaekningsbidrag #span_calculatedprice input[type="text"]').length > 0)
                        {
                            $('#calculatedpricenormal').val('0,00');
                            changecalculatedprice();             
                        }
                        else
                        {
                            $('#span_calculatedprice').html('0,00');
                            changecalculatedprice(); 
                        }
                        $('#span_calculatedpriceprocent').html('0,00');
                    }
                // }
                // calculateMateriale();
                // calculateMateriale2();
                fun_indexregulering();
            });

            function changecalculatedprice()
            {
                var calculatedpricenormal = calculatedPrice = 0;
                calculatedpricenormal = '0,00';
                calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                calculatedpricenormal = parseFloat(calculatedpricenormal);
                
                if(calculatedpricenormal == 0)
                {
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    $('#calculatedprice').val(udgifterKr);
                    $("#basisydelse1_txt").val(udgifterKr);                                    
                }
                else
                {
                    var Prefix = "-";
                    var diff = 0;
                    var color = "BA1616";
                    
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    udgifterKr = udgifterKr.replace(",", ".");
                    udgifterKr = parseFloat(udgifterKr);
                    if(udgifterKr > 0)
                    {
                        var newTime = 0;
                        var newTime_text = '';

                        if(isNaN(calculatedpricenormal))
                        {
                            calculatedpricenormal = 0;
                        }

                        newTime = udgifterKr + calculatedpricenormal;
                        newTime_text = newTime.toFixed(2).replace(".", ","); 
                        calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        
                        if(newTime !=  calculatedPrice)
                        {
                            $('#calculatedprice').val(newTime_text);
                            $("#basisydelse1_txt").val(newTime_text);
                        }
                        else
                        {
                            $('#calculatedprice').attr('placeholder', newTime_text);
                            $("#basisydelse1_txt").val(newTime_text);
                            $('#calculatedprice').val('');
                        }
                    }
                }            
            }
            
   
            $("body").on("dblclick", "#span_calculatedprice", function(){
                var val = $(this).text();
                $(this).text('');
                var field = '';
                field = field+'<input class="form-control sizeoffield" type="text" ';
                field = field+'id="calculatedpricenormal"  placeholder="0"';
                field = field+' min="0" value="'+val+'">';
                val = val.replace(",", ".");
                val = parseFloat(val);
                $(this).attr('old_calculatedprice', val);

                var afrundetpris = '';
                afrundetpris = $('#calculatedprice').val();
                $(this).attr('old_afrundetpris', afrundetpris);

                var statusCalculatedPrice = '';
                statusCalculatedPrice = $('#statusCalculatedPrice').text();
                $(this).attr('old_statusCalculatedPrice', $.trim(statusCalculatedPrice));

                var statusCalculatedPrice_style = '';
                statusCalculatedPrice_style = $('#statusCalculatedPrice').attr('style');
                $(this).attr('old_statusCalculatedPrice_style', $.trim(statusCalculatedPrice_style));

                var statusCalculatedPrice_usethisprice = '';
                statusCalculatedPrice_usethisprice = $('#statusCalculatedPrice').attr('usethisprice');
                $(this).attr('old_statusCalculatedPrice_usethisprice', $.trim(statusCalculatedPrice_usethisprice));

                var calculatedpriceprocent = '';
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    calculatedpriceprocent = $('#calculatedpriceprocent').val();
                }
                else
                {
                    calculatedpriceprocent = $('#span_calculatedpriceprocent').text();
                }
                $(this).attr('old_calculatedpriceprocent', calculatedpriceprocent);

                $(this).html(field);
                $('#calculatedpricenormal').focus();
            });

            $("body").on("dblclick", "#calculatedpricenormal", function(){
                $(this).focus();
                return false;
            });

            /*$("body").on('keyup', "#calculatedpricenormal", function(e) {
                var calculatedpricenormal = calculatedPrice = 0;
                calculatedpricenormal = $(this).val();
                calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                calculatedpricenormal = parseFloat(calculatedpricenormal);
                
                if(calculatedpricenormal == 0)
                {


                }
                else
                {
                    var Prefix = "-";
                    var diff = 0;
                    var color = "BA1616";
                    
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    udgifterKr = udgifterKr.replace(",", ".");
                    udgifterKr = parseFloat(udgifterKr);
                    if(udgifterKr > 0)
                    {
                        var newTime = 0;
                        var newTime_text = '';
                        if(isNaN(calculatedpricenormal))
                        {
                            calculatedpricenormal = 0;
                        }
                        newTime = udgifterKr + calculatedpricenormal;
                        newTime_text = newTime.toFixed(2).replace(".", ","); 
                        calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        if(newTime !=  calculatedPrice)
                        {
        
                                $('#calculatedprice').val(newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                        }
                        else
                        {
                            $('#calculatedprice').attr('placeholder', newTime_text);
                            $("#basisydelse1_txt").val(newTime_text);
                            $('#calculatedprice').val('');
                        }
                        
                        if(newTime >= calculatedPrice)
                        {
                            Prefix = "+";
                            diff = newTime-calculatedPrice;
                            color = "46A31A";
                        }
                        else  
                        {
                            diff = calculatedPrice-newTime;
                        }
                        if(parseFloat(Math.round(diff * 100) / 100) == 0)
                        {
                            Prefix = "+";
                            color = "46A31A";
                        }
            
                        $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                        $("#priceNormal").val(newTime);

                        var daekning = Math.round((calculatedpricenormal/newTime*100) * 100) / 100;
                        if(daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            daekning = 0;
                        }
                        // console.log('Ok ==== '+daekning);

                        $('#calculatedpricenormal').val($(this).val());
                        // $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                        daekning = daekning.toFixed(2);
                        daekning = daekning.toString();
                        daekning = daekning.replace(".", ",");
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            $('#calculatedpriceprocent').val(daekning);
                        }
                        else
                        {
                            $('#span_calculatedpriceprocent').html(daekning);
                        }
                    }
                    else
                    {
                        if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                        {
                            calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                        }

                        if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                        }
                        
                        
                        if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                        {
                            newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            newTime = calculatedPrice;
                        }

                        if(newTime >= calculatedPrice)
                        {
                            Prefix = "+";
                            diff = newTime-calculatedPrice;
                            color = "46A31A";
                        }
                        else  
                        {
                            diff = calculatedPrice-newTime;
                        }

                        $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                        $("#priceNormal").val(newTime);
                        

                        var daekning = Math.round(((calculatedpricenormal)/newTime*100) * 100) / 100;
                        if(daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            daekning = 0;
                        }
                        $('#calculatedpricenormal').val($(this).val());
                        daekning = daekning.toFixed(2);
                        daekning = daekning.toString();
                        daekning = daekning.replace(".", ",");
                        // $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            $('#calculatedpriceprocent').val(daekning);
                        }
                        else
                        {
                            $('#span_calculatedpriceprocent').html(daekning);
                        }
                    }
                }

                if (e.key == "Enter")
                {
                    var calculatedpricenormal = calculatedPrice = 0;
                    calculatedpricenormal = $(this).val();
                    calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                    calculatedpricenormal = parseFloat(calculatedpricenormal);
                    
                    if(calculatedpricenormal == 0)
                    {
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        $('#calculatedprice').val(udgifterKr);
                        $("#basisydelse1_txt").val(udgifterKr);
                        Prefix = "+";
                        diff = 0;
                        color = "46A31A";
                        $("#statusCalculatedPrice").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);                        
                        $("#priceNormal").val(0);
                        $('#span_calculatedpriceprocent').text(0);
                        $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>0,00</div> kr. (<div id='span_calculatedpriceprocent'>0</div>) %");

                        var statusDaekningsbidrag_field = '';
                        statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                        
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpriceprocent"  placeholder="0"';
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="0,00">';
                        }
                        else
                        {
                            statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        }

                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                        $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);

                    }
                    else
                    {
                        var Prefix = "-";
                        var diff = 0;
                        var color = "BA1616";
                        
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        udgifterKr = udgifterKr.replace(",", ".");
                        udgifterKr = parseFloat(udgifterKr);
                        if(udgifterKr > 0)
                        {
                            var newTime = 0;
                            var newTime_text = '';

                            if(isNaN(calculatedpricenormal))
                            {
                                calculatedpricenormal = 0;
                            }

                            newTime = udgifterKr + calculatedpricenormal;
                            newTime_text = newTime.toFixed(2).replace(".", ","); 
                            calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                            
                            if(newTime !=  calculatedPrice)
                            {
                                $('#calculatedprice').val(newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                            }
                            else
                            {
                                $('#calculatedprice').attr('placeholder', newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                                $('#calculatedprice').val('');
                            }
                            
                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);

                            var daekning = Math.round((calculatedpricenormal/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }
                            
                            var fun_normal = $(this).val();
                            fun_normal = fun_normal.replace(",", ".");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0)
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
                            
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                                
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                                
                            }

                            
                        }
                        else
                        {
                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }

                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                            }
                            
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                newTime = calculatedPrice;
                            }

                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);
                            

                            var daekning = Math.round(((calculatedpricenormal)/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }

              
                            var fun_normal = $(this).val();
                            fun_normal = fun_normal.replace(",", ".");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0 )
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
                            
                            
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                                
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                                
                            }

                         
                        }
                    }            
                }
                if (e.key == "Escape")
                {
                    var calculatedpricenormal = calculatedPrice = 0;
                    calculatedpricenormal = $("#span_calculatedprice").attr('old_calculatedprice');
                    calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                    calculatedpricenormal = parseFloat(calculatedpricenormal);
                    // console.log('Escape ==== '+calculatedpricenormal);
                    if(calculatedpricenormal == 0)
                    {

                        var old_calculatedpriceprocent = '';
                        var old_afrundetpris = '';
                        var old_statuscalculatedprice = '';
                        var old_statuscalculatedprice_style = '';
                        var old_statusCalculatedPrice_usethisprice = '';
                        var old_calculatedprice = '';

                        old_calculatedpriceprocent = $('#span_calculatedprice').attr('old_calculatedpriceprocent');
                        old_calculatedpriceprocent = parseFloat(old_calculatedpriceprocent);
                        old_calculatedpriceprocent = old_calculatedpriceprocent.toFixed(2);
                        old_calculatedpriceprocent = old_calculatedpriceprocent.toString();
                        old_calculatedpriceprocent = old_calculatedpriceprocent.replace(".", ",");
                   
                        old_afrundetpris = $('#span_calculatedprice').attr('old_afrundetpris');
                        old_statuscalculatedprice = $('#span_calculatedprice').attr('old_statuscalculatedprice');
                        old_statuscalculatedprice_style = $('#span_calculatedprice').attr('old_statuscalculatedprice_style');
                        old_statusCalculatedPrice_usethisprice = $('#span_calculatedprice').attr('old_statusCalculatedPrice_usethisprice');
                        old_calculatedprice = $('#span_calculatedprice').attr('old_calculatedprice');

                        $('#calculatedprice').val(old_afrundetpris);
                        $("#basisydelse1_txt").val(old_afrundetpris);
                        $('#statusCalculatedPrice').html(old_statuscalculatedprice);
                        $('#statusCalculatedPrice').attr('style', old_statuscalculatedprice_style);
                        $('#statusCalculatedPrice').attr('usethisprice', old_statusCalculatedPrice_usethisprice);
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            $('#calculatedpriceprocent').val(old_calculatedprice);
                        }
                        else
                        {
                            $('#span_calculatedpriceprocent').html(old_calculatedprice);
                        }
                        $('#span_calculatedprice').html(old_calculatedpriceprocent);
                    }
                    else
                    {
                        var Prefix = "-";
                        var diff = 0;
                        var color = "BA1616";
                        
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        udgifterKr = udgifterKr.replace(",", ".");
                        udgifterKr = parseFloat(udgifterKr);
                        if(udgifterKr > 0)
                        {
                            var newTime = 0;
                            var newTime_text = '';

                            if(isNaN(calculatedpricenormal))
                            {
                                calculatedpricenormal = 0;
                            }

                            newTime = udgifterKr + calculatedpricenormal;
                            newTime_text = newTime.toFixed(2).replace(".", ","); 
                            calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                            
                            if(newTime !=  calculatedPrice)
                            {
                                $('#calculatedprice').val(newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                            }
                            else
                            {
                                $('#calculatedprice').attr('placeholder', newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                                $('#calculatedprice').val('');
                            }
                            
                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);

                            var daekning = Math.round((calculatedpricenormal/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }
                            
                            var fun_normal = $("#span_calculatedprice").attr('old_calculatedprice');
                            // fun_normal = fun_normal.replace(".", ",");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0)
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
                           
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                            }


                        }
                        else
                        {
                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }

                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                            }
                            
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                newTime = calculatedPrice;
                            }

                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);
                            

                            var daekning = Math.round(((calculatedpricenormal)/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }

                            var fun_normal = $("#span_calculatedprice").attr('old_calculatedprice');
                            // fun_normal = fun_normal.replace(".", ",");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0)
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
    
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
            
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));

                            }

                        }
                    }                       
                }
            });*/
            
            $("body").on('blur', "#calculatedpricenormal", function(e) {
                var calculatedpricenormal = calculatedPrice = 0;
                calculatedpricenormal = $(this).val();
                calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                calculatedpricenormal = parseFloat(calculatedpricenormal);
                
                if(calculatedpricenormal == 0)
                {


                }
                else
                {
                    var Prefix = "-";
                    var diff = 0;
                    var color = "BA1616";
                    
                    var udgifterKr = 0;
                    udgifterKr = $("#udgifterKr").val();
                    udgifterKr = udgifterKr.replace(",", ".");
                    udgifterKr = parseFloat(udgifterKr);
                    if(udgifterKr > 0)
                    {
                        var newTime = 0;
                        var newTime_text = '';
                        if(isNaN(calculatedpricenormal))
                        {
                            calculatedpricenormal = 0;
                        }
                        newTime = udgifterKr + calculatedpricenormal;
                        newTime_text = newTime.toFixed(2).replace(".", ","); 
                        calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                        if(newTime !=  calculatedPrice)
                        {
        
                                $('#calculatedprice').val(newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                        }
                        else
                        {
                            $('#calculatedprice').attr('placeholder', newTime_text);
                            $("#basisydelse1_txt").val(newTime_text);
                            $('#calculatedprice').val('');
                        }

                        // calculateMateriale2();
                        
                        if(newTime >= calculatedPrice)
                        {
                            Prefix = "+";
                            diff = newTime-calculatedPrice;
                            color = "46A31A";
                        }
                        else  
                        {
                            diff = calculatedPrice-newTime;
                        }
                        if(parseFloat(Math.round(diff * 100) / 100) == 0)
                        {
                            Prefix = "+";
                            color = "46A31A";
                        }
            
                        $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                        $("#priceNormal").val(newTime);

                        var daekning = Math.round((calculatedpricenormal/newTime*100) * 100) / 100;
                        if(daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            daekning = 0;
                        }
                        // console.log('Ok ==== '+daekning);

                        $('#calculatedpricenormal').val($(this).val());
                        // $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                        daekning = daekning.toFixed(2);
                        daekning = daekning.toString();
                        daekning = daekning.replace(".", ",");
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            $('#calculatedpriceprocent').val(daekning);
                        }
                        else
                        {
                            $('#span_calculatedpriceprocent').html(daekning);
                        }
                    }
                    else
                    {
                        if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                        {
                            calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                        }

                        if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                        {
                            $('#calculatedprice').val('');
                            if($("#calculatedprice").attr('placeholder').length >= 1)
                            {
                                $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                            }
                            else
                            {
                                $("#basisydelse1_txt").val('');
                            }
                            // calculateMateriale2();
                        }
                        
                        
                        
                        if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                        {
                            newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                        }
                        else
                        {
                            newTime = calculatedPrice;
                        }

                        if(newTime >= calculatedPrice)
                        {
                            Prefix = "+";
                            diff = newTime-calculatedPrice;
                            color = "46A31A";
                        }
                        else  
                        {
                            diff = calculatedPrice-newTime;
                        }

                        $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                        $("#priceNormal").val(newTime);
                        

                        var daekning = Math.round(((calculatedpricenormal)/newTime*100) * 100) / 100;
                        if(daekning >= 0)
                        {
                        
                        }
                        else
                        {
                            daekning = 0;
                        }
                        $('#calculatedpricenormal').val($(this).val());
                        daekning = daekning.toFixed(2);
                        daekning = daekning.toString();
                        daekning = daekning.replace(".", ",");
                        // $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            $('#calculatedpriceprocent').val(daekning);
                        }
                        else
                        {
                            $('#span_calculatedpriceprocent').html(daekning);
                        }
                    }
                }

                // if (e.key == "Enter")
                // {
                    var calculatedpricenormal = calculatedPrice = 0;
                    calculatedpricenormal = $(this).val();
                    calculatedpricenormal = calculatedpricenormal.replace(",", ".");
                    calculatedpricenormal = parseFloat(calculatedpricenormal);
                    
                    if(calculatedpricenormal == 0)
                    {
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        $('#calculatedprice').val(udgifterKr);
                        $("#basisydelse1_txt").val(udgifterKr);

                        // calculateMateriale2();

                        Prefix = "+";
                        diff = 0;
                        color = "46A31A";
                        $("#statusCalculatedPrice").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);                        
                        $("#priceNormal").val(0);
                        $('#span_calculatedpriceprocent').text(0);
                        $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>0,00</div> kr. (<div id='span_calculatedpriceprocent'>0</div>) %");

                        var statusDaekningsbidrag_field = '';
                        statusDaekningsbidrag_field = "<div id='span_calculatedprice'>";
                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div> kr. (<div id='span_calculatedpriceprocent'>";
                        
                        if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                        {
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+'<input class="form-control sizeoffield" type="text" ';
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+'id="calculatedpriceprocent"  placeholder="0"';
                            statusDaekningsbidrag_field = statusDaekningsbidrag_field+' min="0" value="0,00">';
                        }
                        else
                        {
                            statusDaekningsbidrag_field =  statusDaekningsbidrag_field + '0,00';
                        }

                        statusDaekningsbidrag_field =  statusDaekningsbidrag_field + "</div>) %";
                        $("#statusDaekningsbidrag").html(statusDaekningsbidrag_field);

                    }
                    else
                    {
                        var Prefix = "-";
                        var diff = 0;
                        var color = "BA1616";
                        
                        var udgifterKr = 0;
                        udgifterKr = $("#udgifterKr").val();
                        udgifterKr = udgifterKr.replace(",", ".");
                        udgifterKr = parseFloat(udgifterKr);
                        if(udgifterKr > 0)
                        {
                            var newTime = 0;
                            var newTime_text = '';

                            if(isNaN(calculatedpricenormal))
                            {
                                calculatedpricenormal = 0;
                            }

                            newTime = udgifterKr + calculatedpricenormal;
                            newTime_text = newTime.toFixed(2).replace(".", ","); 
                            calculatedPrice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                            
                            if(newTime !=  calculatedPrice)
                            {
                                $('#calculatedprice').val(newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                            }
                            else
                            {
                                $('#calculatedprice').attr('placeholder', newTime_text);
                                $("#basisydelse1_txt").val(newTime_text);
                                $('#calculatedprice').val('');
                            }

                            // calculateMateriale2();
                            
                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);

                            var daekning = Math.round((calculatedpricenormal/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }
                            
                            var fun_normal = $(this).val();
                            fun_normal = fun_normal.replace(",", ".");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0)
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
     
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                            }
                        }
                        else
                        {
                            if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
                            {
                                calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'))
                            }

                            if((parseInt($('#calculatedprice').val()) < 0) && $('#calculatedprice').val().length >= 1)
                            {
                                $('#calculatedprice').val('');
                                if($("#calculatedprice").attr('placeholder').length >= 1)
                                {
                                    $("#basisydelse1_txt").val($("#calculatedprice").attr('placeholder'));    
                                }
                                else
                                {
                                    $("#basisydelse1_txt").val('');
                                }
                                // calculateMateriale2();
                            }
                            
                            
                            if(($('#calculatedprice').val() != $('#calculatedprice').attr('data-calculatedprice')) && $('#calculatedprice').val().length >= 1)
                            {
                                newTime = parseFloat($('#calculatedprice').val().replace(",", "."));
                            }
                            else
                            {
                                newTime = calculatedPrice;
                            }

                            if(newTime >= calculatedPrice)
                            {
                                Prefix = "+";
                                diff = newTime-calculatedPrice;
                                color = "46A31A";
                            }
                            else  
                            {
                                diff = calculatedPrice-newTime;
                            }

                            $("#statusCalculatedPrice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").attr('usethisPrice',newTime).css('color',color);
                            $("#priceNormal").val(newTime);
                            

                            var daekning = Math.round(((calculatedpricenormal)/newTime*100) * 100) / 100;
                            if(daekning >= 0)
                            {
                            
                            }
                            else
                            {
                                daekning = 0;
                            }

                            var fun_normal = $(this).val();
                            fun_normal = fun_normal.replace(",", ".");
                            fun_normal = parseFloat(fun_normal);
                            if(fun_normal > 0 || fun_normal < 0 )
                            {
                            
                            }
                            else
                            {
                                fun_normal = 0;
                            }
                            fun_normal = fun_normal.toFixed(2);
                            fun_normal = fun_normal.toString();
                            fun_normal = fun_normal.replace(".", ",");
                            
                            $('#span_calculatedprice').html(fun_normal);
                            if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                            {
                                $('#calculatedpriceprocent').val(daekning.toFixed(2).replace(".", ","));
                            }
                            else
                            {
                                $('#span_calculatedpriceprocent').html(daekning.toFixed(2).replace(".", ","));
                            }

                           
                        }
                    }            
                // }
                // calculateMateriale();
                // calculateMateriale2();
                fun_indexregulering();
            });

        @endif
        $(document).ready(function()
        {
            $('#dasisydelse_facility_service').hide();
            $('#show_hide').hide();
            $('#rengo_container').hide();
            $('#landsdaekkende_aftaler_container').hide();
            $('#simpel_container').hide();
            $('#udvidet_container').hide();
            $('#facility_service_container').hide();
        });
        function update_documentlist()
        {
            $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
            $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
            $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());

            if($('ul.droptrue_cus_smp_new').is(":visible")){
                $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());
            }

            if($('ul.droptrue_cus_landsdaekkende').is(":visible")){
                $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_landsdaekkende').sortable('toArray').toString());
            }


            if($('ul.droptrue_cus_simpel').is(":visible")){
                $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_simpel').sortable('toArray').toString());
            }
            


            if($('ul.droptrue_cus_udvidet').is(":visible")){
                $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_udvidet').sortable('toArray').toString());
            }

            if($('ul.droptrue_cus_facility_service').is(":visible")){
                $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_facility_service').sortable('toArray').toString());
            }
            // arr_droptrue = arr_droptrue_cus = arr_droptrue_cus_smp_new = [];
            // str_droptrue = str_droptrue_cus = str_droptrue_cus_smp_new = '';

            // arr_droptrue = $('ul.droptrue li').map(function(){ 
            //                             return $(this).attr('id'); 
            //                         });
            // arr_droptrue_cus = $('ul.droptrue_cus li').map(function(){ 
            //                             return $(this).attr('id'); 
            //                         });
            // arr_droptrue_cus_smp_new = $('ul.droptrue_cus_smp_new li').map(function(){ 
            //                             return $(this).attr('id'); 
            //                         });
            // str_droptrue = arrayToString(arr_droptrue);
            // str_droptrue_cus = arrayToString(arr_droptrue_cus);
            // str_droptrue_cus_smp_new = arrayToString(arr_droptrue_cus_smp_new);

            // $("#dokumenterSorted").val(str_droptrue);
            // $("#dokumenterSorted_cus").val(str_droptrue_cus);
            // $("#dokumenterSorted_cus_smp_new").val(str_droptrue_cus_smp_new);

            // $("#dokumenterSorted").val($('ul.droptrue').sortable($arr).toString());
            // $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable($arr).toString());
            // $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable($arr).toString());
        }
        function arrayToString(arr) 
        {
            let str = '';
            arr.each(function(i, index) {
                if(i > 0)
                {
                    if (index != (arr.length - 1)) {
                    str += ',';
                    };
                }
                str += index;
                
            });
            return str;
        }
        function update_lokalerlist()
        {
            $("#lokalerSorted").val($('#lokalerSort').sortable('toArray').toString());
            // arr = [];
            // str = '';
            // arr = $('ul#lokalerSort li').map(function(){ 
            //                             return $(this).attr('id'); 
            //                         });
            // str = arrayToString(arr);                        
            // $("#lokalerSorted").val(str);
            // $("#lokalerSorted").val($('#lokalerSort').sortable($arr).toString());
            // $("#lokalerSorted").val($('#lokalerSort').sortable('toArray').toString());
        }
        function makeid()
        {
            
            var text = "";
            var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
            for( var i=0; i < 8; i++ )
            {
                text += possible.charAt(Math.floor(Math.random() * possible.length));
            }
            return text;
        }
        var incre = 0;
        function makeid_increment()
        {
            incre += 1;
            return incre;
        }
        function deleteLine(id)
        {
    // alert('16 16 16 16 16 16 16 16 16');
    
    var data_id = $("#row_"+id).attr('data-id');
    $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
    var obj = {
                type: "GET",
                url: "{{URL::to('/')}}/tilbud/deleteline",
                objData : {
                            tdid: data_id,
                            tilbud_type: "C"
                        },
                callback : function(data, textStatus, xhr){
                                        // if(xhr.status == '200') {
                                            // console.log('Imran ====== '+data);
                                            const myArray = data.split("__");
                                            if(myArray[0] == 1)
                                            {
                                                $('#lokalerIndex').val(myArray[1]);
                                                $('#tilbud_msg_'+id).html('');
                                                $("#row_"+id).remove();
                                                update_sum();
                                                updateFloorCodes(id, 1);
                                                let rowVal = $('#rowVal').attr('floor-values');
                                                // console.log(","+id);
                                                rowVal = rowVal.replace(","+id, "");
                                                // console.log(rowVal);
                                                let rowVal_arr = [];
                                                rowVal_arr = rowVal.split(",");
                                                var arrange_rowVal = '';
                                                var index = 0;
                                                index = (rowVal_arr.length) - 1;
                                                // console.log(rowVal_arr[index]);
                                                arrange_rowVal = $.map( rowVal_arr, function( n, i ) {
                                                        return n;
                                                    });
                                                $('#rowVal').val(rowVal_arr[index]);
                                                $('#rowVal').attr('floor-values', arrange_rowVal);
                                                // console.log('rowVal_arr == '+arrange_rowVal);
                                            }
                                            else
                                            {
                                                $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>'); 
                                            } 
                                            update_sum();
                                            calculateIndexregulering();
                                        // }
                                        // else
                                        // {
                                        //     $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');   
                                        // }
                                            
                                    },
                callbackerror: function(data, textStatus, xhr){
                    $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');   
                                        
                }
            }
    myajaxes.push(obj); 
    // console.log("DoAjaxInProcess - Delete - " + $("#DoAjaxInProcess").val());
    if($("#DoAjaxInProcess").val() == 0){
        do_ajax();
    }
    

}
        // function deleteLine(id)
        // {
        //     var data_id = $("#row_"+id).attr('data-id');
        //     $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
        //     var obj = {
        //                 type: "GET",
        //                 url: "{{URL::to('/')}}/tilbud/deleteline",
        //                 objData : {
        //                             tdid: data_id
        //                         },
        //                 callback : function(data, textStatus, xhr){
        //                                             const myArray = data.split("__");
        //                                             if(myArray[0] == 1)
        //                                             {
        //                                                 $('#lokalerIndex').val(myArray[1]);
        //                                                 $('#tilbud_msg_'+id).html('');
        //                                                 $("#row_"+id).remove();
        //                                                 update_sum();
        //                                                 updateFloorCodes(id, 1);

        //                                             }
        //                                             else
        //                                             {
        //                                                 $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>'); 
        //                                             } 
                                                    
        //                                         }
        //             }

        //     myajaxes.push(obj); 
        //     console.log("DoAjaxInProcess - Delete - " + $("#DoAjaxInProcess").val());
        //     if($("#DoAjaxInProcess").val() == 0){
        //         do_ajax();
        //     }
        //     // $.get("{{URL::to('/')}}/tilbud/deleteline",
        //     // {
        //     //     tdid: data_id
        //     // },
        //     // function(data){
        //     //     const myArray = data.split("__");
        //     //     if(myArray[0] == 1)
        //     //     {
        //     //         $('#lokalerIndex').val(myArray[1]);
        //     //     } 
        //     // });
        //     // $("#row_"+id).remove();
        //     // update_sum();
        //     // // updateFloorType();
        //     // updateFloorCodes(id, 1);
        // }
        function add_new_line(lokalebetegnelse,type,kvm,program,procent,floortype,floorcode,bemaerkning,rowindex)
        {
            // alert('add_new_line');
            var newID = makeid();
            var id = 'lokaltid';
            var $tr = $("#row_"+id);
            var $clone = $tr.clone();
            var $clone = $tr.clone().attr('id', 'row_' + newID).attr('data-id', 0).attr('data-key', newID);
            $("#rowVal").val(newID);
            $("#rowVal").attr("floor-values", (newID) );
            $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1, 1, 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val(type);
            $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID).val(kvm);
            $clone.find('.hverdag').attr('onchange',"update_lineTime('"+newID+"', 0, 1, 1);").attr('data-localid', newID).attr('name', 'hverdag[' +  newID+']').attr('id', "hverdag_"+newID).removeClass("hverdag_"+id).addClass("hverdag_"+newID).val(program);
            $('lokaletype[' + newID +']').val(program);
            @php
            if($fetchCompany->member_ship == 'pro')
            {
            @endphp
                var lokalerValue = $('#txtLokalerValue_'+type).val();
                if(lokalerValue == undefined)
                    lokalerValue = procent;
                else
                    lokalerValue = lokalerValue;
                $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID).val(lokalerValue);
            @php
            }
            else
            {
            @endphp
                $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID).val(procent);
            @php
            }
            @endphp
            
            $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID).attr('data-localid', newID).val(bemaerkning);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            // if(!empty($paid_translation))
            if($fetchCompany->c_modul_translate == 1)
            {
            @endphp
            $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng[' +  newID+']').attr('id', 'bemaerkning_eng_' +  newID).html(bemaerkning);
            $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans[' +  newID+']').attr('id', 'bemaerkning_trans_' +  newID).val(bemaerkning);
            @php
            }
            @endphp

            // $clone.find('.floortype').attr('onchange',"updateFloorType('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').removeClass("floortype_"+id).addClass("floortype_"+newID).val(floortype);
        
            $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur', "updateFloorTypes('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').attr('id', 'floortype_' +  newID).removeClass("floortype_"+id).addClass("floortype_"+newID).val(floortype);

            if(floorcode == NaN)
            {
                $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('data-localid', newID).attr('name', 'floorcode[' +  newID+']').attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val('');
            }
            else
            {
                $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('data-localid', newID).attr('name', 'floorcode[' +  newID+']').attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(floorcode);
            }

            if(rowindex == NaN)
            {
                $clone.find('.rowindex').attr('data-localid', newID).attr('name', 'rowindex[' +  newID+']').attr('id', 'rowindex_' +  newID).removeClass("rowindex_"+id).addClass("rowindex_"+newID).val('');
            }
            else
            {
                $clone.find('.rowindex').attr('data-localid', newID).attr('name', 'rowindex[' +  newID+']').attr('id', 'rowindex_' +  newID).removeClass("rowindex_"+id).addClass("rowindex_"+newID).val(rowindex);
            }
            



            $clone.find('.deleteLine').attr('data-localid', newID).attr('onclick',"deleteLine('"+newID+"');");
            $clone.find('.dublicateLine').attr('data-localid', newID).attr('onclick',"dublicateLine('"+newID+"', '', 'copy');");
            $clone.find('.timesum').attr('id', 'tid_'+newID);
            $clone.find('.moneysum').attr('id', 'ydelse_'+newID);
            $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']').attr('id', 'lokalebetegnelse_'+newID).attr('data-localid', newID).val(lokalebetegnelse);
            $clone.find('.tilbud_msg3').attr('id', 'tilbud_msg3_'+newID);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            // if(!empty($paid_translation))
            if($fetchCompany->c_modul_translate == 1)
            {
            @endphp
            var trans_val ='';
                if(lokalebetegnelse=='Arkiv')
                {
                    trans_val = 'File';
                }
                else if(lokalebetegnelse=='Bad')
                {
                    trans_val = 'Bath';
                }
                else if(lokalebetegnelse=='Depot')
                {
                    trans_val = 'Depot';
                }
                else if(lokalebetegnelse=='Forrum')
                {
                    trans_val = 'Forrum';
                }
                else if(lokalebetegnelse=='Frokoststue')
                {
                    trans_val = 'Breakfast room';
                }
                else if(lokalebetegnelse=='Gang')
                {
                    trans_val = 'walk';
                }
                else if(lokalebetegnelse=='Garderobe')
                {
                    trans_val = 'Wardrobe';
                }
                else if(lokalebetegnelse=='Handicaptoilet')
                {
                    trans_val = 'Handicap toilet';
                }
                else if(lokalebetegnelse=='Kantine')
                {
                    trans_val = 'Canteen';
                }
                else if(lokalebetegnelse=='Kontor')
                {
                    trans_val = 'Office';
                }
                else if(lokalebetegnelse=='Kontorlandskab')
                {
                    trans_val = 'office Landscape';
                }
                else if(lokalebetegnelse=='Køkken')
                {
                    trans_val = 'Kitchen';
                }
                else if(lokalebetegnelse=='Møderum')
                {
                    trans_val = 'meeting Room';
                }
                else if(lokalebetegnelse=='Omklædning')
                {
                    trans_val = 'Changing room';
                }
                else if(lokalebetegnelse=='Personalerum')
                {
                    trans_val = 'crew';
                }
                else if(lokalebetegnelse=='Pissoire')
                {
                    trans_val = 'Pissoire';
                }
                else if(lokalebetegnelse=='Print/Kopi')
                {
                    trans_val = 'Print / Copy';
                }
                else if(lokalebetegnelse=='Reception')
                {
                    trans_val = 'Reception';
                }
                else if(lokalebetegnelse=='Tekøkken')
                {
                    trans_val = 'Kitchenette';
                }
                else if(lokalebetegnelse=='Toiletområde')
                {
                    trans_val = 'Toilet Area';
                }
                else if(lokalebetegnelse=='Trappe')
                {
                    trans_val = 'Stairs';
                }
                else if(lokalebetegnelse=='Vindfang')
                {
                    trans_val = 'Porches';
                }
                else if(lokalebetegnelse=='WC')
                {
                    trans_val = 'WC';
                }
                else if(lokalebetegnelse=='Aktivitetsrum')
                {
                    trans_val = 'Activity room';
                }
                else
                {
                    trans_val = '';
                }
            $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng[' +  newID+']').attr('id', 'lokalebetegnelse_eng_' +  newID).html(trans_val);
            $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans[' +  newID+']').attr('id', 'lokalebetegnelse_trans_' +  newID).val(trans_val);
            @php
            }
            @endphp
            $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('data-localid', newID).attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", false);
            $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(0);
            $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'').css("display", "none");
            $clone.find('#tilbud_msg_lokaltid').attr('id', 'tilbud_msg_' +  newID+'');
        @php
        if($fetchCompany->member_ship == 'pro')
        {
        @endphp
            $clone.find('.tilbud-msg2 label').attr('id', 'tilbud_msg2_' +  newID+'');
            $clone.find('.smallSvgDiv').attr('id', 'smallSvgDiv_' +  newID).attr('data-localid', newID);
            $clone.find('.hiddenSmallSvgfield').attr('id', 'hiddenSmallSvgfield_' +  newID);
            
            $clone.find('.smallCheckBox').attr('id', 'smallCheckBox_' +  newID).attr('data-localid', newID);
            $clone.find('.div_uge_dage').attr('id', 'div_uge_dage_'+newID);
            $("#row_lokaltid").before($clone);
            if(id == "lokaltid")
            {
                //update_lineTime(newID, 'l');
            }
            else
            {
                //update_lineTime(newID,'clone'); //NYT!
            }
            $('.cb_input').each(function(){
                let changeId = '';
                let changeName = '';
                changeId= $(this).attr('id');
                let changedId = changeId.replace("lokaltid", newID);
                $(this).prop('id', changedId);                
            });
            fieldsUgeDage(newID, 'div_uge_dage_'+newID);
         
            selectedUgeORDage(newID);
        @php
        }
        else
        {
        @endphp 
            $("#row_lokaltid").before($clone);
        @php
        }
        @endphp

            update_lokalerlist();
            
        }
        function allow_sideskift(id)
        {
            var sideskift = $("#sideskift_"+id);
            if(sideskift.prop("checked") == true)
            {
                $("#sideskift_div_"+id).show();
                $("#sideskift_val_"+id).val(1);
            }
            else if(sideskift.prop("checked") == false)
            {
                $("#sideskift_div_"+id).hide();
                $("#sideskift_val_"+id).val(0);
            }
            // savedTilbudLokler(id);
            // console.log('8. modifiedTilbudLokler');
            modifiedTilbudLokler(id, 0, '', 0, 1);
        }
        function fieldsUgeDage(id, divId)
        {
            var html = '';
            html += '<input type="checkbox" name="cb_smon_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_smon_'+id+'_0" />';
            html += '<input type="checkbox" name="cb_smon_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_smon_'+id+'_1" />';     
            html += '<input type="checkbox" name="cb_smon_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_smon_'+id+'_2" />';
            html += '<input type="checkbox" name="cb_stue_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_stue_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_stue_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_stue_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_stue_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_stue_'+id+'_2"/>';
            html += '<input type="checkbox" name="cb_swed_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_swed_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_swed_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_swed_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_swed_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_swed_'+id+'_2"/>';
            html += '<input type="checkbox" name="cb_sthu_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_sthu_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_sthu_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_sthu_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_sthu_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_sthu_'+id+'_2"/>';
            html += '<input type="checkbox" name="cb_sfri_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_sfri_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_sfri_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_sfri_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_sfri_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_sfri_'+id+'_2"/>';
            html += '<input type="checkbox" name="cb_ssat_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssat_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_ssat_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssat_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_ssat_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssat_'+id+'_2"/>';
            html += '<input type="checkbox" name="cb_ssun_0['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssun_'+id+'_0"/>';
            html += '<input type="checkbox" name="cb_ssun_1['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssun_'+id+'_1"/>';
            html += '<input type="checkbox" name="cb_ssun_2['+id+']" class="cb_input cb_input_call" value="1" id="cb_ssun_'+id+'_2"/>';
            $('#'+divId).html(html);
        }
        function selectedUgeORDage(data_localid, call=0, call2=0)
        {   
            var isLokalerDay = '';
            // console.log('Stop ==== '+data_localid+' ==== '+call+' ==== '+call2);
            if(call2 == 2)
            {
                $('#lokalerDay_'+data_localid).val(undefined);
                isLokalerDay = undefined;
            }
            else if(call2 == 1)
            {
                
                var ch_lokalerDay = $('#lokalerDay_'+data_localid).val();
                if(ch_lokalerDay == '1')
                {
                    isLokalerDay = $('#lokalerDay_'+data_localid).val();
                }
                else
                {
                    isLokalerDay = undefined;
                }
                // console.log('isLokalerDay assign empty');
            }
            else
            {
                isLokalerDay = $('#lokalerDay_'+data_localid).val();
                // console.log('isLokalerDay assign field value === '+isLokalerDay);
            }
            var hverdag_selected_val = '';
            hverdag_selected_val = $.trim($(".hverdag_"+data_localid+" :selected").text()).toString();
            $('#smallSvgDiv_' +  data_localid).attr('data-hverdagval', hverdag_selected_val);
            $('#smallCheckBox_' +  data_localid).attr('data-hverdagval', hverdag_selected_val);
            $('#smallSvgDiv_' +  data_localid).html('');
            var hverdag_selected_val2 = [];
            var hverdag_selected_val3 = [];
            hverdag_selected_val2 = ($.trim($(".hverdag_"+data_localid+" :selected").text()).toString()).split("");
            hverdag_selected_val3 = ($.trim($(".hverdag_"+data_localid+" :selected").text()).toString()).split("");
            hverdag_selected_val2[0] = parseInt(hverdag_selected_val2[0]);
            hverdag_selected_val2[1] = parseInt(hverdag_selected_val2[1]);
            hverdag_selected_val2[2] = parseInt(hverdag_selected_val2[2]);
            var index_num = 0;

            if(hverdag_selected_val2[0] >= hverdag_selected_val2[1] && hverdag_selected_val2[0] >= hverdag_selected_val2[2])
            {
                index_num = hverdag_selected_val2[0];
            }
            else
            if(hverdag_selected_val2[1] >= hverdag_selected_val2[0] && hverdag_selected_val2[1] >= hverdag_selected_val2[2])
            {
                index_num = hverdag_selected_val2[1];
            }
            else
            if(hverdag_selected_val2[2] >= hverdag_selected_val2[0] && hverdag_selected_val2[2] >= hverdag_selected_val2[1])
            {
                index_num = hverdag_selected_val2[2];
            }


            if(isLokalerDay != '' && isLokalerDay != undefined)
            {
                // console.log('Not empty isLokalerDay');
                ////////////////////// First /////////////////////////////////////////////////
                if($('#lokalerDay_mon_0_'+data_localid).val() != '' && $('#lokalerDay_mon_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_mon_0_'+data_localid).val() == 1)
                    {
                        $('#cb_smon_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_smon_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_0').prop('checked', false);
                }
                
                if($('#lokalerDay_tue_0_'+data_localid).val() != '' && $('#lokalerDay_tue_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_tue_0_'+data_localid).val() == 1)
                    {
                        $('#cb_stue_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_stue_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_0').prop('checked', false);
                }

                if($('#lokalerDay_wed_0_'+data_localid).val() != '' && $('#lokalerDay_wed_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_wed_0_'+data_localid).val() == 1)
                    {
                        $('#cb_swed_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_swed_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_0').prop('checked', false);
                }

                if($('#lokalerDay_thu_0_'+data_localid).val() != '' && $('#lokalerDay_thu_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_thu_0_'+data_localid).val() == 1)
                    {
                        $('#cb_sthu_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sthu_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_0').prop('checked', false);
                }

                if($('#lokalerDay_fri_0_'+data_localid).val() != '' && $('#lokalerDay_fri_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_fri_0_'+data_localid).val() == 1)
                    {
                        $('#cb_sfri_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sfri_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_0').prop('checked', false);
                }

                if($('#lokalerDay_sat_0_'+data_localid).val() != '' && $('#lokalerDay_sat_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sat_0_'+data_localid).val() == 1)
                    {
                        $('#cb_ssat_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssat_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_0').prop('checked', false);
                }

                if($('#lokalerDay_sun_0_'+data_localid).val() != '' && $('#lokalerDay_sun_0_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sun_0_'+data_localid).val() == 1)
                    {
                        $('#cb_ssun_'+data_localid+'_0').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssun_'+data_localid+'_0').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_0').prop('checked', false);
                }
                ////////////////////// Second /////////////////////////////////////////////////
                if($('#lokalerDay_mon_1_'+data_localid).val() != '' && $('#lokalerDay_mon_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_mon_1_'+data_localid).val() == 1)
                    {
                        $('#cb_smon_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_smon_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_1').prop('checked', false);
                }
                
                if($('#lokalerDay_tue_1_'+data_localid).val() != '' && $('#lokalerDay_tue_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_tue_1_'+data_localid).val() == 1)
                    {
                        $('#cb_stue_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_stue_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_1').prop('checked', false);
                }

                if($('#lokalerDay_wed_1_'+data_localid).val() != '' && $('#lokalerDay_wed_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_wed_1_'+data_localid).val() == 1)
                    {
                        $('#cb_swed_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_swed_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_1').prop('checked', false);
                }

                if($('#lokalerDay_thu_1_'+data_localid).val() != '' && $('#lokalerDay_thu_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_thu_1_'+data_localid).val() == 1)
                    {
                        $('#cb_sthu_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sthu_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_1').prop('checked', false);
                }

                if($('#lokalerDay_fri_1_'+data_localid).val() != '' && $('#lokalerDay_fri_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_fri_1_'+data_localid).val() == 1)
                    {
                        $('#cb_sfri_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sfri_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_1').prop('checked', false);
                }

                if($('#lokalerDay_sat_1_'+data_localid).val() != '' && $('#lokalerDay_sat_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sat_1_'+data_localid).val() == 1)
                    {
                        $('#cb_ssat_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssat_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_1').prop('checked', false);
                }

                if($('#lokalerDay_sun_1_'+data_localid).val() != '' && $('#lokalerDay_sun_1_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sun_1_'+data_localid).val() == 1)
                    {
                        $('#cb_ssun_'+data_localid+'_1').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssun_'+data_localid+'_1').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_1').prop('checked', false);
                }
                ////////////////////// Third /////////////////////////////////////////////////
                if($('#lokalerDay_mon_2_'+data_localid).val() != '' && $('#lokalerDay_mon_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_mon_2_'+data_localid).val() == 1)
                    {
                        $('#cb_smon_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_smon_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_2').prop('checked', false);
                }
                
                if($('#lokalerDay_tue_2_'+data_localid).val() != '' && $('#lokalerDay_tue_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_tue_2_'+data_localid).val() == 1)
                    {
                        $('#cb_stue_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_stue_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_2').prop('checked', false);
                }

                if($('#lokalerDay_wed_2_'+data_localid).val() != '' && $('#lokalerDay_wed_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_wed_2_'+data_localid).val() == 1)
                    {
                        $('#cb_swed_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_swed_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_2').prop('checked', false);
                }

                if($('#lokalerDay_thu_2_'+data_localid).val() != '' && $('#lokalerDay_thu_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_thu_2_'+data_localid).val() == 1)
                    {
                        $('#cb_sthu_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sthu_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_2').prop('checked', false);
                }

                if($('#lokalerDay_fri_2_'+data_localid).val() != '' && $('#lokalerDay_fri_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_fri_2_'+data_localid).val() == 1)
                    {
                        $('#cb_sfri_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_sfri_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_2').prop('checked', false);
                }

                if($('#lokalerDay_sat_2_'+data_localid).val() != '' && $('#lokalerDay_sat_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sat_2_'+data_localid).val() == 1)
                    {
                        $('#cb_ssat_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssat_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_2').prop('checked', false);
                }

                if($('#lokalerDay_sun_2_'+data_localid).val() != '' && $('#lokalerDay_sun_2_'+data_localid).val() != undefined)
                {
                    if($('#lokalerDay_sun_2_'+data_localid).val() == 1)
                    {
                        $('#cb_ssun_'+data_localid+'_2').prop('checked', true);
                    }
                    else
                    {
                        $('#cb_ssun_'+data_localid+'_2').prop('checked', false);    
                    }
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_2').prop('checked', false);
                }
            }
            else
            {
                // console.log('Empty isLokalerDay');
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_smon_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_smon_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                    
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_0').prop('checked', false);
                }
               
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_stue_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_stue_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_0').prop('checked', false);
                }
                
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_swed_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_swed_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_0').prop('checked', false);
                }
                
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_sthu_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_sthu_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1;
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_0').prop('checked', false);
                }
                
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_sfri_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_sfri_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_0').prop('checked', false);
                }
                
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_ssat_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_ssat_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_0').prop('checked', false);
                }
                
                if(hverdag_selected_val3[0] == 'x' || hverdag_selected_val3[0] == 'I' )
                {
                    $('#cb_ssun_'+data_localid+'_0').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[0] > 0)
                {
                    $('#cb_ssun_'+data_localid+'_0').prop('checked', true);
                    hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_0').prop('checked', false);
                }
                

                ////////////////////// Second /////////////////////////////////////////////////
                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_smon_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_smon_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_stue_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_stue_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_swed_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_swed_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_sthu_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_sthu_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_sfri_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_sfri_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_ssat_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_ssat_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_1').prop('checked', false);
                }

                if(hverdag_selected_val3[1] == 'x' || hverdag_selected_val3[1] == 'n' )
                {
                    $('#cb_ssun_'+data_localid+'_1').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[1] > 0)
                {
                    $('#cb_ssun_'+data_localid+'_1').prop('checked', true);
                    hverdag_selected_val2[1] = hverdag_selected_val2[1] - 1 ;
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_1').prop('checked', false);
                }

                ////////////////////// Third /////////////////////////////////////////////////
                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_smon_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_smon_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_stue_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_stue_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_swed_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_swed_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_sthu_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_sthu_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_sfri_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_sfri_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_ssat_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_ssat_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_2').prop('checked', false);
                }

                if(hverdag_selected_val3[2] == 'x' || hverdag_selected_val3[2] == 'g' )
                {
                    $('#cb_ssun_'+data_localid+'_2').prop('checked', false);
                }
                else
                if(hverdag_selected_val2[2] > 0)
                {
                    $('#cb_ssun_'+data_localid+'_2').prop('checked', true);
                    hverdag_selected_val2[2] = hverdag_selected_val2[2] - 1 ;
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_2').prop('checked', false);
                }
            }

            if(call == 1)
            {
                var hverdageBase_selected =  $('option:selected', '#hverdageBase').attr('hverdagebaseval');
                var index_counter = parseInt(hverdageBase_selected);
            }
            else
            {
                var index_counter = index_num;
            }

            if(index_counter < 5 && index_counter != 0)
            {
                index_counter = 5;
            }
             
            if(index_counter > 0)
            {
                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_smon_'+data_localid+'_0').show();
                    $('#cb_smon_'+data_localid+'_1').show();
                    $('#cb_smon_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_smon_'+data_localid+'_0').hide();
                    $('#cb_smon_'+data_localid+'_1').hide();
                    $('#cb_smon_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_stue_'+data_localid+'_0').show();
                    $('#cb_stue_'+data_localid+'_1').show();
                    $('#cb_stue_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_stue_'+data_localid+'_0').hide();
                    $('#cb_stue_'+data_localid+'_1').hide();
                    $('#cb_stue_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_swed_'+data_localid+'_0').show();
                    $('#cb_swed_'+data_localid+'_1').show();
                    $('#cb_swed_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_swed_'+data_localid+'_0').hide();
                    $('#cb_swed_'+data_localid+'_1').hide();
                    $('#cb_swed_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_sthu_'+data_localid+'_0').show();
                    $('#cb_sthu_'+data_localid+'_1').show();
                    $('#cb_sthu_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_sthu_'+data_localid+'_0').hide();
                    $('#cb_sthu_'+data_localid+'_1').hide();
                    $('#cb_sthu_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_sfri_'+data_localid+'_0').show();
                    $('#cb_sfri_'+data_localid+'_1').show();
                    $('#cb_sfri_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_sfri_'+data_localid+'_0').hide();
                    $('#cb_sfri_'+data_localid+'_1').hide();
                    $('#cb_sfri_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_ssat_'+data_localid+'_0').show();
                    $('#cb_ssat_'+data_localid+'_1').show();
                    $('#cb_ssat_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_ssat_'+data_localid+'_0').hide();
                    $('#cb_ssat_'+data_localid+'_1').hide();
                    $('#cb_ssat_'+data_localid+'_2').hide();
                }

                if(index_counter > 0)
                {
                    index_counter= index_counter-1;
                    $('#cb_ssun_'+data_localid+'_0').show();
                    $('#cb_ssun_'+data_localid+'_1').show();
                    $('#cb_ssun_'+data_localid+'_2').show();
                }
                else
                {
                    $('#cb_ssun_'+data_localid+'_0').hide();
                    $('#cb_ssun_'+data_localid+'_1').hide();
                    $('#cb_ssun_'+data_localid+'_2').hide();
                }
            }
            /////////////////// Hide Fields ////////////////////////
            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_smon_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_smon_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_smon_'+data_localid+'_2').attr('style','display:none !important');
            // }

            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_stue_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_stue_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_stue_'+data_localid+'_2').attr('style','display:none !important');
            // }

            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_swed_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_swed_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_swed_'+data_localid+'_2').attr('style','display:none !important');
            // }

            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_sthu_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_sthu_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_sthu_'+data_localid+'_2').attr('style','display:none !important');
            // }

            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_sfri_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_sfri_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_sfri_'+data_localid+'_2').attr('style','display:none !important');
            // }

            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_ssat_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_ssat_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_ssat_'+data_localid+'_2').attr('style','display:none !important');
            // }


            // if(index_num > 0)
            // {
            //     index_num = index_num - 1;
            // }
            // else
            // {
            //     $('#cb_ssun_'+data_localid+'_0').attr('style','display:none !important');
            //     $('#cb_ssun_'+data_localid+'_1').attr('style','display:none !important');
            //     $('#cb_ssun_'+data_localid+'_2').attr('style','display:none !important');
            // }
        }
        function dublicateLine(id,type,ctype)
        {
            var result = validateForm();
            if(result)
            {
                var lokalerValue = '';
                var trans_val ='';
                if(ctype == 'copy')
                {
                    type = null;
                }
                if(type != null)
                {
                    $('#btn_lokal_'+type).append('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                    $('#btn_lokal_'+type).prop('disabled', true);
                }
                else
                {
                    $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                } 
                var alreadyAdded = 0;
                var lokaletype = '';
                var lokale = '';
                var newID = makeid();
                var floorCodeVal = '';
                var rowsIds = '';
                floorCodeVal = parseInt($('#floorcode_'+$("#rowVal").val()).val())+1;
                rowsIds = $("#rowVal").attr("floor-values");
                $("#rowVal").attr("floor-values", (rowsIds + ',' + newID));            
                // console.log('Point out === '+parseInt($('#rowindex_'+$("#rowVal").val()).val()));
                // console.log(rowIndexVal);
                $("#rowVal").val(newID);

                if(ctype == 'copy')
                {
                    lokaletype = $('#lokaletype_'+id).val();
                    lokale = $('#lokalebetegnelse_'+id).val();
                }
                else
                {
                    if(type == null)
                    {
                        lokaletype = 26;
                        lokale = 'Aktivitetsrum';
                    }
                    else
                    {
                        var lokalename = '';
                        let lokalearr = []; 
                        $('#lokaletype_'+id).val(type);
                        lokaletype = $('#lokaletype_'+id).val();
                        lokalename = $( '#lokaletype_'+id+' option:selected' ).text();
                        lokalearr = lokalename.split(" (");
                        lokale = lokalearr[0];
                        $('#lokaletype_'+id).val(26);
                    }
                }
                @php
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                    
                    if(ctype == 'copy')
                    {
                        trans_val = $('#lokalebetegnelse_trans_'+id).val();
                    }
                    else
                    {
                        if(lokale=='Arkiv')
                        {
                            trans_val = 'File';
                        }
                        else if(lokale=='Bad')
                        {
                            trans_val = 'Bath';
                        }
                        else if(lokale=='Depot')
                        {
                            trans_val = 'Depot';
                        }
                        else if(lokale=='Forrum')
                        {
                            trans_val = 'Forrum';
                        }
                        else if(lokale=='Frokoststue')
                        {
                            trans_val = 'Breakfast room';
                        }
                        else if(lokale=='Gang')
                        {
                            trans_val = 'walk';
                        }
                        else if(lokale=='Garderobe')
                        {
                            trans_val = 'Wardrobe';
                        }
                        else if(lokale=='Handicaptoilet')
                        {
                            trans_val = 'Handicap toilet';
                        }
                        else if(lokale=='Kantine')
                        {
                            trans_val = 'Canteen';
                        }
                        else if(lokale=='Kontor')
                        {
                            trans_val = 'Office';
                        }
                        else if(lokale=='Kontorlandskab')
                        {
                            trans_val = 'office Landscape';
                        }
                        else if(lokale=='Køkken')
                        {
                            trans_val = 'Kitchen';
                        }
                        else if(lokale=='Møderum')
                        {
                            trans_val = 'meeting Room';
                        }
                        else if(lokale=='Omklædning')
                        {
                            trans_val = 'Changing room';
                        }
                        else if(lokale=='Personalerum')
                        {
                            trans_val = 'crew';
                        }
                        else if(lokale=='Pissoire')
                        {
                            trans_val = 'Pissoire';
                        }
                        else if(lokale=='Print/Kopi')
                        {
                            trans_val = 'Print / Copy';
                        }
                        else if(lokale=='Reception')
                        {
                            trans_val = 'Reception';
                        }
                        else if(lokale=='Tekøkken')
                        {
                            trans_val = 'Kitchenette';
                        }
                        else if(lokale=='Toiletområde')
                        {
                            trans_val = 'Toilet Area';
                        }
                        else if(lokale=='Trappe')
                        {
                            trans_val = 'Stairs';
                        }
                        else if(lokale=='Vindfang')
                        {
                            trans_val = 'Porches';
                        }
                        else if(lokale=='WC')
                        {
                            trans_val = 'WC';
                        }
                        else if(lokale=='Aktivitetsrum')
                        {
                            trans_val = 'Activity room';
                        }
                        else
                        {
                            trans_val = '';
                        }
                    }
                @php
                }
                @endphp
                if(ctype == 'copy')
                {
                    var kvm = $('.kvm_'+id).val();
                    kvm = kvm.replace('.', '').replace(',', '.');
                }
                else
                {
                    var kvm = '0.00';
                }
                var txtProgramCode_selected = '';
                var txtProgramCode_selected2 = '';
                txtProgramCode_selected = $('#txtProgramCode_'+lokaletype).val();

                if(txtProgramCode_selected != '' && txtProgramCode_selected != "undefined" && txtProgramCode_selected != null)
                {
                    if(ctype == 'copy')
                    {
                        txtProgramCode_selected = $('#hverdag_'+id).val();
                        txtProgramCode_selected2 = txtProgramCode_selected;
                    }
                    else
                    {
                        if(txtProgramCode_selected == 176)
                        {
                            var hverdageBase_main_val = '';
                            hverdageBase_main_val =  $('#hverdageBase').val();
                            if(hverdageBase_main_val == '1')
                            {
                                txtProgramCode_selected2 = '1';
                            }
                            else if(hverdageBase_main_val == '6')
                            {
                                txtProgramCode_selected2 = '5';
                            }
                            else if(hverdageBase_main_val == '15')
                            {
                                txtProgramCode_selected2 = '13';
                            }
                            else if(hverdageBase_main_val == '29')
                            {
                                txtProgramCode_selected2 = '26';
                            }
                            else if(hverdageBase_main_val == '49')
                            {
                                txtProgramCode_selected2 = '45';
                            }
                            else if(hverdageBase_main_val == '76')
                            {
                                txtProgramCode_selected2 = '71';
                            }
                            else if(hverdageBase_main_val == '111')
                            {
                                txtProgramCode_selected2 = '105';
                            }
                            else
                            {
                                txtProgramCode_selected2 = '45';
                            }
                            // console.log('QQQQWWWWW ==== '+txtProgramCode_selected2);
                            
                        }
                        else
                        {
                            txtProgramCode_selected2 = txtProgramCode_selected;
                        }
                    }
                }
                else
                {
                    txtProgramCode_selected = $('.hverdag_'+id).val();
                    txtProgramCode_selected2 = txtProgramCode_selected;
                }

                @php
                if($fetchCompany->member_ship == 'pro')
                {
                @endphp
                    if(ctype == 'copy')
                    {
                        // console.log('Copy Copy Copy');
                        
                        lokalerValue = $(".procent_"+id).val();
                    }
                    else 
                    {
                        if(type == null)
                        {
                            // var lokalerValue = '';
                            lokalerValue = $('#txtLokalerValue_'+lokaletype).val();
                            if(lokalerValue == undefined)
                                lokalerValue = '100';
                            else
                                lokalerValue = lokalerValue;
                        }
                        else
                        {
                            var lokalerValue = '';
                            lokalerValue = $('#txtLokalerValue_'+type).val();
                            if(lokalerValue == undefined)
                                lokalerValue = '100';
                            else
                                lokalerValue = lokalerValue;
                        }
                    }
                    
                @php
                }
                @endphp
                if(id == 'lokaltid')
                {
                    var passFloorTypeVal = '';
                }
                else
                {
                    var passFloorTypeVal =  $('#floortype_'+id).val();
                }

                if(ctype == 'copy')
                {
                    // console.log('Copy Copy Copy');
                    floorCodeVal = $('#floorcode_'+id).val();
                }
                else 
                {

                    floorCodeVal = updateCopyFloorTypesVal(id, newID);
                    if(eval(floorCodeVal) < 10)
                    {
                        floorCodeVal = '00'+floorCodeVal; 
                    } 
                    else if(eval(floorCodeVal) < 100)
                    {
                        floorCodeVal = '0'+floorCodeVal;
                    }
                    else
                    {
                        floorCodeVal = floorCodeVal;
                    }
                }

                if(ctype == 'copy')
                {
                    var bemaerkning = $('#bemaerkning_'+id).val();
                    var bemaerkning_trans = $('#bemaerkning_trans_'+id).val();
                }
                else
                {
                    var bemaerkning = '';
                    var bemaerkning_trans = '';
                }


                if(ctype == 'copy')
                {
                    var sideskift_val = 0;
                    var isSideskift = 'N';
                    if($('#sideskift_'+id).prop("checked") == true)
                    {
                        sideskift_val = 1;
                        isSideskift = 'Y';
                    }
                    else if($('#sideskift_'+id).prop("checked") == false)
                    {
                        sideskift_val = 0;
                        isSideskift = 'N';
                    }

                }
                else
                {
                    var no_of_rows = eval($('#no_of_rows').val());
                    no_of_rows++;
                    var sideskift_val = 0;

                    if(no_of_rows == 12)
                    {
                        $('#sideskift_'+newID).prop('checked', true);
                        sideskift_val = 1;
                        no_of_rows = 0;
                        var isSideskift = 'Y';
                    }
                    else
                    {
                        $('#sideskift_'+newID).prop('checked', false);
                        sideskift_val = 0;
                        var isSideskift = 'N';
                    }
                    $('#no_of_rows').val(no_of_rows);
                }

                var tilbudId = '';
                var tilbudType = '';
                tilbudId = $('#tilbudId').val();
                tilbudType = $('#tilbudType').val();
                lokalerValue = lokalerValue.replace('.', '').replace(',', '.');
                
                var lokalerTypeArr = [];
                var lokalerTypeArr2 = [];
                lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
                lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    
                var dataArray = {};
                dataArray['kundeid'] = $('#kunde_select').val();
                dataArray['titel'] = $('#txttitel').val();
                dataArray['opretcommentNote'] = $('#opretcommentNote').val();

                dataArray['status'] = $('select[name="status"]').val();
                dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
                dataArray['ren_hverdag'] = $('#hverdageBase').val();
                dataArray['dato'] = $('input[name="dato"]').val();
                dataArray['timeloen'] = $('input[name="timeloen"]').val();
                dataArray['materiale'] = $('input[name="materiale"]').val();
                dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
                dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
                dataArray['aften'] = $('input[name="aften"]').val();
                dataArray['nat'] = $('input[name="nat"]').val();
                dataArray['weekend'] = $('input[name="weekend"]').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
                dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
                dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
                dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
                dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
                dataArray['extraRent'] = $('input[name="extraRent"]').val();
                dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
                dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
                dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
                dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
                dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
                dataArray['extraTime'] = $('input[name="extraTime"]').val();
                dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
                dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
                dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
                dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
                dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
                dataArray['timeBonusAften'] = $('#timeBonusAften').val();
                dataArray['timeBonusNat'] = $('#timeBonusNat').val();
                dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
                dataArray['calculatedprice'] = $('#calculatedprice').val();
                dataArray['skabelon'] = $('select[name="skabelon"]').val();
                dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
                dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
                dataArray['old_template_selected'] = $('#old_template_selected').val();
                dataArray['new_template_selected'] = $('#new_template_selected').val();
                dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();

                dataArray['priceNormal'] = $('#priceNormal').val();
                dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
                dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
                dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
                dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
                dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
                dataArray['priceGulv'] = $('#priceGulv').val();
                dataArray['submit'] = $('input[name="submit"]').val();
                dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
                dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
                dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
                dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
                dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
                dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
                dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
                dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
                dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
                dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
                dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
                dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
                dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
                dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
                dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
                dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
                dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
                dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
                dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
                dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
                dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
                dataArray['block'] = $('input[name="block"]:checked').val();
                if(dataArray['block'] == '1')
                {
                    dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
                    dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
                    dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
                    dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
                }
                else
                {
                    dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
                    dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
                    dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
                    dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
                }
                let indexreguleringPercentageArray = [];
                let indexreguleringTotalArray = [];
                let indexreguleringYearArray = [];
                indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
                indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();
                            
                dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
                dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
                dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

                dataArray['firma'] = $('input[name="firma"]').val();
                dataArray['cvr'] = $('input[name="cvr"]').val();
                dataArray['adresse'] = $('input[name="adresse"]').val();
                dataArray['postnummer'] = $('input[name="postnummer"]').val();
                dataArray['by'] = $('input[name="by"]').val();
                dataArray['telefon'] = $('input[name="telefon"]').val();
                dataArray['email'] = $('input[name="email"]').val();
                dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();

                dataArray['txtLokalerValue'] = lokalerTypeArr;
                dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

                if ($('#need_lokalekode_val').prop('checked')==true)
                { 
                    dataArray['need_lokalekode_val'] = 1;
                }
                else
                {
                    dataArray['need_lokalekode_val'] = 0;
                }
                json = JSON.stringify(dataArray);

                var obj = {
                type: "POST",
                url: "{{URL::to('/')}}/tilbud/savelokalerlinetemp",
                objData: {
                            _token : "{{ csrf_token() }}",
                            tilbud_id: tilbudId,
                            row_key: newID,
                            lokalebetegnelse: lokale,
                            lokalebetegnelse_trans: trans_val,
                            lokaletype: lokaletype,
                            kvm: kvm,
                            hverdag: txtProgramCode_selected2,
                            procent: lokalerValue,
                            floortype: passFloorTypeVal,
                            floorcode: floorCodeVal,
                            bemaerkning: bemaerkning,
                            bemaerkning_trans: bemaerkning_trans,
                            sideskift: sideskift_val,
                            sideskift_val: sideskift_val,
                            isSideskift: isSideskift,
                            data: dataArray
                            // data: dataArray
                        },
                callback: function(data, textStatus, xhr){

                        // const myArray = data.split("__");
                        // console.log(data['td_id']);
                        if(data['result'] == 'Y')
                        {
                            var $tr = $("#row_"+id);
                            var $clone = $tr.clone();
                            var $clone = $tr.clone().attr('id', 'row_' + data['row_key']).attr('data-id', data['td_id']).attr('data-key', data['row_key']);
                            $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +data['row_key']+']').attr('id', 'lokalebetegnelse_' +data['row_key']).attr('data-old', data['lokalebetegnelse']).val(data['lokalebetegnelse']);
                            $clone.find('.tilbud_msg3').attr('id', 'tilbud_msg3_' +data['row_key']);
                            @php
                            if($fetchCompany->c_modul_translate == 1)
                            {
                            @endphp
                                $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng['+data['row_key']+']').attr('id', 'lokalebetegnelse_eng_' +data['row_key']).html(data['lokalebetegnelse_trans']);
                                $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans['+data['row_key']+']').attr('id', 'lokalebetegnelse_trans_' +data['row_key']).val(data['lokalebetegnelse_trans']);
                            @php 
                            }
                            @endphp
                            if(type == null)
                            {
                                $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+data['row_key']+"', 1, 1, 1);").attr('data-localid', data['row_key']).attr('name', 'lokaletype[' +data['row_key']+']').attr('id', 'lokaletype_' +data['row_key']).removeClass("lokaletype_"+id).addClass("lokaletype_"+data['row_key']).val($tr.find('.lokaletype').val());
                                var lokaletypeSelected = $tr.find('.lokaletype').val();
                            }
                            else
                            {
                                $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+data['row_key']+"', 1, 1, 1);").attr('data-localid', data['row_key']).attr('name', 'lokaletype[' +data['row_key']+']').attr('id', 'lokaletype_' +data['row_key']).removeClass("lokaletype_"+id).addClass("lokaletype_"+data['row_key']).val(type);
                                var lokaletypeSelected = type; 
                            }
                            $clone.find('.kvm').attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1);").attr('data-localid', data['row_key']).attr('name', 'kvm['+data['row_key']+']').removeClass("kvm_"+id).addClass("kvm_"+data['row_key']).val(data['kvm'].replace(".", ","));
                            $clone.find('.rowindex').attr('name', 'rowindex['+data['row_key']+']').attr('id', 'rowindex_' +data['row_key']).val(data['row_index']);
                            var dynamictxtProgramCode_selected = $('#txtProgramCode_'+lokaletypeSelected).val();
                            var dynamictxtProgramCode_selected2 = '';
                            if(dynamictxtProgramCode_selected != '' && dynamictxtProgramCode_selected != "undefined" && dynamictxtProgramCode_selected != null)
                            {

                                if(ctype == 'copy')
                                {
                                    dynamictxtProgramCode_selected = $tr.find('.hverdag').val();
                                }
                                else
                                {
                                    if(dynamictxtProgramCode_selected == 176)
                                    {
                                        if(hverdageBase_main_val == '1')
                                        {
                                            dynamictxtProgramCode_selected = '1';
                                        }
                                        else if(hverdageBase_main_val == '6')
                                        {
                                            dynamictxtProgramCode_selected = '5';
                                        }
                                        else if(hverdageBase_main_val == '15')
                                        {
                                            dynamictxtProgramCode_selected = '13';
                                        }
                                        else if(hverdageBase_main_val == '29')
                                        {
                                            dynamictxtProgramCode_selected = '26';
                                        }
                                        else if(hverdageBase_main_val == '49')
                                        {
                                            dynamictxtProgramCode_selected = '45';
                                        }
                                        else if(hverdageBase_main_val == '76')
                                        {
                                            dynamictxtProgramCode_selected = '71';
                                        }
                                        else if(hverdageBase_main_val == '111')
                                        {
                                            dynamictxtProgramCode_selected = '105';
                                        }
                                        else
                                        {
                                            dynamictxtProgramCode_selected = '45';
                                        }    
                                    }
                                    
                                }

                                $clone.find('.hverdag')
                                        .attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1, 1);")
                                        .attr('data-localid', data['row_key'])
                                        .attr('name', 'hverdag['+data['row_key']+']')
                                        .attr('id', "hverdag_"+data['row_key'])
                                        .removeClass("hverdag_"+id)
                                        .addClass("hverdag_"+data['row_key'])
                                        .val(dynamictxtProgramCode_selected); //$tr.find('.hverdag').val()
                                        // $tr.find('.hverdag').val()
                                        dynamictxtProgramCode_selected2 = dynamictxtProgramCode_selected;

                            }
                            else
                            {

                                $clone.find('.hverdag')
                                        .attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1, 1);")
                                        .attr('data-localid', data['row_key'])
                                        .attr('name', 'hverdag['+data['row_key']+']')
                                        .attr('id', "hverdag_"+data['row_key'])
                                        .removeClass("hverdag_"+id)
                                        .addClass("hverdag_"+data['row_key'])
                                        .val($tr.find('.hverdag').val()); 
                                        //$tr.find('.hverdag').val()
                                        dynamictxtProgramCode_selected2 = $tr.find('.hverdag').val();

                            }
                            @php
                            if($fetchCompany->member_ship == 'pro')
                            {
                            @endphp
                                if(ctype == 'copy')
                                {
                                    // console.log('Copy Copy Copy');
                                    lokalerValue = $(".procent_"+id).val();
                                    $clone.find('.procent').attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1);").attr('data-localid', data['row_key']).attr('name', 'procent['+data['row_key']+']').removeClass("procent_"+id).addClass("procent_"+data['row_key']).val(lokalerValue);
                                }
                                else 
                                {
                                    if(type == null)
                                    {
                                        var lokalerValue = $('#txtLokalerValue_'+$tr.find('.lokaletype').val()).val();
                                        if(lokalerValue == undefined)
                                            lokalerValue = '100';
                                        else
                                            lokalerValue = lokalerValue;
                                        
                                    }
                                    else
                                    {
                                        var lokalerValue = $('#txtLokalerValue_'+type).val();
                                        if(lokalerValue == undefined)
                                            lokalerValue = '100';
                                        else
                                            lokalerValue = lokalerValue;
                                    }
                                    $clone.find('.procent').attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1);").attr('data-localid', data['row_key']).attr('name', 'procent['+data['row_key']+']').removeClass("procent_"+id).addClass("procent_"+data['row_key']).val(lokalerValue);
                                }
                            @php
                            }
                            else
                            {
                            @endphp
                                $clone.find('.procent').attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1);").attr('data-localid', data['row_key']).attr('name', 'procent['+data['row_key']+']').removeClass("procent_"+id).addClass("procent_"+data['row_key']);
                            @php
                            }
                            @endphp

                            if(id == 'lokaltid')
                            {
                                var passFloorTypeVal = '';
                            }
                            else
                            {
                                var passFloorTypeVal =  $('#floortype_'+id).val();
                            }

                            $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur', "updateFloorTypes('"+data['row_key']+"');").attr('name', 'floortype['+data['row_key']+']').attr('data-localid', data['row_key']).attr('id', 'floortype_' +data['row_key']).removeClass("floortype_"+id).addClass("floortype_"+data['row_key']).val(passFloorTypeVal);
                            $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+data['row_key']+"');").attr('name', 'floorcode[' +data['row_key']+']').attr('data-localid', data['row_key']).attr('id', 'floorcode_' +data['row_key']).removeClass("floorcode_"+id).addClass("floorcode_"+data['row_key']).val(data['floorcode']);
                    
                            $clone.find('.bemaerkning').attr('name', 'bemaerkning['+data['row_key']+']').attr('id', 'bemaerkning_' +data['row_key']);

                            @php
                            if($fetchCompany->c_modul_translate == 1)
                            {
                            @endphp
                                $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng['+data['row_key']+']').attr('id', 'bemaerkning_eng_' +data['row_key']);
                                $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans['+data['row_key']+']').attr('id', 'bemaerkning_trans_' +data['row_key']);
                            @php
                            }
                            @endphp

                            $clone.find('.deleteLine').attr('data-localid', data['row_key']).attr('onclick',"deleteLine('"+data['row_key']+"');");
                            $clone.find('.dublicateLine').attr('data-localid', data['row_key']).attr('onclick',"dublicateLine('"+data['row_key']+"', '', 'copy');");
                            $clone.find('.timesum').attr('id', 'tid_'+data['row_key']);
                            $clone.find('.moneysum').attr('id', 'ydelse_'+data['row_key']);
                            
                            $clone.find('.sideskift').attr('name', 'sideskift['+data['row_key']+']').attr('id', 'sideskift_'+data['row_key']).attr('onclick', 'allow_sideskift("'+data['row_key']+'")');
                            $clone.find('.sideskift_val').attr('name', 'sideskift_val['+data['row_key']+']').attr('id', 'sideskift_val_'+data['row_key']);
                            
                            $clone.find('.tilbud-msg label').attr('id', 'tilbud_msg_' +data['row_key']+'');
                            
                            if(data['sideskift'] == 0)
                            {
                                $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +data['row_key']+'').css("display", "none");
                            }
                            else
                            {
                                $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +data['row_key']+'');
                            }

                            @php
                            if($fetchCompany->member_ship == 'pro')
                            {
                            @endphp 
                                // console.log('AAAAAAAAAAAAAAAAAAAAA');
                                $clone.find('.tilbud-msg2 label').attr('id', 'tilbud_msg2_'+data['row_key']);
                                $clone.find('.smallSvgDiv').attr('id', 'smallSvgDiv_'+data['row_key']).attr('data-localid', data['row_key']);
                                $clone.find('.hiddenSmallSvgfield').attr('id', 'hiddenSmallSvgfield_'+data['row_key']);
                                $clone.find('.smallCheckBox').attr('id', 'smallCheckBox_'+data['row_key']).attr('data-localid', data['row_key']);
                                $clone.find('.div_uge_dage').attr('id', 'div_uge_dage_'+data['row_key']);
                                $("#row_lokaltid").before($clone);

                                $('.cb_input').each(function(){
                                                                let changeId = '';
                                                                let changeName = '';
                                                                changeId= $(this).attr('id');
                                                                let changedId = changeId.replace("lokaltid", data['row_key']);
                                                                $(this).prop('id', changedId);                
                                                            });
                                                            fieldsUgeDage(data['row_key'], 'div_uge_dage_'+data['row_key']);
                                                            // console.log('selectedUgeORDageselectedUgeORDage');
                                                            selectedUgeORDage(data['row_key'], 1);
                            
                            @php 
                            }
                            else
                            {
                            @endphp
                                $("#row_lokaltid").before($clone);
                            @php
                            }
                            @endphp

                            if(data['sideskift'] == 0)
                            {
                                $('#sideskift_'+data['row_key']).prop('checked', false);
                            }
                            else
                            {
                                $('#sideskift_'+data['row_key']).prop('checked', true);
                            }
                            if(type != null)
                            {
                                $('#btn_lokal_'+type+' img').remove();
                                $('#btn_lokal_'+type).prop('disabled', false);
                            }
                            else
                            {
                                $('#tilbud_msg_'+id).remove();
                            }

                            $('#tilbud_msg_'+data['row_key']).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                            $('#tilbud_msg3_'+data['row_key']).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                            setTimeout(function(){ $('#tilbud_msg_'+data['row_key']).html(''); }, 15000);
                            setTimeout(function(){ $('#tilbud_msg3_'+data['row_key']).html(''); }, 15000); 
                            
                            loadPrices();
                            update_sum();
                            update_livechange();
                            // $("#row_lokaltid").before($clone);

                        }
                        
                    

                },
                callbackerror: function(data, textStatus, xhr){
                            $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                            setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);      
                }
            }
            
               
                myajaxes.push(obj); 
                if($("#DoAjaxInProcess").val() == 0)
                {
                    do_ajax();     
                }
           
            }
        }
        function modifiedTilbudLokler(id, call=0, type='', updateline=0, call2=0, calculateTimeYdelse=0, focusout=0)
        {
            var tilbudId = '';
            var tilbudType = '';
            var lokale = '';
            var trans_val = '';
            var lokaletype = '';
            var kvm = '';
            var rowIndex = '';
            var txtProgramCode_selected2 = '';
            var lokalerValue = '';
            var passFloorTypeVal = '';
            var floorCodeVal = '';
            var bemaerkning = '';
            var bemaerkning_trans = '';
            var sideskift_val = '';
            var isSideskift = '';
            let dataArray = [];
            var lokalerId = '';
            
            lokalerId = $('#row_'+id).attr('data-id');
            tilbudId = $('#tilbudId').val();
            tilbudType = $('#tilbudType').val();
            lokale = $('#lokalebetegnelse_'+id).val();
            trans_val = $('#lokalebetegnelse_trans_'+id).val();
            lokaletype = $('#lokaletype_'+id).val();
            kvm = $('.kvm_'+id).val().replace('.', '').replace(',', '.');
            rowIndex = $('#rowindex_'+id).val();
            
            if(call2 == 1)
            {
                txtProgramCode_selected2 = $('.hverdag_'+id).val();
            }
            else
            {
                var hverdageBase_main_val = '';
                hverdageBase_main_val =  $('#hverdageBase').val();
                var dynamictxtProgramCode_selected = $('#txtProgramCode_'+lokaletype).val();
                if(dynamictxtProgramCode_selected != '' && dynamictxtProgramCode_selected != "undefined" && dynamictxtProgramCode_selected != null)
                {
                    if(dynamictxtProgramCode_selected == 176)
                    {
                        if(hverdageBase_main_val == '1')
                        {
                            txtProgramCode_selected2 = '1';
                        }
                        else if(hverdageBase_main_val == '6')
                        {
                            txtProgramCode_selected2 = '5';
                        }
                        else if(hverdageBase_main_val == '15')
                        {
                            txtProgramCode_selected2 = '13';
                        }
                        else if(hverdageBase_main_val == '29')
                        {
                            txtProgramCode_selected2 = '26';
                        }
                        else if(hverdageBase_main_val == '49')
                        {
                            txtProgramCode_selected2 = '45';
                        }
                        else if(hverdageBase_main_val == '76')
                        {
                            txtProgramCode_selected2 = '71';
                        }
                        else if(hverdageBase_main_val == '111')
                        {
                            txtProgramCode_selected2 = '105';
                        }
                        else
                        {
                            txtProgramCode_selected2 = '45';
                        }    
                    }
                    else
                    {
                        txtProgramCode_selected2 = dynamictxtProgramCode_selected
                    }
                    // $('.hverdag_'+id).val(txtProgramCode_selected2);
                    // selectedUgeORDage(id, 1);
                }
                else
                {
                    if(hverdageBase_main_val == '1')
                    {
                        txtProgramCode_selected2 = '1';
                    }
                    else if(hverdageBase_main_val == '6')
                    {
                        txtProgramCode_selected2 = '3';
                    }
                    else if(hverdageBase_main_val == '15')
                    {
                        txtProgramCode_selected2 = '8';
                    }
                    else if(hverdageBase_main_val == '29')
                    {
                        txtProgramCode_selected2 = '17';
                    }
                    else if(hverdageBase_main_val == '49')
                    {
                        txtProgramCode_selected2 = '31';
                    }
                    else if(hverdageBase_main_val == '76')
                    {
                        txtProgramCode_selected2 = '51';
                    }
                    else if(hverdageBase_main_val == '111')
                    {
                        txtProgramCode_selected2 = '78';
                    }
                    else
                    {
                        txtProgramCode_selected2 = '31';
                    }
                    // txtProgramCode_selected2 = $('.hverdag_'+id).val();
                }
            }
            lokalerValue = $('.procent_'+id).val().replace('.', '').replace(',', '.');
            passFloorTypeVal = $('#floortype_'+id).val();
            floorCodeVal = $('#floorcode_'+id).val();
            bemaerkning = $('#bemaerkning_'+id).val();
            bemaerkning_trans = $('#bemaerkning_trans_'+id).val();
            sideskift_val = $('#sideskift_val_'+id).val();
            if($('#sideskift_'+id).prop("checked") == true)
            {
                var sideskift = 1;
                sideskift_val = 1;
                var isSideskift = 'Y';
            }
            else if($('#sideskift_'+id).prop("checked") == false)
            {
                var sideskift = 0;
                sideskift_val = 0;
                var isSideskift = 'N';
            }

            if(call2 == 1)
            {
                var obj = {
                            type: "POST",
                            url: "{{URL::to('/')}}/tilbud/updatelokalerlinetemp",
                            objData: {
                                        _token : "{{ csrf_token() }}",
                                        lokalerId: lokalerId,
                                        tilbud_id: tilbudId,
                                        row_key: id,
                                        lokalebetegnelse: lokale,
                                        lokalebetegnelse_trans: trans_val,
                                        lokaletype: lokaletype,
                                        kvm: kvm,
                                        rowIndex: rowIndex,
                                        hverdag: txtProgramCode_selected2,
                                        procent: lokalerValue,
                                        floortype: passFloorTypeVal,
                                        floorcode: floorCodeVal,
                                        bemaerkning: bemaerkning,
                                        bemaerkning_trans: bemaerkning_trans,
                                        sideskift: sideskift,
                                        sideskift_val: sideskift_val,
                                        isSideskift: isSideskift,
                                        lokalerDays: null,
                                        data: dataArray
                            },
                            callback: function(data, textStatus, xhr){
                                if(data['result'] == 'Y')
                                {
                                    $('.hverdag_'+data['row_key']).val(data['hverdag']);
                                    @if($fetchCompany->member_ship == 'pro')
                                        selectedUgeORDage(data['row_key'], 1);
                                    @endif
                                    $('#tilbud_msg_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                                    $('#tilbud_msg3_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);
                                    if(calculateTimeYdelse == 1)
                                    {
                                        update_lineTimeYdelse(id); 
                                        loadPrices(); // added by tgh on 11nov22
                                        update_sum(); // added by tgh on 11nov22
                                        update_livechange(); // added by tgh on 11nov22  
                                        // $('#calculatedprice').trigger('change');
                                        calculateIndexregulering();
                                    }  
                                }
                                else
                                {
                                    update_sum(); // added by tgh on 11nov22
                                    update_livechange(); // added by tgh on 11nov2
                                    // $('#calculatedprice').trigger('change');
                                    calculateIndexregulering();
                                    if(focusout == 1)
                                    {

                                    }
                                    else
                                    {
                                        // $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                        // $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                        // setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                        // setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                                    }
                                }
                            },
                            callbackerror: function(data, textStatus, xhr){
                                    $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                    $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                            }

                        }
                myajaxes.push(obj); 
                if($("#DoAjaxInProcess").val() == 0)
                {
                    do_ajax();     
                }
            }
            else
            {
                var obj = {
                            type: "POST",
                            url: "{{URL::to('/')}}/tilbud/updatelokalerlinetemp",
                            objData: {
                                        _token : "{{ csrf_token() }}",
                                        lokalerId: lokalerId,
                                        tilbud_id: tilbudId,
                                        row_key: id,
                                        lokalebetegnelse: lokale,
                                        lokalebetegnelse_trans: trans_val,
                                        lokaletype: lokaletype,
                                        kvm: kvm,
                                        rowIndex: rowIndex,
                                        hverdag: txtProgramCode_selected2,
                                        procent: lokalerValue,
                                        floortype: passFloorTypeVal,
                                        floorcode: floorCodeVal,
                                        bemaerkning: bemaerkning,
                                        bemaerkning_trans: bemaerkning_trans,
                                        sideskift: sideskift,
                                        sideskift_val: sideskift_val,
                                        isSideskift: isSideskift,
                                        data: dataArray
                            },
                            callback: function(data, textStatus, xhr){
                                if(data['result'] == 'Y')
                                {
                                    $('.hverdag_'+data['row_key']).val(data['hverdag']);
                                    @if($fetchCompany->member_ship == 'pro')
                                        selectedUgeORDage(data['row_key'], 1);
                                    @endif
                                    $('#tilbud_msg_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                                    $('#tilbud_msg3_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);
                                    if(calculateTimeYdelse == 1)
                                    {
                                        update_lineTimeYdelse(id);
                                        loadPrices(); // added by tgh on 11nov22
                                        update_sum(); // added by tgh on 11nov22
                                        update_livechange(); // added by tgh on 11nov22 
                                        // $('#calculatedprice').trigger('change');
                                        calculateIndexregulering();  
                                    }  
                                }
                                else
                                {
                                    update_sum(); // added by tgh on 11nov22
                                    update_livechange(); // added by tgh on 11nov2
                                    // $('#calculatedprice').trigger('change');
                                    calculateIndexregulering();
                                    if(focusout == 1)
                                    {

                                    }
                                    else
                                    {
                                        // $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                        // $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                        // setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                        // setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                                    }
                                }
                            },
                            callbackerror: function(data, textStatus, xhr){
                                    $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                    $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                            }

                        }
                myajaxes.push(obj); 
                if($("#DoAjaxInProcess").val() == 0)
                {
                    do_ajax();     
                }
            }
        }
        function dublicateLine_off(id,type,ctype)
        {
            var result = validateForm();
            if(result)
            {
                if(ctype == 'copy')
                {
                    type = null;
                }
                var alreadyAdded = 0;
                var newID = makeid();
                var $tr    = $("#row_"+id);
                var $clone = $tr.clone();
                var $clone = $tr.clone().attr('id', 'row_' + newID).attr('data-id', 0).attr('data-key', newID);
                var floorTypeVal = $('#floortype_'+$("#rowVal").val()).val();
                var rowsIds = $("#rowVal").attr("floor-values");
                // var rowsIndexIds = $("#rowVal").attr("rowindex-values");
                $("#rowVal").attr("floor-values", (rowsIds + ',' + newID));
                // $("#rowVal").attr("rowindex-values", (rowsIndexIds + ',' + newID));
                var floorCodeVal = parseInt($('#floorcode_'+$("#rowVal").val()).val())+1;
                if(isNaN(parseInt($('#rowindex_'+$("#rowVal").val()).val())))
                {
                    var rowIndexVal = 1;    
                }
                else
                {
                    var rowIndexVal = parseInt($('#rowindex_'+$("#rowVal").val()).val()) + 1;           
                }
                
                
                // console.log('Point out === '+parseInt($('#rowindex_'+$("#rowVal").val()).val()));
                // console.log(rowIndexVal);
                $("#rowVal").val(newID);
                $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']');
                $clone.find('.tilbud_msg3').attr('id', 'tilbud_msg3_'+newID);
                @php
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                    $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng[' +  newID+']').attr('id', 'lokalebetegnelse_eng_' +  newID);
                    $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans[' +  newID+']');
                @php
                }
                @endphp
                if(type == null)
                {
                    $clone.find('.lokaletype')
                    .attr('onchange',"update_lineTime('"+newID+"', 1, 1, 1);")
                    .attr('data-localid', newID)
                    .attr('name', 'lokaletype[' +  newID+']')
                    .attr('id', 'lokaletype_' +  newID)
                    .removeClass("lokaletype_"+id)
                    .addClass("lokaletype_"+newID)
                    .val($tr.find('.lokaletype').val());
                    var lokaletypeSelected = $tr.find('.lokaletype').val();
                }
                else
                {
                    $clone.find('.lokaletype')
                    .attr('onchange',"update_lineTime('"+newID+"', 1, 1, 1);")
                    .attr('data-localid', newID)
                    .attr('name', 'lokaletype[' +  newID+']')
                    .attr('id', 'lokaletype_' +  newID)
                    .removeClass("lokaletype_"+id)
                    .addClass("lokaletype_"+newID)
                    .val(type);     
                    var lokaletypeSelected = type;
                }
                $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID);
                var txtProgramCode_selected = $('#txtProgramCode_'+lokaletypeSelected).val();
                
                if(txtProgramCode_selected != '' && txtProgramCode_selected != "undefined" && txtProgramCode_selected != null)
                {
                    if(ctype == 'copy')
                    {
                        txtProgramCode_selected = $tr.find('.hverdag').val();
                    }
                    $clone.find('.hverdag')
                    .attr('onchange',"update_lineTime('"+newID+"', 0, 1, 1);")
                    .attr('data-localid', newID)
                    .attr('name', 'hverdag[' +  newID+']')
                    .attr('id', "hverdag_"+newID)
                    .removeClass("hverdag_"+id)
                    .addClass("hverdag_"+newID)
                    .val(txtProgramCode_selected); //$tr.find('.hverdag').val()
                    // $tr.find('.hverdag').val()
                    txtProgramCode_selected2 = txtProgramCode_selected;
                }
                else
                {
                    $clone.find('.hverdag')
                    .attr('onchange',"update_lineTime('"+newID+"', 0, 1, 1);")
                    .attr('data-localid', newID)
                    .attr('name', 'hverdag[' +  newID+']')
                    .attr('id', "hverdag_"+newID)
                    .removeClass("hverdag_"+id)
                    .addClass("hverdag_"+newID)
                    .val($tr.find('.hverdag').val()); 
                    //$tr.find('.hverdag').val()
                    txtProgramCode_selected2 = $tr.find('.hverdag').val();
                }
                // console.log(txtProgramCode_selected2);
                
                $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID);
                @php
                if($fetchCompany->member_ship == 'pro')
                {
                @endphp
                    if(type == null)
                    {
                        var lokalerValue = $('#txtLokalerValue_'+$tr.find('.lokaletype').val()).val();
                        if(lokalerValue == undefined)
                            lokalerValue = '100';
                        else
                            lokalerValue = lokalerValue;
                    }
                    else
                    {
                        var lokalerValue = $('#txtLokalerValue_'+type).val();
                        if(lokalerValue == undefined)
                            lokalerValue = '100';
                        else
                            lokalerValue = lokalerValue;
                        $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').val(lokalerValue);
                    }
                @php
                }
                @endphp
                if(id == 'lokaltid')
                {
                    var passFloorTypeVal = '';
                }
                else
                {
                    var passFloorTypeVal =  $('#floortype_'+id).val();
                }
                $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur', "updateFloorTypes('"+newID+"');").attr('name', 'floortype[' +  newID+']').attr('data-localid', newID).attr('id', 'floortype_' +  newID).removeClass("floortype_"+id).addClass("floortype_"+newID).val(passFloorTypeVal);
                
                if(eval(floorCodeVal) < 10)
                {
                    floorCodeVal = '00'+floorCodeVal; 
                } 
                else if(eval(floorCodeVal) < 100)
                {
                    floorCodeVal = '0'+floorCodeVal;
                }
                else
                {
                    floorCodeVal = floorCodeVal;
                }

                $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('name', 'floorcode[' +  newID+']').attr('data-localid', newID).attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(floorCodeVal);
                $clone.find('.rowindex').attr('name', 'rowindex[' +  newID+']').attr('data-localid', newID).attr('id', 'rowindex_' +  newID).removeClass("rowindex_"+id).addClass("rowindex_"+newID).val(rowIndexVal);
                $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID);
                @php
                // if($fetchCompany->c_modul_translate == 1)
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                    $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng[' +  newID+']').attr('id', 'bemaerkning_eng_' +  newID);
                    $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans[' +  newID+']').attr('id', 'bemaerkning_trans_' +  newID);
                @php
                }
                @endphp
                $clone.find('.deleteLine').attr('data-localid', newID).attr('onclick',"deleteLine('"+newID+"');");
                
                $clone.find('.dublicateLine').attr('data-localid', newID).attr('onclick',"dublicateLine('"+newID+"', '', 'copy');");
                
                $clone.find('.timesum').attr('id', 'tid_'+newID);
                
                $clone.find('.moneysum').attr('id', 'ydelse_'+newID);
                if($clone.find('.lokalebetegnelse').val()=='')
                {
                    $clone.find('.lokalebetegnelse').val('Aktivitetsrum');
                }
                $clone.find('.lokalebetegnelse').attr('id', 'lokalebetegnelse_'+newID);
                @php
                // if($fetchCompany->c_modul_translate == 1)
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                    $clone.find('.lokalebetegnelse_eng').attr('id', 'lokalebetegnelse_eng_'+newID);
                    $clone.find('.lokalebetegnelse_trans').attr('id', 'lokalebetegnelse_trans_'+newID);
                @php
                }
                @endphp
                var no_of_rows = eval($('#no_of_rows').val());
                no_of_rows++;
                if(no_of_rows == 12)
                {
                    $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", true);
                    $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(1);
                    $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'');
                    no_of_rows = 0;
                }
                else
                {
                    $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", false);
                    $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(0);
                    $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'').css("display", "none");
                }
                $('#no_of_rows').val(no_of_rows);

                
            $clone.find('.tilbud-msg2 label').attr('id', 'tilbud_msg2_' +  newID+'');
            $clone.find('.tilbud-msg label').attr('id', 'tilbud_msg_' +  newID+'');
            $clone.find('.smallSvgDiv').attr('id', 'smallSvgDiv_' +  newID).attr('data-localid', newID);
            $clone.find('.hiddenSmallSvgfield').attr('id', 'hiddenSmallSvgfield_' +  newID);
            
            @php
            if($fetchCompany->member_ship == 'pro')
            {
            @endphp 
                $clone.find('.tilbud-msg2 label').attr('id', 'tilbud_msg2_' +  newID+'');
                $clone.find('.smallSvgDiv').attr('id', 'smallSvgDiv_' +  newID).attr('data-localid', newID);
                $clone.find('.hiddenSmallSvgfield').attr('id', 'hiddenSmallSvgfield_' +  newID);

                $clone.find('.smallCheckBox').attr('id', 'smallCheckBox_' +  newID).attr('data-localid', newID);
                $clone.find('.div_uge_dage').attr('id', 'div_uge_dage_'+newID);
                $("#row_lokaltid").before($clone);
                $('.cb_input').each(function(){
                    let changeId = '';
                    let changeName = '';
                    changeId= $(this).attr('id');
                    let changedId = changeId.replace("lokaltid", newID);
                    $(this).prop('id', changedId);                
                });
                fieldsUgeDage(newID, 'div_uge_dage_'+newID);
                // console.log('selectedUgeORDageselectedUgeORDage');
                selectedUgeORDage(newID, 1);
            @php 
            }
            else
            {
            @endphp
                $("#row_lokaltid").before($clone);
            @php
            }
            @endphp
            $('#tilbud_msg_' +  newID).html('');
            var lokalerSort_i=1;
            $('ul#lokalerSort li').map(function(){ 
                            var data_id = $(this).attr('data-id');
                            var data_key = $(this).attr('data-key');
                            $('#rowindex_'+data_key).val(lokalerSort_i);
                            lokalerSort_i= lokalerSort_i+1; 
                        });
                if(id == "lokaltid")
                { 
                    if(txtProgramCode_selected != '' && txtProgramCode_selected != "undefined" && txtProgramCode_selected != null)
                    { 
                        // console.log('AAAAA DUB 1 ===== '+type);
                        update_lineTime(newID,type, 1, 2, 1, 0, 0, 1);   
                    }
                    else
                    {
                        // console.log('AAAAA DUB 2 ===== '+type);
                        update_lineTime(newID,type, 1, 2, 0, dont_trans=1, 0, 1);
                        
                    }
                    alreadyAdded = 1;
                }
                else
                {
                    if(txtProgramCode_selected != '' && txtProgramCode_selected != "undefined" && txtProgramCode_selected != null)
                    { 
                        // console.log('AAAAA DUB 3 ===== Clone');
                        update_lineTime(newID,'clone', 0, 2, 1, 0, 0, 1); //NYT!
                        
                    }
                    else
                    {
                        // console.log('AAAAA DUB 4 ===== Clone');
                        update_lineTime(newID,'clone', 0, 2, 0, 0, 0, 1); //NYT!
                        
                    }
                    alreadyAdded = 1;
                }
                var lokale = $clone.find('.lokalebetegnelse').val();
                update_lokalerlist();
                updateCopyFloorTypes(id, newID);
                @php 
                if($fetchCompany->c_modul_translate == 1) 
                { 
                @endphp
                    var trans_val ='';
                    if(lokale=='Arkiv')
                    {
                        trans_val = 'File';
                    }
                    else if(lokale=='Bad')
                    {
                        trans_val = 'Bath';
                    }
                    else if(lokale=='Depot')
                    {
                        trans_val = 'Depot';
                    }
                    else if(lokale=='Forrum')
                    {
                        trans_val = 'Forrum';
                    }
                    else if(lokale=='Frokoststue')
                    {
                        trans_val = 'Breakfast room';
                    }
                    else if(lokale=='Gang')
                    {
                        trans_val = 'walk';
                    }
                    else if(lokale=='Garderobe')
                    {
                        trans_val = 'Wardrobe';
                    }
                    else if(lokale=='Handicaptoilet')
                    {
                        trans_val = 'Handicap toilet';
                    }
                    else if(lokale=='Kantine')
                    {
                        trans_val = 'Canteen';
                    }
                    else if(lokale=='Kontor')
                    {
                        trans_val = 'Office';
                    }
                    else if(lokale=='Kontorlandskab')
                    {
                        trans_val = 'office Landscape';
                    }
                    else if(lokale=='Køkken')
                    {
                        trans_val = 'Kitchen';
                    }
                    else if(lokale=='Møderum')
                    {
                        trans_val = 'meeting Room';
                    }
                    else if(lokale=='Omklædning')
                    {
                        trans_val = 'Changing room';
                    }
                    else if(lokale=='Personalerum')
                    {
                        trans_val = 'crew';
                    }
                    else if(lokale=='Pissoire')
                    {
                        trans_val = 'Pissoire';
                    }
                    else if(lokale=='Print/Kopi')
                    {
                        trans_val = 'Print / Copy';
                    }
                    else if(lokale=='Reception')
                    {
                        trans_val = 'Reception';
                    }
                    else if(lokale=='Tekøkken')
                    {
                        trans_val = 'Kitchenette';
                    }
                    else if(lokale=='Toiletområde')
                    {
                        trans_val = 'Toilet Area';
                    }
                    else if(lokale=='Trappe')
                    {
                        trans_val = 'Stairs';
                    }
                    else if(lokale=='Vindfang')
                    {
                        trans_val = 'Porches';
                    }
                    else if(lokale=='WC')
                    {
                        trans_val = 'WC';
                    }
                    else if(lokale=='Aktivitetsrum')
                    {
                        trans_val = 'Activity room';
                    }
                    else
                    {
                        trans_val = '';
                    }
                    //translationloka(lokale,newID);
                    //console.log(trans_val);  
                    @php
                    // if($fetchCompany->c_modul_translate == 1)
                    // if(!empty($paid_translation))
                    if($fetchCompany->c_modul_translate == 1)
                    {
                    @endphp
                        $("#lokalebetegnelse_eng_"+newID).html(trans_val);
                        $("#lokalebetegnelse_trans_"+newID).val(trans_val);
                    @php
                    }
                    @endphp
                    $("#lokalebetegnelse_"+newID).closest("div").find("input[type='hidden']").val(trans_val);
                @php 
                } 
                @endphp
                if(alreadyAdded == 0)
                {
                    // console.log('AAAAA DUB 5 ===== '+type);
                    // console.log('3. savedTilbudLokler');
                    savedTilbudLokler(newID, 0, type);
                }
            }
        }

function savedTilbudLokler(id, call=0, type='', updateline=0)
{
    // console.log('AAAAA in Function ===== '+type);
    var lokalerTypeArr = [];
    var lokalerTypeArr2 = [];
    lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
    lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    var lokalerId = $('#row_'+id).attr('data-id');
    var tilbudId = $('#tilbudId').val();
    // var lokalerIndex = parseInt($('#lokalerIndex').val());
    var lokalebetegnelse = $('#lokalebetegnelse_'+id).val();
    var lokalebetegnelse_trans ='';
    // if(lokalebetegnelse == 'Arkiv')
    // {
    //     lokalebetegnelse_trans = 'File';
    // }
    // else if(lokalebetegnelse == 'Bad')
    // {
    //     lokalebetegnelse_trans = 'Bath';
    // }
    // else if(lokalebetegnelse == 'Depot')
    // {
    //     lokalebetegnelse_trans = 'Depot';
    // }
    // else if(lokalebetegnelse == 'Forrum')
    // {
    //     lokalebetegnelse_trans = 'Forrum';
    // }
    // else if(lokalebetegnelse == 'Frokoststue')
    // {
    //     lokalebetegnelse_trans = 'Breakfast room';
    // }
    // else if(lokalebetegnelse == 'Gang')
    // {
    //     lokalebetegnelse_trans = 'walk';
    // }
    // else if(lokalebetegnelse == 'Garderobe')
    // {
    //     lokalebetegnelse_trans = 'Wardrobe';
    // }
    // else if(lokalebetegnelse == 'Handicaptoilet')
    // {
    //     lokalebetegnelse_trans = 'Handicap toilet';
    // }
    // else if(lokalebetegnelse == 'Kantine')
    // {
    //     lokalebetegnelse_trans = 'Canteen';
    // }
    // else if(lokalebetegnelse == 'Kontor')
    // {
    //     lokalebetegnelse_trans = 'Office';
    // }
    // else if(lokalebetegnelse == 'Kontorlandskab')
    // {
    //     lokalebetegnelse_trans = 'office Landscape';
    // }
    // else if(lokalebetegnelse == 'Køkken')
    // {
    //     lokalebetegnelse_trans = 'Kitchen';
    // }
    // else if(lokalebetegnelse == 'Møderum')
    // {
    //     lokalebetegnelse_trans = 'meeting Room';
    // }
    // else if(lokalebetegnelse == 'Omklædning')
    // {
    //     lokalebetegnelse_trans = 'Changing room';
    // }
    // else if(lokalebetegnelse == 'Personalerum')
    // {
    //     lokalebetegnelse_trans = 'crew';
    // }
    // else if(lokalebetegnelse == 'Pissoire')
    // {
    //     lokalebetegnelse_trans = 'Pissoire';
    // }
    // else if(lokalebetegnelse_trans == 'Print/Kopi')
    // {
    //     lokalebetegnelse_trans = 'Print / Copy';
    // }
    // else if(lokalebetegnelse == 'Reception')
    // {
    //     lokalebetegnelse_trans = 'Reception';
    // }
    // else if(lokalebetegnelse == 'Tekøkken')
    // {
    //     lokalebetegnelse_trans = 'Kitchenette';
    // }
    // else if(lokalebetegnelse == 'Toiletområde')
    // {
    //     lokalebetegnelse_trans = 'Toilet Area';
    // }
    // else if(lokalebetegnelse == 'Trappe')
    // {
    //     lokalebetegnelse_trans = 'Stairs';
    // }
    // else if(lokalebetegnelse == 'Vindfang')
    // {
    //     lokalebetegnelse_trans = 'Porches';
    // }
    // else if(lokalebetegnelse ==    'WC')
    // {
    //     lokalebetegnelse_trans = 'WC';
    // }
    // else if(lokalebetegnelse == 'Aktivitetsrum')
    // {
    //     lokalebetegnelse_trans = 'Activity room';
    // }
    // else
    // {
        setTimeout(() => {
            lokalebetegnelse_trans = $('#lokalebetegnelse_trans_'+id).val();
        }, 3000);
    // }
    
    var lokaletype = $('#lokaletype_'+id).val();
    var kvm = $('.kvm_'+id).val().replace('.', '').replace(',', '.');
    var hverdag = $('.hverdag_'+id).val();
    var procent = $('.procent_'+id).val().replace('.', '').replace(',', '.');
    var floortype = $('#floortype_'+id).val();
    
    var lokalerIndex = parseInt($('#rowindex_'+id).val());
    var floorcode = $('#floorcode_'+id).val();
    // floorcode_
    // console.log('Imran floorcode === '+id+' ===== ');
    // console.log(floorcode);
    // return false;
    var bemaerkning = $('#bemaerkning_'+id).val();
    var bemaerkning_trans = $('#bemaerkning_trans_'+id).val();
    var sideskift_val = $('#sideskift_val_'+id).val();
    if($('#sideskift_'+id).prop("checked") == true)
    {
        var sideskift = 1;
        var isSideskift = 'Y';
    }
    else if($('#sideskift_'+id).prop("checked") == false)
    {
        var sideskift = 0;
        var isSideskift = 'N';
    }
    // getvalues();
    // return false;

    var dataArray = {};
    dataArray['kundeid'] = $('#kunde_select').val();
    dataArray['titel'] = $('#txttitel').val();
    dataArray['opretcommentNote'] = $('#opretcommentNote').val();
    dataArray['status'] = $('select[name="status"]').val();
    dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
    dataArray['ren_hverdag'] = $('#hverdageBase').val();
    dataArray['dato'] = $('input[name="dato"]').val();
    dataArray['timeloen'] = $('input[name="timeloen"]').val();
    dataArray['materiale'] = $('input[name="materiale"]').val();
    dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
    dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
    dataArray['aften'] = $('input[name="aften"]').val();
    dataArray['nat'] = $('input[name="nat"]').val();
    dataArray['weekend'] = $('input[name="weekend"]').val();
    dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
    dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
    dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
    dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
    dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
    dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
    dataArray['extraRent'] = $('input[name="extraRent"]').val();
    dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
    dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
    dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
    dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
    dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
    dataArray['extraTime'] = $('input[name="extraTime"]').val();
    dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
    dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
    dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
    dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
    dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
    dataArray['timeBonusAften'] = $('#timeBonusAften').val();
    dataArray['timeBonusNat'] = $('#timeBonusNat').val();
    dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
    dataArray['calculatedprice'] = $('#calculatedprice').val();
    dataArray['skabelon'] = $('select[name="skabelon"]').val();
    dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
    dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
    dataArray['old_template_selected'] = $('#old_template_selected').val();
    dataArray['new_template_selected'] = $('#new_template_selected').val();
    dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();
    
    dataArray['priceNormal'] = $('#priceNormal').val();
    dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
    dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
    dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
    dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
    dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
    dataArray['priceGulv'] = $('#priceGulv').val();
    dataArray['submit'] = $('input[name="submit"]').val();
    dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
    dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
    dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
    dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
    dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
    dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
    dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
    dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
    dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
    dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
    dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
    dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
    dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
    dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
    dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
    dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
    dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
    dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
    dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
    dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
    dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
    dataArray['block'] = $('input[name="block"]:checked').val();
    if(dataArray['block'] == '1')
    {
        dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
        dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
    }
    else
    {
        dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
        dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
        dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
        dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
    }
    let indexreguleringPercentageArray = [];
    let indexreguleringTotalArray = [];
    let indexreguleringYearArray = [];
    indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();

    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

    dataArray['firma'] = $('input[name="firma"]').val();
    dataArray['cvr'] = $('input[name="cvr"]').val();
    dataArray['adresse'] = $('input[name="adresse"]').val();
    dataArray['postnummer'] = $('input[name="postnummer"]').val();
    dataArray['by'] = $('input[name="by"]').val();
    dataArray['telefon'] = $('input[name="telefon"]').val();
    dataArray['email'] = $('input[name="email"]').val();
    dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();

    dataArray['txtLokalerValue'] = lokalerTypeArr;
    dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

    if ($('#need_lokalekode_val').prop('checked')==true)
    { 
        dataArray['need_lokalekode_val'] = 1;
    }
    else
    {
        dataArray['need_lokalekode_val'] = 0;
    }

    if ($('#basisydelse1_cb').prop('checked')==true)
    { 
        dataArray['basisydelse1_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse1_cb'] = 0;
    }
    dataArray['basisydelse1_txt'] = $('#basisydelse1_txt').val();
    dataArray['basisydelse1_detail'] = $('#basisydelse1_detail').val();

    if ($('#basisydelse2_cb').prop('checked')==true)
    { 
        dataArray['basisydelse2_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse2_cb'] = 0;
    }
    dataArray['basisydelse2_txt'] = $('#basisydelse2_txt').val();
    dataArray['basisydelse2_detail'] = $('#basisydelse2_detail').val();

    if ($('#basisydelse3_cb').prop('checked')==true)
    { 
        dataArray['basisydelse3_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse3_cb'] = 0;
    }
    dataArray['basisydelse3_txt'] = $('#basisydelse3_txt').val();
    dataArray['basisydelse3_detail'] = $('#basisydelse3_detail').val();

    if ($('#elektriker_cb').prop('checked')==true)
    { 
        dataArray['elektriker_cb'] = 1;
    }
    else
    {
        dataArray['elektriker_cb'] = 0;
    }

    if ($('#vvs_cb').prop('checked')==true)
    { 
        dataArray['vvs_cb'] = 1;
    }
    else
    {
        dataArray['vvs_cb'] = 0;
    }
    if ($('#kloak_service_cb').prop('checked')==true)
    { 
        dataArray['kloak_service_cb'] = 1;
    }
    else
    {
        dataArray['kloak_service_cb'] = 0;
    }
    if ($('#tomrer_cb').prop('checked')==true)
    { 
        dataArray['tomrer_cb'] = 1;
    }
    else
    {
        dataArray['tomrer_cb'] = 0;
    }

    if ($('#ventilation_cb').prop('checked')==true)
    { 
        dataArray['ventilation_cb'] = 1;
    }
    else
    {
        dataArray['ventilation_cb'] = 0;
    }

    if ($('#maler_cb').prop('checked')==true)
    { 
        dataArray['maler_cb'] = 1;
    }
    else
    {
        dataArray['maler_cb'] = 0;
    }
    if ($('#murer_cb').prop('checked')==true)
    { 
        dataArray['murer_cb'] = 1;
    }
    else
    {
        dataArray['murer_cb'] = 0;
    }
    if ($('#facaderensFliserens_cb').prop('checked')==true)
    { 
        dataArray['facaderensFliserens_cb'] = 1;
    }
    else
    {
        dataArray['facaderensFliserens_cb'] = 0;
    }
    if ($('#glarmester_cb').prop('checked')==true)
    { 
        dataArray['glarmester_cb'] = 1;
    }
    else
    {
        dataArray['glarmester_cb'] = 0;
    }

    if ($('#Porte_cb').prop('checked')==true)
    { 
        dataArray['Porte_cb'] = 1;
    }
    else
    {
        dataArray['Porte_cb'] = 0;
    }
    if ($('#gulve_cb').prop('checked')==true)
    { 
        dataArray['gulve_cb'] = 1;
    }
    else
    {
        dataArray['gulve_cb'] = 0;
    }
    if ($('#rengoring_cb').prop('checked')==true)
    { 
        dataArray['rengoring_cb'] = 1;
    }
    else
    {
        dataArray['rengoring_cb'] = 0;
    }
    if ($('#Vicevrt_cb').prop('checked')==true)
    { 
        dataArray['Vicevrt_cb'] = 1;
    }
    else
    {
        dataArray['Vicevrt_cb'] = 0;
    }
    if ($('#materialer_cb').prop('checked')==true)
    { 
        dataArray['materialer_cb'] = 1;
    }
    else
    {
        dataArray['materialer_cb'] = 0;
    }
    json = JSON.stringify(dataArray);
    if(type != 'clone')
    {
        $('#btn_lokal_'+type).append('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
        $('#btn_lokal_'+type).prop('disabled', true);
    }
    else
    {
        $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
    }


    var obj = {
                type: "POST",
                url: "{{URL::to('/')}}/tilbud/saveline",
                objData: {
                            _token : "{{ csrf_token() }}",
                            tdid: lokalerId,
                            tilbud_id: tilbudId,
                            row_index: lokalerIndex,
                            row_key: id,
                            lokalebetegnelse: lokalebetegnelse,
                            lokalebetegnelse_trans: lokalebetegnelse_trans,
                            lokaletype: lokaletype,
                            update_skabeloner: 0,
                            kvm: kvm,
                            hverdag: hverdag,
                            procent: procent,
                            floortype: floortype,
                            floorcode: floorcode,
                            bemaerkning: bemaerkning,
                            bemaerkning_trans: bemaerkning_trans,
                            sideskift: sideskift,
                            sideskift_val: sideskift_val,
                            isSideskift: isSideskift,
                            tilbud_type: "C",
                            call: call,
                            data: dataArray
                        },
                callback: function(data, textStatus, xhr){
                        const myArray = data.split("__");
                        if(myArray[0] == 1)
                        {
                            if(myArray[2] == 'add')
                            {
                                lokalerIndex++;
                                $('#tilbudId').val(myArray[3]);
                                $('#lokalerIndex').val(
                                    
                                );
                            }
                            
                            $('#row_'+id).attr('data-id', myArray[1]);
                            $('#tilbud_msg_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                        

                            if(call > 0)
                            {
                                $('#hiddenSmallSvgfield_'+id).val('');
                                // var hverdag_text_val = '';
                                // hverdag_text_val = $.trim($(".hverdag_"+id+" :selected").text()).toString();
                                // $('#smallSvgDiv_'+id).attr('data-hverdagval', hverdag_text_val);
                                $('#smallSvgDiv_' +  id).html('');
                                var hverdag_selected_val = '';
                                hverdag_selected_val = $.trim($(".hverdag_"+id+" :selected").text()).toString();
                                $('#smallSvgDiv_' +  id).attr('data-hverdagval', hverdag_selected_val);
                                $('#smallCheckBox_' +  id).attr('data-hverdagval', hverdag_selected_val);
                                
                                var hverdag_selected_val2 = [];
                                var hverdag_selected_val3 = [];
                                hverdag_selected_val2 = ($.trim($(".hverdag_"+id+" :selected").text()).toString()).split("");
                                hverdag_selected_val3 = ($.trim($(".hverdag_"+id+" :selected").text()).toString()).split("");
                                hverdag_selected_val2[0] = parseInt(hverdag_selected_val2[0]);
                                hverdag_selected_val2[1] = parseInt(hverdag_selected_val2[1]);
                                hverdag_selected_val2[2] = parseInt(hverdag_selected_val2[2]);
                            }

                            if(updateline == 1)
                            {

                                let myObj = [];
                                var index = 0; 
                                var tilbudId = $('#tilbudId').val();
                                $('.floortype').map(function() {
                                    var row_key = $(this).attr('data-localid');
                                    var row_id = $('#row_'+row_key).attr('data-id');
                                    var row_floortype = $('#floortype_'+row_key).val();
                                    var row_floorcode = $('#floorcode_'+row_key).val();

                                    var rowobj = {
                                                'data_id': row_id,
                                                'data_key': row_key,
                                                'data_floortype': row_floortype,
                                                'data_floorcode': row_floorcode
                                                };
                                    myObj[index] = rowobj;
                                    index = index + 1;
                                    // console.log('AAAA ==== '+row_id+' ==== '+row_key+' ==== '+row_floortype+' ==== '+row_floorcode);
                                    // i=i+1;

                                                    });
                                json_lokaler_line = JSON.stringify(myObj);
                                
                                $.post("{{URL::to('/')}}/tilbud/retLokalerLine",
                                {
                                        _token : "{{ csrf_token() }}",
                                        data_type: "C",
                                        tilbud_id: tilbudId,
                                        data: json_lokaler_line
                                },
                                function(data){
                                }).fail(function(){
                                    alert('5. Internal Server Error');
                                });
                            }
                        }
                        else
                        {
                            $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            if(myArray[1] == 4)
                            {
                                $('#row_'+id).remove();
                                update_sum();
                                updateFloorCodes(id, 1);
                            }
                        }

                        setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                        setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);

                        if(type != 'clone')
                        {
                            $('#btn_lokal_'+type+' img').remove();
                            $('#btn_lokal_'+type).prop('disabled', false);
                        }
                        else
                        {
                            $('#tilbud_msg_'+id).remove();
                        }
                        // setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 2500);
                        // if(data == 1)
                        // {
                        //     update_new_line_default(lokalebetegnelse,lokalebetegnelse_trans,lokaletypetxt,lokaletypeid,kvm,programtxt,programid,procent,floortype,floorcode,bemaerkning,bemaerkning_trans,sideskift_val, isSideskift, id, tdid);
                        //     loadPrices();
                        //     load_sum();
                        // }
                    

                },
                callbackerror: function(data, textStatus, xhr){
                    $('#row_'+id).remove();
                        $('#btn_lokal_'+type+' img').remove();
                        $('#btn_lokal_'+type).prop('disabled', false);
                        update_sum();
                        updateFloorCodes(id, 1);
                    
                }
            }
            setTimeout(() => {
                obj.objData.lokalebetegnelse_trans = lokalebetegnelse_trans;
                myajaxes.push(obj); 
                // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
                if($("#DoAjaxInProcess").val() == 0){
                    // setTimeout(function(){ 
                                            do_ajax(); 
                                        // }, 500);
                    
                }
            }, 3700);
    
}


function modifiedProgramCode(id, hverdag, hiddenSmallSvgfield, dataLocalid)
{
    var hverdageBase = $('#hverdageBase').val();
    var tilbudId = $('#tilbudId').val();
    var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/saveProgramCode",
        // url: "{{URL::to('/')}}/tilbud/savetest",
        objData : {
            _token : "{{ csrf_token() }}",
            tdid: id,
            hverdag: hverdag,
            lokalerDays : hiddenSmallSvgfield,
            tilbud_id : tilbudId,
            hverdageBase : hverdageBase,
            tilbud_type: 'C'
        },
        callback : function(data, textStatus, xhr){
                update_lineTimeYdelse(dataLocalid);
                loadPrices(); // added by tgh on 11nov22
                update_sum(); // added by tgh on 11nov22
                update_livechange(); // added by tgh on 11nov22
                // $('#calculatedprice').trigger('change');
                calculateIndexregulering();
            },
            callbackerror: function(data, textStatus, xhr){
                   
                    // $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                    // $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                    // setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                    // setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);                                        
                }

        }
        // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
        setTimeout(() => {
            myajaxes.push(obj);
            if($("#DoAjaxInProcess").val() == 0){
                do_ajax();    
            }    
        }, 3700);
}

function modifiedTilbudLokler_off(id, call=0, type='', updateline=0)
{
    // console.log('AAAAA in Function ===== '+type);
    var lokalerTypeArr = [];
    var lokalerTypeArr2 = [];
    lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
    lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    var lokalerId = $('#row_'+id).attr('data-id');
    var tilbudId = $('#tilbudId').val();
    // var lokalerIndex = parseInt($('#lokalerIndex').val());
    var lokalebetegnelse = $('#lokalebetegnelse_'+id).val();
    var lokalebetegnelse_trans ='';
    // if(lokalebetegnelse == 'Arkiv')
    // {
    //     lokalebetegnelse_trans = 'File';
    // }
    // else if(lokalebetegnelse == 'Bad')
    // {
    //     lokalebetegnelse_trans = 'Bath';
    // }
    // else if(lokalebetegnelse == 'Depot')
    // {
    //     lokalebetegnelse_trans = 'Depot';
    // }
    // else if(lokalebetegnelse == 'Forrum')
    // {
    //     lokalebetegnelse_trans = 'Forrum';
    // }
    // else if(lokalebetegnelse == 'Frokoststue')
    // {
    //     lokalebetegnelse_trans = 'Breakfast room';
    // }
    // else if(lokalebetegnelse == 'Gang')
    // {
    //     lokalebetegnelse_trans = 'walk';
    // }
    // else if(lokalebetegnelse == 'Garderobe')
    // {
    //     lokalebetegnelse_trans = 'Wardrobe';
    // }
    // else if(lokalebetegnelse == 'Handicaptoilet')
    // {
    //     lokalebetegnelse_trans = 'Handicap toilet';
    // }
    // else if(lokalebetegnelse == 'Kantine')
    // {
    //     lokalebetegnelse_trans = 'Canteen';
    // }
    // else if(lokalebetegnelse == 'Kontor')
    // {
    //     lokalebetegnelse_trans = 'Office';
    // }
    // else if(lokalebetegnelse == 'Kontorlandskab')
    // {
    //     lokalebetegnelse_trans = 'office Landscape';
    // }
    // else if(lokalebetegnelse == 'Køkken')
    // {
    //     lokalebetegnelse_trans = 'Kitchen';
    // }
    // else if(lokalebetegnelse == 'Møderum')
    // {
    //     lokalebetegnelse_trans = 'meeting Room';
    // }
    // else if(lokalebetegnelse == 'Omklædning')
    // {
    //     lokalebetegnelse_trans = 'Changing room';
    // }
    // else if(lokalebetegnelse == 'Personalerum')
    // {
    //     lokalebetegnelse_trans = 'crew';
    // }
    // else if(lokalebetegnelse == 'Pissoire')
    // {
    //     lokalebetegnelse_trans = 'Pissoire';
    // }
    // else if(lokalebetegnelse_trans == 'Print/Kopi')
    // {
    //     lokalebetegnelse_trans = 'Print / Copy';
    // }
    // else if(lokalebetegnelse == 'Reception')
    // {
    //     lokalebetegnelse_trans = 'Reception';
    // }
    // else if(lokalebetegnelse == 'Tekøkken')
    // {
    //     lokalebetegnelse_trans = 'Kitchenette';
    // }
    // else if(lokalebetegnelse == 'Toiletområde')
    // {
    //     lokalebetegnelse_trans = 'Toilet Area';
    // }
    // else if(lokalebetegnelse == 'Trappe')
    // {
    //     lokalebetegnelse_trans = 'Stairs';
    // }
    // else if(lokalebetegnelse == 'Vindfang')
    // {
    //     lokalebetegnelse_trans = 'Porches';
    // }
    // else if(lokalebetegnelse ==    'WC')
    // {
    //     lokalebetegnelse_trans = 'WC';
    // }
    // else if(lokalebetegnelse == 'Aktivitetsrum')
    // {
    //     lokalebetegnelse_trans = 'Activity room';
    // }
    // else
    // {
        setTimeout(() => {
            lokalebetegnelse_trans = $('#lokalebetegnelse_trans_'+id).val();
        }, 3000);
    // }
    
    var lokaletype = $('#lokaletype_'+id).val();
    var kvm = $('.kvm_'+id).val().replace('.', '').replace(',', '.');
    var hverdag = $('.hverdag_'+id).val();
    var procent = $('.procent_'+id).val().replace('.', '').replace(',', '.');
    var floortype = $('#floortype_'+id).val();
    
    var lokalerIndex = parseInt($('#rowindex_'+id).val());
    var floorcode = $('#floorcode_'+id).val();
    // floorcode_
    // console.log('Imran floorcode === '+id+' ===== ');
    // console.log(floorcode);
    // return false;
    var bemaerkning = $('#bemaerkning_'+id).val();
    var bemaerkning_trans = $('#bemaerkning_trans_'+id).val();
    var sideskift_val = $('#sideskift_val_'+id).val();
    if($('#sideskift_'+id).prop("checked") == true)
    {
        var sideskift = 1;
        var isSideskift = 'Y';
    }
    else if($('#sideskift_'+id).prop("checked") == false)
    {
        var sideskift = 0;
        var isSideskift = 'N';
    }
    // getvalues();
    // return false;

    var dataArray = {};
    dataArray['kundeid'] = $('#kunde_select').val();
    dataArray['titel'] = $('#txttitel').val();
    dataArray['opretcommentNote'] = $('#opretcommentNote').val();
    dataArray['status'] = $('select[name="status"]').val();
    dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
    dataArray['ren_hverdag'] = $('#hverdageBase').val();
    dataArray['dato'] = $('input[name="dato"]').val();
    dataArray['timeloen'] = $('input[name="timeloen"]').val();
    dataArray['materiale'] = $('input[name="materiale"]').val();
    dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
    dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
    dataArray['aften'] = $('input[name="aften"]').val();
    dataArray['nat'] = $('input[name="nat"]').val();
    dataArray['weekend'] = $('input[name="weekend"]').val();
    dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
    dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
    dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
    dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
    dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
    dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
    dataArray['extraRent'] = $('input[name="extraRent"]').val();
    dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
    dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
    dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
    dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
    dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
    dataArray['extraTime'] = $('input[name="extraTime"]').val();
    dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
    dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
    dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
    dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
    dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
    dataArray['timeBonusAften'] = $('#timeBonusAften').val();
    dataArray['timeBonusNat'] = $('#timeBonusNat').val();
    dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
    dataArray['calculatedprice'] = $('#calculatedprice').val();
    dataArray['skabelon'] = $('select[name="skabelon"]').val();
    dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
    dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
    dataArray['old_template_selected'] = $('#old_template_selected').val();
    dataArray['new_template_selected'] = $('#new_template_selected').val();
    dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();

    dataArray['priceNormal'] = $('#priceNormal').val();
    dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
    dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
    dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
    dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
    dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
    dataArray['priceGulv'] = $('#priceGulv').val();
    dataArray['submit'] = $('input[name="submit"]').val();
    dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
    dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
    dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
    dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
    dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
    dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
    dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
    dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
    dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
    dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
    dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
    dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
    dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
    dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
    dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
    dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
    dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
    dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
    dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
    dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
    dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
    dataArray['block'] = $('input[name="block"]:checked').val();
    if(dataArray['block'] == '1')
    {
        dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
        dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
    }
    else
    {
        dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
        dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
        dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
        dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
    }
    let indexreguleringPercentageArray = [];
    let indexreguleringTotalArray = [];
    let indexreguleringYearArray = [];
    indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();

    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

    dataArray['firma'] = $('input[name="firma"]').val();
    dataArray['cvr'] = $('input[name="cvr"]').val();
    dataArray['adresse'] = $('input[name="adresse"]').val();
    dataArray['postnummer'] = $('input[name="postnummer"]').val();
    dataArray['by'] = $('input[name="by"]').val();
    dataArray['telefon'] = $('input[name="telefon"]').val();
    dataArray['email'] = $('input[name="email"]').val();
    dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();

    dataArray['txtLokalerValue'] = lokalerTypeArr;
    dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

    if ($('#need_lokalekode_val').prop('checked')==true)
    { 
        dataArray['need_lokalekode_val'] = 1;
    }
    else
    {
        dataArray['need_lokalekode_val'] = 0;
    }

    if ($('#basisydelse1_cb').prop('checked')==true)
    { 
        dataArray['basisydelse1_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse1_cb'] = 0;
    }
    dataArray['basisydelse1_txt'] = $('#basisydelse1_txt').val();
    dataArray['basisydelse1_detail'] = $('#basisydelse1_detail').val();

    if ($('#basisydelse2_cb').prop('checked')==true)
    { 
        dataArray['basisydelse2_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse2_cb'] = 0;
    }
    dataArray['basisydelse2_txt'] = $('#basisydelse2_txt').val();
    dataArray['basisydelse2_detail'] = $('#basisydelse2_detail').val();

    if ($('#basisydelse3_cb').prop('checked')==true)
    { 
        dataArray['basisydelse3_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse3_cb'] = 0;
    }
    dataArray['basisydelse3_txt'] = $('#basisydelse3_txt').val();
    dataArray['basisydelse3_detail'] = $('#basisydelse3_detail').val();

    if ($('#elektriker_cb').prop('checked')==true)
    { 
        dataArray['elektriker_cb'] = 1;
    }
    else
    {
        dataArray['elektriker_cb'] = 0;
    }

    if ($('#vvs_cb').prop('checked')==true)
    { 
        dataArray['vvs_cb'] = 1;
    }
    else
    {
        dataArray['vvs_cb'] = 0;
    }

    if ($('#kloak_service_cb').prop('checked')==true)
    { 
        dataArray['kloak_service_cb'] = 1;
    }
    else
    {
        dataArray['kloak_service_cb'] = 0;
    }

    if ($('#tomrer_cb').prop('checked')==true)
    { 
        dataArray['tomrer_cb'] = 1;
    }
    else
    {
        dataArray['tomrer_cb'] = 0;
    }
    if ($('#ventilation_cb').prop('checked')==true)
    { 
        dataArray['ventilation_cb'] = 1;
    }
    else
    {
        dataArray['ventilation_cb'] = 0;
    }
    if ($('#maler_cb').prop('checked')==true)
    { 
        dataArray['maler_cb'] = 1;
    }
    else
    {
        dataArray['maler_cb'] = 0;
    }
    if ($('#murer_cb').prop('checked')==true)
    { 
        dataArray['murer_cb'] = 1;
    }
    else
    {
        dataArray['murer_cb'] = 0;
    }
    if ($('#facaderensFliserens_cb').prop('checked')==true)
    { 
        dataArray['facaderensFliserens_cb'] = 1;
    }
    else
    {
        dataArray['facaderensFliserens_cb'] = 0;
    }
    if ($('#glarmester_cb').prop('checked')==true)
    { 
        dataArray['glarmester_cb'] = 1;
    }
    else
    {
        dataArray['glarmester_cb'] = 0;
    }
    if ($('#Porte_cb').prop('checked')==true)
    { 
        dataArray['Porte_cb'] = 1;
    }
    else
    {
        dataArray['Porte_cb'] = 0;
    }
    if ($('#gulve_cb').prop('checked')==true)
    { 
        dataArray['gulve_cb'] = 1;
    }
    else
    {
        dataArray['gulve_cb'] = 0;
    }
    if ($('#rengoring_cb').prop('checked')==true)
    { 
        dataArray['rengoring_cb'] = 1;
    }
    else
    {
        dataArray['rengoring_cb'] = 0;
    }
    if ($('#Vicevrt_cb').prop('checked')==true)
    { 
        dataArray['Vicevrt_cb'] = 1;
    }
    else
    {
        dataArray['Vicevrt_cb'] = 0;
    }
    if ($('#materialer_cb').prop('checked')==true)
    { 
        dataArray['materialer_cb'] = 1;
    }
    else
    {
        dataArray['materialer_cb'] = 0;
    }
    json = JSON.stringify(dataArray);
    if(type != 'clone')
    {
        $('#btn_lokal_'+type).append('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
        $('#btn_lokal_'+type).prop('disabled', true);
    }
    else
    {
        $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
    }


    var obj = {
                type: "POST",
                url: "{{URL::to('/')}}/tilbud/saveline",
                objData: {
                            _token : "{{ csrf_token() }}",
                            tdid: lokalerId,
                            tilbud_id: tilbudId,
                            row_index: lokalerIndex,
                            row_key: id,
                            lokalebetegnelse: lokalebetegnelse,
                            lokalebetegnelse_trans: lokalebetegnelse_trans,
                            lokaletype: lokaletype,
                            update_skabeloner: 0,
                            kvm: kvm,
                            hverdag: hverdag,
                            procent: procent,
                            floortype: floortype,
                            floorcode: floorcode,
                            bemaerkning: bemaerkning,
                            bemaerkning_trans: bemaerkning_trans,
                            sideskift: sideskift,
                            sideskift_val: sideskift_val,
                            isSideskift: isSideskift,
                            tilbud_type: "C",
                            call: call,
                            data: dataArray
                        },
                callback: function(data, textStatus, xhr){
                        const myArray = data.split("__");
                        if(myArray[0] == 1)
                        {
                            if(myArray[2] == 'add')
                            {
                                lokalerIndex++;
                                $('#tilbudId').val(myArray[3]);
                                $('#lokalerIndex').val(
                                    
                                );
                            }
                            
                            $('#row_'+id).attr('data-id', myArray[1]);
                            $('#tilbud_msg_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#58bc34 !important;" class="icon-ok"></i>');
                        

                            if(call > 0)
                            {
                                $('#hiddenSmallSvgfield_'+id).val('');
                                // var hverdag_text_val = '';
                                // hverdag_text_val = $.trim($(".hverdag_"+id+" :selected").text()).toString();
                                // $('#smallSvgDiv_'+id).attr('data-hverdagval', hverdag_text_val);
                                $('#smallSvgDiv_' +  id).html('');
                                var hverdag_selected_val = '';
                                hverdag_selected_val = $.trim($(".hverdag_"+id+" :selected").text()).toString();
                                $('#smallSvgDiv_' +  id).attr('data-hverdagval', hverdag_selected_val);
                                $('#smallCheckBox_' +  id).attr('data-hverdagval', hverdag_selected_val);
                                
                                var hverdag_selected_val2 = [];
                                var hverdag_selected_val3 = [];
                                hverdag_selected_val2 = ($.trim($(".hverdag_"+id+" :selected").text()).toString()).split("");
                                hverdag_selected_val3 = ($.trim($(".hverdag_"+id+" :selected").text()).toString()).split("");
                                hverdag_selected_val2[0] = parseInt(hverdag_selected_val2[0]);
                                hverdag_selected_val2[1] = parseInt(hverdag_selected_val2[1]);
                                hverdag_selected_val2[2] = parseInt(hverdag_selected_val2[2]);
                            }

                            if(updateline == 1)
                            {

                                let myObj = [];
                                var index = 0; 
                                var tilbudId = $('#tilbudId').val();
                                $('.floortype').map(function() {
                                    var row_key = $(this).attr('data-localid');
                                    var row_id = $('#row_'+row_key).attr('data-id');
                                    var row_floortype = $('#floortype_'+row_key).val();
                                    var row_floorcode = $('#floorcode_'+row_key).val();

                                    var rowobj = {
                                                'data_id': row_id,
                                                'data_key': row_key,
                                                'data_floortype': row_floortype,
                                                'data_floorcode': row_floorcode
                                                };
                                    myObj[index] = rowobj;
                                    index = index + 1;
                                    // console.log('AAAA ==== '+row_id+' ==== '+row_key+' ==== '+row_floortype+' ==== '+row_floorcode);
                                    // i=i+1;

                                                    });
                                json_lokaler_line = JSON.stringify(myObj);
                                
                                $.post("{{URL::to('/')}}/tilbud/retLokalerLine",
                                {
                                        _token : "{{ csrf_token() }}",
                                        data_type: "C",
                                        tilbud_id: tilbudId,
                                        data: json_lokaler_line
                                },
                                function(data){
                                }).fail(function(){
                                    alert('5. Internal Server Error');
                                });
                            }
                        }
                        else
                        {
                            $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            if(myArray[1] == 4)
                            {
                                $('#row_'+id).remove();
                                update_sum();
                                updateFloorCodes(id, 1);
                            }
                        }

                        setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                        setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);

                        if(type != 'clone')
                        {
                            $('#btn_lokal_'+type+' img').remove();
                            $('#btn_lokal_'+type).prop('disabled', false);
                        }
                        else
                        {
                            $('#tilbud_msg_'+id).remove();
                        }
                        // setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 2500);
                        // if(data == 1)
                        // {
                        //     update_new_line_default(lokalebetegnelse,lokalebetegnelse_trans,lokaletypetxt,lokaletypeid,kvm,programtxt,programid,procent,floortype,floorcode,bemaerkning,bemaerkning_trans,sideskift_val, isSideskift, id, tdid);
                        //     loadPrices();
                        //     load_sum();
                        // }
                    

                },
                callbackerror: function(data, textStatus, xhr){
                        $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                        $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                        setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                        setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                    }
            }
            setTimeout(() => {
                obj.objData.lokalebetegnelse_trans = lokalebetegnelse_trans;
                myajaxes.push(obj); 
                // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
                if($("#DoAjaxInProcess").val() == 0){
                    // setTimeout(function(){ 
                                            do_ajax(); 
                                        // }, 500);
                    
                }
            }, 3700);


            
    
}

function updatedTilbudLokler()
{
    var lokalerTypeArr = [];
    var lokalerTypeArr2 = [];
    lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
    lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    
    var tilbudId = $('#tilbudId').val();
    var dataArray = {};
    dataArray['kundeid'] = $('#kunde_select').val();
    dataArray['titel'] = $('#txttitel').val();
    dataArray['opretcommentNote'] = $('#opretcommentNote').val();
    dataArray['status'] = $('select[name="status"]').val();
    dataArray['kundeNewOrOld'] = $('#kundeNewOrOld').val();
    dataArray['ren_hverdag'] = $('#hverdageBase').val();
    dataArray['dato'] = $('input[name="dato"]').val();
    dataArray['timeloen'] = $('input[name="timeloen"]').val();
    dataArray['materiale'] = $('input[name="materiale"]').val();
    dataArray['loentillaeg'] = $('input[name="loentillaeg"]').val();
    dataArray['medarbjeder'] = $('input[name="medarbjeder"]').val();
    dataArray['aften'] = $('input[name="aften"]').val();
    dataArray['nat'] = $('input[name="nat"]').val();
    dataArray['weekend'] = $('input[name="weekend"]').val();
    dataArray['helligdagstillaeg'] = $('input[name="helligdagstillaeg"]').val();
    dataArray['lokaletypeValue'] = $('#lokaletypeValue').val();
    dataArray['extraHoved'] = $('input[name="extraHoved"]').val();
    dataArray['extraHovedNote'] = $('textarea[name="extraHovedNote"]').val();
    dataArray['extraKoersel'] = $('input[name="extraKoersel"]').val();
    dataArray['extraKoerselNote'] = $('textarea[name="extraKoerselNote"]').val();
    dataArray['extraRent'] = $('input[name="extraRent"]').val();
    dataArray['extraRentNote'] = $('textarea[name="extraRentNote"]').val();
    dataArray['extraOevrige'] = $('input[name="extraOevrige"]').val();
    dataArray['extraOevrigeNote'] = $('textarea[name="extraOevrigeNote"]').val();
    dataArray['extraPeriod'] = $('input[name="extraPeriod"]').val();
    dataArray['extraPeriodNote'] = $('textarea[name="extraPeriodNote"]').val();
    dataArray['extraTime'] = $('input[name="extraTime"]').val();
    dataArray['extraTimeNote'] = $('textarea[name="extraTimeNote"]').val();
    dataArray['extraWalking'] = $('input[name="extraWalking"]').val();
    dataArray['extraWalkingNote'] = $('textarea[name="extraWalkingNote"]').val();
    dataArray['calculatedtimeHour'] = $('#calculatedtimeHour').val();
    dataArray['calculatedtimeMin'] = $('#calculatedtimeMin').val();
    dataArray['timeBonusAften'] = $('#timeBonusAften').val();
    dataArray['timeBonusNat'] = $('#timeBonusNat').val();
    dataArray['timeBonusWeekend'] = $('#timeBonusWeekend').val();
    dataArray['calculatedprice'] = $('#calculatedprice').val();
    dataArray['skabelon'] = $('select[name="skabelon"]').val();
    dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
    dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
    dataArray['old_template_selected'] = $('#old_template_selected').val();
    dataArray['new_template_selected'] = $('#new_template_selected').val();
    dataArray['dokumenterSorted_cus_smp_new'] = $('#dokumenterSorted_cus_smp_new').val();

    dataArray['priceNormal'] = $('#priceNormal').val();
    dataArray['priceVindueIndvendige'] = $('#priceVindueIndvendige').val();
    dataArray['priceVindueUdvendige'] = $('#priceVindueUdvendige').val();
    dataArray['priceVindueInterne'] = $('#priceVindueInterne').val();
    dataArray['priceVindueAfrensning'] = $('#priceVindueAfrensning').val();
    dataArray['priceVindueAndet'] = $('#priceVindueAndet').val();
    dataArray['priceGulv'] = $('#priceGulv').val();
    dataArray['submit'] = $('input[name="submit"]').val();
    dataArray['extraVindueFortjeneste'] = $('input[name="extraVindueFortjeneste"]').val();
    dataArray['extraVindueIndvendige'] = $('input[name="extraVindueIndvendige"]').val();
    dataArray['extraVindueIndvendigecalculatedprice'] = $('input[name="extraVindueIndvendigecalculatedprice"]').val();
    dataArray['extraVindueUdvendige'] = $('input[name="extraVindueUdvendige"]').val();
    dataArray['extraVindueUdvendigecalculatedprice'] = $('input[name="extraVindueUdvendigecalculatedprice"]').val();
    dataArray['extraVindueInterne'] = $('input[name="extraVindueInterne"]').val();
    dataArray['extraVindueInternecalculatedprice'] = $('input[name="extraVindueInternecalculatedprice"]').val();
    dataArray['extraVindueAfrensning'] = $('input[name="extraVindueAfrensning"]').val();
    dataArray['extraVindueAfrensningcalculatedprice'] = $('input[name="extraVindueAfrensningcalculatedprice"]').val();
    dataArray['extraVindueAndet'] = $('input[name="extraVindueAndet"]').val();
    dataArray['extraVindueAndetcalculatedprice'] = $('input[name="extraVindueAndetcalculatedprice"]').val();
    dataArray['extraGulvPolish'] = $('input[name="extraGulvPolish"]').val();
    dataArray['extraGulvOliering'] = $('input[name="extraGulvOliering"]').val();
    dataArray['extraGulvOpskuring'] = $('input[name="extraGulvOpskuring"]').val();
    dataArray['extraGulvPolering'] = $('input[name="extraGulvPolering"]').val();
    dataArray['extraGulvAfrensning'] = $('input[name="extraGulvAfrensning"]').val();
    dataArray['extraGulvFortjeneste'] = $('input[name="extraGulvFortjeneste"]').val();
    dataArray['calculatedpriceGulv'] = $('input[name="calculatedpriceGulv"]').val();
    dataArray['block'] = $('input[name="block"]:checked').val();
    if(dataArray['block'] == '1')
    {
        dataArray['extraAntalKvadratmeter'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraAntalKvadratmeter1'] = $('input[name="extraAntalKvadratmeter"]').val();
        dataArray['extraKvadratmeterPris1'] = $('input[name="extraKvadratmeterPris"]').val();
        dataArray['extraFortjenesteHovedrengoring1'] = $('input[name="extraFortjenesteHovedrengoring1"]').val();
        dataArray['extraCalculatedHovedrengoring1'] = $('input[name="extraCalculatedHovedrengoring1"]').val();
    }
    else
    {
        dataArray['extraTidsforbrug'] = $('input[name="extraTidsforbrug"]').val();
        dataArray['extraTimepris'] = $('input[name="extraTimepris"]').val();
        dataArray['extraFortjenesteHovedrengoring2'] = $('input[name="extraFortjenesteHovedrengoring2"]').val();
        dataArray['extraCalculatedHovedrengoring2'] = $('input[name="extraCalculatedHovedrengoring2"]').val();
    }

           
    let indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
    let indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
    let indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get();
    let indexreguleringArray = '';
    let r=0;
    $('input[name="indexreguleringPercentage[]"]').map(function(){ 
                                                            //indexreguleringArray[r]['year'] = $(this).val();
                                                            if($(this).val() > 0)
                                                            { 
                                                                if(r != 0)
                                                                {
                                                                    indexreguleringArray += ',';
                                                                }
                                                                indexreguleringArray += 'y='+indexreguleringYearArray[r];
                                                                if(!isNaN(parseFloat(indexreguleringPercentageArray[r].replace(",", "."))))
                                                                    indexreguleringArray += ':p='+parseFloat(indexreguleringPercentageArray[r].replace(",", "."));
                                                                else
                                                                    indexreguleringArray += ':p=0'; 

                                                                if(!isNaN(parseFloat(indexreguleringTotalArray[r].replace(",", "."))))
                                                                    indexreguleringArray += ':T='+parseFloat(indexreguleringTotalArray[r].replace(",", "."));
                                                                else
                                                                    indexreguleringArray += ':T=0';
                                                        
                                                                r++;
                                                            }
                                                    }).get();

    dataArray['indexregulering'] = indexreguleringArray;  
 

    dataArray['firma'] = $('input[name="firma"]').val();
    dataArray['cvr'] = $('input[name="cvr"]').val();
    dataArray['adresse'] = $('input[name="adresse"]').val();
    dataArray['postnummer'] = $('input[name="postnummer"]').val();
    dataArray['by'] = $('input[name="by"]').val();
    dataArray['telefon'] = $('input[name="telefon"]').val();
    dataArray['email'] = $('input[name="email"]').val();
    dataArray['kontaktperson'] = $('input[name="kontaktperson"]').val();
    
    dataArray['txtLokalerValue'] = lokalerTypeArr;
    dataArray['txtLokalerProgramCode'] = lokalerTypeArr2;

    if ($('#need_lokalekode_val').prop('checked')==true)
    { 
        dataArray['need_lokalekode_val'] = 1;
    }
    else
    {
        dataArray['need_lokalekode_val'] = 0;
    }

    if ($('#basisydelse1_cb').prop('checked')==true)
    { 
        dataArray['basisydelse1_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse1_cb'] = 0;
    }
    dataArray['basisydelse1_txt'] = $('#basisydelse1_txt').val();
    dataArray['basisydelse1_detail'] = $('#basisydelse1_detail').val();

    if ($('#basisydelse2_cb').prop('checked')==true)
    { 
        dataArray['basisydelse2_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse2_cb'] = 0;
    }
    dataArray['basisydelse2_txt'] = $('#basisydelse2_txt').val();
    dataArray['basisydelse2_detail'] = $('#basisydelse2_detail').val();

    if ($('#basisydelse3_cb').prop('checked')==true)
    { 
        dataArray['basisydelse3_cb'] = 1;
    }
    else
    {
        dataArray['basisydelse3_cb'] = 0;
    }
    dataArray['basisydelse3_txt'] = $('#basisydelse3_txt').val();
    dataArray['basisydelse3_detail'] = $('#basisydelse3_detail').val();
    if ($('#elektriker_cb').prop('checked')==true)
    { 
        dataArray['elektriker_cb'] = 1;
    }
    else
    {
        dataArray['elektriker_cb'] = 0;
    }

    if ($('#vvs_cb').prop('checked')==true)
    { 
        dataArray['vvs_cb'] = 1;
    }
    else
    {
        dataArray['vvs_cb'] = 0;
    }
    if ($('#kloak_service_cb').prop('checked')==true)
    { 
        dataArray['kloak_service_cb'] = 1;
    }
    else
    {
        dataArray['kloak_service_cb'] = 0;
    }
    if ($('#tomrer_cb').prop('checked')==true)
    { 
        dataArray['tomrer_cb'] = 1;
    }
    else
    {
        dataArray['tomrer_cb'] = 0;
    }
    if ($('#ventilation_cb').prop('checked')==true)
    { 
        dataArray['ventilation_cb'] = 1;
    }
    else
    {
        dataArray['ventilation_cb'] = 0;
    }
    if ($('#maler_cb').prop('checked')==true)
    { 
        dataArray['maler_cb'] = 1;
    }
    else
    {
        dataArray['maler_cb'] = 0;
    }
    if ($('#murer_cb').prop('checked')==true)
    { 
        dataArray['murer_cb'] = 1;
    }
    else
    {
        dataArray['murer_cb'] = 0;
    }

    if ($('#facaderensFliserens_cb').prop('checked')==true)
    { 
        dataArray['facaderensFliserens_cb'] = 1;
    }
    else
    {
        dataArray['facaderensFliserens_cb'] = 0;
    }
    if ($('#glarmester_cb').prop('checked')==true)
    { 
        dataArray['glarmester_cb'] = 1;
    }
    else
    {
        dataArray['glarmester_cb'] = 0;
    }

    if ($('#Porte_cb').prop('checked')==true)
    { 
        dataArray['Porte_cb'] = 1;
    }
    else
    {
        dataArray['Porte_cb'] = 0;
    }
    if ($('#gulve_cb').prop('checked')==true)
    { 
        dataArray['gulve_cb'] = 1;
    }
    else
    {
        dataArray['gulve_cb'] = 0;
    }

    if ($('#rengoring_cb').prop('checked')==true)
    { 
        dataArray['rengoring_cb'] = 1;
    }
    else
    {
        dataArray['rengoring_cb'] = 0;
    }
    if ($('#Vicevrt_cb').prop('checked')==true)
    { 
        dataArray['Vicevrt_cb'] = 1;
    }
    else
    {
        dataArray['Vicevrt_cb'] = 0;
    }
    if ($('#materialer_cb').prop('checked')==true)
    { 
        dataArray['materialer_cb'] = 1;
    }
    else
    {
        dataArray['materialer_cb'] = 0;
    }
    json = JSON.stringify(dataArray);

    var obj = {
                type: "POST",
                url: "{{URL::to('/')}}/tilbud/saveline",
                objData: {
                            _token : "{{ csrf_token() }}",
                            tilbud_id: tilbudId,
                            tilbud_type: 'E',
                            update_skabeloner: 0,
                            data: dataArray
                        },
                callback: function(data, textStatus, xhr){
                                        if(xhr.status == '200'){
                                            const myArray = data.split("__");
                                            if(myArray[0] == 1)
                                            {
                                                $('#tilbudId').val(myArray[3]);
                                            }
                                        }
                            },
                callbackerror: function(data, textStatus, xhr){

                }
            }
    myajaxes.push(obj); 
    // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
    if($("#DoAjaxInProcess").val() == 0)
    {
            do_ajax();
    }


    // $.post("{{URL::to('/')}}/tilbud/saveline",
    // {
    //     _token : "{{ csrf_token() }}",
    //     tilbud_id: tilbudId,
    //     tilbud_type: 'E',
    //     data: dataArray
    // },
    // function(data){
    //     const myArray = data.split("__");
    //     if(myArray[0] == 1)
    //     {
    //         // if(myArray[2] == 'add')
    //         // {

    //         // }
    //         $('#tilbudId').val(myArray[3]);

    //     }
    // });
    
}
        function update_allLines(txt='')
        {
            loadPrices();
            $( ".clonable" ).each(function(){
                if((txt != '') && (txt != undefined) && (txt != NaN) && txt == 'Third')
                {
                    update_lineTime($( this ).find('.dublicateLine').attr('data-localid'), 0, 0, 1, 0, 0, 0, 0, 1);
                }
                else
                {
                    update_lineTime($( this ).find('.dublicateLine').attr('data-localid'));
                }
            });
        }
        loadPrices();
        function changecalculatedVindue()
        {
            var localPrice = 0;
            var calcPrice = 0;
            var Prefix = "";
            var diff = 0;
            var daekning = 0;
            var color = "BA1616";
            $('#priceVindueIndvendige').val(0);
            $('#priceVindueUdvendige').val(0);
            $('#priceVindueInterne').val(0);
            $('#priceVindueAfrensning').val(0);
            $('#priceVindueAndet').val(0);
            $('#status_vinduespudsning').html('Der er ikke valgt vinduespolering').attr('data-test','clear');
        
        //vindue
            if(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", ".")) >= 0)
            {
                if(parseFloat($('input[name=extraVindueIndvendige]').val().replace(",", ".")) >= 0)
                {
                    localPrice = Math.round((parseFloat($('input[name=extraVindueIndvendige]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                    calcPrice = localPrice;
                    $("#extraVindueIndvendigecalculatedprice").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ","));
            
                    if(parseFloat($('#extraVindueIndvendigecalculatedprice').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#extraVindueIndvendigecalculatedprice').val().replace(",", "."));
                    }   
                    else
                    {
                        $('#extraVindueIndvendigecalculatedprice').val("");
                    }
                    $("#extraVindueIndvendigecalculatedprice").attr('data-calculatedprice',localPrice);
            
                    if($('#status_vinduespudsning').attr('data-test') == "clear")
                    {
                        $('#status_vinduespudsning').attr('data-test','active').html('Indvendig pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    else
                    {
                        $('#status_vinduespudsning').append('<br>Indvendig pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
            
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusextraVindueIndvendigecalculatedprice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceVindueIndvendige").val(localPrice);
                    daekning = localPrice-parseFloat($('input[name=extraVindueIndvendige]').val().replace(",", "."));
                    $("#statusDaekningsbidragextraVindueIndvendigecalculatedprice").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %"); 
                }
                if(parseFloat($('input[name=extraVindueUdvendige]').val().replace(",", ".")) >= 0)
                {
                    color = "BA1616";
                    localPrice = Math.round((parseFloat($('input[name=extraVindueUdvendige]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                    calcPrice = localPrice;
                    $("#extraVindueUdvendigecalculatedprice").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ","));
                    if(parseFloat($('#extraVindueUdvendigecalculatedprice').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#extraVindueUdvendigecalculatedprice').val().replace(",", "."));
                    }
                    else
                    {
                        $('#extraVindueUdvendigecalculatedprice').val("");
                    }
                    $("#extraVindueUdvendigecalculatedprice").attr('data-calculatedprice',localPrice);
                    if($('#status_vinduespudsning').attr('data-test') == "clear")
                    {
                        $('#status_vinduespudsning').attr('data-test','active').html('Udvendig pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    else
                    {
                        $('#status_vinduespudsning').append('<br>Udvendig pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
            
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusextraVindueUdvendigecalculatedprice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceVindueUdvendige").val(localPrice);
                    daekning = localPrice-parseFloat($('input[name=extraVindueUdvendige]').val().replace(",", "."));
                    $("#statusDaekningsbidragextraVindueUdvendigecalculatedprice").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
                }
                if(parseFloat($('input[name=extraVindueInterne]').val().replace(",", ".")) >= 0)
                {
                    color = "BA1616";
                    localPrice = Math.round((parseFloat($('input[name=extraVindueInterne]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                    calcPrice = localPrice;
                    $("#extraVindueInternecalculatedprice").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ","));
            
                    if(parseFloat($('#extraVindueInternecalculatedprice').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#extraVindueInternecalculatedprice').val().replace(",", "."));
                    }
                    else
                    {
                        $('#extraVindueInternecalculatedprice').val("");
                    }
                    $("#extraVindueInternecalculatedprice").attr('data-calculatedprice',localPrice);
                    if($('#status_vinduespudsning').attr('data-test') == "clear")
                    {
                        $('#status_vinduespudsning').attr('data-test','active').html('Intern pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    else
                    {
                        $('#status_vinduespudsning').append('<br>Intern pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusextraVindueInternecalculatedprice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceVindueInterne").val(localPrice);
                    daekning = localPrice-parseFloat($('input[name=extraVindueInterne]').val().replace(",", "."));
                    $("#statusDaekningsbidragextraVindueInternecalculatedprice").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
                }
                if(parseFloat($('input[name=extraVindueAfrensning]').val().replace(",", ".")) >= 0)
                {
                    color = "BA1616";
                    localPrice = Math.round((parseFloat($('input[name=extraVindueAfrensning]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                    calcPrice = localPrice;
                    $("#extraVindueAfrensningcalculatedprice").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ","));
                    if(parseFloat($('#extraVindueAfrensningcalculatedprice').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#extraVindueAfrensningcalculatedprice').val().replace(",", "."));
                    }
                    else
                    {
                        $('#extraVindueAfrensningcalculatedprice').val("");
                    }
                    $("#extraVindueAfrensningcalculatedprice").attr('data-calculatedprice',localPrice);
                    if($('#status_vinduespudsning').attr('data-test') == "clear")
                    {
                        $('#status_vinduespudsning').attr('data-test','active').html('Afrensning pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    else
                    {
                        $('#status_vinduespudsning').append('<br>Afrensning pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusextraVindueAfrensningcalculatedprice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceVindueAfrensning").val(localPrice);
                    daekning = localPrice-parseFloat($('input[name=extraVindueAfrensning]').val().replace(",", "."));
                    $("#statusDaekningsbidragextraVindueAfrensningcalculatedprice").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
                }
                if(parseFloat($('input[name=extraVindueAndet]').val().replace(",", ".")) >= 0)
                {
                    color = "BA1616";
                    localPrice = Math.round((parseFloat($('input[name=extraVindueAndet]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                    calcPrice = localPrice;
                    $("#extraVindueAndetcalculatedprice").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ","));
                    if(parseFloat($('#extraVindueAndetcalculatedprice').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#extraVindueAndetcalculatedprice').val().replace(",", "."));
                    }
                    else
                    {
                        $('#extraVindueAndetcalculatedprice').val("");
                    }
                    $("#extraVindueAndetcalculatedprice").attr('data-calculatedprice',localPrice);
                    if($('#status_vinduespudsning').attr('data-test') == "clear")
                    {
                        $('#status_vinduespudsning').attr('data-test','active').html('Andet pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    else
                    {
                        $('#status_vinduespudsning').append('<br>Andet pris: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    }
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusextraVindueAndetcalculatedprice").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceVindueAndet").val(localPrice);
                    daekning = localPrice-parseFloat($('input[name=extraVindueAndet]').val().replace(",", "."));
                    $("#statusDaekningsbidragextraVindueAndetcalculatedprice").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
                }
            }
        }

        //Reset values:
        var localPrice = 0;
        var localOmk = 0;
        var calcPrice = 0;
        var Prefix = "";
        var diff = 0;
        var daekning = 0;
        var color = "BA1616";
        $('#priceGulv').val(0);
        $('#status_gulv').html('Der er ikke valgt opgaver for gulv');
  
        //vindue
        if(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")) >= 0)
        {
            if(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")) >= 0)
            {
                localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")));
                localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvPolish]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
            }
            if(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")) >= 0)
            {
                localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")));
                localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOliering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
            }
            if(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")) >= 0)
            {
                localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")));
                localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
            }
            if(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")) >= 0)
            {
                localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")));
                localPrice =  localPrice+Math.round((parseFloat($('input[name=extraGulvPolering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
            }
            if(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")) >= 0)
            {
                localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")));
                localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
            }
    
    
            if(localPrice != 0)
            {
                calcPrice = localPrice;
                $("#calculatedpriceGulv").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") );
            
                if(parseFloat($('#calculatedpriceGulv').val().replace(",", ".")) >= 0)
                {
                    localPrice = parseFloat($('#calculatedpriceGulv').val().replace(",", "."));
                }
                else
                {
                    $('#calculatedpriceGulv').val("");
                }
                $("#calculatedpriceGulv").attr('data-calculatedprice',localPrice);
            
                $('#status_gulv').html('<br>Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
            
            
            
                if(localPrice >= calcPrice)
                {
                    Prefix = "+";
                    diff = localPrice-calcPrice;
                    color = "46A31A";
                }
                else
                {
                    Prefix = "-";
                    diff = calcPrice-localPrice;
                }
                $("#statusCalculatedPriceGulv").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);

                $("#priceGulv").val(localPrice);
                daekning = localPrice-localOmk;
                $("#statusDaekningsbidragGulv").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",")+ "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
            
            
            }
            
        }

        function changecalculatedGulv()
        {
            //Reset values:
            var localPrice = 0;
            var localOmk = 0;
            var calcPrice = 0;
            var Prefix = "";
            var diff = 0;
            var daekning = 0;
            var color = "BA1616";
            $('#priceGulv').val(0);
            $('#status_gulv').html('Der er ikke valgt opgaver for gulv');
            //vindue
            if(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")) >= 0)
            {
                if(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")) >= 0)
                {
                    localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")));
                    localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvPolish]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                }
                if(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")) >= 0)
                {
                    localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")));
                    localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOliering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                }
                if(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")) >= 0)
                {
                    localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")));
                    localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                }
                if(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")) >= 0)
                {
                    localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")));
                    localPrice =  localPrice+Math.round((parseFloat($('input[name=extraGulvPolering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                }
                if(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")) >= 0)
                {
                    localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")));
                    localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
                }
                if(localPrice != 0)
                {
                    calcPrice = localPrice;
                    $("#calculatedpriceGulv").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") ); 
                    if(parseFloat($('#calculatedpriceGulv').val().replace(",", ".")) >= 0)
                    {
                        localPrice = parseFloat($('#calculatedpriceGulv').val().replace(",", "."));
                    }
                    else
                    {
                        $('#calculatedpriceGulv').val("");
                    }
                    $("#calculatedpriceGulv").attr('data-calculatedprice',localPrice);
                    $('#status_gulv').html('<br>Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
                    if(localPrice >= calcPrice)
                    {
                        Prefix = "+";
                        diff = localPrice-calcPrice;
                        color = "46A31A";
                    }
                    else
                    {
                        Prefix = "-";
                        diff = calcPrice-localPrice;
                    }
                    $("#statusCalculatedPriceGulv").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);
                    $("#priceGulv").val(localPrice);
                    daekning = localPrice-localOmk;
                    $("#statusDaekningsbidragGulv").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",")+ "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
                }
            }
        }

function changecalculatedGulv22()
{
    // alert('23 23 23 23 23 23 23 23 23');
	var localPrice = 0;
	var localOmk = 0;
	var calcPrice = 0;
	var Prefix = "";
	var diff = 0;
	var daekning = 0;
    var clean = 0;
	var color = "BA1616";
	$('#priceGulv').val(0);
	$('#status_gulv').html('Der er ikke valgt opgaver for gulv');
    @php 
    if($fetchCompany->member_ship == 'pro')
    {
    @endphp
        if(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').html('Polish: '+parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' kr.');   
        }
        else
        {
            clean++; 
        }
        if(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Oliebehandling: '+parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' kr.');
        }
        else
        {
            clean++; 
        }
        if(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Opskuring: '+parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' kr.');
        }
        else
        {
            clean++; 
        }
        if(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Polering: '+parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' kr.');
        }
        else
        {
            clean++; 
        }
        if(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Afrensning: '+parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' kr.');
        }
        else
        {
            clean++; 
        }
        if(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Fortjeneste: '+parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")).toFixed(2).replace(".", ",") +' %');
        }
        else
        {
            clean++; 
        }
    @php
    }
    @endphp

	//vindue
	if(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")) >= 0)
	{
		if(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")) >= 0)
		{
			localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")));
			localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvPolish]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
		}
		if(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")) >= 0)
		{
			localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")));
			localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOliering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
        }
		if(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")) >= 0)
    	{
			localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")));
			localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
        }
		if(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")) >= 0)
		{
			localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")));
			localPrice =  localPrice+Math.round((parseFloat($('input[name=extraGulvPolering]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
        }
		if(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")) >= 0)
		{
			localOmk = localOmk + Math.round(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")));
			localPrice = localPrice+ Math.round((parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", "."))*(1+(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."))/100))) * 100) / 100;
        }
    
    
		if(localPrice != 0)
		{
			calcPrice = localPrice;
      
			$("#calculatedpriceGulv").attr('placeholder',parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") );
      
			if(parseFloat($('#calculatedpriceGulv').val().replace(",", ".")) >= 0)
			{
				localPrice = parseFloat($('#calculatedpriceGulv').val().replace(",", "."));
			}
			else
			{
				$('#calculatedpriceGulv').val("");
			}
            $("#calculatedpriceGulv").attr('data-calculatedprice',localPrice);
            @php
            if($fetchCompany->member_ship == 'pro')
            {
            @endphp
                $('#status_gulv').append('<br>Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
            @php 
            }
            else
            {
            @endphp
            $('#status_gulv').html('Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
            @php 
            } 
            @endphp
			if(localPrice >= calcPrice)
			{
				Prefix = "+";
				diff = localPrice-calcPrice;
				color = "46A31A";
			}
			else
			{
				Prefix = "-";
				diff = calcPrice-localPrice;
			}
			$("#statusCalculatedPriceGulv").text(Prefix + " " + parseFloat(Math.round(diff * 100) / 100).toFixed(2).replace(".", ",")  +" kr").css('color',color);

			$("#priceGulv").val(localPrice);
			daekning = localPrice-localOmk;
			$("#statusDaekningsbidragGulv").text('Dækningsbidrag: '+parseFloat(Math.round(daekning * 100) / 100).toFixed(2).replace(".", ",")+ "kr. (" + Math.round((daekning/localPrice*100) * 100) / 100 + ") %");
      
      
		}
    
	}

    // console.log(parseFloat($('#calculatedpriceGulv').val()));

    if(clean == 6) 
    {
        if($('#calculatedpriceGulv').val() == '' || $('#calculatedpriceGulv').val() == undefined || isNaN($('#calculatedpriceGulv').val()))
        {
            // $('input[name=extraGulvAfrensning]').val(0);
            $('#calculatedpriceGulv').attr('placeholder', '0').removeAttr('data-calculatedprice');
            $("#statusCalculatedPriceGulv").text('').removeAttr('style');
            $("#statusDaekningsbidragGulv").text('');
        }
    }
}

        $(document).on('change', '.changecalculatedVindue', function() {
            changecalculatedVindue();
        });

        $(document).on('change', '.changecalculatedGulv', function() {
            // changecalculatedGulv();
            changecalculatedGulv22();
        });


        //Gulv
        var localPrice = 0;
        var calcPrice = 0;
        var Prefix = "";
        var diff = 0;
        var daekning = 0;

        
        $('#priceHoved').val(0);
        $('#status_hoved').html('Der er ikke valgt hovedrengøring').attr('data-test','clear');


        //Hovedrengøring


        $(document).on('change', '.changecalculated', function() {
            update_sum();
            // calculateMateriale();
            // calculateMateriale2();
            calculateIndexregulering();

        });


        function make_dd(call = 0)
        {
            var start = 0;
            var base = "xxx";
            var localVal = 0;
            var localElement = 0;
            if(parseInt($("#hverdageBase").val())%1 == 0)
            {
                base = parseInt($("#hverdageBase").val());
            }
            else if($("#hverdageBase").val() == "I")
            {
                base = parseInt(49);
            }
  
            $( ".hverdag" ).each(function( ) {
                localVal = $(this).val();
                localElement = $(this);
                data_localid = localElement.attr('data-localid');
                // console.log('AAA ==== '+data_localid);
                $(this).find('option').each(function() {
                    $(this).remove();
                });
                $( "#hiddenList > option" ).each(function( ){
                    if($(this).val() == "xxx")
                    {
                        localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
                    }
                    else if(($(this).val() <= base && parseInt($(this).val())%1 == 0) && base != "xxx")
                    {
                        localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
                    }
                    else
                    if(($(this).val() >= 112 && $(this).val() <= 176 && parseInt($(this).val())%1 == 0) && base != "xxx")
					{
						localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
					}
        
                });
      
                // if((localVal >= base && localVal > 175 ) || base == "xxx")
                if((localVal >= base && localVal < 112 ) || base == "xxx")
			    {
                    //Her vi fixer tiden
                    var sel_hverdag = '';
                    if(base == 1)
                    {
                        $(this).val(1);
                        sel_hverdag = 1;
                    }
                    else if(base == 6)
                    {
                        $(this).val(3);
                        sel_hverdag = 3;
                    }
                    else if(base == 15)
                    {
                        $(this).val(8);
                        sel_hverdag = 8;
                    }
                    else if(base == 29)
                    {
                        $(this).val(17);
                        sel_hverdag = 17;
                    }
                    else if(base == 49)
                    {
                        $(this).val(31);
                        sel_hverdag = 31;
                    }
                    else if(base == 76)
                    {
                        $(this).val(51);
                        sel_hverdag = 51;
                    }
                    else if(base == 111)
                    {
                        $(this).val(78);
                        sel_hverdag = 78;
                    }
                    else
                    {
                        $(this).val(base);
                        sel_hverdag = base;
                    }
                    @php
                    if($fetchCompany->member_ship == 'pro')    
                    {
                    @endphp
                        if(call == 1)
                        {
                            var id = $(this).attr('data-localid');
                            // console.log('One ===== '+id);
                            selectedUgeORDage(id, 0, 1);
                            var lokaleid =  $('#row_'+id).attr('data-id');
                            var hiddenSmallSvgfield = '';
                            $('#hiddenSmallSvgfield_'+id).val('');
                            $('#lokalerDay_'+id).val(undefined);
                            modifiedProgramCode(lokaleid, sel_hverdag, hiddenSmallSvgfield, id);
                        }
                    @php
                    }
                    @endphp
        
                }
                else
                {
                    $(this).val(localVal);
                    @php
                    if($fetchCompany->member_ship == 'pro')    
                    {
                    @endphp
                        if(call == 1)
                        {
                            // console.log('Two');
                            var id = $(this).attr('data-localid');
                            // console.log('Two ====== '+id);
                            selectedUgeORDage(id, 0);
                            var lokaleid =  $('#row_'+id).attr('data-id');
                            var sel_hverdag = localVal;
                            var hiddenSmallSvgfield = $('#hiddenSmallSvgfield_'+id).val();
                            modifiedProgramCode(lokaleid, sel_hverdag, hiddenSmallSvgfield, id);
                        }
                    @php
                    }
                    @endphp
                }
                
                if($(".hverdag").length == 2)
                {
                    if(base == 1)
                    {
                        $(".hverdag").val("1");
                    }
                    else if(base == 6)
                    {
                        $(".hverdag").val("3");
                    }
                    else if(base == 15)
                    {
                        $(".hverdag").val("8");
                    }
                    else if(base == 29)
                    {
                        $(".hverdag").val("17");
                    }
                    else if(base == 49)
                    {
                        $(".hverdag").val("31");
                    }
                    else if(base == 76)
                    {
                        $(".hverdag").val("51");
                    }
                    else if(base == 111)
                    {
                        $(".hverdag").val("78");
                    }
                    else
                    {
                        $(".hverdag").val(base);
                    }
      
                }
                else
                {
                    if(base == 1)
                    {
                        $(".hverdag_lokaltid").val("1");
                    }
                    else if(base == 6)
                    {
                        $(".hverdag_lokaltid").val("3");
                    }
                    else if(base == 15)
                    {
                        $(".hverdag_lokaltid").val("8");
                    }
                    else if(base == 29)
                    {
                        $(".hverdag_lokaltid").val("17");
                    }
                    else if(base == 49)
                    {
                        $(".hverdag_lokaltid").val("31");
                    }
                    else if(base == 76)
                    {
                        $(".hverdag_lokaltid").val("51");
                    }
                    else if(base == 111)
                    {
                        $(".hverdag_lokaltid").val("78");
                    }
                    else
                    {
                        $(".hverdag_lokaltid").val(base);
                    }
                }
            @php
            if($fetchCompany->member_ship == 'pro')    
            {
            @endphp
            if(call == 0)
            {
                selectedUgeORDage(data_localid, call);
            }
            @php 
            }
            @endphp
                
            });
            if(call == 0)
            {
                update_allLines();
            }
        }
        $(document).on('blur', '#txttitel', function() {
            var tilbudId = $('#tilbudId').val();  
            
                var txttitel = $('#txttitel').val();
                var kunde_select = $('#kunde_select').val();

                var kundeNewOrOld = $('#kundeNewOrOld').val();
                var firma = $('input[name="firma"]').val();
                var cvr = $('input[name="cvr"]').val();
                var adresse = $('input[name="adresse"]').val();
                var postnummer = $('input[name="postnummer"]').val();
                var by = $('input[name="by"]').val();
                var telefon = $('input[name="telefon"]').val();
                var email = $('input[name="email"]').val();
                var kontaktperson = $('input[name="kontaktperson"]').val();

                var selStatus = $('#selstatus').val();
                var hverdageBase = $('#hverdageBase').val(); 
                var selSkabelon = $("#skabelon").val();
                var selSkabelon = $("#skabelon").val();
                $.post(
                        '{{ secure_url("/tilbud/insertTempTilbud") }}',
                        {
                            tilbudType : 'C',
                            _token : '{{ csrf_token() }}',
                            tilbud_id : tilbudId,
                            txttitel : txttitel,
                            kunde_select : kunde_select,
                            kundeNewOrOld : kundeNewOrOld,
                            firma : firma,
                            cvr : cvr,
                            adresse : adresse,
                            postnummer : postnummer,
                            by : by,
                            telefon : telefon,
                            email : email,
                            kontaktperson : kontaktperson,
                            selStatus : selStatus,
                            hverdageBase : hverdageBase,
                            skabelon: selSkabelon
                        },
                        function(data)
                        {
                            
                                response = data.split('__');
                                if(response[0] == '1' && response[1] == 'add')
                                {
                                    $('#tilbudId').val(response[2]);
                                }
                                else if(response[0] == '0')
                                {
                                    $('#txttitel').val(''); 
                                }
                                // $('#tilbudId').val();
                        }).fail(function(){
                            $('#txttitel').val('');
                            alert('6. Internal Server Error');
                        });
        });

        function make_ddd(){
            var rr = 0;
            var dataLocalid = '';
            var base = "xxx";
            var localVal = 0;
            var localElement = 0;
            var selected_day = '';
            let koderArray = [];
            if(parseInt($("#hverdageBase").val())%1 == 0)
            {
                base = parseInt($("#hverdageBase").val());
            }
            else if($("#hverdageBase").val() == "I")
            {
                base = parseInt(49);
            }
            selected_day = $('#hverdageBase  :selected').attr('hverdagebaseval');
            @foreach(@$koder as $index_koder=>$k)
                koderArray["<?=$k ?>"] = "<?=$index_koder ?>";
            @endforeach
            $( ".hverdag" ).each(function( ) {
                dataLocalid = '';
                localVal = '';
                let myArray = [];
                var replaceVal = '';
                var replaceSelectID = '';
                dataLocalid = $(this).attr('data-localid');
                // if(dataLocalid != 'lokaltid')
                // {
                    localElement = $(this);
                    rr++;
                    localVal = $('.hverdag_'+dataLocalid+' :selected').text().trim();
                    if(dataLocalid == 'lokaltid')
                    {
                        if(selected_day == '1')
                        {
                            replaceVal = '111';
                        }
                        else if(selected_day == '2')
                        {
                            replaceVal = '211';
                        }
                        else if(selected_day == '3')
                        {
                            replaceVal = '311';
                        }
                        else if(selected_day == '4')
                        {
                            replaceVal = '411';
                        }
                        else if(selected_day == '5')
                        {
                            replaceVal = '511';
                        }
                        else if(selected_day == '6')
                        {
                            replaceVal = '611';
                        }
                        else if(selected_day == '7')
                        {
                            replaceVal = '711';
                        }
                    }
                    else
                    {
                        myArray = localVal.split("");
                        replaceVal = localVal.replace(myArray[0], selected_day);
                        replaceVal = replaceVal.replace(myArray[0], selected_day);
                        replaceVal = replaceVal.replace(myArray[0], selected_day);
                        // console.log(rr+'::'+selected_day+'::'+dataLocalid+'::'+localVal+'::'+myArray[0]+'::'+replaceVal+'::'+koderArray[replaceVal]);
                        if(koderArray[replaceVal] == '' || koderArray[replaceVal] == undefined || koderArray[replaceVal] == NaN)
                        {
                            if(selected_day == '1')
                            {
                                replaceVal = '111';
                            }
                            else if(selected_day == '2')
                            {
                                replaceVal = '211';
                            }
                            else if(selected_day == '3')
                            {
                                replaceVal = '311';
                            }
                            else if(selected_day == '4')
                            {
                                replaceVal = '411';
                            }
                            else if(selected_day == '5')
                            {
                                replaceVal = '511';
                            }
                            else if(selected_day == '6')
                            {
                                replaceVal = '611';
                            }
                            else if(selected_day == '7')
                            {
                                replaceVal = '711';
                            }
                        } 
                    }                    
                    $(this).find('option').each(function() {
                        $(this).remove();
                    });
                    $( "#hiddenList > option" ).each(function( ){
                            if($(this).val() == "xxx")
                            {
                                localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
                            }
                            else 
                            if(($(this).val() <= base && parseInt($(this).val())%1 == 0) && base != "xxx")
                            {
                                localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
                            }
                            else
                            if(($(this).val() >= 112 && $(this).val() <= 175 && parseInt($(this).val())%1 == 0) && base != "xxx")
                            {
                                localElement.append($("<option></option>").attr("value",$(this).val()).text($(this).text()));
                            }
            
                    });
                    localElement.val(koderArray[replaceVal]);
                    var hiddenSmallSvgfield = '';
                    var lokaleid =  $('#row_'+dataLocalid).attr('data-id');
                    // if($('#hiddenSmallSvgfield_'+dataLocalid).val() == '' || $('#hiddenSmallSvgfield_'+dataLocalid).val() == undefined || $('#hiddenSmallSvgfield_'+dataLocalid).val() == NaN)
                    hiddenSmallSvgfield = '';
                    // else
                    //     hiddenSmallSvgfield = $('#hiddenSmallSvgfield_'+dataLocalid).val();
                    $('#hiddenSmallSvgfield_'+dataLocalid).val('');
                    $('#tilbud_msg2_'+dataLocalid).html('');
                    @if($fetchCompany->member_ship == 'pro')
                        selectedUgeORDage(dataLocalid, 1, 2);
                    @endif
                    if(dataLocalid != 'lokaltid')
                    {
                        modifiedProgramCode(lokaleid, koderArray[replaceVal], hiddenSmallSvgfield, dataLocalid);
                    }
                // }
            });
        }
       
        $(document).on('change', '#hverdageBase', function() { 
            // console.log('IIIIIIIIIIIIIIIIIIIIIIIIIIIIIIII');
            make_ddd();
            // make_dd(1);
            // update_allLines('Third');
            var tilbudId = $('#tilbudId').val();  
            
                var txttitel = $('#txttitel').val();
                var kunde_select = $('#kunde_select').val();
                var selStatus = $('#selstatus').val();
                var hverdageBase = $('#hverdageBase').val();
                var selSkabelon = $("#skabelon").val();

                var kundeNewOrOld = $('#kundeNewOrOld').val();
                var firma = $('input[name="firma"]').val();
                var cvr = $('input[name="cvr"]').val();
                var adresse = $('input[name="adresse"]').val();
                var postnummer = $('input[name="postnummer"]').val();
                var by = $('input[name="by"]').val();
                var telefon = $('input[name="telefon"]').val();
                var email = $('input[name="email"]').val();
                var kontaktperson = $('input[name="kontaktperson"]').val();
                $.post(
                        '{{ secure_url("/tilbud/insertTempTilbud") }}',
                        {
                            tilbudType : 'C',
                            _token : '{{ csrf_token() }}',
                            tilbud_id : tilbudId,
                            txttitel : txttitel,
                            kunde_select : kunde_select,
                            kundeNewOrOld : kundeNewOrOld,
                            firma : firma,
                            cvr : cvr,
                            adresse : adresse,
                            postnummer : postnummer,
                            by : by,
                            telefon : telefon,
                            email : email,
                            kontaktperson : kontaktperson,
                            selStatus : selStatus,
                            hverdageBase : hverdageBase,
                            skabelon: selSkabelon
                        },
                        function(data)
                        {
                            response = data.split('__');
                            if(response[0] == '1' && response[1] == 'add')
                            {
                                $('#tilbudId').val(response[2]);
                            }
                            else if(response[0] == '0')
                            {
                                $('#hverdageBase').val('xxx'); 
                            }
                            // $('#tilbudId').val();
                            
                        }).fail(function(){
                            $('#hverdageBase').val('xxx');
                            alert('7. Internal Server Error');
                        });
            
        });
        $(document).on('change', '.block', function() {
                var val = $(this).val();
                if(val == '1')
                {
                    $('#extraTidsforbrug').prop("disabled", true);
                    $('#extraTimepris').prop("disabled", true);
                    $('#extraFortjenesteHovedrengoring2').prop("disabled", true);
                    $('#extraCalculatedHovedrengoring2').prop("disabled", true);
                    // $('#extraTidsforbrug').val('');
                    // $('#extraTimepris').val('');
                    // $('#extraFortjenesteHovedrengoring2').val('');
                    // $('#extraCalculatedHovedrengoring2').val('');
                    // $('#extraCalculatedHovedrengoring2').attr('placeholder', '');
                    // $('#statusDaekningsbidraghovedrengoring2').html('');
                    // $('#statusDaekningsbidraghovedrengoring2').hide();

                    $('#extraAntalKvadratmeter').prop("disabled", false);
                    $('#extraKvadratmeterPris').prop("disabled", false);
                    $('#extraFortjenesteHovedrengoring1').prop("disabled", false);
                    $('#extraCalculatedHovedrengoring1').prop("disabled", false);
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    $('#extraHoved').val('');

                    var counter_error = 0;
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    if(parseInt($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0 && $('#extraAntalKvadratmeter').val() != undefined && $('#extraAntalKvadratmeter').val() != NaN && $('#extraAntalKvadratmeter').val() != '')
                    {
                        var extraAntalKvadratmeter = parseFloat($('#extraAntalKvadratmeter').val().replace(",", "."));
                        var extraAntalKvadratmeter_val = parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>');
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraAntalKvadratmeter = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    if(parseInt($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0 && $('#extraKvadratmeterPris').val() != undefined && $('#extraKvadratmeterPris').val() != NaN && $('#extraKvadratmeterPris').val() != '')
                    {
                        var extraKvadratmeterPris = parseFloat($('#extraKvadratmeterPris').val().replace(",", "."));
                        var extraKvadratmeterPris_val = parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.');
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraKvadratmeterPris = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    if(parseInt($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring1').val() != undefined && $('#extraFortjenesteHovedrengoring1').val() != NaN && $('#extraFortjenesteHovedrengoring1').val() != '')
                    {
                        var extraFortjenesteHovedrengoring1 = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", "."));
                        var extraFortjenesteHovedrengoring1_val = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%');    
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraFortjenesteHovedrengoring1 = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    var localPrice = 0;
                    var localOmk = 1;
                    var calcPrice = 0;
                    var Prefix = "";
                    var diff = 0;
                    var daekning = 0;
                    var color = "BA1616";

                    if(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")) >= 0)
                    {

                        // $('#extraCalculatedHovedrengoring1').val("");
                        if(parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0)
                        {
                            localOmk = localOmk * Math.round( parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")));

                        }
                        if(parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")) >= 0)
                        {
                            localOmk = localOmk * Math.round( parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")));

                        }
                        localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")))/ 100);
                        localPrice = localOmk + localPrice; 
                        if(localPrice != 0)
                        {
                            calcPrice = localPrice;
                            $("#extraCalculatedHovedrengoring1").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                            
                            if(parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", ".")) >= 0)
                            {
                                localPrice = parseFloat($('#extraCalculatedHovedrengoring1').val().replace(",", "."));
                            }
                            else
                            {
                                $('#extraCalculatedHovedrengoring1').val("");
                            }

                            $("#extraCalculatedHovedrengoring1").attr('data-calculatedprice',localPrice);
                            $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                            $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                            
                            if(localPrice >= calcPrice)
                            {
                                Prefix = "+";
                                diff = localPrice-calcPrice;
                                color = "46A31A";
                            }
                            else
                            {
                                Prefix = "-";
                                diff = calcPrice-localPrice;
                            }

                            $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                            
                            daekning = localPrice-localOmk;

                            $("#statusDaekningsbidraghovedrengoring1").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();

                            // console.log('YYYYYYYYYYYYYY ==== '+ localPrice);
                        }
                        
                    }
                    if(counter_error == 0)
                    {
                        // console.log('22222 - 22222222');
                        $('#extraCalculatedHovedrengoring1').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                        $('#extraHoved').val('');
                        Prefix = "+";
                        diff = 0;
                        color = "46A31A";
                        $("#result_hovedrengoring1").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        $("#statusDaekningsbidraghovedrengoring1").hide();
                    }
                    if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                    {
                        $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    }
                }
                else
                {
                    $('#extraAntalKvadratmeter').prop("disabled", true);
                    $('#extraKvadratmeterPris').prop("disabled", true);
                    $('#extraFortjenesteHovedrengoring1').prop("disabled", true);
                    $('#extraCalculatedHovedrengoring1').prop("disabled", true);
                    // $('#extraAntalKvadratmeter').val('');
                    // $('#extraKvadratmeterPris').val('');
                    // $('#extraFortjenesteHovedrengoring1').val('');
                    // $('#extraCalculatedHovedrengoring1').val('');
                    // $('#extraCalculatedHovedrengoring1').attr('placeholder', '');
                    // $('#statusDaekningsbidraghovedrengoring1').html('');
                    // $('#statusDaekningsbidraghovedrengoring1').hide();

                    $('#extraTidsforbrug').prop("disabled", false);
                    $('#extraTimepris').prop("disabled", false);
                    $('#extraFortjenesteHovedrengoring2').prop("disabled", false);
                    $('#extraCalculatedHovedrengoring2').prop("disabled", false);
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    $('#extraHoved').val('');

                    var counter_error = 0;
                    $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    if(parseInt($('#extraTidsforbrug').val().replace(",", ".")) >= 0 && $('#extraTidsforbrug').val() != undefined && $('#extraTidsforbrug').val() != NaN && $('#extraTidsforbrug').val() != '')
                    {
                        var extraTidsforbrug = parseFloat($('#extraTidsforbrug').val().replace(",", "."));
                        var extraTidsforbrug_val = parseFloat($('#extraTidsforbrug').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>Tidsforbrug: '+extraTidsforbrug_val+' timer');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraTidsforbrug = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    if(parseInt($('#extraTimepris').val().replace(",", ".")) >= 0 && $('#extraTimepris').val() != undefined && $('#extraTimepris').val() != NaN && $('#extraTimepris').val() != '')
                    {
                        var extraTimepris = parseFloat($('#extraTimepris').val().replace(",", "."));
                        var extraTimepris_val = parseFloat($('#extraTimepris').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('Timepris: '+extraTimepris_val+' kr.');
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraTimepris = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    if(parseInt($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0 && $('#extraFortjenesteHovedrengoring2').val() != undefined && $('#extraFortjenesteHovedrengoring2').val() != NaN && $('#extraFortjenesteHovedrengoring2').val() != '')
                    {
                        var extraFortjenesteHovedrengoring2 = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", "."));
                        var extraFortjenesteHovedrengoring2_val = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")).toFixed(2).replace(".", ",");
                        // $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                        if($('#status_hovedrengoring').html() != '' && $('#status_hovedrengoring').html() != 'Der er ikke valgt opgave for hovedrengøring' && $('#status_hovedrengoring').html() != undefined && $('#status_hovedrengoring').html() != NaN )
                        {
                            $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                        }
                        else
                        {
                            $('#status_hovedrengoring').html('Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
                        }
                        counter_error = counter_error + 1;
                    }
                    else
                    {
                        var extraFortjenesteHovedrengoring2 = 0;
                        $('#status_hovedrengoring').append('');
                    }
                    var localPrice = 0;
                    var localOmk = 1;
                    var calcPrice = 0;
                    var Prefix = "";
                    var diff = 0;
                    var daekning = 0;
                    var color = "BA1616";
                    if(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")) >= 0)
                    {
                        // $('#extraCalculatedHovedrengoring2').val("");
                        if(parseFloat($('#extraTidsforbrug').val().replace(",", ".")) >= 0)
                        {
                            localOmk = localOmk * Math.round( parseFloat($('#extraTidsforbrug').val().replace(",", ".")));
                        }
                        if(parseFloat($('#extraTimepris').val().replace(",", ".")) >= 0)
                        {
                            localOmk = localOmk * Math.round( parseFloat($('#extraTimepris').val().replace(",", ".")));
                        }
                        localPrice = localOmk * (Math.round(parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")))/ 100);
                        localPrice = localOmk + localPrice; 
                        if(localPrice != 0)
                        {
                            calcPrice = localPrice;
                            $("#extraCalculatedHovedrengoring2").attr('placeholder', parseFloat(localPrice).toFixed(2).replace(".", ","));
                            
                            if(parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", ".")) >= 0)
                            {
                                localPrice = parseFloat($('#extraCalculatedHovedrengoring2').val().replace(",", "."));
                            }
                            else
                            {
                                $('#extraCalculatedHovedrengoring2').val("");
                            }

                            $("#extraCalculatedHovedrengoring2").attr('data-calculatedprice',localPrice);
                            $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                            $('#status_hovedrengoring').append('<br>Pris for hovedrengøring vask: '+localPrice.toFixed(2).replace(".", ",") +' kr.');
                            if(localPrice >= calcPrice)
                            {
                                Prefix = "+";
                                diff = localPrice-calcPrice;
                                color = "46A31A";
                            }
                            else
                            {
                                Prefix = "-";
                                diff = calcPrice-localPrice;
                            }

                            $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                            
                            daekning = localPrice-localOmk;

                            $("#statusDaekningsbidraghovedrengoring2").text('Dækningsbidrag: '+parseFloat(daekning).toFixed(2).replace(".", ",")+ "kr. (" + ((daekning/localPrice)*100).toFixed(2).replace(".", ",") + ") %").show();


                            
                        }
                    }
                    if(counter_error == 0)
                    {
                        // console.log('3333333 - 3333333');
                        $('#extraCalculatedHovedrengoring2').val('').removeAttr("placeholder").removeAttr("data-calculatedprice"); 
                        $('#extraHoved').val('');
                        Prefix = "+";
                        diff = 0;
                        color = "46A31A";
                        $("#result_hovedrengoring2").text(Prefix + " " + diff.toFixed(2).replace(".", ",")  +" kr").css('color',color);
                        $("#statusDaekningsbidraghovedrengoring2").hide();
                    }
                    if($('#status_hovedrengoring').html() == '' || $('#status_hovedrengoring').html() == undefined || $('#status_hovedrengoring').html() == NaN )
                    {
                        $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                    }
                }
        });
        $(document).on('change', '#calculatedprice', function() {
            update_livechangePrice(); 
        });
        $(document).on('click', '#makeNewKunde ', function() {
            $("#kundeNewOrOld").val('kundeNew');
            $("#kundeOld").slideUp('slow');
            $("#kundeNew ").slideDown('slow');
        });

        $(document).on('click', '#selectOldKunde ', function() {
            $("#kundeNewOrOld").val('kundeOld');
            $("#kundeOld").slideDown('slow');
            $("#kundeNew ").slideUp('slow');
        });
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
            $('#statusMedarbjederOmk_field').val(Math.round(kr * 100) / 100);
        }
        function update_medarbejderomkostningSimpleCalculate()
        {
            // alert('25 25 25 25 25 25 25 25 25');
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
        
            $('#statusMedarbjederOmk_field').val(Math.round(kr * 100) / 100);
        }
        $(document).on('change', 'input[name=loentillaeg]', function() {
            update_medarbejderomkostning();
        });
        $(document).on('change', 'input[name=medarbjeder]', function() {
            update_medarbejderomkostning();
        });
        $(document).keypress(function(evt) {
            //Deterime where our character code is coming from within the event
            var charCode = evt.charCode || evt.keyCode;
            if(charCode  == 13 && evt.which == 13 && evt.target.nodeName != "TEXTAREA") 
                return false;
        });
        $(document).ready(function() {
            update_documentlist();
            update_medarbejderomkostning();
            // $('#need_lokalekode').hide();
            //update_sum(); 
            var timeloen =$('input[name=timeloen]').val();
            var loentillaeg =$('input[name=loentillaeg]').val();
            var materiale =$('input[name=materiale]').val();
            var medarbjeder =$('input[name=medarbjeder]').val();
            var aften =$('input[name=aften]').val();
            var nat =$('input[name=nat]').val();
            var weekend =$('input[name=weekend]').val();
            $('.datepicker').datepicker({
                format: 'dd-mm-yyyy',
                weekStart: 1,
            });
            $('#opret_tilbud').dumbFormState({ 
                persistPasswords : false, // default is false, recommended to NOT do this
                persistLocal : false, // default is false, persists in sessionStorage or to localStorage
                skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
                autoPersist : true, // true by default, false will only persist on form submit
            });

            //  NOTE:
            // dumbFormState null every form value (HTML), These values are from the DB; Re Assigning them
            $('input[name=timeloen]').val(timeloen);
            $('input[name=loentillaeg]').val(loentillaeg);
            $('input[name=materiale]').val(materiale);
            $('input[name=medarbjeder]').val(medarbjeder);
            $('input[name=aften]').val(aften);
            $('input[name=nat]').val(nat);
            $('input[name=weekend]').val(weekend);

            make_dd();
            update_allLines();
            changecalculatedVindue();
            changecalculatedGulv();


            var obj, i, j, hverdag, lokaletype, kvm, procent, floortype, floorcode, bemaerkning, lokalebetegnelse;
            var opret_key = "";
            for (var key in db) {
                if (key.indexOf('opret') >= 0) {
                var opret_key = key;
                }
            }

            if (opret_key.indexOf('opret') >= 0) 
            {
            
                var dbkey = $.parseJSON(db[opret_key]);

                for(i = 0; i < dbkey.length; i++) 
                {

                    obj = dbkey[i];
                    //console.log(obj);
                    if (obj.selector.indexOf("lokalebetegnelse[") > 0 && obj.selector.indexOf("lokalebetegnelse[lokaltid]") < 0) {
                        lokalebetegnelse = obj.val;
                    };

                    if (obj.selector.indexOf("hverdag[") > 0 && obj.selector.indexOf("hverdag[lokaltid]") < 0) {
                        hverdag = obj.val;
                    };

                    if (obj.selector.indexOf("lokaletype[") > 0 && obj.selector.indexOf("lokaletype[lokaltid]") < 0) {
                        lokaletype = obj.val;
                    };

                    if (obj.selector.indexOf("kvm[") > 0 && obj.selector.indexOf("kvm[lokaltid]") < 0) {
                        kvm = obj.val;
                    };

                    if (obj.selector.indexOf("procent[") > 0 && obj.selector.indexOf("procent[lokaltid]") < 0) {
                        procent = obj.val;
                    };

                    if (obj.selector.indexOf("floortype[") > 0 && obj.selector.indexOf("floortype[lokaltid]") < 0) {
                        floortype = obj.val;
                    };

                    if (obj.selector.indexOf("floorcode[") > 0 && obj.selector.indexOf("floorcode[lokaltid]") < 0) {
                        floorcode = obj.val;
                    };

                    if (obj.selector.indexOf("bemaerkning[") > 0 && obj.selector.indexOf("bemaerkning[lokaltid]") < 0) {
                        bemaerkning = obj.val;
                    };

                    if(typeof lokalebetegnelse !== "undefined" && typeof hverdag !== "undefined" && typeof lokaletype !== "undefined" && typeof kvm !== "undefined" && typeof procent !== "undefined" && typeof floortype !== "undefined" && typeof floorcode !== "undefined" && typeof bemaerkning !== "undefined") 
                    {
                        // add_new_line(lokalebetegnelse, lokaletype, kvm, hverdag, procent, floortype, floorcode, bemaerkning);
                        // lokalebetegnelse, hverdag, lokaletype, kvm, procent, floortype, floorcode, bemaerkning = undefined;
                    }
                }
            } 
            else 
            {
                //dublicateLine('lokaltid');
                // add_new_line("Aktivitetsrum", 26, "0,00", "xxx", "100", "", '00'+1, "");
            };

            // $('#opret_tilbud').submit(function(e) { alert('fdd');
            //     $('#opret_tilbud').dumbFormState('remove');
            //     remove_all = window.setTimeout(function(){ $('#opret_tilbud').dumbFormState('remove'); }, 250);
            // });
            $('#opret_tilbud').submit(function(e) { 
 
                // Perform validation
                if (validateForm()) { 
                    // If validation passes, disable the submit button
                    $('input[type="submit"]').prop('disabled', true);
                } else {
                    // If validation fails, prevent form submission
                    e.preventDefault();
                }

                $('#opret_tilbud').dumbFormState('remove');
                remove_all = window.setTimeout(function(){ 
                    $('#opret_tilbud').dumbFormState('remove'); 
                }, 250);
            });

            update_allLines();
        });
        function  DragSelect(dataT) 
        {  
                      
            $.ajax({
                type:"POST",
                url: "{{secure_url('tilbud/template')}}/"+dataT,
                data: { _token : '{{ csrf_token() }}' },
                success:function(data){  
                    $('#dasisydelse_facility_service').hide();
                    $('#show_hide').hide();
                    $('#hide_show').hide();
                    $('#rengo_container').hide();
                    $('#landsdaekkende_aftaler_container').hide();
                    $('#simpel_container').hide();
                    $('#udvidet_container').hide();
                    $('#facility_service_container').hide();

                    str = data.replace(/\s+/g, '');
                    if(str=='pre')
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#show_hide').hide();
                        $('#hide_show').show();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        $('#facility_service_container').hide();
                        
                        $('ul.droptrue li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='rengo')
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#show_hide').hide();
                        $('#hide_show').hide();
                        $('#rengo_container').show();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        $('#facility_service_container').hide();
                        $('ul.droptrue_cus_smp_new li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='landsdaekkende_aftaler')
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').show();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        $('#facility_service_container').hide();
                        var val = 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser';
                        $("#dokumenterSorted_cus_smp_new").val(val);
                        $('#dokumenterSorted_cus').val(val);
                        $('ul.droptrue_cus_landsdaekkende li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='simpel')
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#simpel_container').show();
                        $('#facility_service_container').hide();
                        var val = 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_ydelser';
                        $("#dokumenterSorted_cus_smp_new").val(val); 
                        $('#dokumenterSorted_cus').val(val);
                        $('ul.droptrue_cus_simpel li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    
                    }
                    else if(str=='udvidet')
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#udvidet_container').show();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#facility_service_container').hide();
                        
                        var val = 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser';
                        $("#dokumenterSorted_cus_smp_new").val(val);
                        $('#dokumenterSorted_cus').val(val);
                        $('ul.droptrue_cus_udvidet li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                        
                    
                    }
                    else if(str=='facility_service')
                    {  
                        var text_incremented = $('#status').html();

                        // extract number after "Der er"
                        var match = text_incremented.match(/Der er\s+(\d+)/);

                        var value_incremented = match ? parseInt(match[1]) : 0;
                        
                        $('#dasisydelse_facility_service').show();
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        $('#facility_service_container').show();
                        var val = 'skab_forside,skab_index,skab_intro,skab_profil,skab_hotline2,skab_rengoring,skab_servicecenter,skab_hotline,skab_nservice,skab_hotline3,skab_serviceplanejendomsservice,skab_serviceplanvintertjeneste,skab_serviceaftalefacility,skab_kviltest,skab_miljo,skab_personal,skab_ydelser';
                        $("#dokumenterSorted_cus_smp_new").val(val);
                        $('#dokumenterSorted_cus').val(val);
                        $('ul.droptrue_cus_facility_service li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else
                    {
                        $('#dasisydelse_facility_service').hide();
                        $('#show_hide').show();
                        $('#hide_show').hide();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        
                        $('ul.droptrue_cus li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                        
                    }
                    var doc = '';
                    @foreach($dokumenter as $d)
                        doc = doc+'<li class="ui-state-highlight finger btn-info btn-sm" data-type="dokument" data-id="{{  $d->id }}" id="doc_{{  $d->id }}">{{ $d->titel }}</li>';
                    @endforeach
                    $('#sortable2').html(doc);
                }
            });
        }
        function updateFloorType()
        {
            var rowsAvailable = $("#rowVal").attr("floor-values");
            var typesAvailable = $("#rowVal").attr("floor-type-values");
            var rowArray = rowsAvailable.split(',');
            var ftype;
            var ftsAr = new Array();
            $('.floortype').map(function() { 
                if($(this).attr('data-localid') != null)
                {
                    var index = $(this).attr('data-localid');
                    var floortype = $(this).val();
                    if(!ftsAr[floortype])
                    {
                        ftsAr[floortype] = new Array();
                        ftsAr[floortype] = 1;
                    }
                    else
                    {
                        ftsAr[floortype] = ftsAr[floortype] + 1;
                    }
                    if(eval(ftsAr[floortype]) < 10)
                        $('#floorcode_'+index).val('00'+ftsAr[floortype]); 
                    else if(eval(ftsAr[floortype]) < 100)
                        $('#floorcode_'+index).val('0'+ftsAr[floortype]);
                    else
                        $('#floorcode_'+index).val(ftsAr[floortype]);
                }
            });
        }

        function convertUpperCase(field)
        {
            var val = $(field).val().toUpperCase();
            $(field).val(val);
        }

        function convertIntoNumber(val)
        {
            if(val != '' && val != null && val != undefined)
            {
                var passValLen = val.length;
                var passValArray = val.split('');
                var num = '';
                var passValString = 0;
                for(i = 0; i < passValLen; i++)
                {
                    if(passValArray[i] != 0 || passValString == 1)
                    {
                        num += passValArray[i];
                        passValString = 1;
                    }
                }
                return eval(num);
            }
            else
            {
                return 0;
            }
        }

        function updateFloorCodes(codeRowId, notUsed = 0) 
        {
            var rowsAvailable = $("#rowVal").attr("floor-values");
            var typesAvailable = $("#rowVal").attr("floor-type-values");
            var rowArray = rowsAvailable.split(',');
            var ftype;

            var passVal = $('#floorcode_'+codeRowId).val();
            var passTypeVal = $('#floortype_'+codeRowId).val();
            var num = convertIntoNumber(passVal);

            var valAr = 0;
            var ftsAr = new Array();
            var startManage = 0;
            var postArray = {};

            $('.floortype').map(function() {
                if($(this).attr('data-localid') != null)
                {
                    var index = $(this).attr('data-localid');
                    var floortype = $(this).val();

                    if(index == codeRowId)
                    {
                        ftsAr[floortype] = num;
                        startManage = 1;
                        if(valAr != 0)
                        {
                            var pval = convertIntoNumber(valAr);
                            if(pval >= num)
                            {
                                alert('Nummeret skal indtastes større end fra forrige nummer');
                                ftsAr[floortype] = pval+1;
                            }
                        }
                    }
                    else
                    {
                        if(!ftsAr[floortype])
                        {
                            ftsAr[floortype] = new Array();
                            ftsAr[floortype] = 1;
                        }
                        else
                        {
                            ftsAr[floortype] = ftsAr[floortype] + 1;
                        }
                        if(passTypeVal == floortype)
                        {
                            valAr = $('#floorcode_'+index).val();
                        }
                    }
                    if(startManage == 1)
                    {
                        if(passTypeVal == floortype)
                        {
                            if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
                            {
                                ftsAr[floortype] = 1;
                            }
                            if(eval(ftsAr[floortype]) < 10)
                                $('#floorcode_'+index).val('00'+ftsAr[floortype]); 
                            else if(eval(ftsAr[floortype]) < 100)
                                $('#floorcode_'+index).val('0'+ftsAr[floortype]);
                            else
                                $('#floorcode_'+index).val(ftsAr[floortype]);

                            if(index != 'lokaltid')
                            {
                                postArray[index] = $('#floorcode_'+index).val();
                            }
                        }
                    }
                }
            });
            if(notUsed == 0)
            {
                // console.log('Call function code');
                // console.log('6. modifiedTilbudLokler');
                modifiedTilbudLokler(codeRowId, 0, '', updateline=1, 1);
                // savedTilbudLokler(codeRowId, 0, '', updateline=1);
            }
            var tilbudId = $('#tilbudId').val();
            var foreditId = $('#foredit_id').val();
            json_postArray = JSON.stringify(postArray);
            $.post("{{URL::to('/')}}/tilbud/retFloorCodeforEdit",
                                    {
                                            _token : "{{ csrf_token() }}",
                                            data_type: "C",
                                            tilbud_id: tilbudId,
                                            data: json_postArray
                                    },
                                    function(data){
                                    }).fail(function(){
                                            alert('4. Internal Server Error');
                                        });

        }
        function updateFloorTypes(codeRowId) 
        {
            var rowsAvailable = $("#rowVal").attr("floor-values");
            var typesAvailable = $("#rowVal").attr("floor-type-values");
            var rowArray = rowsAvailable.split(',');
            var passVal = $('#floorcode_'+codeRowId).val();
            var passFloorTypeVal = $('#floortype_'+codeRowId).val();
            var num = convertIntoNumber(passVal);
            var ftype;
            var ftsAr = new Array();
            var valAr = new Array();
            var startManage = 0;
            $('.floortype').each(function(){ 
                if($(this).attr('data-localid') != null)
                {
                    var index = $(this).attr('data-localid');
                    var floortype = $(this).val();
                    if(index == codeRowId)
                    {
                        if(!ftsAr[passFloorTypeVal])
                        {
                            ftsAr[floortype] = 1;
                        }
                        else
                        {
                            if(valAr[floortype] == ftsAr[passFloorTypeVal])
                                ftsAr[floortype] = ftsAr[passFloorTypeVal] + 1;
                            else
                                ftsAr[floortype] = valAr[passFloorTypeVal] + 1; 
                        }
                        startManage = 1;
                    }
                    else
                    {
                        if(!ftsAr[floortype])
                        {
                            ftsAr[floortype] = new Array();
                            ftsAr[floortype] = 1;
                            valAr[floortype] = convertIntoNumber($('#floorcode_'+index).val());
                        }
                        else
                        {
                            ftsAr[floortype] = ftsAr[floortype] + 1;
                            valAr[floortype] = convertIntoNumber($('#floorcode_'+index).val());
                        }
                    }
                    if(startManage == 1)
                    {
                        if(passFloorTypeVal == floortype || floortype == '')
                        {
                            if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
                            {
                                ftsAr[floortype] = 1;
                            }
                            if(eval(ftsAr[floortype]) < 10)
                                $('#floorcode_'+index).val('00'+ftsAr[floortype]); 
                            else if(eval(ftsAr[floortype]) < 100)
                                $('#floorcode_'+index).val('0'+ftsAr[floortype]);
                            else
                                $('#floorcode_'+index).val(ftsAr[floortype]);
                        }
                    }
                }
            });
            // console.log('Call function type');
            // console.log('5. modifiedTilbudLokler');
            modifiedTilbudLokler(codeRowId, 0, '', updateline=1, 1);
            // savedTilbudLokler(codeRowId, 0, '', updateline=1);
        }

        function updateCopyFloorTypesVal(id, codeRowId) 
        {
            var rowsAvailable = $("#rowVal").attr("floor-values");
            var typesAvailable = $("#rowVal").attr("floor-type-values");
            var rowArray = rowsAvailable.split(',');
            var ftype;
            if(id == 'lokaltid')
            {
                var passVal = $('#floorcode_'+codeRowId).val();
                var passTypeVal = $('#floortype_'+codeRowId).val();
            }
            else
            {
                var passVal = $('#floorcode_'+id).val();
                var passTypeVal = $('#floortype_'+id).val();
            }
            var num = convertIntoNumber(passVal);

            var valAr = 0;
            var ftsAr = new Array();
            var startManage = 0;
            var floorcode = 0;

            $('.floortype').map(function() {
                if($(this).attr('data-localid') != null)
                {
                    var index = $(this).attr('data-localid');
                    var floortype = $(this).val();

                    if(index == codeRowId)
                    {
                        ftsAr[floortype] = num;
                        startManage = 1;
                        if(valAr != 0)
                        {
                            var pval = convertIntoNumber(valAr);
                            if(pval >= num)
                            {
                                ftsAr[floortype] = pval+1;
                            }
                        }
                        else
                        {
                            ftsAr[floortype] = 1;
                          
                        }
                    }
                    else
                    {
                        if(!ftsAr[floortype])
                        {
                            ftsAr[floortype] = new Array();
                            ftsAr[floortype] = 1;
                        }
                        else
                        {
                            ftsAr[floortype] = ftsAr[floortype] + 1;
                        }
                        if(passTypeVal == floortype)
                        {
                            valAr = $('#floorcode_'+index).val();
                        }
                    }
                    if(startManage == 1)
                    {
                        if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
                        {
                            ftsAr[floortype] = 1;
                        }
                        if(eval(ftsAr[floortype]) < 10)
                            floorcode = '00'+ftsAr[floortype]; 
                        else if(eval(ftsAr[floortype]) < 100)
                            floorcode ='0'+ftsAr[floortype];
                        else
                            floorcode = ftsAr[floortype];
                    }
                }
            });
            if(floorcode == 0 || floorcode == undefined || floorcode == NaN)
            {
                return 1;
            }
            else
            {
                return floorcode;
            }
        }

        function updateCopyFloorTypes(id, codeRowId) 
        {
            var rowsAvailable = $("#rowVal").attr("floor-values");
            var typesAvailable = $("#rowVal").attr("floor-type-values");
            var rowArray = rowsAvailable.split(',');
            var ftype;
            if(id == 'lokaltid')
            {
                var passVal = $('#floorcode_'+codeRowId).val();
                var passTypeVal = $('#floortype_'+codeRowId).val();
            }
            else
            {
                var passVal = $('#floorcode_'+id).val();
                var passTypeVal = $('#floortype_'+id).val();
            }
            var num = convertIntoNumber(passVal);
            var valAr = 0;
            var ftsAr = new Array();
            var startManage = 0;
            $('.floortype').map(function() {
                if($(this).attr('data-localid') != null)
                {
                    var index = $(this).attr('data-localid');
                    var floortype = $(this).val();

                    if(index == codeRowId)
                    {
                        ftsAr[floortype] = num;
                        startManage = 1;
                        if(valAr != 0)
                        {
                            var pval = convertIntoNumber(valAr);
                            if(pval >= num)
                            {
                                // alert('AAAA');
                                // alert(pval);
                                ftsAr[floortype] = pval+1;
                            }
                        }
                        else
                        {
                            ftsAr[floortype] = 1;
                        }
                    }
                    else
                    {
                        if(!ftsAr[floortype])
                        {
                            ftsAr[floortype] = new Array();
                            ftsAr[floortype] = 1;
                        }
                        else
                        {
                            ftsAr[floortype] = ftsAr[floortype] + 1;
                        }
                        if(passTypeVal == floortype)
                        {
                            valAr = $('#floorcode_'+index).val();
                        }
                    }
                    if(startManage == 1)
                    {
                        if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
                        {
                            ftsAr[floortype] = 1;
                        }
                        if(eval(ftsAr[floortype]) < 10)
                            $('#floorcode_'+index).val('00'+ftsAr[floortype]); 
                        else if(eval(ftsAr[floortype]) < 100)
                            $('#floorcode_'+index).val('0'+ftsAr[floortype]);
                        else
                            $('#floorcode_'+index).val(ftsAr[floortype]);
                    }
                }
            });
        }

    $(document).ready(function() {
        $('.tilbud_msg3').hide();
        $('#kunde_select').select2({
                                        ajax:   {
                                                    url: '{{ secure_url("/kunder/getKunderData") }}',
                                                    dataType: 'json',
                                                    delay: 500,
                                                    data:   function(params)
                                                            {
                                                                return {
                                                                            help: '{{ $fetchCompany->id }}',
                                                                            term: params.term || '',
                                                                            page: params.page || 1
                                                                        }
                                                            },
                                                    cache: true
                                                }
                                });
        $('#lokaletype_default_lokaltid').select2({
                                                        placeholder: "V\u00e6lg lokaletype",
                                                        allowClear: true,
                                                        ajax: {
                                                                url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
                                                                dataType: 'json',
                                                                delay: 500,
                                                                data:   function(params) 
                                                                        {
                                                                            var x = $("#opret_tilbud input[name^=txtLokalerValue]").serializeArray();
                                                                            var y = $("#opret_tilbud input[name^=txtLokalerId]").serializeArray();
                                                                            var p = '';

                                                                            $.each(x,   function(i, field)
                                                                                        {
                                                                                            if(field.value != '')
                                                                                            {
                                                                                                if(i == 0)
                                                                                                {
                                                                                                    p += y[i].value+ ":" + field.value;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    p +='|'+y[i].value+ ":" + field.value;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    );
                                                                            
                                                                            return {
                                                                                        for: 'tilbud',
                                                                                        txtLokalerValue: p || '',
                                                                                        term: params.term || '',
                                                                                        page: params.page || 1
                                                                                    }
                                                                        },
                                                                cache: true
                                                            }
                                                }).change(  function()  {
                                                                            var lokaletype_id = $(this).val();
                                                                            var txtLokalerValue = $('#txtLokalerValue_'+lokaletype_id).val();
                                                                            if(txtLokalerValue == undefined)
                                                                            {
                                                                                $('#lokaletypeValue').val('100');
                                                                            }
                                                                            else
                                                                            {
                                                                                $('#lokaletypeValue').val(txtLokalerValue);
                                                                            }     
                                                                        }
                                                        );
        $('#lokaletype_default_lokaltid2').select2({
                                                        placeholder: "V\u00e6lg lokaletype",
                                                        allowClear: true,
                                                        ajax: {
                                                                url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                                dataType: 'json',
                                                                delay: 500,
                                                                data:   function(params) 
                                                                        {
                                                                            var x = $("#opret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                                            var y = $("#opret_tilbud input[name^=txtLokalerId2]").serializeArray();
                                                                            var p = '';

                                                                            $.each(x,   function(i, field)
                                                                                        {
                                                                                            if(field.value != '')
                                                                                            {
                                                                                                if(i == 0)
                                                                                                {
                                                                                                    p += y[i].value+ ":" + field.value;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    p +='|'+y[i].value+ ":" + field.value;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    );
                                                                            
                                                                            return {
                                                                                        for: 'tilbud',
                                                                                        txtLokalerValue: p || '',
                                                                                        term: params.term || '',
                                                                                        page: params.page || 1
                                                                                    }
                                                                        },
                                                                cache: true
                                                            }
                                                }).change(  function()  {
                                                                            var lokaletype_id = $(this).val();
                                                                            var txtProgramCode = $('#txtProgramCode_'+lokaletype_id).val();
                                                                            defaultProgramValSelected = txtProgramCode; 
     
                                                                        }
                                                        );
            
        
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
                                                                    pcId: defaultProgramValSelected, 
                                                                    term: params.term || ''
                                                                }     
                                                    }
                                        },
                                    cache: true 
                                });

        $(document).on('change', '.lokaletype', function() { 
              var lokaletype_id = $(this).val();
              var frmProcent = $(this).attr('data-localid');
              var txtLokalerValue = $('#txtLokalerValue_'+lokaletype_id).val();
              var txtProgramCode = $('#txtProgramCode_'+lokaletype_id).val();

              if(txtLokalerValue == undefined)
              {
                $('.procent_'+frmProcent).val('100');
              }
              else
              {
                $('.procent_'+frmProcent).val(txtLokalerValue);
              }

              if(txtProgramCode == undefined)
              {
                    if(parseInt($("#hverdageBase").val())== 1)
                    {
                        $('#hverdag_'+frmProcent).val(1);
                    }
                    else if(parseInt($("#hverdageBase").val())== 6)
                    {
                        $('#hverdag_'+frmProcent).val(3);
                    }
                    else if(parseInt($("#hverdageBase").val())== 15)
                    {
                        $('#hverdag_'+frmProcent).val(8);
                    }
                    else if(parseInt($("#hverdageBase").val())== 29)
                    {
                        $('#hverdag_'+frmProcent).val(17);
                    }
                    else if(parseInt($("#hverdageBase").val())== 49 || $("#hverdageBase").val() == "I")
                    {
                        $('#hverdag_'+frmProcent).val(31);
                    }
                    else if(parseInt($("#hverdageBase").val())== 76)
                    {
                        $('#hverdag_'+frmProcent).val(51);
                    }
                    else if(parseInt($("#hverdageBase").val())== 111)
                    {
                        $('#hverdag_'+frmProcent).val(78);
                    }
                    else
                    {
                        $('#hverdag_'+frmProcent).val($("#hverdageBase").val());
                    }
              }
              else
              {
                    $('#hverdag_'+frmProcent).val(txtProgramCode);
              }

              update_lineTime(frmProcent);
          });

          
        $(document).on('click', 'input[name=btnSubmitLokaletypeProgramCode]', function() {
            var lokaletype2 = $('#lokaletype_default_lokaltid2').val();
            var program = $('#program').val();
            
            var regex = /^\d*[,]?\d*$/;
            if(lokaletype2 == '')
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

            var lokalerId2_arr = $('input[name^=txtLokalerId2]');
            var lokalerProgramCode_arr = $('input[name^=txtProgramCode]');
            var lokalerProgramCodes = [];
            var lokalerIds2 = [];

            $.each(lokalerId2_arr, function(index, el) {
                // push the value in the vdo array
                lokalerIds2.push($(el).val());
            });

            $.each(lokalerProgramCode_arr, function(index, el) {
                // push the value in the vdo array
                lokalerProgramCodes.push($(el).val());
            });

            $.post('{{ secure_url("/tilbud/opretLokaleTypesProgramCodes") }}',
                    { lokaletype2: lokaletype2, program: program, lokalerProgramCode : lokalerProgramCodes, lokalerId2 : lokalerIds2, _token : '{{ csrf_token() }}' },
                    function(data)
                    {
                        response = data.split('__');
                        if($.trim(response[0]) == 'Y')
                        {
                            var lokaletype2 = $('#lokaletype_default_lokaltid2').val();
                            var program = $('#program').val();
                            $('#divLokaletyperProgramCodeField').append(response[1]);
                            make_ltdv2(lokaletype2, program);

                            // For CLIB-368 comment it.
                            /*$( ".lokaletype" ).each(function( ) {
                                var frmLokaletype = '';
                                frmLokaletype = $(this).attr('data-localid');
                                if(frmLokaletype != 'lokaltid')
                                {
                                    var frmLokaletypeId = '';
                                    frmLokaletypeId = $(this).val();
                                    var txtProgramCode = '';
                                    txtProgramCode = $('#txtProgramCode_'+frmLokaletypeId).val();
                                    if(txtProgramCode != '' && txtProgramCode != "undefined" && txtProgramCode != null)
                                    {
                                        // console.log('AAA BBB CCC === '+txtProgramCode);
                                        if(txtProgramCode == 176)
                                        {
                                            var hverdageBase_main_val = '';
                                            hverdageBase_main_val =  $('#hverdageBase').val();
                                            if(hverdageBase_main_val == '1')
                                            {
                                                txtProgramCode = '1';
                                            }
                                            else if(hverdageBase_main_val == '6')
                                            {
                                                txtProgramCode = '5';
                                            }
                                            else if(hverdageBase_main_val == '15')
                                            {
                                                txtProgramCode = '13';
                                            }
                                            else if(hverdageBase_main_val == '29')
                                            {
                                                txtProgramCode = '26';
                                            }
                                            else if(hverdageBase_main_val == '49')
                                            {
                                                txtProgramCode = '45';
                                            }
                                            else if(hverdageBase_main_val == '76')
                                            {
                                                txtProgramCode = '71';
                                            }
                                            else if(hverdageBase_main_val == '111')
                                            {
                                                txtProgramCode = '105';
                                            }
                                            else
                                            {
                                                txtProgramCode = '45';
                                            }
                                            $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();

                                        }
                                        else
                                        {
                                            $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();
                                        }
                                    }
                                }
                            });*/
                            
                            $('#lokaletype_default_lokaltid2').select2({
                                                        placeholder: "V\u00e6lg lokaletype",
                                                        allowClear: true,
                                                        ajax: {
                                                                url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                                dataType: 'json',
                                                                delay: 500,
                                                                data:   function(params) 
                                                                        {
                                                                            var x = $("#opret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                                            var y = $("#opret_tilbud input[name^=txtLokalerId2]").serializeArray();
                                                                            var p = '';

                                                                            $.each(x,   function(i, field)
                                                                                        {
                                                                                            if(field.value != '')
                                                                                            {
                                                                                                if(i == 0)
                                                                                                {
                                                                                                    p += y[i].value+ ":" + field.value;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    p +='|'+y[i].value+ ":" + field.value;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    );
                                                                            
                                                                            return {
                                                                                        for: 'tilbud',
                                                                                        txtLokalerValue: p || '',
                                                                                        term: params.term || '',
                                                                                        page: params.page || 1
                                                                                    }
                                                                        },
                                                                cache: true
                                                            }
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
                                                                    pcId: defaultProgramValSelected, 
                                                                    term: params.term || ''
                                                                }     
                                                    }
                                        },
                                    cache: true 
                                }).empty();
                        }
                        else if($.trim(response[0]) == 'C')
                        {
                            var lokaletype2 = $('#lokaletype_default_lokaltid2').val();
                            // console.log('aaaaaaaa === '+lokaletype2+" ===== "+response[1]);
                            var program = $('#program').val();
                            $('#txtProgramCode_'+lokaletype2).val(response[1]).attr('lokaletype2', 'local');

                            var txtLokalerType2 = $('#txtLokalerType2_'+lokaletype2).val();
                            if(txtLokalerType2 == '' || txtLokalerType2 == undefined)
                            {
                                $('#divLokaletyperProgramCodeField').append('<input type="hidden" name="txtLokalerType2[]" id="txtLokalerType2_'+lokaletype2+'" class="form-control" value="'+lokaletype2+'::'+response[1]+'">');
                            }
                            else
                            {
                                var txtLokalerType2_response = txtLokalerType2.split('::');
                                $('#txtLokalerType2_'+lokaletype2).val(
                                    txtLokalerType2_response[0]+'::'+response[1]);
                            }

                            make_ltdv2(lokaletype2, program);

                            // For CLIB-368 comment it.
                            /*$( ".lokaletype" ).each(function( ) {
                                var frmLokaletype = '';
                                frmLokaletype = $(this).attr('data-localid');
                                if(frmLokaletype != 'lokaltid')
                                {
                                    var frmLokaletypeId = '';
                                    frmLokaletypeId = $(this).val();
                                    var txtProgramCode = '';
                                    txtProgramCode = $('#txtProgramCode_'+frmLokaletypeId).val();
                                    if(txtProgramCode != '' && txtProgramCode != "undefined" && txtProgramCode != null)
                                    {
                                        if(txtProgramCode == 176)
                                        {
                                            var hverdageBase_main_val = '';
                                            hverdageBase_main_val =  $('#hverdageBase').val();
                                            if(hverdageBase_main_val == '1')
                                            {
                                                txtProgramCode = '1';
                                            }
                                            else if(hverdageBase_main_val == '6')
                                            {
                                                txtProgramCode = '5';
                                            }
                                            else if(hverdageBase_main_val == '15')
                                            {
                                                txtProgramCode = '13';
                                            }
                                            else if(hverdageBase_main_val == '29')
                                            {
                                                txtProgramCode = '26';
                                            }
                                            else if(hverdageBase_main_val == '49')
                                            {
                                                txtProgramCode = '45';
                                            }
                                            else if(hverdageBase_main_val == '76')
                                            {
                                                txtProgramCode = '71';
                                            }
                                            else if(hverdageBase_main_val == '111')
                                            {
                                                txtProgramCode = '105';
                                            }
                                            else
                                            {
                                                txtProgramCode = '45';
                                            }
                                            $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();
                                        }
                                        else
                                        {
                                            $('#hverdag_'+frmLokaletype).val(
                                                    txtProgramCode).change();
                                        }
                                        // console.log('C ==== '+frmLokaletype+' ===== '+frmLokaletypeId+' ===== '+txtProgramCode);
                                    }
                                }
                            });*/
                            // $( ".hverdag" ).each(function(){
                            //     var frmHverdag = $(this).attr('data-localid');
                            //     if(frmHverdag == 'lokaltid')
                            //     {
                            //         var lokaletype = '';
                            //         lokaletype = $('#lokaletype_'+frmHverdag).val();
                            //         console.log(lokaletype);
                            //     }
                            // });
                            // make_ltdv2(lokaletype2, program);
                            // $('#lokaletype_default_lokaltid2').val('');
                            // $('#program').val('');
                            $('#lokaletype_default_lokaltid2').select2({
                                                        placeholder: "V\u00e6lg lokaletype",
                                                        allowClear: true,
                                                        ajax: {
                                                                url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                                dataType: 'json',
                                                                delay: 500,
                                                                data:   function(params) 
                                                                        {
                                                                            var x = $("#opret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                                            var y = $("#opret_tilbud input[name^=txtLokalerId2]").serializeArray();
                                                                            var p = '';

                                                                            $.each(x,   function(i, field)
                                                                                        {
                                                                                            if(field.value != '')
                                                                                            {
                                                                                                if(i == 0)
                                                                                                {
                                                                                                    p += y[i].value+ ":" + field.value;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    p +='|'+y[i].value+ ":" + field.value;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    );
                                                                            
                                                                            return {
                                                                                        for: 'tilbud',
                                                                                        txtLokalerValue: p || '',
                                                                                        term: params.term || '',
                                                                                        page: params.page || 1
                                                                                    }
                                                                        },
                                                                cache: true
                                                            }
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
                                                                    pcId: defaultProgramValSelected, 
                                                                    term: params.term || ''
                                                                }     
                                                    }
                                        },
                                    cache: true 
                                }).empty();
                            
                        }    
                        
                    }).fail(function(){
                            alert('8. Internal Server Error');
                        });

        });
function make_ltdv2(lokaletype_id, lokaletype_val)
{
    $(".hverdag").each(function(){
        var frmHverdag = $(this).attr('data-localid');
        var frmLokaleType = $('#lokaletype_'+frmHverdag).val();
        if(frmLokaleType == lokaletype_id)
        {
            if(lokaletype_val == 176)
            {
                var hverdageBase_main_val = '';
                hverdageBase_main_val =  $('#hverdageBase').val();
                if(hverdageBase_main_val == '1')
                {
                    txtProgramCode = '1';
                }
                else if(hverdageBase_main_val == '6')
                {
                    txtProgramCode = '5';
                }
                else if(hverdageBase_main_val == '15')
                {
                    txtProgramCode = '13';
                }
                else if(hverdageBase_main_val == '29')
                {
                    txtProgramCode = '26';
                }
                else if(hverdageBase_main_val == '49')
                {
                    txtProgramCode = '45';
                }
                else if(hverdageBase_main_val == '76')
                {
                    txtProgramCode = '71';
                }
                else if(hverdageBase_main_val == '111')
                {
                    txtProgramCode = '105';
                }
                else
                {
                    txtProgramCode = '45';
                }
                $('.hverdag_'+frmHverdag).val(txtProgramCode).change();

            }
            else
            {
                $('.hverdag_'+frmHverdag).val(lokaletype_val);
            }
            @if($fetchCompany->member_ship == 'pro')
                selectedUgeORDage(frmHverdag, 1);
            @endif
            $('.hverdag_'+frmHverdag).trigger('change');
            console.log(lokaletype_val);
        }
    });

}
        $(document).on('click', 'input[name=btnSubmitLokaletype]', function() {
            var lokaletype = $('#lokaletype_default_lokaltid').val();
            var lokaletypeValue = $('#lokaletypeValue').val();
            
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

            
            /*if(eval(lokaletypeValue) > 100)
            {
                $('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast mindre end eller lig med 100-v&#230;rdien</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
                window.scrollTo(0, 0);
                return false;
            }*/
            if(eval(lokaletypeValue) <= 0)
            {
                $('#alert_msg').html('<div class="alert alert-danger alert-dismissable"><i class="icon-lightbulb"></i> <strong>Indtast venligst v&#230;rdien st&#248;rre end nul</strong> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button></div>');
                window.scrollTo(0, 0);
                return false;
            }
            $('#alert_msg').html('');
            var lokalerId_arr = [];
            var lokalerVal_arr = [];
            lokalerId_arr = $('#divLokaletyperField input[name^=txtLokalerId]');
            lokalerVal_arr = $('#divLokaletyperField input[name^=txtLokalerValue]');
            var lokalerVals = [];
            var lokalerIds = [];
            $.each(lokalerId_arr, function(index1, el1) {
                // push the value in the vdo array
                // console.log($(el1).val());
                lokalerIds.push($(el1).val());
            });

            $.each(lokalerVal_arr, function(index1, el1) {
                // push the value in the vdo array
                lokalerVals.push($(el1).val());
            });
            
            $.post( 
                    '{{ secure_url("/tilbud/opretLokaleType") }}',
                    { lokaletype: lokaletype, lokaletypeValue: lokaletypeValue, lokalerVal : lokalerVals, lokalerId : lokalerIds, _token : '{{ csrf_token() }}' },
                    function(data)
                    {
                        response = data.split('__');
                        if($.trim(response[0]) == 'Y')
                        {
                            $('#divLokaletyperField').append(response[1]);
                            $('#divLokaletyper').show();
                            var lokaletype = $('#lokaletype_default_lokaltid').val();
                            var lokaletypeValue = $('#lokaletypeValue').val();
                            make_ltdv(lokaletype, lokaletypeValue);
                        }
                        else if($.trim(response[0]) == 'C')
                        {
                            var lokaletype = $('#lokaletype_default_lokaltid').val();
                            $('#txtLokalerValue_'+lokaletype).val(response[1]).attr('lokaletype', 'local');
                            var lokaletype = $('#lokaletype_default_lokaltid').val();
                            var lokaletypeValue = $('#lokaletypeValue').val();

                            var txtLokalerType = '';
                            txtLokalerType = $('#txtLokalerType_'+lokaletype).val();
                            if(txtLokalerType == '' || txtLokalerType == undefined)
                            {
                                $('#divLokaletyperField').append('<input type="hidden" name="txtLokalerType[]" id="txtLokalerType_'+lokaletype+'" class="form-control" value="'+lokaletype+'::'+response[1]+'">');
                                
                            }
                            else
                            {
                                    var txtLokalerType_response = txtLokalerType.split('::');
                                $('#txtLokalerType_'+lokaletype).val(txtLokalerType_response[0]+'::'+response[1]);
                            }
                            

                            make_ltdv(lokaletype, lokaletypeValue);
                        }
                        $('#lokaletype_default_lokaltid').select2({
                                                  placeholder: "V\u00e6lg lokaletype",
                                                  allowClear: true,
                                                  ajax: {
                                                            // Live url  
                                                            url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
                                                            // Localhost url
                                                            // url: 'http://localhost/clebiz_live_work/app/public/lokaletype_data.php',
                                                            dataType: 'json',
                                                            delay: 500,
                                                            data: function(params) {
                                                              var x = $("#opret_tilbud input[name^=txtLokalerValue]").serializeArray();
                                                              var y = $("#opret_tilbud input[name^=txtLokalerId]").serializeArray();
                                                              var p = '';
                                                                $.each(x, function(i, field){
                                                                  if(field.value != '')
                                                                  {
                                                                    if(i == 0)
                                                                    {
                                                                      p += y[i].value+ ":" + field.value;
                                                                    }
                                                                    else
                                                                    {
                                                                      p +='|'+y[i].value+ ":" + field.value;
                                                                    }
                                                                  }
                                                                  // console.log(y[i].value+ ":" + field.value + " ");
                                                                });
                                                                      return {
                                                                          for: 'tilbud',
                                                                          txtLokalerValue: p || '',
                                                                          term: params.term || '',
                                                                          page: params.page || 1
                                                                      }
                                                                  },
                                                            cache: true
                                                        }
                                            }).empty();
                        $('#lokaletypeValue').val('');
                    }
            ).fail(function(){
                            alert('9. Internal Server Error');
                        });
        });

        $("#lokalerSort").sortable({
            stop: function stopCallback(event, ui) {
                updateFloorType();
                update_allindex();
            }
        });
        
    });
</script>
<script type="text/javascript">
function update_allindex()
{
    var i = 1;
    var myObj = [];
    var tilbudId = $('#tilbudId').val();
    if(tilbudId != 0 && tilbudId !='')
    {
        $('ul#lokalerSort li').map(function(){ 
                        var data_id = $(this).attr('data-id');
                        var data_key = $(this).attr('data-key');
                        $('#rowindex_'+data_key).val(i);
                        var tilbud_id = tilbudId;
                        var obj = {
                                    'data_id': data_id,
                                    'data_key': data_key,
                                    'tilbud_id': tilbud_id,
                                    'data_index': i
                                    };
                        myObj[i] = obj;
                        i= i+1; 
                    });
        json = JSON.stringify(myObj);
        // console.log('Send ====== '+json);
        $.post("{{URL::to('/')}}/tilbud/retindex",
            {
                _token : "{{ csrf_token() }}",
                data_type: "C",
                data: json
            },
            function(data){

                let myObj = [];
                var index = 0; 
                var tilbudId = $('#tilbudId').val();
                $('.floortype').map(function() {
                    var row_key = $(this).attr('data-localid');
                    var row_id = $('#row_'+row_key).attr('data-id');
                    var row_floortype = $('#floortype_'+row_key).val();
                    var row_floorcode = $('#floorcode_'+row_key).val();

                    var rowobj = {
                                'data_id': row_id,
                                'data_key': row_key,
                                'data_floortype': row_floortype,
                                'data_floorcode': row_floorcode
                                };
                    myObj[index] = rowobj;
                    index = index + 1;
                    // console.log('AAAA ==== '+row_id+' ==== '+row_key+' ==== '+row_floortype+' ==== '+row_floorcode);
                    // i=i+1;

                                    });
                json_lokaler_line = JSON.stringify(myObj);
                
                $.post("{{URL::to('/')}}/tilbud/retLokalerLine",
                {
                        _token : "{{ csrf_token() }}",
                        data_type: "C",
                        tilbud_id: tilbudId,
                        data: json_lokaler_line
                },
                function(data){
                }).fail(function(){
                            alert('11. Internal Server Error');
                        });

                // console.log('Done');
            }).fail(function(){
                            alert('10. Internal Server Error');
                        });
        i = 0;
    }
}  
</script>
@if($fetchCompany->member_ship == 'pro')
<script type="text/javascript">


function getHiddenField(id, name, v)
{
    var hiddenfield = document.getElementById('hiddenfields');
    var field = '<input type="hidden" id="'+id+'" name="'+name+'" value="'+v+'" />';
    fields_old = hiddenfields.innerHTML;
    hiddenfields.innerHTML = fields_old + field;
}
$(document).on('click', '.smallCheckBox', function() {
    var localid = $(this).attr('data-localid');
    var row_id = $('#row_'+localid).attr('data-id');

    if(row_id == '0')
    {
        // savedTilbudLokler(localid);
        // console.log('10. modifiedTilbudLokler');
        modifiedTilbudLokler(localid);
        // console.log('IIIII ==== '+row_id);
    }
    // console.log('ANS :::::::::::::::::::: '+localid);
    var hverdagval = $(this).attr('data-hverdagval');
    $('#cb_hverdagval_modaldays').val(hverdagval);
    $('#cb_localid_modaldays').val(localid);

    let hverdagvalArray = hverdagval.split("");
    $('#cb_firstVal').val(hverdagvalArray[0]);
    $('#cb_secondVal').val(hverdagvalArray[1]);
    $('#cb_thirdVal').val(hverdagvalArray[2]);
    // console.log('IIIIIIIIIIIIIIIIIIIIIIIIIIIIIIIII ==== '+hverdagvalArray[0]+' ==== '+hverdagvalArray[1]+' === '+hverdagvalArray[2]);

    var hverdageBase_selected = $('option:selected', '#hverdageBase').attr('hverdagebaseval');

    // console.log(hverdagval);

    
    var popup_lokalebetegnelse = $('#lokalebetegnelse_'+localid).val();
    var popup_floortype = $('#floortype_'+localid).val();
    var popup_floorcode = $('#floorcode_'+localid).val();
    var popup_title = "Lokaleart: "+popup_lokalebetegnelse+" - "+popup_floortype+"."+popup_floorcode;
    var lenCounter = popup_title.length;
    var countFontSize = 7;
    if(lenCounter <= 32)
    {
        $('#popup_title').attr('style', 'font-size: '+countFontSize+'pt; word-wrap: break-word;');
    }
    else
    {
        for(var i=24; i<=lenCounter; i=i+24)
        {
            if(i >= 120)
            {
                countFontSize = 0;
                break;
            }
            else
            {
                countFontSize--;
            }
        }
        $('#popup_title').attr('style', 'font-size: '+countFontSize+'pt; word-wrap: break-word;');
    }

    $('#popup_title').html(popup_title);
    var popup_dato = $('.datepicker').val();
    $('#popup_date').html("Dato: "+popup_dato+"<br> Rengøringsprogram: "+hverdagval);
    var index_num = 0;

    var isLokalerDay = "";
    isLokalerDay = $('#lokalerDay_'+localid).val();
    
    if(isLokalerDay != '' && isLokalerDay != undefined)
    {
        ////////////////////// First /////////////////////////////////////////////////
        if($('#lokalerDay_mon_0_'+localid).val() != '' && $('#lokalerDay_mon_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_mon_0_'+localid).val() == 1)
            {
                $('#mon_0').prop('checked', true);
            }
            else
            {
                $('#mon_0').prop('checked', false);    
            }
        }
        else
        {
            $('#mon_0').prop('checked', false);
        }
        
        if($('#lokalerDay_tue_0_'+localid).val() != '' && $('#lokalerDay_tue_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_tue_0_'+localid).val() == 1)
            {
                $('#tue_0').prop('checked', true);
            }
            else
            {
                $('#tue_0').prop('checked', false);    
            }
        }
        else
        {
            $('#tue_0').prop('checked', false);
        }

        if($('#lokalerDay_wed_0_'+localid).val() != '' && $('#lokalerDay_wed_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_wed_0_'+localid).val() == 1)
            {
                $('#wed_0').prop('checked', true);
            }
            else
            {
                $('#wed_0').prop('checked', false);    
            }
        }
        else
        {
            $('#wed_0').prop('checked', false);
        }

        if($('#lokalerDay_thu_0_'+localid).val() != '' && $('#lokalerDay_thu_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_thu_0_'+localid).val() == 1)
            {
                $('#thu_0').prop('checked', true);
            }
            else
            {
                $('#thu_0').prop('checked', false);    
            }
        }
        else
        {
            $('#thu_0').prop('checked', false);
        }

        if($('#lokalerDay_fri_0_'+localid).val() != '' && $('#lokalerDay_fri_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_fri_0_'+localid).val() == 1)
            {
                $('#fri_0').prop('checked', true);
            }
            else
            {
                $('#fri_0').prop('checked', false);    
            }
        }
        else
        {
            $('#fri_0').prop('checked', false);
        }

        if($('#lokalerDay_sat_0_'+localid).val() != '' && $('#lokalerDay_sat_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sat_0_'+localid).val() == 1)
            {
                $('#sat_0').prop('checked', true);
            }
            else
            {
                $('#sat_0').prop('checked', false);    
            }
        }
        else
        {
            $('#sat_0').prop('checked', false);
        }

        if($('#lokalerDay_sun_0_'+localid).val() != '' && $('#lokalerDay_sun_0_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sun_0_'+localid).val() == 1)
            {
                $('#sun_0').prop('checked', true);
            }
            else
            {
                $('#sun_0').prop('checked', false);    
            }
        }
        else
        {
            $('#sun_0').prop('checked', false);
        }
        ////////////////////// Second /////////////////////////////////////////////////
        if($('#lokalerDay_mon_1_'+localid).val() != '' && $('#lokalerDay_mon_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_mon_1_'+localid).val() == 1)
            {
                $('#mon_1').prop('checked', true);
            }
            else
            {
                $('#mon_1').prop('checked', false);    
            }
        }
        else
        {
            $('#mon_1').prop('checked', false);
        }
        
        if($('#lokalerDay_tue_1_'+localid).val() != '' && $('#lokalerDay_tue_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_tue_1_'+localid).val() == 1)
            {
                $('#tue_1').prop('checked', true);
            }
            else
            {
                $('#tue_1').prop('checked', false);    
            }
        }
        else
        {
            $('#tue_1').prop('checked', false);
        }

        if($('#lokalerDay_wed_1_'+localid).val() != '' && $('#lokalerDay_wed_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_wed_1_'+localid).val() == 1)
            {
                $('#wed_1').prop('checked', true);
            }
            else
            {
                $('#wed_1').prop('checked', false);    
            }
        }
        else
        {
            $('#wed_1').prop('checked', false);
        }

        if($('#lokalerDay_thu_1_'+localid).val() != '' && $('#lokalerDay_thu_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_thu_1_'+localid).val() == 1)
            {
                $('#thu_1').prop('checked', true);
            }
            else
            {
                $('#thu_1').prop('checked', false);    
            }
        }
        else
        {
            $('#thu_1').prop('checked', false);
        }

        if($('#lokalerDay_fri_1_'+localid).val() != '' && $('#lokalerDay_fri_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_fri_1_'+localid).val() == 1)
            {
                $('#fri_1').prop('checked', true);
            }
            else
            {
                $('#fri_1').prop('checked', false);    
            }
        }
        else
        {
            $('#fri_1').prop('checked', false);
        }

        if($('#lokalerDay_sat_1_'+localid).val() != '' && $('#lokalerDay_sat_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sat_1_'+localid).val() == 1)
            {
                $('#sat_1').prop('checked', true);
            }
            else
            {
                $('#sat_1').prop('checked', false);    
            }
        }
        else
        {
            $('#sat_1').prop('checked', false);
        }

        if($('#lokalerDay_sun_1_'+localid).val() != '' && $('#lokalerDay_sun_1_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sun_1_'+localid).val() == 1)
            {
                $('#sun_1').prop('checked', true);
            }
            else
            {
                $('#sun_1').prop('checked', false);    
            }
        }
        else
        {
            $('#sun_1').prop('checked', false);
        }
        ////////////////////// Third /////////////////////////////////////////////////
        if($('#lokalerDay_mon_2_'+localid).val() != '' && $('#lokalerDay_mon_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_mon_2_'+localid).val() == 1)
            {
                $('#mon_2').prop('checked', true);
            }
            else
            {
                $('#mon_2').prop('checked', false);    
            }
        }
        else
        {
            $('#mon_2').prop('checked', false);
        }
        
        if($('#lokalerDay_tue_2_'+localid).val() != '' && $('#lokalerDay_tue_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_tue_2_'+localid).val() == 1)
            {
                $('#tue_2').prop('checked', true);
            }
            else
            {
                $('#tue_2').prop('checked', false);    
            }
        }
        else
        {
            $('#tue_2').prop('checked', false);
        }

        if($('#lokalerDay_wed_2_'+localid).val() != '' && $('#lokalerDay_wed_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_wed_2_'+localid).val() == 1)
            {
                $('#wed_2').prop('checked', true);
            }
            else
            {
                $('#wed_2').prop('checked', false);    
            }
        }
        else
        {
            $('#wed_2').prop('checked', false);
        }

        if($('#lokalerDay_thu_2_'+localid).val() != '' && $('#lokalerDay_thu_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_thu_2_'+localid).val() == 1)
            {
                $('#thu_2').prop('checked', true);
            }
            else
            {
                $('#thu_2').prop('checked', false);    
            }
        }
        else
        {
            $('#thu_2').prop('checked', false);
        }

        if($('#lokalerDay_fri_2_'+localid).val() != '' && $('#lokalerDay_fri_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_fri_2_'+localid).val() == 1)
            {
                $('#fri_2').prop('checked', true);
            }
            else
            {
                $('#fri_2').prop('checked', false);    
            }
        }
        else
        {
            $('#fri_2').prop('checked', false);
        }

        if($('#lokalerDay_sat_2_'+localid).val() != '' && $('#lokalerDay_sat_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sat_2_'+localid).val() == 1)
            {
                $('#sat_2').prop('checked', true);
            }
            else
            {
                $('#sat_2').prop('checked', false);    
            }
        }
        else
        {
            $('#sat_2').prop('checked', false);
        }

        if($('#lokalerDay_sun_2_'+localid).val() != '' && $('#lokalerDay_sun_2_'+localid).val() != undefined)
        {
            if($('#lokalerDay_sun_2_'+localid).val() == 1)
            {
                $('#sun_2').prop('checked', true);
            }
            else
            {
                $('#sun_2').prop('checked', false);    
            }
        }
        else
        {
            $('#sun_2').prop('checked', false);
        }

        // Hide checkboxes

        if(hverdageBase_selected != '')
        {
            index_num = parseInt(hverdageBase_selected);
        }

        if(index_num < 5)
        {
            index_num = 5;
            // console.log('sadsdasdasdasd');
        }
        

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.mon_line td').show();
        }
        else
        {
            $('.mon_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.tue_line td').show();
        }
        else
        {
            $('.tue_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.wed_line td').show();
        }
        else
        {
            $('.wed_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.thu_line td').show();
        }
        else
        {
            $('.thu_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.fri_line td').show();
        }
        else
        {
            $('.fri_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.sat_line td').show();
        }
        else
        {
            $('.sat_line td').hide();
        }

        if(index_num > 0)
        {
            index_num = index_num - 1;
            $('.sun_line td').show();
        }
        else
        {
            $('.sun_line td').hide();
        }

    

    }
    else
    {
        if((hverdagvalArray[0] == 'I' && hverdagvalArray[1] == 'n' && hverdagvalArray[2] == 'g') || (hverdagvalArray[0] == '0' && hverdagvalArray[1] == 'x' && hverdagvalArray[2] == 'x') ) 
        {
            $('#mon_0').prop('checked', false);
            $('#tue_0').prop('checked', false);
            $('#wed_0').prop('checked', false);
            $('#thu_0').prop('checked', false);
            $('#fri_0').prop('checked', false);
            $('#sat_0').prop('checked', false);
            $('#sun_0').prop('checked', false);

            $('#mon_1').prop('checked', false);
            $('#tue_1').prop('checked', false);
            $('#wed_1').prop('checked', false);
            $('#thu_1').prop('checked', false);
            $('#fri_1').prop('checked', false);
            $('#sat_1').prop('checked', false);
            $('#sun_1').prop('checked', false);

            $('#mon_2').prop('checked', false);
            $('#tue_2').prop('checked', false);
            $('#wed_2').prop('checked', false);
            $('#thu_2').prop('checked', false);
            $('#fri_2').prop('checked', false);
            $('#sat_2').prop('checked', false);
            $('#sun_2').prop('checked', false);
            
            // Hide checkboxes

            if(hverdageBase_selected != '')
            {
                index_num = parseInt(hverdageBase_selected);
            }

            if(index_num < 5)
            {
                index_num = 5;
                // console.log('sadsdasdasdasd');
            }
            

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.mon_line td').show();
            }
            else
            {
                $('.mon_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.tue_line td').show();
            }
            else
            {
                $('.tue_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.wed_line td').show();
            }
            else
            {
                $('.wed_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.thu_line td').show();
            }
            else
            {
                $('.thu_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.fri_line td').show();
            }
            else
            {
                $('.fri_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.sat_line td').show();
            }
            else
            {
                $('.sat_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.sun_line td').show();
            }
            else
            {
                $('.sun_line td').hide();
            }
            
        }
        else
        if((hverdagvalArray[0] != 'I' && hverdagvalArray[0] != 'x' && hverdagvalArray[0] != ''  && hverdagvalArray[0] != '0') ||
            (hverdagvalArray[1] != 'n' && hverdagvalArray[1] != 'x' && hverdagvalArray[1] != ''  && hverdagvalArray[1] != '0') ||
            (hverdagvalArray[2] != 'g' && hverdagvalArray[2] != 'x' && hverdagvalArray[2] != ''  && hverdagvalArray[2] != '0'))
        {
            var index1 = parseInt(hverdagvalArray[0]);
            var index2 = parseInt(hverdagvalArray[1]);
            var index3 = parseInt(hverdagvalArray[2]);
            if(index1 >= index2 && index1 >= index3)
            {
                index_num = index1;
            }
            else
            if(index2 >= index1 && index2 >= index3)
            {
                index_num = index2;
            }
            else
            if(index3 >= index1 && index3 >= index2)
            {
                index_num = index3;

            }
            
            //  First Column
            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#mon_0').prop('checked', true);
            }
            else
            {
                $('#mon_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#tue_0').prop('checked', true);
            }
            else
            {
                $('#tue_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#wed_0').prop('checked', true);
            }
            else
            {
                $('#wed_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#thu_0').prop('checked', true);
            }
            else
            {
                $('#thu_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#fri_0').prop('checked', true);
            }
            else
            {
                $('#fri_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#sat_0').prop('checked', true);
            }
            else
            {
                $('#sat_0').prop('checked', false);
            }

            if(index1 > 0)
            {
                index1 = index1 - 1;
                $('#sun_0').prop('checked', true);
            }
            else
            {
                $('#sun_0').prop('checked', false);
            }

            //  Second Column
            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#mon_1').prop('checked', true);
            }
            else
            {
                $('#mon_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#tue_1').prop('checked', true);
            }
            else
            {
                $('#tue_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#wed_1').prop('checked', true);
            }
            else
            {
                $('#wed_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#thu_1').prop('checked', true);
            }
            else
            {
                $('#thu_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#fri_1').prop('checked', true);
            }
            else
            {
                $('#fri_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#sat_1').prop('checked', true);
            }
            else
            {
                $('#sat_1').prop('checked', false);
            }

            if(index2 > 0)
            {
                index2 = index2 - 1;
                $('#sun_1').prop('checked', true);
            }
            else
            {
                $('#sun_1').prop('checked', false);
            }

            //  Third Column
            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#mon_2').prop('checked', true);
            }
            else
            {
                $('#mon_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#tue_2').prop('checked', true);
            }
            else
            {
                $('#tue_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#wed_2').prop('checked', true);
            }
            else
            {
                $('#wed_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#thu_2').prop('checked', true);
            }
            else
            {
                $('#thu_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#fri_2').prop('checked', true);
            }
            else
            {
                $('#fri_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#sat_2').prop('checked', true);
            }
            else
            {
                $('#sat_2').prop('checked', false);
            }

            if(index3 > 0)
            {
                index3 = index3 - 1;
                $('#sun_2').prop('checked', true);
            }
            else
            {
                $('#sun_2').prop('checked', false);
            }


            // Hide checkboxes

            if(hverdageBase_selected != '')
            {
                index_num = parseInt(hverdageBase_selected);
            }

            if(index_num < 5)
            {
                index_num = 5;
                // console.log('sadsdasdasdasd');
            }
            
            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.mon_line td').show();
            }
            else
            {
                $('.mon_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.tue_line td').show();
            }
            else
            {
                $('.tue_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.wed_line td').show();
            }
            else
            {
                $('.wed_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.thu_line td').show();
            }
            else
            {
                $('.thu_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.fri_line td').show();
            }
            else
            {
                $('.fri_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.sat_line td').show();
            }
            else
            {
                $('.sat_line td').hide();
            }

            if(index_num > 0)
            {
                index_num = index_num - 1;
                $('.sun_line td').show();
            }
            else
            {
                $('.sun_line td').hide();
            }
        }
    }

});


$('body').on('change', '.cb_input_call',function() {
    var id = $(this).attr('id');
    const myArray = id.split("_");
    var data_hverdagval = $('#smallSvgDiv_'+myArray[2]).attr('data-hverdagval');
    const data_hverdagval_arr = data_hverdagval.split("");
    var first_val = data_hverdagval_arr[0];
    var second_val = data_hverdagval_arr[1];
    var third_val = data_hverdagval_arr[2];
    var count_first = 0;
    var count_second = 0;
    var count_third = 0;

   

    let lokalerDaysMonArr = [];
    let lokalerDaysTueArr = [];
    let lokalerDaysWedArr = [];
    let lokalerDaysThuArr = [];
    let lokalerDaysFriArr = [];
    let lokalerDaysSatArr = [];
    let lokalerDaysSunArr = [];

    if($('#cb_smon_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysMonArr[0] = 1;
    }
    else
    {
        lokalerDaysMonArr[0] = 0;
    }
    
    if($('#cb_stue_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysTueArr[0] = 1;
    }
    else
    {
        lokalerDaysTueArr[0] = 0;
    }
    
    if($('#cb_swed_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysWedArr[0] = 1;
    }
    else
    {
        lokalerDaysWedArr[0] = 0;
    }

    if($('#cb_sthu_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysThuArr[0] = 1;
    }
    else
    {
        lokalerDaysThuArr[0] = 0;
    }

    if($('#cb_sfri_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysFriArr[0] = 1;   
    }
    else
    {
        lokalerDaysFriArr[0] = 0;
    }

    if($('#cb_ssat_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysSatArr[0] = 1;
    }
    else
    {
        lokalerDaysSatArr[0] = 0;
    }

    if($('#cb_ssun_'+myArray[2]+'_0').is(":checked"))
    {
        count_first = count_first + 1;
        lokalerDaysSunArr[0] = 1;
    }
    else
    {
        lokalerDaysSunArr[0] = 0;
    }


    if($('#cb_smon_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysMonArr[1] = 1;
    }
    else
    {
        lokalerDaysMonArr[1] = 0;
    }

    if($('#cb_stue_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysTueArr[1] = 1;
    }
    else
    {
        lokalerDaysTueArr[1] = 0;
    }

    if($('#cb_swed_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysWedArr[1] = 1;
    }
    else
    {
        lokalerDaysWedArr[1] = 0;
    }

    if($('#cb_sthu_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysThuArr[1] = 1;
    }
    else
    {
        lokalerDaysThuArr[1] = 0;
    }

    if($('#cb_sfri_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysFriArr[1] = 1;
    }
    else
    {
        lokalerDaysFriArr[1] = 0;
    }

    if($('#cb_ssat_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysSatArr[1] = 1;
    }
    else
    {
        lokalerDaysSatArr[1] = 0;
    }
    
    if($('#cb_ssun_'+myArray[2]+'_1').is(":checked"))
    {
        count_second = count_second + 1;
        lokalerDaysSunArr[1] = 1; 
    }
    else
    {
        lokalerDaysSunArr[1] = 0;
    }


    if($('#cb_smon_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysMonArr[2] = 1;
    }
    else
    {
        lokalerDaysMonArr[2] = 0;
    }

    if($('#cb_stue_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysTueArr[2] = 1;
    }
    else
    {
        lokalerDaysTueArr[2] = 0;
    }

    if($('#cb_swed_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysWedArr[2] = 1;
    }
    else
    {
        lokalerDaysWedArr[2] = 0;
    }

    if($('#cb_sthu_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysThuArr[2] = 1;
    }
    else
    {
        lokalerDaysThuArr[2] = 0;
    }

    if($('#cb_sfri_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysFriArr[2] = 1;
    }
    else
    {
        lokalerDaysFriArr[2] = 0;
    }

    if($('#cb_ssat_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysSatArr[2] = 1;
    }
    else
    {
        lokalerDaysSatArr[2] = 0;
    }

    if($('#cb_ssun_'+myArray[2]+'_2').is(":checked"))
    {
        count_third = count_third + 1;
        lokalerDaysSunArr[2] = 1;
    }
    else
    {
        lokalerDaysSunArr[2] = 0;
    }

    if((count_first > parseInt(first_val)) || (count_second > parseInt(second_val)) || (count_third > parseInt(third_val)))
    {
        $('#tilbud_msg2_'+myArray[2]).html('<i style="color:#fcc300 !important;" class="icon-warning-sign"></i>');
        // $(this).prop('checked', false);
        // setTimeout(function(){ $('#tilbud_msg2_'+myArray[2]).html(''); }, 2500);
        return false;
    }
    if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
    {
        $('#tilbud_msg2_'+myArray[2]).html('<i style="color:#fcc300 !important;" class="icon-warning-sign"></i>');
        // $(this).prop('checked', false);
        // setTimeout(function(){ $('#tilbud_msg2_'+myArray[2]).html(''); }, 2500);
        return false;
    }
    $('#tilbud_msg2_'+myArray[2]).html('');
     var tilbudId = $('#tilbudId').val();
    var tilbudType = $('#tilbudType').val();
    var lokalerId = $('#row_'+myArray[2]).attr('data-id');

    if(first_val == 'I' && second_val == 'n' && third_val == 'g')
    {
        // alert(first_val+' == '+second_val+' == '+third_val);
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
                $('#tilbud_msg2_'+myArray[2]).html('');    
        }
        else
        {
                $('#tilbud_msg2_'+myArray[2]).html('<i style="color:#fcc300 !important;" class="icon-warning-sign"></i>');
        }
        return false;
    }
    if(first_val == '0' && second_val == 'x' && third_val == 'x')
    {
        // alert(first_val+' == '+second_val+' == '+third_val);
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
                $('#tilbud_msg2_'+myArray[2]).html('');    
        }
        else
        {
            $('#tilbud_msg2_'+myArray[2]).html('<i style="color:#fcc300 !important;" class="icon-warning-sign"></i>');
        }
        return false;
    }
    // console.log('/tilbud/opretLokaleDays 1111111111111111111');
    $.post(
            '{{ secure_url("/tilbud/opretLokaleDays") }}',
            {
                tdid : lokalerId,
                tilbud_id : tilbudId,
                tilbudType : tilbudType,
                row_key : myArray[2], 
                lokalerDaysMon : lokalerDaysMonArr,
                lokalerDaysTue : lokalerDaysTueArr, 
                lokalerDaysWed : lokalerDaysWedArr,
                lokalerDaysThu : lokalerDaysThuArr,
                lokalerDaysFri : lokalerDaysFriArr,
                lokalerDaysSat : lokalerDaysSatArr,
                lokalerDaysSun : lokalerDaysSunArr,
                _token : '{{ csrf_token() }}'
            },
            function(data)
            {
                if(data.index != 0)
                {
                    $(".hverdag_"+data.row_key+" option[value='"+data.index+"']").prop("selected", "selected");
                    $("#hverdagval_modaldays").val(data.index_val);
                    $('#smallSvgDiv_'+data.row_key).attr('data-hverdagval', data.index_val);
                    $('#smallCheckBox_' +data.row_key).attr('data-hverdagval', data.index_val);
                    
                    $('#hiddenSmallSvgfield_'+data.row_key).val(data.lokalerDays);
                    $('#row_'+data.row_key).attr('data-id', data.tdid);
                    $('#tilbudId').val(data.tilbud_id);
                    if(data.lokalerDays != '' && data.lokalerDays != undefined && data.lokalerDays != NaN)
                    {
                        let lokalerDays_arr = JSON.parse(data.lokalerDays);
                        var div_lokalerDay = '';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_'+data.row_key+'" value="1">';

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_0_'+data.row_key+'" value="'+lokalerDays_arr['mon'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_1_'+data.row_key+'" value="'+lokalerDays_arr['mon'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_2_'+data.row_key+'" value="'+lokalerDays_arr['mon'][2]+'">';

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_0_'+data.row_key+'" value="'+lokalerDays_arr['tue'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_1_'+data.row_key+'" value="'+lokalerDays_arr['tue'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_2_'+data.row_key+'" value="'+lokalerDays_arr['tue'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_0_'+data.row_key+'" value="'+lokalerDays_arr['wed'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_1_'+data.row_key+'" value="'+lokalerDays_arr['wed'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_2_'+data.row_key+'" value="'+lokalerDays_arr['wed'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_0_'+data.row_key+'" value="'+lokalerDays_arr['thu'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_1_'+data.row_key+'" value="'+lokalerDays_arr['thu'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_2_'+data.row_key+'" value="'+lokalerDays_arr['thu'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_0_'+data.row_key+'" value="'+lokalerDays_arr['fri'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_1_'+data.row_key+'" value="'+lokalerDays_arr['fri'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_2_'+data.row_key+'" value="'+lokalerDays_arr['fri'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_0_'+data.row_key+'" value="'+lokalerDays_arr['sat'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_1_'+data.row_key+'" value="'+lokalerDays_arr['sat'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_2_'+data.row_key+'" value="'+lokalerDays_arr['sat'][2]+'">';

                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_0_'+data.row_key+'" value="'+lokalerDays_arr['sun'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_1_'+data.row_key+'" value="'+lokalerDays_arr['sun'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_2_'+data.row_key+'" value="'+lokalerDays_arr['sun'][2]+'">';
                        
                        // console.log('AAA ==== '+data.row_key);
                        $('#row_'+data.row_key+' .div_lokalerDay').html(div_lokalerDay);
                    }
                    $('#tilbud_msg2_'+myArray[2]).html('');
                }
                else
                {
                    $('#tilbud_msg_'+data.row_key).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');

                        setTimeout(function() 
                                {
                                    $('#tilbud_msg_'+data.row_key).html('');
                                }, 2500);
                }
            }).fail(function(){
                            alert('12. Internal Server Error');
                        });


    return true;
});

$('body').on('change', '.ch_day', function(){
    var id = $('#cb_localid_modaldays').val(); 
    var first_val = $('#cb_firstVal').val();
    var second_val = $('#cb_secondVal').val();
    var third_val = $('#cb_thirdVal').val();
    var count_first = 0;
    var count_second = 0;
    var count_third = 0;
    var id_selected = $(this).attr('id');
    const myArray = id_selected.split("_");

    var tilbudId = $('#tilbudId').val();
    var tilbudType = $('#tilbudType').val();
    var lokalerId = $('#row_'+id).attr('data-id');
    var lokalerId_int = 0;
    lokalerId_int = parseInt(lokalerId);

    // console.log(id);
    // console.log(first_val);
    // console.log(second_val);
    // console.log(third_val);
    // console.log(id_selected);
    // console.log(tilbudId);
    // console.log(tilbudType);
    // console.log(lokalerId);
    // console.log(lokalerId_int);
    
    // console.log('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]);
    // return false;
    /*if($('#'+id_selected).is(":checked"))
    {
        $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", true);
        if(lokalerId_int > 0)
        {
            $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(1);
        }
    }
    else
    {
        $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
        if(lokalerId_int > 0)
        {
            $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(0);
        }
    }*/

    if($('#mon_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#tue_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#wed_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#thu_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#fri_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#sat_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#sun_0').is(":checked"))
    {
        count_first = count_first + 1;
    }


    if($('#mon_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#tue_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#wed_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#thu_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#fri_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#sat_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#sun_1').is(":checked"))
    {
        count_second = count_second + 1;
    }


    if($('#mon_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#tue_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#wed_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#thu_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#fri_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#sat_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#sun_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    $('#chMsg').html("");
    if((count_first > parseInt(first_val)) || (count_second > parseInt(second_val)) || (count_third > parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
        if($('#'+id_selected).is(":checked"))
        {
            // $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
        }
        // $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);
        // $(this).prop("checked", false);
        return false;
    }
    if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
        if($('#'+id_selected).is(":checked"))
        {
            // $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
        }
        // $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);
        // $(this).prop("checked", false);
        return false;
    }

    if(first_val == 'I' && second_val == 'n' && third_val == 'g')
    {
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
            $('#chMsg').html("");
            // $('.close').prop('disabled', false);
            $('#btnCBSubmit').prop('disabled', false);
        }
        else
        {
            $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
            if($('#'+id_selected).is(":checked"))
            {
                // $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
            }
            // $('.close').prop('disabled', true);
            $('#btnCBSubmit').prop('disabled', true);
        
        }
        return false;
    }

    if(first_val == '0' && second_val == 'x' && third_val == 'x')
    {
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
                $('#chMsg').html("");
                // $('.close').prop('disabled', false);
                $('#btnCBSubmit').prop('disabled', false);  
        }
        else
        {
            $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
            if($('#'+id_selected).is(":checked"))
            {
                // $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
            }
            // $('.close').prop('disabled', true);
            $('#btnCBSubmit').prop('disabled', true);
        }
        return false;
    }

    // console.log(first_val+' === '+second_val+' === '+third_val);

    $('#tilbud_msg2_'+id).html('');
    let lokalerDaysMonArr = $('input[name="mon[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        }
                                                                    }).get();
    let lokalerDaysTueArr = $('input[name="tue[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysWedArr = $('input[name="wed[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysThuArr = $('input[name="thu[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysFriArr = $('input[name="fri[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysSatArr = $('input[name="sat[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysSunArr = $('input[name="sun[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    // $('.close').prop('disabled', false);
    $('#btnCBSubmit').prop('disabled', false);
    // console.log('/tilbud/opretLokaleDays 2222222222222222222 ==== '+id_selected);
    /*$.post(
            '{{ secure_url("/tilbud/opretLokaleDays") }}',
            {
                tdid : lokalerId,
                tilbud_id : tilbudId,
                tilbudType : tilbudType,
                row_key : id, 
                lokalerDaysMon : lokalerDaysMonArr,
                lokalerDaysTue : lokalerDaysTueArr, 
                lokalerDaysWed : lokalerDaysWedArr,
                lokalerDaysThu : lokalerDaysThuArr,
                lokalerDaysFri : lokalerDaysFriArr,
                lokalerDaysSat : lokalerDaysSatArr,
                lokalerDaysSun : lokalerDaysSunArr,
                _token : '{{ csrf_token() }}'
            },
            function(data)
            {
                if(data.index != 0)
                {
                    $(".hverdag_"+data.row_key+" option[value='"+data.index+"']").prop("selected", "selected");
                    $("#hverdagval_modaldays").val(data.index_val);
                    $('#smallSvgDiv_'+data.row_key).attr('data-hverdagval', data.index_val);
                    $('#smallCheckBox_' +  data.row_key).attr('data-hverdagval', data.index_val);
                    $('#hiddenSmallSvgfield_'+data.row_key).val(data.lokalerDays);
                    if(data.lokalerDays != '' && data.lokalerDays != undefined && data.lokalerDays != NaN)
                    {
                        let lokalerDays_arr = JSON.parse(data.lokalerDays);
                        var div_lokalerDay = '';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_'+data.row_key+'" value="1">';

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_0_'+data.row_key+'" value="'+lokalerDays_arr['mon'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_1_'+data.row_key+'" value="'+lokalerDays_arr['mon'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_2_'+data.row_key+'" value="'+lokalerDays_arr['mon'][2]+'">';

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_0_'+data.row_key+'" value="'+lokalerDays_arr['tue'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_1_'+data.row_key+'" value="'+lokalerDays_arr['tue'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_2_'+data.row_key+'" value="'+lokalerDays_arr['tue'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_0_'+data.row_key+'" value="'+lokalerDays_arr['wed'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_1_'+data.row_key+'" value="'+lokalerDays_arr['wed'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_2_'+data.row_key+'" value="'+lokalerDays_arr['wed'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_0_'+data.row_key+'" value="'+lokalerDays_arr['thu'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_1_'+data.row_key+'" value="'+lokalerDays_arr['thu'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_2_'+data.row_key+'" value="'+lokalerDays_arr['thu'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_0_'+data.row_key+'" value="'+lokalerDays_arr['fri'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_1_'+data.row_key+'" value="'+lokalerDays_arr['fri'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_2_'+data.row_key+'" value="'+lokalerDays_arr['fri'][2]+'">';
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_0_'+data.row_key+'" value="'+lokalerDays_arr['sat'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_1_'+data.row_key+'" value="'+lokalerDays_arr['sat'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_2_'+data.row_key+'" value="'+lokalerDays_arr['sat'][2]+'">';

                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_0_'+data.row_key+'" value="'+lokalerDays_arr['sun'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_1_'+data.row_key+'" value="'+lokalerDays_arr['sun'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_2_'+data.row_key+'" value="'+lokalerDays_arr['sun'][2]+'">';
                        $('#row_'+data.row_key+' .div_lokalerDay').html(div_lokalerDay);
                    }
                    $('#row_'+data.row_key).attr('data-id', data.tdid);
                    $('#tilbudId').val(data.tilbud_id);
                }
                else
                {
                    $('#tilbud_msg_'+data.row_key).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');

                        // setTimeout(function() 
                        //         {
                        //             $('#tilbud_msg_'+data.row_key).html('');
                        //         }, 2500);
                }
            }).fail(function(){
                            alert('1. Internal Server Error');
                        });
*/
    return true;
});
// selectedSmallSticker
function selectedSmallSticker(id, val)
{
    if(val == 1)
        $('#'+id).prop("checked", true);
    else
        $('#'+id).prop("checked", false);
}

$('body').on('click', '#btnCBSubmit', function(){
    var id = $('#cb_localid_modaldays').val(); 
    var first_val = $('#cb_firstVal').val();
    var second_val = $('#cb_secondVal').val();
    var third_val = $('#cb_thirdVal').val();
    var count_first = 0;
    var count_second = 0;
    var count_third = 0;
    var id_selected = $(this).attr('id');
    const myArray = id_selected.split("_");

    var tilbudId = $('#tilbudId').val();
    var tilbudType = $('#tilbudType').val();
    var lokalerId = $('#row_'+id).attr('data-id');
    var lokalerId_int = 0;
    lokalerId_int = parseInt(lokalerId);
    
    /*if($('#'+id_selected).is(":checked"))
    {
        $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", true);
        if(lokalerId_int > 0)
        {
            $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(1);
        }
    }
    else
    {
        $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
        if(lokalerId_int > 0)
        {
            $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(0);
        }
    }*/

    if($('#mon_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#tue_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#wed_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#thu_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#fri_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#sat_0').is(":checked"))
    {
        count_first = count_first + 1;
    }
    if($('#sun_0').is(":checked"))
    {
        count_first = count_first + 1;
    }


    if($('#mon_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#tue_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#wed_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#thu_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#fri_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#sat_1').is(":checked"))
    {
        count_second = count_second + 1;
    }
    if($('#sun_1').is(":checked"))
    {
        count_second = count_second + 1;
    }


    if($('#mon_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#tue_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#wed_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#thu_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#fri_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#sat_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    if($('#sun_2').is(":checked"))
    {
        count_third = count_third + 1;
    }
    $('#chMsg').html("");
    if((count_first > parseInt(first_val)) || (count_second > parseInt(second_val)) || (count_third > parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
        // $(this).prop("checked", false);
        /*setTimeout(function(){
                                $('#chMsg').html('');
                            }, 1000);*/
        // $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);
        return false;
    }
    if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
        // $(this).prop("checked", false);
        /*setTimeout(function(){
                                $('#chMsg').html('');
                            }, 1000);*/
        // $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);
        return false;
    }

    
    let lokalerDaysMonArr = $('input[name="mon[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        }
                                                                    }).get();
    let lokalerDaysTueArr = $('input[name="tue[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysWedArr = $('input[name="wed[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysThuArr = $('input[name="thu[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysFriArr = $('input[name="fri[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysSatArr = $('input[name="sat[]"]').map(function(){ 
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    let lokalerDaysSunArr = $('input[name="sun[]"]').map(function(){
                                                                        if($(this).is(":checked"))
                                                                        {
                                                                            return $(this).val();
                                                                        } 
                                                                        else
                                                                        {
                                                                            return 0;
                                                                        } 
                                                                    }).get();
    // $('.close').prop('disabled', false);
    $('#btnCBSubmit').prop('disabled', false);
    // console.log('/tilbud/opretLokaleDays 3333333333333333333');
    $.post(
            '{{ secure_url("/tilbud/opretLokaleDays") }}',
            {
                tdid : lokalerId,
                tilbud_id : tilbudId,
                tilbudType : tilbudType,
                row_key : id, 
                lokalerDaysMon : lokalerDaysMonArr,
                lokalerDaysTue : lokalerDaysTueArr, 
                lokalerDaysWed : lokalerDaysWedArr,
                lokalerDaysThu : lokalerDaysThuArr,
                lokalerDaysFri : lokalerDaysFriArr,
                lokalerDaysSat : lokalerDaysSatArr,
                lokalerDaysSun : lokalerDaysSunArr,
                _token : '{{ csrf_token() }}'
            },
            function(data)
            {
                if(data.index != 0)
                {
                    $(".hverdag_"+data.row_key+" option[value='"+data.index+"']").prop("selected", "selected");
                    $("#hverdagval_modaldays").val(data.index_val);
                    $('#smallSvgDiv_'+data.row_key).attr('data-hverdagval', data.index_val);
                    $('#smallCheckBox_' +data.row_key).attr('data-hverdagval', data.index_val);
                    // update_lineTime(data.row_key, 0, 1);
                    $('#hiddenSmallSvgfield_'+data.row_key).val(data.lokalerDays);
                    $('#row_'+data.row_key).attr('data-id', data.tdid);
                    $('#tilbudId').val(data.tilbud_id);
                    //$('#smallSvgDiv_'+localid_modaldays).html('');
                    if(data.lokalerDays != '' && data.lokalerDays != undefined && data.lokalerDays != NaN)
                    {
                        let lokalerDays_arr = JSON.parse(data.lokalerDays);
                        var div_lokalerDay = '';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_'+data.row_key+'" value="1">';

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_0_'+data.row_key+'" value="'+lokalerDays_arr['mon'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_1_'+data.row_key+'" value="'+lokalerDays_arr['mon'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_mon_2_'+data.row_key+'" value="'+lokalerDays_arr['mon'][2]+'">';
                        selectedSmallSticker('cb_smon_'+data.row_key+'_0', lokalerDays_arr['mon'][0]);
                        selectedSmallSticker('cb_smon_'+data.row_key+'_1', lokalerDays_arr['mon'][1]);
                        selectedSmallSticker('cb_smon_'+data.row_key+'_2', lokalerDays_arr['mon'][2]);

                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_0_'+data.row_key+'" value="'+lokalerDays_arr['tue'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_1_'+data.row_key+'" value="'+lokalerDays_arr['tue'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_tue_2_'+data.row_key+'" value="'+lokalerDays_arr['tue'][2]+'">';
                        selectedSmallSticker('cb_stue_'+data.row_key+'_0', lokalerDays_arr['tue'][0]);
                        selectedSmallSticker('cb_stue_'+data.row_key+'_1', lokalerDays_arr['tue'][1]);
                        selectedSmallSticker('cb_stue_'+data.row_key+'_2', lokalerDays_arr['tue'][2]);
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_0_'+data.row_key+'" value="'+lokalerDays_arr['wed'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_1_'+data.row_key+'" value="'+lokalerDays_arr['wed'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_wed_2_'+data.row_key+'" value="'+lokalerDays_arr['wed'][2]+'">';
                        selectedSmallSticker('cb_swed_'+data.row_key+'_0', lokalerDays_arr['wed'][0]);
                        selectedSmallSticker('cb_swed_'+data.row_key+'_1', lokalerDays_arr['wed'][1]);
                        selectedSmallSticker('cb_swed_'+data.row_key+'_2', lokalerDays_arr['wed'][2]);
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_0_'+data.row_key+'" value="'+lokalerDays_arr['thu'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_1_'+data.row_key+'" value="'+lokalerDays_arr['thu'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_thu_2_'+data.row_key+'" value="'+lokalerDays_arr['thu'][2]+'">';
                        selectedSmallSticker('cb_sthu_'+data.row_key+'_0', lokalerDays_arr['thu'][0]);
                        selectedSmallSticker('cb_sthu_'+data.row_key+'_1', lokalerDays_arr['thu'][1]);
                        selectedSmallSticker('cb_sthu_'+data.row_key+'_2', lokalerDays_arr['thu'][2]);
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_0_'+data.row_key+'" value="'+lokalerDays_arr['fri'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_1_'+data.row_key+'" value="'+lokalerDays_arr['fri'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_fri_2_'+data.row_key+'" value="'+lokalerDays_arr['fri'][2]+'">';
                        selectedSmallSticker('cb_sfri_'+data.row_key+'_0', lokalerDays_arr['fri'][0]);
                        selectedSmallSticker('cb_sfri_'+data.row_key+'_1', lokalerDays_arr['fri'][1]);
                        selectedSmallSticker('cb_sfri_'+data.row_key+'_2', lokalerDays_arr['fri'][2]);
                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_0_'+data.row_key+'" value="'+lokalerDays_arr['sat'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_1_'+data.row_key+'" value="'+lokalerDays_arr['sat'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sat_2_'+data.row_key+'" value="'+lokalerDays_arr['sat'][2]+'">';
                        selectedSmallSticker('cb_ssat_'+data.row_key+'_0', lokalerDays_arr['sat'][0]);
                        selectedSmallSticker('cb_ssat_'+data.row_key+'_1', lokalerDays_arr['sat'][1]);
                        selectedSmallSticker('cb_ssat_'+data.row_key+'_2', lokalerDays_arr['sat'][2]);

                        
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_0_'+data.row_key+'" value="'+lokalerDays_arr['sun'][0]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_1_'+data.row_key+'" value="'+lokalerDays_arr['sun'][1]+'">';
                        div_lokalerDay = div_lokalerDay + '<input type="hidden" id="lokalerDay_sun_2_'+data.row_key+'" value="'+lokalerDays_arr['sun'][2]+'">';
                        selectedSmallSticker('cb_ssun_'+data.row_key+'_0', lokalerDays_arr['sun'][0]);
                        selectedSmallSticker('cb_ssun_'+data.row_key+'_1', lokalerDays_arr['sun'][1]);
                        selectedSmallSticker('cb_ssun_'+data.row_key+'_2', lokalerDays_arr['sun'][2]);
                        $('#row_'+data.row_key+' .div_lokalerDay').html(div_lokalerDay);
                        $('#tilbud_msg2_'+id).html('');
                    }

                    
                }
                else
                {
                    $('#tilbud_msg_'+data.row_key).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');

                        setTimeout(function() 
                                {
                                    $('#tilbud_msg_'+data.row_key).html('');
                                }, 2500);
                    // alert(data.index);
                }
            }).fail(function(){
                            alert('2. Internal Server Error');
                        });

    return true;
});

</script>
@endif
@if($fetchCompany->member_ship == 'pro')
<script type="text/javascript">
$(document).ready(function() {
    
    $("#block1").prop("checked", true);
    $('#extraTidsforbrug').prop("disabled", true);
    $('#extraTimepris').prop("disabled", true);
    $('#extraFortjenesteHovedrengoring2').prop("disabled", true);
    $('#extraCalculatedHovedrengoring2').prop("disabled", true);

    $('#extraAntalKvadratmeter').prop("disabled", false);
    $('#extraKvadratmeterPris').prop("disabled", false);
    $('#extraFortjenesteHovedrengoring1').prop("disabled", false);
    $('#extraCalculatedHovedrengoring1').prop("disabled", false);
});
</script>
@endif
@if($trans_check==1) 
<script type="text/javascript">
    $(document).ready(function() {
        $("body").on("blur", ".bemaerkning", function(){
                var bemaerkning_val = $(this).val();
                var bem_id = $(this).attr('name');
                var bem_id_arr = bem_id.split("[");
                var bem_id_unique = bem_id_arr[1];
                bem_id_unique = bem_id_unique.substring(0, bem_id_unique.length - 1);
                var txt = bemaerkning_val;
                @php
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                var checkk = 1;
                @php
                }
                else
                {
                @endphp
                var checkk = 0;
                @php
                }
                @endphp
                // if(txt != '' && checkk == 1)
                if(checkk == 1)
                {
                    if(txt != '' && txt != NaN && txt != undefined)
                    {
                        txt = txt.replace("&", "og");
                        txt = txt.replace("#", "nr.");
                    }
                    if(txt.length > 0)
                    {
                        var v = this;
                        $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                        $(this).next('input').html('');
                        $(this).next('.bemaerkning_trans').val();
                        setTimeout(function(){
                            setTimeout(function () {
                                $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                        if(result.length <= 0)
                                        {

                                        }
                                        else
                                        {
                                            // $('#lokalebetegnelse_eng_hidden_'+bem_id_unique).html(result);
                                            $('#bemaerkning_eng_'+bem_id_unique).html(result);
                                            $('[name="bemaerkning_trans[' + bem_id_unique + ']"]').val(result);
                                            modifiedTilbudLokler(bem_id_unique, 0, '', 0, 1);
                                           
                                        }
                                }});

                            }, 2500);

                        }, 500);
                    }
                }
                else
                {
                    var v = this;
                    $(v).next('.bemaerkning_eng').html('');
                    $(v).next('.bemaerkning_trans').val('');
                }
                
            });

        $("body").on("dblclick", ".bemaerkning_eng", function(){    
                var bemaerkning_eng = $(this).html();
                var bemaerkning_id = $(this).attr('id');
                if( $(this).children().length > 0 ) 
                {
                    // it means already input is opened, so do not open input field again
                } 
                else 
                {
                    var input = $('<input class="bemaerkning_eng_new input-sm form-control col-md-12" type="text" value="' + bemaerkning_eng + '" />')
                    $(this).text('').append(input);
                    var v = this;
                    input.blur(function () {
                        var text = $(this).closest("div").find(".bemaerkning_eng_new").val();
                        $(this).closest("div").find(".bemaerkning_eng_new").parent().text(text);
                        $(v).closest("div").find("input[type='hidden']").val(text);
                        $(this).closest("div").find(".bemaerkning_eng_new").remove();
                        const myArray = bemaerkning_id.split("_");
                        // console.log('blur .bemaerkning_id_eng ==== '+myArray['2']);
                        modifiedTilbudLokler(myArray['2'],0,'',0,1);
                    });
                }
                
               
            });

        $("body").on("blur", ".lokalebetegnelse", function(){    
                var bemaerkning_val = $(this).val();
                var bem_id = $(this).attr('name');
                var bem_id_arr = bem_id.split("[");
                var bem_id_unique = bem_id_arr[1];
                bem_id_unique = bem_id_unique.substring(0, bem_id_unique.length - 1);
                var txt = bemaerkning_val;
                @php
                // if(!empty($paid_translation))
                if($fetchCompany->c_modul_translate == 1)
                {
                @endphp
                var checkk = 1;
                @php
                }
                else
                {
                @endphp
                var checkk = 0;
                @php
                }
                @endphp
                if(txt != '' && checkk == 1)
                {
                    txt = txt.replace("&", "og");
                    txt = txt.replace("#", "nr.");
                    if(txt.length > 0)
                    {
                        var v = this;
                        $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                        $(this).next('input').html('');
                        $(this).next('.lokalebetegnelse_eng').val();                
                        
                        setTimeout(function(){
                            setTimeout(function () {
                                $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                        if(result.length <= 0)
                                        {

                                        }
                                        else
                                        {
                                            // $('#lokalebetegnelse_eng_hidden_'+bem_id_unique).html(result);
                                            $('#lokalebetegnelse_eng_'+bem_id_unique).html(result);
                                            $('[name="lokalebetegnelse_trans[' + bem_id_unique + ']"]').val(result);
                                            modifiedTilbudLokler(bem_id_unique, 0, '', 0, 1);
                                           
                                        }
                                }});
                                
                            }, 2500);
                            
                        }, 500);
                    }
                }
                else
                {
                    var v = this;
                    $(v).next('.lokalebetegnelse_eng').html('');
                    $(v).next('.lokalebetegnelse_trans').val('');
                }
                
            });

        $("body").on("dblclick", ".lokalebetegnelse_eng", function(){ 
                var lokalebetegnelse_id = $(this).attr('id');   
                var bemaerkning_eng = $(this).html();
                if( $(this).children().length > 0 ) 
                {
                    // it means already input is opened, so do not open input field again
                } 
                else 
                {
                    //var text = $('.text-info').text();
                    var input = $('<input class="lokalebetegnelse_eng_new input-sm form-control col-md-12" type="text" value="' + bemaerkning_eng + '" />')
                    $(this).text('').append(input);


                    //var bemaerkning_eng_new = $(this).closest("div").find(".bemaerkning_eng_new").val();
                    var v = this;
                    input.blur(function () {
                        var text = $(this).closest("div").find(".lokalebetegnelse_eng_new").val();
                        $(this).closest("div").find(".lokalebetegnelse_eng_new").parent().text(text);
                        $(v).closest("div").find("input[type='hidden']").val(text);
                        $(this).closest("div").find(".lokalebetegnelse_eng_new").remove();
                        const myArray = lokalebetegnelse_id.split("_");
                        // console.log('blur .lokalebetegnelse_eng ==== '+myArray['2']);
                        modifiedTilbudLokler(myArray['2'],0,'',0,1);
                    });

                }
               
            });
        $('#opret_tilbud').dumbFormState('remove');
        remove_all = window.setTimeout(function () { $('#opret_tilbud').dumbFormState('remove'); }, 1050);
    });
</script>
@endif
<script>
//Opening with JS:
$(document).ready(function() {
    $("body").on("click", ".smallCheckBox", function(){
        // console.log('dsffsfsdfsdf');
        $('#chMsg').html("");
        $('#btnCBSubmit').prop('disabled', false);
        $('#modalCheckBoxDays').modal({backdrop: 'static', keyboard: false});
    });
    // $(".smallCheckBox").click(function () {
    //     console.log('dsffsfsdfsdf');
    //         // $('#modalCheckBoxDays').modal({backdrop: 'static', keyboard: false});
    // });
});
function calculateIndexregulering(){
    var i = 0;
    let calculatedprice = 0;
    
    var udgifterKr = $('#udgifterKr').val();
    let udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));

    if(parseFloat($('#calculatedprice').val().replace(",", ".")) > 0)
    {
        calculatedprice = parseFloat($('#calculatedprice').val().replace(",", "."));
    }
    else
    {
        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
    }

    $("input[name='indexreguleringPercentage[]']").map(function(){
        if(i > 0)
        {
            let prev_i = i-1;
            udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
            udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));
            calculatedprice = parseFloat($('#indexreguleringTotal_'+prev_i).val().replace(",", "."));   
        }
        let total = 0; 
        let samlede_udgifter = 0;
        let samlede_udgifter_total = 0;
        let samlede_udgifter_total_percentage = 0;
        var indexreguleringPercentage = 0;
        indexreguleringPercentage = $('#indexreguleringPercentage_'+i).val();
        var str_samlede_udgifter = '';
        str_samlede_udgifter = str_samlede_udgifter + 'Samlede udgifter: '+udgifterKr+' + '+indexreguleringPercentage+'% = ';
        indexreguleringPercentage = parseFloat(indexreguleringPercentage.replace(",", "."));
        if(indexreguleringPercentage > 0)
        {
            samlede_udgifter = udgifterKr_num + (udgifterKr_num * (indexreguleringPercentage/100));
            samlede_udgifter = (samlede_udgifter.toFixed(3));
            total = calculatedprice+(calculatedprice * (indexreguleringPercentage/100));

            total = (total.toFixed(2));

            // total = $('#indexreguleringTotal_'+i).val();
            // total = parseFloat(total.replace(",", "."));

            samlede_udgifter_total = total - samlede_udgifter;

            

            samlede_udgifter_total = (samlede_udgifter_total.toFixed(3));
            if(samlede_udgifter_total > 0)
            {
                samlede_udgifter_total_percentage = (samlede_udgifter_total / total) * 100;
                samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.toFixed(3);
                samlede_udgifter_total_percentage = samlede_udgifter_total_percentage.replace(".", ",");
            }
            else
            {
                samlede_udgifter_total_percentage = '0,00';
            }

            samlede_udgifter = samlede_udgifter.replace(".", ",");
            str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter+' kr.<br>';

            samlede_udgifter_total = samlede_udgifter_total.replace(".", ",");

            total = total.replace(".", ",");
            $('#indexreguleringTotal_'+i).val(total);
            
            str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total + ' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">'; 
            $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
        }
        i++;
    });              
}
</script>
<style>
#span_calculatedprice,#span_calculatedpriceprocent{
    display: inline-block !important;
    cursor: pointer !important;
}
.sizeoffield{
    width:50px !important;    
    margin: 3px !important;
    padding: 3px !important;
    height: 25px !important;
}
#status
{
    font-weight: bold;
    text-align: center;
}
.form-control, .input-group
{
    margin-bottom: 5px;
}
i, #selectOldKunde, #makeNewKunde 
{
    cursor: pointer;
}
  
#tilfoejline
{
    cursor:pointer;
}
label.error
{
    display:none !important;
}
.finger
{
    cursor: pointer;
    list-style-type: none;
    margin: 3px;
}
.ui-sortable
{
    padding-left: 0px;
}
  
#kundeNew
{
    display:none;
}
.headerTable
{
    font-size: 16px
}
#lokalerSort
{
    list-style: none;
    margin: 0;
    padding: 0;
}
#lokalerSort li
{
    cursor: pointer;
    background: #f9f9f9;
    padding: 7px;
    border-top: 1px solid  #4d4d4d;
}

#lokalerSort li:nth-child(odd)
{
    background: #CCCCCC;
}

.lokalebetegnelse 
{
    font-size: 12px !important;
}
.tilbud-spacer,
.tilbud-lokalebeskrivelse,
.tilbud-lokaletype,
.tilbud-kvm,
.tilbud-program,
.tilbud-procent,
.tilbud-floortype,
.tilbud-floorcode,
.tilbud-bemaerkning,
.tilbud-tid,
.tilbud-kvmydelse,
.tilbud-slet,
.tilbud-kopier,
.tilbud-msg,
.tilbud-msg2
{
    position: relative;
    min-height: 1px;
    padding-left: 10px;
    padding-right: 10px;
    font-size: 10px !important;
}
@media (min-width: 992px) { 
  .tilbud-spacer,
  .tilbud-lokalebeskrivelse,
  .tilbud-lokaletype,
  .tilbud-kvm,
  .tilbud-program,
  .tilbud-procent,
  .tilbud-floortype,
  .tilbud-floorcode,
  .tilbud-bemaerkning,
  .tilbud-tid,
  .tilbud-kvmydelse,
  .tilbud-slet,
  .tilbud-kopier,
  .tilbud-sideskift,
  .tilbud-msg,
  .tilbud-msg2 {
  float: left;
  font-size: 12px !important;
  }

  .tilbud-spacer { width: 0.1%; border:0px solid black; display:none; }
  .tilbud-lokalebeskrivelse { width: 12%; border:0px solid black; }
  .tilbud-lokaletype { width: 12%; border:0px solid black; }
  .tilbud-kvm { width: 6%; border:0px solid black; overflow:hidden; }
  .tilbud-program { width: 8%; border:0px solid black; }
  .tilbud-procent { width: 7%; border:0px solid black; text-align:center; padding-left:12px; }
  .tilbud-floortype { width: 8%; border:0px solid black; }
  .tilbud-floorcode { width: 7%; border:0px solid black; }
  .tilbud-bemaerkning { width: 10%; border:0px solid black; }
  .tilbud-tid { width: 7%; border:0px solid black; }
  .tilbud-kvmydelse { width: 6%; border:0px solid black; }
  .tilbud-slet{ width: 5%; border:0px solid black; }
  /* .tilbud-msg{ width: 4%; border:0px solid black; } */
  .tilbud-kopier { width: 5%; border:0px solid black; }
  .tilbud-sideskift {width: 2%;border: 0px solid black;margin-left: 10px;}
  #lokalerSort .tilbud-sideskift {margin-top: -12px;}
}

.btn {
  font-size: 12px !important;
}
.k-arrow {
padding-top: 5 !important;
float: right !important;
}
.icon-left {
  float:left !important;
  padding-top: 3px !important;
}
.modal-dialog-days-cb
{
    width: 280px !important;
}
@media (max-width: 1450px) {
.overblik {
  float: none !important;
  width: 100% !important;
}

}
@media (max-width: 1000px) {
th, td {
  font-size: 10px !important;
}

}
@media (min-width: 1001px) and (max-width: 1200px) {
th, td {
  font-size: 12px !important;
}

}

#tilbud-header
{
  list-style: none;
  margin: 0;
  padding: 0;
}

#tilbud-header li
{
    cursor: pointer;
    padding: 7px;
    display: list-item;
    text-align: -webkit-match-parent;
}
#row_lokaltid
{
    display:none !important;
    /* display:inline !important; */
}
@media (max-width: 1000px) {
    th, td {

                font-size: 10px !important;

            }

}

@media (min-width: 1001px) and (max-width: 1200px) 
{ 
    th, td {
                font-size: 12px !important;

            }
}
</style>
<script src="{{ secure_url('/js/offerJSFunctions.js') }}"></script>
@endsection
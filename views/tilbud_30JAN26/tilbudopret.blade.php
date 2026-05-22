@extends('layouts.oldtemplate')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js" defer></script>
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
            <li class='current' style="margin-left: 20px"><a class='current' style="padding: 5px" href="{{ secure_url('/tilbud/opret/?kunde='.$kunde->id) }}"> Opret tilbud</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/kontaktopret/'.$kunde->id) }}"> Tilføj kontaktperson</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
            <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
        @else 
            <li><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
            <li class='current'><a class='current' href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li>
            <li><a href="{{ secure_url('/tilbud/opretnew') }}"> Opret tilbud 2</a></li>
        @endif
    </ul>
</div>
</div>
<div class="main-content">
<h2>Opret Tilbud</h2>
@include('layouts.oldtemplate.alert')
<!--<div id="msg"></div>-->
@if($fetchCompany->member_ship == 'pro')
    <div id="alert_msg"></div>
@endif
<form method="post" id="opret_tilbud" action="{{ secure_url('/tilbud/oprettetTilbud') }}" onsubmit="return validateForm()">
    @csrf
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
                            <label>Kunde</label>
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
                            <select name="status"  class="form-control">
                                <option value="Igangværende">Igangværende</option>
                                <option value="Afsendt">Afsendt</option>
                                <option value="Accept">Accept</option>
                                <option value="Afslag">Afslag</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Rengøringsfrekvens</label>  
                            <select name="ren_hverdag" id="hverdageBase"  class="form-control">
                                <option value="xxx">Vælg antal dage</option>
                                <option value="1">1 dages uge</option>
                                <option value="6">2 dages uge</option>
                                <option value="15">3 dages uge</option>
                                <option value="29">4 dages uge</option>
                                <option value="49">5 dages uge</option>
                                <option value="76">6 dages uge</option>
                                <option value="111">7 dages uge</option>
                                <option value="I">Institutioner</option>
                            </select>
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
                        <!-- Start lokaletypes -->
                        @if($fetchCompany->member_ship == 'pro')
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
                                    <input type="button" value="Ret n&#248;gletalprocenter" id="btnSubmitLokaletype" name="btnSubmitLokaletype" class="col-md-12 btn btn-primary btn-lg" />
                                </div>
                            </div>
                        @endif
                        <!-- End lokaletypes -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@if($fetchCompany->member_ship == 'pro')

   
    <div id="divLokaletyperField">
        @foreach($lokaletypes as $k=>$lokaletype)
        <input type="hidden" name="txtLokalerId[{{$k}}]" id="txtLokalerId_{{$k}}" class="form-control" value="{{$k}}">
        <input type="hidden" name="txtLokalerValue[{{$k}}]" id="txtLokalerValue_{{$k}}" class="form-control" value="{{$lokaletype}}">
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
                                    <div class="tilbud-kvm">
                                        Kvm
                                    </div>
                                    <div class="tilbud-program">
                                        Program
                                    </div>
                                    <div class="tilbud-procent">
                                        &nbsp;%
                                    </div>
                                    <div class="tilbud-floortype">
                                        Lokalekode
                                    </div>
                                    <div class="tilbud-floorcode">
                                        Nummer
                                    </div>
                                    <div class="tilbud-bemaerkning">
                                        Bemærkning
                                    </div>
                                    <div class="tilbud-tid">
                                        Tid
                                    </div>
                                    <div class="tilbud-kvmydelse">
                                        Kvm. Ydelse
                                    </div>
                                    <div class="tilbud-slet">
                                        Slet
                                    </div>
                                    <div class="tilbud-kopier">
                                        Kopier
                                    </div>
                                    <div class="tilbud-sideskift">
                                        Sideskift
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <div>
                            <ul id="lokalerSort">
                                <li id="row_lokaltid" class="clonable">
                                    <div class="row">
                                        <div class="tilbud-lokalebeskrivelse">
                                            <input type="text" name="lokalebetegnelse[lokaltid]" id="lokalebetegnelse_lokaltid" class="lokalebetegnelse input-sm form-control col-md-12">
                                            {{-- @if($fetchCompany->c_modul_translate == 1) --}}
                                            @if(!empty($paid_translation))
                                                <label name="lokalebetegnelse_eng[lokaltid]" class="lokalebetegnelse_eng"  id="lokalebetegnelse_eng_lokaltid"></label>
                                                <input type="hidden" name="lokalebetegnelse_trans[lokaltid]" class="lokalebetegnelse_trans" id="lokalebetegnelse_trans_lokaltid">
                                            @endif    
                                        </div>
                                        <div class="tilbud-lokaletype"><!-- NB "tilbud-" -->
                                            <select name="lokaletype[lokaltid]" id="lokaletype_lokaltid" data-localid="lokaltid" class="updateLineValue lokaletype_lokaltid lokaletype input-sm form-control col-md-12" onchange="update_lineTime('lokaltid');">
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
                                        <div class="tilbud-kvm">
                                            <input type="text" name="kvm[lokaltid]"  class="updateLineValue kvm_lokaltid kvm input-sm form-control col-md-12"  data-localid="lokaltid" value="0" style="min-width: 80px" min="0" onchange="update_lineTime('lokaltid');">
                                        </div>
                                        <div class="tilbud-program">
                                            <select name="hverdag[lokaltid]"  class="updateLineValue hverdag_lokaltid hverdag input-sm form-control col-md-12"  data-localid="lokaltid" style="min-width:70px"  onchange="update_lineTime('lokaltid');">
                                                <option value="xxx">Ingen</option>
                                            </select>
                                        </div>
                                        <div class="tilbud-procent">
                                            <input type="text" name="procent[lokaltid]" class="updateLineValue procent_lokaltid procent input-sm form-control col-md-12"  data-localid="lokaltid" style="min-width: 60px" value="100" min="1" onchange="update_lineTime('lokaltid');">
                                        </div>
                                        <div class="tilbud-floortype">
                                            <input type="text" name="floortype[lokaltid]" class="floortype field-floortype input-sm form-control col-md-12" placeholder="BS">
                                        </div>
                                        <div class="tilbud-floorcode">
                                            <input type="text" name="floorcode[lokaltid]" class="floorcode input-sm form-control col-md-12" value="001">
                                        </div>
                                        <div class="tilbud-bemaerkning">
                                            <input type="text" name="bemaerkning[lokaltid]" class="bemaerkning input-sm form-control col-md-12">
                                            {{-- @if($fetchCompany->c_modul_translate == 1) --}}
                                            @if(!empty($paid_translation))
                                                <label name="bemaerkning_eng[lokaltid]" class="bemaerkning_eng" ></label>
                                                <input type="hidden" name="bemaerkning_trans[lokaltid]" class="bemaerkning_trans">
                                            @endif
                                        </div>
                                        <div class=" timesum tilbud-tid" id="tid_lokaltid" >
                                            0 m
                                        </div>
                                        <div class="moneysum tilbud-kvmydelse" id="ydelse_lokaltid">
                                            0,00
                                        </div>
                                        <div class="tilbud-slet">
                                            <i class="icon-trash deleteLine" data-localid="lokaltid" title="Slet linje" onclick="deleteLine('lokaltid');"></i>
                                        </div>
                                        <div class="tilbud-kopier">
                                            <i class="icon-tags dublicateLine" data-localid="lokaltid" title="Kopier linje" onclick="dublicateLine('lokaltid');"></i>
                                        </div>
                                        <div class="tilbud-sideskift">
                                            <input type="checkbox" name="sideskift[lokaltid]" value="1" onclick="allow_sideskift('lokaltid');" class="sideskift input-sm form-control col-md-12" style="width: 14px;">
                                            <input type="hidden" name="sideskift_val[lokaltid]" value="0" class="sideskift_val input-sm form-control col-md-12">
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
                        <div class="row" style="margin-top: 10px">
                            <div class="col-md-3">
                                <button type="button" class="btn btn-iconed btn-default col-md-12"  onclick="dublicateLine('lokaltid');"><i class="icon-plus icon-left"></i> Tilføj linje</button>
                            </div>
                            @php $c = 1; @endphp
                            @foreach($lokaletyper as $l)
                            @php $set = json_decode($l->regler_json); @endphp
                                @if($set->hurtig == 1)
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-iconed btn-info col-md-12 dubtrans"  onclick="dublicateLine('lokaltid',{{ $l->id }});">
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
        <select id="hiddenList" style="display:none">
            <option value="xxx">Ingen</option>
            @foreach($koder as $k)
                @if($i != 112)
                <option value="{{ $i }}">{{ $k }}</option>
                @endif
                @php $i++; @endphp
            @endforeach
        </select>
        <h3>Udspecifer tilkøb</h3>    
        <div class="row">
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

                </div>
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
        <div class="row">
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
                        <div class="input-group input-group-sm">
                        <input class="form-control changecalculated" disabled="disabled" type="text" name="vederlagKr"  id="vederlagKr">
                        <span class="input-group-addon">kr.</span>  
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label>Medarbejder udgift</label>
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
                        <input class="form-control changecalculated"  type="text" name="calculatedprice"  id="calculatedprice"  placeholder="0" min="0">
                        <span class="input-group-addon">kr.</span>  
                        </div>
                        <span class="help-block" id="statusCalculatedPrice"></span>
                        <span class="help-block" id="statusDaekningsbidrag"></span>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            
            
        
            <div class="col-md-4">
                <div class="widget widget-red">
                <div class="widget-title">
                    <h3><i class="icon-check"></i> Vælg dokumenter</h3>
                </div>
                
                <div class="widget-content">
                    <div class="form-group">
                    <label>Vælg skabelon</label>
                    <select name="skabelon" class="form-control" onchange="DragSelect(this.value)">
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
                    <div class="row">
                    <div>
                        <h4>Dokumenter til tilbudsgenerering</h4>
                        <input type="hidden" name="dokumenterSorted" id="dokumenterSorted">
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
                        <input type="hidden" name="dokumenterSorted_cus" id="dokumenterSorted_cus">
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
                        <input type="hidden" name="dokumenterSorted_cus_smp_new" id="dokumenterSorted_cus_smp_new">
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
</form>
<input type="hidden" id="rowVal" value="" floor-values="" floor-type-values="">
</div>



<script type="text/javascript">
// function validateForm() {
//     $('#diverrortitel').hide();
//     $('#diverrorkunde_select').hide();
//     let vartitel = $('#txttitel').val();
//     var error = 0;
//     if (vartitel == "") {
//         $('#diverrortitel').show();
//         $('#diverrortitel label').text('Påkrævet tilbuds titel');
//         $( "#txttitel" ).focus();
//         error = 1;
//     }
//     let kunde_select = $('#kunde_select').val();
//     if (kunde_select == "" || kunde_select == "0") {
//         $('#diverrorkunde_select').show();
//         $('#diverrorkunde_select label').text('Vælg venligst en kunde');
//         $( "#kunde_select" ).focus();
//         error = 1;
//     }
//     if(error == 1)
//     {
//         setTimeout(function(){
//             $('#diverrortitel').fadeOut("slow");
//             $('#diverrorkunde_select').fadeOut("slow");
//         }, 2000);
//         return false;
//     }
//     else
//     {
//         return true;
//     }
// }
function validateForm() {
    $('#diverrortitel').hide();
    $('#diverrorkunde_select').hide();
    $('#diverrorfirma_select').hide();
    let vartitel = $('#txttitel').val();
    var error = 0;
    if (vartitel == "") {
        $('#diverrortitel').show();
        $('#diverrortitel label').text('Påkrævet tilbuds titel');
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
    
    if(error == 1)
    {
        setTimeout(function(){
            $('#diverrortitel').fadeOut("slow");
            $('#diverrorkunde_select').fadeOut("slow");
        }, 2000);
        return false;
    }
    else
    {
        return true;
    }
}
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
                    update_lineTime(frmProcent);
                }
                var lokaletype_selected_val = $('#lokaletype_'+frmProcent).val();  
                
                $.post(
                        '{{ secure_url("/tilbud/getLokaleTypeandVal") }}',
                        $("#opret_tilbud input[name^=txtLokalerValue]").serialize()+'&lokaletype_selected_val='+lokaletype_selected_val+'&_token={{ csrf_token() }}',
                        function(data)
                        {
                            $('#lokaletype_'+frmProcent).html($.trim(data));
                        }
                    );
            });
        }
        function update_lineTime(id,clone)
        {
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
            $("#tid_"+id).text(parseFloat(Math.round(minutes * 100) / 100).toFixed(2).replace(".", ",") + " m/gang");
            $("#tid_"+id).attr('data-timetotal',time);
            ydelse = Math.round(ydelse * 100) / 100;
            if(ydelse >= 0)
            {
            
            }
            else
            {
                ydelse = 0;
            }
            $("#ydelse_"+id).text(parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ","));
            //Update text:
            if(clone == "clone")//NYT!!
            {
            
            }
            else
            {
                //NYT!!
                //$("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
            }
            if(clone > 0) 
            {
                //  Slow issue 1
                // $("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
                @php
                if($fetchCompany->member_ship == 'pro')
                {
                @endphp
                    var lokaletype_txt = $("#lokaletype_"+id+"  option:selected").text();
                    var lokaletype_arr = [];
                    lokaletype_arr = lokaletype_txt.split(" (");
                    $("#lokalebetegnelse_"+id).attr('data-old',lokaletype_arr[0]).val(lokaletype_arr[0]);
                    lokaleTypeTranslate("#lokalebetegnelse_"+id);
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
            
            loadPrices();
            update_sum();
            update_livechange();
        }
        function lokaleTypeTranslate(field)
        {
            var bemaerkning_val = $(field).val();
            var bem_id = $(field).attr('name');
            var bem_id_arr = bem_id.split("[");
            var bem_id_unique = bem_id_arr[1];
            bem_id_unique = bem_id_unique.substring(0, bem_id_unique.length - 1);

            $(field).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}" />');
            $(field).next('input').html('');
            $(field).next('.lokalebetegnelse_eng').val();
            
            var txt = bemaerkning_val;
            var v = field;
            setTimeout(function(){
                var iframe = $("<iframe>");
                iframe.attr('name', 'myiframe1' + '_' + bem_id_unique);
                iframe.attr('id', 'myiframe1' + '_' + bem_id_unique);
                iframe.attr('class', 'myiframe1');
                iframe.attr('src', "{{ secure_url('/translator/en') }}/txt?txt="+txt);
                iframe.attr('style', "border: 0px;padding:0px; margin:0px; overflow: hidden; width: 100%; height: 25px;");
                iframe.attr('scrolling', 'no');
                $(v).next('.lokalebetegnelse_eng').html(iframe);
                setTimeout(function() {
                    var dataTranslate = '';
                    dataTranslate = $('#'+'myiframe1' + '_' + bem_id_unique).contents().find("font font").text();
                    $(v).next('label').html(dataTranslate);
                    $(v).next('.lokalebetegnelse_trans').val(dataTranslate);
                    $(v).closest("div").find("input[type='hidden']").val(dataTranslate);
                    
                }, 2500);

            }, 500);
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
                    //update_documentlist();
                    $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
                    //},100);
                }
            });
            $( "ul.droptrue_cus" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                    //     update_documentlist();
                    // },100);
                    $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
                }
            });
            $( "ul.droptrue_cus_smp_new" ).sortable({
                connectWith: "ul",
                update: function(event, ui)
                {
                    // setTimeout(function(){
                    //     update_documentlist();
                    // },100);
                    $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());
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
            echo 'globalNumbers['.$l->id.'] = ['.$set->keynumber_0/$set->areal.','.$set->keynumber_1/$set->areal.','.$set->keynumber_2/$set->areal.','.$set->keynumber_3/$set->areal.','.$set->keynumber_4/$set->areal.','.$set->keynumber_5/$set->areal.','.$set->keynumber_6/$set->areal.','.$set->keynumber_7/$set->areal.','.$set->keynumber_8/$set->areal.','.$set->keynumber_9/$set->areal.','.$set->keynumber_10/$set->areal.','.$set->keynumber_11/$set->areal.','.$set->keynumber_12/$set->areal.','.$set->keynumber_13/$set->areal.','.$set->keynumber_14/$set->areal.','.$set->keynumber_15/$set->areal.','.$set->keynumber_16/$set->areal.','.$set->keynumber_17/$set->areal.','.$set->keynumber_18/$set->areal.','.$set->keynumber_19/$set->areal.','.$set->keynumber_20/$set->areal.','.$set->keynumber_21/$set->areal.','.$set->keynumber_22/$set->areal.','.$set->keynumber_23/$set->areal.','.$set->keynumber_24/$set->areal.','.$set->keynumber_25/$set->areal.','.$set->keynumber_26/$set->areal.','.$set->keynumber_27/$set->areal.','.$set->keynumber_28/$set->areal.','.$set->keynumber_29/$set->areal.','.$set->keynumber_30/$set->areal.','.$set->keynumber_31/$set->areal.','.$set->keynumber_32/$set->areal.','.$set->keynumber_33/$set->areal.','.$set->keynumber_34/$set->areal.','.$set->keynumber_35/$set->areal.','.$set->keynumber_36/$set->areal.','.$set->keynumber_37/$set->areal.','.$set->keynumber_38/$set->areal.','.$set->keynumber_39/$set->areal.','.$set->keynumber_40/$set->areal.','.$set->keynumber_41/$set->areal.','.$set->keynumber_42/$set->areal.','.$set->keynumber_43/$set->areal.','.$set->keynumber_44/$set->areal.','.$set->keynumber_45/$set->areal.','.$set->keynumber_46/$set->areal.','.$set->keynumber_47/$set->areal.','.$set->keynumber_48/$set->areal.','.$set->keynumber_49/$set->areal.','.$set->keynumber_50/$set->areal.','.$set->keynumber_51/$set->areal.','.$set->keynumber_52/$set->areal.','.$set->keynumber_53/$set->areal.','.$set->keynumber_54/$set->areal.','.$set->keynumber_55/$set->areal.','.$set->keynumber_56/$set->areal.','.$set->keynumber_57/$set->areal.','.$set->keynumber_58/$set->areal.','.$set->keynumber_59/$set->areal.','.$set->keynumber_60/$set->areal.','.$set->keynumber_61/$set->areal.','.$set->keynumber_62/$set->areal.','.$set->keynumber_63/$set->areal.','.$set->keynumber_64/$set->areal.','.$set->keynumber_65/$set->areal.','.$set->keynumber_66/$set->areal.','.$set->keynumber_67/$set->areal.','.$set->keynumber_68/$set->areal.','.$set->keynumber_69/$set->areal.','.$set->keynumber_70/$set->areal.','.$set->keynumber_71/$set->areal.','.$set->keynumber_72/$set->areal.','.$set->keynumber_73/$set->areal.','.$set->keynumber_74/$set->areal.','.$set->keynumber_75/$set->areal.','.$set->keynumber_76/$set->areal.','.$set->keynumber_77/$set->areal.','.$set->keynumber_78/$set->areal.','.$set->keynumber_79/$set->areal.','.$set->keynumber_80/$set->areal.','.$set->keynumber_81/$set->areal.','.$set->keynumber_82/$set->areal.','.$set->keynumber_83/$set->areal.','.$set->keynumber_84/$set->areal.','.$set->keynumber_85/$set->areal.','.$set->keynumber_86/$set->areal.','.$set->keynumber_87/$set->areal.','.$set->keynumber_88/$set->areal.','.$set->keynumber_89/$set->areal.','.$set->keynumber_90/$set->areal.','.$set->keynumber_91/$set->areal.','.$set->keynumber_92/$set->areal.','.$set->keynumber_93/$set->areal.','.$set->keynumber_94/$set->areal.','.$set->keynumber_95/$set->areal.','.$set->keynumber_96/$set->areal.','.$set->keynumber_97/$set->areal.','.$set->keynumber_98/$set->areal.','.$set->keynumber_99/$set->areal.','.$set->keynumber_100/$set->areal.','.$set->keynumber_101/$set->areal.','.$set->keynumber_102/$set->areal.','.$set->keynumber_103/$set->areal.','.$set->keynumber_104/$set->areal.','.$set->keynumber_105/$set->areal.','.$set->keynumber_106/$set->areal.','.$set->keynumber_107/$set->areal.','.$set->keynumber_108/$set->areal.','.$set->keynumber_109/$set->areal.','.$set->keynumber_110/$set->areal.','.$set->keynumber_111/$set->areal.',];';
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
                    antal = antal + 1;
                    kvm = kvm+parseFloat($( this ).find('.kvm').val().replace(",", "."));
                }
            });
            ydelse = kvm*3600/time;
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
            //var hours = Math.floor( time / 3600);          
            //var minutes =Math.floor(time/60)-(hours*60);
            //var secounds =(time - (hours*3600) - (minutes*60));
            ////$("#status").html("Der er "+ antal+" lokaler, samlet "+Math.round(kvm * 100) / 100+" kvm.  - Tid pr. gang for alle lokaler:"+hours+" timer, "+minutes+" minutter og "+secounds+" sekunder. Til en gennemsnitlig ydelse  på "+Math.round(ydelse * 100) / 100+"kvm pr. time");
            //$("#status").html("Der er "+ antal+" lokaler, samlet "+parseFloat(Math.round(kvm * 100) / 100).toFixed(2).replace(".", ",")+" kvm.  -  Til en gennemsnitlig ydelse  på "+parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ",")+"kvm pr. time<br>Tid pr. gang for alle lokaler:"+hours+" timer,"+minutes+" minutter og "+secounds+" sekunder (Beregnet af "+parseFloat(Math.round((time/60) * 100) / 100).toFixed(2).replace(".", ",")+" min)");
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
            minutes = Math.round(((minutes*60)+secounds)/60);
            $("#timeExtraTotal").val(Math.floor( timeExtra / 60)+" timer og "+Math.ceil(timeExtra % 60)+" minutter").attr('data-calculatedtimeHour',Math.floor( timeExtra / 60)).attr('data-calculatedtimeMin',Math.ceil(timeExtra % 60));
            $("#timeTotal").val(Math.floor( hours)+" timer og "+minutes+" minutter").attr('data-calculatedtimeHour',hours).attr('data-calculatedtimeMin',minutes);
            titalTime = (hours)*60+minutes+timeExtra;
            $("#calculatedtimeHour").attr('data-calculatedtimeHour',Math.floor( (titalTime) / 60)).attr('placeholder',Math.floor( (titalTime) / 60));
            $("#calculatedtimeMin").attr('data-calculatedtimeMin',Math.floor( (titalTime) % 60)).attr('placeholder',Math.floor( (titalTime) % 60));
            //Find ud af om tiden er afrundet...
            update_livechange();
            update_globalpricing();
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
                numbersWeek = 29.5;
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
            else if($("#hverdageBase").val() == 49)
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
            $("#udgifterKr").val(parseFloat(Math.round(globalEkstraUdgifter * 100) / 100).toFixed(2).replace(".", ","));
            $("#medarbejderKr").val(parseFloat(Math.round(kr * 100) / 100).toFixed(2).replace(".", ",")).attr('data-medarbejderkr',Math.round(kr * 100) / 100);
            $("#vederlagKr").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",") ).attr('data-globalVederlag',Math.round(globalVederlag * 100) / 100);
            $("#materialeKr").val(parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")).attr('data-materialeKr',Math.round(globalMaterialeUdgifter * 100) / 100);
            $("#globalMaterialeUdgifterText").html(globalMaterialeUdgifterText);
            $("#calculatedprice").attr('placeholder',parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ",")).attr('data-calculatedprice',Math.round((globalVederlag) * 100) / 100);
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
            if(parseFloat($("#calculatedprice").attr('data-calculatedprice')) >= 0)
            {
                calculatedPrice =  parseFloat($("#calculatedprice").attr('data-calculatedprice'))
            }
            
            if((parseInt($("#calculatedprice").val()) < 0) && $("#calculatedprice").val().length >= 1)
            {
                $("#calculatedprice").val('');
            }
            
            
            if(($("#calculatedprice").val() != $("#calculatedprice").attr('data-calculatedprice')) && $("#calculatedprice").val().length >= 1)
            {
                newTime = parseFloat($("#calculatedprice").val().replace(",", "."));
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
            var daekning = Math.round(((newTime-omk)/newTime*100) * 100) / 100;
            if(daekning >= 0)
            {
            
            }
            else
            {
                daekning = 0;
            }
            $("#statusDaekningsbidrag").text(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + daekning + ") %");
        }
        $(document).ready(function()
        {
            $('#show_hide').hide();
            $('#rengo_container').hide();
        });
        function update_documentlist()
        {
            $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
            $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
            $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());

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
            $("#row_"+id).remove();
            update_sum();
            // updateFloorType();
            updateFloorCodes(id);
        }
        function add_new_line(lokalebetegnelse,type,kvm,program,procent,floortype,floorcode,bemaerkning)
        {
            // alert('add_new_line');
            var newID = makeid();
            var id = 'lokaltid';
            var $tr = $("#row_"+id);
            var $clone = $tr.clone();
            var $clone = $tr.clone().attr('id', 'row_' + newID);
            $("#rowVal").val(newID);
            $("#rowVal").attr("floor-values", (newID) );
            $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val(type);
            $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID).val(kvm);
            $clone.find('.hverdag').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'hverdag[' +  newID+']').removeClass("hverdag_"+id).addClass("hverdag_"+newID).val(program);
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
                $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID).val(lokalerValue);
            @php
            }
            else
            {
            @endphp
                $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID).val(procent);
            @php
            }
            @endphp
            
            $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID).val(bemaerkning);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            if(!empty($paid_translation))
            {
            @endphp
            $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng[' +  newID+']').attr('id', 'bemaerkning_eng_' +  newID).html(bemaerkning);
            $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans[' +  newID+']').attr('id', 'bemaerkning_trans_' +  newID).val(bemaerkning);
            @php
            }
            @endphp

            // $clone.find('.floortype').attr('onchange',"updateFloorType('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').removeClass("floortype_"+id).addClass("floortype_"+newID).val(floortype);
        
            $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur', "updateFloorTypes('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').attr('id', 'floortype_' +  newID).removeClass("floortype_"+id).addClass("floortype_"+newID).val(floortype);

            $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('data-localid', newID).attr('name', 'floorcode[' +  newID+']').attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(floorcode);

            $clone.find('.deleteLine').attr('data-localid', newID).attr('onclick',"deleteLine('"+newID+"');");
            $clone.find('.dublicateLine').attr('data-localid', newID).attr('onclick',"dublicateLine('"+newID+"');");
            $clone.find('.timesum').attr('id', 'tid_'+newID);
            $clone.find('.moneysum').attr('id', 'ydelse_'+newID);
            $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']').attr('id', 'lokalebetegnelse_'+newID).val(lokalebetegnelse);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            if(!empty($paid_translation))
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
            $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", false);
                $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(0);
            
                $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'').css("display", "none");

            $("#row_lokaltid").before($clone);
            if(id == "lokaltid")
            {
                //update_lineTime(newID, 'l');
            }
            else
            {
                //update_lineTime(newID,'clone'); //NYT!
            }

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
        }
        function dublicateLine(id,type)
        {
            // alert('dublicateLine');
            var newID = makeid();
            var $tr    = $("#row_"+id);
            var $clone = $tr.clone();
            var $clone = $tr.clone().attr('id', 'row_' + newID);
            var floorTypeVal = $('#floortype_'+$("#rowVal").val()).val();
            var rowsIds = $("#rowVal").attr("floor-values");
            $("#rowVal").attr("floor-values", (rowsIds + ',' + newID));
            var floorCodeVal = parseInt($('#floorcode_'+$("#rowVal").val()).val())+1;
            $("#rowVal").val(newID);
            $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']');
            @php
            // if($fetchCompany->c_modul_translate == 1)
            if(!empty($paid_translation))
            {
            @endphp
                $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng[' +  newID+']').attr('id', 'lokalebetegnelse_eng_' +  newID);
                $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans[' +  newID+']');
            @php
            }
            @endphp
            if(type == null)
            {
                $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val($tr.find('.lokaletype').val());
            }
            else
            {
                $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val(type);     
            }
            $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID);
            $clone.find('.hverdag').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'hverdag[' +  newID+']').removeClass("hverdag_"+id).addClass("hverdag_"+newID).val($tr.find('.hverdag').val());
            $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID);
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
                    $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"');").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').val(lokalerValue);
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
            $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            if(!empty($paid_translation))
            {
            @endphp
                $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng[' +  newID+']').attr('id', 'bemaerkning_eng_' +  newID);
                $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans[' +  newID+']').attr('id', 'bemaerkning_trans_' +  newID);
            @php
            }
            @endphp
            $clone.find('.deleteLine').attr('data-localid', newID).attr('onclick',"deleteLine('"+newID+"');");
            
            $clone.find('.dublicateLine').attr('data-localid', newID).attr('onclick',"dublicateLine('"+newID+"');");
            
            $clone.find('.timesum').attr('id', 'tid_'+newID);
            
            $clone.find('.moneysum').attr('id', 'ydelse_'+newID);
            if($clone.find('.lokalebetegnelse').val()=='')
            {
                $clone.find('.lokalebetegnelse').val('Aktivitetsrum');
            }
            $clone.find('.lokalebetegnelse').attr('id', 'lokalebetegnelse_'+newID);
            @php
            // if($fetchCompany->c_modul_translate == 1)
            if(!empty($paid_translation))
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
            if(id == "lokaltid")
            {
                if(parseInt($("#hverdageBase").val())== 1)
                {
                    $clone.find('.hverdag').val(1);
                }
                else if(parseInt($("#hverdageBase").val())== 6)
                {
                    $clone.find('.hverdag').val(3);
                }
                else if(parseInt($("#hverdageBase").val())== 15)
                {
                    $clone.find('.hverdag').val(8);
                }
                else if(parseInt($("#hverdageBase").val())== 29)
                {
                    $clone.find('.hverdag').val(17);
                }
                else if(parseInt($("#hverdageBase").val())== 49 || $("#hverdageBase").val() == "I")
                {
                    $clone.find('.hverdag').val(31);
                }
                else if(parseInt($("#hverdageBase").val())== 76)
                {
                    $clone.find('.hverdag').val(51);
                }
                else if(parseInt($("#hverdageBase").val())== 111)
                {
                    $clone.find('.hverdag').val(78);
                }
                else
                {
                    $clone.find('.hverdag').val($("#hverdageBase").val());
                }
            }
            
            $("#row_lokaltid").before($clone);
            if(id == "lokaltid")
            {    
                update_lineTime(newID,type);
            }
            else
            {
                update_lineTime(newID,'clone'); //NYT!
            }
            var lokale = $clone.find('.lokalebetegnelse').val();
            update_lokalerlist();
            updateCopyFloorTypes(id, newID);
            @php 
            if($trans_check==1) 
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
                if(!empty($paid_translation))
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
        }
        function update_allLines()
        {
            loadPrices();
            $( ".clonable" ).each(function(){
                update_lineTime($( this ).find('.dublicateLine').attr('data-localid'));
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
            
                $('#status_gulv').html('Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
            
            
            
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
                    $('#status_gulv').html('Pris for gulvvask: '+parseFloat(Math.round(localPrice * 100) / 100).toFixed(2).replace(".", ",") +' kr.');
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

        $(document).on('change', '.changecalculatedVindue', function() {
            changecalculatedVindue();
        });

        $(document).on('change', '.changecalculatedGulv', function() {
            changecalculatedGulv();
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

        });

        function make_dd()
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
        
                });
      
                if(localVal >= base || base == "xxx")
                {
                    //Her vi fixer tiden
                    if(base == 1)
                    {
                        $(this).val(1);
                    }
                    else if(base == 6)
                    {
                        $(this).val(3);
                    }
                    else if(base == 15)
                    {
                        $(this).val(8);
                    }
                    else if(base == 29)
                    {
                        $(this).val(17);
                    }
                    else if(base == 49)
                    {
                        $(this).val(31);
                    }
                    else if(base == 76)
                    {
                        $(this).val(51);
                    }
                    else if(base == 111)
                    {
                        $(this).val(78);
                    }
                    else
                    {
                        $(this).val(base);
                    }
        
                }
                else
                {
                    $(this).val(localVal);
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
    
            });
            update_allLines();
        }
        $(document).on('change', '#hverdageBase', function() {
            make_dd();
            update_allLines();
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
                        add_new_line(lokalebetegnelse, lokaletype, kvm, hverdag, procent, floortype, floorcode, bemaerkning);
                        lokalebetegnelse, hverdag, lokaletype, kvm, procent, floortype, floorcode, bemaerkning = undefined;
                    }
                }
            } 
            else 
            {
                //dublicateLine('lokaltid');
                add_new_line("Aktivitetsrum", 26, "0,00", "xxx", "100", "", '00'+1, "");
            };

            $('#opret_tilbud').submit(function(e) {
                $('#opret_tilbud').dumbFormState('remove');
                remove_all = window.setTimeout(function(){ $('#opret_tilbud').dumbFormState('remove'); }, 250);
            });
            update_allLines();
        });
        function  DragSelect(dataT) 
        {  
            // e=event
            //url: "https://app.clebiz.dk/index.php/member/tilbud/template/"+dataT,
            //url: "https://app.clebiz.dk/index.php/member/tilbud/template/"+dataT,
            //url: "http://localhost/clebiz/app/public/index.php/member/tilbud/template/"+dataT,
            
            $.ajax({
                type:"POST",
                url: "{{secure_url('tilbud/template')}}/"+dataT,
                data: { _token : '{{ csrf_token() }}' },
                success:function(data){
                    str = data.replace(/\s+/g, '');
                    if(str=='pre')
                    {
                        $('#show_hide').hide();
                        $('#hide_show').show();
                        $('#rengo_container').hide();
                    }
                    else if(str=='rengo')
                    {
                        $('#show_hide').hide();
                        $('#hide_show').hide();
                        $('#rengo_container').show();
                    }
                    else
                    {
                        $('#show_hide').show();
                        $('#hide_show').hide();
                        $('#rengo_container').hide();
                    }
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

        function updateFloorCodes(codeRowId) 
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
                            // alert('BBBBB = '+ftsAr[floortype]);
                            //   if(!ftsAr[floortype])
                            //   {
                            //     ftsAr[floortype] = new Array();
                            //     ftsAr[floortype] = 1;
                            //   }
                            //   else
                            //   {
                            //     ftsAr[floortype] = ftsAr[floortype] + 1;
                            //   }
                        }
                        //alert('aaaaaa');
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
                        // if(floortype == passTypeVal){
                        if(eval(ftsAr[floortype]) < 10)
                            $('#floorcode_'+index).val('00'+ftsAr[floortype]); 
                        else if(eval(ftsAr[floortype]) < 100)
                            $('#floorcode_'+index).val('0'+ftsAr[floortype]);
                        else
                            $('#floorcode_'+index).val(ftsAr[floortype]);
                        // }
                    }
                }
            });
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

        $(document).on('change', '.lokaletype', function() {
              var lokaletype_id = $(this).val();
              var frmProcent = $(this).attr('data-localid');
              var txtLokalerValue = $('#txtLokalerValue_'+lokaletype_id).val();

              if(txtLokalerValue == undefined)
              {
                $('.procent_'+frmProcent).val('100');
              }
              else
              {
                $('.procent_'+frmProcent).val(txtLokalerValue);
              }
              update_lineTime(frmProcent);
          });
        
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
            var lokalerId_arr = $('input[name^=txtLokalerId]');
            var lokalerVal_arr = $('input[name^=txtLokalerValue]');
            var lokalerVals = [];
            var lokalerIds = [];
            $.each(lokalerId_arr, function(index, el) {
                // push the value in the vdo array
                lokalerIds.push($(el).val());
            });

            $.each(lokalerVal_arr, function(index, el) {
                // push the value in the vdo array
                lokalerVals.push($(el).val());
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
                            $('#txtLokalerValue_'+lokaletype).val(response[1]);
                            var lokaletype = $('#lokaletype_default_lokaltid').val();
                            var lokaletypeValue = $('#lokaletypeValue').val();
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
            );
        });

        $("#lokalerSort").sortable({
            stop: function stopCallback(event, ui) {
                updateFloorType();
            }
        });
        
    });
    
</script>
 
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
                if(!empty($paid_translation))
                {
                @endphp
                var checkk = 1;
                @php
                }
                @endphp
                if(txt != '' && checkk == 1)
                {
                    var v = this;
                    $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                    $(this).next('input').html('');
                    $(this).next('.bemaerkning_trans').val();
                    setTimeout(function(){
                        var iframe = $("<iframe>");
                        iframe.attr('name', 'myiframe' + '_' + bem_id_unique);
                        iframe.attr('id', 'myiframe' + '_' + bem_id_unique);
                        iframe.attr('class', 'myiframe');
                        iframe.attr('src', "{{ secure_url('/translator/en') }}/txt?txt="+txt);
                        iframe.attr('style', "border: 0px;padding:0px; margin:0px; overflow: hidden; width: 100%; height: 25px;");
                        iframe.attr('scrolling', 'no');
                        $(v).next('.bemaerkning_eng').html(iframe);
                        setTimeout(function () {
                            var dataTranslate = '';
                            dataTranslate = $('#' + 'myiframe' + '_' + bem_id_unique).contents().find("font font").text();
                            $(v).next('label').html(dataTranslate);
                            $(v).next('.bemaerkning_trans').val(dataTranslate);
                            $(v).closest("div").find("input[type='hidden']").val(dataTranslate);
                        }, 2500);

                    }, 500);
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
                if(!empty($paid_translation))
                {
                @endphp
                var checkk = 1;
                @php
                }
                @endphp
                if(txt != '' && checkk == 1)
                {
                    var v = this;
                    $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                    $(this).next('input').html('');
                    $(this).next('.lokalebetegnelse_eng').val();                
                    
                    setTimeout(function(){
                        var iframe = $("<iframe>");
                        iframe.attr('name', 'myiframe1' + '_' + bem_id_unique);
                        iframe.attr('id', 'myiframe1' + '_' + bem_id_unique);
                        iframe.attr('class', 'myiframe1');
                        iframe.attr('src', "{{ secure_url('/translator/en') }}/txt?txt="+txt);
                        iframe.attr('style', "border: 0px;padding:0px; margin:0px; overflow: hidden; width: 100%; height: 25px;");
                        iframe.attr('scrolling', 'no');
                        $(v).next('.lokalebetegnelse_eng').html(iframe);
                        setTimeout(function () {
                            var dataTranslate = '';
                            dataTranslate = $('#'+'myiframe1' + '_' + bem_id_unique).contents().find("font font").text();
                            $(v).next('label').html(dataTranslate);
                            $(v).next('.lokalebetegnelse_trans').val(dataTranslate);
                            $(v).closest("div").find("input[type='hidden']").val(dataTranslate);
                            
                        }, 2500);
                        
                    }, 500);
                }
                else
                {
                    var v = this;
                    $(v).next('.lokalebetegnelse_eng').html('');
                    $(v).next('.lokalebetegnelse_trans').val('');
                }
                
            });

        $("body").on("dblclick", ".lokalebetegnelse_eng", function(){    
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
                    });

                }
               
            });
        $('#opret_tilbud').dumbFormState('remove');
        remove_all = window.setTimeout(function () { $('#opret_tilbud').dumbFormState('remove'); }, 1050);
    });
</script>
@endif
<style>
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
.tilbud-kopier 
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
  .tilbud-sideskift {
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
  .tilbud-slet { width: 4%; border:0px solid black; }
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
  }
@media (max-width: 1000px) {

th, td {

                font-size: 10px !important;

}

 

}

@media (min-width: 1001px) and (max-width: 1200px) { th, td {

                font-size: 12px !important;

}
</style>
@endsection
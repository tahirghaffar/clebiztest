@extends('layouts.oldtemplatetilbud')
@section('content')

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
        background: #ffffff;
        padding: 7px;
        border-top: 1px solid  #4d4d4d;
    }
    #lokalerSort li:nth-of-type(odd)
    {
        background: #CCCCCC;
    }
    #lokalerSort li:nth-of-type(even) {
    background-color:#fff;
    }
    .lokalebetegnelse {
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
    .tilbud-msg2{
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
        /* .tilbud-msg { width: 4%; border:0px solid black; } */
        .tilbud-kopier { width: 5%; border:0px solid black; }
        .tilbud-sideskift {width: 2%;border: 0px solid black;margin-left: 10px;}
        #lokalerSort .tilbud-sideskift {margin-top: -12px;}
    
    }
    
    .btn 
    {
        font-size: 12px !important;
    }
    .k-arrow 
    {
        padding-top: 5 !important;
        float: right !important;
    }
    .icon-left 
    {
        float:left !important;
        padding-top: 3px !important;
    }
    .modal-dialog-days-cb
    {
        width: 280px !important;
    }
    @media (max-width: 1450px) {
    .overblik 
    {
        float: none !important;
        width: 100% !important;
    }
    
    }
    @media (max-width: 1000px) {
    th, td 
    {
        font-size: 10px !important;
    }
    
    }
    @media (min-width: 1001px) and (max-width: 1200px) {
    th, td 
    {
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
    @media (max-width: 1000px) 
    {
        th, td 
        {
            font-size: 10px !important;
        }
    
     
    
    }
    
    @media (min-width: 1001px) and (max-width: 1200px) { 
        th, td {
    
                    font-size: 12px !important;
    
                }
    }
    .spinner {
    border: 6px solid #f3f3f3;       /* Light gray */
    border-top: 6px solid #3498db;   /* Blue */
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
    </style>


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
        <li><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
        {{-- <li><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li> --}}
        <li><a href="{{ secure_url('/tilbud/opretnew') }}"> Opret tilbud</a></li>
        {{-- <li><a href="{{ secure_url('tilbud/ret/'.$id) }}"> Ret tilbud</a></li> --}}
        <li class="{{ str_starts_with(url()->current(), secure_url('/tilbud/vinduespoleringretnew')) ? 'current' : '' }}">
            <a class="{{ str_starts_with(url()->current(), secure_url('/tilbud/vinduespoleringretnew')) ? 'current' : '' }}" href="{{ secure_url('/tilbud/vinduespoleringretnew') }}">vinduespolering ret</a>
        </li>
        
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

function showRectShapeSmall(svg, ns, id, field, x, y, w, h, stroke, stroke_width, fill)
{
    var rect = document.createElementNS(ns, 'rect');
    // rect.setAttributeNS(null, 'class', 'rect');
    rect.setAttributeNS(null, 'id', id);
    rect.setAttributeNS(null, 'field', field);
    rect.setAttributeNS(null, 'x', x);
    rect.setAttributeNS(null, 'y', y);
    rect.setAttributeNS(null, 'width', w);
    rect.setAttributeNS(null, 'height', h);
    rect.setAttributeNS(null, 'stroke', stroke);
    rect.setAttributeNS(null, 'stroke-width', stroke_width);
    rect.setAttributeNS(null, 'fill', fill);
    svg.appendChild(rect);
}

</script>


@if(isset($message))
{{ $message }}
@endif
<h2>Ret tilbud</h2>
@include('layouts.oldtemplate.alert')
<!--<div id="msg"></div>-->
@if($fetchCompany->member_ship == 'pro')
    
    <div id="alert_msg"></div>
@endif
<form method="post" id="ret_tilbud" action="{{ secure_url('/tilbud/retnewTilbud/'.$id) }}"  onsubmit="return validateForm()">
    @csrf
    <input type="hidden" id="DoAjaxInProcess" value="0"/>
    <input type="hidden" id="tilbudId" name="tilbudId" value="{{$id}}"/>
    <input type="hidden" id="foredit_id" name="foredit_id" value="{{$foredit_id}}"/>
    <input type="hidden" id="offer_name" name="offer_name" value="vindues"/>

    <input type="hidden" id="tilbudType" value="E"/>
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
                            <input type="text" class="form-control" name="titel" id="txttitel" placeholder="Skriv titel" value="{{ @$tilbud->titel }}">
                            <div id="diverrortitel" style="display:none;" class="alert alert-danger alert-dismissable">
                                <i class="icon-remove-sign"></i> 
                                <label></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Kunde</label>
                            <div id="kundeOld">
                                <select name="kunde" id="kunde_select"  class="form-control kunde_select">
                                    @if(!isset($tilbud->kundeid) || $tilbud->kundeid == 0 || $tilbud->kundeid == '' )
                                        <option value="0" selected="selected">Ingen kunde endnu</option>
                                    @else 
                                        @foreach($kunder as $k)
                                            <option value="{{ $k->id }}" {{ (isset($tilbud->kundeid) && ($tilbud->kundeid  == $k->id)) ? 'selected="selected"' : '' }}>{{ $k->navn }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div id="diverrorkunde_select" style="display:none;" class="alert alert-danger alert-dismissable">
                                    <i class="icon-remove-sign"></i> 
                                    <label></label>
                                </div>
                            </div>
                            <input name="kundeNewOrOld" id="kundeNewOrOld" value="kundeOld" type="hidden">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status"  class="form-control">
                                <option value="Igangværende" {{ (@$tilbud->status  == "Igangværende") ? 'selected="selected"' : '' }}>Igangværende</option>
                                <option value="Afsendt" {{ (@$tilbud->status  == "Afsendt") ? 'selected="selected"' : '' }}>Afsendt</option>
                                <option value="Accept" {{ (@$tilbud->status  == "Accept") ? 'selected="selected"' : '' }}>Accept</option>
                                <option value="Afslag" {{ (@$tilbud->status  == "Afslag") ? 'selected="selected"' : '' }}>Afslag</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Oprettelses dato</label>
                            <div class="input-group">
                                <input type="text" name="dato" class="form-control datepicker " value="{{ date("d-m-Y",@$tilbud->tilbudOprettet) }}">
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
                <h3><i class="icon-gear"></i> vinduespolering</h3>
                </div>
 
                <div class="widget-content">
                     <div class="row">
                        <div class="form-group">
                            <label class="col-md-4 control-label">Fortjeneste</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueFortjeneste" value="{{ @$tilbud->extraVindueFortjeneste  }}">
                                    <span class="input-group-addon">%</span>  
                                </div>
                            </div>
                        </div>
                        <div  class="form-group" style="border-bottom: 2px solid #CCCCCC"><hr></div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Indvendig polering</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueIndvendige" value="{{ @$tilbud->extraVindueIndvendige }}">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input 
                                        type="text" 
                                        class="form-control changecalculatedVindue" 
                                        name="extraVindueIndvendigecalculatedprice"  
                                        id="extraVindueIndvendigecalculatedprice"  
                                        min="0" 
                                        value="{{ old('extraVindueIndvendigecalculatedprice', @$tilbud->extraVindueIndvendigecalculatedprice) }}">

                                    <!-- <input class="form-control changecalculatedVindue"  type="text" name="extraVindueIndvendigecalculatedprice"  id="extraVindueIndvendigecalculatedprice"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueIndvendigecalculatedprice) >= 1) ? 'value="'.@$tilbud->extraVindueIndvendigecalculatedprice.'"' : '' }}> -->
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
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueUdvendige" value="{{ @$tilbud->extraVindueUdvendige }}">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input 
                                        class="form-control changecalculatedVindue"  
                                        type="text" 
                                        name="extraVindueUdvendigecalculatedprice"  
                                        id="extraVindueUdvendigecalculatedprice"  
                                        placeholder="0" 
                                        min="0"  
                                        value="{{ old('extraVindueUdvendigecalculatedprice', @$tilbud->extraVindueUdvendigecalculatedprice) }}"
                                    >
                                    <!-- <input class="form-control changecalculatedVindue"  type="text" name="extraVindueUdvendigecalculatedprice"  id="extraVindueUdvendigecalculatedprice"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueUdvendigecalculatedprice) >= 1) ? 'value="'.@$tilbud->extraVindueUdvendigecalculatedprice.'"' : '' }}> -->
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
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueInterne" value="{{ @$tilbud->extraVindueInterne }}">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input 
                                        class="form-control changecalculatedVindue"  
                                        type="text" 
                                        name="extraVindueInternecalculatedprice"  
                                        id="extraVindueInternecalculatedprice"  
                                        placeholder="0" 
                                        min="0"  
                                        value="{{ old('extraVindueInternecalculatedprice', @$tilbud->extraVindueInternecalculatedprice) }}"
                                    >
                                    <!-- <input class="form-control changecalculatedVindue"  type="text" name="extraVindueInternecalculatedprice"  id="extraVindueInternecalculatedprice"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueInternecalculatedprice) >= 1) ? 'value="'.@$tilbud->extraVindueInternecalculatedprice.'"' : '' }}> -->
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
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueAfrensning" value="{{ @$tilbud->extraVindueAfrensning }}">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input 
                                        class="form-control changecalculatedVindue"  
                                        type="text" 
                                        name="extraVindueAfrensningcalculatedprice"  
                                        id="extraVindueAfrensningcalculatedprice"  
                                        placeholder="0" 
                                        min="0"  
                                        value="{{ old('extraVindueAfrensningcalculatedprice', @$tilbud->extraVindueAfrensningcalculatedprice) }}"
                                    >

                                    <!-- <input class="form-control changecalculatedVindue"  type="text" name="extraVindueAfrensningcalculatedprice"  id="extraVindueAfrensningcalculatedprice"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueAfrensningcalculatedprice) >= 1) ? 'value="'.@$tilbud->extraVindueAfrensningcalculatedprice.'"' : '' }}> -->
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
                                    <input class="form-control changecalculatedVindue" type="text" name="extraVindueAndet" value="{{ @$tilbud->extraVindueAndet }}">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input 
                                        class="form-control changecalculatedVindue"  
                                        type="text" 
                                        name="extraVindueAndetcalculatedprice"  
                                        id="extraVindueAndetcalculatedprice"  
                                        placeholder="0" 
                                        min="0"  
                                        value="{{ old('extraVindueAndetcalculatedprice', @$tilbud->extraVindueAndetcalculatedprice) }}"
                                    >

                                    <!-- <input class="form-control changecalculatedVindue"  type="text" name="extraVindueAndetcalculatedprice"  id="extraVindueAndetcalculatedprice"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueAndetcalculatedprice) >= 1) ? 'value="'.@$tilbud->extraVindueAndetcalculatedprice.'"' : '' }}> -->
                                    <span class="input-group-addon">kr.</span>  
                                </div>
                                <span class="help-block" id="statusextraVindueAndetcalculatedprice">+0 kr</span>
                                <span class="help-block" id="statusDaekningsbidragextraVindueAndetcalculatedprice">Dækningsgrad ikke beregnet</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    @php $i= 0; @endphp
    <div class="row">
        
     
        <div class="row" style="padding-right:15px !important;">
            <div class="col-md-12" style="float:right;">
                <div class="widget widget-blue">
                    <div class="widget-title">
                        <h3><i class="icon-plus-sign"></i> Vinduespolering</h3>
                    </div>
                    
                    <div class="widget-content">
                        <div class="row">
                            <div id="status_vinduespudsning">Der er ikke valgt vinduespolering</div>
                            
                        </div>
                    </div>
                </div>
                 

                

            </div>
            <div class="col-md-12" style="float:right;">
                <div class="widget widget-blue">
                <div class="widget-title">
                    <h3><i class="icon-plus-sign"></i> Kommentarfelt</h3>
                </div>
                
                <div class="widget-content">
                    <div class="row">
                    <div class="form-group">
                             <div class="help-block">
                                <textarea id="opretcommentNote" name="opretcommentNote" class="form-control" rows="4" value="">{{@$tilbud->opretcommentNote}}</textarea>
                            </div>
                        </div>
                </div>
                
                </div>
           
            </div>
            <div class="col-md-8" style="float:left; padding-left: 0px; padding-right: 0px;">
                 
                 
            </div>
        </div>
        </div>
        
        <h3>Tilpas tilbud</h3>
        <div class="row" style="padding-right:15px !important;">
            
    
            <div class="col-md-12">
                <div class="widget widget-red">
                <div class="widget-title">
                    <h3><i class="icon-check"></i> Vælg dokumenter</h3>
                </div>
                
                <div class="widget-content">
                    <div class="form-group">
        @php
        if(isset($fetchCompany->setting_payment))
        {
            $info=json_decode($fetchCompany->setting_payment);   
        }
        else 
        {
            $info = array();    
        }
        $trail=false;
        if(isset($info->prove) && $info->prove > ""){
            $trail=true;
        }
        @endphp
                    <label>Vælg skabelon</label>
    <?php
    if(isset($getSkabelon->template) && ($getSkabelon->template  == 'premium'))
    {
    ?>
    <input type="hidden" name="skabelon_db_id" id="skabelon_db_id" value="premium">
    <?php
    }
    else
    if(isset($getSkabelon->template) && ($getSkabelon->template  == 'basis'))
    {
    ?>
    <input type="hidden" name="skabelon_db_id" id="skabelon_db_id" value="basis">
    <?php
    }
    else
    {
    ?>
    <input type="hidden" name="skabelon_db_id" id="skabelon_db_id" value="{{@$getSkabelon->template}}">
    <?php
    }
    ?>
                    <select name="skabelon" class="form-control" onchange="DragSelect(this.value)" id="skabelon_id">
                        
                         @foreach(@$skabeloner as $s)
                        <option value="{{ @$s->id }}" {{ (@$getSkabelon->template  == @$s->titel) ? 'selected="selected"' : '' }}>{{ @$s->titel }}</option>
                        @endforeach
                    </select>
                    </div>
                    <!-- @if($fetchCompany->member_ship == 'pro')
                    <div id="need_lokalekode" class="form-group">
                        @php 
                        if(isset($tilbud->need_lokalekode_val) && $tilbud->need_lokalekode_val == 1)
                        { 
                            $checked = 'checked';  
                        }
                        else 
                        {
                            $checked = '';
                        } 
                        @endphp
                        <input type="checkbox" id="need_lokalekode_val" name="need_lokalekode_val" value="1" {{$checked}} >
                        <label style="font-weight: normal !important;">Skjul kvadratmeter i tilbud</label>
                    </div>
                    @endif -->
                    <div class="row">
                    <div>
                        <h4>Dokumenter til tilbudsgenerering</h4>
                        @php
                        $sider = array();
                        // echo $tilbud->dokumenterSorted_cus_smp_new;
                        if(@$getSkabelon->relation!=3 && @$getSkabelon->relation!=4 && @$getSkabelon->relation!=5 && @$getSkabelon->relation!=6 && @$getSkabelon->relation!=7&& @$getSkabelon->relation!=8&& @$getSkabelon->relation!=9)
                        {
                            if(@$getSkabelon->relation==1) 
                            {
                                $baseSider = explode(",",@$tilbud->dokumenterSorted_cus);
                                foreach(@$baseSider as $d)
                                {
                                    if(@$d[0] == "s")
                                    {
                                        if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                        if(substr(@$d, 5) == 'intro') { $n = 'Index'; }
                                        if(substr(@$d, 5) == 'tilbud') { $n = 'Intro'; }
                                        if(substr(@$d, 5) == 'service') { $n = 'Økonomi'; }
                                        if(substr(@$d, 5) == 'rengoring') { $n = 'Resumé'; }
                                        if(substr(@$d, 5) == 'nservice' || substr(@$d, 5) == 'NService') { $n = 'Service'; }
                                        if(substr(@$d, 5) == 'bleg') { $n = 'Bilag'; }
                                        if(substr(@$d, 5) == 'eservice' || substr(@$d, 5) == 'EService') { $n = 'Service Aftale'; }
                                        if(substr(@$d, 5) == 'Kviltest' || substr(@$d, 5) == 'kviltest' ) { $n = 'Kvalitet'; }
                                        if(substr(@$d, 5) == 'Miljo' || substr(@$d, 5) == 'miljo' ) { $n = 'Miljø'; }
                                        if(substr(@$d, 5) == 'Personal' || substr(@$d, 5) == 'personal' ) { $n = 'Personale'; }

                                        $sider[] = array(
                                                            'id' => substr(@$d, 5),
                                                            'callid' => @$d,
                                                            'type' => 'skabelon',
                                                            'navn' => @$n,
                                                            'class' => 'btn-success',
                                                        );

                                    }
                                    else 
                                    {
                                        $dok = DB::table('dokumenter')
                                                    ->where('id','=',substr(@$d, 4))
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->first();
                                        if(!empty($dok) && count((array)$dok) > 0)
                                        {
                                            if(@$dok->dato == 0 && @$dok->id >= 1)
                                            {

                                            }
                                            elseif(@$dok->id >= 1)
                                            {
                                                // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                                // {
                                                    $sider[] = array(
                                                                        'id' => substr(@$d, 4), //data-id
                                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                                        'type' => 'dokument',
                                                                        'navn' => @$dok->titel, //Pdf
                                                                        'class' => 'btn-info',
                                                                    );
                                                // }
                                            }
                                        }
                                        
                                    }

                                }
                            }
                            else 
                            {
                                $baseSider = explode(",",@$tilbud->dokumenterSorted);   
                                foreach(@$baseSider as $d)
                                {
                                    if(@$d[0] == "s")
                                    {
                                        if(substr(@$d, 5) == 'forside') { $n = 'Forside (Fra skabelon)'; }
                                        if(substr(@$d, 5) == 'intro') { $n = 'Introduktionsbrev (Fra skabelon)'; }
                                        if(substr(@$d, 5) == 'tilbud') { $n = 'Tilbudsspecifikation (Fra skabelon)'; }
                                        if(substr(@$d, 5) == 'service') { $n = 'Servicebeskrivelse (Fra skabelon)'; }
                                        if(substr(@$d, 5) == 'rengoring') { $n = 'Rengøringsinskruktion (Fra skabelon)'; }
                                        if(substr(@$d, 5) == 'aftale') { $n = 'Serviceaftale (Fra skabelon)'; }
                                        $sider[] = array(
                                                'id' => substr(@$d, 5),
                                                'callid' => @$d,
                                                'type' => 'skabelon',
                                                'navn' => @$n,
                                                'class' => 'btn-success',
                                        );

                                    }
                                    else 
                                    {
                                        
                                        $dok = DB::table('dokumenter')
                                                    ->where('id','=',substr(@$d, 4))
                                                    ->where('company_id','=',@$fetchCompany->id)
                                                    ->first();
                                        if(!empty($dok) && count((array)$dok) > 0)
                                        {
                                            if(@$dok->dato == 0 && @$dok->id >= 1)
                                            {
                                                // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                                // {
                                                    $sider[] = array(
                                                            'id' => substr(@$d, 4), //data-id
                                                            'callid' => 'doc_'.@$dok->id, //ID
                                                            'type' => 'dokument',
                                                            'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                            'class' => 'btn-danger',
                                                    );
                                                // }
                                            }
                                            elseif($dok->id >= 1)
                                            {
                                                // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                                // {
                                                    $sider[] = array(
                                                            'id' => substr(@$d, 4), //data-id
                                                            'callid' => 'doc_'.@$dok->id, //ID
                                                            'type' => 'dokument',
                                                            'navn' => @$dok->titel, //Pdf
                                                            'class' => 'btn-info',
                                                    );
                                                // }
                                            }
                                        }
                                    }
                                }
                                
                            }
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==4)
                        {

                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr(@$d, 5) == 'index') { $n = 'Index'; }
                                    if(substr(@$d, 5) == 'intro') { $n = 'Intro'; }
                                    if(substr(@$d, 5) == 'profil') { $n = 'Profil'; }
                                    if(substr(@$d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                                    if(substr(@$d, 5) == 'service') { $n = 'Økonomi'; }
                                    if(substr(@$d, 5) == 'nservice') { $n = 'Serviceplan'; }
                                    if(substr(@$d, 5) == 'eservice') { $n = 'Service Aftale'; }
                                    if(substr(@$d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                                    if(substr(@$d, 5) == 'miljo') { $n = 'Miljø'; }
                                    if(substr(@$d, 5) == 'personal') { $n = 'Personale'; }
                                    if(substr(@$d, 5) == 'ydelser') { $n = 'Ydelser'; }



                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==5)
                        {

                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr(@$d, 5) == 'index') { $n = 'Index'; }
                                    if(substr(@$d, 5) == 'intro') { $n = 'Intro'; }
                                    if(substr(@$d, 5) == 'profil') { $n = 'Profil'; }
                                    if(substr(@$d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                                    if(substr(@$d, 5) == 'service') { $n = 'Økonomi'; }
                                    if(substr(@$d, 5) == 'nservice') { $n = 'Serviceplan'; }
                                    if(substr(@$d, 5) == 'eservice') { $n = 'Service Aftale'; }
                                    if(substr(@$d, 5) == 'ydelser') { $n = 'Ydelser'; }



                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==6)
                        {

                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr(@$d, 5) == 'index') { $n = 'Index'; }
                                    if(substr(@$d, 5) == 'intro') { $n = 'Intro'; }
                                    if(substr(@$d, 5) == 'profil') { $n = 'Profil'; }
                                    if(substr(@$d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                                    if(substr(@$d, 5) == 'service') { $n = 'Økonomi'; }
                                    if(substr(@$d, 5) == 'nservice') { $n = 'Serviceplan'; }
                                    if(substr(@$d, 5) == 'eservice') { $n = 'Service Aftale'; }
                                    if(substr(@$d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                                    if(substr(@$d, 5) == 'miljo') { $n = 'Miljø'; }
                                    if(substr(@$d, 5) == 'personal') { $n = 'Personale'; }
                                    if(substr(@$d, 5) == 'ydelser') { $n = 'Ydelser'; }



                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==7)
                        {
 
                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);    
                            foreach(@$baseSider as $d)
                            {  
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }

                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );
 
                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==8)
                        {

                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr($d, 5) == 'hoved') { $n = 'Hovedrengøring'; }

                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else if(@$getSkabelon->relation!=3 && @$getSkabelon->relation==9)
                        {

                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }

                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        
                        }
                        else 
                        {
                            $baseSider = explode(",",@$tilbud->dokumenterSorted_cus_smp_new);
                            foreach(@$baseSider as $d)
                            {
                                if(@$d[0] == "s")
                                {   
                                    if(substr(@$d, 5) == 'forside') { $n = 'Forside'; }
                                    if(substr(@$d, 5) == 'index') { $n = 'Index'; }
                                    if(substr(@$d, 5) == 'intro') { $n = 'Intro'; }
                                    if(substr(@$d, 5) == 'profil') { $n = 'Profilbrochure'; }
                                    if(substr(@$d, 5) == 'service') { $n = 'Økonomi'; }
                                    if(substr(@$d, 5) == 'rengoring') { $n = 'Resumé'; }
                                    if(substr(@$d, 5) == 'nservice') { $n = 'Service'; }
                                    if(substr(@$d, 5) == 'eservice') { $n = 'Service Aftale'; }
                                    if(substr(@$d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                                    if(substr(@$d, 5) == 'miljo') { $n = 'Miljø'; }
                                    if(substr(@$d, 5) == 'personal') { $n = 'Personale'; }
                                    if(substr(@$d, 5) == 'ydelser') { $n = 'Ydelser'; }



                                    $sider[] = array(
                                            'id' => substr(@$d, 5),
                                            'callid' => @$d,
                                            'type' => 'skabelon',
                                            'navn' => @$n,
                                            'class' => 'btn-success',
                                    );

                                }
                                else 
                                {
                                    $dok = DB::table('dokumenter')
                                                ->where('id','=',substr(@$d, 4))
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                                    if(!empty($dok) && count((array)$dok) > 0)
                                    {
                                        if(@$dok->dato == 0 && @$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel .'(Slettet)', //Pdf
                                                        'class' => 'btn-danger',
                                                );
                                            // }
                                        }
                                        elseif(@$dok->id >= 1)
                                        {
                                            // if(!empty($d) && !empty($dok->id) && !empty($dok->titel))
                                            // {
                                                $sider[] = array(
                                                        'id' => substr(@$d, 4), //data-id
                                                        'callid' => 'doc_'.@$dok->id, //ID
                                                        'type' => 'dokument',
                                                        'navn' => @$dok->titel, //Pdf
                                                        'class' => 'btn-info',
                                                );
                                            // }
                                        }
                                    }
                                }
                            }
                        }
                        @endphp
                        <input type="hidden" id="doc_type" value="DB">
                        <input type="hidden" id="selected_pakage" value="<?= @$getSkabelon->relation; ?>">
                        <input type="hidden" name="dokumenterSorted" id="dokumenterSorted">
                        <input type="hidden" name="dokumenterSorted_cus" id="dokumenterSorted_cus">

                        <input type="hidden" name="dokumenterSorted_cus_smp_new" id="dokumenterSorted_cus_smp_new">
                        

                        <input type="hidden" name="old_template_selected" id="old_template_selected">
                        <input type="hidden" name="new_template_selected" id="new_template_selected">

                        <div id="vindues_container" style="display: none">
                            <ul id="sortable1" class="droptrue_cus_vindue" style="min-height: 50px">
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="intro" id="skab_forside">
                                Forside (Fra skabelon)
                                </li>
                                <li class="ui-state-default finger btn-success btn-sm" data-type="skabelon" data-id="vinduespolering" id="skab_vindue">
                                Vinduespolering (Fra skabelon)
                                </li>                          
                            </ul>
                        </div>
        
                        
                       
                      
                 
                     
                        <div id="show_default" >
                            <ul id="sortable1" class="droptrue_cus" style="min-height: 50px">
                                @foreach(@$sider as $s)  
                                    <li class="ui-state-default finger {{ @$s["class"] }} btn-sm" data-type="{{ @$s["type"] }}" data-id="{{ @$s["id"] }}" id="{{ @$s["callid"] }}">{{ @$s["navn"] }}</li>
                                @endforeach
                            </ul>
                        </div>
                        
                    </div>
                    </div>
        
                    
                <div>
                        <h4>Dokumenter du kan tilføje tilbudsgenerering</h4>
                        <ul id="sortable2" class="droptrue" style="min-height: 50px">
                         
                        @foreach(@$dokumenter as $d)
                            @if(!in_array("doc_".@$d->id ,@$baseSider))
                                <li class="ui-state-highlight finger btn-info btn-sm" data-type="dokument" data-id="{{  @$d->id }}" id="doc_{{  @$d->id }}">{{ @$d->titel }}</li>
                            @endif
                        @endforeach
                        </ul>
                    </div>
                </div>
            </div>  
        </div>
    </div>
    <div class="row">
        <input type="hidden" name="priceNormal" id="priceNormal" value="{{ @$priceNormal5 }}">
        <input type="hidden" name="priceVindueIndvendige" id="priceVindueIndvendige" value="{{ @$tilbud->priceVindueIndvendige }}">
        <input type="hidden" name="priceVindueUdvendige" id="priceVindueUdvendige" value="{{ @$tilbud->priceVindueUdvendige }}">
        <input type="hidden" name="priceVindueInterne" id="priceVindueInterne" value="{{ @$tilbud->priceVindueInterne }}">
        <input type="hidden" name="priceVindueAfrensning" id="priceVindueAfrensning" value="{{ @$tilbud->priceVindueAfrensning }}">
        <input type="hidden" name="priceVindueAndet" id="priceVindueAndet" value="{{ @$tilbud->priceVindueAndet }}">
        <input type="hidden" name="priceGulv" id="priceGulv" value="{{ @$tilbud->priceGulv }}">
        <input type="submit" class="col-md-12 btn btn-primary btn-lg se-tilbud-knap" value="Ret tilbud og tilpas dine tilbudsdokumenter" name="submit" />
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
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvPolish" value="{{ @$tilbud->extraGulvPolish }}" gulv="1">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Oliebehandling</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvOliering" value="{{ @$tilbud->extraGulvOliering }}" gulv="2">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Opskuring</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvOpskuring" value="{{ @$tilbud->extraGulvOpskuring }}" gulv="3">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Polering</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvPolering" value="{{ @$tilbud->extraGulvPolering }}" gulv="4">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrensning</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvAfrensning" value="{{ @$tilbud->extraGulvAfrensning }}" gulv="5">
                                    <span class="input-group-addon">kr</span> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Fortjeneste</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv" type="text" name="extraGulvFortjeneste" value="{{ isset($tilbud->extraGulvFortjeneste)?@$tilbud->extraGulvFortjeneste:0 }}" gulv="6">
                                    <span class="input-group-addon">%</span>  
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">Afrundet pris</label>
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <input class="form-control changecalculatedGulv"  type="text" name="calculatedpriceGulv"  id="calculatedpriceGulv"  placeholder="0" min="0"  {{ (strlen(@$tilbud->extraVindueIndvendigecalculatedprice) >= 1) ? 'value='.$tilbud->extraVindueIndvendigecalculatedprice.'' : '' }}>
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
@if($fetchCompany->member_ship == 'pro')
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
    @endif
        
        @if($fetchCompany->member_ship == 'pro')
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
                                                    <td style="text-align: center;"><input type="checkbox" value="1" name" name="thu[]" id="thu_0" class="ch_day"></td>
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
    @endif
<input type="hidden" name="openPopup" id="openPopup" value="0">
</form>
<input type="hidden" name="changeEditor" id="changeEditor" value="0">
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
<!-- <div id="loader1" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.7); z-index: 9999; text-align: center;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <div class="spinner"></div>
    </div>
</div> -->
@if($fetchCompany->member_ship == 'pro')
<script type="text/javascript">
$(document).on('click', '.smallCheckBox', function() 
{
    var localid = $(this).attr('data-localid');
    var row_id = $('#row_'+localid).attr('data-id');
    if(row_id == '0')
    {
        // savedTilbudLokler(localid);
        // console.log('modifiedTilbudLokler ==== 5555555555555555');
        modifiedTilbudLokler(localid);

    }
    var hverdagval = $(this).attr('data-hverdagval');
    $('#cb_hverdagval_modaldays').val(hverdagval);
    $('#cb_localid_modaldays').val(localid);

    let hverdagvalArray = hverdagval.split("");
    $('#cb_firstVal').val(hverdagvalArray[0]);
    $('#cb_secondVal').val(hverdagvalArray[1]);
    $('#cb_thirdVal').val(hverdagvalArray[2]);

    var hverdageBase_selected = $('option:selected', '#hverdageBase').attr('hverdagebaseval');
    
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
    // if($('#'+id_selected).is(":checked"))
    // {
    //     $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", true);
    //     if(lokalerId_int > 0)
    //     {
    //         $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(1);
    //     }
    // }
    // else
    // {
    //     $('#cb_s'+myArray[0]+'_'+id+'_'+myArray[1]).prop("checked", false);
    //     if(lokalerId_int > 0)
    //     {
    //         $('#lokalerDay_'+myArray[0]+'_'+myArray[1]+'_'+id).val(0);
    //     }
    // }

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
        $('#btnCBSubmit').prop('disabled', true);
        return false;
    }
    if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.")
        $('#btnCBSubmit').prop('disabled', true);
        return false;
    }

    if(first_val == 'I' && second_val == 'n' && third_val == 'g')
    {
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
            $('#btnCBSubmit').prop('disabled', false);
        }
        else
        {
            $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");  
            $('#btnCBSubmit').prop('disabled', true);      
        }
        return false;
    }

    if(first_val == '0' && second_val == 'x' && third_val == 'x')
    {
        if(count_first == 0 && count_second == 0 && count_third == 0)
        {
            $('#btnCBSubmit').prop('disabled', false);
        }
        else
        {
            $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
            $('#btnCBSubmit').prop('disabled', true);

        }
        return false;
    }
    $('#btnCBSubmit').prop('disabled', false);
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
        /*$(this).prop("checked", false);
        $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);*/
        $('#btnCBSubmit').prop('disabled', true);
        return false;
    }
    if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
    {
        $('#chMsg').html("Program Koden er ikke den samme som den valgte programkode.");
        /*$(this).prop("checked", false);
        $('.close').prop('disabled', true);
        $('#btnCBSubmit').prop('disabled', true);*/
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
    // $('#btnCBSubmit').prop('disabled', false);
    //console.log('lokalerDaysMonArr[0] ====='+lokalerDaysMonArr[0]);
    $.post(
            '{{ secure_url("/tilbud/opretLokaleDaysforedit") }}',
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

                        // setTimeout(function() 
                        //         {
                        //             $('#tilbud_msg_'+data.row_key).html('');
                        //         }, 2500);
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
<script>
$("#openTilbud").click(function() 
{
    var result = validateForm();
    if(result)
    {
        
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

        
        // updatedTilbudLokler();
        var foredit_id = parseInt($('#foredit_id').val());
        var tilbudId = parseInt($('#tilbudId').val());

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
        dataArray['skabelon'] = $('#skabelon_id').val();
        dataArray['skabelon_db'] = $('#skabelon_db_id').val();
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

        let indexreguleringPercentageArray = [];
        let indexreguleringTotalArray = [];
        let indexreguleringYearArray = [];

        indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
        indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
        indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get(); 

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

        dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
        dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
        dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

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
        dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
        dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
        dataArray['doc_type'] = $('#doc_type').val();
        json = JSON.stringify(dataArray);
        var tilbudType = $('#tilbudType').val();


        var obj = {
            type: "POST",
            url: "{{URL::to('/')}}/tilbud/savelineforedit",
            objData : {
                    _token : "{{ csrf_token() }}",
                    foredit_id: foredit_id,
                    tilbud_id: tilbudId,
                    tilbud_type: tilbudType,
                    update_skabeloner: 1,
                    data: dataArray
                },
            callback : function(data, textStatus, xhr){
                    // if(xhr.status == '200'){
                        const myArray = data.split("__");
                        if(myArray[0] == 1)
                        {
                            // var tilbudType2 = $('#tilbudType').val();
                            var foredit_id2 = parseInt($('#foredit_id').val());
                            document.getElementById('docPopup').src = "@php  echo secure_url('/tilbud/tekstpopup'); @endphp"+"/"+tilbudId+"/"+tilbudType+"/"+foredit_id2;
                            $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                            $("#closeTilbud").show();
                            $("#reloadTilbud").show();
                            $("#openTilbud").hide();
                            // setTimeout(function(){
                                    $('#docPopup').show();
                                    $('#loaderPopup').hide();
                            var skabelon_id = $('#skabelon_id').val();
                            $('#skabelon_db_id').val(skabelon_id);
                            //$('#old_template_selected').val(skabelon_id);
                            $('#new_template_selected').val(skabelon_id);
                            $('.tilbud_msg3').show();
                            $('#openPopup').val(1);
                                // }, 3000);
                        }
                        else
                        {
                            $('.tilbud_msg3').hide();
                        }
                    // }

                },
            callbackerror: function(data, textStatus, xhr){
                $('.tilbud_msg3').hide();
                alert('33. Internal Server Error');
                }

            }
            myajaxes.push(obj); 
            // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
            if($("#DoAjaxInProcess").val() == 0){
                do_ajax();
            }
    }
    
});
$("#reloadTilbud").click(function() 
{
    $('#loaderPopup').show();
    $('#docPopup').hide();
    document.getElementById('docPopup').src = '';
    
    // updatedTilbudLokler();
    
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
   

    
    var tilbudId = parseInt($('#tilbudId').val());
    var foredit_id = parseInt($('#foredit_id').val());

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
    dataArray['skabelon'] = $('#skabelon_id').val();
    dataArray['skabelon_db'] = $('#skabelon_db_id').val();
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

    let indexreguleringPercentageArray = [];
    let indexreguleringTotalArray = [];
    let indexreguleringYearArray = [];

    indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get(); 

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

    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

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

    dataArray['extraHelligdagstillaeg'] = $('#extraHelligdagstillaeg').val();
    dataArray['extraHelligdagstillaegNote'] = $('#extraHelligdagstillaegNote').val();
    dataArray['doc_type'] = $('#doc_type').val();
    json = JSON.stringify(dataArray);
    var tilbudType = $('#tilbudType').val();


    var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/savelineforedit",
        objData : {
                _token : "{{ csrf_token() }}",
                foredit_id: foredit_id,
                tilbud_id: tilbudId,
                tilbud_type: tilbudType,
                update_skabeloner: 1,
                data: dataArray
            },
        callback : function(data, textStatus, xhr){
                // if(xhr.status == '200'){
                    const myArray = data.split("__");
                    if(myArray[0] == 1)
                    {
                        // var tilbudType2 = $('#tilbudType').val();
                        var foredit_id2 = parseInt($('#foredit_id').val());
                        document.getElementById('docPopup').src = "@php  echo secure_url('/tilbud/tekstpopup'); @endphp"+"/"+tilbudId+"/"+tilbudType+"/"+foredit_id2;
                        // $("#slideTilbudDiv").animate({right: "0px"}, 1000);
                        // $("#closeTilbud").show();
                        // $("#reloadTilbud").show();
                        // $("#openTilbud").hide();
                        // setTimeout(function(){
                                $('#docPopup').show();
                                $('#loaderPopup').hide();
                        var skabelon_id = $('#skabelon_id').val();
                        $('#skabelon_db_id').val(skabelon_id);
                        $('#new_template_selected').val(skabelon_id);
                        //$('#old_template_selected').val(skabelon_id);
                            // }, 3000);
                    }
                // }

            },
        callbackerror: function(data, textStatus, xhr){
            alert('33. Internal Server Error');
                                    
            }

        }
        myajaxes.push(obj); 
        // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
        if($("#DoAjaxInProcess").val() == 0){
            do_ajax();
        }

    // $.post(,
            
    //         );
    
    // if(tilbudId > 0)
    // {
    //     var tilbudType = $('#tilbudType').val();
    //     document.getElementById('docPopup').src = "@php  echo secure_url('/tilbud/tekstpopup'); @endphp"+"/"+tilbudId+"/"+tilbudType;
    //     // document.getElementById('docPopup').src = "https://localhost/clebiz/public/tilbud/tekstpopup/"+tilbudId;
    //     $("#slideTilbudDiv").animate({right: "0px"}, 1000);
    //     $("#closeTilbud").show();
    //     $("#openTilbud").hide();
    //     setTimeout(function(){
    //             $('#docPopup').show();
    //             $('#loaderPopup').hide();
    //         }, 3000);
    // }
    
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
        $('#screen_width').val(0);
        $('#full_screen_width').val(0);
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
            $('#screen_width').val(0);
            $('#full_screen_width').val(0);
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
// 1
function update_allLines22()
{
	loadPrices();
	$( ".clonable" ).each(function( ) {
		//console.log($( this ));
		//console.log($( this ).find('.dublicateLine').attr('data-localid'));
		mytghcloneablecount++;
		// console.log('1. called clonable loop '+ mytghcloneablecount +' times for -> ' + $(this).attr('data-id'));
        update_lineTime($( this ).attr('data-key'),'',0,0,0,0,1);
     // update_lineTime(id,clone, call=0, call2=0, call3=0, dont_trans=0, onpageload=0)
	});
    update_sum(1);   // update_sum(onpageload=0)
    // we have passed onpageload=1 in update_sum() bcz at the time of page loading, it should not run
    // the update_livechange() bcz it calls update_livechange() with line creation at page loading 
    // which was taking extreme time at page loading. hence we have called update_livechange() function
    // only once in bottom here under when page is loaded. 
	 
    // $('#calculatedprice').trigger('change');
    calculateIndexregulering();
} 
$(document).ready(function() {
    // console.log('document ready');
//     setTimeout(function(){
//         console.log('2. I am called after '
// 		+
// @php
// 	echo $mytghcounter;
// 	@endphp
// 		);
        update_allLines22();
    // }, 
	// @php
	// echo $mytghcounter;
	// @endphp
	// );
});
function validateForm() 
{
    $('#diverrortitel').hide();
    $('#diverrorkunde_select').hide();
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
    if (kunde_select == "" || kunde_select == "0") {
        $('#diverrorkunde_select').show();
        $('#diverrorkunde_select label').text('Vælg venligst en kunde');
        $( "#kunde_select" ).focus();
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
function lokaleTypeTranslate(field, call=0, call2=0, call_update=0)
{
    var lokalebetegnelse_val = $(field).val();
    var lokalebet_id = $(field).attr('name');
    var lokalebet_id_arr = lokalebet_id.split("[");
    var lokalebet_id_unique = lokalebet_id_arr[1];
    lokalebet_id_unique = lokalebet_id_unique.substring(0, lokalebet_id_unique.length - 1);
    var txt = lokalebetegnelse_val;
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
            var v = field;   
            $(field).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
            $(field).next('input').html('');
            $(field).next('.lokalebetegnelse_trans').val();

            setTimeout(function(){
                setTimeout(function() {
                        $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                if(result.length <= 0)
                                {

                                }
                                else
                                {
                                    $('#lokalebetegnelse_eng_hidden_'+lokalebet_id_unique).html(result);
                                    $('#lokalebetegnelse_eng_'+lokalebet_id_unique).html(result);
                                    $('[name="lokalebetegnelse_trans[' + lokalebet_id_unique + ']"]').val(result);
                                    modifiedTilbudLokler(lokalebet_id_unique, 0, '', 0, 1);
                                }
                        }});    
                        if(call == 1)
                        {
                            if(call_update == 1)
                            {
                                // console.log('1. savedTilbudLokler');
                                savedTilbudLokler(lokalebet_id_unique, call2);
                            }
                            else
                            {
                                // console.log('modifiedTilbudLokler ==== 6666666666666666');
                                modifiedTilbudLokler(lokalebet_id_unique, call2);
                            }
                        }
                }, 3500);
            }, 900);
        }
    }
    else
    {
        $('[name="lokalebetegnelse_eng[' + lokalebet_id_unique + ']"]').html('');
    $('[name="lokalebetegnelse_trans[' + lokalebet_id_unique + ']"]').val('');
}
}
// 2
var call_second = 2000;
function make_ltdv(lokaletype_id, lokaletype_val)
{

	$( ".procent" ).each(function( ) {
		var frmProcent = $(this).attr('data-localid');
        var frmLokaleType = $('#lokaletype_'+frmProcent).val();
        if(frmLokaleType == lokaletype_id)
        {
			$('.procent_'+frmProcent).val(lokaletype_val);
            setTimeout(function(){
                $('.procent_'+frmProcent).trigger('change');
                console.log("i m called after " + call_second);
                // call_second = call_second + 200;
            }, call_second);
            
            

            // $('.procent_'+frmProcent).
            // update_lineTime(frmProcent,0,1);
        }

        // var lokaletype_selected_val = $('#lokaletype_'+frmProcent).val();  
		// $.post(
		// 		'{{ secure_url("/tilbud/getLokaleTypeandVal") }}',
        //         $("#ret_tilbud input[name^=txtLokalerValue]").serialize()+'&lokaletype_selected_val='+lokaletype_selected_val+'&_token={{ csrf_token() }}',
        //         function(data)
        //         {
		// 			$('#lokaletype_'+frmProcent).html($.trim(data));
        //         }
        //       ).fail(function(){
        //                     alert('3. Internal Server Error');
        //                 });

    });
}
// 3
function  DragSelect(dataT) 
{
	$('#new_template_selected').val($('select[name=skabelon]').val());
   // alert('dokumenterSorted_cus_smp_new 111111111111111111111');
    $.ajax({
			type:"POST",
			url: "{{secure_url('tilbud/template')}}/"+dataT,
            data: { _token : '{{ csrf_token() }}' },
            success:function(data)
                {
					var custome=  document.getElementById('selected_pakage').value;
					$('#show_default').hide();
                    $('#show_hide').hide();
                    $('#hide_show').hide();
                    $('#rengo_container').hide();
                    $('#landsdaekkende_aftaler_container').hide();
                    $('#simpel_container').hide();
                    $('#udvidet_container').hide();
                    $('#vindues_container').hide();
                    $('#doc_type').val('change');
					str = data.replace(/\s+/g, '');
                
					if(str=='pre')
					{ 
                        $('#hide_show ul.droptrue li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
						if (custome==1) 
						{
							// alert('test');
							$('#show_default').hide();
							$('#hide_show').show();
							$('#show_hide').hide();
						}
						else
						{
							$('#show_hide').hide();
							$('#show_default').hide();
							$('#hide_show').show();   
						}
					}
					else if(str=='smp_new')
					{
						$('#hide_show').hide();
						$('#show_hide').hide();
						$('#show_default').hide();
						$('#rengo_container').show();
                        $('#landsdaekkende_aftaler_container').hide();
						$("#dokumenterSorted_cus_smp_new").val("skab_forside,skab_index,skab_intro,skab_profil,skab_service,skab_rengoring,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('#dokumenterSorted_cus').val("skab_forside,skab_index,skab_intro,skab_profil,skab_service,skab_rengoring,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('ul.droptrue_cus_smp_new li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='landsdaekkende_aftaler')
                    {
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').show();
                        $("#dokumenterSorted_cus_smp_new").val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('#dokumenterSorted_cus').val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('ul.droptrue_cus_landsdaekkende li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='simpel')
                    {
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#simpel_container').show();
                        $("#dokumenterSorted_cus_smp_new").val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_ydelser");
                        $('#dokumenterSorted_cus').val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_ydelser");
                        $('ul.droptrue_cus_simpel li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
                    else if(str=='udvidet')
                    {
                        $('#hide_show').hide();
                        $('#show_hide').hide();
                        $('#show_default').hide();
                        $('#rengo_container').hide();
                        $('#udvidet_container').show();
                        $("#dokumenterSorted_cus_smp_new").val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('#dokumenterSorted_cus').val("skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser");
                        $('ul.droptrue_cus_udvidet li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                        
                    }
                    else if(str=='vinduespolering')
                    {  
                        $('#show_hide').hide();
                        $('#hide_show').hide();
                        $('#rengo_container').hide();
                        $('#landsdaekkende_aftaler_container').hide();
                        $('#simpel_container').hide();
                        $('#udvidet_container').hide();
                        $('#vindues_container').show();
                        var val = 'skab_forside,skab_vindue';
                        $("#dokumenterSorted_cus_smp_new").val(val);
                        $('#dokumenterSorted_cus').val(val);
                        $('ul.droptrue_cus_vindue li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
                    }
					else
					{
                        $('ul.droptrue_cus1 li').each(function(){
                            if($(this).attr('data-type') == 'dokument')
                            {
                                $(this).remove();
                            }
                        });
						if (custome!=1) 
						{
							$('#show_hide').show();
							$('#show_default').hide();
							$('#hide_show').hide();
						}
						 
						update_documentlist();
                        // console.log('update_documentlist ===== 55555555');
               
					}
                    var doc = '';
                   
                    @foreach($dokumenter as $d)
                        doc = doc+'<li class="ui-state-highlight finger btn-info btn-sm" data-type="dokument" data-id="{{  $d->id }}" id="doc_{{  $d->id }}">{{ $d->titel }}</li>';
                    @endforeach
                    $('#sortable2').html(doc);
                    
				}
		});

}
// 4
function update_documentlist()
{
     
    @if($fetchCompany->member_ship == 'pro')
    $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
    @elseif($fetchCompany->member_ship == 'basis')
        $("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
    @endif
    $("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
    $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus').sortable('toArray').toString());
    if($('ul.droptrue_cus1').is(":visible")){
        $("#dokumenterSorted_cus").val($('ul.droptrue_cus1').sortable('toArray').toString());
    }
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

    if($('ul.droptrue_cus_vindue').is(":visible")){
        $("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_vindue').sortable('toArray').toString());
    }
    // arr_droptrue = arr_droptrue_cus = arr_droptrue_cus1 = arr_droptrue_cus_smp_new = [];
    //         str_droptrue = str_droptrue_cus = str_droptrue_cus1 = str_droptrue_cus_smp_new = '';

    //         arr_droptrue = $('ul.droptrue li').map(function(){ 
    //                                     return $(this).attr('id'); 
    //                                 });
    //         arr_droptrue_cus = $('ul.droptrue_cus li').map(function(){ 
    //                                     return $(this).attr('id'); 
    //                                 });
            
    //         str_droptrue = arrayToString(arr_droptrue);
    //         str_droptrue_cus = arrayToString(arr_droptrue_cus);
            

    //         $("#dokumenterSorted").val(str_droptrue);
    //         $("#dokumenterSorted_cus").val(str_droptrue_cus);
    //         $("#dokumenterSorted_cus_smp_new").val(str_droptrue_cus);
    //         if($('ul.droptrue_cus1').is(":visible"))
    //         {
    //             arr_droptrue_cus1 = $('ul.droptrue_cus1 li').map(function(){ 
    //                                     return $(this).attr('id'); 
    //                                 });
    //             str_droptrue_cus1 = arrayToString(arr_droptrue_cus1);
    //             $("#dokumenterSorted_cus").val(str_droptrue_cus1);
    //         }
    //         if($('ul.droptrue_cus_smp_new').is(":visible"))
    //         {
    //             arr_droptrue_cus_smp_new = $('ul.droptrue_cus_smp_new li').map(function(){ 
    //                                     return $(this).attr('id'); 
    //                                 });
    //             str_droptrue_cus_smp_new = arrayToString(arr_droptrue_cus_smp_new);
    //             $("#dokumenterSorted_cus_smp_new").val(str_droptrue_cus_smp_new);
    //         }
        
	/*$("#dokumenterSorted").val($('ul.droptrue').sortable('toArray').toString());
	$("#dokumenterSorted_cus").val($('ul.droptrue_cus').sortable('toArray').toString());
	$("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus').sortable('toArray').toString());
	if($('ul.droptrue_cus1').is(":visible"))
	{
		$("#dokumenterSorted_cus").val($('ul.droptrue_cus1').sortable('toArray').toString());
	}
	if($('ul.droptrue_cus_smp_new').is(":visible"))
	{
		$("#dokumenterSorted_cus_smp_new").val($('ul.droptrue_cus_smp_new').sortable('toArray').toString());
	}*/
}
function arrayToString(arr) 
{
    // alert('666666666');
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
// 5
function update_lokalerlist()
{
    // alert('777777777');
    $("#lokalerSorted").val($('#lokalerSort').sortable('toArray').toString());
	// arr = [];
    //         str = '';
    //         arr = $('ul#lokalerSort li').map(function(){ 
    //                                     return $(this).attr('id'); 
    //                                 });
    //         str = arrayToString(arr);                        
    //         $("#lokalerSorted").val(str);
	// $("#lokalerSorted").val($('#lokalerSort').sortable('toArray').toString());
}
// 6
function loadPrices()
{
    // alert('888888888');
	localTimeLoenprTime = 0;
    localLoenTillaegprTime = 0;
    localMaterialeProcent = 0;
    localMedarbejderTimeLoen = 0;
    localMedarbejderOMKprTime = 0;
    localAftentillaegprTime = 0;
    localNattillaegprTime = 0;
	localWeekendtillaegprTime = 0;
}
// 7
function makeid()
{
    // alert('999999999');
	var text = "";
    var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
  
	for( var i=0; i < 8; i++ )
		text += possible.charAt(Math.floor(Math.random() * possible.length));
  
    return text;
}
// 8
function update_livechangePrice()
{
    // alert('10 10 10 10 10 10 10 10 10');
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
		newTime = parseFloat($('#calculatedprice').val().replace('"', "").replace(",", "."));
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
        // console.log(diff);
        // console.log(calculatedPrice);
      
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
    @if($fetchCompany->member_ship == 'pro')
        // $("#calculatedpriceprocent").val(daekning.toFixed(2).replace(".", ","));
    @endif
    // $("#statusDaekningsbidrag").text(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + daekning + ") %");
    // $("#statusDaekningsbidrag").html("<div id='span_calculatedprice'>"+parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "</div> kr. (<div id='span_calculatedpriceprocent'>" + (daekning.toFixed(2).replace(".", ",")) + "</div>) %");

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
// 9
@php
if($fetchCompany->member_ship == 'pro')
{
@endphp
function calculatedprice()
{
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
        // $("#statusDaekningsbidrag").text(parseFloat(Math.round((newTime-omk) * 100) / 100).toFixed(2).replace(".", ",") + "kr. (" + daekning + ") %");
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

    $("body").on("blur", '#calculatedprice', function()
    {
        // calculatedprice(); 
        // console.log('Imran Aslam');
        // update_sum();
        var calculatedPrice = 0;
        var newTime = 0;
        var Prefix = "-";
        var diff = 0;
        var omk = 0;
        var color = "BA1616";
        /*
        // calculateMateriale2();
        var placeholder_val = (($('#calculatedprice').attr('placeholder') != '') && ($('#calculatedprice').attr('placeholder') != undefined))?$('#calculatedprice').attr('placeholder'):0;
        var data_calculatedprice_val = (($('#calculatedprice').attr('data-calculatedprice') != '') && ($('#calculatedprice').attr('data-calculatedprice') != undefined))?$('#calculatedprice').attr('data-calculatedprice'):0;

        var calculatedprice_val = (($('#calculatedprice').val() != '') && ($('#calculatedprice').val() != undefined))?$('#calculatedprice').val():0;
        // console.log(calculatedprice_val);

        placeholder_val = placeholder_val.toString();
        placeholder_val = placeholder_val.replace(",", ".");
        placeholder_val = parseFloat(placeholder_val);
        
        data_calculatedprice_val = data_calculatedprice_val.toString();
        data_calculatedprice_val = data_calculatedprice_val.replace(",", ".");
        data_calculatedprice_val = parseFloat(data_calculatedprice_val);
        
        calculatedprice_val = calculatedprice_val.toString();
        calculatedprice_val = calculatedprice_val.replace(",", ".");
        calculatedprice_val = parseFloat(calculatedprice_val);

        var calculatedPrice2 = 0;
        if(calculatedprice_val > 0 || calculatedprice_val < 0)
        {
            calculatedPrice2 = calculatedprice_val;
            $('#calculatedprice').attr('data-calculatedprice', calculatedprice_val);                 
        }
        else if(calculatedprice_val == 0)
        {
            calculatedPrice2 = placeholder_val;
            $('#calculatedprice').attr('data-calculatedprice', placeholder_val);
        }
        // console.log(calculatedPrice2);
        */
        if(parseFloat($('#calculatedprice').attr('data-calculatedprice')) >= 0)
        {
            calculatedPrice =  parseFloat($('#calculatedprice').attr('data-calculatedprice'));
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

        var daekning = Math.round(((newTime-omk)/newTime*100) * 100) / 100;
        if(daekning >= 0)
        {
        
        }
        else
        {
            daekning = 0;
        }
                 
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
                $('#calculatedpriceprocent').val();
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
                                                                let udgifterKr_num = 0;
                                                                let samlede_udgifter = 0;
                                                                let samlede_udgifter_total = 0;
                                                                let samlede_udgifter_total_percentage = 0;
                                                                 
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                                
                                                                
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
                                                                 
                                                                
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                                
                                                                re_indexreguleringTotal = indexreguleringTotal - calculatedprice;
                                                                total_percent = (re_indexreguleringTotal / calculatedprice) * 100;
                                                                // total_percent = Math.round(total_percent).toFixed(2).replace(".", ",");
                                                                total_percent = total_percent.toFixed(2).replace(".", ",");
                                                                $('#indexreguleringPercentage_'+i).val(total_percent);

                                                                let udgifterKr = $('#udgifterKr').val();
                                                                let udgifterKr_num = 0;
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
                $('#basisydelse1_txt').val(calculatedprice.replace(".", ","));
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
                    str_fun_normal = '';
                    str_fun_normal = fun_normal.toString();
                    str_fun_normal = str_fun_normal.replace(".", ",");
                    $('#calculatedpricenormal').val(str_fun_normal);
                }
                else
                {
                    str_fun_normal = '';
                    str_fun_normal = fun_normal.toString();
                    str_fun_normal = str_fun_normal.replace(".", ",");
                    $('#span_calculatedprice').html(str_fun_normal);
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
                    $('#basisydelse1_txt').val(calculatedprice.replace(".", ","));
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
                $('#span_calculatedpriceprocent').html('0');
                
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
                    $('#basisydelse1_txt').val(calculatedprice.replace(".", ","));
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
                $('#basisydelse1_txt').val(old_afrundetpris);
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
            }
        }

        
    });*/

    function fun_indexregulering()
    {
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
                                                               
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                                
                                                                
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
                                                             
                                                                    calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
                                                             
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

    $("body").on('blur', "#calculatedpriceprocent", function(e){
            
            var calculatedpriceprocent = 0;
            calculatedpriceprocent = ($(this).val() != '' && $(this).val() != undefined)?$(this).val():0;
            calculatedpriceprocent = calculatedpriceprocent.toString();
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
                    $('#basisydelse1_txt').val(calculatedprice.replace(".", ","));
                    
                    // call calculateMateriale2();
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
                        
                        // call calculateMateriale2();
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
                        // $('#span_calculatedprice').html('');
                        str_fun_normal = '';
                        str_fun_normal = fun_normal.toString();
                        str_fun_normal = str_fun_normal.replace(".", ",");
                        $('#calculatedpricenormal').val(str_fun_normal);
                        // $('#span_calculatedprice').html(str_fun_normal);
                    }
                    else
                    {
                        str_fun_normal = '';
                        str_fun_normal = fun_normal.toString();
                        str_fun_normal = str_fun_normal.replace(".", ",");
                        $('#span_calculatedprice').html(str_fun_normal);
                    }                   
                }
            }
            else
            {

            }


            // if (e.key == "Enter")
            // {
                var calculatedpriceprocent = 0;
                calculatedpriceprocent = ($(this).val() != '' && $(this).val() != undefined)?$(this).val():0;
                calculatedpriceprocent = calculatedpriceprocent.toString();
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
                        $('#basisydelse1_txt').val(calculatedprice.replace(".", ","));
                        
                        
                        // call calculateMateriale2();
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
                            
                            // call calculateMateriale2();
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
                     
                    
                    
                    // call calculateMateriale2();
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
                        //console.log('Empty Empty Empty 3333333');
                        changecalculatedprice();
                    }

                    $('#span_calculatedpriceprocent').html('0');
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
                    if($('#vederlagKr').val() == newTime_text)
                    {
                        $('#calculatedprice').attr('placeholder', newTime_text);
                        $('#calculatedprice').val('');
                    }
                    else
                    {
                        $('#calculatedprice').val(newTime_text);   
                    }
                    $("#basisydelse1_txt").val(newTime_text);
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
                $('#calculatedpricenormal').val($(this).val());
                daekning = daekning.toFixed(2);
                daekning = daekning.toString();
                daekning = daekning.replace(".", ",");
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    // if ($('#calculatedpriceprocent').is( ":focus" ))
                    // {
                    //     console.log('calculatedpriceprocent onfocusout');
                        $('#calculatedpriceprocent').val(daekning);
                    // }
                    // else
                    // {
                        // $('#span_calculatedpriceprocent').html('');
                        // $('#span_calculatedpriceprocent').html(daekning);
                    // }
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
                // calculateMateriale2();
                
                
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
                    // if ($('#calculatedpriceprocent').is( ":focus" )) 
                    // {
                    //     $('#calculatedpriceprocent').val(daekning);
                    // }
                    // else
                    // {
                    //     $('#span_calculatedpriceprocent').html('');
                    //     $('#span_calculatedpriceprocent').html(daekning);
                    // }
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
                
                $('#span_calculatedprice').html('0,00');
                if($('#statusDaekningsbidrag #span_calculatedpriceprocent input[type="text"]').length > 0)
                {
                    $('#calculatedpriceprocent').val('0,00');
                }
                else
                {
                    $('#span_calculatedpriceprocent').html('0,00');
                }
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
                        if($('#vederlagKr').val() == newTime_text)
                        {
                            $('#calculatedprice').attr('placeholder', newTime_text);
                            $('#calculatedprice').val('');
                        }
                        else
                        {
                            $('#calculatedprice').val(newTime_text);   
                        }
                        $("#basisydelse1_txt").val(newTime_text);
                        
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
                    }
                    // calculateMateriale2();
                    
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

    // $("body").on('focusout', "#calculatedpricenormal", function(e) {
    //     console.log('calculatedpriceprocent is focus ===== '+$('#calculatedpriceprocent').is( ":focus" ));
    // });

    function calculateHelligdagstillaeg()
    {
        var timeExtraTotalHour = 0;
        var timeExtraTotalMin = 0;    
        var helligdagstillaeg = 0;
        var minutes = 0;
        var extraHelligdagstillaeg = 0;
        var extraHelligdagstillaegAdd = 0;
        var extraHelligdagstillaegCalculate = 0;
        var globalMaterialeUdgifterText = '';
        var arr = [];
        timeExtraTotalHour = parseFloat($('#timeTotal').attr('data-calculatedtimehour'));
        timeExtraTotalMin = parseFloat($('#timeTotal').attr('data-calculatedtimemin'));
        helligdagstillaeg = parseFloat($('input[name="helligdagstillaeg"]').val().replace(",", "."));
        minutes = timeExtraTotalHour + (timeExtraTotalMin / 60);
        extraHelligdagstillaeg = parseFloat($('#extraHelligdagstillaeg').val().replace(",", "."));
        // console.log(timeExtraTotalHour+' ==== '+timeExtraTotalMin+' ===== '+helligdagstillaeg);
        extraHelligdagstillaegAdd = extraHelligdagstillaeg + helligdagstillaeg;
        extraHelligdagstillaegCalculate = extraHelligdagstillaegAdd * minutes;
        extraHelligdagstillaegCalculate = extraHelligdagstillaegCalculate.toFixed(2).replace(".", ",");
        globalMaterialeUdgifterText = $('#globalMaterialeUdgifterText').html();
        arr = globalMaterialeUdgifterText.split("<br>Helligdagstillæg:");
        if(extraHelligdagstillaegCalculate != '')
        {
            return extraHelligdagstillaegCalculate;
        }
        else
        {
            return '0,00';
        }
    }
@php
}
@endphp
function update_globalpricing()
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
    // console.log('materialerOrgValue');
    globalMaterialeUdgifterText += "Materialer: "+parseFloat(Math.round(globalMaterialeUdgifter * 100) / 100).toFixed(2).replace(".", ",")+" kr.";
    kr = localMedarbejderTimeLoen*minutes/60*(1+(localLoenTillaegprTime/100));
 
    
 
    /*if(parseFloat($('#timeBonusWeekend').val().replace(",", ".")) >= 0)
    {
      kr = kr+parseFloat($('#timeBonusWeekend').val().replace(",", "."))*localWeekendtillaegprTime*4.33;
    }*/
    
  

    
    //   globalMaterialeUdgifter = globalMaterialeUdgifter+parseFloat($('input[name=extraHelligdagstillaeg]').val().replace(",", "."));
    @php
    if($fetchCompany->member_ship == 'pro')
    {
    @endphp
     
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
    if(fun_extraHelligdagstillaeg != undefined )
    {
        fun_extraHelligdagstillaeg = fun_extraHelligdagstillaeg.replace(",", ".");
    }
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
    
        $('#calculatedprice').val('');
        $("#basisydelse1_txt").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2).replace(".", ","));
     
    $("#indexreguleringVal").val(parseFloat(Math.round(globalVederlag * 100) / 100).toFixed(2));
    update_livechangePrice();
}


// 10
 
// 11 
function update_sum(onpageload=0)
{
    // alert('13 13 13 13 13 13 13 13 13');
	loadPrices();
    // console.log('Run update_sum function === '+onpageload);
    var time = 0;
    var antal = 0;
    var kvm = 0;
    var ydelse = 0;
    var timeExtra = 0;
    var numbersWeek = 0;
    var timeEach = 0; //Pr uge
    var timeMonth = 0;
    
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
    timeEach_day = 0;
    $( ".clonable" ).each(function( ) {
		mytghcloneablecount++;
		// console.log('called clonable loop '+ mytghcloneablecount +' times for -> ' + $(this).attr('data-id'));

        if($( this ).find('.hverdag').attr('data-localid') != "lokaltid")
        { 
          time = time + (Math.round(parseInt($( this ).find('.timesum').attr('data-timetotal'))* 100) / 100);
          
          if($( this ).find('.hverdag').val() == "xxx")
          {
            timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*0;
            timeEach_day = 0;
          }
          else if($( this ).find('.hverdag').val() <= 1)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*1;
          timeEach_day = 1;
          // console.log('Time sum ==== '+$( this ).find('.timesum').attr('data-timetotal'));
        }
        else if($( this ).find('.hverdag').val() <= 6)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*2;
          timeEach_day = 2;
        }
        else if($( this ).find('.hverdag').val() <= 15)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*3;
          timeEach_day = 3; 
        }
        else if($( this ).find('.hverdag').val() <= 29)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*4;
          timeEach_day = 4; 
        }
        else if($( this ).find('.hverdag').val() <= 49)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*5;
          timeEach_day = 5; 
        }
        else if($( this ).find('.hverdag').val() <= 76)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*6;
          timeEach_day = 6;
        }
        else if($( this ).find('.hverdag').val() <= 111)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*7;
          timeEach_day = 7;

        }
        else if($( this ).find('.hverdag').val() <= 175)
        {
          timeEach = timeEach + parseInt($( this ).find('.timesum').attr('data-timetotal'))*0;
          timeEach_day = 0;
        }
        // console.log('hverdag === '+$( this ).find('.hverdag').val());
        console.log('timeEach === '+timeEach+' :: '+parseInt($( this ).find('.timesum').attr('data-timetotal'))+' :: '+timeEach_day);
          antal = antal + 1;
          kvm = kvm+parseFloat($( this ).find('.kvm').val().replace(",", "."));
        }
    });
    
    // console.log('Imran === '+time+' === '+timeEach);
    
    ydelse = Math.round(kvm*(3600/time));
    
    if(ydelse%1 != 0)
    {
      ydelse = 0;
    }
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
    //$("#status").html("Der er "+ antal+" lokaler, samlet "+Math.round(kvm * 100) / 100+" kvm.  - Tid pr. gang for alle lokaler:"+hours+" timer, "+minutes+" minutter og "+secounds+" sekunder. Til en gennemsnitlig ydelse  på "+Math.round(ydelse * 100) / 100+"kvm pr. time");
    //$("#status").html("Der er "+ antal+" lokaler, samlet "+parseFloat(Math.round(kvm * 100) / 100).toFixed(2).replace(".", ",")+" kvm.  -  Til en gennemsnitlig ydelse  på "+parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ",")+"kvm pr. time<br>Tid pr. gang for alle lokaler:"+hours+" timer,"+minutes+" minutter og "+secounds+" sekunder (Beregnet af "+parseFloat(Math.round((time/60) * 100) / 100).toFixed(2).replace(".", ",")+" min)");
    $("#status").html("Der er "+ antal+" lokaler, samlet "+parseFloat(Math.round(kvm * 100) / 100).toFixed(2).replace(".", ",")+" kvm.  -  Til en gennemsnitlig ydelse  på "+parseFloat(Math.round(ydelse * 100) / 100).toFixed(2).replace(".", ",")+"kvm pr. time<br>Gennemsnitlig tid pr. gang for alle lokaler:"+hours+" timer,"+minutes+" minutter og "+secounds+" sekunder");
    
    
    
 
    
    timeExtra = timeExtra;
   
    $("#timeExtraTotal").val(Math.floor( timeExtra / 60)+" timer og "+Math.ceil(timeExtra % 60)+" minutter").attr('data-calculatedtimeHour',Math.floor( timeExtra / 60)).attr('data-calculatedtimeMin',Math.ceil(timeExtra % 60));
    
    $("#timeTotal").val(Math.floor( hours)+" timer og "+minutes+" minutter").attr('data-calculatedtimeHour',hours).attr('data-calculatedtimeMin',minutes);
    
	titalTime = (hours)*60+minutes+timeExtra;
    
    $("#calculatedtimeHour").attr('data-calculatedtimeHour',Math.floor( (titalTime) / 60)).attr('placeholder',Math.floor( (titalTime) / 60));
    $("#calculatedtimeMin").attr('data-calculatedtimeMin',Math.floor( (titalTime) % 60)).attr('placeholder',Math.floor( (titalTime) % 60));
    
    //Find ud af om tiden er afrundet...
    if(onpageload==1){
        // at the time of page loading, we are not running this func, bcz we have already running it
        // at the end of page loading, so during page loading this is not required.
        // update_livechange();
    } else {
        
    }
    
    update_globalpricing();
    // $('#calculatedprice').trigger('change');
    calculateIndexregulering();
    
}
// 12 
function update_lineTime(id,clone, call=0, call2=0, call3=0, dont_trans=0, onpageload=0, call_update=0, call_focusout=0) //NYT!!
{
   
    
    /*
      if(clone == "l") {
          $("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
      }
    */
    //Update text:

    var called_update_lineTimeYdelse = 0;

    if(clone == "clone")//NYT!!
    {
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
                        // console.log('modifiedTilbudLokler ==== 1111111111111');
                        modifiedTilbudLokler(id,call2,'',0,0,1,call_focusout);
                        called_update_lineTimeYdelse = 1;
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
    {//NYT!!
      
      //$("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
    
    }//NYT!!
    if(clone > 0) {
      // Slow issue reason 1
      // console.log(".lokaletype_"+id+"  option:selected");
      // $("#lokalebetegnelse_"+id).attr('data-old',$(".lokaletype_"+id+"  option:selected").text()).val($(".lokaletype_"+id+"  option:selected").text());
      
        var lokaletype_txt = $("#lokaletype_"+id+"  option:selected").text();
        var lokaletype_arr = [];
        lokaletype_arr = lokaletype_txt.split(" (");
        $("#lokalebetegnelse_"+id).attr('data-old',lokaletype_arr[0]).val(lokaletype_arr[0]);
        
      @php
      if($fetchCompany->member_ship == 'pro')
      {
      @endphp
            if(clone == 1)
            {
                var selLokaletype = '';
                selLokaletype = $("#lokaletype_"+id+"  option:selected").val();  
                var sel_txtLokalerValue = '';
                sel_txtLokalerValue = $('#txtLokalerValue_'+selLokaletype).val(); 
                if(sel_txtLokalerValue == undefined || sel_txtLokalerValue == '')
                {
                    $(".procent_"+id).val(100);
                }
                else
                {
                    $(".procent_"+id).val(sel_txtLokalerValue);
                }
            }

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
                        // console.log('modifiedTilbudLokler ==== 2222222222222222');
                        modifiedTilbudLokler(id,call2,'',0,0,1,call_focusout);
                        called_update_lineTimeYdelse = 1;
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

    if(onpageload==1){
        // on page loading we don't call update_sum() and update_livechange() bcz we run 
        // them separately at the end of update_allLines22(); that's why we don't do here if this func is called
        // at the time of page loading.
    } else {
        // loadPrices(); // changed by tgh on 28jul22
        // update_sum(); // changed by tgh on 28jul22
        // update_livechange(); // changed by tgh on 28jul22
    }
    
    if(call == 1)
    {

        
        if(call_update == 1)
        {
            // console.log('2. savedTilbudLokler');
            savedTilbudLokler(id, call2, clone);
        }
        else
        {
            if(clone == 1 && call == 1)
            {
                console.log('modifiedTilbudLokler ==== 3333333333333333');
                modifiedTilbudLokler(id,call2,'',0,0,1,call_focusout);
                called_update_lineTimeYdelse = 1;
            }
            else
            {
                console.log('modifiedTilbudLokler ==== 4444444444444444');
                modifiedTilbudLokler(id, call2, clone, 0, 1,1,call_focusout);
                called_update_lineTimeYdelse = 1;
            }
        }
    }
    
    @php
    if($fetchCompany->member_ship == 'pro')
    {
    @endphp
    if(onpageload==1){
        // console.log('I am called id : ' + id);
        fieldsUgeDage(id, 'div_uge_dage_'+id);
    }
    
    if(call2 == 1)
    {
    // setTimeout(function(){
    // console.log('11: selectedUgeORDage : ' + id);
        selectedUgeORDage(id, 1, 2);
    }
    else
    {
        selectedUgeORDage(id, 1);
    }
    // }, 3000);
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
        
        if($("#lokaletype_"+id).val() && $(".hverdag_"+id).val()) {
            time = Math.round((kvm*procent/100)*(globalNumbers[$("#lokaletype_"+id).val()][$(".hverdag_"+id).val()]));  
            ydelse = (kvm*(3600/time));
         }

    }

   
    
    // console.log('kvm ==== '+kvm+' :: procent ==== '+procent+' :: lokaletype === '+$("#lokaletype_"+id).val()+' :: hverdag === '+$("#hverdag_"+id).val()+' :: globalNumbers ==='+globalNumbers[$("#lokaletype_"+id).val()][$("#hverdag_"+id).val()]+' :: id ==== '+id);
    if(ydelse <= 0)
    {
      ydelse = 0;
    }
        
    var minutes =time/60;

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
function update_lineTime_default(id) //NYT!!
{
    // alert('15 15 15 15 15 15 15 15 15');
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

        if($("#lokaletype_"+id).val() && $(".hverdag_"+id).val()) {
            time = Math.round((kvm*procent/100)*(globalNumbers[$("#lokaletype_"+id).val()][$(".hverdag_"+id).val()]));  
            // console.log("AAAAA ==== "+globalNumbers[$("#lokaletype_"+id).val()][$(".hverdag_"+id).val()]+' == '+$("#lokaletype_"+id).val()+' == '+$(".hverdag_"+id).val());
            ydelse = (kvm*(3600/time));
         }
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
}
// 13 
function deleteLine(id)
{
    // alert('16 16 16 16 16 16 16 16 16');
    var data_id = $("#row_"+id).attr('data-id');
    var foredit_id = $('#foredit_id').val();
    $('#tilbud_msg_'+id).html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
    var obj = {
                type: "GET",
                url: "{{URL::to('/')}}/tilbud/deletelineforedit",
                objData : {
                            tdid: data_id,
                            foredit_id: foredit_id
                        },
                callback : function(data, textStatus, xhr){
                            // if(xhr.status == '200'){            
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
                            // } else {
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
    // $("#row_"+id).remove();
    // update_sum();
    // updateFloorCodes(id, 1);
    // $.get("{{URL::to('/')}}/tilbud/deleteline",
    // {
    //     tdid: data_id
    // },
    // function(data){
    //     // console.log('Imran ====== '+data);
    //     const myArray = data.split("__");
    //     if(myArray[0] == 1)
    //     {
    //         $('#lokalerIndex').val(myArray[1]);
    //     } 
    // });
    // $("#row_"+id).remove();
    // update_sum();
    // updateFloorCodes(id, 1);
    // console.log('Imran 11111 ====== '+data_id);
   

}
// 14 
function add_new_line(lokalebetegnelse,lokalebetegnelse_trans,type,kvm,program,procent,floortype,floorcode,bemaerkning,bemaerkning_trans,sideskift, isSideskift)
{
    // alert('17 17 17 17 17 17 17 17 17');
    var newID = makeid();
    var id = 'lokaltid';
    var $tr = $("#row_"+id);
    var $clone = $tr.clone();
    var $clone = $tr.clone().attr('id', 'row_' + newID);
    
    var rowsIds = $("#rowVal").attr("floor-values");
    if(rowsIds != '')
    {
      $("#rowVal").attr("floor-values", (rowsIds + ',' + newID));
      $("#rowVal").val(newID);
    }
    else
    {
      $("#rowVal").attr("floor-values", (newID));
      $("#rowVal").val(newID); 
    }

    $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1, 1, 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val(type);
    $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('onfocusout',"update_lineTime('"+newID+"', 0, 1,0,0,0,0,0,1);").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID).val(kvm);
    $clone.find('.hverdag').attr('onchange',"update_lineTime('"+newID+"', 0, 1, 1);").attr('data-localid', newID).attr('name', 'hverdag[' +  newID+']').removeClass("hverdag_"+id).addClass("hverdag_"+newID).val(program);
    //$('lokaletype[' + newID +']').val(program);
    $clone.find('.procent').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'procent[' +  newID+']').removeClass("procent_"+id).addClass("procent_"+newID).val(procent);
    $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID).val(bemaerkning);
    @php
    // if($fetchCompany->c_modul_translate == 1)
    // if(!empty($paid_translation))
    if($fetchCompany->c_modul_translate == 1)
    {
    @endphp
    $clone.find('.bemaerkning_trans').attr('name', 'bemaerkning_trans[' +  newID+']').attr('id', 'bemaerkning_trans_' +  newID).val(bemaerkning_trans);
    $clone.find('.bemaerkning_eng').attr('name', 'bemaerkning_eng[' +  newID+']').attr('id', 'bemaerkning_eng_' +  newID).html(bemaerkning_trans);
    @php
    }
    @endphp
    /*$clone.find('.floortype').attr('onchange',"updateFloorType('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').removeClass("floortype_"+id).addClass("floortype_"+newID).find('floortype_'+newID+'option[value="'+floortype+'"]').prop('selected', true);*/
    $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur'," updateFloorTypes('"+newID+"');").attr('data-localid', newID).attr('name', 'floortype[' +  newID+']').attr('id', 'floortype_' +  newID).removeClass("floortype_"+id).addClass("floortype_"+newID).val(floortype);
    if(floorcode == NaN)
    {
        $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('data-localid', newID).attr('name', 'floorcode[' +  newID+']').attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(''); 
    }
    else
    {
        $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('data-localid', newID).attr('name', 'floorcode[' +  newID+']').attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(floorcode);
    }
    
    $clone.find('.deleteLine').attr('data-localid', newID).attr('onclick',"deleteLine('"+newID+"');");
    $clone.find('.dublicateLine').attr('data-localid', newID).attr('onclick',"dublicateLine('"+newID+"', '', 'copy');");
    $clone.find('.timesum').attr('id', 'tid_'+newID);
    $clone.find('.moneysum').attr('id', 'ydelse_'+newID);
    $clone.find('.lokalebetegnelse').attr('id', 'lokalebetegnelse_'+newID).attr('name', 'lokalebetegnelse[' +  newID+']').val(lokalebetegnelse);
    $clone.find('.tilbud_msg3').attr('id', 'tilbud_msg3_'+newID);
    //$clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']').val(lokalebetegnelse);
    @php
    // if($fetchCompany->c_modul_translate == 1)
    // if(!empty($paid_translation))
    if($fetchCompany->c_modul_translate == 1)
    {
    @endphp
        $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans['+newID+']').attr('id', 'lokalebetegnelse_trans_' +  newID).val(lokalebetegnelse_trans);
        $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng['+newID+']').attr('id', 'lokalebetegnelse_eng_' +  newID).html(lokalebetegnelse_trans);
    @php
    }
    @endphp
	//console.log("isSideskift : ");
	//console.log(isSideskift);
	//console.log(newID);
    if(isSideskift == 'N')
    {
      $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", false);
      $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(0);
    
      $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'').css("display", "none");
    }
    else
    {
      $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", true);
      $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(1);
      $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'');
    }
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
        
        $('.cb_input').each(function(){
            let changeId = '';
            let changeName = '';
            changeId= $(this).attr('id');
            let changedId = changeId.replace("lokaltid", newID);
            $(this).prop('id', changedId);                
        });
        fieldsUgeDage(newID, 'div_uge_dage_'+newID);
        // console.log('12: selectedUgeORDage : ' + newID);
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
      if(id == "lokaltid")
      {
        
        //update_lineTime(newID);
      }
      else
      {
        //update_lineTime(newID,'clone'); //NYT!
      }

     update_lokalerlist();
}
// 14 B

// 15 
function allow_sideskift(id)
{
    // alert('18 18 18 18 18 18 18 18 18');
    // console.log(id);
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
    // console.log('modifiedTilbudLokler ==== 7777777777777777');
    modifiedTilbudLokler(id, 0, '', 0, 1);
}
// 16 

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
            // var trans_val ='';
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
        
        if(txtProgramCode_selected != '' && typeof txtProgramCode_selected !== 'undefined' && txtProgramCode_selected != null)
        {
            if(ctype == 'copy')
            {
                txtProgramCode_selected = $('.hverdag_'+id).val();
                txtProgramCode_selected2 = txtProgramCode_selected;
                // console.log('DDDDDDDDDDD ===== '+id+' === '+lokaletype+' ==== '+txtProgramCode_selected+' ==== '+$('.hverdag_'+id).val());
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
                    // console.log('AAAAAAAAAAAAAAAAAAA ==== '+txtProgramCode_selected2);
                    
                }
                else
                {
                    // make_dd();
                    // txtProgramCode_selected = $('#hverdag_'+newID).val();
                    // txtProgramCode_selected2 = txtProgramCode_selected;
                    txtProgramCode_selected2 = txtProgramCode_selected;
                    // console.log('BBBBBBBBBBBBBBBBBBB ==== '+txtProgramCode_selected+' ==== '+txtProgramCode_selected2);
                }
            }
        }
        else
        {
            txtProgramCode_selected = $('.hverdag_'+id).val();
            txtProgramCode_selected2 = txtProgramCode_selected;
            // console.log('DDDDDDDDDDD ===== '+lokaletype+' ==== '+txtProgramCode_selected);
            
            // console.log('CCCCCCCCCCCCCCCCCCC ==== '+txtProgramCode_selected2);
        }
        
        // console.log('FFFFFFFFFFFFFFFFFFFFFF ==== '+txtProgramCode_selected2);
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

            // floorCodeVal = updateCopyFloorTypesVal(id, newID);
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
        // if(ctype == 'copy')
        // {
        //     console.log('AAAAAAAAAAAAAAA BBBBBB ===== '+ctype);
        //     return false;
        // }
        
        // console.log(id+' :: '+type+' :: '+ctype+' :: '+newID+' :: '+lokale+' :: '+trans_val+' :: '+lokaletype+' :: '+kvm+' :: '+txtProgramCode_selected2+' :: '+lokalerValue+' :: '+passFloorTypeVal+' :: '+floorCodeVal+' :: '+sideskift_val);
        var tilbudId = '';
        var tilbudType = '';
        var foredit_id = '';
        tilbudId = $('#tilbudId').val();
        tilbudType = $('#tilbudType').val();
        foredit_id = $('#foredit_id').val();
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
        lokalerValue = lokalerValue.replace(',', '.')
        var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/savelokalerline",
        objData: {
                    _token : "{{ csrf_token() }}",
                    tilbud_id: tilbudId,
                    foredit_id: foredit_id,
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
                    $clone.find('.kvm').attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1);").attr('onfocusout',"update_lineTime('"+data['row_key']+"', 0, 1,0,0,0,0,0,1);").attr('data-localid', data['row_key']).attr('name', 'kvm['+data['row_key']+']').removeClass("kvm_"+id).addClass("kvm_"+data['row_key']).val(data['kvm'].replace(".", ","));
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

                        var mytghelem1=$clone.find('.hverdag')
                                .attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1, 1);")
                                .attr('data-localid', data['row_key'])
                                .attr('name', 'hverdag['+data['row_key']+']')
                                .attr('id', "hverdag_"+data['row_key'])
                                .removeClass("hverdag_"+id)
                                .addClass("hverdag_"+data['row_key'])
                                .val(dynamictxtProgramCode_selected); //$tr.find('.hverdag').val()
                                // $tr.find('.hverdag').val()
                                // mytghelem1.val();
                                dynamictxtProgramCode_selected2 = dynamictxtProgramCode_selected;

                    }
                    else
                    {
                        
                        var mytghelem1=$clone.find('.hverdag')
                                .attr('onchange',"update_lineTime('"+data['row_key']+"', 0, 1, 1);")
                                .attr('data-localid', data['row_key'])
                                .attr('name', 'hverdag['+data['row_key']+']')
                                .attr('id', "hverdag_"+data['row_key'])
                                .removeClass("hverdag_"+id)
                                .addClass("hverdag_"+data['row_key'])
                                .val($tr.find('.hverdag').val()); 
                                // console.log($tr.find('.hverdag').val());
                                // mytghelem1.val();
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
    // console.log('modifiedTilbudLokler ==== wwwwwwwwwwwwwwww');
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
    // console.log('Call2 ::: '+call2);
    if(call2 == 1)
    {
        txtProgramCode_selected2 = $('.hverdag_'+id).val();
    }
    else
    {
        
        var hverdageBase_main_val = '';
        hverdageBase_main_val =  $('#hverdageBase').val();

        var dynamictxtProgramCode_selected = $('#txtProgramCode_'+lokaletype).val();
        console.log('dynamictxtProgramCode_selected === '+dynamictxtProgramCode_selected);
        // console.log('dynamictxtProgramCode_selected === '+lokaletype+ ' ::: dynamictxtProgramCode_selected ====== '+dynamictxtProgramCode_selected);
        // var dynamictxtProgramCode_selected2 = '';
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
                // console.log('ANS === '+txtProgramCode_selected2);  
            }
            else
            {
                txtProgramCode_selected2 = dynamictxtProgramCode_selected
            }
            $('#hverdag_'+id).val(txtProgramCode_selected2);
            //console.log('Setting values: ' + txtProgramCode_selected2 + ' ' + id );
            // console.log('ANS22 === '+txtProgramCode_selected2 + '  ' );
            
            // $('.hverdag_'+id).val(txtProgramCode_selected2);
            // console.log('.hverdag_'+id+' ==== '+$('.hverdag_'+id).val());
            // selectedUgeORDage(id, 1);
            // console.log('.hverdag_'+id+' 222 ==== '+$('.hverdag_'+id).val());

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
    if(call == 1)
    {
        lokalerValue = '';
        lokalerValue = $('#txtLokalerValue_'+lokaletype).val();
        
        if(lokalerValue == undefined || lokalerValue == '')
        {
            lokalerValue = $('.procent_'+id).val();
            lokalerValue = lokalerValue.replace('.', '');
            lokalerValue = lokalerValue.replace(',', '.');
        }
        else
        {
            lokalerValue = lokalerValue.replace('.', '');
            lokalerValue = lokalerValue.replace(',', '.');
        }
    }
    else
    {
        lokalerValue = $('.procent_'+id).val();
        lokalerValue = lokalerValue.replace('.', '');
        lokalerValue = lokalerValue.replace(',', '.');
    }
    // lokalerValue = $('.procent_'+id).val().replace('.', '').replace(',', '.');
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
    var foredit_id = $('#foredit_id').val();
    if(call2 == 1)
    {
        var obj = {
                type: "POST",
                url: "{{URL::to('/')}}/tilbud/updatelokalerline",
                objData: {
                            _token : "{{ csrf_token() }}",
                            lokalerId: lokalerId,
                            tilbud_id: tilbudId,
                            foredit_id: foredit_id,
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
                        // console.log(data['hverdag']+' ===== '+data['row_key']);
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
                             // $('#calculatedprice').trigger('change');
                            calculateIndexregulering();
                        }
                    }
                    else
                    {
                        update_sum(); // added by tgh on 11nov22
       
                        // $('#calculatedprice').trigger('change');
                        calculateIndexregulering();
                        if(focusout == 1)
                        {

                        }
                        else
                        {
                            $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                            setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                            setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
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
                    url: "{{URL::to('/')}}/tilbud/updatelokalerline",
                    objData: {
                                _token : "{{ csrf_token() }}",
                                lokalerId: lokalerId,
                                tilbud_id: tilbudId,
                                foredit_id: foredit_id,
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
                            // console.log(data['hverdag']+' ===== '+data['row_key']);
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
                             
                                // $('#calculatedprice').trigger('change');
                                calculateIndexregulering();
                            }
                        }
                        else
                        {
                            if(focusout == 1)
                            {

                            }
                            else
                            {
                                $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                                setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                                setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);  
                            }
                            // $('#calculatedprice').trigger('change');
                            calculateIndexregulering();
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
    // alert('19 19 19 19 19 19 19 19 19');
    if(ctype == 'copy')
    {
        type = null;
    }
    var oldlokalebetegnelse = $('#lokalebetegnelse_'+id).val();
    var alreadyAdded = 0;
	var newID = makeid();
    var $tr    = $("#row_"+id);
    var $clone = $tr.clone();
	
    var $clone = $tr.clone().attr('id', 'row_' + newID).attr('data-id', 0).attr('data-key', newID);
	
    // var floorTypeVal = $('.floortype_'+$("#rowVal").val()+' option:selected').val();
    var floorTypeVal = $('#floortype_'+$("#rowVal").val()).val();
    var rowsIds = $("#rowVal").attr("floor-values");
   
    var floorCodeVal = parseInt($('#floorcode_'+$("#rowVal").val()).val())+1;
    if(isNaN(parseInt($('#rowindex_'+$("#rowVal").val()).val())))
    {
        var rowIndexVal = 1;    
    }
    else
    {
        var rowIndexVal = parseInt($('#rowindex_'+$("#rowVal").val()).val()) + 1;           
    }
    
    if(rowsIds != '')
    {  
		$("#rowVal").attr("floor-values", (rowsIds + ',' + newID));
		$("#rowVal").val(newID);
    }
    else
    {
		$("#rowVal").attr("floor-values", (newID));
		$("#rowVal").val(newID);
    }
    
    $clone.find('.lokalebetegnelse').attr('name', 'lokalebetegnelse[' +  newID+']').attr('id', 'lokalebetegnelse_' +  newID).attr('data-localid', newID);
    $clone.find('.tilbud_msg3').attr('id', 'tilbud_msg3_'+newID);
    if(type == null)
    {
        $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1, 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val($tr.find('.lokaletype').val());
        var lokaletypeSelected = $tr.find('.lokaletype').val();
    }
    else
    {
        $clone.find('.lokaletype').attr('onchange',"update_lineTime('"+newID+"', 1, 1);").attr('data-localid', newID).attr('name', 'lokaletype[' +  newID+']').attr('id', 'lokaletype_' +  newID).removeClass("lokaletype_"+id).addClass("lokaletype_"+newID).val(type);
        var lokaletypeSelected = type;
    }
    
    $clone.find('.kvm').attr('onchange',"update_lineTime('"+newID+"', 0, 1);").attr('data-localid', newID).attr('name', 'kvm[' +  newID+']').removeClass("kvm_"+id).addClass("kvm_"+newID);
    

    var txtProgramCode_selected = $('#txtProgramCode_'+lokaletypeSelected).val();

    // /console.log('AAAA ==== '+lokaletypeSelected+' ==== '+txtProgramCode_selected);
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
        .val(txtProgramCode_selected);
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
        txtProgramCode_selected2 = $tr.find('.hverdag').val();

    }
    // console.log(txtProgramCode_selected2+' ====   '+txtProgramCode_selected);
    
    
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
		var passFloorTypeVal = $('#floortype_'+id).val();
    }

    $clone.find('.floortype').attr('onkeyup',"convertUpperCase(this);").attr('onblur'," updateFloorTypes('"+newID+"');").attr('name', 'floortype[' +  newID+']').attr('data-localid', newID).attr('id', 'floortype_' +  newID).removeClass("floortype_"+id).addClass("floortype_"+newID).val(passFloorTypeVal);

    if(eval(floorCodeVal) < 10)
		floorCodeVal = '00'+floorCodeVal; 
    else if(eval(floorCodeVal) < 100)
		floorCodeVal = '0'+floorCodeVal;
    else
		floorCodeVal = floorCodeVal;
     
    if(floorCodeVal == NaN)
    {
        $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('name', 'floorcode[' +  newID+']').attr('data-localid', newID).attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val('001');   
    }
    else
    {
        $clone.find('.floorcode').attr('onblur',"updateFloorCodes('"+newID+"');").attr('name', 'floorcode[' +  newID+']').attr('data-localid', newID).attr('id', 'floorcode_' +  newID).removeClass("floorcode_"+id).addClass("floorcode_"+newID).val(floorCodeVal);
    }
    $clone.find('.rowindex').attr('name', 'rowindex[' +  newID+']').attr('data-localid', newID).attr('id', 'rowindex_' +  newID).removeClass("rowindex_"+id).addClass("rowindex_"+newID).val(rowIndexVal);
                

    $clone.find('.bemaerkning').attr('name', 'bemaerkning[' +  newID+']').attr('id', 'bemaerkning_' +  newID).attr('data-localid', newID);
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
    // $clone.find('.lokalebetegnelse').attr('id', 'lokalebetegnelse_'+newID);
    // $clone.find('.lokalebetegnelse_eng').attr('id', 'lokalebetegnelse_eng_'+newID); 
    // $clone.find('.lokalebetegnelse').attr('id', 'lokalebetegnelse_'+newID);
    @php
    // if($fetchCompany->c_modul_translate == 1)
    // if(!empty($paid_translation))
    if($fetchCompany->c_modul_translate == 1)
    {
    @endphp
      $clone.find('.lokalebetegnelse_eng').attr('name', 'lokalebetegnelse_eng[' +  newID+']').attr('id', 'lokalebetegnelse_eng_'+newID);
      $clone.find('.lokalebetegnelse_trans').attr('name', 'lokalebetegnelse_trans[' +  newID+']').attr('id', 'lokalebetegnelse_trans_'+newID);
    @php
    }
    @endphp
    $clone.find('.sideskift').attr('name', 'sideskift[' +  newID+']').attr('id', 'sideskift_' +  newID+'').attr('onclick', "allow_sideskift('"+newID+"')").prop("checked", false).attr('data-localid', newID);
    $clone.find('.sideskift_val').attr('name', 'sideskift_val[' +  newID+']').attr('id', 'sideskift_val_' +  newID+'').val(0);
    
    $clone.find('.sideskift_div').attr('id', 'sideskift_div_' +  newID+'').css("display", "none");
    $clone.find('.lokalebetegnelse_eng_hidden').attr('name', 'lokalebetegnelse_eng_hidden[' +  newID+']').attr('id', 'lokalebetegnelse_eng_hidden_' +  newID+'')
    //$clone.find('.lokalebetegnelse').val('Aktivitetsrum'); 
      
    // if(id == "lokaltid")
    // {
    //    //$clone.find('.hverdag').val($('#hverdageBase').val()); 
      
    //   if(parseInt($("#hverdageBase").val())== 1)
    //     {
    //       $clone.find('.hverdag').val(1);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 6)
    //     {
    //       $clone.find('.hverdag').val(3);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 15)
    //     {
    //       $clone.find('.hverdag').val(8);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 29)
    //     {
    //       $clone.find('.hverdag').val(17);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 49 || $("#hverdageBase").val() == "I")
    //     {
    //       $clone.find('.hverdag').val(31);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 76)
    //     {
    //       $clone.find('.hverdag').val(51);
    //     }
    //     else if(parseInt($("#hverdageBase").val())== 111)
    //     {
    //       $clone.find('.hverdag').val(78);
    //     }
    //     else
    //     {
    //       $clone.find('.hverdag').val($("#hverdageBase").val());
    //     }

    // }
    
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
            // console.log('13: selectedUgeORDage : ' + newID);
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
            if(oldlokalebetegnelse != '' && oldlokalebetegnelse != NaN && oldlokalebetegnelse != undefined)
            {
                dont_trans = 0;
            }
            else
            {
                dont_trans = 1;
            }
            update_lineTime(newID,type, 1, 0, 1, dont_trans, 0, 1);
			// console.log('here in 1');
        }
        else
        {
            update_lineTime(newID,type, 1, 0, 0, dont_trans=1, 0, 1);
			// console.log('here in 2');
        }
        alreadyAdded = 1;
    }
    else
    {
        if(txtProgramCode_selected != '' && txtProgramCode_selected != "undefined" && txtProgramCode_selected != null)
        {

        }
        else
        {
            if(oldlokalebetegnelse != '' && oldlokalebetegnelse != NaN && oldlokalebetegnelse != undefined)
            {
                dont_trans = 0;
            }
            else
            {
                dont_trans = 1;
            }   
            update_lineTime(newID,'clone', 0, 0, 0, dont_trans, 0, 1); //NYT!
			// console.log('here in 3');
        }
        alreadyAdded = 1;
    }
      
    var lokale = $clone.find('.lokalebetegnelse').val();
    update_lokalerlist();
    //alert('AAAAA === '+id+' ==== '+newID);
    updateCopyFloorTypes(id, newID);
    @php 
	if($fetchCompany->c_modul_translate == 1) 
	{ 
    @endphp
    // console.log(lokale);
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
			trans_val = 'anteroom';
		}
		else if(lokale=='Frokoststue')
		{
			trans_val = 'Lunch Ground';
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
			trans_val = 'Crew';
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

    // var hverdag_selected_val = '';
    // hverdag_selected_val = $.trim($(".hverdag_"+newID+" :selected").text()).toString();
    // $('#smallSvgDiv_' +  newID).attr('data-hverdagval', hverdag_selected_val);
    // var hverdag_selected_val2 = [];
    // var hverdag_selected_val3 = [];
    // hverdag_selected_val2 = ($.trim($(".hverdag_"+newID+" :selected").text()).toString()).split("");
    // hverdag_selected_val3 = ($.trim($(".hverdag_"+newID+" :selected").text()).toString()).split("");
    // hverdag_selected_val2[0] = parseInt(hverdag_selected_val2[0]);
    // hverdag_selected_val2[1] = parseInt(hverdag_selected_val2[1]);
    // hverdag_selected_val2[2] = parseInt(hverdag_selected_val2[2]);
    
    if(alreadyAdded == 0)
    {
        // console.log('3. savedTilbudLokler');
        savedTilbudLokler(newID, 0, type);
    }
}

function savedTilbudLokler(id, call=0, type='', updateline=0)
{
    var lokalerTypeArr = [];
    var lokalerTypeArr2 = [];
    // alert('20 20 20 20 20 20 20 20 20');
    lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
    lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    var lokalerId = $('#row_'+id).attr('data-id');
    var tilbudId = $('#tilbudId').val();
    // var lokalerIndex = parseInt($('#lokalerIndex').val());
    var lokalerIndex = parseInt($('#rowindex_'+id).val());
    var lokalebetegnelse = $('#lokalebetegnelse_'+id).val();
    var lokalebetegnelse_trans ='';
   
    setTimeout(() => {
        lokalebetegnelse_trans = $('#lokalebetegnelse_trans_'+id).val();
    }, 3600);
        
    var lokaletype = $('#lokaletype_'+id).val();
    var kvm = $('.kvm_'+id).val().replace('.', '').replace(',', '.');
    var hverdag = $('.hverdag_'+id).val();
    var procent = $('.procent_'+id).val().replace('.', '').replace(',', '.');
    var floortype = $('#floortype_'+id).val();
    var floorcode = $('#floorcode_'+id).val();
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
    dataArray['skabelon'] = $('#skabelon_id').val();
    dataArray['skabelon_db'] = $('#skabelon_db_id').val();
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
     
    

    // return false;
    
                                      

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
    
    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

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
    var foredit_id = $('#foredit_id').val();
    var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/savelineforedit",
        // url: "{{URL::to('/')}}/tilbud/savetest",
        objData : {
            _token : "{{ csrf_token() }}",
            tdid: lokalerId,
            tilbud_id: tilbudId,
            foredit_id: foredit_id,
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
            tilbud_type: 'E',
            call: call,
            data: dataArray
        },
        callback : function(data, textStatus, xhr){
            // if(xhr.status == '200'){
                    const myArray = data.split("__");
                    if(myArray[0] == 1)
                    {
                        if(myArray[2] == 'add')
                        {
                            lokalerIndex++;
                            $('#lokalerIndex').val(lokalerIndex);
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
                            var foreditId = $('#foredit_id').val();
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

                            
                            $.post("{{URL::to('/')}}/tilbud/retLokalerLineforedit",
                            {
                                    _token : "{{ csrf_token() }}",
                                    data_type: "E",
                                    foredit_id: foreditId,
                                    tilbud_id: tilbudId,
                                    data: json_lokaler_line
                            },
                            function(data){
                            }).fail(function(){
                                    alert('4. Internal Server Error');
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
                            // updateFloorCodes(id, 1);
                        }
                    }
                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);
                    // console.log('btn_lokal = '+type);
                    // setTimeout(function(){ 
                    if(type != 'clone')
                    {
                        $('#btn_lokal_'+type+' img').remove();
                        $('#btn_lokal_'+type).prop('disabled', false);
                    }
                    else
                    {
                        $('#tilbud_msg_'+id).remove();
                    }
                    // }, 5000);
                    // if(data == 1)
                    // {
                    //     update_new_line_default(lokalebetegnelse,lokalebetegnelse_trans,lokaletypetxt,lokaletypeid,kvm,programtxt,programid,procent,floortype,floorcode,bemaerkning,bemaerkning_trans,sideskift_val, isSideskift, id, tdid);
                    //     loadPrices();
                    //     load_sum();
                    // }
                // }
                // else
                // {
                        
                // }
            },
            callbackerror: function(data, textStatus, xhr){
                   
                    $('#row_'+id).remove();
                    $('#btn_lokal_'+type+' img').remove();
                    $('#btn_lokal_'+type).prop('disabled', false); 
                    update_sum();
                                        
                }

        } 
        // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
        setTimeout(() => {
            obj.objData.lokalebetegnelse_trans = lokalebetegnelse_trans;
            myajaxes.push(obj);
            if($("#DoAjaxInProcess").val() == 0){
                do_ajax();    
            }
        }, 3700);

    // $.post("",
    
    // );
    
}

function modifiedProgramCode(id, hverdag, hiddenSmallSvgfield, dataLocalid)
{  
    var hverdageBase = $('#hverdageBase').val();
    var tilbudId = $('#tilbudId').val();
    var foreditId = $('#foredit_id').val();
    var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/saveProgramCodeforedit",
        // url: "{{URL::to('/')}}/tilbud/savetest",
        objData : {
            _token : "{{ csrf_token() }}",
            tdid: id,
            hverdag: hverdag,
            lokalerDays : hiddenSmallSvgfield,
            tilbud_id : tilbudId,
            foredit_id: foreditId,
            hverdageBase : hverdageBase,
            tilbud_type: 'E'
        },
        callback : function(data, textStatus, xhr){
           
                update_lineTime_default(dataLocalid);
                loadPrices(); // added by tgh on 11nov22
                update_sum(); // added by tgh on 11nov22
      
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
        // setTimeout(() => {
            myajaxes.push(obj);
            if($("#DoAjaxInProcess").val() == 0){
                do_ajax();    
            }    
        // }, 3700);
}

//Luqman code 
// function modifiedProgramCode(id, hverdag, hiddenSmallSvgfield, dataLocalid, doneCallback = () => {}) {  
//     var hverdageBase = $('#hverdageBase').val();
//     var tilbudId = $('#tilbudId').val();
//     var foreditId = $('#foredit_id').val();

//     var obj = {
//         type: "POST",
//         url: "{{URL::to('/')}}/tilbud/saveProgramCodeforedit",
//         objData : {
//             _token : "{{ csrf_token() }}",
//             tdid: id,
//             hverdag: hverdag,
//             lokalerDays : hiddenSmallSvgfield,
//             tilbud_id : tilbudId,
//             foredit_id: foreditId,
//             hverdageBase : hverdageBase,
//             tilbud_type: 'E'
//         },
//         callback : function(data, textStatus, xhr){
//             update_lineTime_default(dataLocalid);
//             loadPrices();
//             update_sum();
//             update_livechange();
//             calculateIndexregulering();
//             doneCallback(); // ✅ finished
//         },
//         callbackerror: function(data, textStatus, xhr){
//             doneCallback(); // ✅ still hide loader even on error
//         }
//     };

//     myajaxes.push(obj);
//     if($("#DoAjaxInProcess").val() == 0){
//         do_ajax();    
//     }
// }


/*function modifiedTilbudLokler_off(id, call=0, type='', updateline=0)
{
    var lokalerTypeArr = [];
    var lokalerTypeArr2 = [];
    // alert('20 20 20 20 20 20 20 20 20');
    lokalerTypeArr = $('input[name="txtLokalerType[]"]').map(function(){ return $(this).val(); }).get();
    lokalerTypeArr2 = $('input[name="txtLokalerType2[]"]').map(function(){ return $(this).val(); }).get();
    var lokalerId = $('#row_'+id).attr('data-id');
    var tilbudId = $('#tilbudId').val();
    // var lokalerIndex = parseInt($('#lokalerIndex').val());
    var lokalerIndex = parseInt($('#rowindex_'+id).val());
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
    }, 3600);
        
    // }
    // console.log('lokalebetegnelse_trans === '+lokalebetegnelse_trans);
    var lokaletype = $('#lokaletype_'+id).val();
    var kvm = $('.kvm_'+id).val().replace('.', '').replace(',', '.');
    var hverdag = $('.hverdag_'+id).val();
    var procent = $('.procent_'+id).val().replace('.', '').replace(',', '.');
    var floortype = $('#floortype_'+id).val();
    var floorcode = $('#floorcode_'+id).val();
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
    var dataArray = {};
    dataArray['kundeid'] = $('#kunde_select').val();
    dataArray['titel'] = $('#txttitel').val();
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
    dataArray['skabelon'] = $('#skabelon_id').val();
    dataArray['skabelon_db'] = $('#skabelon_db_id').val();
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
     
    

    // return false;
    
                                      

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
    
    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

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
        // url: "{{URL::to('/')}}/tilbud/savetest",
        objData : {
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
            tilbud_type: 'E',
            call: call,
            data: dataArray
        },
        callback : function(data, textStatus, xhr){
            // if(xhr.status == '200'){
                    const myArray = data.split("__");
                    if(myArray[0] == 1)
                    {
                        if(myArray[2] == 'add')
                        {
                            lokalerIndex++;
                            $('#lokalerIndex').val(lokalerIndex);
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
                                    data_type: "E",
                                    tilbud_id: tilbudId,
                                    data: json_lokaler_line
                            },
                            function(data){
                            }).fail(function(){
                                    alert('4. Internal Server Error');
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
                            // updateFloorCodes(id, 1);
                        }
                    }
                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);
                    // console.log('btn_lokal = '+type);
                    // setTimeout(function(){ 
                    if(type != 'clone')
                    {
                        $('#btn_lokal_'+type+' img').remove();
                        $('#btn_lokal_'+type).prop('disabled', false);
                    }
                    else
                    {
                        $('#tilbud_msg_'+id).remove();
                    }
                    // }, 5000);
                    // if(data == 1)
                    // {
                    //     update_new_line_default(lokalebetegnelse,lokalebetegnelse_trans,lokaletypetxt,lokaletypeid,kvm,programtxt,programid,procent,floortype,floorcode,bemaerkning,bemaerkning_trans,sideskift_val, isSideskift, id, tdid);
                    //     loadPrices();
                    //     load_sum();
                    // }
                // }
                // else
                // {
                        
                // }
            },
            callbackerror: function(data, textStatus, xhr){
                   
                    $('#tilbud_msg_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                    $('#tilbud_msg3_'+id).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');
                    setTimeout(function(){ $('#tilbud_msg_'+id).html(''); }, 15000);
                    setTimeout(function(){ $('#tilbud_msg3_'+id).html(''); }, 15000);                                        
                }

        }
        // console.log("DoAjaxInProcess - " + $("#DoAjaxInProcess").val());
        setTimeout(() => {
            obj.objData.lokalebetegnelse_trans = lokalebetegnelse_trans;
            myajaxes.push(obj);
            if($("#DoAjaxInProcess").val() == 0){
                do_ajax();    
            }    
        }, 3700);
        

    // $.post("",
    
    // );
    
}*/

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
    dataArray['skabelon'] = $('#skabelon_id').val();
    dataArray['skabelon_db'] = $('#skabelon_db_id').val();
    dataArray['dokumenterSorted'] = $('#dokumenterSorted').val();
    dataArray['dokumenterSorted_cus'] = $('#dokumenterSorted_cus').val();
    dataArray['old_template_selected'] = $('#old_template_selected').val();
    dataArray['new_template_selected'] = $('#new_template_selected').val();
    // alert('dokumenterSorted_cus_smp_new 333333333333333333333');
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

    let indexreguleringPercentageArray = [];
    let indexreguleringTotalArray = [];
    let indexreguleringYearArray = [];

    indexreguleringPercentageArray = $('input[name="indexreguleringPercentage[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringTotalArray = $('input[name="indexreguleringTotal[]"]').map(function(){ return $(this).val(); }).get();
    indexreguleringYearArray =  $('input[name="indexreguleringYear[]"]').map(function(){ return $(this).val(); }).get(); 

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

    dataArray['indexreguleringPercentageArray'] = indexreguleringPercentageArray;
    dataArray['indexreguleringTotalArray'] = indexreguleringTotalArray;
    dataArray['indexreguleringYearArray'] = indexreguleringYearArray;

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
    json = JSON.stringify(dataArray);
    var foredit_id = $('#foredit_id').val();
    var obj = {
        type: "POST",
        url: "{{URL::to('/')}}/tilbud/savelineforedit",
        objData: {
                        _token : "{{ csrf_token() }}",
                        tilbud_id: tilbudId,
                        foredit_id: foredit_id,
                        tilbud_type: 'E',
                        update_skabeloner: 0,
                        data: dataArray
                    },
        callback: function(data, textStatus, xhr){
  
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
    
}
// 17 
function update_allLines2(txt='')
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
function update_allLines(txt='')
{
    // alert('21 21 21 21 21 21 21 21 21');
	loadPrices();
	// $( ".clonable" ).each(function( ) {
		//console.log($( this ));
		//console.log($( this ).find('.dublicateLine').attr('data-localid'));
    @foreach($lokalerTotal as $lInLine)
        k = "{{@$lInLine->row_key}}";
        // console.log(txt+' ==== '+k+' ==== '+'{{@$lInLine->id}}');
		// update_lineTime_default(k);
    @endforeach
	// });
} 
// 18 
function changecalculatedVindue()
{
    //  alert('22 22 22 22 22 22 22 22 22');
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
    if($('input[name=extraVindueFortjeneste]').val() != null && $('input[name=extraVindueFortjeneste]').val() != '' && $('input[name=extraVindueFortjeneste]').val() != undefined)
    {
        var extraVindueFortjeneste = parseFloat($('input[name=extraVindueFortjeneste]').val().replace(",", "."));
    }
    else
    {
        var extraVindueFortjeneste = 0;
    }
	//vindue
	if(extraVindueFortjeneste >= 0)
	{
		if(parseFloat($('input[name=extraVindueIndvendige]').val().replace(",", ".")) >= 0)
		{
			localPrice = Math.round((parseFloat($('input[name=extraVindueIndvendige]').val().replace(",", "."))*(1+(extraVindueFortjeneste/100))) * 100) / 100;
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
			localPrice = Math.round((parseFloat($('input[name=extraVindueUdvendige]').val().replace(",", "."))*(1+(extraVindueFortjeneste/100))) * 100) / 100;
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
			localPrice = Math.round((parseFloat($('input[name=extraVindueInterne]').val().replace(",", "."))*(1+(extraVindueFortjeneste/100))) * 100) / 100;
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
			localPrice = Math.round((parseFloat($('input[name=extraVindueAfrensning]').val().replace(",", "."))*(1+(extraVindueFortjeneste/100))) * 100) / 100;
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
			localPrice = Math.round((parseFloat($('input[name=extraVindueAndet]').val().replace(",", "."))*(1+(extraVindueFortjeneste/100))) * 100) / 100;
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
// 19 
function changecalculatedGulv()
{
    // alert('23 23 23 23 23 23 23 23 23');
    
	var localPrice = 0;
	var localOmk = 0;
	var calcPrice = 0;
	var Prefix = "";
	var diff = 0;
	var daekning = 0;
	var color = "BA1616";
	$('#priceGulv').val(0);
	$('#status_gulv').html('Der er ikke valgt opgaver for gulv');
    @php 
    if($fetchCompany->member_ship == 'pro')
    {
    @endphp
        var status_gulv = 0;
        if(parseFloat($('input[name=extraGulvPolish]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').html('Polish: '+parseFloat($('input[name=extraGulvPolish]').val()).toFixed(2).replace(".", ",") +' kr.');   
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvPolish]').val().replace(",", "."));
        }
        if(parseFloat($('input[name=extraGulvOliering]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Oliebehandling: '+parseFloat($('input[name=extraGulvOliering]').val()).toFixed(2).replace(".", ",") +' kr.');
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvOliering]').val().replace(",", "."));
        }
        if(parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Opskuring: '+parseFloat($('input[name=extraGulvOpskuring]').val()).toFixed(2).replace(".", ",") +' kr.');
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvOpskuring]').val().replace(",", "."));
        }
        if(parseFloat($('input[name=extraGulvPolering]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Polering: '+parseFloat($('input[name=extraGulvPolering]').val()).toFixed(2).replace(".", ",") +' kr.');
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvPolering]').val().replace(",", "."));
        }
        if(parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", ".")) >= 0)
        {
            $('#status_gulv').append('<br>Afrensning: '+parseFloat($('input[name=extraGulvAfrensning]').val()).toFixed(2).replace(".", ",") +' kr.');
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvAfrensning]').val().replace(",", "."));
        }
        if(parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", ".")) >= 0)
        {
            status_gulv = status_gulv + parseFloat($('input[name=extraGulvFortjeneste]').val().replace(",", "."));
            if(status_gulv > 0)
            {
                $('#status_gulv').append('<br>Fortjeneste: '+parseFloat($('input[name=extraGulvFortjeneste]').val()).toFixed(2).replace(".", ",") +' %');
            }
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
	var color = "BA1616";
    var clean = 0;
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
    if(clean == 6)
    {
        if($('#calculatedpriceGulv').val() == '' || $('#calculatedpriceGulv').val() == undefined || isNaN($('#calculatedpriceGulv').val()))
        {
            $('input[name=extraGulvAfrensning]').val(0);
            $('#calculatedpriceGulv').attr('placeholder', '0').removeAttr('data-calculatedprice');
            $("#statusCalculatedPriceGulv").text('').removeAttr('style');
            $("#statusDaekningsbidragGulv").text('');
        }
    }
    // console.log('Clean ==== '+clean);
}

// 20 
function make_dd(call = 0)
{
    if(call == 2)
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
        // console.log('22222 ====== '+call);
        $( ".hverdag" ).each(function( ) 
                            {
                                localVal = $(this).val();
                                var data_localid = $(this).attr('data-localid');
                                //="lokaltid"
                                // console.log('Imran   '+localVal);
                                localElement = $(this);
                                $(this).find('option').each(function() {
                                        $(this).remove();
                                    });
                                $( "#hiddenList > option" ).each(function( )
                                                                {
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
                                if(data_localid == 'lokaltid')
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
                                    else if(base == 'I')
                                    {
                                        $(".hverdag_lokaltid").val("31");
                                    }
                                    else
                                    {
                                        $(".hverdag_lokaltid").val(base);
                                    }
                                }
                                else
                                {
                                    $(this).val(localVal);
                                }
                                    // console.log('AAAAA Imran ==== '+data_localid);


                            });
    }
    else
    {
        // console.log('00000000 ====== '+call);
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
      
        $( ".hverdag" ).each(function( ) 
                            {
                                localVal = $(this).val();
                                // console.log('Imran   '+localVal);
                                localElement = $(this);
                                $(this).find('option').each(function() {
                                        $(this).remove();
                                    });
                                $( "#hiddenList > option" ).each(function( )
                                                                {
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
                                // if((localVal >= base && localVal > 175 ) || base == "xxx")
                                if((localVal >= base && localVal < 112) || base == "xxx")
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
                                    if(call == 1)
                                    {
                                        var id = $(this).attr('data-localid');
                                        // console.log('One === '+id);
                                        var lokaleid =  $('#row_'+id).attr('data-id');
                                        $('#hiddenSmallSvgfield_'+id).val('');
                                        $('#lokalerDay_'+id).val(undefined);
                                        var hiddenSmallSvgfield = '';
                                        $('#tilbud_msg2_'+id).html('');
                                        @if($fetchCompany->member_ship == 'pro')
                                            selectedUgeORDage(id, 1, 1);
                                        @endif
                                        modifiedProgramCode(lokaleid, sel_hverdag, hiddenSmallSvgfield, id);
                                    }
                                }
                                else
                                {
                                    $(this).val(localVal);
                                    if(call == 1)
                                    {
                                        var id = $(this).attr('data-localid');
                                        // console.log('Two ==== '+id);
                                        var lokaleid =  $('#row_'+id).attr('data-id');
                                        var sel_hverdag = localVal;
                                        var hiddenSmallSvgfield = $('#hiddenSmallSvgfield_'+id).val();
                                        $('#tilbud_msg2_'+id).html('');
                                        @if($fetchCompany->member_ship == 'pro')
                                            selectedUgeORDage(id, 1);
                                        @endif
                                        modifiedProgramCode(lokaleid, sel_hverdag, hiddenSmallSvgfield, id);
                                    }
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
    }
    
    
}
// 21 
function update_medarbejderomkostning()
{
    // alert('25 25 25 25 25 25 25 25 25');
	var tillaeg = 1;
    var kr = 0;
     
		tillaeg =  $('input[name=loentillaeg]').val('0');
    
    
		kr = $('input[name=medarbjeder]').val('0');
     
  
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
// 23
//  FOR CODES SELECTED FROM DROPDOWN
function updateFloorType()
{
    // alert('26 26 26 26 26 26 26 26 26');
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
// 24 
function convertUpperCase(field)
{
    // alert('27 27 27 27 27 27 27 27 27');
	var val = $(field).val().toUpperCase();
    $(field).val(val);
}
// 25 
//  FOR CUSTOM CODES
function convertIntoNumber(val)
{
    // alert('28 28 28 28 28 28 28 28 28');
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
// 26
function updateFloorCodes(codeRowId, notUsed = 0) 
{
    var rowsAvailable = $("#rowVal").attr("floor-values");
    var typesAvailable = $("#rowVal").attr("floor-type-values");
    var rowArray = rowsAvailable.split(',');
    var ftype;

    var passVal = $('#floorcode_'+codeRowId).val();
    var passTypeVal = $('#floortype_'+codeRowId).val();
    var num = convertIntoNumber(passVal);
    // console.log(passVal+' ==== '+num);

    var valAr = 0;
    var ftsAr = new Array();
    var startManage = 0;
    var postArray = {};
    // var postCounter = 0;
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

                    // postCounter = postCounter + 1;

                    
                }
            }
        }
    });

    
    if(notUsed == 0)
    {
        // console.log('Call function code');
        // console.log('modifiedTilbudLokler ==== 8888888888888888');
        modifiedTilbudLokler(codeRowId, 0, '', updateline=1, 1);
        // savedTilbudLokler(codeRowId, 0, '', updateline=1);
    }
    var tilbudId = $('#tilbudId').val();
    var foreditId = $('#foredit_id').val();
    json_postArray = JSON.stringify(postArray);
    $.post("{{URL::to('/')}}/tilbud/retFloorCodeforEdit",
                            {
                                    _token : "{{ csrf_token() }}",
                                    data_type: "E",
                                    foredit_id: foreditId,
                                    tilbud_id: tilbudId,
                                    data: json_postArray
                            },
                            function(data){
                            }).fail(function(){
                                    alert('4. Internal Server Error');
                                });
}
// function updateFloorCodes(codeRowId, notUsed = 0) 
// {
//     // alert('29 29 29 29 29 29 29 29 29');
// 	var rowsAvailable = $("#rowVal").attr("floor-values");
//     var typesAvailable = $("#rowVal").attr("floor-type-values");
//     var rowArray = rowsAvailable.split(',');
//     var ftype;

//     var passVal = $('#floorcode_'+codeRowId).val();
//     var passTypeVal = $('#floortype_'+codeRowId).val();
//     var num = convertIntoNumber(passVal);

//     var valAr = 0;
//     var ftsAr = new Array();
//     var startManage = 0;

//     $('.floortype').map(function() {
// 		if($(this).attr('data-localid') != null)
// 		{
// 			var index = $(this).attr('data-localid');
// 			var floortype = $(this).val();

// 			if(index == codeRowId)
// 			{
// 				ftsAr[floortype] = num;
// 				startManage = 1;
// 				if(valAr != 0)
// 				{
// 					var pval = convertIntoNumber(valAr);
// 					if(pval >= num)
// 					{
// 						alert('Nummeret skal indtastes større end fra forrige nummer');
// 						ftsAr[floortype] = pval+1;
// 					}
// 				}
// 			}
// 			else
// 			{
// 				if(!ftsAr[floortype])
// 				{
// 					ftsAr[floortype] = new Array();
// 					ftsAr[floortype] = 1;
// 				}
// 				else
// 				{
// 					ftsAr[floortype] = ftsAr[floortype] + 1;
// 				}
// 				if(passTypeVal == floortype)
// 				{
// 					valAr = $('#floorcode_'+index).val();
// 				}
// 			}
// 			if(startManage == 1)
// 			{
// 				if(passTypeVal == floortype)
// 				{
//                     if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
//                     {
//                         ftsAr[floortype] = 1;
//                     }
// 					if(eval(ftsAr[floortype]) < 10)
// 						$('#floorcode_'+index).val('00'+ftsAr[floortype]); 
// 					else if(eval(ftsAr[floortype]) < 100)
// 						$('#floorcode_'+index).val('0'+ftsAr[floortype]);
// 					else
// 						$('#floorcode_'+index).val(ftsAr[floortype]);
// 				}
// 			}
// 		}
//     });
//     if(notUsed == 0)
//     {
//         // console.log('Call function code');
//         console.log('6. modifiedTilbudLokler');
//         modifiedTilbudLokler(codeRowId, 0, '', updateline=1);
//     }
// }
// 27 
function updateFloorTypes(codeRowId) 
{
    // alert('30 30 30 30 30 30 30 30 30');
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
	$('.floortype').each(function() { 
		if($(this).attr('data-localid') != null && $(this).attr('data-localid') != 'lokaltid')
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
    // console.log('modifiedTilbudLokler ==== 9999999999999999');
    modifiedTilbudLokler(codeRowId, 0, '', updateline=1, 1);
}
// 28 
function updateCopyFloorTypes(id, codeRowId) 
{
    // alert('31 31 31 31 31 31 31 31 31');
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

    $('.floortype').map(function() 
	{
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
                if(ftsAr[floortype] == NaN || ftsAr[floortype] == '' || ftsAr[floortype] == undefined)
                {
                    ftsAr[floortype] = 1;
                }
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
function update_allindex()
{
    // alert('32 32 32 32 32 32 32 32 32');
    var i = 1;
    var myObj = [];
    $('ul#lokalerSort li').map(function(){ 
                    var data_id = $(this).attr('data-id');
                    var data_key = $(this).attr('data-key');
                    $('#rowindex_'+data_key).val(i);
                    var tilbud_id = "{{$id}}";
                    var obj = {
                                'data_id': data_id,
                                'data_key': data_key,
                                'tilbud_id': tilbud_id,
                                'data_index': i
                                };
                    myObj[i] = obj;
                    
                    // myObj[i]['data_id'] = data_id;
                    // myObj[i]['data_key'] = data_key;
                    // myObj[i]['tilbud_id'] = tilbud_id;
                    // myObj[i]['data_index'] = i;
                    // console.log(i+" ==== "+data_id+" ==== "+tilbud_id+" ==== "+data_key);
                    // myObj[i].push({"data_id":data_id,"tilbud_id":tilbud_id,"data_key":data_key,"data_index":i});                
                    i= i+1; 
                });
    var foredit_id = $('#foredit_id').val();
    json = JSON.stringify(myObj);

    $.post("{{URL::to('/')}}/tilbud/retindexforedit",
        {
            _token : "{{ csrf_token() }}",
            data_type: "E",
            foredit_id: foredit_id,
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
                var foreditId = $('#foredit_id').val();
                $.post("{{URL::to('/')}}/tilbud/retLokalerLineforedit",
                {
                        _token : "{{ csrf_token() }}",
                        data_type: "E",
                        foredit_id: foreditId,
                        tilbud_id: tilbudId,
                        data: json_lokaler_line
                },
                function(data){
                }).fail(function(){
                            alert('6. Internal Server Error');
                        });

        }).fail(function(){
                            alert('5. Internal Server Error');
                        });
//    alert(myObj);
        // console.log("AAAA ==== "+json);
   
    // console.log(myObj);
    // json = JSON.stringify(myObj_arr);
    // alert(json);
    i = 0;
}  
</script>
<script type="text/javascript">
function getHiddenField(id, name, v)
{
    var hiddenfield = document.getElementById('hiddenfields');
    var field = '<input type="hidden" id="'+id+'" name="'+name+'" value="'+v+'" />';
    fields_old = hiddenfields.innerHTML;
    hiddenfields.innerHTML = fields_old + field;
}

$(document).on('click', '.smallSvgDiv', function() {
    var hverdagval = $(this).attr('data-hverdagval');
    var localid = $(this).attr('data-localid');
    $('#hverdagval_modaldays').val(hverdagval);
    $('#localid_modaldays').val(localid);
    let hverdagvalArray = hverdagval.split("");
    $('#firstVal').val(hverdagvalArray[0]);
    $('#secondVal').val(hverdagvalArray[1]);
    $('#thirdVal').val(hverdagvalArray[2]);
     //     alert($(this).attr('id'));
                // });

    var ns = 'http://www.w3.org/2000/svg';
    var div = document.getElementById('svgDiv'); 
    div.innerHTML = ''; 
    $('#hiddenfields').html('');
    var svg = document.createElementNS(ns, 'svg');
    svg.setAttributeNS(null, 'style', 'height:205px; width:295px;');
    div.appendChild(svg);

    // console.log("Imran"); 

    var hverdag_selected_val_modaldays = [];
    hverdag_selected_val_modaldays = (($.trim($('#hverdagval_modaldays').val())).toString()).split("");
    // console.log('Imran ===== '+hverdag_selected_val_modaldays[0]+' ===== '+hverdag_selected_val_modaldays[1]+' ====== '+hverdag_selected_val_modaldays[2]);
   
    // console.log(hiddenSmallSvgfield.tue[1]);

    showText(svg, ns, 10, 20, 20, '&nbsp;', 'black');
    showText(svg, ns, 80, 20, 20, hverdag_selected_val_modaldays[0], 'black', 'first');
    showText(svg, ns, 160, 20, 20, hverdag_selected_val_modaldays[1], 'black', 'second');
    showText(svg, ns, 240, 20, 20, hverdag_selected_val_modaldays[2], 'black', 'third');
    
   
    
    // 
    // console.log($('#hiddenSmallSvgfield_' + localid).val());

    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        var hiddenSmallSvgfield = [];
        hiddenSmallSvgfield = $.parseJSON($('#hiddenSmallSvgfield_' + localid).val());
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big1 = '#ffffff';
            $hidden_value_big1 = 0;
        }
        else
        if(hiddenSmallSvgfield.mon[0] == '1')
        {
            $fill_color_big1 = '#606060';
            $hidden_value_big1 = 1;
        }
        else
        {
            $fill_color_big1 = '#e2e2e2';
            $hidden_value_big1 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big2 = '#ffffff';
            $hidden_value_big2 = 0;
        }
        else
        if(hiddenSmallSvgfield.mon[1] == '1')
        {
            $fill_color_big2 = '#606060';
            $hidden_value_big2 = 1;
        }
        else
        {
            $fill_color_big2 = '#e2e2e2';
            $hidden_value_big2 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big3 = '#ffffff';
            $hidden_value_big3 = 0;
        }
        else
        if(hiddenSmallSvgfield.mon[2] == '1')
        {
            $fill_color_big3 = '#606060';
            $hidden_value_big3 = 1;
        }
        else
        {
            $fill_color_big3 = '#e2e2e2';
            $hidden_value_big3 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big3 = '#ffffff';
            $hidden_value_big3 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big1 = '#606060';
            $hidden_value_big1 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big1 = '#e2e2e2';
            $hidden_value_big1 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big2 = '#ffffff';
            $hidden_value_big2 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big2 = '#606060';
            $hidden_value_big2 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big2 = '#e2e2e2';
            $hidden_value_big2 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big3 = '#ffffff';
            $hidden_value_big3 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big3 = '#606060';
            $hidden_value_big3 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big3 = '#e2e2e2';
            $hidden_value_big3 = 0;
        }
    }
    // console.log('AAAAAA ==== '+$hidden_value_big1+' ==== '+$hidden_value_big2+' ==== '+$hidden_value_big3);
    showText(svg, ns, 10, 45, 20, 'M', 'black');
    showRectShapeWithField(svg, ns, 'mon0', 'mon_0', 40, 25, 80, 25, 'black', 3, $fill_color_big1, $hidden_value_big1);
    showRectShapeWithField(svg, ns, 'mon1', 'mon_1', 120, 25, 80, 25, 'black', 3, $fill_color_big2, $hidden_value_big2);
    showRectShapeWithField(svg, ns, 'mon2', 'mon_2', 200, 25, 80, 25, 'black', 3, $fill_color_big3, $hidden_value_big3);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big4 = '#ffffff';
            $hidden_value_big4 = 0;
        }
        else
        if(hiddenSmallSvgfield.tue[0] == '1')
        {
            $fill_color_big4 = '#606060';
            $hidden_value_big4 = 1;
        }
        else
        {
            $fill_color_big4 = '#e2e2e2';
            $hidden_value_big4 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big5 = '#ffffff';
            $hidden_value_big5 = 0;
        }
        else
        if(hiddenSmallSvgfield.tue[1] == '1')
        {
            $fill_color_big5 = '#606060';
            $hidden_value_big5 = 1;
        }
        else
        {
            $fill_color_big5 = '#e2e2e2';
            $hidden_value_big5 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big6 = '#ffffff';
            $hidden_value_big6 = 0;
        }
        else
        if(hiddenSmallSvgfield.tue[2] == '1')
        {
            $fill_color_big6 = '#606060';
            $hidden_value_big6 = 1;
        }
        else
        {
            $fill_color_big6 = '#e2e2e2';
            $hidden_value_big6 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big4 = '#ffffff';
            $hidden_value_big4 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big4 = '#606060';
            $hidden_value_big4 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big4 = '#e2e2e2';
            $hidden_value_big4 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big5 = '#ffffff';
            $hidden_value_big5 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big5 = '#606060';
            $hidden_value_big5 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big5 = '#e2e2e2';
            $hidden_value_big5 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big6 = '#ffffff';
            $hidden_value_big6 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big6 = '#606060';
            $hidden_value_big6 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big6 = '#e2e2e2';
            $hidden_value_big6 = 0;
        }
    }

    showText(svg, ns, 10, 70, 20, 'T', 'black');
    showRectShapeWithField(svg, ns, 'tue0', 'tue_0', 40, 50, 80, 25, 'black', 3, $fill_color_big4, $hidden_value_big4);
    showRectShapeWithField(svg, ns, 'tue1', 'tue_1', 120, 50, 80, 25, 'black', 3, $fill_color_big5, $hidden_value_big5);
    showRectShapeWithField(svg, ns, 'tue2', 'tue_2', 200, 50, 80, 25, 'black', 3, $fill_color_big6, $hidden_value_big6);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big7 = '#ffffff';
            $hidden_value_big7 = 0;
        }
        else
        if(hiddenSmallSvgfield.wed[0] == '1')
        {
            $fill_color_big7 = '#606060';
            $hidden_value_big7 = 1;
        }
        else
        {
            $fill_color_big7 = '#e2e2e2';
            $hidden_value_big7 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big8 = '#ffffff';
            $hidden_value_big8 = 0;
        }
        else
        if(hiddenSmallSvgfield.wed[1] == '1')
        {
            $fill_color_big8 = '#606060';
            $hidden_value_big8 = 1;
        }
        else
        {
            $fill_color_big8 = '#e2e2e2';
            $hidden_value_big8 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big9 = '#ffffff';
            $hidden_value_big9 = 0;
        }
        else
        if(hiddenSmallSvgfield.wed[2] == '1')
        {
            $fill_color_big9 = '#606060';
            $hidden_value_big9 = 1;
        }
        else
        {
            $fill_color_big9 = '#e2e2e2';
            $hidden_value_big9 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big7 = '#ffffff';
            $hidden_value_big7 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big7 = '#606060';
            $hidden_value_big7 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big7 = '#e2e2e2';
            $hidden_value_big7 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big8 = '#ffffff';
            $hidden_value_big8 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big8 = '#606060';
            $hidden_value_big8 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big8 = '#e2e2e2';
            $hidden_value_big8 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big9 = '#ffffff';
            $hidden_value_big9 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big9 = '#606060';
            $hidden_value_big9 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big9 = '#e2e2e2';
            $hidden_value_big9 = 0;
        }
    }

    showText(svg, ns, 10, 95, 20, 'W', 'black');
    showRectShapeWithField(svg, ns, 'wed0', 'wed_0', 40, 75, 80, 25, 'black', 3, $fill_color_big7, $hidden_value_big7);
    showRectShapeWithField(svg, ns, 'wed1', 'wed_1', 120, 75, 80, 25, 'black', 3, $fill_color_big8, $hidden_value_big8);
    showRectShapeWithField(svg, ns, 'wed2', 'wed_2', 200, 75, 80, 25, 'black', 3, $fill_color_big9, $hidden_value_big9);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big10 = '#ffffff';
            $hidden_value_big10 = 0;
        }
        else
        if(hiddenSmallSvgfield.thu[0] == '1')
        {
            $fill_color_big10 = '#606060';
            $hidden_value_big10 = 1;
        }
        else
        {
            $fill_color_big10 = '#e2e2e2';
            $hidden_value_big10 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big11 = '#ffffff';
            $hidden_value_big11 = 0;
        }
        else
        if(hiddenSmallSvgfield.thu[1] == '1')
        {
            $fill_color_big11 = '#606060';
            $hidden_value_big11 = 1;
        }
        else
        {
            $fill_color_big11 = '#e2e2e2';
            $hidden_value_big11 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big12 = '#ffffff';
            $hidden_value_big12 = 0;
        }
        else
        if(hiddenSmallSvgfield.thu[2] == '1')
        {
            $fill_color_big12 = '#606060';
            $hidden_value_big12 = 1;
        }
        else
        {
            $fill_color_big12 = '#e2e2e2';
            $hidden_value_big12 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big10 = '#ffffff';
            $hidden_value_big10 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big10 = '#606060';
            $hidden_value_big10 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big10 = '#e2e2e2';
            $hidden_value_big10 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big11 = '#ffffff';
            $hidden_value_big11 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big11 = '#606060';
            $hidden_value_big11 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big11 = '#e2e2e2';
            $hidden_value_big11 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big12 = '#ffffff';
            $hidden_value_big12 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big12 = '#606060';
            $hidden_value_big12 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big12 = '#e2e2e2';
            $hidden_value_big12 = 0;
        }
    }

    showText(svg, ns, 10, 120, 20, 'T', 'black');
    showRectShapeWithField(svg, ns, 'thu0', 'thu_0', 40, 100, 80, 25, 'black', 3, $fill_color_big10, $hidden_value_big10);
    showRectShapeWithField(svg, ns, 'thu1', 'thu_1', 120, 100, 80, 25, 'black', 3, $fill_color_big11, $hidden_value_big11);
    showRectShapeWithField(svg, ns, 'thu2', 'thu_2', 200, 100, 80, 25, 'black', 3, $fill_color_big12, $hidden_value_big12);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big13 = '#ffffff';
            $hidden_value_big13 = 0;
        }
        else
        if(hiddenSmallSvgfield.fri[0] == '1')
        {
            $fill_color_big13 = '#606060';
            $hidden_value_big13 = 1;
        }
        else
        {
            $fill_color_big13 = '#e2e2e2';
            $hidden_value_big13 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big14 = '#ffffff';
            $hidden_value_big14 = 0;
        }
        else
        if(hiddenSmallSvgfield.fri[1] == '1')
        {
            $fill_color_big14 = '#606060';
            $hidden_value_big14 = 1;
        }
        else
        {
            $fill_color_big14 = '#e2e2e2';
            $hidden_value_big14 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big15 = '#ffffff';
            $hidden_value_big15 = 0;
        }
        else
        if(hiddenSmallSvgfield.fri[2] == '1')
        {
            $fill_color_big15 = '#606060';
            $hidden_value_big15 = 1;
        }
        else
        {
            $fill_color_big15 = '#e2e2e2';
            $hidden_value_big15 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big13 = '#ffffff';
            $hidden_value_big13 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big13 = '#606060';
            $hidden_value_big13 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big13 = '#e2e2e2';
            $hidden_value_big13 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big14 = '#ffffff';
            $hidden_value_big14 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big14 = '#606060';
            $hidden_value_big14 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big14 = '#e2e2e2';
            $hidden_value_big14 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big15 = '#ffffff';
            $hidden_value_big15 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big15 = '#606060';
            $hidden_value_big15 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big15 = '#e2e2e2';
            $hidden_value_big15 = 0;
        }
    }

    showText(svg, ns, 10, 145, 20, 'F', 'black');
    showRectShapeWithField(svg, ns, 'fri0', 'fri_0', 40, 125, 80, 25, 'black', 3, $fill_color_big13, $hidden_value_big13);
    showRectShapeWithField(svg, ns, 'fri1', 'fri_1', 120, 125, 80, 25, 'black', 3, $fill_color_big14, $hidden_value_big14);
    showRectShapeWithField(svg, ns, 'fri2', 'fri_2', 200, 125, 80, 25, 'black', 3, $fill_color_big15, $hidden_value_big15);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big16 = '#ffffff';
            $hidden_value_big16 = 0;
        }
        else
        if(hiddenSmallSvgfield.sat[0] == '1')
        {
            $fill_color_big16 = '#606060';
            $hidden_value_big16 = 1;
        }
        else
        {
            $fill_color_big16 = '#e2e2e2';
            $hidden_value_big16 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big17 = '#ffffff';
            $hidden_value_big17 = 0;
        }
        else
        if(hiddenSmallSvgfield.sat[1] == '1')
        {
            $fill_color_big17 = '#606060';
            $hidden_value_big17 = 1;
        }
        else
        {
            $fill_color_big17 = '#e2e2e2';
            $hidden_value_big17 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big18 = '#ffffff';
            $hidden_value_big18 = 0;
        }
        else
        if(hiddenSmallSvgfield.sat[2] == '1')
        {
            $fill_color_big18 = '#606060';
            $hidden_value_big18 = 1;
        }
        else
        {
            $fill_color_big18 = '#e2e2e2';
            $hidden_value_big18 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big16 = '#ffffff';
            $hidden_value_big16 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big16 = '#606060';
            $hidden_value_big16 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big16 = '#e2e2e2';
            $hidden_value_big16 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big17 = '#ffffff';
            $hidden_value_big17 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big17 = '#606060';
            $hidden_value_big17 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big17 = '#e2e2e2';
            $hidden_value_big17 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big18 = '#ffffff';
            $hidden_value_big18 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big18 = '#606060';
            $hidden_value_big18 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big18 = '#e2e2e2';
            $hidden_value_big18 = 0;
        }
    }

    showText(svg, ns, 10, 170, 20, 'S', 'black');
    showRectShapeWithField(svg, ns, 'sat0', 'sat_0', 40, 150, 80, 25, 'black', 3, $fill_color_big16, $hidden_value_big16);
    showRectShapeWithField(svg, ns, 'sat1', 'sat_1', 120, 150, 80, 25, 'black', 3, $fill_color_big17, $hidden_value_big17);
    showRectShapeWithField(svg, ns, 'sat2', 'sat_2', 200, 150, 80, 25, 'black', 3, $fill_color_big18, $hidden_value_big18);
    
    if($('#hiddenSmallSvgfield_' + localid).val() != '')
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big19 = '#ffffff';
            $hidden_value_big19 = 0;
        }
        else
        if(hiddenSmallSvgfield.sun[0] == '1')
        {
            $fill_color_big19 = '#606060';
            $hidden_value_big19 = 1;
        }
        else
        {
            $fill_color_big19 = '#e2e2e2';
            $hidden_value_big19 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big20 = '#ffffff';
            $hidden_value_big20 = 0;
        }
        else
        if(hiddenSmallSvgfield.sun[1] == '1')
        {
            $fill_color_big20 = '#606060';
            $hidden_value_big20 = 1;
        }
        else
        {
            $fill_color_big20 = '#e2e2e2';
            $hidden_value_big20 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big21 = '#ffffff';
            $hidden_value_big21 = 0;
        }
        else
        if(hiddenSmallSvgfield.sun[2] == '1')
        {
            $fill_color_big21 = '#606060';
            $hidden_value_big21 = 1;
        }
        else
        {
            $fill_color_big21 = '#e2e2e2';
            $hidden_value_big21 = 0;
        }  
    }
    else
    {
        if(hverdag_selected_val_modaldays[0] == 'x' || hverdag_selected_val_modaldays[0] == 'I')
        {
            $fill_color_big19 = '#ffffff';
            $hidden_value_big19 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[0] > 0)
        {
            $fill_color_big19 = '#606060';
            $hidden_value_big19 = 1;
            hverdag_selected_val_modaldays[0] = hverdag_selected_val_modaldays[0] - 1 ;
        }
        else
        {
            $fill_color_big19 = '#e2e2e2';
            $hidden_value_big19 = 0;
        }

        if(hverdag_selected_val_modaldays[1] == 'x' || hverdag_selected_val_modaldays[1] == 'n')
        {
            $fill_color_big20 = '#ffffff';
            $hidden_value_big20 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[1] > 0)
        {
            $fill_color_big20 = '#606060';
            $hidden_value_big20 = 1;
            hverdag_selected_val_modaldays[1] = hverdag_selected_val_modaldays[1] - 1 ;
        }
        else
        {
            $fill_color_big20 = '#e2e2e2';
            $hidden_value_big20 = 0;
        }

        if(hverdag_selected_val_modaldays[2] == 'x' || hverdag_selected_val_modaldays[2] == 'g')
        {
            $fill_color_big21 = '#ffffff';
            $hidden_value_big21 = 0;
        }
        else
        if(hverdag_selected_val_modaldays[2] > 0)
        {
            $fill_color_big21 = '#606060';
            $hidden_value_big21 = 1;
            hverdag_selected_val_modaldays[2] = hverdag_selected_val_modaldays[2] - 1 ;
        }
        else
        {
            $fill_color_big21 = '#e2e2e2';
            $hidden_value_big21 = 0;
        }
    }

    showText(svg, ns, 10, 195, 20, 'S', 'black');
    showRectShapeWithField(svg, ns, 'sun0', 'sun_0', 40, 175, 80, 25, 'black', 3, $fill_color_big19, $hidden_value_big19);
    showRectShapeWithField(svg, ns, 'sun1', 'sun_1', 120, 175, 80, 25, 'black', 3, $fill_color_big20, $hidden_value_big20);
    showRectShapeWithField(svg, ns, 'sun2', 'sun_2', 200, 175, 80, 25, 'black', 3, $fill_color_big21, $hidden_value_big21);

    $('.rect').click(function(){
                    var field_name = $(this).attr('field');
                    var rect1_field = $('#'+field_name).val();
                    var localid_modaldays = $('#localid_modaldays').val();
                    var arr = [];
                    arr = field_name.split("_");
                    // console.log('#smallSvgDiv_'+localid_modaldays+' #s'+arr[0]+arr[1]);
                   
                    if(rect1_field == 0)
                    {
                        
                        if(arr[1] == 0)
                        {   if(!isNaN(parseInt($('#first').text())))
                            {
                                var val1= (parseInt($('#first').text()) + 1).toString();
                            }
                            else
                            {
                                var val1 = (0 + 1).toString();
                            }
                            if(parseInt($('#firstVal').val()) < parseInt(val1))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#first').html(val1);
                        }
                        else if(arr[1] == 1)
                        {
                            if(!isNaN(parseInt($('#second').text())))
                            {
                                var val2 = (parseInt($('#second').text()) + 1).toString();
                            }
                            else
                            {
                                var val2 = (0 + 1).toString();
                            }
                            if(parseInt($('#secondVal').val()) < parseInt(val2))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#second').html(val2);
                        }
                        else if(arr[1] == 2)
                        {
                            if(!isNaN(parseInt($('#third').text())))
                            {
                                var val3 = (parseInt($('#third').text()) + 1).toString();
                            }
                            else
                            {
                                var val3 = (0 + 1).toString();
                            }
                            if(parseInt($('#thirdVal').val()) < parseInt(val3))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#third').html(val3);
                        }

                        $(this).attr('fill', '#606060');
                        $('#smallSvgDiv_'+localid_modaldays+' #s'+arr[0]+arr[1]).attr('fill', '#606060');
                        $('#'+field_name).val(1);
                    }
                    else
                    {
                        if(arr[1] == 0)
                        {
                            if(!isNaN(parseInt($('#first').text())))
                            {
                                var val1 = (parseInt($('#first').text()) - 1).toString();
                            }
                            else
                            {
                                var val1 = (0 - 1).toString();
                            }
                            if(parseInt($('#firstVal').val()) < parseInt(val1))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#first').html(val1);
                        }
                        else if(arr[1] == 1)
                        {
                            if(!isNaN(parseInt($('#second').text())))
                            {
                                var val2 = (parseInt($('#second').text()) - 1).toString();
                            }
                            else
                            {
                                var val2 = (0 - 1).toString();
                            }
                            if(parseInt($('#secondVal').val()) < parseInt(val2))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#second').html(val2);
                        }
                        else if(arr[1] == 2)
                        {
                            if(!isNaN(parseInt($('#third').text())))
                            {
                                var val3 = (parseInt($('#third').text()) - 1).toString();
                            }
                            else
                            {
                                var val3 = (0 - 1).toString();
                            }
                            if(parseInt($('#thirdVal').val()) < parseInt(val3))
                            {
                                $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
                                setTimeout(function(){
                                                        $('#svgMsg').html('');
                                                    }, 1000);
                                return false;
                            }
                            $('#third').html(val3);
                        }  
                        $(this).attr('fill', '#e2e2e2');
                        $('#smallSvgDiv_'+localid_modaldays+' #s'+arr[0]+arr[1]).attr('fill', '#e2e2e2');
                        $('#'+field_name).val(0); 
                    }
                    // return false;
                    

                });

});

$('#btnSvgSubmit').click(function(){
        var first = $('#first').text();
        var second = $('#second').text();
        var third = $('#third').text();
        var programCodeOld = first+second+third;

        var firstVal = $('#firstVal').val();
        var secondVal = $('#secondVal').val();
        var thirdVal = $('#thirdVal').val();
        var programCode = firstVal+secondVal+thirdVal;
        
        if(programCodeOld != programCode)
        {
            $('#svgMsg').html("Program Koden er ikke den samme som den valgte programkode.");
            setTimeout(function(){
                                    $('#svgMsg').html('');
                                }, 1000);
            return false;
        }
        // $('#svgMsg').html("======");
        // setTimeout(function(){
        //                         $('#svgMsg').html('');
        //                     }, 1000);
        // return false;
        
        var tilbudId = $('#tilbudId').val();
        var tilbudType = $('#tilbudType').val();
        var localid_modaldays = $('#localid_modaldays').val();
        var lokalerId = $('#row_'+localid_modaldays).attr('data-id');
        //let lokalerDaysArr = [];
        let lokalerDaysMonArr = $('input[name="mon[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysTueArr = $('input[name="tue[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysWedArr = $('input[name="wed[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysThuArr = $('input[name="thu[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysFriArr = $('input[name="fri[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysSatArr = $('input[name="sat[]"]').map(function(){ return $(this).val(); }).get();
        let lokalerDaysSunArr = $('input[name="sun[]"]').map(function(){ return $(this).val(); }).get();
                    
        $('#tilbud_msg2_'+localid_modaldays).html('');
        $.post(
                '{{ secure_url("/tilbud/opretLokaleDaysforedit") }}',
                {
                    tdid : lokalerId,
                    tilbud_id : tilbudId,
                    tilbudType : tilbudType,
                    row_key : localid_modaldays, 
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
                        $(".hverdag_"+localid_modaldays+" option[value='"+data.index+"']").prop("selected", "selected");
                        $("#hverdagval_modaldays").val(data.index_val);
                        $('#smallSvgDiv_'+localid_modaldays).attr('data-hverdagval', data.index_val);
                        update_lineTime(localid_modaldays, 0, 1);
                        $('#hiddenSmallSvgfield_'+localid_modaldays).val(data.lokalerDays);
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
                        //$('#smallSvgDiv_'+localid_modaldays).html('');

                        
                    }
                    else
                    {
                        $('#tilbud_msg_'+localid_modaldays).html('<i style="color:#f60000 !important;" class="icon-remove"></i>');

                            // setTimeout(function() 
                            //         {
                            //             $('#tilbud_msg_'+localid_modaldays).html('');
                            //         }, 2500);
                        // alert(data.index);
                    }
                }).fail(function(){
                            alert('7. Internal Server Error');
                        });
});
$(document).on('change', '.lokaletype', function() {
	var lokaletype_id = $(this).val();
    var frmProcent = $(this).attr('data-localid');
    var txtLokalerValue = $('#txtLokalerValue_'+lokaletype_id).val();
    var txtProgramCode = $('#txtProgramCode_'+lokaletype_id).val();

    if(txtLokalerValue == undefined)
    {
        // if($('.procent_'+frmProcent).val() == '' || $('.procent_'+frmProcent).val() == undefined)
        // {
            $('.procent_'+frmProcent).val('100');
        // }
		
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
    var lokalerId_arr = $('#divLokaletyperField input[name^=txtLokalerId]');
    var lokalerVal_arr = $('#divLokaletyperField input[name^=txtLokalerValue]');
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
                    $('#txtLokalerValue_'+lokaletype).val(response[1]);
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
                    // console.log(txtLokalerType_response[1]);
                    // var txtLokalerType_response = txtLokalerType.split('::');
                    // $('#txtLokalerType_'+lokaletype).val(txtLokalerType_response[0]+'::'+response[1]);

                    make_ltdv(lokaletype, lokaletypeValue);
                }

            //     $('#lokaletype_default_lokaltid').select2({
            //                                             placeholder: "V\u00e6lg lokaletype",
            //                                             allowClear: true,
            //                                             ajax: { 
            //                                                       url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
            //                                                       dataType: 'json',
            //                                                       delay: 500,
            //                                                       data: function(params) {
            //                                                         var x = $("#ret_tilbud input[name^=txtLokalerValue]").serializeArray();
            //                                                         var y = $("#ret_tilbud input[name^=txtLokalerId]").serializeArray();
            //                                                         var p = '';
            //                                                           $.each(x, function(i, field){
            //                                                             if(field.value != '')
            //                                                             {
            //                                                               if(i == 0)
            //                                                               {
            //                                                                 p += y[i].value+ ":" + field.value;
            //                                                               }
            //                                                               else
            //                                                               {
            //                                                                 p +='|'+y[i].value+ ":" + field.value;
            //                                                               }
            //                                                             }
            //                                                           });
            //                                                                 return {
            //                                                                     for: 'tilbud',
            //                                                                     txtLokalerValue: p || '',
            //                                                                     term: params.term || '',
            //                                                                     page: params.page || 1
            //                                                                 }
            //                                                             },
            //                                                       cache: true
            //                                                   }
            // }).empty();

                $('#lokaletypeValue').val('');
            }
        ).fail(function(){
                            alert('8. Internal Server Error');
                        });
    });

    $(document).ready(function() {

//         setTimeout(function(){

// console.log('1. I am called after '
// +
// @php
// 	$mytghcounter += 1000;
// 	echo $mytghcounter;
// 	@endphp
// );
    $('.tilbud_msg3').hide();

		$('#lokaletype_default_lokaltid').select2({
                                                    placeholder: "V\u00e6lg lokaletype",
                                                    allowClear: true,
                                                    ajax: { 
                                                            url: '{{ secure_url("/indstillinger/getLokaletypeData") }}',
                                                            dataType: 'json',
                                                            delay: 500,
                                                            data: function(params) {
                                                                                        var x = $("#ret_tilbud input[name^=txtLokalerValue]").serializeArray();
                                                                                        var y = $("#ret_tilbud input[name^=txtLokalerId]").serializeArray();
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
                                                }).change(function(){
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
                                                                    });

                                
		
    $('#lokaletype_default_lokaltid2').select2({
                                                        placeholder: "V\u00e6lg lokaletype",
                                                        allowClear: true,
                                                        ajax: {
                                                                url: '{{ secure_url("/indstillinger/getLokaletypeData2") }}',
                                                                dataType: 'json',
                                                                delay: 500,
                                                                data:   function(params) 
                                                                        {
                                                                            var x = $("#ret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                                            var y = $("#ret_tilbud input[name^=txtLokalerId2]").serializeArray();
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

// }, 

// @php
// 	echo $mytghcounter;
// 	@endphp
// );
        $(document).on('click', 'input[name=btnSubmitLokaletypeProgramCode]', function() 
            {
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
                    function(data){
                        response = data.split('__');
                        if($.trim(response[0]) == 'Y')
                        {
                            var lokaletype2 = $('#lokaletype_default_lokaltid2').val();
                            var program = $('#program').val();
                            $('#divLokaletyperProgramCodeField').append(response[1]);
                            console.log('program 222 === '+program);
                            make_ltdv2(lokaletype2, program);
                            // For CLIB-368 comment it.
                            /*$( ".lokaletype" ).each(function(){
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
                                            $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();
                                        }
                                        // $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();
                                        // console.log('Y ==== '+frmLokaletype+' ===== '+frmLokaletypeId+' ===== '+txtProgramCode);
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
                                        data:   function(params){
                                                var x = $("#ret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                var y = $("#ret_tilbud input[name^=txtLokalerId2]").serializeArray();
                                                var p = '';

                                                $.each(x,   function(i, field){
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
                            $('#program').select2({
                                placeholder: "V\u00e6lg program",
                                allowClear: true,
                                ajax: {
                                        url: '{{ secure_url("/indstillinger/getProgramCode") }}',
                                        dataType: 'json',
                                        delay: 500,
                                        data: function(params){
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
                            $('#txtProgramCode_'+lokaletype2).val(response[1]);

                            var txtLokalerType2 = '';
                            txtLokalerType2 = $('#txtLokalerType2_'+lokaletype2).val();
                            if(txtLokalerType2 == '' || txtLokalerType2 == undefined)
                            {
                                $('#divLokaletyperProgramCodeField').append('<input type="hidden" name="txtLokalerType2[]" id="txtLokalerType2_'+lokaletype2+'" class="form-control" value="'+lokaletype2+'::'+response[1]+'">');
                            }
                            else
                            {
                                var txtLokalerType2_response = txtLokalerType2.split('::');
                                $('#txtLokalerType2_'+lokaletype2).val(txtLokalerType2_response[0]+'::'+response[1]);
                            }
                            console.log('program 111 === '+program);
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
                                        // $('#hverdag_'+frmLokaletype).val(txtProgramCode).change();
                                        // console.log('C ==== '+frmLokaletype+' ===== '+frmLokaletypeId+' ===== '+txtProgramCode);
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
                                        data: function(params){
                                                var x = $("#ret_tilbud input[name^=txtProgramCode]").serializeArray();
                                                var y = $("#ret_tilbud input[name^=txtLokalerId2]").serializeArray();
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
                            alert('9. Internal Server Error');
                        });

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
</script>
@if($fetchCompany->member_ship == 'pro')
<script type="text/javascript">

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
    // console.log(count_first+' === '+count_second+' === '+count_third);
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

    $.post(
            '{{ secure_url("/tilbud/opretLokaleDaysforedit") }}',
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
                        $('#row_'+data.row_key+' .div_lokalerDay').html(div_lokalerDay);
                    }
                    $('#tilbud_msg2_'+myArray[2]).html('');
                    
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
                            alert('10. Internal Server Error');
                        });
    return true;
});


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
    // console.log('1. fieldsUgeDage');
}

function selectedUgeORDage(data_localid, call=0, call2=0)
{    
    var isLokalerDay = '';
    // console.log(call+' === '+call2);
    if(call2 == 2)
    {
        $('#lokalerDay_'+data_localid).val(undefined);
        isLokalerDay = undefined;
    }
    else
    if(call2 == 1)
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
            hverdag_selected_val2[0] = hverdag_selected_val2[0] - 1 ;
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
    // console.log('1. selectedUgeORDage');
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




$(document).on('change', '.block', function() {
                var val = $(this).val();
                if(val == '1')
                {
                    $('#extraTidsforbrug').prop("disabled", true);
                    $('#extraTimepris').prop("disabled", true);
                    $('#extraFortjenesteHovedrengoring2').prop("disabled", true);
                    $('#extraCalculatedHovedrengoring2').prop("disabled", true);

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

$('.extraCalculatedHovedrengoring1').blur(function(){
                // alert('AAAAAAAAAAAAAA');
                var counter_error = 0;
                $('#status_hovedrengoring').html('Der er ikke valgt opgave for hovedrengøring');
                if(parseInt($('#extraAntalKvadratmeter').val().replace(",", ".")) >= 0 && $('#extraAntalKvadratmeter').val() != undefined && $('#extraAntalKvadratmeter').val() != NaN && $('#extraAntalKvadratmeter').val() != '')
                {
                    var extraAntalKvadratmeter = parseFloat($('#extraAntalKvadratmeter').val().replace(",", "."));
                    var extraAntalKvadratmeter_val = parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")).toFixed(2).replace(".", ",");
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
</script>

<script type="text/javascript">
function runHovedrengoring(block)
{
    // console.log('Block ==== '+block);
    if(block == 1)
    {
        if($('#extraAntalKvadratmeter').val() != '')
        {
            var extraAntalKvadratmeter = parseFloat($('#extraAntalKvadratmeter').val().replace(",", "."));
            var extraAntalKvadratmeter_val = parseFloat($('#extraAntalKvadratmeter').val().replace(",", ".")).toFixed(2).replace(".", ",");
            if(extraAntalKvadratmeter > 0 ){ $('#status_hovedrengoring').html('Antal kvadratmeter: '+extraAntalKvadratmeter_val+' m<sup>2</sup>'); }
        }
        else
        {
            var extraAntalKvadratmeter = 0;
        }
        if($('#extraKvadratmeterPris').val() != '')
        {
            var extraKvadratmeterPris = parseFloat($('#extraKvadratmeterPris').val().replace(",", "."));
            var extraKvadratmeterPris_val = parseFloat($('#extraKvadratmeterPris').val().replace(",", ".")).toFixed(2).replace(".", ",");
            if(extraKvadratmeterPris > 0){ $('#status_hovedrengoring').append('<br>kvadratmeter pris: '+extraKvadratmeterPris_val+' kr.'); }
        }
        else
        {
            var extraKvadratmeterPris = 0;
        }
        if($('#extraFortjenesteHovedrengoring1').val() != '')
        {
            var extraFortjenesteHovedrengoring1 = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", "."));
            var extraFortjenesteHovedrengoring1_val = parseFloat($('#extraFortjenesteHovedrengoring1').val().replace(",", ".")).toFixed(2).replace(".", ",");
            if(extraFortjenesteHovedrengoring1 > 0){ $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring1_val+'%'); }
        }
        else
        {
            var extraFortjenesteHovedrengoring1 = 0;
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
                extraHoved_localPrice =  $('#extraHoved').val();
                extraHoved_localPrice2 = parseFloat(extraHoved_localPrice.replace(",", "."));
                // console.log('AAAA ===== '+extraHoved_localPrice2+' ================= '+localPrice);
                if(extraHoved_localPrice2 != localPrice)
                {
                    localPrice = extraHoved_localPrice2;
                    $("#extraCalculatedHovedrengoring1").val(localPrice.toFixed(2).replace(".", ","));
                }

                $("#extraCalculatedHovedrengoring1").attr('data-calculatedprice',localPrice);
                // $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                if(parseFloat(localPrice.toFixed(2)) > 0)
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
    }
    else if(block == 2)
    {
        if($('#extraTidsforbrug').val() != '')
        {
            var extraTidsforbrug = parseFloat($('#extraTidsforbrug').val().replace(",", "."));
            var extraTidsforbrug_val = parseFloat($('#extraTidsforbrug').val().replace(",", ".")).toFixed(2).replace(".", ",");
            $('#status_hovedrengoring').html('Tidsforbrug: '+extraTidsforbrug_val+' timer');
        }
        else
        {
            var extraTidsforbrug = 0;
        }
        if($('#extraTimepris').val() != '')
        {
            var extraTimepris = parseFloat($('#extraTimepris').val().replace(",", "."));
            var extraTimepris_val = parseFloat($('#extraTimepris').val().replace(",", ".")).toFixed(2).replace(".", ",");
            $('#status_hovedrengoring').append('<br>Timepris: '+extraTimepris_val+' kr.');
        }
        else
        {
            var extraTimepris = 0;
        }
        if($('#extraFortjenesteHovedrengoring2').val() != '')
        {
            var extraFortjenesteHovedrengoring2 = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", "."));
            var extraFortjenesteHovedrengoring2_val = parseFloat($('#extraFortjenesteHovedrengoring2').val().replace(",", ".")).toFixed(2).replace(".", ",");
            $('#status_hovedrengoring').append('<br>Fortjeneste: '+extraFortjenesteHovedrengoring2_val+'%');
        }
        else
        {
            var extraFortjenesteHovedrengoring2 = 0;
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
                extraHoved_localPrice =  $('#extraHoved').val();
                extraHoved_localPrice2 = parseFloat(extraHoved_localPrice.replace(",", "."));
                // console.log('AAAA ===== '+extraHoved_localPrice2+' ================= '+localPrice);
                if(extraHoved_localPrice2 != localPrice)
                {
                    localPrice = extraHoved_localPrice2;
                    $("#extraCalculatedHovedrengoring2").val(localPrice.toFixed(2).replace(".", ","));
                }
                $("#extraCalculatedHovedrengoring2").attr('data-calculatedprice',localPrice);
                // $('#extraHoved').val(parseFloat(localPrice).toFixed(2).replace(".", ","));
                if(parseFloat(localPrice.toFixed(2)) > 0)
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
    }
}
</script>

@if(isset($tilbud->hovedrengoring_type) && ($tilbud->hovedrengoring_type == 2))
    <script type="text/javascript">     
        $(document).ready(function() 
        {

            $("#block1").prop("checked", false);
            $('#extraTidsforbrug').prop("disabled", false);
            $('#extraTimepris').prop("disabled", false);
            $('#extraFortjenesteHovedrengoring2').prop("disabled", false);
            $('#extraCalculatedHovedrengoring2').prop("disabled", false);

            $("#block2").prop("checked", true);
            $('#extraAntalKvadratmeter').prop("disabled", true);
            $('#extraKvadratmeterPris').prop("disabled", true);
            $('#extraFortjenesteHovedrengoring1').prop("disabled", true);
            $('#extraCalculatedHovedrengoring1').prop("disabled", true);

            $('#extraTidsforbrug').val('{{$tilbud->extraAntalKvadratmeter1}}');
            $('#extraTimepris').val('{{$tilbud->extraKvadratmeterPris1}}');
            $('#extraFortjenesteHovedrengoring2').val('{{$tilbud->extraFortjenesteHovedrengoring1}}');
            $('#extraHoved').val('{{$tilbud->extraHoved}}');
            runHovedrengoring(2);   
        });
        
    </script>
@else 
    <script type="text/javascript">  
        $(document).ready(function() 
        {
            $("#block1").prop("checked", true);
            $('#extraTidsforbrug').prop("disabled", true);
            $('#extraTimepris').prop("disabled", true);
            $('#extraFortjenesteHovedrengoring2').prop("disabled", true);
            $('#extraCalculatedHovedrengoring2').prop("disabled", true);
            
            $("#block2").prop("checked", false);
            $('#extraAntalKvadratmeter').prop("disabled", false);
            $('#extraKvadratmeterPris').prop("disabled", false);
            $('#extraFortjenesteHovedrengoring1').prop("disabled", false);
            $('#extraCalculatedHovedrengoring1').prop("disabled", false);
            
            $('#extraAntalKvadratmeter').val('{{$tilbud->extraAntalKvadratmeter1}}');
            $('#extraKvadratmeterPris').val('{{$tilbud->extraKvadratmeterPris1}}');
            $('#extraFortjenesteHovedrengoring1').val('{{$tilbud->extraFortjenesteHovedrengoring1}}');
            $('#extraHoved').val('{{$tilbud->extraHoved}}');
            runHovedrengoring(1);
        });
    </script>
@endif

@endif

<script>
$(document).ready(function(){
		$('#show_default').show();
		$('#show_hide').hide();
		$('#hide_show').hide();
        $('#rengo_container').hide();
        $('#landsdaekkende_aftaler_container').hide();
        $('#simpel_container').hide();
        $('#udvidet_container').hide();
        setTimeout(
  function() 
  {
    update_sum();
    //do something special
  }, 1500);
        // update_sum();
    });
$(document).ready(function(){
    $( "#sortable1, #sortable2,#sortable4" ).disableSelection();
    $( "#lokalerSort" ).sortable({
            connectWith: "ul",
            update: function(event, ui) {
            update_lokalerlist();
        }
        });

    $( "ul.droptrue_cus" ).sortable({
            connectWith: "ul",
            update: function(event, ui) {
                update_documentlist();
                // console.log('update_documentlist ==== 1111111');
            }
    });
    $( "ul.droptrue_cus1" ).sortable({
            connectWith: "ul",
            update: function(event, ui) {
                update_documentlist();
                // console.log('update_documentlist ==== 222222');
            }
    });
    $( "ul.droptrue_cus_smp_new" ).sortable({
        connectWith: "ul",
        update: function(event, ui) {
            update_documentlist();
            // console.log('update_documentlist ==== 333333');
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
    $( "ul.droptrue_cus_vindue" ).sortable({
        connectWith: "ul",
        update: function(event, ui)
        {
            // setTimeout(function(){
                update_documentlist();
            // },100);
            // $("#udvidet_container").val($('ul.droptrue_cus_vindue').sortable('toArray').toString());
        }
    });
    
    $( "ul.droptrue" ).sortable({
        connectWith: "ul",
        update: function(event, ui) {
        update_documentlist();
        // console.log('update_documentlist ==== 444444');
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
if(isset($fetchCompany->setting_offers))
    $setting = json_decode($fetchCompany->setting_offers);
else
    $setting = [];
foreach(@$lokaletyper as $l)
{
	$set = json_decode(@$l->regler_json);
	echo  '//'.@$set->areal;
	echo  '//'.@$set->keynumber_0;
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

loadPrices();

$(document).on('change', '.changecalculatedVindue', function() {
	changecalculatedVindue();
  
});

$(document).on('change', '.changecalculatedGulv', function() {
	//changecalculatedGulv();
    changecalculatedGulv22();
  
});

$(document).on('change', '.changecalculated', function() {
	update_sum();
    // calculateMateriale();
    // calculateMateriale2();
    calculateIndexregulering();
});

$(document).on('change', '#hverdageBase', function() 
{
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
            
            // console.log(rr+'::'+selected_day+'::'+dataLocalid+'::'+localVal+'::'+myArray[0]+'::'+replaceVal+'::'+koderArray[replaceVal]);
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
            console.log(rr+'::'+selected_day+'::'+dataLocalid+'::'+localVal+'::'+myArray[0]+'::'+replaceVal+'::'+koderArray[replaceVal]);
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
        
	// make_dd(1);
	// update_allLines('Third');
    update_allLines_default('Third');
});
//Luqman code 
// $(document).on('change', '#hverdageBase', function() {
//     // Show loader immediately
//     $('#loader1').show();

//     // Let browser repaint before blocking operations
//     setTimeout(function () {
//         var rr = 0;
//         var dataLocalid = '';
//         var base = "xxx";
//         var localVal = 0;
//         var localElement = 0;
//         var selected_day = '';
//         let koderArray = [];

//         if (parseInt($("#hverdageBase").val()) % 1 == 0) {
//             base = parseInt($("#hverdageBase").val());
//         } else if ($("#hverdageBase").val() == "I") {
//             base = parseInt(49);
//         }

//         selected_day = $('#hverdageBase :selected').attr('hverdagebaseval');

//         @foreach(@$koder as $index_koder=>$k)
//             koderArray["<?=$k ?>"] = "<?=$index_koder ?>";
//         @endforeach

//         $(".hverdag").each(function () {
//             dataLocalid = '';
//             localVal = '';
//             let myArray = [];
//             var replaceVal = '';
//             var replaceSelectID = '';

//             dataLocalid = $(this).attr('data-localid');
//             localElement = $(this);
//             rr++;

//             localVal = $('.hverdag_' + dataLocalid + ' :selected').text().trim();

//             if (dataLocalid == 'lokaltid') {
//                 replaceVal = selected_day + '11';
//             } else {
//                 myArray = localVal.split("");
//                 replaceVal = localVal.replace(myArray[0], selected_day);
//                 replaceVal = replaceVal.replace(myArray[0], selected_day);
//                 replaceVal = replaceVal.replace(myArray[0], selected_day);

//                 if (!koderArray[replaceVal]) {
//                     replaceVal = selected_day + '11';
//                 }
//             }

//             console.log(rr + '::' + selected_day + '::' + dataLocalid + '::' + localVal + '::' + myArray[0] + '::' + replaceVal + '::' + koderArray[replaceVal]);

//             $(this).find('option').remove();

//             $("#hiddenList > option").each(function () {
//                 if ($(this).val() == "xxx") {
//                     localElement.append($("<option></option>").attr("value", $(this).val()).text($(this).text()));
//                 } else if (($(this).val() <= base && parseInt($(this).val()) % 1 == 0) && base != "xxx") {
//                     localElement.append($("<option></option>").attr("value", $(this).val()).text($(this).text()));
//                 } else if (($(this).val() >= 112 && $(this).val() <= 175 && parseInt($(this).val()) % 1 == 0) && base != "xxx") {
//                     localElement.append($("<option></option>").attr("value", $(this).val()).text($(this).text()));
//                 }
//             });

//             localElement.val(koderArray[replaceVal]);

//             var hiddenSmallSvgfield = '';
//             var lokaleid = $('#row_' + dataLocalid).attr('data-id');

//             $('#hiddenSmallSvgfield_' + dataLocalid).val('');
//             $('#tilbud_msg2_' + dataLocalid).html('');

//             @if($fetchCompany->member_ship == 'pro')
//                 selectedUgeORDage(dataLocalid, 1, 2);
//             @endif

//             if (dataLocalid != 'lokaltid') {
//                 modifiedProgramCode(lokaleid, koderArray[replaceVal], hiddenSmallSvgfield, dataLocalid);
//             }
//         });

//         // update lines
//         update_allLines_default('Third');

//         // Hide loader after processing is done
//         $('#loader1').hide();

//     }, 50); // Give browser time to render the loader
// });



    
function update_allLines_default(txt='')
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


$(document).on('change', '#calculatedprice', function() {
	update_livechangePrice(); 
    calculateIndexregulering();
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
    // console.log('66666 ==== 66666');
    <?php
    if(isset($getSkabelon->template) && ($getSkabelon->template  == "premium"))
    {
    ?>
      $('#old_template_selected').val('premium');
    <?php
    }
    else
    if(isset($getSkabelon->template) && ($getSkabelon->template  == "basis"))
    {
    ?>
        $('#old_template_selected').val('basis');    
    <?php
    }
    else
    {
    ?>
        if($("select[name=skabelon]").val() == "premium")
        {
    
            $('#old_template_selected').val('{{@$getSkabelon->id}}');
        }
        else
        {
            $('#old_template_selected').val($('select[name=skabelon]').val());
        }
    <?php
    }
    ?>
    $('#new_template_selected').val($('select[name=skabelon]').val());
    update_medarbejderomkostning();
    

    $('#ret_tilbud').dumbFormState({
			persistPasswords : false, // default is false, recommended to NOT do this
			persistLocal : false, // default is false, persists in sessionStorage or to localStorage
			skipSelector : null, // takes jQuery selector of items you DO NOT want to persist
			autoPersist : true, // true by default, false will only persist on form submit
    });
    @php
    foreach(@$lokalerTotal as $l)
    {
    @endphp
        $(".hverdag_{{ @$l->id }}").val('{{ isset($l->hverdag)?$l->hverdag:'' }}');
    @php
    }
    @endphp
    make_dd(2);
    // update_allLines('First');
    changecalculatedVindue();
    changecalculatedGulv();
    // runHovedrengoring();
    $('.datepicker').datepicker({
			format: 'dd-mm-yyyy',
			weekStart: 1,
	});

	var obj, i, j, hverdag, lokaletype, kvm, procent, floorcode, floortype, bemaerkning, id, hg, ids;
	var opret_key = "";
	var loltest = 0;
	for (var key in db) 
	{
		if (key.indexOf('/ret/{{ substr( @$_SERVER['REQUEST_URI'], strrpos( @$_SERVER['REQUEST_URI'], '/' )+1 ) }}') >= 0) 
		{
			var opret_key = key;
		}
	}

	//console.dir(opret_key);
	if (opret_key.indexOf('/ret/{{ substr( @$_SERVER['REQUEST_URI'], strrpos( @$_SERVER['REQUEST_URI'], '/' )+1 ) }}') >= 0) 
	{
		var dbkey = $.parseJSON(db[opret_key]);
		for(i = 0; i < dbkey.length; i++) 
		{
			obj = dbkey[i];
			//console.log(obj);
			if (obj.selector.indexOf("lokalebetegnelse[") > 0 && obj.selector.indexOf("lokalebetegnelse[lokaltid]") < 0) 
			{
				lokalebetegnelse = obj.val;
			};
			if (obj.selector.indexOf("lokalebetegnelse_trans[") > 0 && obj.selector.indexOf("lokalebetegnelse_trans[lokaltid]") < 0) 
			{
				lokalebetegnelse = obj.val;
			};

			if (obj.selector.indexOf("hverdag[") > 0 && obj.selector.indexOf("hverdag[lokaltid]") < 0) 
			{
				hverdag = obj.val;
			};

			if (obj.selector.indexOf("lokaletype[") > 0 && obj.selector.indexOf("lokaletype[lokaltid]") < 0) 
			{
				lokaletype = obj.val;
			};

			if (obj.selector.indexOf("kvm[") > 0 && obj.selector.indexOf("kvm[lokaltid]") < 0) 
			{
				kvm = obj.val;
			};

			if (obj.selector.indexOf("procent[") > 0 && obj.selector.indexOf("procent[lokaltid]") < 0) 
			{
				procent = obj.val;
			};

			if (obj.selector.indexOf("floortype[") > 0 && obj.selector.indexOf("floortype[lokaltid]") < 0) 
			{
				floortype = obj.val;
			};

			if (obj.selector.indexOf("floorcode[") > 0 && obj.selector.indexOf("floorcode[lokaltid]") < 0) 
			{
				floorcode = obj.val;
			};

			if (obj.selector.indexOf("bemaerkning[") > 0 && obj.selector.indexOf("bemaerkning[lokaltid]") < 0) 
			{
				bemaerkning = obj.val;
			};
			if (obj.selector.indexOf("bemaerkning_trans[") > 0 && obj.selector.indexOf("bemaerkning_trans[lokaltid]") < 0) 
			{
				bemaerkning_trans = obj.val;
			};
			var lokalebetegnelse_trans = '';
			var bemaerkning_trans = '';
			if(typeof lokalebetegnelse !== "undefined" && typeof hverdag !== "undefined" && typeof lokaletype !== "undefined" && typeof kvm !== "undefined" && typeof procent !== "undefined" && typeof floortype !== "undefined" && typeof floorcode !== "undefined" && typeof bemaerkning !== "undefined") 
			{
				add_new_line(lokalebetegnelse,lokalebetegnelse_trans, lokaletype, kvm, hverdag, procent, floortype, floorcode, bemaerkning,bemaerkning_trans);
				lokalebetegnelse, hverdag, lokaletype, kvm, procent, floortype, floorcode, bemaerkning = undefined;
			}
		}
	} 
	else 
	{
		//dublicateLine('lokaltid');
		$loop = 0;
		@php
        foreach(@$lokalerTotal as $l)
        {	
			if (@$l->id !== "lokaltid") 
			{
				if(!isset($l->floortype))
                    $l->floortype = 'XXX';
				if(!isset($l->floorcode))
                    $l->floorcode = '001';
            @endphp
           
				$loop = $loop + 1;
				var sideskift_val = '';
				sideskift_val = '{{ isset($l->sideskift_val)?$l->sideskift_val:"" }}';
				
				if(sideskift_val == '1')
				{
                    @php
                    if(empty($l->lokaletype) )
                    {
                        $l->lokaletype = 0;
                    }
                    if(@$fetchCompany->member_ship == 'pro')
                    {
                        if(isset($defaultLokaleTypes[@$l->lokaletype]) && @$defaultLokaleTypes[@$l->lokaletype] != '')
                        {
                            $get_lokaletype = @$getlokaletyper[@$l->lokaletype].'('.@$defaultLokaleTypes[@$l->lokaletype].'%)';
                        }
                        else
                        {
                            $get_lokaletype = @$getlokaletyper[@$l->lokaletype].'(100%)';
                        }
                    }
                    else
                    {
                        $get_lokaletype = @$getlokaletyper[@$l->lokaletype];
                    }
                    @endphp
					$loop = 0;
				}
				else
				{
                    @php
                    if(empty($l->lokaletype) ) 
                    {
                        $l->lokaletype = 0;
                    }
                    if(@$fetchCompany->member_ship == 'pro')
                    {
                        if(isset($defaultLokaleTypes[@$l->lokaletype]) && @$defaultLokaleTypes[@$l->lokaletype] != '')
                        {
                            $get_lokaletype = @$getlokaletyper[@$l->lokaletype].'('.@$defaultLokaleTypes[@$l->lokaletype].'%)';
                        }
                        else
                        {
                            $get_lokaletype = @$getlokaletyper[@$l->lokaletype].'(100%)';
                        }
                    }
                    else
                    {
                        $get_lokaletype = @$getlokaletyper[@$l->lokaletype];
                    }
                    @endphp
				}
				
			@php
            }
        }
			@endphp
	
	};
	// $('#ret_tilbud').submit(function(e) {
	// 		$('#ret_tilbud').dumbFormState('remove');
	// 		remove_all = window.setTimeout(function() { $('#ret_tilbud').dumbFormState('remove'); }, 250);
	// 	});
    $('#ret_tilbud').submit(function(e) { 
        // Disable the submit button
        $(this).find(':submit').prop('disabled', true);
        
        // Remove form state
        $('#ret_tilbud').dumbFormState('remove');
        
        // Additional timeout to remove form state
        remove_all = window.setTimeout(function() { 
            $('#ret_tilbud').dumbFormState('remove'); 
        }, 250);
    });
	update_allLines('Second');
});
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
	$("#lokalerSort").sortable({		
			stop: function stopCallback(event, ui) {
					updateFloorType();
                   
                    // alert('Imran');
                    update_allindex();
					}
		});
        
  });
// $(document).ready(function() {
//     // Run DragSelect on page load
//     var dataT = $('#skabelon_id').val();
//     if(dataT) {
//         DragSelect(dataT);
//     }

   
// });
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
                // var v = this;
                if(txt != '' && txt != NaN && txt != undefined)
                {
                    txt = txt.replace("&", "og");
                    txt = txt.replace("#", "nr.");
                }
                if(txt.length > 0)
                {
                    $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                    $(this).next('input').html('');
                    $(this).next('.bemaerkning_trans').val();
                    // old code
                    setTimeout(function(){
                      
                        setTimeout(function() {
                                $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                        if(result.length <= 0)
                                        {

                                        }
                                        else
                                        {
                                            $('[name="bemaerkning_eng[' + bem_id_unique + ']"]').html(result);
                                            $('[name="bemaerkning_trans[' + bem_id_unique + ']"]').val(result);
                                            modifiedTilbudLokler(bem_id_unique, 0, '', 0, 1);
                                        }
                                }});
                                

                        }, 3500);
                            
                    }, 900);
                }
            }
            else
            {
                $('[name="bemaerkning_eng[' + bem_id_unique + ']"]').html('');
                $('[name="bemaerkning_trans[' + bem_id_unique + ']"]').val('');
            }
                
        });
		
		$("body").on("blur", ".lokalebetegnelse", function(){    
            var lokalebetegnelse_val = $(this).val();
            var lokalebet_id = $(this).attr('name');
            var lokalebet_id_arr = lokalebet_id.split("[");
            var lokalebet_id_unique = lokalebet_id_arr[1];
            lokalebet_id_unique = lokalebet_id_unique.substring(0, lokalebet_id_unique.length - 1);
            var txt = lokalebetegnelse_val;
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
                    // var v = this;
                    $(this).next('label').html('<img src="{{ secure_url('/_assets/img/loading.gif') }}">');
                    $(this).next('input').html('');
                    $(this).next('.lokalebetegnelse_trans').val();
                    // old code
                    setTimeout(function(){
                        
                        setTimeout(function() {

                            $.ajax({url: "{{ secure_url('/translator/en') }}/txt?txt="+txt, success: function(result){
                                        if(result.length <= 0)
                                        {

                                        }
                                        else
                                        {
                                            $('#lokalebetegnelse_eng_hidden_'+lokalebet_id_unique).html(result);
                                            $('#lokalebetegnelse_eng_'+lokalebet_id_unique).html(result);
                                            $('[name="lokalebetegnelse_trans[' + lokalebet_id_unique + ']"]').val(result);
                                            modifiedTilbudLokler(lokalebet_id_unique, 0, '', 0, 1);
                                        }
                                }});
            
                           
                        }, 3500);
                            
                    }, 900);
                }
            }
            else
            {
                $('[name="lokalebetegnelse_eng[' + lokalebet_id_unique + ']"]').html('');
                $('[name="lokalebetegnelse_trans[' + lokalebet_id_unique + ']"]').val('');
            }

               



            });
});


$(function() {
// $(".smallCheckBox").click(function () {
$("body").on("click", ".smallCheckBox", function(){ 
        $('#chMsg').html("");
        $('#btnCBSubmit').prop('disabled', false);
        $('#modalCheckBoxDays').modal({backdrop: 'static', keyboard: false});
});

	$("body").on("dblclick", ".bemaerkning_eng", function(){    
        var bemaerkning_eng = $(this).html();
        var bemaerkning_id = $(this).attr('id');
        //var text = $('.text-info').text();
        if( $(this).children().length > 0 ) 
		{
            // it means already input is opened, so do not open input field again
        } 
		else 
		{
            var input = $('<input class="bemaerkning_eng_new input-sm form-control col-md-12" type="text" value="' + bemaerkning_eng + '" />');
            $(this).text('').append(input);
			//var bemaerkning_eng_new = $(this).closest("div").find(".bemaerkning_eng_new").val();
            var v = this;
            input.blur(function() {
				var text = $(this).closest("div").find(".bemaerkning_eng_new").val();
                $(this).closest("div").find(".bemaerkning_eng_new").parent().text(text);
				$(v).closest("div").find("input[type='hidden'].bemaerkning_trans").val(text);
                $(this).closest("div").find(".bemaerkning_eng_new").remove();
                const myArray = bemaerkning_id.split("_");
                // console.log('blur .bemaerkning_id_eng ==== '+myArray['2']);
                // console.log('modifiedTilbudLokler ==== 12 12 12 12 12 12 12 12 12');
                modifiedTilbudLokler(myArray['2'],0,'',0,1);
            });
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
            var input = $('<input class="lokalebetegnelse_eng_new input-sm form-control col-md-12" type="text" value="' + bemaerkning_eng + '" />');
            $(this).text('').append(input);
			//var bemaerkning_eng_new = $(this).closest("div").find(".bemaerkning_eng_new").val();
            var v = this;
            input.blur(function() {
				var text = $(this).closest("div").find(".lokalebetegnelse_eng_new").val();
                $(this).closest("div").find(".lokalebetegnelse_eng_new").parent().text(text);
				$(v).closest("div").find("input[type='hidden']").val(text);
                $(this).closest("div").find(".lokalebetegnelse_eng_new").remove();
                const myArray = lokalebetegnelse_id.split("_");
                // console.log('blur .lokalebetegnelse_eng ==== '+myArray['2']);
                // console.log('modifiedTilbudLokler ==== 13 13 13 13 13 13 13 13 13');
                modifiedTilbudLokler(myArray['2'],0,'',0,1);
            });
        }
    });

  
	$('#ret_tilbud').dumbFormState('remove');
    remove_all = window.setTimeout(function() { $('#ret_tilbud').dumbFormState('remove'); }, 550);
    
});
$(document).ready(function() {
    var i = 0;
    
    var udgifterKr = $('#udgifterKr').val();
    let udgifterKr_num = 0;

    $("input[name='indexreguleringPercentage[]']").map(function(){
        if(i > 0)
        {
            let prev_i = i-1;
            udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
            udgifterKr_num = parseFloat(udgifterKr.replace(",", "."));   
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

            total = $('#indexreguleringTotal_'+i).val();
            total = parseFloat(total.replace(",", "."));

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

            str_samlede_udgifter = str_samlede_udgifter + samlede_udgifter_total + ' kr. ('+samlede_udgifter_total_percentage+') % <input class="form-control" type="hidden" id="txt_samlede_udgifter_'+i+'" value="'+samlede_udgifter+'">'; 
            $('#samlede_udgifter_'+i).html(str_samlede_udgifter);
        }
        i++;
    });                               
});
function calculateIndexregulering(){
    var i = 0;
    let calculatedprice = 0;
    
    var udgifterKr = $('#udgifterKr').val();
    let udgifterKr_num = 0;

 
        calculatedprice = parseFloat($('#calculatedprice').attr('data-calculatedprice'));
    

    $("input[name='indexreguleringPercentage[]']").map(function(){
        if(i > 0)
        {
            let prev_i = i-1;
            udgifterKr = $('#txt_samlede_udgifter_'+prev_i).val();
            udgifterKr_num = 0;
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
<script src="{{ secure_url('/js/offerJSFunctions.js') }}"></script>
@endsection
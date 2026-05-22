@extends('layouts.oldtemplate')
@section('content')
@php
$get = DB::table('skabeloner')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->orderby('id','DESC')->first(array('indhold','titel','custom_template', 'type'));
$user = Auth::user()->get();
    
// $breakdown = json_decode($get->indhold);
$search[] = '../../../../../';
$replace[] =  'http://app.clebiz.dk/';

$search[] = '..\/..\/..\/..\/..\/';
$replace[] =  'http:\/\/app.clebiz.dk\/';

$search[] = 'app.test.clebiz.dk';
$replace[] =  'app.clebiz.dk';

$search[] = "http:\/\/test.clebiz.dk\/app\/public\/pdf_images\/";
$replace[] = "http:\/\/app.clebiz.dk\/pdf_images\/";

$search[] = "http://test.clebiz.dk/app/public/pdf_images/";
$replace[] = "http://app.clebiz.dk/pdf_images/";

$search[] = "http://app.test.clebiz.dk/virksomhedLogo/";
$replace[] = "http://app.clebiz.dk/virksomhedLogo/";

$search[] = "http:\/\/app.test.clebiz.dk\/virksomhedLogo\/";
$replace[] = "http:\/\/app.clebiz.dk\/virksomhedLogo\/";
$breakdown = str_replace(@$search,@$replace,@$get->indhold);
if(isset($breakdown))
{
    $breakdown=json_decode($breakdown);
}
else {
    
}


$premium_template=false;

if($get->custom_template == '1'){

  if($get->type == 1)
    $premium_template = 1;
  else if($get->type == 2)
    $premium_template = 2;
}
if($get->custom_template == '3'){

  if($get->type == 3)
    $premium_template = 1;
  
}
if($get->custom_template == '4'){

  if($get->type == 4)
    $premium_template = 1;
  
}
if($get->custom_template == '5'){

  if($get->type == 5)
    $premium_template = 1;
  
}
if($get->custom_template == '6'){

  if($get->type == 6)
    $premium_template = 1;
  
}
if($get->custom_template == '7'){

  if($get->type == 7)
    $premium_template = 1;
  
}
if($get->custom_template == '8'){

  if($get->type == 8)
    $premium_template = 1;
  
}
if($get->custom_template == '9'){

  if($get->type == 9)
    $premium_template = 1;
  
}
if($get->custom_template == '10'){

  if($get->type == 10)
    $premium_template = 1;
  
}
@endphp
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/dokumenter') }}"> Se dokumenter</a></li>
        <li><a href="{{ secure_url('/dokumenter/upload') }}"> Upload dokument</a></li>
        <li><a href="{{ secure_url('/dokumenter/skabelon') }}"> Opret skabelon</a></li>
        <li class='current'><a href="{{ secure_url('/dokumenter/ret/'.$id) }}"> Ret skabelon</a></li> 
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret skabelon</h2>
@include('layouts.oldtemplate.alert')
<input type="hidden" id='custom_template' value="{{$premium_template}}" >
<div class="row ">
    <div class="col-md-12  ">
        <div class="widget"  style="width: 872px !important">
            <!-- /dokumenter/skabelon -->
        <form method="post"  class="widget-content" action="{{ secure_url('dokumenter/skabelon/ret/'.$id) }}" id="priForm">
            @csrf
            <div class="form-group">
                <label class="col-md-4 control-label">Navngiv skabelonen</label>
                <div class="col-md-8">
                    <input type="text" name="navn" class="form-control" value="{{ $get->titel }}">
                </div>
            </div>
            <div class="form-group">
                <br><br>
                <div id="skabelon">
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-info" data-toggle="forside">Forside</button>
                    </div>
                <?php 
                $hideTypes = ['7', '8', '9','10'];
                if($get->type != '3' && $get->type != '4' && $get->type != '5' && $get->type != '6') 
                { 
                    if (!in_array($get->type, $hideTypes)) { 
                    ?>
                        <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                            <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="intro">     
                            <?php echo ($premium_template == 1 || $premium_template == 2 ) ? "Index" : "Introduktionsbrev"; ?>
                            </button>
                        </div>
                        <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                            <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="tilbud">
                            <?php echo ($premium_template == 1  || $premium_template == 2 ) ? "Intro" : "Tilbudsspecifikation"; ?>
                            </button>
                        </div>
                    <?php 
                    } 
                }
                else
                {
                  ?>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="index">     
                        <?php echo "Index" ?>
                        </button>
                    </div>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="intro">
                        <?php echo "Intro" ?>
                        </button>
                    </div>
                
                <?php 
                }
                if($get->type == '10')
                { 
                  ?>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="index">     
                        <?php echo "Index" ?>
                        </button>
                    </div>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="intro">
                        <?php echo "Intro" ?>
                        </button>
                    </div>
                
                <?php 
                }
                if($get->type == '3' || $get->type == '4' || $get->type == '5' || $get->type == '6'|| $get->type == '10' ) 
                { 
                ?>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="profil">     
                        <?php 
                        if($get->type == '3')
                            echo "Profilbrochure";
                        elseif($get->type == '4')
                            echo "Profil";
                        elseif($get->type == '5')
                            echo "Profil";
                        elseif($get->type == '6')
                            echo "Profil";
                        elseif($get->type == '10')
                            echo "Profil"; ?>
                            
                        </button>
                    </div>
                <?php 
                }
                if($get->type == '4' || $get->type == '5' || $get->type == '6' ) 
                { 
                ?>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="rengoring">Kundecenter</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="service">Økonomi</button>
                </div>
                <?php
                }
                else
                {
                ?>
                @if( $get->type != '7' && $get->type != '8'  && $get->type != '9' && $get->type != '10')
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="service">
                    <?php echo ($premium_template == 1  || $premium_template == 2) ? "Økonomi" : "Servicebeskrivelse"; ?>
                    </button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="rengoring">
                    <?php echo ($premium_template == 1 ) ? "Resumé" : "Rengøringsinstruktion"; ?>
                    </button>
                </div>
                @endif
                @if($get->type =='10')
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="hotline2">Økonomi</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="rengoring">Kundecenter</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="servicecenter">Servicecenter</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="hotline">Hotline</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="nservice">Serviceplan</button>
                </div>
                <!-- <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="serviceplan_haveservice">Serviceplan, Haveservice</button>
                </div> -->
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="hotline3">Serviceplan, Haveservice</button>
                </div>
                
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="serviceplanejendomsservice">Serviceplan, Ejendomsservice</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="serviceplanvintertjeneste">Serviceplan, Vintertjeneste</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="serviceaftalefacility">Service Aftale</button>
                </div>
                   
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_kvil">Kvalitet</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="miljo">Miljø</button>
                </div>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="Personale">Personale</button>
                </div>
                <!-- <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="Salgsblad_linnedservice">Salgsblad - Linnedservice</button>
                </div> -->
                <!-- <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="Salgsblad_matteservice">Salgsblad - Måtteservice</button>
                </div> -->
                @endif
                <?php 
                }
                if (($premium_template == 1  || $premium_template == 2) &&  ($get->type != '4' && $get->type != '5' && $get->type != '6'&& $get->type != '7'&& $get->type != '8'&& $get->type != '9' && $get->type != '10')) 
                { 
                ?>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="nservice">Service</button></div>
                    <?php 
                    if($get->type != '3') 
                    { 
                    ?>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="bleg">Bilag</button>
                    </div>
                    <?php 
                    } 
                    ?>
                <?php 
                }
                elseif(($premium_template == 1  || $premium_template == 2) &&  ($get->type == '4' || $get->type == '5' || $get->type == '6')){
                ?>
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="nservice">Serviceplan</button></div>
                <?php
                }
                else
                { 
                    if (!in_array($get->type, $hideTypes)) {
                    ?>
                    
                        <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                            <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="aftale">Serviceaftale</button>
                        </div>
                        <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                            <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button>
                        </div>
                    <?php 
                    }
                } 
                ?>
                
                @if($premium_template == 1  || $premium_template == 2)
                @if (!in_array($get->type, $hideTypes)) 
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_service">Service aftale</button>
                    </div>
                    @if($get->type != '5')
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_kvil">Kvalitet</button>
                    </div>
                    @endif
                @endif
                @endif         
                <?php 
                if($premium_template==1  || $premium_template == 2)
                { 
                ?>
                @if (!in_array($get->type, $hideTypes)) 
                    @if($get->type != '5')
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="miljo">Miljø</button>
                    </div>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="Personale">Personale</button>
                    </div>
                    @endif
                @endif
                <?php 
                }
                else
                { 
                ?>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button>
                    </div>
                    <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                        <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv</button>
                    </div>
                <?php 
                }
                ?>
                <?php 
                if($get->type != '3' && $get->type != '4' && $get->type != '5' && $get->type != '6' && $get->type != '10' ) 
                { 
                ?>
                @if (!in_array($get->type, $hideTypes))
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="ydelser">Ydelser</button>
                </div>
                @endif
                @if($get->type == '7')
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button>
                </div>
                @elseif($get->type != '3' && $get->type != '4' && $get->type != '5' && $get->type != '6' && $get->type != '7' && $get->type != '8'&& $get->type != '9'  && $get->type != '10')
                 <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button>
                </div>
                @endif
                @if($get->type == '9')
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv </button>
                </div>
                @elseif($get->type != '3' && $get->type != '4' && $get->type != '5' && $get->type != '6' && $get->type != '7' && $get->type != '8'&& $get->type != '9' && $get->type != '10' )
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv - <?php echo $get->type; ?></button>
                </div>
                @endif
                @if($get->type == '8')

                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button>
                </div>
                @elseif($get->type != '3' && $get->type != '4' && $get->type != '5' && $get->type != '6' && $get->type != '7' && $get->type != '8'&& $get->type != '9'  && $get->type != '10')
                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button>
                </div>
                @endif
                <div class="tab-content">
                    <div id="header">
                        <textarea name="contentHeader" style="width:100%;height: 200px" class="contentHeader">
                        {{ $breakdown->contentHeader }}
                        </textarea>
                    </div>              
                </div>
                <div class="tab-content">
                    <div class="tab-pane  active" id="forside">
                        <textarea name="contentForside" style="width:100%;height: 850px" class="contentForside">
                        {{ $breakdown->contentForside }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="intro">
                        <textarea name="contentIntro" style="width:100%;height: 510px;" class="contentIntro">
                        {{ $breakdown->contentIntro }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="index">   
                        <textarea style="width:100%;height: 500px;" id = "contentIndex" name="contentIndex" style="width:100%;height: 510px;" class="contentIndex">
                        {{ $breakdown->contentIndex ?? '' }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="tilbud">
                        <textarea name="contentTilbud" style="width:100%;height: 510px" class="contentTilbud">
                        {{ @$breakdown->contentTilbud }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="profil">
                        <textarea style="width:100%;height: 500px;" id="contentProfil" name="contentProfil" style="width:100%;height: 510px" class="contentTilbud">
                        {{ @$breakdown->contentProfil }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="extra_service">
                        <textarea name="contentEservice" style="width:100%;height: 510px" class="contentEservice">
                        @if( isset($breakdown->contentEservice) && $breakdown->contentEservice != '')
                            {{ $breakdown->contentEservice }}
                        @elseif( isset($breakdown->contentEService) && $breakdown->contentEService != '')
                            {{ $breakdown->contentEService }}
                        @endif
                        </textarea>
                    </div>
                    <div class="tab-pane" id="extra_kvil">
                        <textarea name="contentKviltest" style="width:100%;height: 510px" class="contentKviltest">
                        {{ $breakdown->contentKviltest }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="gulv">
                        <textarea name="contentGulv" style="width:100%;height: 510px" class="contentGulv">
                        {{ $breakdown->contentGulv }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="ydelser">
                        <textarea style="width:100%;height: 500px;" id="contentYdelser" name="contentYdelser" style="width:100%;height: 510px" class="contentYdelser">
                        {{ @$breakdown->contentYdelser }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="vinduer">
                        <textarea name="contentVindue" style="width:100%;height: 510px" class="contentVindue">
                        {{ $breakdown->contentVindue }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="bleg">
                        <textarea name="contentBleg" style="width:100%;height: 510px" class="contentBleg">
                        {{ @$breakdown->contentBleg }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="hoved">
                        <textarea name="contentHoved" style="width:100%;height: 510px" class="contentHoved">
                        {{ $breakdown->contentHoved }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="miljo">
                        <textarea name="contentMiljo" style="width:100%;height: 510px" class="contentMiljo">
                        {{ @$breakdown->contentMiljo }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="Personale">
                        <textarea name="contentPersonal" style="width:100%;height: 510px" class="contentPersonal">
                        {{ @$breakdown->contentPersonal }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="service">
                        <textarea name="contentService" style="width:100%;height: 510px" class="contentService">
                        {{ $breakdown->contentService }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="rengoring">
                        <textarea name="contentRengoring" style="width:100%;height: 510px" class="contentRengoring">
                        {{ $breakdown->contentRengoring }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="servicecenter">
                        <textarea name="contentServicecenter" style="width:100%;height: 510px" class="contentServicecenter">
                        {{ isset($breakdown->contentServicecenter)?$breakdown->contentServicecenter:'' }}
                        </textarea>
                        </textarea>
                    </div>
                    <div class="tab-pane" id="hotline">
                        <textarea style="width:100%;height: 500px;" id="contentHotline" name="contentHotline" style="width:100%;height: 510px" class="contentHotline">
                        {{ isset($breakdown->contentHotline)?$breakdown->contentHotline:'' }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="hotline2">
                        <textarea style="width:100%;height: 500px;" id="contentHotline2" name="contentHotline2" style="width:100%;height: 510px" class="contentHotline2">
                        {{ isset($breakdown->contentHotline2)?$breakdown->contentHotline2:'' }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="hotline3">
                        <textarea style="width:100%;height: 500px;" id="contentHotline3" name="contentHotline3" style="width:100%;height: 510px" class="contentHotline3">
                        {{ isset($breakdown->contentHotline3)?$breakdown->contentHotline3:'' }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="serviceplanejendomsservice">
                        <textarea style="width:100%;height: 500px;" id="contentServiceplanejendomsservice" name="contentServiceplanejendomsservice" style="width:100%;height: 510px" class="contentServiceplanejendomsservice">
                        {{ @$breakdown->contentServiceplanejendomsservice }}
                        </textarea>
                    </div>
                    
                    <div class="tab-pane" id="serviceplanvintertjeneste">
                        <textarea style="width:100%;height: 500px;" id="contentServiceplanvintertjeneste" name="contentServiceplanvintertjeneste" style="width:100%;height: 510px" class="contentServiceplanvintertjeneste">
                        {{ @$breakdown->contentServiceplanvintertjeneste }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="serviceaftalefacility">
                        <textarea style="width:100%;height: 500px;" id="contentServiceaftalefacility" name="contentServiceaftalefacility" style="width:100%;height: 510px" class="contentServiceaftalefacility">
                        {{ isset($breakdown->contentServiceaftalefacility)?$breakdown->contentServiceaftalefacility:'' }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="Salgsblad_linnedservice">
                        <textarea style="width:100%;height: 500px;" id="contentSalgsblad_linnedservice" name="contentSalgsblad_linnedservice" style="width:100%;height: 510px" class="contentSalgsblad_linnedservice">
                        {{ @$breakdown->contentPersonal }}
                        </textarea>
                    </div>
                    <div class="tab-pane" id="Salgsblad_matteservice">
                        <textarea style="width:100%;height: 500px;" id="contentSalgsblad_matteservice" name="contentSalgsblad_matteservice" style="width:100%;height: 510px" class="contentSalgsblad_matteservice">
                        {{ $breakdown->contentRengoring }}
                        </textarea>
                    </div>
                    <div class="tab-pane  " id="nservice">
                        <textarea name="contentNservice" style="width:100%;height: 510px" class="contentNservice">
                        @if( isset($breakdown->contentNservice) && $breakdown->contentNservice != '')
                            {{ $breakdown->contentNservice }}
                        @elseif( isset($breakdown->contentNService) && $breakdown->contentNService != '')
                            {{ $breakdown->contentNService }}
                        @endif
                        </textarea>
                    </div>
                    <div class="tab-pane  " id="aftale">
                        <textarea name="contentAftale" style="width:100%;height: 510px" class="contentAftale">
                        {{ $breakdown->contentAftale }}
                        </textarea>
                    </div>
                </div>
                <div class="tab-content">
                    <div  id="footer_custom_desing">
                        <textarea name="contentCFooter" style="width:100%;height:260px" class="contentCFooter">
                        {{ @$breakdown->contentCFooter }}
                        </textarea>
                    </div>        
                </div>
                <div class="tab-content">
                    <div  id="footer">
                        <textarea name="contentFooter" style="width:100%;height:140px" class="contentFooter">
                        {{ @$breakdown->contentFooter }}
                        </textarea>
                    </div>        
                </div>
            </div>
            <?php 
            } 
            else 
            { 
            ?>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="ydelser">Ydelser</button>
            </div>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button></div>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv</button>
            </div>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button></div>
    
            {{-- @if($get->type == '3') 
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button>
            </div>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv - <?php echo $get->type; ?></button>
            </div>
            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button>
            </div>
            @endif --}}
            <div class="tab-content">
                <div id="header">
                    <textarea name="contentHeader" style="width:100%;height: 200px" class="contentHeader">
                    {{ $breakdown->contentHeader }}
                    </textarea>
                </div>              
            </div>
            <div class="tab-content">
                <div class="tab-pane  active" id="forside">
                    <textarea name="contentForside" style="width:100%;height: 850px" class="contentForside">
                    {{ $breakdown->contentForside }}
                    </textarea>
                </div>
                <div class="tab-pane" id="index">
                    <textarea name="contentIndex" style="width:100%;height: 510px;" class="contentIndex">
                    {{ @$breakdown->contentIndex }}
                    </textarea>
                </div>
                <div class="tab-pane" id="intro">
                    <textarea name="contentIntro" style="width:100%;height: 510px" class="contentIntro">
                    {{ $breakdown->contentIntro }}
                    </textarea>
                </div>
                
                <div class="tab-pane" id="profil">
                    <textarea style="width:100%;height: 500px;" id="contentProfil" name="contentProfil" style="width:100%;height: 510px" class="contentTilbud">
                    {{ @$breakdown->contentProfil }}
                    </textarea>
                </div>
                <div class="tab-pane" id="extra_service">
                    <textarea name="contentEservice" style="width:100%;height: 510px" class="contentEservice">
                    @if( @$breakdown->contentEservice != '')
                        {{ @$breakdown->contentEservice }}
                    @elseif( @$breakdown->contentEService != '')
                    {{ @$breakdown->contentEService }}
                    @endif
                    </textarea>
      
                          </div>
      
                          <div class="tab-pane" id="extra_kvil">
                            <textarea name="contentKviltest" style="width:100%;height: 510px" class="contentKviltest">
                              {{ $breakdown->contentKviltest }}
                            </textarea>
      
                          </div>
      
                          <div class="tab-pane" id="gulv">
                            <textarea name="contentGulv" style="width:100%;height: 510px" class="contentGulv">
                              {{ $breakdown->contentGulv }}
      
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="ydelser">
                              <textarea style="width:100%;height: 500px;" id="contentYdelser" name="contentYdelser" style="width:100%;height: 510px" class="contentYdelser">
                              {{ @$breakdown->contentYdelser }}
                              </textarea>
                          </div>
                          <div class="tab-pane" id="vinduer">
                            <textarea name="contentVindue" style="width:100%;height: 510px" class="contentVindue">
                              {{ $breakdown->contentVindue }}
      
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="bleg">
                            <textarea name="contentBleg" style="width:100%;height: 510px" class="contentBleg">
                              {{ @$breakdown->contentBleg }}
      
                            </textarea>
      
                          </div>
      
                          <div class="tab-pane" id="hoved">
                            <textarea name="contentHoved" style="width:100%;height: 510px" class="contentHoved">
      
                              {{ $breakdown->contentHoved }}
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="miljo">
                            <textarea name="contentMiljo" style="width:100%;height: 510px" class="contentMiljo">
      
                              {{ @$breakdown->contentMiljo }}
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="Personale">
                            <textarea name="contentPersonal" style="width:100%;height: 510px" class="contentPersonal">
      
                              {{ @$breakdown->contentPersonal }}
                            </textarea>
      
                          </div>
      
      
                          <div class="tab-pane" id="service">
                            <textarea name="contentService" style="width:100%;height: 510px" class="contentService">
                              {{ $breakdown->contentService }}
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="rengoring">
                            <textarea name="contentRengoring" style="width:100%;height: 510px" class="contentRengoring">
                              {{ $breakdown->contentRengoring }}
                            </textarea>
      
                          </div>
                          <div class="tab-pane" id="servicecenter">
                                    <textarea style="width:100%;height: 500px;" id="contentServicecenter" name="contentServicecenter" style="width:100%;height: 510px" class="contentServicecenter">
                                        {{ isset($breakdown->contentServicecenter)?$breakdown->contentServicecenter:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="hotline">
                                    <textarea style="width:100%;height: 500px;" id="contentHotline" name="contentHotline" style="width:100%;height: 510px" class="contentHotline">
                          
                                     {{ isset($breakdown->contentHotline)?$breakdown->contentHotline:'' }}

                                    </textarea>
                                </div>
                                <div class="tab-pane" id="hotline2">
                                    <textarea style="width:100%;height: 500px;" id="contentHotline2" name="contentHotline2" style="width:100%;height: 510px" class="contentHotline2">
                                    {{ isset($breakdown->contentHotline2)?$breakdown->contentHotline2:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="hotline3">
                                    <textarea style="width:100%;height: 500px;" id="contentHotline3" name="contentHotline3" style="width:100%;height: 510px" class="contentHotline3">
                                    {{ isset($breakdown->contentHotline3)?$breakdown->contentHotline3:'' }}
                                    </textarea>
                                </div>
                               <div class="tab-pane" id="serviceplanejendomsservice">
                                    <textarea style="width:100%;height: 500px;" id="contentServiceplanejendomsservice" name="contentServiceplanejendomsservice" style="width:100%;height: 510px" class="contentServiceplanejendomsservice">
                                    {{ isset($breakdown->contentServiceplanejendomsservice)?$breakdown->contentServiceplanejendomsservice:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="serviceplanvintertjeneste">
                                    <textarea style="width:100%;height: 500px;" id="contentServiceplanvintertjeneste" name="contentServiceplanvintertjeneste" style="width:100%;height: 510px" class="contentServiceplanvintertjeneste">
                                    {{ isset($breakdown->contentServiceplanvintertjeneste)?$breakdown->contentServiceplanvintertjeneste:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="serviceaftalefacility">
                                    <textarea style="width:100%;height: 500px;" id="contentServiceaftalefacility" name="contentServiceaftalefacility" style="width:100%;height: 510px" class="contentServiceaftalefacility">
                                    {{ isset($breakdown->contentServiceaftalefacility)?$breakdown->contentServiceaftalefacility:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Salgsblad_linnedservice">
                                    <textarea style="width:100%;height: 500px;" id="contentSalgsblad_linnedservice" name="contentSalgsblad_linnedservice" style="width:100%;height: 510px" class="contentSalgsblad_linnedservice">
                                    {{ isset($breakdown->contentPersonal)?$breakdown->contentPersonal:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Salgsblad_matteservice">
                                    <textarea style="width:100%;height: 500px;" id="contentSalgsblad_matteservice" name="contentSalgsblad_matteservice" style="width:100%;height: 510px" class="contentSalgsblad_matteservice">
                                    {{ isset($breakdown->contentRengoring)?$breakdown->contentRengoring:'' }}
                                    </textarea>
                                </div>
                          <div class="tab-pane  " id="nservice">
                            <textarea name="contentNservice" style="width:100%;height: 510px" class="contentNservice">
                              @if( @$breakdown->contentNservice != '')
                                {{ @$breakdown->contentNservice }}
                              @elseif( @$breakdown->contentNService != '')
                                {{ @$breakdown->contentNService }}
                              @endif
                            </textarea>
      
                          </div>
      
                          <div class="tab-pane  " id="aftale">
                            <textarea name="contentAftale" style="width:100%;height: 510px" class="contentAftale">
      
                              {{ $breakdown->contentAftale }}
                            </textarea>
      
                          </div>
      
                        </div>
      
                        <div class="tab-content">
                          <div  id="footer_custom_desing">
                            <textarea name="contentCFooter" style="width:100%;height:260px" class="contentCFooter">
                              {{ isset($breakdown->contentCFooter) ? $breakdown->contentCFooter : '' }}
                            </textarea>
                          </div>        
                        </div>
      
                        <div class="tab-content">
                          <div  id="footer">
                            <textarea name="contentFooter" style="width:100%;height:140px" class="contentFooter">
                              {{ $breakdown->contentFooter }}
                            </textarea>
                          </div>        
                        </div>
      
                      </div>
                    <?php }?>
                    </div>
                </div>
                <br> 
                <div class="widget" style="width: 872px !important">
                    <input type="submit" value="Ret skabelon" name="submit" class="col-md-12 btn btn-primary btn-lg" />  
                </div> 
        </form>
        </div>
    </div>
</div>


        
</div>
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
<META HTTP-EQUIV="EXPIRES" CONTENT="Mon, 22 Jul 2002 11:12:01 GMT">
<style>
        .widget-content
        {
            content-visibility: auto;
        }
        #skabelon
        {
        min-width: 695px !important;
        }
        .tab-content
        {
        background: #FFFFFF;
        width:809px;
        color: #000000 !important; 
        }
        .tab-pane
        {
        margin-left:5px;
        width: 797px;
        background: #FFFFFF;
        }
        #forside
        {
        overflow: hidden
        }
        #header
        {
        background: #FFFFFF;
        }
        #footer
        {
        background: #FFFFFF;
        }
        .comment
        {
        font-size: 13px; border-radius: 4px; background-color: #B8B8B8; border: 1px solid #8C8C8C;  color: #000000; margin: 0px !important; padding: 0px !important;
        }
        .autotext
        {
        font-size: 11px; background-color: #B8B8B8; padding: 2px; color: #000000
        }
        .pagebreak
        {
        color: #FFFFFF !important;
        height: 70px;
        }
        span.defaultSkin table.mceLayout tbody tr.mceLast td.mceStatusbar {
        display: none !important;
        }
        .header_temp_class{
        display: none !important;
        }
        .error
        {
          color: red;
        }
    </style>
<script src="{{ asset('/_assets/js/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/_assets/js/ckeditor/sample.js') }}"></script>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
  $(document).ready(function(){
    $("#priForm").validate({
        rules: {
            navn: "required",
        },
    });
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
    initSample();
</script>
<script type="text/javascript">
  $('.tapBtn').click(function (e) {
    e.preventDefault();
    $(this).removeClass('btn-danger');
    $(this).addClass('btn-info');
    $('.tab-pane').removeClass('active');
    $('#'+$(this).attr('data-toggle')).addClass('active');
    if($(this).attr('data-toggle') == "forside")
    {
      var new_temp =document.getElementById('custom_template').value;
      if(new_temp=='1'){
        $("#footer_custom_desing").show();
      }
      
      $("#footer").hide();
      $("#header").hide();
    }
    else
    {
      $("#footer_custom_desing").hide();
      $("#footer").show();
      $("#header").show();
    }
  });

  
$(document).ready(function(){
 $("#footer_custom_desing").hide();
      var new_temp =document.getElementById('custom_template').value;
      if(new_temp=='1'){
        $("#footer_custom_desing").show();
        $("#footer").hide();
      }

});  
</script>
@endsection
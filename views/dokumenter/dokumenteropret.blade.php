@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/dokumenter') }}"> Se dokumenter</a></li>
        <li><a href="{{ secure_url('/dokumenter/upload') }}"> Upload dokument</a></li>
        <li class='current'><a href="{{ secure_url('/dokumenter/skabelon') }}"> Opret skabelon</a></li> 
    </ul>
</div>
</div>
<div class="main-content">
<h2>Opret skabelon</h2>
@include('layouts.oldtemplate.alert')
<input type="hidden" id="new_temp" name="new_temp" value="<?php echo $id; ?>" />
<div class="row ">
    <div class="col-md-12  ">
        <div class="widget"  style="width: 872px !important">
            <!-- /dokumenter/skabelon -->
        <form method="post"  class="widget-content" action="{{ secure_url('dokumenter/skabelon/opret') }}" id="priForm">
            @csrf
                <div class="form-group">
                    <label class="col-md-4 control-label">Vælg udgangspunkt</label>
                    <div class="col-md-8">
                        <!-- member/dokumenter/skabelon/'+this.value -->
                    <select class="form-control"  onchange="if(this.value && this.value != '{{ $id }}'){ window.location.href=`{{ secure_url('dokumenter/skabelon') }}/`+this.value }">
                        @if($fetchCompany->member_ship == 'basis')
                            <option value="basis" {{ ($id == "basis") ? 'selected="selected"' : '' }}>Basis skabelon</option>
                        @else
                            <option value="basis" {{ ($id == "basis") ? 'selected="selected"' : '' }}>Basis skabelon</option>
                            @if($trail!=true)
                                <option value="premium" {{ ($id == "premium") ? 'selected="selected"' : '' }}>Premium skabelon</option>
                            @if($has_access==true && $trail!=true)
                            <option value="test" {{ ($id == "test") ? 'selected="selected"' : '' }}>SMP Facility Service Skabelon</option>
                            @endif
                            @if($has_access==true && $trail!=true)
                            <option value="smp_new" {{ ($id == "smp_new") ? 'selected="selected"' : '' }}>SMP New</option>
                            @endif
                            @if($has_access==true && $trail!=true)
                            <option value="landsdaekkende_aftaler" {{ ($id == "landsdaekkende_aftaler") ? 'selected="selected"' : '' }}>SMP Landsdækkende aftaler</option>
                            <option value="simpel" {{ ($id == "simpel") ? 'selected="selected"' : '' }}>SMP Simpel</option>
                            <option value="udvidet" {{ ($id == "udvidet") ? 'selected="selected"' : '' }}>SMP Udvidet</option>
                            <option value="vindues" {{ ($id == "vindues") ? 'selected="selected"' : '' }}>Vinduespolering</option>
                            <option value="hoved" {{ ($id == "hoved") ? 'selected="selected"' : '' }}>Hovedrengøring</option>
                            <option value="gulv" {{ ($id == "gulv") ? 'selected="selected"' : '' }}>Gulv</option> 
                            <option value="facility_service" {{ ($id == "facility_service") ? 'selected="selected"' : '' }}>Facility Service</option> 
                            @endif
                            @if($clnt_access==true && $trail!=true)
                            <option value="client" {{ ($id == "client") ? 'selected="selected"' : '' }}>RengøringsGruppen DK Skabelon</option>
                            @endif
                        @endif   
                        @endif
                        </select>
                        <span class="help-block">Bemærk at når du skrifter udgangspunkt nulstilles dit arbejde!</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Navngiv skabelonen</label>
                    <div class="col-md-8">
                        <input type="text" name="navn" class="form-control">
                    </div>
                </div>
                @if($fetchCompany->member_ship != "pro" && $id == "premium")            
                Premium pakkens skabeloner er en del af CRM pakken og tilegnet Premium profiler.<br>
                Med Premium pakkens skabeloner få du et større udvalg af tilbudsdokumenter til dine tilbud. <br>Dokumenterne er mere uddybende og indeholder en meget lækker tekst samt et separat introduktionsbrev foruden tilbudsspecifikationsbrevet.       <br><br>
                Kontakt Clebiz for mere information om Premium pakken <br><b><u>599,00 kr. eks moms pr mdr.</u></b>
                <br><br>
                <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>   
                @else
                <div class="form-group">
                        <br>
                        <div id="skabelon">
    
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-info" data-toggle="forside">Forside</button></div>
                            <?php if($id != 'smp_new' && $id != 'landsdaekkende_aftaler' && $id != 'simpel' && $id != 'udvidet' && $id != 'vindues' && $id != 'hoved' && $id != 'gulv' &&  $id != 'facility_service') { ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="intro">     
                                <?php echo ($id == 'test' || $id == 'client') ? "Index" : "Introduktionsbrev"; ?>
                                </button>
                            </div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="tilbud">
                                <?php echo ($id == 'test'  || $id == 'client'  || $id == 'smp_new' || $id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' || $id == 'facility_service') ? "Intro" : "Tilbudsspecifikation"; ?>
                                </button>
                            </div>
                            <?php } if($id == 'smp_new' || $id == 'landsdaekkende_aftaler'  || $id == 'simpel'  || $id == 'udvidet' || $id == 'facility_service' ) { ?>
                                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="index">     
                                <?php echo 'Index' ?>
                                </button>
                            </div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="intro">
                                <?php echo "Intro"; ?>
                                </button>
                            </div>
                           
                            <?php } ?> 
                            
                            
                            
                            
                            <?php if($id == 'smp_new' || $id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' || $id == 'facility_service') { ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="profil">     
                                <?php 
                                if($id == 'smp_new')
                                {
                                    echo 'Profilbrochure';
                                }
                                else if($id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' || $id == 'facility_service')
                                {
                                    echo 'Profil';
                                }
                                else
                                {
                                    echo 'Introduktionsbrev';
                                }
                                ?>
                                </button>
                            </div>
                        <?php 
                        } 
                        if($id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' )
                        {
                        ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="rengoring">Kundecenter</button>
                            </div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="service">Økonomi</button>
                            </div>
                        <?php
                        }
                       else if( $id == 'facility_service' )
                        {
                        ?>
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
                                <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="serviceaftalefacility">Service Aftale</button>
                            </div>
                          
                            
                        <?php
                        }
                        else
                        {
                        ?>
                        @if($id != 'vindues' &&  $id != 'hoved'  && $id != 'gulv')
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="service">
                                <?php echo ($id == 'test'  || $id == 'client' || $id == 'smp_new'   ) ? "Økonomi" : "Servicebeskrivelse"; ?>
                                </button>
                            </div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="rengoring">
                                <?php echo ($id == 'test' || $id == 'smp_new'   ) ? "Resumé" : "Rengøringsinstruktion"; ?>
                                </button>
                            </div>
                            @endif
                        <?php 
                        }

                        if ($id == 'test'  || $id == 'client' || $id == 'smp_new') 
                        { 
                        ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="nservice">Service</button></div>
                                <?php if($id!='smp_new'){ ?>
                                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="bleg">Bilag</button></div>
                                <?php } ?>
                            <?php 
                            }
                            else if($id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' )
                            {
                            ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="nservice">Serviceplan</button></div>
                            <?php
                            }
                            else
                            { 
                            ?>
                            @if($id != 'vindues' && $id != 'hoved'  && $id != 'gulv' && $id != 'facility_service')
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="aftale">Serviceaftale</button></div>
                            @endif
                            @if( $id != 'hoved'  && $id != 'gulv' && $id != 'facility_service')
                                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button></div>
                            @endif    
                            <?php } ?>
                            @if($id == 'test'  || $id == 'client' || $id == 'smp_new' || $id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet')
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_service">
                                Service aftale
                                </button>
                            </div>
                            @if($id != 'simpel'  )
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_kvil">
                                Kvalitet
                                </button>
                            </div>
                            @endif
                            @endif  
                            @if($id == 'facility_service')   
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="extra_kvil">
                                Kvalitet
                                </button>
                            </div>  
                            @endif  
                            <?php 
                            if($id=='test'  || $id == 'client' || $id == 'smp_new' || $id == 'landsdaekkende_aftaler' || $id == 'udvidet' || $id == 'facility_service'){ ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="miljo">Miljø</button></div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="Personale">Personale</button></div>
                            <?php 
                            }
                            else if($id != 'simpel' )
                            { ?>
                            @if($id != 'vindues' && $id != 'gulv' )
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button></div>
                            @endif
                            @if($id != 'hoved' && $id != 'vindues')
                                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                    <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv</button>
                                </div>
                            @endif
                            <?php }?>
                            <?php if($id == 'smp_new' || $id == 'landsdaekkende_aftaler' || $id == 'simpel' || $id == 'udvidet' || $id =='facility_service'){ ?>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="ydelser">Ydelser</button></div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="vinduer">Vinduespolering</button></div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                <button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="gulv">Gulv</button>
                            </div>
                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="hoved">Hovedrengøring</button></div>
    
                            <?php } 
                            else if( $id == 'facility_service' )
                                {
                                ?>
                                <!-- <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="Salgsblad_linnedservice">Salgsblad - Linnedservice</button>
                                </div>
                                <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%">
                                    <button style="width:100%" type="button" class="tapBtn btn btn-danger" data-toggle="Salgsblad_matteservice">Salgsblad - Måtteservice</button>
                                </div> -->
                            <?php } 
                                $customa_template=0;
    
                                if($id == 'test'){
                                  $customa_template=1;
                                }
                                
                                if($id=='client'){
                                  $customa_template=2;
                                }
                                if($id=='smp_new'){
                                  $customa_template=3;
                                }
                                if($id=='landsdaekkende_aftaler')
                                {
                                    $customa_template=4;
                                }
                                if($id=='simpel')
                                {
                                    $customa_template=5;
                                }
                                if($id=='udvidet')
                                {
                                    $customa_template=6;
                                }
                                if($id=='vindues')
                                {
                                    $customa_template=7;
                                }
                                if($id=='hoved')
                                {
                                    $customa_template=8;
                                }
                                if($id=='gulv')
                                {
                                    $customa_template=9;
                                }
                                if($id=='facility_service')
                                {
                                    $customa_template=10;
                                }
                                
                                ?>
                            <input type="hidden" name="custom_template" value="<?php echo $customa_template ?>">
                            <?php if($customa_template!=3 && $customa_template!=4 && $customa_template!=5 && $customa_template!=6 && $customa_template!=7 && $customa_template!=8 && $customa_template!=9 && $customa_template!=10) { ?>
                            <div class="tab-content">
                                <div style="color:#4B5159">
                                    <h4><b>Grå markeret felter kan ikke erstattes/ændres</b></h4>
                                </div>
                                <div id="header">
                                    <textarea style="width:100%;height: 200px !important" id="contentHeader" name="contentHeader" style="width:100%;height: 200px"  class="contentHeader">
                                    {{ $header }}
                                    </textarea>
                                </div>
                                <div class="tab-content">
                                <div id="sidebar" style="diplay:none">
                                    <textarea style="width:100%" id="contentSidebar" name="contentSidebar" style="width:10%;height: 850px"  class="contentSidebar">
                                    {{ $breakdown->contentIntro }}
                                    </textarea>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane  active" id="forside" >
                                    <textarea style="width:100%;height: 500px;" id="contentForside" name="contentForside">
                                        {{ $forside }}
                                    </textarea>
                                    
                                </div>
                                <div class="tab-pane" id="intro">
                                    <textarea style="width:100%;height: 500px;" id = "contentIntro" name="contentIntro" style="width:100%;height: 510px;" class="contentIntro">
                                    {{ @$breakdown->contentIntro }}
                                    </textarea>
                                </div>
    
                                <div class="tab-pane" id="tilbud">
                                    <textarea style="width:100%;height: 500px;" id="contentTilbud" name="contentTilbud" style="width:100%;height: 510px" class="contentTilbud">
                                    {{ @$breakdown->contentTilbud }}
                                    </textarea>
                                </div>
                                 <div class="tab-pane" id="profil">
                                    <textarea style="width:100%;height: 500px;" id="contentProfil" name="contentProfil" style="width:100%;height: 510px" class="contentTilbud">
                                    {{ isset($breakdown->contentProfil)?$breakdown->contentProfil:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="extra_service">
                                    <textarea style="width:100%;height: 500px;" id="contentEservice" name="contentEservice" style="width:100%;height: 510px" class="contentEservice">
                                        @if(isset($breakdown->contentEservice) && $breakdown->contentEservice != '')
                                        {{ $breakdown->contentEservice }}
                                    @elseif(isset($breakdown->contentEService) && $breakdown->contentEService != '')
                                        {{ $breakdown->contentEService }}
                                    @endif
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="extra_kvil">
                                    <textarea style="width:100%;height: 500px;" id="contentKviltest" name="contentKviltest" style="width:100%;height: 510px" class="contentKviltest">
                                    {{ isset($breakdown->contentKviltest)?$breakdown->contentKviltest:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="gulv">
                                    <textarea style="width:100%;height: 500px;" id="contentGulv" name="contentGulv" style="width:100%;height: 510px" class="contentGulv">
                                    {{ $breakdown->contentGulv }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="ydelser">
                                    <textarea style="width:100%;height: 500px;" id="contentYdelser" name="contentYdelser" style="width:100%;height: 510px" class="contentYdelser">
                                    {{ isset($breakdown->contentYdelser)?$breakdown->contentYdelser:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="vinduer">
                                    <textarea style="width:100%;height: 500px;" id="contentVindue" name="contentVindue" style="width:100%;height: 510px" class="contentVindue">
                                    {{ $breakdown->contentVindue }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="bleg">
                                    <textarea style="width:100%;height: 500px;" id="contentBleg" name="contentBleg" style="width:100%;height: 510px" class="contentBleg">
                                    {{ isset($breakdown->contentBleg)?$breakdown->contentBleg:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="hoved">
                                    <textarea style="width:100%;height: 500px;" id="contentHoved" name="contentHoved" style="width:100%;height: 510px" class="contentHoved">
                                    {{ $breakdown->contentHoved }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="miljo">
                                    <textarea style="width:100%;height: 500px;" id="contentMiljo" name="contentMiljo" style="width:100%;height: 510px" class="contentMiljo">
                                    {{ isset($breakdown->contentMiljo)?$breakdown->contentMiljo:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Personale">
                                    <textarea style="width:100%;height: 500px;" id="contentPersonal" name="contentPersonal" style="width:100%;height: 510px" class="contentPersonal">
                                    {{ isset($breakdown->contentPersonal)?$breakdown->contentPersonal:'' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="service">
                                    <textarea style="width:100%;height: 500px;" id="contentService" name="contentService" style="width:100%;height: 510px" class="contentService">
                                    {{ $breakdown->contentService }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="rengoring">
                                    <textarea style="width:100%;height: 500px;" id="contentRengoring" name="contentRengoring" style="width:100%;height: 510px" class="contentRengoring">
                                    {{ $breakdown->contentRengoring }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="servicecenter">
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
                                
                                <div class="tab-pane" id="serviceplan_haveservice">
                                    <textarea style="width:100%;height: 500px;" id="contentServiceplan_haveservice" name="contentServiceplan_haveservice" style="width:100%;height: 510px" class="contentServiceplan_haveservice">
                                  
                                    {{ isset($breakdown->contentServiceplan_haveservice)?$breakdown->contentServiceplan_haveservice:'' }}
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
                                
                                <div class="tab-pane" id="haveservice1">
                                    <textarea style="width:100%;height: 500px;" id="contentHaveservice1" name="contentHaveservice1" style="width:100%;height: 510px" class="contentHaveservice1">
                                    {{ isset($breakdown->contentHaveservice1)?$breakdown->contentHaveservice1:'' }}
                                    </textarea>
                                </div>
                                
                                <div class="tab-pane" id="Salgsblad_linnedservice">
                                    <textarea style="width:100%;height: 500px;" id="contentSalgsblad_linnedservice" name="contentSalgsblad_linnedservice" style="width:100%;height: 510px" class="contentSalgsblad_linnedservice">
                                    {{ $breakdown->contentPersonal }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Salgsblad_matteservice">
                                    <textarea style="width:100%;height: 500px;" id="contentSalgsblad_matteservice" name="contentSalgsblad_matteservice" style="width:100%;height: 510px" class="contentSalgsblad_matteservice">
                                    {{ $breakdown->contentRengoring }}
                                    </textarea>
                                </div>
                                <div class="tab-pane  " id="nservice">
                                    <textarea style="width:100%;height: 500px;" id="contentNservice" name="contentNservice" style="width:100%;height: 510px" class="contentNservice">
                                    @if(isset($breakdown->contentNservice) && $breakdown->contentNservice != '')
                                        {{ $breakdown->contentNservice }}
                                    @elseif(isset($breakdown->contentNService) && $breakdown->contentNService != '')
                                        {{ $breakdown->contentNService }}
                                    @endif
                                    </textarea>
                                </div>
                                <div class="tab-pane  " id="aftale">
                                    <textarea style="width:100%;height: 500px;" id="contentAftale" name="contentAftale" style="width:100%;height: 510px" class="contentAftale">
                                    {{ $breakdown->contentAftale }}
                                    </textarea>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div  id="footer_custom_desing">
                                    <textarea style="width:100%;height: 500px;" id="contentCFooter" name="contentCFooter" style="width:100%;height:260px" class="contentCFooter">
                                    {{ $breakdown->contentCFooter }}
                                    </textarea>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div  id="footer">
                                    <textarea style="width:100%;" id="contentFooter" name="contentFooter" style="width:100%;height:140px" class="contentFooter">
                                    {{ $breakdown->contentFooter }}
                                    </textarea>
                                </div>
                            </div> 
                                
                            </div>
                            <?php } 
                            else
                            { ?>
                                
                                <div class="tab-content">
                                <div style="color:#4B5159">
                                    <h4><b>Grå markeret felter kan ikke erstattes/ændre</b></h4>
                                </div>
                                <div id="header">
                                    <textarea style="width:100%;height: 200px !important" id="contentHeader" name="contentHeader" style="width:100%;height: 200px"  class="contentHeader">
                                    {{ $header }}
                                    </textarea>
                                </div>
                                <div class="tab-content">
                                <div id="sidebar" style="diplay:none">
                                    <textarea style="width:100%" id="contentSidebar" name="contentSidebar" style="width:10%;height: 850px"  class="contentSidebar">
                                    {{ $breakdown->contentIntro }}
                                    </textarea>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane  active" id="forside" >
                                    <textarea style="width:100%;height: 500px;" id="contentForside" name="contentForside">
                                        {{ $forside }}
                                    </textarea>
                                    
                                </div>
                                <div class="tab-pane" id="index">
                                    <textarea style="width:100%;height: 500px;" id = "contentIndex" name="contentIndex" style="width:100%;height: 510px;" class="contentIndex">
                                    {{ $breakdown->contentIndex ?? '' }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="serviceindex">   
                                    <textarea style="width:100%;height: 500px;" id = "contentServiceindex" name="contentServiceindex" style="width:100%;height: 510px;" class="contentServiceindex">
                                    {{ $breakdown->contentServiceindex ?? '' }}
                                    </textarea>
                                </div>
    
                                <div class="tab-pane" id="intro">
                                    <textarea style="width:100%;height: 500px;" id="contentIntro" name="contentIntro" style="width:100%;height: 510px" class="contentIntro">
                                    {{ $breakdown->contentIntro }}
                                    </textarea> 
                                </div>
                                 <div class="tab-pane" id="profil">
                                    <textarea style="width:100%;height: 500px;" id="contentProfil" name="contentProfil" style="width:100%;height: 510px" class="contentTilbud">
                                    {{ $breakdown->contentProfil }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="extra_service">
                                    <textarea style="width:100%;height: 500px;" id="contentEservice" name="contentEservice" style="width:100%;height: 510px" class="contentEservice">
                                    @if( $breakdown->contentEservice != '')
                                        {{ $breakdown->contentEservice }}
                                    @else 
                                      
                                    @endif
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="extra_kvil">
                                    <textarea style="width:100%;height: 500px;" id="contentKviltest" name="contentKviltest" style="width:100%;height: 510px" class="contentKviltest">
                                    {{ $breakdown->contentKviltest }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="gulv">
                                    <textarea style="width:100%;height: 500px;" id="contentGulv" name="contentGulv" style="width:100%;height: 510px" class="contentGulv">
                                    {{ $breakdown->contentGulv }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="ydelser">
                                    <textarea style="width:100%;height: 500px;" id="contentYdelser" name="contentYdelser" style="width:100%;height: 510px" class="contentYdelser">
                                    {{ $breakdown->contentYdelser }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="vinduer">
                                    <textarea style="width:100%;height: 500px;" id="contentVindue" name="contentVindue" style="width:100%;height: 510px" class="contentVindue">
                                    {{ $breakdown->contentVindue }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="bleg">
                                    <textarea style="width:100%;height: 500px;" id="contentBleg" name="contentBleg" style="width:100%;height: 510px" class="contentBleg">
                                    {{ $breakdown->contentBleg }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="hoved">
                                    <textarea style="width:100%;height: 500px;" id="contentHoved" name="contentHoved" style="width:100%;height: 510px" class="contentHoved">
                                    {{ $breakdown->contentHoved }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="miljo">
                                    <textarea style="width:100%;height: 500px;" id="contentMiljo" name="contentMiljo" style="width:100%;height: 510px" class="contentMiljo">
                                    {{ $breakdown->contentMiljo }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Personale">
                                    <textarea style="width:100%;height: 500px;" id="contentPersonal" name="contentPersonal" style="width:100%;height: 510px" class="contentPersonal">
                                    {{ $breakdown->contentPersonal }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="service">
                                    <textarea style="width:100%;height: 500px;" id="contentService" name="contentService" style="width:100%;height: 510px" class="contentService">
                                    {{ $breakdown->contentService }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="rengoring">
                                    <textarea style="width:100%;height: 500px;" id="contentRengoring" name="contentRengoring" style="width:100%;height: 510px" class="contentRengoring">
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
                                <div class="tab-pane" id="serviceplan_haveservice">
                                    <textarea style="width:100%;height: 500px;" id="contentServiceplan_haveservice" name="contentServiceplan_haveservice" style="width:100%;height: 510px" class="contentServiceplan_haveservice">
                                     {{ isset($breakdown->contentServiceplan_haveservice)?$breakdown->contentServiceplan_haveservice:'' }}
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
                                    {{ $breakdown->contentPersonal }}
                                    </textarea>
                                </div>
                                <div class="tab-pane" id="Salgsblad_matteservice">
                                    <textarea style="width:100%;height: 500px;" id="contentSalgsblad_matteservice" name="contentSalgsblad_matteservice" style="width:100%;height: 510px" class="contentSalgsblad_matteservice">
                                    {{ $breakdown->contentRengoring }}
                                    </textarea>
                                </div>
                                <div class="tab-pane  " id="nservice">
                                    <textarea style="width:100%;height: 500px;" id="contentNservice" name="contentNservice" style="width:100%;height: 510px" class="contentNservice">
                                    @if( $breakdown->contentNservice != '')
                                        {{ $breakdown->contentNservice }}
                                    @else 
                                    @endif
                                    </textarea>
                                </div>
                                <div class="tab-pane  " id="aftale">
                                    <textarea style="width:100%;height: 500px;" id="contentAftale" name="contentAftale" style="width:100%;height: 510px" class="contentAftale">
                                    {{ $breakdown->contentAftale }}
                                    </textarea>
                                </div>
                            </div>
                            <!-- div class="tab-content">
                                <div  id="footer_custom_desing">
                                    <textarea style="width:100%;height: 500px;" id="contentCFooter" name="contentCFooter" style="width:100%;height:260px" class="contentCFooter">
                                    {{ $breakdown->contentCFooter }}
                                    </textarea>
                                </div>
                            </div-->
                            <div class="tab-content">
                                <div  id="footer">
                                    <textarea style="width:100%;" id="contentFooter" name="contentFooter" style="width:100%;height:140px" class="contentFooter">
                                    {{ $breakdown->contentFooter }}
                                    </textarea>
                                </div>
                            </div> 
                                
                            </div>
                           <?php } ?>
                        </div>
                    </div>
                    <br> 
                    <input type="submit" value="Opret skabelon" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                    @endif 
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
            color:red;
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

    $("#footer").hide();
    $("#header").hide();
    $("#footer_custom_desing").hide();
    var new_temp =document.getElementById('new_temp').value;

    if(new_temp=='test'){
    $("#footer_custom_desing").show();
    }
    if(new_temp=='smp_new'){
    $("#footer_custom_desing").show();
    
    }
}
else
{
    $("#footer").show();
    $("#header").show();
    $("#footer_custom_desing").hide();
}
var new_temp =document.getElementById('new_temp').value;

if(new_temp=='smp_new' && ($(this).attr('data-toggle') == "index"))
{
    $("#footer").hide();
    $("#header").hide();
}
if(new_temp=='smp_new' && ($(this).attr('data-toggle') == "serviceindex"))
{
    $("#footer").hide();
    $("#header").hide();
}
});

 



$(document).ready(function(){

$("#footer").hide();
$("#header").hide();
$("#sidebar").hide();
$("#footer_custom_desing").hide();
var new_temp =document.getElementById('new_temp').value;
if(new_temp=='test'){
$("#footer_custom_desing").show();
}
if(new_temp=='smp_new'){
    $("#footer_custom_desing").show();
    }
    if($(window).width() <= 1024) {
    $('.all-wrapper').toggleClass('hide-sub-menu');
}




});
        
        
</script>
@endsection
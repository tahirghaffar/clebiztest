@extends('layouts.oldtemplate')
@section('content')
<style type="text/css">
    #assign_tos{
        width: 75%;
        padding: 5px;
    }
    #assign_to{
        width: 75%;
        padding: 5px;
    }
</style>
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class='current'><a href="{{ secure_url('/dokumenter') }}"> Se dokumenter</a></li>
        <li><a href="{{ secure_url('/dokumenter/upload') }}"> Upload dokument</a></li>
        <li><a href="{{ secure_url('/dokumenter/skabelon') }}"> Opret skabelon</a></li>
    </ul>
</div>
</div>
<div class="main-content">
@include('layouts.oldtemplate.alert')
<br/><br/>
<div class="row">
    <div class="col-md-6 overblik">
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i> Dine Uploadede dokumenter</h3>
            </div>
            <div class="widget-content">
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead>
                        <tr>
                            <th>Dokumentnavn</th>
                            <th>Filnavn (vis)</th>
                            <th>Fjern</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dokumenter as $d)
                        <tr>
                            <td>{{ $d->titel }}</td>
                            <td><a href="{{ secure_url('dokumenters/'.md5($fetchCompany->id).'/'.$d->filnavn) }}">{{ $d->filnavn }}</a></td>
                            <td><a href="{{ secure_url('/dokumenter/fjern/'.$d->id) }}" onclick="return confirm(`Er du sikker på, at dokumentet skal slettes?`);">Slet</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div><br><center><b><a   href="{{ secure_url('/dokumenter/upload') }}"> Upload dokument</a></b></center></div>
            </div>
        </div>	
    </div>
    <div class="col-md-6 overblik" >
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i> Skabeloner</h3>
            </div>
            <div class="widget-content">
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead>
                        <tr>
                            <th>Skabelon navn</th>
                            <th>Fjern</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($skabeloner as $s)
                            @php
                                if($s->titel=='test')
                                {
                                    $s->titel='SMP Facility Service Skabelon'; 
		                            $disable_delete=false;
                                }
                            @endphp
                        <tr>
                        <td><a href="{{ secure_url('/dokumenter/ret/'.$s->id) }}"> {{ $s->titel }}</a></td>
                        <td><a href="{{ secure_url('/dokumenter/slet/'.$s->id) }}" onclick="return confirm(`Er du sikker på, at skabelonen skal slettes?`);"> Slet</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div><br><center><b><a href="{{ secure_url('dokumenter/skabelon') }}"> Opret skabelon</a></b></center></div>
            </div>
        </div>	
    </div>
    @if($has_admin)
    <div class="col-md-6 overblik" >
        <div class="widget widget-orange">
            <div class="widget-title">
                <h3><i class="icon-gear"></i>TILKNYT  SKABELONER</h3>
            </div>
            <div class="widget-content">
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                <thead>
                    <tr>
                        <th>Skabelon navn</th>
                        <th>Tilkynt til</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                        <a href="{{ secure_url('dokumenter/skabelon/'.$skabeloners->titel) }}"> SMP Facility Service Skabelon</a>
                        </td>
                        <td>
                            <select name="assign_to" id="assign_to" onchange="assign_to_comp()">
                                @foreach ($fetchCompanies as $comp) 
                                    @if(!in_array($comp->id, $template_used) )
                                        <option value="<?php echo $comp->id;  ?>">{{$comp->c_name}}</option>	
                                    @endif
                                @endforeach
                            </select>
                            <input type="hidden" id="to_change" value="{{ secure_url('dokumenter/assign') }}/ ">
                            <input type="hidden" id="curr_template" value="{{ $skabeloners->id }}">
                            <a id="to_change_url" href="{{ secure_url('dokumenter/assign/') }}"> 
                            <button class="btn btn-iconed btn-info col-md3" id="assign">Tilføj</button></a> 			
                        </td>
                    </tr>
    
                    <tr>
                        <td>
                            <a href="{{ secure_url('dokumenter/skabelon/'.$clnt_skabeloners->titel) }}"> RengøringsGruppen Template</a>
                        </td>
                        <td>
                            <select name="assign_tos" id="assign_tos" onchange="assign_to_comps()">
                                @foreach ($fetchCompanies as $comp) 
                                    @if(!in_array($comp->id, $clnt_used) )
                                        <option value="<?php echo $comp->id;  ?>">{{$comp->c_name}}</option>	
                                    @endif
                                @endforeach
                            </select>
                            <input type="hidden" id="to_changes" value="{{ secure_url('dokumenter/assign') }}/">
                            <input type="hidden" id="curr_templates" value="{{ $clnt_skabeloners->id }}">
                            <a id="to_change_urls" href="{{ secure_url('dokumenter/assign/') }}"> 
                            <button class="btn btn-iconed btn-info col-md3" id="assign">Tilføj</button></a> 			
                        </td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>	
    </div>
    


<!--</div>

<div class="row">-->
        <div class="col-md-6 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Skabelon anvendes af virksomheder</h3>
                </div>
                <div class="widget-content">
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead>
                        <tr>
                            <th>Skabelon Navn</th>
                            <th>Virksomhedsnavn</th>
                            <th>Fjern</th>
                        </tr>
                    </thead>
                    <tbody>
     	                @if(count($template_used)>0)
                            @foreach($template_used as $key=>$value)
                                <tr>
                                    <td>SMP Facility Service Skabelon</td> 
                                    <td>{{  $value['c_name'] }}</td> 
                                    <td>
                                    <a href="{{ secure_url('dokumenter/deselect/cus_'.$value['id']) }}" onclick="return confirm(`Er du sikker på, at du vil slettes?`);"> Slet</a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        
                        @if(count($clnt_used)>0)
                            @foreach($clnt_used as $key=>$value)
                                <tr>
                                    <td>RengøringsGruppen Template</td> 
                                    <td>{{  $value['c_name'] }}</td> 
                                    <td><a href="{{ secure_url('dokumenter/deselect/cln_'.$value['id']) }}" onclick="return confirm(`Er du sikker på, at du vil slettes?`);"> Slet</a></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                    </table>
                </div>
            </div>	
        </div>
        @endif
    </div>

        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
        
<script>

$(document).ready(function() {

    $('.display').dataTable();
    @if($has_admin)
    assign_to_comp();
    assign_to_comps();
    @endif
});

function assign_to_comp(){
	var template_id=$('#curr_template').val() +"_"+ $('#assign_to').val();
	//alert(template_id); exit;
	var to_change=$('#to_change').val();
	var href_to_change=document.getElementById("to_change_url");
    href_to_change.href=to_change+template_id;
}
function assign_to_comps(){
	var template_id=$('#curr_templates').val() +"_"+ $('#assign_tos').val();
	//alert(template_id); exit;
	var to_change=$('#to_changes').val();
	var href_to_change=document.getElementById("to_change_urls");
    href_to_change.href=to_change+template_id;
}
</script>
</div>
@endsection
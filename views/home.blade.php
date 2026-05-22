@extends('layouts.oldtemplate')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
<style>
    @media screen and  (min-width: 1450px) {
        .btn {padding: 8px 5px;}
    }
</style>
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
    <li><a href="{{ secure_url('/kunder') }}"> Se kunder</a></li>
    <li><a href="{{ secure_url('/kalender') }}"> Se påmindelser</a></li>
    <li><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
    <!-- <li><a href="https://app.clebiz.dk/index.php/member/upgrade"> opgraderings pakke</a></li> -->
    </ul>
</div>
</div>
<div class="main-content">
<h2>Overblik</h2>
<div class="row">
    <div class="col-md-4 overblik">
    <div class="widget widget-orange">
            <div class="widget-title">

            <h3><i class="icon-gear"></i> Dagens påmindelser</h3>
            </div>
            <div class="widget-content">
                <ul class="alerts-list">
                @if(!empty($fetchCompany->member_ship) && ($fetchCompany->member_ship == "pro" || $fetchCompany->member_ship == "basis"))
                    @if(count($paamindelser) == 0 )
                        <li>
				            <div class="alert alert-success alert-dismissable">
				              <i class="icon-check-sign"></i> Du har ingen påmindelser.
				            </div>
				        <li>
                    @else
                       @foreach($paamindelser as $p)

                        @if(isset($kunde[$p->id]))
                            <li>
                                <div class="alert alert-warning alert-dismissable"> 
                                    <strong>
                                        {{ $p->titel }} (
                                        <a href="{{ secure_url('/kunder/vis/'.$p->kunde_id) }}">
                                            {{ $kunde[$p->id]->navn }}
                                        </a>
                                        )
                                    </strong><br>

                                    <u>{{ $p->status }}</u> - {{ date("d-m-Y",$p->tidspunkt) }} kl. {{ date("H:i:s",$p->tidspunkt) }}<br>

                                    {!! nl2br($p->note) !!}

                                    <br>
                                    <center>
                                        <b>
                                            <a href="{{ secure_url('/kunder/paamindelseret/'.$p->kunde_id.'/'.$p->id) }}">Ret</a>
                                        </b>
                                    </center>
                                </div>
                            </li>
                        @endif

                    @endforeach
                    @endif
                @else
                    Du benytter en gratis profil.<br><br>
                    Dagens påmindelser-funktionen er en del af CRM-pakken og tilegnet Pro abonnement.<br>
                    Funktionen tillader dig at oprette uendelige påmindelser på kunder & tilbud således du altid bliver gjort opmærksom på igangværende tilbud på forsiden når du logger ind.  <br>
                    Påmindelsesfunktionen sender også en direkte E-mail til dig dagen før for at påminde dig om næste dages opgaver.<br><br>
                        
                    Opgrader til Pro abonnement <b><u>695,00 kr. eks moms pr mdr.</u></b>
                    <br><br>
                    <a href="{{ secure_url('/kunder/subscribe') }}" class="col-md-12 btn btn-primary btn-lg">Opgrader til pro</a>
                    <br><br>
                    <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>
                @endif
                </ul>
            <div>
                <br>
                <center>
                    <b>
                        <a href="{{ secure_url('/kalender') }}"> Se kalender</a>
                    </b>
                </center>
                </div>
        </div>
    </div>	    
    </div> 
    <div class="col-md-4 overblik">
    <div class="widget widget-orange">
            <div class="widget-title">

            <h3><i class="icon-gear"></i> Seneste tilbud</h3>
            </div>
            <div class="widget-content">
                    <div id="msg"></div>
            <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>           
                @if(count($tilbud) == 0)
                    <tr>
                        <td colspan="2"><center><b>Du mangler at oprette et tilbud</b></center></td>
                    </tr>
                @endif
                @foreach($tilbud as $t)
                    <tr>
                <td>
                        @if($t->offer_name == 'vindues')
                            <a href="{{ secure_url('/tilbud/vinduespoleringretnew/'.$t->id) }}">
                                {{ $t->titel }}
                            </a>

                        @elseif($t->offer_name == 'hoved')
                            <a href="{{ secure_url('/tilbud/hovedrengoringretnew/'.$t->id) }}">
                                {{ $t->titel }}
                            </a>

                        @elseif($t->offer_name == 'gulv')
                            <a href="{{ secure_url('/tilbud/gulvretnew/'.$t->id) }}">
                                {{ $t->titel }}
                            </a>

                        @else
                            <a href="{{ secure_url('/tilbud/retnew/'.$t->id) }}">
                                {{ $t->titel }}
                            </a>
                        @endif
                    </td>                        
                    <th>
                        <select class="form-control form-control-tilbud" id="{{$t->id}}" onchange="$.post( '{{ secure_url('/status') }}', { id: this.id, status: $(this).val(), _token : '{{ csrf_token() }}' } ).done( function( data ) { $( '#msg' ).append( data );$('#msg .alert').fadeOut(5000); } );">
                                <option value="Igangværende" @if($t->status == "Igangværende") selected @endif >Igangværende</option>
                                <option value="Afsendt" @if($t->status == "Afsendt") selected @endif >Afsendt</option>
                                <option value="Accept" @if($t->status == "Accept") selected @endif >Accept</option>
                                <option value="Afslag" @if($t->status == "Afslag") selected @endif >Afslag</option>
                            </select>
                        </th>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div><br><center><a href="{{ url('/tilbud/opret') }}" class="btn btn-primary"> Opret tilbud</a> <a href="{{ secure_url('/tilbud/vinduespolering') }}" class="btn btn-primary">vinduespolering</a>
                <a href="{{ secure_url('/tilbud/hovedrengoring') }}" class="btn btn-primary">Hovedrengøring</a> <a href="{{ secure_url('/tilbud/gulv') }}" class="btn btn-primary">Gulv</a></center></div>
        </div>
    </div>	
    </div>
    <div class="col-md-4 overblik">
    <div class="widget widget-orange">
            <div class="widget-title">

            <h3><i class="icon-gear"></i> Opdateringer</h3>
            </div>
            <div class="widget-content">
                <ul class="alerts-list">
                @if(count($noter) == 0)
                    Der er ingen opdateringer
                @else 
                    @foreach($noter as $n)
                        <li>
				            <div class="alert alert-info alert-dismissable">
				                <strong>{{ $n->titel }}</strong><br>
				                {{ date("d-m-Y",$n->dato) }}<br>
				                {!! nl2br($n->besked) !!}
				            </div>
				        <li>
                    @endforeach
                @endif
                </ul>
            <div></div>
        </div>
    </div>	
    </div>
    
</div>
</div>
@endsection
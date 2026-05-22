@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ url('/kunder') }}"> Se kunder</a></li>
        <li><a href="{{ url('/kunder/opret') }}"> Opret kunde</a></li>
        <li class='current'><a href="{{ url('/kunder/vis/'.$kunde->id) }}"> {{ $kunde->navn }}</a></li>

        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ url('/kunder/rediger/'.$kunde->id) }}"> Ret {{  $kunde->navn }}</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ url('/tilbud/opret/'.$kunde->id) }}"> Opret tilbud</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ url('/kunder/kontaktopret/'.$kunde->id) }}"> Tilføj kontaktperson</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
        
        <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ url('/kunder/deaktiver/'.$kunde->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $kunde->navn }}</a></li>

    </ul>
</div>
</div>
<div class="main-content">
    <h2>{{  $kunde->navn }}</h2>
    @include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-6 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Virksomhedsinformation</h3>
                </div>
                <div class="widget-content">
                    <b>{{  $kunde->navn }}</b><br>
                    {{ $kunde->adresse }}<br>
                    {{ $kunde->postnummer }} {{ $kunde->by }}<br><br>
                    <b>Telefon: </b>{{ $kunde->telefon }}<br>
                    <b>Mobil: </b>{{ $kunde->mobiltelefon }}<br>
                    <b>E-mail: </b>{{ $kunde->email }}
                    <div>
                        <br>
                        <center>
                            <b>
                                <a href="{{ url('/kunder/rediger/'.$kunde->id) }}"> Ret oplysninger</a>
                            </b>
                        </center>
                    </div>
                </div>
            </div>
            
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Kontaktpersoner</h3>
                </div>
                <div class="widget-content">
                    <div id="msg"></div>
                    @include('layouts.oldtemplate.alert')
                    <div style="overflow-x:auto;">
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">      
                        <thead>
                            <tr>
                                <th></th>
                                <th>Navn</th>
                                <th>Telefon</th>
                                <th>Mobil</th>
                                <th>E-mail</th>
                                <th>Ret</th>
                                <th>Fjern</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $kontaktpersoner = DB::table('kunder_kontaktperson')->where('kunde_id','=',$kunde->id)->get();
                            ?>
                            @if(count($kontaktpersoner) == 0)
                            <tr>
                                <td colspan="7"><center><b>Du mangler at oprette en kontaktperson</b></center></td>
                            </tr>
                            @endif
                            <?php $i=0; ?>
                            @foreach($kontaktpersoner as $kp)
                            <?php $i++; ?>
                            <tr>
                                <!-- http://localhost/clebiz/app/public/index.php/member/indstillinger/sabakari
                                http://app.test.clebiz.dk/index.php/member/indstillinger/sabakari -->
                                <td><input type="radio" name="default" id="default_{{ $i }}" <?php if($kp->default==1){ echo 'checked="checked"';  } ?> onclick="$.post( 'http://app.clebiz.dk/index.php/member/indstillinger/sabakari', { id: {{ $kp->id  }}, cid: {{ $kunde->id }} } ).done( function( data ) { $( '#msg' ).append( data );$('.alert').fadeOut(5000); } );" ></td>
                                <td>{{ $kp->navn }}</td>
                                <th>{{ $kp->telefon }}</th>
                                <th>{{ $kp->mobiltelefon }}</th>
                                <th>{{ $kp->email }}</th>
                                <td><a href="{{ url('/kunder/kontaktret/'.$kunde->id.'/'.$kp->id) }}">Ret</a></td>
                                <td><a href="{{ url('/kunder/kontaktslet/'.$kunde->id.'/'.$kp->id) }}">Fjern</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div>
                        <br>
                        <center>
                            <b>
                                <a href="{{ url("/kunder/kontaktopret/".$kunde->id) }}"> Tilføj kontaktperson</a>
                            </b>
                        </center>
                    </div>
                </div>
            </div>
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Tilbud</h3>
                </div>
                <div class="widget-content" style="overflow-x:auto;">
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                        <thead>
                            <tr>
                                <th>Titel</th>
                                <th>Oprettet</th>
                                <th>Seneste ændring</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if(count($tilbud) == 0)  
                            <tr>
                                <td colspan="4"><center><b>Du mangler at oprette et tilbud</b></center></td>
                            </tr>
                        @endif
                        @foreach($tilbud as $t)
                        <tr>
                        <td><a href="{{ url('/tilbud/ret/'.$t->id) }}"> {{ $t->titel }} </a></td>
                            <th>{{ date("j/n - Y",$t->tilbudoprettet) }}</th>
                            <th>{{ date("j/n - Y H:i:s",$t->tilbudrettet) }}</th>
                            <th>{{ $t->status }}</th>

                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div><br><center><b><a href="{{ URL('/tilbud/opret/'.$kunde->id) }}"> Opret tilbud</a></b></center></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Påmindelser</h3>
                </div>
                <div class="widget-content">
                    <ul class="alerts-list">
                        @if($fetchCompany->member_ship == "pro")
                            @if(count($paamindelser) == 0)
                                <li>
                                    <div class="alert alert-success alert-dismissable">
                                        <i class="icon-check-sign"></i> Du har ingen påmindelser.
                                    </div>
                                <li> 
                            @else
                                @foreach($paamindelser as $p)
                                    <li>
                                        <div class="alert alert-warning alert-dismissable">
                                            <u>{{ $p->status }}</u> - {{ date("d-m-Y",$p->tidspunkt) }} kl. {{ date("H:i:s",$p->tidspunkt) }}<br>
                                            @php echo nl2br($p->note) @endphp
                                            <br><center><b><a href="{{ url('/kunder/paamindelseret/'.$kunde->id.'/'.$p->id) }}"> Ret</a> - <a href="{{ url('/kunder/paamindelseslet/'.$kunde->id.'/'.$p->id) }}"> Slet</a></b></center>                             
                                        </div>
                                    </li>
                                @endforeach
                            @endif
                        @else
                            Du benytter en basis profil.<br>
                            <br>
                            Dagens påmindelser-funktionen er en del af CRM pakken og tilegnet Premium profiler.<br>
                            Funktionen tillader dig at oprette uendelige påmindelser på kunder & tilbud således du altid bliver gjort opmærksom på igangværende tilbud på forsiden når du logger ind.  <br>
                            Påmindelsesfunktionen sender også en direkte E-mail til dig dagen før for at påminde dig om næste dages opgaver.<br><br>

                            Kontakt Clebiz for mere information om Premium pakken <br><b><u>599,00 kr. eks moms pr mdr.</u></b>
                            <br><br>
                            <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>
                        @endif 
                    </ul>
                    <div><br><center><b><a href="{{ url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></b></center></div>                               
                </div>
            </div>
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Noter</h3>
                </div>
                <div class="widget-content">
                    <ul class="alerts-list">
                        @if($fetchCompany->member_ship == "pro")
                            @if(count($noter) == 0)
                                Du har ingen noter
                            @else 
                                @foreach($noter as $n)  
                                    <li>
                                        <div class="alert alert-info alert-dismissable">
                                            <u>{{ $n->aktivitet }}</u> - {{ date("d-m-Y",$n->tidspunkt) }} kl. {{ date("H:i:s",$n->tidspunkt) }}<br>
                                            @php echo  nl2br($n->notat) @endphp
                                            <br><center><b><a href="{{ url('/kunder/noteret/'.$kunde->id.'/'.$n->id) }}"> Ret</a> - <a href="{{ url('/kunder/noteslet/'.$kunde->id.'/'.$n->id) }}"> Slet</a></b></center>                                             
                                        </div>
                                    </li>
                                @endforeach 
                            @endif
                        @else
                            Du benytter en basis profil.<br>
                            <br>
                            Påmindelser-funktionen er en del af CRM pakken og tilegnet Premium profiler.<br>
                            Funktionen tillader dig at oprette uendelige noter på dine kunder således du altid har al historik omkring dine kunder & tilbud samlet et sted.<br>
                            Noterne er i dato orden og du kan altid se, hvornår noten er oprettet og af hvem i tilfælde af, at der er flere brugere tilknyttet din profil.<br><br>
                        
                            Kontakt Clebiz for mere information om Premium pakken <br><b><u>599,00 kr. eks moms pr mdr.</u></b>
                            <br><br>
                            <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>                          
                        @endif
                    </ul>
                    <div><br><center><b><a href="{{ url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></b></center></div>
                </div>
            </div>


        </div>
    </div>
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {
	if (!$("input[name='default']:checked").val()) {
       $('#default_1').prop('checked', true);
    }
});
</script>
@endsection
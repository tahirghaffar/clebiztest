@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/kunder') }}"> Se kunder</a></li>
        <li><a href="{{ secure_url('/kunder/opret') }}"> Opret kunde</a></li>
        <li class='current'><a href="{{ secure_url('/kunder/vis/'.$kunde->id) }}"> {{ $kunde->navn }}</a></li>

        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/rediger/'.$kunde->id) }}"> Ret {{  $kunde->navn }}</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/tilbud/opretnew/'.$kunde->id) }}"> Opret tilbud</a></li>
        <li style="margin-left: 20px"  class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}">
            <a  style="padding: 5px" class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}" href="{{ secure_url('/tilbud/vinduespolering/'.$kunde->id) }}">vinduespolering</a>
        </li>
        <li style="margin-left: 20px" class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}">
            <a style="padding: 5px" class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}" href="{{ secure_url('/tilbud/hovedrengoring/'.$kunde->id) }}">Hovedrengøring</a>
        </li>
        <li style="margin-left: 20px" class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}">
            <a style="padding: 5px" class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}" href="{{ secure_url('/tilbud/gulv/'.$kunde->id) }}">Gulv</a>
        </li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/kontaktopret/'.$kunde->id) }}"> Tilføj kontaktperson</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></li>
        <li style="margin-left: 20px"><a style="padding: 5px" href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></li>
        
        <li style="margin-left: 20px"><a style="padding: 45px 5px 5px 5px" href="{{ secure_url('/kunder/deaktiver/'.$kunde->id) }}" onclick="return confirm('Er du sikker på kunden skal deaktiveres?');"> Deaktiver {{  $kunde->navn }}</a></li>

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
                                <a href="{{ secure_url('/kunder/rediger/'.$kunde->id) }}"> Ret oplysninger</a>
                            </b>
                        </center>
                    </div>
                </div>
            </div>
            <!-- Luqmanarshad469@gmail.com -->
             <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i>vælg salgsbruger</h3>
                </div>
                <div class="widget-content">
                    <div id="msg2"></div>
                    
                    <div style="overflow-x:auto;">
                        @if(Auth::user()->role != 'salg' && Auth::user()->role != 'employee' )
                        <button id="unassignBtn" class="btn btn-warning">fravælg</button>
                        @endif
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">      
                        <thead>
                            <tr>
                                <th></th>
                                <th>Navn</th>
                                <th>Role</th>
                                <th>E-mail</th>
                                 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $medarbejder = DB::table('users')
                                ->join('users_metadata', 'users_metadata.user_id', '=', 'users.id')
                                ->join('users_companies', 'users_companies.user_id', '=', 'users.id')
                                ->leftJoin('kunder', function ($join) use ($kunde) {
                                    $join->on('kunder.salg_assign_user_idFk', '=', 'users.id')
                                        ->where('kunder.id', '=', $kunde->id);
                                })
                                ->where('users_companies.company_id', '=', $fetchCompany->id);

                                if(auth()->user()->role === 'salg'){
                                    $medarbejder = $medarbejder->where('users.id', '=', auth()->user()->id);
                                }

                            $medarbejder = $medarbejder
                                ->where('users.role', 'salg')
                                ->select(
                                    'users.default',
                                    'users.email',
                                    'users.password',
                                    'users.permissions',
                                    'users.status',
                                    'users.id',
                                    'users_metadata.first_name',
                                    'users_metadata.last_name',
                                    'users.role',
                                    'users.default2',
                                    'kunder.salg_assign_user_idFk',
                                    'kunder.user_idFk'
                                )
                                ->distinct()
                                ->get();
                            ?>
                            @if(count($medarbejder) == 0)
                            <tr>
                                <td colspan="7"><center><b>Du mangler at oprette en kontaktperson</b></center></td>
                            </tr>
                            @endif
                            <?php $i=0; ?>
                            @foreach($medarbejder as $kp) 
                            <?php  $i++;  ?>
                            <tr>
                               @if(Auth::user()->role != 'salg' && Auth::user()->role != 'employee' )
                                <td>
                            <input 
                                type="radio" 
                                name="default2" 
                                value="{{ $kp->id }}"
                                {{ ($kp->salg_assign_user_idFk == $kp->id || $kp->user_idFk == $kp->id) ? 'checked' : '' }}
                                onclick="assignCustomer({{ $kp->id }}, {{ $kunde->id }})"
                            >
                                </td>
                                @else
                                <td></td>
                                @endif
                                <td>{{ $kp->first_name.$kp->last_name ?? ''}}</td>
                                <th>{{ $kp->role ?? ''}}</th>
                                <th>{{ $kp->email ?? ''}}</th>
                                
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div>
                        <br>
                        <!-- <center>
                            <b>
                                <a href="{{ secure_url("/kunder/kontaktopret/".$kunde->id) }}"> Tilføj kontaktperson</a>
                            </b>
                        </center> -->
                    </div>
                </div>
            </div>
             <!-- end -->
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
                                https://app.clebiz.dk/indstillinger/sabakari -->
                                <!-- https://app.dk/indstillinger/sabakari -->
                                <td><input type="radio" name="default" id="default_{{ $i }}" <?php if($kp->default==1){ echo 'checked="checked"';  } ?> onclick="$.post( '{{ secure_url('/indstillinger/sabakari') }}', { id: {{ $kp->id  }}, cid: {{ $kunde->id }}, _token : '{{ csrf_token() }}' } ).done( function( data ) { $( '#msg' ).append( data );$('.alert').fadeOut(5000); } );" ></td>
                                <td>{{ $kp->navn }}</td>
                                <th>{{ $kp->telefon }}</th>
                                <th>{{ $kp->mobiltelefon }}</th>
                                <th>{{ $kp->email }}</th>
                                <td><a href="{{ secure_url('/kunder/kontaktret/'.$kunde->id.'/'.$kp->id) }}">Ret</a></td>
                                <td><a href="{{ secure_url('/kunder/kontaktslet/'.$kunde->id.'/'.$kp->id) }}" onclick="return confirm(`Er du sikker på, at du vil slettes?`);">Fjern</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div>
                        <br>
                        <center>
                            <b>
                                <a href="{{ secure_url("/kunder/kontaktopret/".$kunde->id) }}"> Tilføj kontaktperson</a>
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
                            @if($t->offer_name == 'vindues')
                                <td><a href="{{ secure_url('/tilbud/vinduespoleringretnew/'.$t->id) }}"> {{ $t->titel }} </a></td>
                            @elseif($t->offer_name == 'hoved')
                                <td><a href="{{ secure_url('/tilbud/hovedrengoringretnew/'.$t->id) }}"> {{ $t->titel }} </a></td>
                            @elseif($t->offer_name == 'gulv')
                                <td><a href="{{ secure_url('/tilbud/gulvretnew/'.$t->id) }}"> {{ $t->titel }} </a></td>
                            @else
                                <td><a href="{{ secure_url('/tilbud/ret/'.$t->id) }}"> {{ $t->titel }} </a></td>
                            @endif
                    
                            <th>{{ date("j/n - Y",$t->tilbudoprettet) }}</th>
                            <th>{{ date("j/n - Y H:i:s",$t->tilbudrettet) }}</th>
                            <th>{{ $t->status }}</th>

                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div><br><center><b><a href="{{ secure_url('/tilbud/opret/'.$kunde->id) }}" class="btn btn-primary"> Opret tilbud</a></b> <b><a href="{{ secure_url('/tilbud/vinduespolering/'.$kunde->id) }}" class="btn btn-primary">vinduespolering</a></b> 
                <b><a href="{{ secure_url('/tilbud/hovedrengoring/'.$kunde->id) }}" class="btn btn-primary">Hovedrengøring</a></b> <b><a href="{{ secure_url('/tilbud/gulv/'.$kunde->id) }}" class="btn btn-primary">Gulv</a></b></center></div>


                    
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
                        @if($fetchCompany->member_ship == "pro" || $fetchCompany->member_ship == "basis")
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
                                            <br><center><b><a href="{{ secure_url('/kunder/paamindelseret/'.$kunde->id.'/'.$p->id) }}"> Ret</a> - <a href="{{ secure_url('/kunder/paamindelseslet/'.$kunde->id.'/'.$p->id) }}" onclick="return confirm(`Er du sikker på, at du vil slettes?`);"> Slet</a></b></center>                             
                                        </div>
                                    </li>
                                @endforeach
                            @endif
                        @else
                            Du benytter en gratis profil.<br>
                            <br>
                            Dagens påmindelser-funktionen er en del af CRM-pakken og tilegnet Pro abonnement.<br>
                            Funktionen tillader dig at oprette uendelige påmindelser på kunder & tilbud således du altid bliver gjort opmærksom på igangværende tilbud på forsiden når du logger ind.  <br>
                            Påmindelsesfunktionen sender også en direkte E-mail til dig dagen før for at påminde dig om næste dages opgaver.<br><br>

                            Kontakt Clebiz for mere information om Pro abonnement <br><b><u>695,00 kr. eks moms pr mdr.</u></b>
                            <br><br>
                            <div class="row" style="margin-left: 0px;">
                                <div class="col">
                                    <a href="{{ secure_url('/kunder/subscribe') }}" class="col-md-4 btn btn-primary btn-lg">Opgrader til pro</a>
                                </div>
                            </div>
                            <br>
                            <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>
                        @endif 
                    </ul>
                    <div><br><center><b><a href="{{ secure_url('/kunder/paamindelseopret/'.$kunde->id) }}"> Tilføj påmindelse</a></b></center></div>                               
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
                                            <br><center><b><a href="{{ secure_url('/kunder/noteret/'.$kunde->id.'/'.$n->id) }}"> Ret</a> - <a href="{{ secure_url('/kunder/noteslet/'.$kunde->id.'/'.$n->id) }}" onclick="return confirm(`Er du sikker på, at du vil slettes?`);"> Slet</a></b></center>                                             
                                        </div>
                                    </li>
                                @endforeach 
                            @endif
                        @else
                            Du benytter en gratis profil.<br>
                            <br>
                            Noter-funktionen er en del af CRM-pakken og tilegnet Pro abonnement.<br>
                            Funktionen tillader dig at oprette uendelige noter på dine kunder således du altid har al historik omkring dine kunder & tilbud samlet et sted.<br>
                            Noterne er i dato orden og du kan altid se, hvornår noten er oprettet og af hvem i tilfælde af, at der er flere brugere tilknyttet din profil.<br><br>
                        
                            Kontakt Clebiz for mere information om Pro abonnement <br><b><u>695,00 kr. eks moms pr mdr.</u></b>
                            <br><br>
                            <div class="row" style="margin-left: 0px;">
                                <div class="col">
                                    <a href="{{ secure_url('/kunder/subscribe') }}" class="col-md-4 btn btn-primary btn-lg">Opgrader til pro</a>
                                </div>
                            </div>
                            <br>
                            <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i>                          
                        @endif
                    </ul>
                    <div><br><center><b><a href="{{ secure_url('/kunder/noteopret/'.$kunde->id) }}"> Tilføj note</a></b></center></div>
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
<script>
function assignCustomer(userId, kundeId) {
    $.post('{{ secure_url("/assign/customer") }}', {
        id: userId,
        cid: kundeId,
        _token: '{{ csrf_token() }}'
    }).done(function(data) {
        $('#msg2').append(data);
        $('.alert').fadeOut(5000);
    });
}

// Unassign button
$('#unassignBtn').on('click', function() {
    $.post('{{ secure_url("/assign/customer") }}', {
        id: null,           // null = unassign
        cid: {{ $kunde->id }},
        _token: '{{ csrf_token() }}'
    }).done(function(data) {
        $('#msg2').append(data);
        $('.alert').fadeOut(5000);

        // Uncheck all radios
        $('input[name="default2"]').prop('checked', false);
    });
});
</script>
@endsection
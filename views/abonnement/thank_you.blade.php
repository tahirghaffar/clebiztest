@extends('layouts.oldtemplate')
@section('content')
<style>
.table_offer{
    font-size: 14px;
}
.table_offer tr td, .table_offer tr th{
    padding: 5px;
}
.main-content{
    min-height: 1080px !important;
}
</style>
<div class="side">
    <div class="sidebar-wrapper">
        @include('layouts.oldtemplate.sidebar')
    </div>
    <div class="sub-sidebar-wrapper">
        <ul>
            <li><a href="{{ secure_url('/abonnement') }}"> Betalingshistorik</a></li>
            <li><a href="{{ secure_url('/kunder/subscribe') }}"> Abonnement</a></li>
            {{-- @if($fetchCompany->member_ship != 'basis') --}}
            <li class='current'><a href="{{ secure_url('/product') }}">Moduler </a></li>
            {{-- @else 
            <li class='current'><a href="{{ secure_url('/kunder/subscribe/3') }}">Moduler </a></li>
            @endif --}}
        </ul>
    </div>        
</div>
<div class="main-content" style="height:100% !important;">
@if($p_id == 's1')
    <h4>clebiz PRO</h4>
    <h2>TAK fordi du opgraderede til PRO abonnement</h2>
    <div class="row">
        <div class="col-md-12">
            Nu får du nytte af alle PRO funktionerne. Se listen over alle funktionerne her:<br><br>
            <table class="table_offer">
                <tr> <th> Tilbudsberegning </th> </tr>
                <tr> <td>&nbsp;&nbsp; – Ubegrænset tilbud </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Kalkulationssystem </td> </tr>
                <tr> 
                <td>&nbsp;&nbsp; – Ret og redigere i tekster under kalkuleberegninger </td> </tr>
                <tr>
                <td>&nbsp;&nbsp; – Indeksregulering </td>
                </tr>
                <tr>
                <td>&nbsp;&nbsp; – Mulighed for tilkøb af specialproducerede tilbudsskabeloner </td>
                </tr>

                <tr> <th> Kundekartotek </th> </tr>
                <tr> <td>&nbsp;&nbsp; – Ubegrænset antal kunder </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Kundehistorik </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Kundenotater </td> </tr>

                <tr> <th> Kalenderfunktion </th> </tr>
                <tr> <td>&nbsp;&nbsp; – Påmindelsesfunktion </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Påmindelse per e-mail </td> </tr>

                <tr> <th> Dokumentsammenfletning </th> </tr>
                <tr> <td>&nbsp;&nbsp; – Personificer egne dokumenter </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Upload af egne dokumenter </td> </tr>
                <tr> <td></td> </tr>

                <tr> <th> Mulighed for tilkøb af moduler </th> </tr>
                <tr> <td>&nbsp;&nbsp; – Oversættelsesmodul </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Nøgletalsmodul </td> </tr>
                <tr> <td>&nbsp;&nbsp; – Tilbud på flere afdelinger - kædeformat </td> </tr>
                <tr> <td></td> </tr>
            </table><br>
            Noget du ønsker at tilføje til listen? Kontakt os gerne, hvis du har ideer til hvordan vi kan gøre clebiz bedre for dig som kunde, så hører vi gerne fra dig.<br><br>
            Betalingen vil automatisk blive trukket kvartalsvis via det tilknyttede betalingskort.<br><br>
            <b>Her er dine kontooplysninger:</b> <br>
            <b>Abonnementstype:</b> PRO ubegrænset tilbudsgivning<br>
            <b>Virksomhedsnavn:</b> <?php echo $fetchCompany->c_name; ?><br>
            <b>Tilmeldte emailadr.:</b> <?php echo $fetchCompany->c_email; ?><br><br>
            TAK FORDI DU VALGTE CLEBIZ<br>
            til professionel, hurtig, effektiv og præcis tilbudsberegning.<br><br>
            God fornøjelse. <br><br>
        </div>
    </div>
@elseif($p_id == 'p1')
    <h2>TAK fordi du har købt en ENKELT TILBUDSGIVNING</h2>
    <div class="row">
        <div class="col-md-12">
            Her vil du opleve de fordele der er ved at bruge clebiz lige netop til din tilbudsberegning. Denne løsning er optimal for dig der kun laver tilbud i ny og næ, og derfor ikke har mange kunder at holde styr på.<br><br>
            Prøv vores KLIPPEKORT hvor du får 10 stk. tilbud til brug i løbet af 12 mdr. til en pris på 149,- kr. pr. stk. eks. moms.<br><br>
            Er du nysgerrig på hvad clebiz ellers har at byde på, har vi også en PRO abonnement løsning, med endnu flere professionelle funktioner, såsom CRM kundenotater, ubegrænset tilbudsgivning, opret personlige skabeloner, og tilføje samt sammenflet egne dokumenter og bilag ind i tilbuddet, og kalenderpåmindelser om kundeaftaler mm. til en samlet pris på 895,- kr. pr. md. eks. moms.<br><br>
            TAK FORDI DU VALGTE CLEBIZ<br>
            til professionel, hurtig, effektiv og præcis tilbudsberegning.<br>
            God fornøjelse.<br><br>
        </div>
    </div>
@elseif($p_id == 'p2')
    <h2>TAK fordi du valgte vores KLIPPEKORT med 10 stk</h2>
    <div class="row">
        <div class="col-md-12">
            Tilbudsgivninger til brug i løbet af 12 mdr. Du opnår herved en mærkbar besparelse pr. tilbud du laver.<br><br>
            Vil du spare endnu mere, og samtidig få adgang til flere professionelle funktioner, er du velkommen til at tage et kig på vores PRO abonnement, som er til dig der virkelig gerne vil sætte gang i væksten af din kundeportefølje.<br><br>
            Prøv det og oplev fordelene – det kan afmeldes kvartalsvis. Se mere under vores betingelser her:<br>
            http://clebiz.dk/betingelser/ <br><br>
            TAK FORDI DU VALGTE CLEBIZ<br>
            til professionel, hurtig, effektiv og præcis tilbudsberegning. <br><br>
            God fornøjelse.<br><br>
        </div>
    </div>
@elseif($p_id == 'us1')
    <div class="row">
        <h2>Din clebiz pro abonnement er hermed blevet nedgraderet til gratis profil</h2> 
        <div class="col-md-12">
            Har du nogle spørgsmål, så tøv ikke med at kontakte vores support på chat via hjemmesiden, eller på [mail send to]: support@clecoconsult.dk<br>
            I vores supportcenter finder du demovideoer over de alle funktioner (inkl. PRO funktioner):<br>http://clebiz.dk/category/support/ <br><br>
            TAK FORDI DU VALGTE CLEBIZ<br>
            til professionel, hurtig, effektiv og præcis tilbudsberegning.<br><br>
            God fornøjelse.<br><br>                
        </div>
    </div>
@elseif($p_id == 'us_prod')
    <div class="row">
       <!--  <h2>Tak for dit køb</h2> --> 
       <?php 
       if($prodtype == 'prod_translation')
       {
            $product = 'oversættelse'; 
       }
       elseif($prodtype == 'prod_updated_feature')
       {
            $product = 'nøgletalsfunktion';
       }
       else
       {
            $product = 'kædekunder';
       }

       ?>
        <h2 style="margin-left:15px;">Annuller {{$product}} moduler</h2>
        <div class="col-md-12">
            Dit {{$product}} opsiges den dato: <b>{{$canceldate}}</b><br/>
            Har du nogen spørgsmål kan du altid kontakte os på <a href="https://clebiz.dk/support/" target="_blank">https://clebiz.dk/support/</a>.
        </div>
    </div>
@elseif($p_id == 'prod1')
    <div class="row">
        <h2>Tak for dit køb</h2> 
        <div class="col-md-12">
            Du har nu adgang til oversættelse.<br/>
            Har du nogen spørgsmål kan du altid kontakte os på <a href="https://clebiz.dk/support/" target="_blank">https://clebiz.dk/support/</a>.
        </div>
    </div>
@elseif($p_id == 'prod2')
    <div class="row">
        <h2>Tak for dit køb</h2> 
        <div class="col-md-12">
            Du har nu adgang til nøgletal funktion.<br/>
            Har du nogen spørgsmål kan du altid kontakte os på <a href="https://clebiz.dk/support/" target="_blank">https://clebiz.dk/support/</a>.
        </div>
    </div>
@elseif($p_id == 'prod3')
    <div class="row">
        <h2>Tak for dit køb</h2> 
        <div class="col-md-12">
            Du har nu adgang til kædeaftaler.<br/>
            Har du nogen spørgsmål kan du altid kontakte os på <a href="https://clebiz.dk/support/" target="_blank">https://clebiz.dk/support/</a> .
        </div>
    </div>
@else 
    <h2>Tak skal du have</h2>
    @include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-12">

        </div>
    </div>
@endif
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
@endsection
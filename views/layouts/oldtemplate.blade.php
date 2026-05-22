
<!-- saved from url=(0052)https://app.clebiz.dk/dashboard -->
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style type="text/css">
      .jqstooltip { 
                    position: absolute;
                    left: 0px;
                    top: 0px;
                    visibility: hidden;
                    background: rgb(0, 0, 0) transparent;
                    background-color: rgba(0,0,0,0.6);
                    filter:progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000);
                    -ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000)";
                    color: white;
                    font: 10px arial, san serif;
                    text-align: left;
                    white-space: nowrap;
                    padding: 5px;
                    border: 1px solid white;
                    z-index: 10000;
                  }
      .jqsfield { 
                  color: white;
                  font: 10px arial, san serif;
                  text-align: left;
                }
    </style>
  </head>
    <body style="display: block;" cz-shortcut-listen="true">




  
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    
  
    <link rel="stylesheet" href="{{ asset('/assets_old/page/css/b7fdc65bf39ca5aa7c146814f889de3a.css')}}">
  
    <link href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,700|Open+Sans:400,700,300|Roboto:100,300,400,700|Roboto+Condensed:300,400,700" rel="stylesheet" type="text/css">
    <link href="{{ asset('/assets_old/page/css/style.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('/assets_old/css/daterangepicker-bs3.css')}}">
    <link href="{{ asset('/assets_old/page/img/favicon.ico')}}" rel="shortcut icon">
    <link href="{{ asset('/assets_old/page/img/apple-touch-icon.png')}}" rel="apple-touch-icon">
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      @javascript html5shiv respond.min
    <![endif]-->
    @php

      $show_reg_popup_tgh = false;

      if($fetchCompany->c_name=='' || $fetchCompany->c_cvr=='' || $fetchCompany->c_adress=='' ||
      $fetchCompany->c_zip=='' || $fetchCompany->c_city=='' || $fetchCompany->c_phone=='' ) {
        $show_reg_popup_tgh = true;
      }

    @endphp

    @if($show_reg_popup_tgh || is_null(Auth::user()->istermaccepted) || Auth::user()->istermaccepted == 0)
      <link href="https://fonts.googleapis.com/css?family=Maven+Pro:400,500,700" rel="stylesheet">
      <link rel="stylesheet" href="{{ secure_url('/_assets/css/ui-lightness/jquery-ui-1.9.2.custom.css') }}">
    @endif
      <style>
      .main-content
  {
  min-height: 100%
  }
  form.widget-content
  {
    border-radius: 6px 6px 6px 6px !important;
    border-top: 1px solid #c6c6c6 !important;
  }
  .form-control, .input-group
    {
      margin-bottom: 5px;
    }
    .user-name-w{ color: #fff; }
    .page-header .header-links a.header-link{ color: #fff !important; }
    </style>
  
  <title>{{ Config::get('app.APP_NAME') }}</title>
  
  
  
  
  
   
  <div class="all-wrapper fixed-header left-menu">
    <div class="page-header">
    <div class="header-links right-menu">
      
  
      <div class="dropdown" style="display: inline-block; float:left;">
        <a href="#" class="header-link clearfix" data-toggle="dropdown">
         
          <div class="user-name-w">
            <span style="margin:-10px">
            @if(Auth::user()->name)
    <b>{{ Auth::user()->name }}</b>
            @else
                <b>{{ \DB::table('users')->where('id', request()->route('id'))->value('name') }}</b>
            @endif @ 
            @if(!empty($fetchCompany->c_name))
              {{ $fetchCompany->c_name }} 
            @elseif(!empty($company_info->c_name))
            {{ $company_info->c_name  }} 
            @endif
            </span>
            <span style="margin:10px">
            <i class="icon-caret-down"></i>
            </span>
          </div>
        </a>
        <ul class="dropdown-menu">
          <li><a href="{{ secure_url('/indstillinger') }}">
            @if(!empty($fetchCompany->c_name))
              {{ $fetchCompany->c_name }}  
            @elseif(!empty($company_info->c_name))
              {{ $company_info->c_name  }} 
            @endif  indstillinger</a></li>
          <li><a href="{{ secure_url('/profil') }}">Din profil</a></li>
          <li><a href="{{ secure_url('/abonnement') }}">Dit abonnement</a></li>
          <li>
            <a href="{{ secure_url('/logout') }}">{{ __('Log ud') }}</a>
          </li>
        </ul></div>
       @if(!empty($fetchCompany->member_ship) && $fetchCompany->member_ship != "pro")
      <div style="display: block; float: right; margin-top: 10px; margin-right: 10px;">
        <a href="{{ secure_url('/kunder/subscribe') }}" class="col-md-12 btn btn-primary btn-lg">Opgrader til pro</a>
      </div>
      @endif
    </div>
    <a class="logo hidden-xs" href="{{ secure_url('/home') }}"><!--<i class="icon-rocket"></i>--><img src="{{ asset('/assets_old/page/img/clebiz6060.png')}}"></a>
    <a class="menu-toggler" href="#" style="padding-top:10px; padding-bottom: 10px"><i class="icon-reorder"></i></a>
  <h1>{{ $mainheading }}</h1>
  </div>

@if( is_null(Auth::user()->istermaccepted) || Auth::user()->istermaccepted == 0)

    <div style="background-color:#000; opacity: 0.5; top: 0; bottom: 0; left: 0; right: 0; width: 100%; height: 100%; z-index: 9998; position: fixed;"></div>
    <div style="background-color:#f3f3f3;padding:15px;position:absolute;top:calc(100%/2 - 250px);left:calc(100%/2 - 450px);z-index:9999;width:900px;height:500px;">
        <style>
            h1 { font-size:16px; font-weight: bold; font-family: 'Maven Pro', sans-serif; }
            h2 { font-size:14px; font-weight: bold; font-family: 'Maven Pro', sans-serif; }
            p { font-family: 'Maven Pro', sans-serif;}
            label { font-weight: 300; font-family: 'Maven Pro', sans-serif; color: #37b1cf; margin: 20px 0px;}
            .terms-scroll::-webkit-scrollbar { width: 10px;}
            .terms-scroll::-webkit-scrollbar-track { box-shadow: inset 0 0 5px #ccc; border-radius: 5px; }
            .terms-scroll::-webkit-scrollbar-thumb { background: #ccc; border-radius: 5px; }
            .terms-scroll::-webkit-scrollbar-thumb:hover { background: #b3b3b3; }
        </style>
        <form action="{{ secure_url('/acceptterms') }}" method="post">
            @csrf
            @method('post')
        <div class="terms-scroll" style="width:100%;height:378px;overflow: scroll;overflow-x: hidden;color:#37b1cf;">
            <h1>Betingelser</h1>
            <h2 class="hs4">Abonnementets tiltr&aelig;delse</h2>
            <p>Abonnementsvilk&aring;rene (herefter &rdquo;Vilk&aring;rene&rdquo;) tiltr&aelig;des ved at afkrydse &rdquo;Jeg har l&aelig;st og accepterer abonnementsvilk&aring;rene&rdquo; p&aring; bestillingsformularen&nbsp;og g&aelig;lder mellem Cleco Consult ApS, CVR-nummer 32782892, (herefter &rdquo;clebiz&rdquo;) og kunden, som tiltr&aelig;der Vilk&aring;rene, (herefter &rdquo;Kunden&rdquo;).</p>
            <h2 class="hs5 ptn mtl">Abonnementets varighed &amp; oph&oslash;r</h2>
            <p>Abonnementet tr&aelig;der i kraft ved bestilling og tegnes for et kalenderkvartal ad gangen.<br />Aftalen kan ikke opsiges for en allerede tegnet abonnementsperiode.&nbsp;</p>
            <p>Opsiges abonnementet ikke inden udgangen af et kalenderkvartal, betragtes det som forl&aelig;nget med f&oslash;lende kvartal.</p>
            <p><br />Benytter Kunden clebiz Applikationen i strid med aftalen, herunder Vilk&aring;rene, eller p&aring; anden m&aring;de, som m&aring; anses som retsstridig, er clebiz berettiget til at oph&aelig;ve aftalen uden varsel.<br /><br />Efter bestilling er der en 14 dages fortrydelsesret i forhold til g&aelig;ldende lovgivning.</p>
            <h2 class="hs5 pts mtl">Abonnementets anvendelse &amp; omfang</h2>
            <p>Abonnementet giver brugsret til clebiz &nbsp;og de valgte till&aelig;gsmoduler for Applikationen.&nbsp;<br /><br />Anvendelse af abonnementet g&aelig;lder for den juridiske enhed, der har oprettet abonnementet, og abonnementet m&aring; ikke benyttes af eller til udarbejdelse for andre.</p>
            <h2 class="hs5 pts mtl">Betalingsbetingelser og fakturering</h2>
            <p>Betalingsbetingelser er 8 dage netto fra fakturadato.&nbsp;<br />F&oslash;rste faktureringsperiode l&oslash;ber fra bestillingsdatoen til udgangen af et kalenderkvartal. Herefter faktureres kvartalsvis forud.&nbsp;</p>
            <p>Betales abonnementet ikke rettidigt, sendes rykker 1 uden gebyr 6 dage efter forfaldsdato for fakturaen. Betales abonnementet fortsat ikke, sendes 5 dage senere rykker 2 med gebyr p&aring; kr. 150,00.&nbsp;<br /><br />Er betalingen fortsat ikke modtaget 5 dage efter rykker 2, lukkes adgang for clebiz Applikationen.<br /><br /> Ved genåbning af clebiz Applikationen opkræves et genåbningsgebyr på 499,00,- medmindre abonnementet er blevet ophævet.<br /><br />Kunden accepterer, at fakturaer, rykkere samt andet skriv/korrespondance sendes pr. e-mail til den af Kunden opgivne e-mail-adresse.</p>
            <h2 class="hs5 pts mtl">Kundes data</h2>
            <p>Kunden ejer alle data i Applikationen. som Kunden selv har indtastet.&nbsp;<br />Ved oph&oslash;r af aftale, er Kunden frit stillet til at downloade/hente alle de indtastet informationer til eget arkiv.</p>
            <p><br />Alle Kundens data opbevares i et kvartal svarende til 90 dage efter aftalens oph&oslash;r. Herfeter er det ikke l&aelig;ngere clebiz&acute;s ansvar at opbevare data for Kunden.<br /><br /></p>
            <h2 class="hs5 pts mtl">Driftsstabilitet</h2>
            <p>clebiz tilstr&aelig;ber p&aring; alle tidspunkter at have den h&oslash;jst mulig driftsstabilitet.<br />clebiz er dog uden anvsar ved driftsforstyrrelser for&aring;rsaget af faktorer uden for vores kontrol s&aring;som str&oslash;msvigt, ADSL-forbindelser, tele kommunikations forbindelser og eller lignende forhold.&nbsp;</p>
            <p>clebiz tilstr&aelig;ber i alle tilf&aelig;lde at genskabe en normal drift af Applikationen hurtigst muligt.<br /><br /></p>
            <h2 class="hs5 pts mtl">Vedligeholdelse&nbsp;</h2>
            <p>clebiz har ret til l&oslash;bende at foretage sotfwareopdateringer, opdatering af it udstyr og forbedringer.&nbsp;<br /><br />I s&aring;danne situationer kan clebiz v&aelig;re n&oslash;dsaget til midlertidigt at afbryde adgangen til clebiz Applikationen. S&aring;danne afbrydelser vil fortrinsvis blive placeret i tidsrummet kl. 24.00-06.00. Skulle det blive n&oslash;dvendigt at afbryde adgangen til clebiz Applikationen uden for det n&aelig;vnte tidsrum, vil dette blive varslet forinden.<br /><br />clebiz er ikke ansvarlig for afbrydelser i tidsrummet kl. 24.00-06.00 og foruden hellere ikke i andre tidsrum ansvarlig for afbrydelser, forudsat de er varslet forinden.<br /><br /></p>
            <h2 class="hs5 pts mtl">Prisstigninger&nbsp;</h2>
            <p>clebiz varsler alle prisstigninger med en 3 m&aring;neders varsel svarende til 90 dage.</p>
            <p>&nbsp;</p>
            <h2 class="hs5 pts mtl">Rettigheder</h2>
            <p>clebiz Applikationen er ophavsretligt beskyttet og tilh&oslash;rer kun Cleco Consult ApS.</p>
            <p>clebiz har ret til at overdrage sine rettigheder og forpligtelser efter denne aftale til et selskab, der kontrolleres af Cleco Consult ApS eller et med Cleco Consult ApS koncernforbundet selskab. Herudover kan rettigheder og forpligtelser if&oslash;lge denne aftale ikke overdrages til tredjemand uden den anden parts forudg&aring;ende skriftlige samtykke.<br /><strong><br /></strong></p>
            <h2 class="hs5 pts mtl">Cleco Consult ApS&acute;s ansvar</h2>
            <p class="bs">Cleco Consult ApS kan ikke holdes ansvarlig for tab, der er opst&aring;et som f&oslash;lge af simpel uagtsomhed.</p>
            <p class="bs">Cleco Consult ApS er ikke ansvarlig for de tredjepartsl&oslash;sninger, der er tilg&aelig;ngelige og/eller interagerer med clebiz Applikationen. Cleco Consult ApS kan s&aring;ledes ikke holdes ansvarlig for rigtigheden, fuldst&aelig;ndigheden, kvaliteten og p&aring;lideligheden af informationerne og heller ikke resultaterne, som opn&aring;s gennem disse tredjepartsl&oslash;sninger. Tilsvarende kan Cleco Consult ApS ikke holdes ansvarlig for tredjepartsl&oslash;sningernes tilg&aelig;ngelighed, sikkerhed eller funktionalitet, herunder for mulige skader og/eller tab for&aring;rsaget af tredjepartsl&oslash;sninger.</p>
            <p class="bs">Cleco Consult ApS er ikke ansvarlig for driftstab, f&oslash;lgeskader eller andre indirekte tab, og ansvaret er bel&oslash;bsm&aelig;ssigt begr&aelig;nset til Kundens betaling i 12 m&aring;neder f&oslash;r det ansvarsp&aring;dragende forholds indtr&aelig;den, dog i alle tilf&aelig;lde maks. kr. 10.000.</p>
            <p>&nbsp;</p>
            <h2 class="hs5 pts mtl">Datasikkerhed &amp; tavshedspligt</h2>
            <p>Cleco Consult ApS har tavshedspligt om alle informationer, clebiz m&aring;tte komme i besiddelse af om Kunden, og er ikke berettiget til at videregive s&aring;danne informationer til tredjemand, medmindre dette sker efter accept fra Kunden.&nbsp;<br /><br /></p>
            <h2 class="hs5 pts mtl">Tvister</h2>
            <p>Enhver tvist, der udspringer af aftalen, skal anl&aelig;gges ved Byretten i Odense som f&oslash;rste instans og behandles efter dansk ret.</p>
        </div>
        <div>
            <label>
                <input type="checkbox" id="chk-accept" name="accept" value="1" >
                Jeg accepterer betingelserne
            </label>
        </div>

        <input type="submit" id="btn-accept" value="Accepter" class="btn btn-primary" style="width:120px;">
        </form>
    </div>

    <script type="text/javascript">
        document.getElementById("btn-accept").disabled = true;
        document.getElementById("chk-accept").addEventListener("change", function(e){
            console.log(e.target.checked);
            if(e.target.checked == true){
                document.getElementById("btn-accept").disabled = false;
            } else {
                document.getElementById("btn-accept").disabled = true;
            }

        });
    </script>


@endif


    @if($show_reg_popup_tgh)
      <div style="background-color:#000; opacity: 0.5; top: 0; bottom: 0; left: 0; right: 0; width: 100%; height: 100%; z-index: 9998; position: fixed;"></div>
      <div style="background-color:#fff; border: 1px solid #ccc; position: absolute; top:calc(100%/2 - 333px); left:calc(100%/2 - 212px); border-radius: 5px; z-index: 9999; background-color: #fefefe;">
        <!-- POPUP MODAL REGISTRATION COMPLETION -->
        <style>
          .row, .form-group{
            width: 100%;
          }
          .col-6{
            width: 50%;
          }
          .fl {
            float: left;
          }
          .form-group label, .customInputText {
            font-weight: 300 !important;
            font-family: "Maven Pro";
            font-size: 1.14em;
          }
          .brand-color, #cvr_error {
            font-weight: 300 !important;
            font-family: "Maven Pro";
          }
          .error{
            color: #f00;
          }
          .btn-block {
            border-radius: 50px;
            background: rgba(248,177,51,1);
            padding: 10px 30px;
            font-family: "Maven Pro";
            font-size: 1.05em !important;
          }
        </style>
        <div id="opretbox2" style="padding: 15px;">
          <div>&nbsp;</div>
          <p class="text-center h4 mt-4 mb-3 brand-color" style="line-height: 23px;">
            <img src="http://clebiz.dk/wp-content/themes/clebiz-child/img/logo.svg" class="d-inline-block align-center mb-3" width="auto" height="28">
            <br><br>
            Sidste skridt - udfyld nedenst&aring;ende oplysninger<br>for at aktiver din gratis konto<br>
            (
            @if(!empty($fetchCompany->c_email))
              {{ $fetchCompany->c_email }}
            @elseif(!empty($company_info->c_email))
              {{ $company_info->c_email  }}
            @endif
            )
          </p>

          <form method="post" role="form" action="{{ secure_url('/finish') }}" name="form_bestilcleco_send_frontend" id="form_bestilcleco_send_frontend" novalidate="novalidate">
            @csrf
            <div class="form-group">
              <label for="frmCVR">CVR nr.</label>
              <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmCVR" name="frmCVR" placeholder="CVR nr." value="{{ $fetchCompany->c_cvr }}" required></div>
              <span style="color:red; font-size:14px;"></span>
              <span style="color:red; font-size:14px;" id="frmCvrlive"></span>
              <input type="hidden" id="cvr_ok" name="cvr_ok">
              <span style="color: red; display: none;" id="cvr_error"></span>
            </div>

            <div class="form-group">
              <label for="frmVirknavn">Virksomhedsnavn</label>
              <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmVirknavn" name="frmVirknavn" placeholder="virksomhedsnavn" value="{{ $fetchCompany->c_name }}" required></div>
            </div>

            <div class="form-group">
              <label for="frmAdresse">Adresse</label>
              <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmAdresse" name="frmAdresse" placeholder="virksomhedsadressen" value="{{ $fetchCompany->c_adress }}" required></div>
            </div>


            <div class="form-group" style="overflow: hidden;">
              <div class="col-6 fl" style="padding-right: 15px;">
                <label for="frmPostnr">Postnummer</label>
                <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmPostnr" name="frmPostnr" placeholder="postnummer" value="{{ $fetchCompany->c_zip }}" required></div>
              </div>
              <div class="col-6 fl" style="padding-left: 15px;">
                <label for="frmBy">By</label>
                <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmBy" name="frmBy" placeholder="by" value="{{ $fetchCompany->c_city }}" required></div>
              </div>

            </div>

            <div class="form-group">
              <label for="frmTlf">Telefon nr.</label>
              <div class="errorWrapper"><input type="text" class="customInputText form-control" id="frmTlf" name="frmTlf" placeholder="dit telefonnummer" value="{{ $fetchCompany->c_phone }}" required></div>
            </div>
            <div>&nbsp;</div>

            <div class="form-group mb-0 mt-3">
              <button type="submit" class="btn btn-action btn-block" id="btnSubmitRegister">Aktiver konto</button>
            </div>

          </form>
        </div>
        <!-- POPUP MODAL REGISTRATION COMPLETION -->
      </div>
    @endif

  @yield('content')

  </div>
  
  
  <script src="{{ asset('/assets_old/page/js1/jquery.min.js')}}"></script>
  <script type="text/javascript" src="{{ asset('/assets_old/page/js1/validate.js')}}"></script>
  <script src="{{ asset('/assets_old/page/js1/jquery-ui-1.9.2.custom.min.js')}}"></script>
  <script src="{{ asset('/assets_old/page/js/c81813dd5f2238060c9ddecda9683907.js')}}"></script>
  <script src="{{ asset('/assets_old/page/js/bootstrap.js')}}"></script>
  <!--<script src='https://app.clebiz.dk/jquery-cookie.js'></script>
  <script src='https://app.clebiz.dk/sayt.jquery.js'></script>-->
  <script src="{{ asset('/assets_old/page/js/json2.js')}}"></script>
  <script src="{{ asset('/assets_old/page/js/jquery.dumbformstate-1.0.1.js')}}"></script>
  
  <script src="{{ asset('/datatablefiles/jquery.dataTables.min.js')}}"></script>
 
  <script src="{{ asset('/datatablefiles/dataTables.bootstrap.min.js')}}"></script>
  <script src="{{ asset('/datatablefiles/dataTables.buttons.min.js')}}"></script>

  <script src="{{ asset('/datatablefiles/buttons.bootstrap.min.js')}}"></script>
  <script src="{{ asset('/datatablefiles/buttons.html5.min.js')}}"></script>
 
  
  
    <script>
      jQuery.extend(jQuery.validator.messages, {
    required: "Dette felt er påkrævet.",
    maxlength: jQuery.validator.format("Indtast højst {0} tegn."),
    minlength: jQuery.validator.format("Indtast mindst {0} tegn."),
    rangelength: jQuery.validator.format("Indtast mindst {0} og højst {1} tegn."),
    email: "Indtast en gyldig email-adresse.",
    url: "Indtast en gyldig URL.",
    date: "Indtast en gyldig dato.",
    number: "Indtast et tal.",
    digits: "Indtast kun cifre.",
    equalTo: "Indtast den samme værdi igen.",
    range: jQuery.validator.format("Angiv en værdi mellem {0} og {1}."),
    max: jQuery.validator.format("Angiv en værdi der højst er {0}."),
    min: jQuery.validator.format("Angiv en værdi der mindst er {0}."),
    creditcard: "Indtast et gyldigt kreditkortnummer."
  });
    </script>
      <script type="text/javascript">
  
  $(function() { $('body').hide().show(); });
  </script>
  
  <script type="text/javascript">
  
  $(function() { $('body').hide().show(); });



  @if($show_reg_popup_tgh)

  $("#form_bestilcleco_send_frontend").validate({
      rules: {
          frmVirknavn: {
              required: true
          },
          frmCVR: {
              required: true,
              number: true,
              minlength: 8
          },
          frmAdresse: {
              required: true
          },
          frmPostnr: {
              required: true,
              number: true,
              minlength: 1,
              maxlength: 4
          },
          frmBy: {
              required: true
          },
          frmTlf: {
              required: true,
              number: true
          }
      },
      messages: {

      }
  });


  $("#cvr_error").hide();
  $("#cvr_success_img").hide();

  $("#frmCVR").blur(function (e) {

      $("#cvr_error").hide();
      $("#cvr_success_img").hide();
      $("#btnSubmitRegister").attr('disabled', 'disabled');
      $("#frmVirknavn").val('');
      $("#frmAdresse").val('');
      $("#frmPostnr").val('');
      $("#frmBy").val('');
      $("#frmEmail").val('');
      $("#frmTlf").val('');


      var cvr = $(this).val();

      if(cvr.length == 8) {

          //$.getJSON("https://clebiz.dk/quickbar/infov2.php?search="+cvr+"&country=dk", function(data){
          //$.getJSON("https://app.clebiz.dk/info.php?search="+cvr+"&country=dk", function(data){
          $.getJSON("{{ secure_url('/cvrinfo') }}/"+cvr+"?country=dk&skip={{ $fetchCompany->c_email }}", function(data){
              //$.get("/", function(data){

              //var data = {};
              //data.name = 'tgh';
              //$("#btnSubmitRegister").attr('disabled', false);    // it should be deleted in production environment
              //console.log(typeof data);

              if(typeof data == 'object') {

                  if( data.name && (typeof data.name != 'undefined') ) {

                      $("#frmVirknavn").val(data.name);

                      if(data.zipcode)
                          $("#frmPostnr").val(data.zipcode);

                      if(data.address && data.city)
                          $("#frmAdresse").val(data.address+", "+data.city);

                      if(data.city)
                          $("#frmBy").val(data.city);

                      if(data.email){
                          if(!$("#frmEmail").val()) {
                              $("#frmEmail").val(data.email);
                          }
                      }

                      if(data.phone)
                          $("#frmTlf").val(data.phone);

                      $('#cvr_success_img').show();
                      $('#cvr_error').hide();
                      $("#btnSubmitRegister").attr('disabled', false);

                  } else if( data.error ) {

                      $('#cvr_success_img').hide();
                      var err_str = '';
                      if(data.error == "NOT_FOUND")
                          err_str = 'Virksomheden CVR er ikke gyldig';
                      else
                          err_str = data.error;
                      $('#cvr_error').html(err_str);
                      $('#cvr_error').show();

                  } else {

                      $('#cvr_success_img').hide();
                      $('#cvr_error').html('Virksomheden CVR er ikke gyldig');
                      $('#cvr_error').show();
                  }
              } else {

                  $('#cvr_success_img').hide();
                  $('#cvr_error').html('Virksomheden CVR er ikke gyldig');
                  $('#cvr_error').show();

              }
          }).fail(function(jqXHR, textStatus, errorThrown) {
              $('#cvr_success_img').hide();
              $('#cvr_error').html('Virksomheden CVR er ikke gyldig');
              $('#cvr_error').show();

          });
      } else {

          $('#cvr_success_img').hide();
          $('#cvr_error').html('Virksomheden CVR er ikke gyldig');
          $('#cvr_error').show();
      }

  });

  @endif
  
  function validate(form1) { 
  
  if(!form1.cbIsAccepted.checked)
  {
   alert("Tjek venligst vilkår og betingelser");
   return false;  
   }
  return true;
  }
  
  </script>
  
  
  </body></html>
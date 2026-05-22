@extends('layouts.oldtemplate')
@section('content')
    <div class="side">
        <div class="sidebar-wrapper">
            @include('layouts.oldtemplate.sidebar')
        </div>
        <script src="https://js.stripe.com/v3/"></script>
        <div class="sub-sidebar-wrapper">
            <ul>
                <li><a href="{{ secure_url('/abonnement') }}"> Betalingshistorik</a></li>
                <li class='current'><a href="{{ secure_url('/kunder/subscribe') }}"> Abonnement</a></li>
                {{-- @if($fetchCompany->member_ship != 'basis') --}}
                <li><a href="{{ secure_url('/product') }}">Moduler </a></li>
                {{-- @else
                <li><a href="{{ secure_url('/kunder/subscribe/3') }}">Moduler </a></li>
                @endif --}}
            </ul>
        </div>
    </div>
    <div class="main-content">
        <h2>Abonnement</h2>
        @if(isset($e) && $e == 1)
            <div class="alert alert-danger alert-dismissable">
                <i class="icon-warning-sign"></i>
                <button type="button" class="close" style="top: -12px; right: -25px;" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Du benytter en gratis profil. Dine muligheder er derfor begrænset til 1 tilbud pr./md. og maks. 3 kunder i CRM-systemet.<br><br>Ønsker du at opgradere til ubegrænset antal tilbud pr./md. og ubegrænset antal kunder i CRM, så skal du opgradere til PRO abonnement og det kan du nu selv gøre her på denne side.</strong>

            </div>
        @elseif(isset($e) && $e == 2)
            <div class="alert alert-danger alert-dismissable">
                <i class="icon-warning-sign"></i>
                <button type="button" class="close" style="top: -12px; right: -25px;" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>Du benytter en gratis profil. Dine muligheder er derfor begrænset til 1 tilbud pr./md. og maks. 3 kunder i CRM-systemet<br><br>Ønsker du at opgradere til ubegrænset antal tilbud pr./md. og ubegrænset antal kunder i CRM, så skal du opgradere til PRO abonnement og det kan du nu selv gøre her på denne side</strong>

            </div>
        @elseif($checkout_session_s1_status == 0)
                <div class="alert alert-danger alert-dismissable">
                <i class="icon-warning-sign"></i>
                <button type="button" class="close" style="top: -12px; right: -25px;" data-dismiss="alert" aria-hidden="true">&times;</button>
                <strong>{{ $checkout_session_s1 }}</strong>

            </div>
        @else
            @include('layouts.oldtemplate.alert')
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">
                            <div class="widget-title">
                                <h2 align="center">
                                    <label style="cursor:pointer;" class="package_main_heading">
                                        <i class="icon-shield"></i> PRO
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Tilmeld dig for 3 måneder</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Tilbudsberegning </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Ubegrænset antal tilbud </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kalkulationssystem </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Ret og redigere i tekster under <br>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;kalkuleberegninger </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Indeksregulering </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Mulighed for tilkøb af specialproducerede <br>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;tilbudsskabeloner </td> </tr>


                                    <tr> <th> <i class="icon-ok"></i> Kundekartotek </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Ubegrænset antal kunder </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kundehistorik </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kundenotater </td> </tr>

                                    <tr> <th> <i class="icon-ok"></i> Kalenderfunktion </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Påmindelsesfunktion </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Påmindelse per e-mail </td> </tr>

                                    <tr> <th> <i class="icon-ok"></i> Dokumentgenerering </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Personificer egne dokumenter </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Upload af egne dokumenter </td> </tr>

                                    <tr> <th> <i class="icon-ok"></i> Mulighed for tilkøb af moduler </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Oversættelsesmodul </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Nøgletalsmodul </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Tilbud på flere afdelinger - kædeformat </td> </tr>
                                    <tr> <td></td> </tr>
                                </table>
                                @php
                                    if(!empty($usubs_data->usubs_cancel_date))
                                    {
                                        $cancelDateCount = 0;
                                        $toDateCount = 0;
                                        $cancelDateCount = strtotime($usubs_data->usubs_cancel_date);
                                        $toDateCount = strtotime(date('Y-m-d H:i:s'));
                                    }
                                @endphp
                                @if($fetchCompany->member_ship == 'pro')
                                    @if(empty($usubs_data->usubs_cancel_date))
                                        <div class="alert alert-warning">
                                            <i class="icon-warning-sign"></i>
                                            <strong>NB:</strong> Dit abonnement bliver automatisk fornyet efter 3 måneder, for en ny periode på 3 måneder. Ønsker du at afmelde dit abonnement, skal dette ske inden for de første 2 måneder af aktuelle abonnement periode.
                                        </div>
                                    @elseif(!empty($usubs_data->usubs_cancel_date) && ($cancelDateCount < $toDateCount))
                                        <div class="alert alert-warning">
                                            <i class="icon-warning-sign"></i>
                                            <strong>NB:</strong> Dit abonnement bliver automatisk fornyet efter 3 måneder, for en ny periode på 3 måneder. Ønsker du at afmelde dit abonnement, skal dette ske inden for de første 2 måneder af aktuelle abonnement periode.
                                        </div>
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="icon-warning-sign"></i>
                                            <strong>NB:</strong> Dit abonnement opsiges automatisk den @php echo date('d/m-Y', strtotime($usubs_data->usubs_cancel_date)); @endphp.
                                        </div>
                                    @endif
                                @elseif($fetchCompany->member_ship == 'basis')
                                    <div class="alert alert-warning">
                                        <i class="icon-warning-sign"></i>
                                        <strong>NB:</strong> Dit abonnement bliver automatisk fornyet efter 3 måneder, for en ny periode på 3 måneder. Ønsker du at afmelde dit abonnement, skal dette ske inden for de første 2 måneder af aktuelle abonnement periode.
                                    </div>
                                @endif
                                <center>
                                    <?php
                                    if($fetchCompany->member_ship == 'pro')
                                    {
                                    // if($usubs_data_count <= 0)
                                    // {
                                    ?>
                                    {{-- <div class="alert alert-warning">
                                        <i class="icon-warning-sign"></i>
                                        <strong>NOTE:</strong> Request for unsubscribe because you have less one month

                                    </div>
                                                                    --}}
                                    {{-- <button class="btn btn-block loading btn_subscribe"
                                    style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%);color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em; white-space: normal !important;"
                                    id="checkout-button-{{ Config::get('stripe.stripe_products.auto_subscription_1') }}"
                                    role="link">
                                        <b>Klik for at tilmelde PRO til 695,- kr. eks. moms pr. måned </b>
                                    </button>
                                    <div id="subs-error-message"></div> --}}
                                    <?php
                                    // }
                                    // else
                                    // {
                                    //6772E5
                                    // echo $usubs_data->usubs_cancel_date;
                                    // echo $usubs_data->id;

                                    // echo $cancelDateCount.' ======== '. $toDateCount;
                                    ?>
                                    @if(empty($usubs_data->usubs_cancel_date))
                                        <button class="btn btn-block loading btn_unsubscribe"
                                                style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%);color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em"
                                                role="link" id="unsubscribe">
                                            <b>unsubscribe</b>
                                        </button>
                                    @elseif(!empty($usubs_data->usubs_cancel_date) && ($cancelDateCount < $toDateCount))
                                        <a href="@php echo (@$checkout_session_s1_status == 1)?$checkout_session_s1:'#'; @endphp" class="btn btn-block loading btn_subscribe"
                                                style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%);color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em; white-space: normal !important;"
                                                id="checkout-button-{{ Config::get('stripe.stripe_products.auto_subscription_1') }}"
                                                role="link">
                                            <b>Klik for at tilmelde PRO til 695,- kr. eks. moms pr. måned </b>
                                        </a>
                                        <div id="subs-error-message"></div>
                                    @else
                                        <button class="btn btn-block loading btn_donotcancel"
                                                style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%);color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em"
                                                role="link" id="donotcancel"><b>Annuller ikke</b></button>
                                    @endif
                                    <?php
                                    // }
                                    }
                                    else
                                    {
                                    // }
                                    ?>
                                    <a href="@php echo (@$checkout_session_s1_status == 1)?$checkout_session_s1:'#'; @endphp" class="btn btn-block loading btn_subscribe"
                                            style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%);color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em; white-space: normal !important;"
                                            id="checkout-button-{{ Config::get('stripe.stripe_products.auto_subscription_1') }}"
                                            role="link">
                                        <b>Klik for at tilmelde PRO til 695,- kr. eks. moms pr. måned </b>
                                    </a>
                                    <div id="subs-error-message"></div>
                                    <?php
                                    }
                                    ?>
                                </center>
                            </div>
                        </div>
                    </div>

                    {{-- @if(isset($subs_paid) AND ($subs_paid !== 1)) --}}
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">
                            <div class="widget-title">
                                <h2 align="center">
                                    <label style="cursor:pointer" class="package_main_heading">
                                        <i class="icon-user"></i> Enkeltvis tilbudsgivning
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Betal for ét tilbud ad gangen</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Tilbudsberegning </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 1 tilbud </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kalkulationssystem </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Opret tilbud som PDF </td> </tr>

                                    <tr> <th> <i class="icon-ok"></i> Kundekartotek </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 1 kunder </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kundehistorik </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Kundenotater </td> </tr>

                                    <tr> <th class="unselectable"> <i class="icon-remove"></i> Kalenderfunktion </th> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Påmindelsesfunktion </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Påmindelse per e-mail </td> </tr>

                                    <tr> <th class="unselectable"> <i class="icon-remove"></i> Dokumentgenerering </th> </tr>
                                    <!--<tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 1 dokumenter </td> </tr>-->
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Personificer egne dokumenter </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Upload af egne dokumenter </td> </tr>

                                    <tr> <td></td> </tr>
                                </table>
                                <center>
                                    @php
                                        $style='style="';
                                        $disable = '';
                                        $tags = '';
                                        if($fetchCompany->member_ship == 'pro')
                                        {
                                            $style.='background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); ';
                                            if(empty($usubs_data->usubs_cancel_date)){
                                                $disable = 'disabled';
                                                $tags='data-toggle="tooltip" data-placement="right" title="pro users cannot buy this package" data-original-title="pro users cannot buy this package"';
                                            }
                                            elseif(!empty($usubs_data->usubs_cancel_date) && ($cancelDateCount < $toDateCount))
                                            {
                                                $disable = '';
                                                $tags='title=""';

                                            }
                                            else
                                            {
                                                $disable = 'disabled';
                                                $tags='data-toggle="tooltip" data-placement="right" title="pro users cannot buy this package" data-original-title="pro users cannot buy this package"';
                                            }
                                        }
                                        else
                                        {
                                            $style.='background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); ';
                                            $disable = '';
                                            $tags='title=""';
                                        }
                                        $style.='color:#FFF; padding:8px 12px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;"';
                                        // echo $cancelDateCount.' < '.$toDateCount;
                                    @endphp
                                    <a href="@php echo (@$checkout_session_s1_status == 1)?$checkout_session_sp1:'#'; @endphp" class="btn btn-block loading btn_single_payment"
                                            id="checkout-button-{{ Config::get('stripe.stripe_products.single_cust') }}" @php echo $style.' '.$disable.' '.$tags; @endphp
                                            role="link">
                                        <b>Køb et enkelt tilbudsdokument for 195,-kr. eks. moms pr. stk.</b>
                                    </a>
                                    <div id="single-error-message"></div>
                                </center>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">
                            <div class="widget-title">
                                <h2 align="center">
                                    <label style="cursor:pointer" class="package_main_heading">
                                        <i class="icon-user"></i> Klippekort med 10 stk.
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Betal for 10 tilbud og brug i løbet af 12 måneder.</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Tilbudsberegning </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 10 tilbud </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kalkulationssystem </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Opret tilbud som PDF </td> </tr>

                                    <tr> <th> <i class="icon-ok"></i> Kundekartotek </th> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 10 kunder </td> </tr>
                                    <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Kundehistorik </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Kundenotater </td> </tr>

                                    <tr> <th class="unselectable"> <i class="icon-remove"></i> Kalenderfunktion </th> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Påmindelsesfunktion </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Påmindelse per e-mail </td> </tr>

                                    <tr> <th class="unselectable"> <i class="icon-remove"></i> Dokumentgenerering </th> </tr>
                                    <!--<tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Max. 1 dokumenter </td> </tr>-->
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Personificer egne dokumenter </td> </tr>
                                    <tr> <td class="unselectable">&nbsp;&nbsp;&nbsp;&nbsp; &#247; Upload af egne dokumenter </td> </tr>

                                    <tr> <td></td> </tr>
                                </table>
                                <center>
                                    <a href="@php echo (@$checkout_session_s1_status == 1)?$checkout_session_sp2:'#'; @endphp" class="btn btn-block loading btn_dual_payment"
                                            id="checkout-button-{{ Config::get('stripe.stripe_products.dual_cust') }}"
                                            @php echo $style.' '.$disable.' '.$tags; @endphp
                                            role="link">
                                        <b>Køb et klippekort med 10 tilbud for 1490,-kr. eks. moms pr. stk.</b>
                                    </a>
                                    <div id="dual-error-message"></div>
                                </center>
                            </div>
                        </div>
                    </div>
                    {{-- @endif --}}
                </div>
            </div>
        </div>
        @if($usubs_data_count <= 0 && $fetchCompany->member_ship == 'pro')
            {{-- && $subs_paid == 1 --}}
            {{-- <div class="row">
                <div class="col-md-12">
                    <div class="widget widget-orange">
                        <div class="widget-title">
                            <h3><i class="icon-warning-sign"></i> Annuller abonnement </h3>
                        </div>
                        <div class="widget-content">
                            Klik på knappen for at annullere dit abonnement
                            <br/>
                            <p> <i class="icon-exclamation-sign" style="color:red"></i> <strong>Ved at afmelde dig er du begrænset til yderligere brug af applikationen. Såsom oprette kunde eller tilbud og mere.</strong> </p>
                            <center>
                                <button type="submit" data-toggle="modal" data-target="#modalConfirmation" style="background-color:grey;color:#FFF;padding:8px 12px;border:0;border-radius:4px;font-size:1em;">
                                    <i class="icon-remove"></i> Annuller abonnement
                                </button>
                            </center>
                        </div>
                    </div>
                </div>
            </div> --}}
        @endif
    </div>
    <?
    // MODAL POPUP AS CONFIRMATION TO CANCEL THE SUBSCRIPTION
    ?>
    <div class="modal fade" id="modalConfirmation" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel">Bekræftelse</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <h4 align="center">
                                <div class="alert alert-warning">
                                    <p><strong><i class="icon-warning-sign"></i>Er du sikker? <br/><br/>
                                            Ved at afmelde dig er du begrænset til yderligere brug af applikationen. Såsom oprette kunde eller tilbud og mere.</strong> </p>
                                </div>
                            </h4>
                        </div>
                    </div>
                    <form id="cancel-request-form" action="{{ secure_url('/abonnement/cancel') }}" method="post" enctype="multipart/form-data">
                        <style>
                            .error{
                                color: red;
                                margin-left: 5px;
                            }
                        </style>
                        @csrf
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-xs-12">
                                <input type="radio" id="cancel" name="cancel_reason" value="1" checked="checked">
                                <label for="cancel">Anmodning om opsigelse af abonnementet</label>
                            </div>
                            <div class="col-lg-12 col-md-12 col-xs-12">
                                <input type="radio" id="change_email" name="cancel_reason" style="vertical-align: top !important;" value="2">
                                <label for="change_email" style="margin-top: 2px !important;">
                                    Anmodning om ændring af e-mail-adresse
                                    <div style="height:20px !important;">
                                        <input type="email" name="email" id="request_email" style="display:none;" value="" placeholder="Indtast email adresse" required/>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <hr/>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-xs-6">
                                <input type="hidden" value="subscribe" name="ret_url"/>
                                <button type="submit" class="btn btn-danger pull-right confirm">Ja</button>

                            </div>
                            <div class="col-lg-6 col-md-6 col-xs-6">
                                <button type="button" class="btn btn-primary confirm confirm-no">Ingen</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
    <script>
        var stripe = Stripe("{{ Config::get('stripe.stripe_pkey') }}");
        var checkoutSubscription = document.getElementById("checkout-button-{{ Config::get('stripe.stripe_products.auto_subscription_1') }}");
        var checkoutSingleCustomer = document.getElementById("checkout-button-{{ Config::get('stripe.stripe_products.single_cust') }}");
        var checkoutDualCustomer = document.getElementById('checkout-button-{{ Config::get("stripe.stripe_products.dual_cust") }}');

        /*if(checkoutSubscription != null){
            checkoutSubscription.addEventListener('click', function () {
                stripe.redirectToCheckout({
                    lineItems: [{price: "{{ Config::get('stripe.stripe_products.auto_subscription_1') }}", quantity: 1}],
                    mode: 'subscription',
                    successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=s1",
                    cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                    customerEmail: '{{ $user_email }}',
                })
                    .then(function (result) {
                        if (result.error) {
                            var displayError = document.getElementById('subs-error-message');
                            $('#subs-error-message').addClass('alert alert-warning');
                            $('.loading').removeAttr('disabled');
                            displayError.textContent = result.error.message;
                        }
                    });
            });
        }*/

        /*if(checkoutSingleCustomer != null){
            checkoutSingleCustomer.addEventListener('click', function () {
                stripe.redirectToCheckout({
                    lineItems: [{price: "{{ Config::get('stripe.stripe_products.single_cust') }}", quantity: 1}],
                    mode: 'payment',
                    successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=p1",
                    cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                    customerEmail: '{{ $user_email }}',
                })
                    .then(function (result) {
                        if (result.error) {
                            var displayError = document.getElementById('single-error-message');
                            $('#single-error-message').addClass('alert alert-warning');
                            $('.loading').removeAttr('disabled');
                            displayError.textContent = result.error.message;
                        }
                    });
            });
        }*/



        /*if(checkoutDualCustomer != null)
        {
            checkoutDualCustomer.addEventListener('click', function () {
                
                stripe.redirectToCheckout({
                    lineItems: [{price: '{{ Config::get("stripe.stripe_products.dual_cust") }}', quantity: 1}],
                    mode: 'payment',
                    
                    successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=p2",
                    cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                    customerEmail: '{{ $user_email }}',
                })
                    .then(function (result) {
                        if (result.error) {
                            
                            var displayError = document.getElementById('dual-error-message');
                            displayError.textContent = result.error.message;
                        }
                    });
            });
        }*/
        $(document).ready(function() {
            $('#cancel').on("click", function(e){
                $("#request_email").hide();
                $(".error").hide();
            });
            $('#change_email').on("click", function(e){
                $("#request_email").show();
                $(".error").show();
            });
            $("#cancel-request-form").validate();
            $('.btn_unsubscribe').on("click", function (e) {
                $(".btn_unsubscribe").text("Please Wait...");
                $('.btn_unsubscribe').attr('disabled', 'disabled');
                let text = "Er du sikker på, at du vil afmelde?";
                if(confirm(text) == true)
                {
                    // alert('<?=secure_url("/stripe/subscription/cancel") ?>');
                    window.location = '<?=secure_url("/stripe/subscription/cancel") ?>';
                }
            });

            $('.btn_donotcancel').on("click", function (e) {
                $(".btn_donotcancel").text("Please Wait...");
                $('.btn_donotcancel').attr('disabled', 'disabled');
                let text = "Are you sure you donot want to cancel it?";
                if(confirm(text) == true)
                {
                    // alert('<?=secure_url("/stripe/subscription/release/".@$usubs_data->usubs_customer_subsid."/".@$usubs_data->id."/subscribe") ?>');
                    window.location = '<?=secure_url("/stripe/subscription/release/".@$usubs_data->usubs_customer_subsid."/".@$usubs_data->id."/subscribe") ?>';
                }
            });
            $('.btn_request_for_unsubscribe').on("click", function (e) {
                $(".btn_request_for_unsubscribe").text("Please Wait...");
                $('.btn_request_for_unsubscribe').attr('disabled', 'disabled')
            });
            $('.btn_subscribe').on("click", function (e) {
                $(".btn_subscribe").text("Please Wait...");
                $('.btn_subscribe').attr('disabled', 'disabled')
            });
            $('.btn_single_payment').on("click", function (e) {
                $(".btn_single_payment").text("Please Wait...");
                $('.btn_single_payment').attr('disabled', 'disabled')
            });
            $('.btn_dual_payment').on("click", function (e) {
                $(".btn_dual_payment").text("Please Wait...");
                $('.btn_dual_payment').attr('disabled', 'disabled')
            });

            $('.confirm-no').on("click", function (e) {
                $("#modalConfirmation").modal('hide');
            });
        });
    </script>
    <style>
        .package_main_heading
        {
            font-size: 15px !important;
            text-transform: uppercase !important;
        }
        .package_sub_main_heading
        {
            font-size: 13px !important;
            text-transform: initial !important;
            font-weight: normal !important;
            color: #ddd !important;
        }
        .table tbody tr th
        {
            font-size: 13px !important;
            padding: 8px 5px !important;
        }
        .table tbody tr td
        {
            font-size: 12px !important;
            padding: 8px 5px !important;
        }
        .unselectable
        {
            color: #bbb !important;
            cursor: not-allowed !important;
        }
        .alert
        {
            font-size: 12px !important;
        }
        .widget-title
        {
            padding: 10px !important;
        }
        .widget-title h2
        {
            margin-top: 5px !important;
            margin-bottom: 5px !important;
        }
        .widget-title h3
        {

        }
    </style>
@endsection
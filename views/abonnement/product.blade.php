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
                <li><a href="{{ secure_url('/kunder/subscribe') }}"> Abonnement</a></li>
                {{-- @if($fetchCompany->member_ship != 'basis') --}}
                <li class='current'><a href="{{ secure_url('/product') }}">Moduler </a></li>
                {{-- @else
                <li class='current'><a href="{{ secure_url('/kunder/subscribe/3') }}">Moduler </a></li>
                @endif --}}
            </ul>
        </div>
    </div>
    <div class="main-content">
        <h2>Moduler</h2>
        @if($fetchCompany->member_ship == 'basis')
            <div class="alert alert-danger alert-dismissable">
                <i class="icon-warning-sign"></i> <strong>Opgrader venligst til pro</strong>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            </div>
        @elseif($checkout_session_p1_status == 0 && $checkout_session_p2_status == 0 && $checkout_session_p3_status == 0)
            <div class="alert alert-danger alert-dismissable">
                <i class="icon-warning-sign"></i> <strong>{{ $checkout_session_p1 }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            </div>
        @else
            @include('layouts.oldtemplate.alert')
        @endif
        <div class="row">
            {{-- @if((isset($fetchCompany->c_modul_translate) && ($fetchCompany->c_modul_translate == 1))&&(isset($fetchCompany->c_modul_new_feature) && ($fetchCompany->c_modul_new_feature == 1)))
            <div class="row">
                    <div class="col-md-12" style="padding-left: 30px !important; padding-right: 30px !important;">
                        Ikke tilladt
                    </div>
            </div>
            @else --}}

            @php
                $c_modul_translate = ($fetchCompany->c_modul_translate == 1)?'disabled':'';
                $c_modul_new_feature = ($fetchCompany->c_modul_new_feature == 1)?'disabled':'';
                $c_modul_basisydelse = ($fetchCompany->c_modul_basisydelse == 1)?'disabled':'';
            @endphp
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">
                            <div class="widget-title" style="border-radius: 6px 6px 6px 6px !important; height: 85px;">
                                <h2 align="center">
                                    <label style="cursor:pointer;" class="package_main_heading">
                                        <i class="icon-shield"></i> Oversættelse
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Betal for oversættelse</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Engelsk oversættelser til rengøringsplaner </th> </tr>
                                    <tr> <td><div style="display: inline-block; width: 10%; vertical-align: top;">&nbsp;&nbsp;&nbsp;&nbsp; – </div><div style="display: inline-block; width: 88%;"> Tekster til lokaletyper og rengørings instruktioner bliver automatisk oversat til engelsk. Så er du nemlig fri for at huske, hvad vindfang egentlig hedder på engelsk.<br>&nbsp;</div> </td> </tr>
                                    <!-- <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Bemærkninger  </td> </tr> -->
                                    <tr> <td></td> </tr>
                                </table>
                                <center>
                                    @if($fetchCompany->member_ship != 'basis')
                                        <?php 
                                        if($fetchCompany->c_modul_translate == 1 && empty($requestProduct1['usubs_cancel_date']))
                                        {
                                            if($checkout_session_p1_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p1_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/cancel/prod_translation") ?>" class="btn btn-block loading btn_single_payment btn_single_payment_unsubscribe" id="checkout-button-{{ Config::get('stripe.stripe_products.translation_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" <?php if(count($requestProduct1) <= 0 || $checkout_session_p1_status == 0){?>disabled="disabled"<?php } ?> role="link">
                                            <b>unsubscribe</b>
                                        </a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_translate == 1 && !empty($requestProduct1['usubs_cancel_date']))
                                        {                                        
                                            if($checkout_session_p1_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p1_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/release/".@$requestProduct1['usubs_customer_subsid']."/".@$requestProduct1['id']) ?>" class="btn btn-block loading btn_single_payment btn_single_payment_annuller" id="checkout-button-{{ Config::get('stripe.stripe_products.translation_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" <?php if(count($requestProduct1) <= 0 || $checkout_session_p1_status == 0){?>disabled="disabled"<?php } ?>><b>Genoptag</b>
                                            </a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_translate == 0)
                                        {
                                            if($checkout_session_p1_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p1_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p1_status == 1)?$checkout_session_p1:'#'; @endphp" class="btn btn-block loading btn_single_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.translation_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" title="" role="link" {{$c_modul_translate}} <?php if($checkout_session_p1_status == 0){?>disabled="disabled"<?php } ?>>
                                            <b>Køb oversættelse kun for {{@$checkout_session_p1_amount_subtotal}},-kr. eks. moms pr. måned</b>
                                        </a>
                                        <?php 
                                        }
                                        ?>
                                    @else
                                        <?php
                                        if($checkout_session_p1_status == 0)
                                        {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p1_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p1_status == 1)?$checkout_session_p1:'#'; @endphp" class="btn btn-block loading btn_single_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.translation_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" title="" role="link" disabled {{$c_modul_translate}} <?php if($checkout_session_p1_status == 0){?>disabled="disabled"<?php } ?>>
                                            <b>Køb oversættelse kun for {{@$checkout_session_p1_amount_subtotal}},-kr. eks. moms pr. måned</b>
                                        </a>
                                    @endif
                                    <div id="translationProduct-error-message"></div>
                                </center>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">                    <div class="widget-title" style="border-radius: 6px 6px 6px 6px !important; height: 85px;">
                                <h2 align="center">
                                    <label style="cursor:pointer;" class="package_main_heading">
                                        <i class="icon-shield"></i> Nøgletal funktion
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Betal for nøgletal funktion</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Låse og justere nøgletal </th> </tr>
                                    <tr> <td><div style="display: inline-block; width: 10%; vertical-align: top;">&nbsp;&nbsp;&nbsp;&nbsp; – </div><div style="display: inline-block; width: 88%;"> Når du ved, hvad dine nøgletal er, kan du nøjes at justere baren til 90% eller 110%, alt efter hvad du synes, og blot gøre dette en gang.<br> &nbsp;</div></td> </tr>
                                    <!-- <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Programkode  </td> </tr> -->
                                    <tr> <td></td> </tr>
                                </table>
                                <center>
                                    @if($fetchCompany->member_ship != 'basis')
                                        
                                        <?php 
                                        if($fetchCompany->c_modul_new_feature == 1 && empty($requestProduct2['usubs_cancel_date']))
                                        {
                                            if($checkout_session_p2_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p2_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/cancel/prod_updated_feature") ?>" class="btn btn-block loading btn_dual_payment btn_dual_payment_unsubscribe" id="checkout-button-{{ Config::get('stripe.stripe_products.updated_features_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" <?php if(count($requestProduct2) <= 0 || $checkout_session_p2_status == 0){?>disabled="disabled"<?php } ?>><b>unsubscribe</b></a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_new_feature == 1 && !empty($requestProduct2['usubs_cancel_date']))
                                        {                                        
                                            if($checkout_session_p2_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p2_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/release/".@$requestProduct2['usubs_customer_subsid']."/".@$requestProduct2['id']); ?>" class="btn btn-block loading btn_dual_payment btn_dual_payment_annuller" id="checkout-button-{{ Config::get('stripe.stripe_products.updated_features_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" <?php if(count($requestProduct2) <= 0 || $checkout_session_p2_status == 0){?>disabled="disabled"<?php } ?>><b>Genoptag</b></a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_new_feature == 0)
                                        {
                                            if($checkout_session_p2_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p2_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p2_status == 1)?$checkout_session_p2:'#'; @endphp" class="btn btn-block loading btn_dual_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.updated_features_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" {{$c_modul_new_feature}} <?php if($checkout_session_p2_status == 0){?>disabled="disabled"<?php } ?>>
                                            <b>Køb nøgletal funktion kun for {{@$checkout_session_p2_amount_subtotal}},-kr. eks. moms pr. måned</b></a>
                                        <?php 
                                        }
                                        ?>
                                    @else
                                        <?php
                                            if($checkout_session_p2_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p2_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p2_status == 1)?$checkout_session_p2:'#'; @endphp" class="btn btn-block loading btn_dual_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.updated_features_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" disabled {{$c_modul_new_feature}} <?php if($checkout_session_p2_status == 0){?>disabled="disabled"<?php } ?>><b>Køb nøgletal funktion kun for {{@$checkout_session_p2_amount_subtotal}},-kr. eks. moms pr. måned</b></a>
                                    @endif
                                    <div id="ufm-error-message"></div>
                                </center>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="widget widget-orange">
                            <div class="widget-title" style="border-radius: 6px 6px 6px 6px !important; height:85px;">
                                <h2 align="center">
                                    <label style="cursor:pointer;" class="package_main_heading">
                                        <i class="icon-shield"></i> Kædekunder
                                    </label><br/>
                                    <h3 align="center"> <b class="package_sub_main_heading">Betal for kædeaftaler</b> </h3>
                                </h2>
                            </div>
                            <div class="widget-content">
                                <table class="table">
                                    <tr> <th> <i class="icon-ok"></i> Flere priser til tilbud med afdelinger </th> </tr>
                                    <tr> <td><div style="display: inline-block; width: 10%; vertical-align: top;">&nbsp;&nbsp;&nbsp;&nbsp; – </div><div style="display: inline-block; width: 88%;"> Med dette modul kan du nemt udvide de tilbud, der er henvendt til kunder med flere afdelinger - nemt og professionelt.<br>&nbsp;</div></td> </tr>
                                    <!-- <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp; – Specifik pris  </td> </tr> -->
                                    <tr> <td></td> </tr>
                                </table>
                                <center>
                                    @if($fetchCompany->member_ship != 'basis')
                                        <?php 
                                        if($fetchCompany->c_modul_basisydelse == 1 && empty($requestProduct3['usubs_cancel_date']))
                                        {
                                            if($checkout_session_p3_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p3_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/cancel/prod_basisydelse") ?>" class="btn btn-block loading btn_basisydelse_payment btn_basisydelse_payment_unsubscribe" id="checkout-button-{{ Config::get('stripe.stripe_products.basisydelse_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" <?php if(count($requestProduct3) <= 0 || $checkout_session_p3_status == 0){?>disabled="disabled"<?php } ?>><b>unsubscribe</b></a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_basisydelse == 1 && !empty($requestProduct3['usubs_cancel_date']))
                                        {                                        
                                            if($checkout_session_p3_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p3_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="<?=secure_url("/stripe/product/release/".@$requestProduct3['usubs_customer_subsid']."/".@$requestProduct3['id']); ?>" class="btn btn-block loading btn_basisydelse_payment btn_basisydelse_payment_annuller" id="checkout-button-{{ Config::get('stripe.stripe_products.basisydelse_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" <?php if(count($requestProduct3) <= 0 || $checkout_session_p3_status == 0){?>disabled="disabled"<?php } ?>><b>Genoptag</b></a>
                                        <?php
                                        }
                                        elseif($fetchCompany->c_modul_basisydelse == 0)
                                        {
                                            if($checkout_session_p3_status == 0)
                                            {
                                        ?>
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p3_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p3_status == 1)?$checkout_session_p3:'#'; @endphp" class="btn btn-block loading btn_basisydelse_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.basisydelse_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" {{$c_modul_basisydelse}} <?php if($checkout_session_p3_status == 0){?>disabled="disabled"<?php } ?>>
                                            <b>Køb kædekunder kun for {{@$checkout_session_p3_amount_subtotal}},-kr. eks. moms pr. måned</b></a>
                                        <?php 
                                        }
                                        ?>
                                    @else
                                        <?php
                                            if($checkout_session_p3_status == 0)
                                            {
                                        ?>
                                        
                                            <div class="alert alert-danger alert-dismissable">
                                                <i class="icon-warning-sign"></i> <strong>Stripe: </strong>{{ $checkout_session_p3_error_msg }}
                                            </div>
                                        <?php 
                                            }
                                        ?>
                                        <a href="@php echo (@$checkout_session_p3_status == 1)?$checkout_session_p3:'#'; @endphp" class="btn btn-block loading btn_basisydelse_payment" id="checkout-button-{{ Config::get('stripe.stripe_products.basisydelse_product') }}" style="background-image: linear-gradient(to right, #2980b9 0%, #3896d3 100%); color:#FFF; padding:8px 8px; border:0; border-radius:4px; font-size:1em; white-space: normal !important;" role="link" disabled {{$c_modul_basisydelse}} <?php if($checkout_session_p3_status == 0){?>disabled="disabled"<?php } ?>>
                                            <b>Køb kædekunder kun for {{@$checkout_session_p3_amount_subtotal}},-kr. eks. moms pr. måned</b>
                                            
                                        </a>
                                    @endif
                                    <div id="ufm-error-message"></div>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- @endif --}}
        </div>
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
        <script>
            $(document).ready(function() {
                // Start unsubscribe
                $('.btn_single_payment_unsubscribe').on("click", function (e) {
                    $(".btn_single_payment_unsubscribe").text("Please Wait...");
                    $('.btn_single_payment_unsubscribe').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du vil afmelde?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_single_payment_unsubscribe").text("unsubscribe");
                                $(".btn_single_payment_unsubscribe").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });

                $('.btn_dual_payment_unsubscribe').on("click", function (e) {
                    $(".btn_dual_payment_unsubscribe").text("Please Wait...");
                    $('.btn_dual_payment_unsubscribe').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du vil afmelde?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_dual_payment_unsubscribe").text("unsubscribe");
                                $(".btn_dual_payment_unsubscribe").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });

                $('.btn_basisydelse_payment_unsubscribe').on("click", function (e) {
                    $(".btn_basisydelse_payment_unsubscribe").text("Please Wait...");
                    $('.btn_basisydelse_payment_unsubscribe').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du vil afmelde?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_basisydelse_payment_unsubscribe").text("unsubscribe");
                                $(".btn_basisydelse_payment_unsubscribe").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });
                // Stop unsubscribe

                // Start cancel
                $('.btn_single_payment_annuller').on("click", function (e) {
                    $(".btn_single_payment_annuller").text("Please Wait...");
                    $('.btn_single_payment_annuller').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du ikke vil annullere det?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_single_payment_annuller").text("Genoptag");
                                $(".btn_single_payment_annuller").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });

                $('.btn_dual_payment_annuller').on("click", function (e) {
                    $(".btn_dual_payment_annuller").text("Please Wait...");
                    $('.btn_dual_payment_annuller').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du ikke vil annullere det?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_dual_payment_annuller").text("Genoptag");
                                $(".btn_dual_payment_annuller").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });

                $('.btn_basisydelse_payment_annuller').on("click", function (e) {
                    $(".btn_basisydelse_payment_annuller").text("Please Wait...");
                    $('.btn_basisydelse_payment_annuller').attr('disabled', 'disabled');
                    let text = "Er du sikker på, at du ikke vil annullere det?";
                    if(confirm(text) == true)
                    {
                        return true;
                    }
                    else
                    {
                        setTimeout(
                            function(){
                                $(".btn_basisydelse_payment_annuller").text("Genoptag");
                                $(".btn_basisydelse_payment_annuller").removeAttr("disabled");
                        },
                        500
                       );
                       return false;
                        
                    }
                });
                // Stop cancel
            });
            var stripe = Stripe("{{ Config::get('stripe.stripe_pkey') }}");
            var translationProduct = document.getElementById("checkout-button-{{ Config::get('stripe.stripe_products.translation_product') }}");
            var updatedFeaturesProduct = document.getElementById("checkout-button-{{ Config::get('stripe.stripe_products.updated_features_product') }}");
            var basisydelseProduct = document.getElementById("checkout-button-{{ Config::get('stripe.stripe_products.basisydelse_product') }}");
            // if(translationProduct != null)
            // {
                // translationProduct.addEventListener('click', function () {
                    // stripe.redirectToCheckout({
                        // lineItems: [{price: "{{ Config::get('stripe.stripe_products.translation_product') }}", quantity: 1}],
                        // automatic_tax: {
                                // enabled: true
                            // }
                        // mode: 'payment',
                        // successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=prod1",
                        // cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                        // customerEmail: '{{ $user_email }}',
                    // })
                        // .then(function (result) {
                            // if (result.error) {
                                // var displayError = document.getElementById('translationProduct-error-message');
                                // $('#translationProduct-error-message').addClass('alert alert-warning');
                                // $('.loading').removeAttr('disabled');
                                // displayError.textContent = result.error.message;
                            // }
                        // });
                // });
            // }
            /*if(updatedFeaturesProduct != null)
            {
                updatedFeaturesProduct.addEventListener('click', function () {
                    
                    stripe.redirectToCheckout({
                        lineItems: [{price: "{{ Config::get('stripe.stripe_products.updated_features_product') }}", quantity: 1}],
                        mode: 'payment',
                        successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=prod2",
                        cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                        customerEmail: '{{ $user_email }}',
                    })
                        .then(function (result) {
                            if (result.error) {
                                
                                var displayError = document.getElementById('ufm-error-message');
                                displayError.textContent = result.error.message;
                            }
                        });
                });
            }*/
            /*if(basisydelseProduct != null)
            {
                basisydelseProduct.addEventListener('click', function () {
                    stripe.redirectToCheckout({
                        lineItems: [{price: "{{ Config::get('stripe.stripe_products.basisydelse_product') }}", quantity: 1}],
                        mode: 'payment',
                        successUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=success&p_id=prod3",
                        cancelUrl: "{{ URL::to(Config::get('stripe.stripe_url')) }}?status=cancel",
                        customerEmail: '{{ $user_email }}',
                    })
                        .then(function (result) {
                            if (result.error) {
                                
                                var displayError = document.getElementById('ufm-error-message');
                                displayError.textContent = result.error.message;
                            }
                        });
                });
            }*/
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
                font-size: 12px !important;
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
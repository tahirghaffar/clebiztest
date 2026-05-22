@extends('layouts.oldtemplate')
@section('content')
    <div class="side">
        <div class="sidebar-wrapper">
            @include('layouts.oldtemplate.sidebar')
        </div>

        <div class="sub-sidebar-wrapper">
            <ul>
                <li class='current'><a href="{{ secure_url('/abonnement') }}"> Betalingshistorik</a></li>
                <li><a href="{{ secure_url('/kunder/subscribe') }}"> Abonnement</a></li>
                {{-- @if($fetchCompany->member_ship != 'basis') --}}
                <li><a href="{{ secure_url('/product') }}">Moduler </a></li>
                {{-- @else
                <li><a href="{{ secure_url('/kunder/subscribe/3') }}">Moduler </a></li>
                @endif --}}
            </ul>
        </div>
    </div>
    <div class="main-content">
        <h2>Betaling</h2>
        @include('layouts.oldtemplate.alert')
        <div class="row">
            <div class="col-md-12">
                <div class="widget widget-orange">
                    <div class="widget-title">
                        <h3> Historie </h3>
                    </div>
                    <div class="widget-content" style="overflow-x:auto;">
                        @if(isset($usubs_data) AND (count($usubs_data) > 0))
                            <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                                <thead>
                                <tr>
                                    <th>E-mail</th>
                                    <th>Abonnement</th>
                                    <th>Beløb</th>
                                    <th>ID'er</th>
                                    <th>Kvota</th>
                                    <th>Betaling Status</th>
                                    <!--<th>Abonnement Status</th>-->
                                    <th>Start Dato</th>
                                    <th>Slutdato</th>
                                    <th>Annuller dato</th>
                                    <th>Opret Dato</th>
                                    <!--<th>Detalje</th>-->
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $total_count_kunde = 0;
                                $total_count_tilbud = 0;
                                $total_count_dokument = 0;
                                $total_count_skabelon = 0;
                                $count_kunde = 0;
                                $count_skabelon = 0;
                                $count_dokument = 0;
                                $count_tilbud = 0;
                                ?>
                                @foreach($usubs_data as $d)
                                    <?php
                                    $total_count_kunde+=$kota['single_pay_kunde'];
                                    $total_count_tilbud+=$kota['single_pay_tilbud'];
                                    $total_count_dokument+=$kota['single_pay_dokument'];
                                    $total_count_skabelon+=$kota['single_pay_skabelon'];

                                    // $total_count_kunde+=$kota['dual_pay_kunde'];
                                    // $total_count_tilbud+=$kota['dual_pay_tilbud'];
                                    // $total_count_dokument+=$kota['dual_pay_dokument'];
                                    // $total_count_skabelon+=$kota['dual_pay_skabelon'];
                                    ?>
                                    <tr>
                                        <td> <?php
                                            $kunde = DB::table('users')->where('id', '=', @$d->usubs_user_id)->first();
                                            if(@$kunde->email != '')
                                            {
                                                echo '<b>Login E-mail:</b> '.@$kunde->email;
                                            }
                                            else
                                            {
                                                echo '<b>Login E-mail:</b> N/A';
                                            }
                                            ?><br>
                                            <b>Betaling E-mail:</b> {{@$d->usubs_user_email}}
                                        </td>
                                        <td>
                                            {{-- @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                Subscription
                                            @else
                                                Single Payment
                                            @endif --}}
                                            @if($d->usubs_mode_type == 'subscription' && !empty($d->usubs_mode_type))
                                                Abonnement
                                            @elseif($d->usubs_mode_type == 'single_payment' && !empty($d->usubs_mode_type))
                                                Enkelt betaling
                                            @elseif($d->usubs_mode_type == 'dual_payment' && !empty($d->usubs_mode_type))
                                                Dobbelt betaling
                                            @elseif($d->usubs_mode_type == 'prod_translation' && !empty($d->usubs_mode_type))
                                                Oversættelses betaling
                                            @elseif($d->usubs_mode_type == 'prod_updated_feature' && !empty($d->usubs_mode_type))
                                                Opdateret funktion betaling
                                            @elseif($d->usubs_mode_type == 'prod_basisydelse' && !empty($d->usubs_mode_type))
                                                Basisydelse betaling
                                            @else
                                                @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                    Abonnement
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{ (isset($d->amount) AND !empty($d->amount)) ? $d->amount : '-' }}
                                            {{ (isset($d->currency) AND !empty($d->currency)) ? $d->currency : '' }}
                                        </td>
                                        <td>
                                            @php
                                                if(isset($d->charge_id) AND !empty($d->charge_id))
                                                    echo '<strong>Opladnings-id:</strong> '.$d->charge_id.'</br>';
                                                else
                                                    echo "";

                                                if(isset($d->usubs_customer) AND !empty($d->usubs_customer))
                                                    echo '<strong>Kunde-id:</strong> '.$d->usubs_customer.'</br>';
                                                else
                                                    echo "";

                                                if(isset($d->usubs_pay_id) AND !empty($d->usubs_pay_id))
                                                    echo '<strong>Betalings-id:</strong> '.$d->usubs_pay_id.'</br>';
                                                else
                                                    echo "";

                                                if(isset($d->usubs_pay_id) AND !empty($d->usubs_pay_id))
                                                    echo '<strong>Abonnements-id:</strong> '.$d->usubs_pay_id.'</br>';
                                                else
                                                    echo "";
                                            @endphp
                                            {{-- {{ (isset($d->charge_id) AND !empty($d->charge_id)) ? '<strong>Opladnings-id:</strong> '.$d->charge_id.'</br>' : '' }}
                                            {{ (isset($d->usubs_customer) AND !empty($d->usubs_customer)) ? '<strong>Kunde-id:</strong> '.$d->usubs_customer.'</br>' : '' }}
                                            {{ (isset($d->usubs_pay_id) AND !empty($d->usubs_pay_id)) ? '<strong>Betalings-id:</strong> '.$d->usubs_pay_id.'</br>' : '' }}
                                            {{ (isset($d->usubs_pay_id) AND !empty($d->usubs_pay_id)) ? '<strong>Abonnements-id:</strong> '.$d->usubs_pay_id.'</br>' : '' }} --}}
                                        </td>
                                        <td>
                                            <b>Kunde: </b>
                                            @if(isset($d->usubs_kunde_create) AND !empty($d->usubs_kunde_create))
                                                {{ $d->usubs_kunde_create }}
                                            @else
                                                @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                    Ubegr&#230;nset
                                                @else
                                                    0
                                                @endif
                                            @endif
                                            <br>
                                            <b>Tilbud: </b>
                                            @if(isset($d->usubs_tilbud_create) AND !empty($d->usubs_tilbud_create))
                                                {{ $d->usubs_tilbud_create }}
                                            @else
                                                @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                    Ubegr&#230;nset
                                                @else
                                                    0
                                                @endif
                                            @endif
                                            {{-- @if($fetchCompany->member_ship != 'basis')
                                                <br>
                                                <b>Dokument: </b>
                                                @if(isset($d->usubs_dokument_create) AND !empty($d->usubs_dokument_create))
                                                    {{ $d->usubs_dokument_create }}
                                                @else
                                                    @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                        Ubegr&#230;nset
                                                    @else
                                                        0
                                                    @endif
                                                @endif
                                                <br>
                                                <b>Skabelon: </b>
                                                @if(isset($d->usubs_skabelon_create) AND !empty($d->usubs_skabelon_create))
                                                    {{ $d->usubs_skabelon_create }}
                                                @else
                                                    @if(isset($d->usubs_customer_subsid) AND !empty($d->usubs_customer_subsid))
                                                        Ubegr&#230;nset
                                                    @else
                                                        0
                                                    @endif
                                                @endif
                                            @endif --}}
                                        </td>
                                        <td>
                                            @if(isset($d->usubs_status) AND !empty($d->usubs_status))
                                                @if($d->usubs_status == 'succeeded' OR $d->usubs_status == 'paid' )
                                                    {{ ucfirst(__('member.paid')) }}
                                                @else
                                                    {{ ucfirst(__('member.'.$d->usubs_status)) }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    <!--<td>
                            @if(isset($d->usubs_active) AND ($d->usubs_active == 1))
                                        @if(!empty($d->usubs_customer_subsid))
                                            <button type="submit" data-toggle="modal" data-target="#modalConfirmation" class="label-info" style="color:#FFF;padding:0px 12px;border:0;border-radius:4px;"> Aktiv </button>
@else
                                            <label class="label label-success"> Aktiv </label>
@endif
                                    @else
                                        <label class="label label-warning"> Udløbet </label>
@endif
                                            </td>-->
                                        <td>
                                            {{ (isset($d->usubs_start_date) AND !empty($d->usubs_start_date)) ? date('d/m-Y H:i:s', strtotime($d->usubs_start_date)) : '-' }}
                                        </td>
                                        <td>
                                            {{ (isset($d->usubs_end_date) AND !empty($d->usubs_end_date)) ? date('d/m-Y H:i:s', strtotime($d->usubs_end_date)) : '-' }}
                                        </td>
                                        <td>
                                            @if(isset($d->usubs_cancel_date) AND !empty($d->usubs_cancel_date))
                                                {{date('d/m-Y H:i:s', strtotime($d->usubs_cancel_date))}}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            {{ (isset($d->date_created) AND !empty($d->date_created)) ? date('d/m-Y H:i:s', strtotime($d->date_created)) : '-' }}
                                        </td>
                                    </tr>
                                    @if(isset($d->usubs_kunde_create) AND !empty($d->usubs_kunde_create) AND isset($d->usubs_active) AND ($d->usubs_active == 1))
                                        <?php
                                        // $count_kunde++;
                                        $count_kunde = $count_kunde+$d->usubs_kunde_create;
                                        ?>
                                    @endif
                                    @if(isset($d->usubs_tilbud_create) AND !empty($d->usubs_tilbud_create) AND isset($d->usubs_active) AND ($d->usubs_active == 1))
                                        <?php
                                        // $count_tilbud++;
                                        $count_tilbud = $count_tilbud+$d->usubs_tilbud_create;
                                        ?>
                                    @endif
                                    @if(isset($d->usubs_dokument_create) AND !empty($d->usubs_dokument_create) AND isset($d->usubs_active) AND ($d->usubs_active == 1))
                                        <?php
                                        // $count_dokument++;
                                        $count_dokument = $count_dokument+$d->usubs_dokument_create;
                                        ?>
                                    @endif
                                    @if(isset($d->usubs_skabelon_create) AND !empty($d->usubs_skabelon_create) AND isset($d->usubs_active) AND ($d->usubs_active == 1))
                                        <?php
                                        // $count_skabelon++;
                                        $count_skabelon = $count_skabelon+$d->usubs_skabelon_create;
                                        ?>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <center> Ingen data fundet </center>
                        @endif
                    </div>
                </div>
                <div class="widget widget-orange">
                    <div class="widget-title">
                        <h3>Kvota </h3>
                    </div>
                    <div class="widget-content" style="overflow-x:auto;">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped" width="100%">
                            <thead>
                            <tr>
                                <th colspan="2" style="border: 1px solid #c6c6c6;"> <center>Tilbud</center> </th>
                                <th colspan="2" style="border: 1px solid #c6c6c6;"> <center>Kunde</center> </th>
                                @if($fetchCompany->member_ship != 'basis')
                                    {{-- <th colspan="2" style="border: 1px solid #c6c6c6;"> <center>Dokument</center> </th>
                                    <th colspan="2" style="border: 1px solid #c6c6c6;"> <center>Skabelon</center> </th> --}}
                                @endif
                            </tr>
                            <tr>
                                <th style="border: 1px solid #c6c6c6;"> I alt oprettet </th>
                                <th style="border: 1px solid #c6c6c6;"> Tilbud til r&#229;dighed </th>
                                <th style="border: 1px solid #c6c6c6;"> I alt oprettet </th>
                                <th style="border: 1px solid #c6c6c6;"> Kunde til r&#229;dighed </th>
                                @if($fetchCompany->member_ship != 'basis')
                                    {{-- <th style="border: 1px solid #c6c6c6;"> I alt oprettet </th>
                                    <th style="border: 1px solid #c6c6c6;"> Tilbud til r&#229;dighed </th>
                                    <th style="border: 1px solid #c6c6c6;"> I alt oprettet </th>
                                    <th style="border: 1px solid #c6c6c6;"> Kunde til r&#229;dighed </th> --}}
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th>
                                    <?php
                                    $tilbud = DB::table('tilbud')->where('company_id','=',$fetchCompany->id)->orderBy('id','DESC')->count();
                                    echo $tilbud;
                                    ?>
                                </th>
                                <th>
                                    <?php
                                    if($fetchCompany->member_ship == 'pro')
                                    {
                                        echo 'Ubegr&#230;nset';
                                    }
                                    else
                                    {
                                        if($tilbud <= 0  && count($usubs_data) <=0 )
                                        {
                                            // echo '111 - ';
                                            echo $kota['company_monthly_tilbud_limit'];
                                        }
                                        elseif($tilbud <= 0  && count($usubs_data) > 0 )
                                        {
                                            // echo '222 - ';
                                            echo $kota['company_monthly_tilbud_limit'] + $count_tilbud;
                                        }
                                        elseif($tilbud > 0  && count($usubs_data) <=0 )
                                        {
                                            // echo '333 - ';
                                            echo abs($tilbud-$kota['company_monthly_tilbud_limit']);
                                        }
                                        elseif(($tilbud > 0)  && count($usubs_data) > 0 )
                                        {
                                            // echo '444 - ';
                                            $available_tilbud = $tilbud-($kota['company_monthly_tilbud_limit'] + $count_tilbud);
                                            if($available_tilbud < 0)
                                                echo abs($available_tilbud);
                                            else
                                                echo $available_tilbud;
                                        }
                                        else
                                        {
                                            // echo '555 - ';
                                            echo $count_tilbud;
                                        }
                                    }
                                    ?>
                                </th>
                                <th>
                                    <?php
                                    $kunder = DB::table('kunder')->where('company_id','=',$fetchCompany->id)->where('deaktiveret','=',0)->count();
                                    echo $kunder;
                                    ?>
                                </th>
                                <th>
                                    @if($fetchCompany->member_ship == 'pro')
                                        Ubegr&#230;nset
                                    @else
                                        @if($kunder <= 0 && count($usubs_data) <=0 )
                                            {{ $kota['company_startup_kunde_limit'] }}
                                        @elseif($kunder <= 0 && count($usubs_data) > 0 )
                                            {{ $kota['company_startup_kunde_limit'] + $count_kunde }}
                                        @elseif($kunder > 0 && count($usubs_data) <=0)
                                            {{ abs($kunder-$kota['company_startup_kunde_limit']) }}
                                        @elseif(($kunder > 0 && $kunder < 3) && count($usubs_data) > 0)
                                            <?php
                                            $available_kunde = $kunder-($kota['company_startup_kunde_limit']+$count_kunde);
                                            if($available_kunde < 0)
                                                echo abs($available_kunde);
                                            else
                                                echo $available_kunde;
                                            ?>
                                        @else
                                            {{ $count_kunde }}
                                        @endif
                                    @endif
                                </th>
                                @if($fetchCompany->member_ship != 'basis')
                                    {{-- <th>
                                        <?php
                                        $dokumenter = DB::table('dokumenter')->where('company_id','=',$fetchCompany->id)->where('dato','!=',0)->count();
                                        echo $dokumenter;
                                        ?>
                                    </th>
                                    <th>
                                        @if($fetchCompany->member_ship == 'pro')
                                            Ubegr&#230;nset
                                        @else
                                            {{ $count_dokument }}
                                        @endif
                                    </th>
                                    <th>
                                        <?php
                                        $skabeloner = DB::table('skabeloner')->whereIn('company_id',array($fetchCompany->id))->where('dato','!=',0)->orderBy('titel','ASC')->count();
                                        echo $skabeloner;
                                        ?>
                                    </th>
                                    <th>
                                        @if($fetchCompany->member_ship == 'pro')
                                            Ubegr&#230;nset
                                        @else
                                            {{ $count_skabelon }}
                                        @endif
                                    </th> --}}
                                @endif
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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
                                    <p><strong><i class="icon-warning-sign"></i>Vil du annullere abonnementet? <br/><br/>
                                            Ved at afmelde dig er du begrænset til yderligere brug af applikationen. Såsom oprette kunde eller tilbud og mere.</strong> </p>
                                </div>
                            </h4>
                        </div>
                    </div>
                    <hr/>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <form action="{{ secure_url('/abonnement/cancel') }}" method="post" enctype="multipart/form-data">
                                @CSRF
                                <button type="submit" class="btn btn-danger pull-right confirm">Ja</button>
                            </form>
                        </div>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <button class="btn btn-primary confirm confirm-no">Ingen</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
    <script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
    @if(isset($usubs_data) AND (count($usubs_data) > 0))
        <script>
            $(document).ready(function() {
                $('.display').dataTable({"aaSorting": [[ 3, 'desc' ]],
                    "aoColumnDefs": [
                        { "iDataSort": 3, "aTargets": [ 2 ] }
                    ]});
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            var x = document.getElementById("DataTables_Table_0_filter");

            x.addEventListener("focus", myFocusFunction, true);
            x.addEventListener("blur", myBlurFunction, true);
            $('#DataTables_Table_0_filter  input[type=text]').val('Søg Abonnement');

            var dataT = $('#DataTables_Table_0_filter  input[type=text]').val();
            if(dataT=='Søg Abonnement'){
                $('#DataTables_Table_0_filter  input[type=text]').css('color', '#ACACAC');
            }


            function myFocusFunction() {
                var data = $('#DataTables_Table_0_filter  input[type=text]').val();
                if(data=='Søg Abonnement'){
                    $('#DataTables_Table_0_filter  input[type=text]').val('');
                }
            }

            function myBlurFunction() {
                var data = $('#DataTables_Table_0_filter  input[type=text]').val();
                if(data==''){
                    $('#DataTables_Table_0_filter  input[type=text]').val('Søg Abonnement');
                    $('#DataTables_Table_0_filter  input[type=text]').css('color', '#ACACAC');
                }
            }
        });
        $('.confirm-no').on("click", function (e) {
            $("#modalConfirmation").modal('hide');
        });
    </script>
    <style>
        @media (max-width: 1000px) {
            th, td {
                font-size: 10px !important;
            }

        }
        @media (min-width: 1001px) and (max-width: 1200px) {
            th, td {
                font-size: 10px !important;
            }

        }


    </style>
@endsection
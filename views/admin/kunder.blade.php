<style>
    .blinking
    {
		animation:blinkingText 1s infinite;
	}
	@keyframes blinkingText
    {
		0%{		color: red;	}
		50%{	color:transparent;	}
		100%{	color: red;	}
	}
        table.table thead th.sorting:after,
        table.table thead th.sorting_asc:after,
        table.table thead th.sorting_desc:after {
    /*        position: absolute;*/
    /*        top: 12px;
            right: 8px;
            display: block;
            font-family: FontAwesome;*/
            font-size: 12px !important;
        }
        
    </style>
@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>
 

<div class="sub-sidebar-wrapper">
    <ul>
        <li class="current"><a class="current" href="{{ secure_url('admin/kunder') }}"> Se kunder</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/kunder/opret') }}"> Opret kunder</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/clebizstats') }}"> Clebiz statistik </a></li>
        <li><a href="{{ secure_url('admin/stripe/payments') }}"> Betaling historie</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<!-- <h2>Lokaler</h2> -->
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-12">
            <div class="widget widget-orange">
              <div class="widget-title">
                <h3><i class="icon-gear"></i>  LISTE OVER KUNDER</h3>
              </div>
              <div class="widget-content" style="overflow-x:auto;">
              <div id="alert-placeholder"></div>
              <div id="successMessage" style="display: none; color: green; margin-top: 10px;"></div>


               <!-- <pre>
                    <?php
                        // print_r($companies_details);
                    ?>
                    
                </pre>-->
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead style="font-size: 15px">
                        <tr>
                            <th>Kunde</th>
                            <th>Kontakt</th>
                            <th>Adresse</th>
                            <th>Oprettet</th>
                            <th>Abonnement</th>
                            <!-- <th>Prøv info</th> -->
                            <!-- <th>Fakturerings dag</th> -->
                            <th>Udløbsdato</th>
							<th>Beskrivelse</th>
							<th>Anmodet</th>
							<th>Kvota</th>
                            <th>Seneste login</th>
                            <!-- <th>Expiry</th> -->
                            <th>Ret</th>
                            <th>Aktiver Deaktiver</th>
                            <th>Slet</th>
                            <th>Detalje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // $companies = DB::table('companies')->get();
                    //    echo '<pre>';
                    //    print_r($companies_details);
                    //    exit();
                            
                        ?>
                        @foreach($companies_details as $c)
                        <?php
                        
                       
                        $getOwner = DB::table('users')
                                        ->join('users_companies', 'users_companies.user_id', '=', 'users.id')
                                        ->where('users_companies.company_id', '=', $c->id)
                                        ->where('users.permissions', 'NOT LIKE', '%ansat%')
                                        ->orderby('users.id', 'ASC')
                                        ->first(array('users.created_at'));

                        $info = json_decode($c->setting_payment);
//                        $lastUsers = DB::table('users')
//                                        ->join('users_companies', 'users_companies.user_id', '=', 'users.id')
//                                        ->join('users_metadata', 'users_metadata.user_id', '=', 'users.id')
//                                        ->where('users_companies.company_id', '=', $c->id)
//                                        ->orderby('users.last_login', 'DESC')
//                                        ->first(array('users.last_login', 'users_metadata.first_name', 'users_metadata.last_name'));

                        $lastLogDetail = DB::table('log_detail')
                            ->where('company_id',$c->id)
                            ->where('status','success')
                            ->orderBy('id','DESC')
                            ->first();
                        $totalLoginCount = DB::table('log_detail')
                            ->where('company_id',$c->id)
                            ->where('status','success')
                            ->count();

                        if(isset($lastLogDetail->user_id)){
                            $lastLoginPerson = DB::table('users_metadata')->where('user_id',$lastLogDetail->user_id)->first();
                            $fullname = (isset($lastLoginPerson->first_name) ? $lastLoginPerson->first_name : '') . ' ' . (isset($lastLoginPerson->last_name) ? $lastLoginPerson->last_name : '');
                            $lastLoginDate = date('d-m-Y H:i:s', strtotime($lastLogDetail->log_date));
                        } else {
                            $fullname = '';
                            $lastLoginDate = '';
                        }
                        if (isset($getOwner->created_at))
                        {
                            //continue;
                        }
                        if (isset($lastUsers->last_login)) 
                        {
                            //continue;
                        }

                        // $date = new DateTime($getOwner->created_at);
                        // $lastdate = new DateTime($lastUsers->last_login);
                        // $exp_date = new DateTime($c->expairy_date);
                        if(isset($getOwner->created_at))
                            $date = $getOwner->created_at;
                        else 
                            $date = '';
                        
//                        if(isset($lastUsers->last_login))
//                            $lastdate = $lastUsers->last_login;
//                        else
//                            $lastdate = '';
                        
                        if(isset($c->expairy_date))
                            $exp_date = $c->expairy_date;
                        else 
                            $exp_date = '';
                        ?>

                        <tr style="font-size: 11px" id="kunde_row_{{ $c->id }}">
                            <th style="width:5%;">
                                <div style="display:block; float:left;">
                                {{ $c->c_name }}
                                <br>
                                CVR: {{ $c->c_cvr }}
                                </div>
                                @if(empty($c->c_cvr) && empty($c->c_adress) && empty($c->c_zip) && empty($c->c_city) && empty($c->c_phone))
                                    <br>
                                    <div style="height:10px; display:block; float:right;"><img src="{{ secure_url('_assets/img/new_img.gif') }}" height="10" /></div>
                                @endif

                            </th>
                            <th>Email: {{ $c->c_email }}<br>
                                Telefon: {{ $c->c_phone }}
                            </th>
                            <th>{{ $c->c_adress }}<br>
                                {{ $c->c_zip }} {{ $c->c_city }}
                            </th>

                            <th class="sorting_1"><span style="display:none;">{{ (isset($date) && $date != NULL)?date('Ymd', strtotime($date)):'' }}</span>{{ (isset($date) && $date != NULL)?date('d-m-Y H:i:s', strtotime($date)):'' }}</th>
                            <th>
                                @if($c->member_ship == "pro" && $info->prove == "")
                                Pro abbonnement
                                @elseif($c->member_ship == "pro" && $info->prove > "")
                                Prøveperiode
                                @elseif($c->member_ship == "proX" && $info->prove > "")
                                Prøveperiode (Deaktiveret)
                                @elseif($c->member_ship == "basis")
                                Gratis abonnement
                                @elseif($c->member_ship == "proX")
                                Pro abonnement (Deaktiveret)
                                @elseif($c->member_ship == "basisX")
                                Gratis abonnement (Deaktiveret)
                                @endif


                            </th>
                            <th data-order="{{ isset($c->subs_end) ? strtotime($c->subs_end->format('d-m-Y H:i:s')) : '' }}">
								@if(isset($c->subs_end) AND !empty($c->subs_end))
									{{ $c->subs_end->format('d-m-Y H:i:s') }}
								@endif
							</th>
							<th>
                                @if(isset($c->subscription->usubs_cancel_reason) && $c->subscription->usubs_cancel_reason == 1)
                                    @if( isset($c->subs_description) AND !empty($c->subs_description))
                                        {{ $c->subs_description }}
                                    @endif
                                @elseif(isset($c->subscription->usubs_cancel_reason) && $c->subscription->usubs_cancel_reason == 2)
                                    Anmodet om at ændre email adresse: {{$c->subscription->request_email}}
                                @endif
							</th>
							<th>
							    <center>
                                        @if((isset($c->subscription->usubs_cancel_status) && $c->subscription->usubs_cancel_status == 1) AND (isset($c->subscription->usubs_active) && $c->subscription->usubs_active == 1))
                                            @if($c->subscription->usubs_cancel_reason == 1)
                                                <a href="" title="" onclick="return confirm('Er du sikker p&aring;, at du vil opsige dette kundeabonnement? Abonnementet p&aring; denne kunde opsiges, n&aring;r der trykkes p&aring; OK!');"><span class="blinking"><i class="icon-exclamation-sign" style="font-size: 20px;"></i></span></a>
                                            @else
                                            <a href="" title="" ><span class="blinking"><i class="icon-exclamation-sign" style="font-size: 20px;"></i></span></a>
                                            @endif
                                        @endif
                                </center>
							</th>
							<th>
                                <center>
                                    @if(isset($c->subscription) AND (isset($c->subscription->usubs_customer_subsid) && $c->subscription->usubs_customer_subsid == NULL))
                                        Kunde:{{ $c->subscription->usubs_kunde_create }}
                                        Tilbud:{{ $c->subscription->usubs_tilbud_create }}
                                        @if($c->member_ship != "basis")
                                            Doks:{{ $c->subscription->usubs_dokument_create }}
                                            Skabelon:{{ $c->subscription->usubs_skabelon_create }}
                                        @endif
                                    @elseif(isset($c->subscription) AND (isset($c->subscription->usubs_customer_subsid) && $c->subscription->usubs_customer_subsid !== NULL))
                                        <i class="icon-shield" style="color:blue; font-size: 16px"></i>
                                    @endif
                                </center>
							</th>
                            <th>
                                Login-tæller ({{ $totalLoginCount }})<br>
                                {{ $lastLoginDate }}<br>
                                {{ $fullname }}
                            </th>
                            
                            <th>
                                <a href="{{ secure_url('admin/kunder/ret/'.$c->id) }}">Ret</a>
                            </th>
                            <th>
                                @if($c->member_ship == "pro" || $c->member_ship == "basis")
                                    <!-- <a href="{{ secure_url('admin/kunder/deaktiver/'.$c->id) }}">Deaktiver</a> -->
                                     <!-- Luqman code -->
                                    <!-- <a href="javascript:void(0);" onclick="deaktiverKunde({{ $c->id }})" id="toggle_link_{{ $c->id }}">Deaktiver</a> -->

                                    <a href="javascript:void(0);" onclick="toggleKunde({{ $c->id }}, 'deaktiver')" id="toggle_link_{{ $c->id }}">Deaktiver</a>
                                    @else
                                    <a href="javascript:void(0);" onclick="aktiverKunde({{ $c->id }}, 'aktiver')" id="toggle_link_{{ $c->id }}">Aktiver</a>

                                     <!-- <a href="{{ secure_url('admin/kunder/aktiver/'.$c->id) }}">Aktiver</a> -->
                                @endif
                            </th>
                            <th>
                                <a href="{{ secure_url('admin/kunder/slet/'.$c->id) }}"  onclick="return confirm('Er du sikker p&aring; at slette denne kunde? Kunden slettes n&aring;r der trykkes Ok!');">Slet</a>
                            </th>
                            <th>
                                <a href="{{ secure_url('admin/stripe/payment/'.$c->id) }}" >Udsigt</a>
                            </th>
                        </tr>
                        @endforeach
                    </tbody> 
                </table>
                <div><br><center><b><a   href="{{ secure_url('admin/kunder/opret') }}">Opret kunde</a></b></center></div>
              </div>
            </div>	
        </div>    
    </div>
</div>
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.10/css/jquery.dataTables.min.css"> -->
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.10/sorting/datetime-moment.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.blink {
  animation: blink 3s infinite;
  color: red;
}
.col-sm-6.test {
    text-align: right;
    margin-top: 18px;
}
.dt-buttons .buttons-csv {
    background-color: #d67118 !important;
    border-color: #d67118 !important;
    color: #d67118; /* Optional: change text color for better contrast */
}
.buttons-csv.buttons-html5 {
    font-size: 10px !important;
    font-style: normal;
}

@keyframes blink {
  0% {
    opacity: 1;
  }
  100% {
    opacity: 0;
    color: blue;
  }
}
</style>
<script>
    // $(document).ready(function() 
    // {
    //     //$.fn.dataTable.moment( 'd-m-Y H:i:s' );
    //     $('.display').dataTable(
    //     {	
    //         "aaSorting": [[3,'desc']],
    //         "aoColumnDefs": [{ 
    //                             "bSortable": false, 
    //                             "aTargets": [ 6, 7, 8, 9, 10, 11 ] 
    //                         }]
    //     });
    // });
    $(document).ready(function() 
    {
        $('.display').dataTable({
            "aaSorting": [[3, 'desc']],
            "aoColumnDefs": [{
                "bSortable": false,
                "aTargets": [6, 7, 8, 9, 10, 11]
            }],
            dom: "<'row'<'col-sm-4'l><'col-sm-6 test'B><'col-sm-2'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            language: {
                lengthMenu: '_MENU_'
            },
            buttons: [
                {
                    extend: 'csv',
                    text: '<i class="icon-download"></i> CSV Export',
                    bom: true,  // Enable UTF-8 BOM for proper encoding
                    fieldSeparator: ';' // ✅ Force semicolon as separator
                }
            ]
        });
        
    });

    $(document).ready(function() 
    {
        var x = document.getElementById("DataTables_Table_0_filter");
	
        x.addEventListener("focus", myFocusFunction, true);
        x.addEventListener("blur", myBlurFunction, true);
        $('#DataTables_Table_0_filter  input[type=search]').val('Søg Kunde'); 

        var dataT = $('#DataTables_Table_0_filter  input[type=search]').val();
        if(dataT=='Søg Kunde'){
            $('#DataTables_Table_0_filter  input[type=search]').css('color', '#ACACAC');
        }
	

        function myFocusFunction() {
            var data = $('#DataTables_Table_0_filter  input[type=search]').val();
            if(data=='Søg Kunde'){
                $('#DataTables_Table_0_filter  input[type=search]').val(''); 
            }
        }

        function myBlurFunction() {
            var data = $('#DataTables_Table_0_filter  input[type=search]').val();
            if(data==''){
                $('#DataTables_Table_0_filter  input[type=search]').val('Søg Kunde');
                $('#DataTables_Table_0_filter  input[type=search]').css('color', '#ACACAC');
                //$('#DataTables_Table_0_filter  input[type=text]').val('Søg Kunde');   
            }
        }


    });    

    //Luqman Code 
   
    function toggleKunde(id, action) {
        let url = '';
        let newAction = '';
        let newText = '';
        let confirmMessage = '';
        // Set URL and next toggle info
        if (action === 'deaktiver') {
            url = '{{ secure_url("admin/kunder/deaktiver") }}/' + id;
            newAction = 'aktiver';
            newText = 'Aktiver';
            //confirmMessage = 'Are you sure you want to aktiver this user?';

        } else {
            url = '{{ secure_url("admin/kunder/aktiver") }}/' + id;
            newAction = 'deaktiver';
            newText = 'Deaktiver';
            //confirmMessage = 'Are you sure you want to deaktiver this user?';

        }
        // if (!confirm(confirmMessage)) {
        //     return; // exit if user cancels
        // }

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    // Toggle link text and onclick function
                    $('#toggle_link_' + id)
                        .text(newText)
                        .attr('onclick', 'toggleKunde(' + id + ', "' + newAction + '")')
                        .css('pointer-events', 'auto');

                    // SweetAlert notification
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    }
 

    // function aktiverKunde(id, action) {
    //     let url = '';
    //     let newAction = '';
    //     let newText = '';

    //     if (action === 'aktiver') {
    //         url = '{{ secure_url("admin/kunder/aktiver") }}/' + id;
    //         newAction = 'deaktiver';
    //         newText = 'Deaktiver';
    //     } else {
    //         url = '{{ secure_url("admin/kunder/deaktiver") }}/' + id;
    //         newAction = 'aktiver';
    //         newText = 'Aktiver';
    //     }

    //     $.ajax({
    //         url: url,
    //         type: 'GET',
    //         success: function(response) {
    //             if (response.success) {
    //                 $('#toggle_link_' + id)
    //                     .text(newText)
    //                     .attr('onclick', 'aktiverKunde(' + id + ', "' + newAction + '")')
    //                     .css('pointer-events', 'auto');

    //                 Swal.fire({
    //                     icon: 'success',
    //                     title: 'Success!',
    //                     text: response.message,
    //                     timer: 3000,
    //                     showConfirmButton: false
    //                 });
    //             } else {
    //                 alert(response.message);
    //             }
    //         },
    //         error: function(xhr) {
    //             alert("Error: " + xhr.responseText);
    //         }
    //     });
    // }
    function aktiverKunde(id, action) {
        let url = '';
        let newAction = '';
        let newText = '';
        let confirmMessage = '';

        if (action === 'aktiver') {
            url = '{{ secure_url("admin/kunder/aktiver") }}/' + id;
            newAction = 'deaktiver';
            newText = 'Deaktiver';
            //confirmMessage = 'Are you sure you want to aktiver this user?';
        } else {
            url = '{{ secure_url("admin/kunder/deaktiver") }}/' + id;
            newAction = 'aktiver';
            newText = 'Aktiver';
            //confirmMessage = 'Are you sure you want to deaktiver this user?';
        }

        // if (!confirm(confirmMessage)) {
        //     return; // exit if user cancels
        // }

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#toggle_link_' + id)
                        .text(newText)
                        .attr('onclick', 'aktiverKunde(' + id + ', "' + newAction + '")')
                        .css('pointer-events', 'auto');

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    }






</script>
@endsection
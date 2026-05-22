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
        <li><a href="{{ secure_url('admin/kunder') }}"> Se kunder</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/kunder/opret') }}"> Opret kunder</a></li>
        <li class="current" style="margin-left: 20px"><a class="current" href="{{ secure_url('admin/clebizstats') }}"> Clebiz statistik </a></li>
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
                <h3><i class="icon-gear"></i>  CLEBIZ STATISTIK</h3>
              </div>
              <div class="widget-content" style="overflow-x:auto;">

               <!-- <pre>
                    <?php
                        // print_r($companies_details);
                    ?>
                </pre>-->
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead style="font-size: 15px">
                        <tr>
                            <th>id</th>
                            <th style="text-align: left;">Company Name</th>
                            <th style="text-align: left;">Email</th>
                            <th style="text-align: left;">Membership</th>
                            <th>Login count</th>
                            {{-- <th>Fail</th> --}}
                            <th>Kunder</th>
                            <th>Tilbud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // $companies = DB::table('companies')->get();
//                        echo '<pre>';
//                        print_r($companies_details);
//                        exit();
                            
                        ?>
                        @foreach($companies_data as $c)
                        <?php
                        

                        ?>

                        <tr style="font-size: 11px">

                            <th>{{ $c['id'] }}</th>
                            <th>{{ $c['c_name'] }}</th>
                            <th>{{ $c['c_email'] }}</th>
                            <th>{{ $c['member_ship'] }}</th>
                            <th style="text-align: center;">{{ $c['success'] }} <br> {{ $c['last_login'] }}</th>
                            {{-- <th>{{ $c['fail'] }}</th> --}}
                            <th>
								@foreach($c['kunder'] as $kunde)
                                    {{ $kunde->mon.'-'.$kunde->yr.' : '.$kunde->antal }}<br>
                                @endforeach
							</th>
							<th>
                                @foreach($c['tilbud'] as $tilbud)
                                    {{ $tilbud->mon.'-'.$tilbud->yr.' : '.$tilbud->antal }}<br>
                                @endforeach
							</th>
                        </tr>
                        @endforeach
                    </tbody> 
                </table>


              </div>
            </div>	
        </div>    
    </div>
</div>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.10/css/jquery.dataTables.min.css">
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.10.10/sorting/datetime-moment.js"></script>
<style>
.blink {
  animation: blink 3s infinite;
  color: red;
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
    $(document).ready(function() 
    {
        //$.fn.dataTable.moment( 'd-m-Y H:i:s' );
        $('.display').dataTable(
        {	
            "order": [[ 3, "desc" ]],
            "aoColumnDefs": 
                [{'bSortable': false, 'aTargets': [0,1,2,4,6,8,9,11] }]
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
</script>
@endsection
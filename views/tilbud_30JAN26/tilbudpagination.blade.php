@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class='current'><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
        {{-- <li><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li> --}}
        <li><a href="{{ secure_url('/tilbud/opretnew') }}"> Opret tilbud</a></li>
        <li class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}">
            <a class="{{ request()->is('tilbud/vinduespolering') ? 'current' : '' }}" href="{{ secure_url('/tilbud/vinduespolering') }}">vinduespolering</a>
        </li>
        <li class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}">
            <a class="{{ request()->is('tilbud/hovedrengoring') ? 'current' : '' }}" href="{{ secure_url('/tilbud/hovedrengoring') }}">Hovedrengøring</a>
        </li>
        <li class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}">
            <a class="{{ request()->is('tilbud/gulv') ? 'current' : '' }}" href="{{ secure_url('/tilbud/gulv') }}">Gulv</a>
        </li>
    </ul>
</div>
</div>
<link href="./datatablefiles/jquery.dataTables.min.css" rel="stylesheet">
<div class="main-content">
<h2>Tilbud</h2>
@include('layouts.oldtemplate.alert')
<div id="msg"></div>
@if(strlen($iframe) >= 2)
    <iframe style="display:none;" src="{{ $iframe }}&id={{$fetchCompany->id}}" height="300" width="100%" ></iframe> 
@endif
<div class="row ">
	<div class="col-md-12  ">
		<div class="widget" >
		    <form class="widget-content" style="padding: 20px 10px !important;" >
                <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead>
                        <tr>
                            <th>Tilbud navn</th>
                            <th>Kunde</th>
                            <th>Oprettet</th>
                            <th>Seneste ændring</th>
                            <th style="display:none;">Oprettet</th>
                            <th style="display:none;">Seneste ændring</th>
                            <th>Status</th>
                            <th>Ændre beregning</th>
                            <th>Ændre dokument</th>
                            <th>Hent PDF</th>
                            <th>Hent dørmærkater</th>
                            <th>Kopier</th>
                            <th>Slet</th>
                        </tr>
                    </thead>
                </table>
                <!-- <div style="text-align: right; margin-right:5px !important;"><br><b><a href="{{ secure_url('/tilbud/opretnew') }}" class="btn btn-primary">Opret tilbud</a></b></div> -->
                 <div style="text-align: right; margin-right:5px !important;"><br><b><a href="{{ secure_url('/tilbud/opretnew') }}" class="btn btn-primary">Opret tilbud</a></b>  <b><a href="{{ secure_url('/tilbud/vinduespolering') }}" class="btn btn-primary">vinduespolering</a></b>
                <b><a href="{{ secure_url('/tilbud/hovedrengoring') }}" class="btn btn-primary">Hovedrengøring</a></b> <b><a href="{{ secure_url('/tilbud/gulv') }}" class="btn btn-primary">Gulv</a></b>
            
            </div>
            </form>
		</div> 
    </div>
</div>

</div>
<script src="./datatablefiles/jquery-3.5.1.js"></script>
<script src="./datatablefiles/jquery.dataTables.min.js"></script>
<script>
    jQuery_new = $.noConflict();
    jQuery_new(document).ready(function()
                {
                    jQuery_new('.display').DataTable({
                        "language": {
                            //"searchPlaceholder":"Søg",
                            "searchPlaceholder":"",
                            "decimal":"",
                            "emptyTable":"Ingen tilgængelige data i tabellen",
                            "info": "Viser _START_ til _END_ af _TOTAL_",
                            "infoEmpty":"Viser 0 til 0 af 0 poster",
                            // "infoFiltered": "(filtreret fra _MAX_ total)",
                            "infoFiltered": "",
                            "infoPostFix": "",
                            "thousands": ",",
                            "lengthMenu": "Vis _MENU_",
                            "loadingRecords": "Indlæser...",
                            "processing": "Forarbejdning...",
                            "search": "",
                            "zeroRecords": "Ingen matchende registreringer fundet",
                            "paginate": {
                                "previous": "Forrige",
                                "previous": "Forrige",
                                "next" : "Næste",
                                'showing' : "Viser"},
                             "aria": {
                                        "sortAscending":  ": aktiver for at sortere kolonne stigende",
                                        "sortDescending": ": aktiver for at sortere kolonne faldende"
                                    }

                        },
                        "processing": true,
                        "serverSide": true,
                        "ajax": "{{route('clebiz.getTilbudRecordsPagination')}}",
                        "deferRender": true,
                        "order": [[ 3, "desc" ]],
                        // "aoColumnDefs": [{
                        //                     "bSortable": true,
                        //                     "aTargets": [ 6, 7, 8, 9, 10, 11 ]
                        //                 },
                        //                 {
                        //                     "iDataSort": 4,
                        //                     "aTargets": [ 2 ]
                        //                 },
                        //                 {
                        //                     "iDataSort": 5,
                        //                     "aTargets": [ 3 ]
                        //                 }]
                    });
                });
</script>
<style>
.form-control-tilbud{
    width: 100px !important;
}

.display tbody tr td{
    font-weight: bold;
}
.display tbody tr td:nth-child(5), .display tbody tr td:nth-child(6){
    display: none !important;
}
table.dataTable thead th
{
    border-bottom: 0px solid #111 !important;
}
table.dataTable.no-footer {
    border-bottom: 0px solid #111 !important;
}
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
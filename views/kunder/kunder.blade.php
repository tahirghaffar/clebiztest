@extends('layouts.oldtemplate')
@section('content')
<div class="side">
    <div class="sidebar-wrapper">
            @include('layouts.oldtemplate.sidebar')
    </div>
    <div class="sub-sidebar-wrapper">
        <ul>
            <li class='current'><a href="{{ secure_url('/kunder') }}"> Se kunder</a></li>
            <li><a href="{{ secure_url('/kunder/opret') }}"> Opret kunde</a></li>
        </ul>
    </div>
</div>
    <link href="./datatablefiles/jquery.dataTables.min.css" rel="stylesheet">
<div class="main-content">
    <h2>Kunder</h2>
    @include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-12">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Aktive kunder</h3>
                </div>
                <div class="widget-content">
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                        <thead>
                            <tr>
                                <th>Firma navn</th>
                                <th>Adresse</th>
                                <th>Seneste aktivitet</th>
                            </tr>
                        </thead>
                    </table>
                    <div class="row"><br>
                        <div class="col-md-12 col-md-12 col-sm-12">
                            <center>
                                <b><a href="{{ secure_url('/kunder/opret') }}">Opret kunde</a></b>
                                @if($fetchCompany->member_ship == 'pro')
                                <a data-toggle="modal" data-target="#kundeExcel" style="cursor: pointer; margin-left: 50px">
                                    Upload csv fil
                                </a>
                                @else
                                <a href="{{ secure_url('/kunder/subscribe?e=2') }}" style="cursor: pointer; margin-left: 50px">Upload csv fil</a>
                                <!--<a data-toggle="modal" data-target="#kundeSubscribe" style="cursor: pointer; margin-left: 50px">Upload csv fil</a>-->
                                @endif
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="kundeExcel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Upload CSV</h4>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ secure_url('kunder/upload_kunde') }}" id="priExcelForm" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 col-md-3 col-sm-12">
                            <label class="control-label">Din fil</label>
                        </div>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                            <input type="file" name="kefileupload" id="file" class="form-control" accept=".csv" required="">
                            <span class="help-block"> {{ Config::get('dk.csv_file_note') }} <br></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-3 col-sm-12">
                            <label>Bemærk venligst</label>
                        </div>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                                <pre>Filformat: <br/><br/><b>Overskrifter -</b> <br/><br/><b>Kundenavn;CVR;Adresse;Postnummer;By;Telefon;Mobil;Email</b><br/><br/><strong>Bemærk :</strong><br/><br/>-> Filen skal være i <b>UTF-8 (kommasepareret / Semikolonsepareret) CSV</b> -format.<br/><br/>-> CSV-filkolonner skal være <b>";"</b> adskilt.<br/><br/>-><strong> Navn, Adresse, Postnummer, By </strong> er obligatoriske<br/><br/>-> Postnummeret skal være <b>4 cifre</b> langt og <b>e-mailen</b> skal være gyldig.<br/><br/><strong> Vær også forsigtig med kolonnesekvensen</strong>.
                                </pre>
                        </div>
                    </div>
                    <hr/>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <input type="submit" value="Upload" name="submit" class="col-md-12 btn btn-primary btn-lg loading" />
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="kundeSubscribe" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="myModalLabel">Upload CSV</h4>
                    </div>
                    <div class="modal-body">
                        Har du flere kunder du gerne vil oprette på én gang?<br>
                        Gør det simpelt ved at uploade en csv-fil (kommasepareret fil).
                        Herved kan du tilføje hele din kundeliste ved hjælp af få klik.<br><br>
                        <b>Note:</b> Denne funktion er kun muligt ved PRO abonnement.<br><br>
                        <b>Opgradér her:</b> <a href="{{ secure_url('/kunder/subscribe/1') }}">{{ secure_url('/kunder/subscribe/1') }}</a>

                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<style>
table.dataTable thead th
{
    border-bottom: 0px solid #111 !important;
}
table.dataTable.no-footer {
    border-bottom: 0px solid #111 !important;
}
</style>
<script src="./datatablefiles/jquery-3.5.1.js"></script>
<script src="./datatablefiles/jquery.dataTables.min.js"></script>
<script  type="text/javascript">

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
                            "infoFiltered": "(filtreret fra _MAX_ total)",
                            "infoPostFix": "",
                            "thousands": ",",
                            "lengthMenu": "Vis _MENU_",
                            "loadingRecords": "Indlæser...",
                            "processing": "",
                            "search": "",
                            "zeroRecords": "Ingen matchende registreringer fundet",
                            "paginate": {
                                "previous": "Forrige",
                                "next" : "Næste",
                                'showing' : "Viser"},
                             "aria": {
                                        "sortAscending":  ": aktiver for at sortere kolonne stigende",
                                        "sortDescending": ": aktiver for at sortere kolonne faldende"
                                    }

                        },
                        "ajax": "{{secure_url('getkunder')}}",
                        "deferRender": true,
                        // "aaSorting": [[0,'asc']],
                        "order": [[ 0, "asc" ]],
                        "aoColumnDefs": [{ "iDataSort": 3, "aTargets": [ 2 ]}]
                    });
                });

jQuery_new(document).ready(function()
                {
                    var x = document.getElementById("DataTables_Table_0_filter");

                    x.addEventListener("focus", myFocusFunction, true);
                    x.addEventListener("blur", myBlurFunction, true);
                    jQuery_new('#DataTables_Table_0_filter  input[type=text]').val('Søg Kunde');

                    var dataT = $('#DataTables_Table_0_filter  input[type=text]').val();
                    if(dataT=='Søg Kunde'){
                        jQuery_new('#DataTables_Table_0_filter  input[type=text]').css('color', '#ACACAC');
                    }

                    function myFocusFunction() {
                        var data = jQuery_new('#DataTables_Table_0_filter  input[type=text]').val();
                        if(data=='Søg Kunde'){
                            jQuery_new('#DataTables_Table_0_filter  input[type=text]').val('');
                        }
                    }

                    function myBlurFunction() {
                        var data = jQuery_new('#DataTables_Table_0_filter  input[type=text]').val();
                        if(data==''){
                            jQuery_new('#DataTables_Table_0_filter  input[type=text]').val('Søg Kunde');
                            jQuery_new('#DataTables_Table_0_filter  input[type=text]').css('color', '#ACACAC');
                //$('#DataTables_Table_0_filter  input[type=text]').val('Søg Kunde');
                        }
                    }

                    jQuery_new('form').submit(function(){
                        jQuery_new(this).find('input[type=submit]').prop('disabled', true);
                        jQuery_new(".loading").val("Vent venligst");

                    });
                });
</script>

@endsection
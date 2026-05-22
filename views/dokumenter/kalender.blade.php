@extends('layouts.oldtemplate')

@section('content')
    <style type="text/css">
        .fc-header h2{
            font-weight: 600 !important;
        }
        .fc-event.holiday {
            background-color: red !important;
            border-color: red !important;
            color: white !important;
        }
    </style>

    <div class="side">
        <div class="sidebar-wrapper">
            @include('layouts.oldtemplate.sidebar')
        </div>

        <div class="sub-sidebar-wrapper">
            <ul>
                <li class='current'><a href="{{ secure_url('/kalender') }}"> Se  kalender</a></li>
                <li><a href="{{ secure_url('/kalendernote') }}"> Tilføj påmindelse</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        @include('layouts.oldtemplate.alert')
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-sm-12">

                <?php
                $besked = session('message','');
                ?>
                @if(strlen($besked) >= 2)
                    <div class="alert alert-info alert-dismissable">
                        <i class="icon-lightbulb"></i> <strong>{{ $besked }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    </div>
                @endif
                <h2>Kalender</h2>
                {{-- @if($fetchCompany->member_ship == "pro") --}}
                <div class="row ">
                    <div class="col-md-12  ">
                        <div class="widget"  id="widget_calendar">
                            <form class="widget-content" >
                                @csrf
                                <div id="calendar"></div>
                            </form>
                        </div>

                    </div>
                </div>
                {{-- @else
                    <?php

                        // $dagenspamindelser = array();
                        // $dagenspamindelser = DB::table('admin_dagenspamindelser')->orderby('id','DESC')->first();
                        // echo $dagenspamindelser->besked;
                        ?>
                --}}

                <!-- Du benytter en gratis profil.<br>
                <br>
                Kalender-funktionen er en del af CRM pakken og tilegnet Premium profiler. <br>
                Funktionen giver dig mulighed for at følge med i dine påmindelser på daglig basis, ugebasis & eller månedsvis.  <br>På denne måde har du altid et overblik over nuværende og kommende kunder & tilbud du skal i kontakt med. Der bliver samtidig sendt en direkte e-mail til dig på dine påmindelser dagen før – så du aldrig glemmer en kunde i al travlheden.  <br><br>

                Kontakt Clebiz for mere information om Premium pakken <br><b><u>895,00 kr. eks moms pr mdr.</u></b>
                <br><br>
                <i>CRM pakken koster <u>100 kr. eks moms</u> yderligere pr mdr. og indeholder påmindelsesfunktion, notefunktion (historik), kalenderfunktion samt et sæt yderligere meget lækre tilbudsskabeloner til tilbudsgivning</i> -->





                <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
                {{-- @if($fetchCompany->member_ship == "pro") --}}
                <?php
                $paamindelser = DB::table('paamindelser')->where('company_id','=',$fetchCompany->id)->orderBy('tidspunkt','ASC')->get();
                ?>

                <!-- <script>

                    $(function () {
                        var e, t, a, l, n;
                        a = new Date, t = a.getDate(), l = a.getMonth(), n = a.getFullYear(), e = $("#calendar").fullCalendar({
                            monthNames:['Januar','Februar','Marts','April','Maj','Juni','Juli','August','September','Oktober','November','December'],
                            monthNamesShort:['Jan','Feb','Mar','Apr.','Maj','Jun','Jul','Aug','Sep.','Okt.','Nov','Dec'],
                            dayNames: ['Søndag','Mandag','Tirsdag','Onsdag','Torsdag','Fredag','Lørdag'],
                            dayNamesShort: ['Søn', 'Man', 'Tir', 'Ons', 'Tor', 'Fre', 'Lør'],
                            firstDay:1,
                            allDayText:"Hele dagen",
                            buttonText: {
                                today: 'I dag',
                                day: 'Dag',
                                week:'Uge',
                                month:'Måned'
                            },
                            axisFormat: 'HH:mm',
                            timeFormat: 'H:mm',
//console.log(a);
                            columnFormat: {
                                month:  'ddd',    // Mon
                                week:  'ddd d/M', // Mon 9/7
                                day:    'dddd d/M'  // Monday 9/7
                            },
                            header: {
                                left: "prev,next today",
                                center: "title",
                                right: "month,agendaWeek,agendaDay"
                            },

                            selectable: !0,
                            selectHelper: !0,

                            editable: true,
                            events: {

                                contentType: "application/x-www-form-urlencoded;charset=UTF-8",
                                type: 'POST',
                                url: '{{ secure_url("/kalender/geteventss") }}',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    "_token": "{{ csrf_token() }}",
                                    company_id: '{{ $fetchCompany->id }}',
                                },

                                error: function(data) {
                                    console.log(data)
                                    //alert('there was an error while fetching events!');
                                },

                                textColor: 'black' // a non-ajax option
                            }
                        })
                    });
                </script> -->
          
            <script>
                $(function () {
                    var e, t, a, l, n;
                    a = new Date, t = a.getDate(), l = a.getMonth(), n = a.getFullYear(),
                    e = $("#calendar").fullCalendar({
                        monthNames:['Januar','Februar','Marts','April','Maj','Juni','Juli','August','September','Oktober','November','December'],
                        monthNamesShort:['Jan','Feb','Mar','Apr.','Maj','Jun','Jul','Aug','Sep.','Okt.','Nov','Dec'],
                        dayNames: ['Søndag','Mandag','Tirsdag','Onsdag','Torsdag','Fredag','Lørdag'],
                        dayNamesShort: ['Søn', 'Man', 'Tir', 'Ons', 'Tor', 'Fre', 'Lør'],
                        firstDay: 1,
                        allDayText: "Hele dagen",
                        buttonText: {
                            today: 'I dag',
                            day: 'Dag',
                            week: 'Uge',
                            month: 'Måned'
                        },
                        axisFormat: 'HH:mm',
                        timeFormat: 'H:mm',
                        columnFormat: {
                            month: 'ddd',
                            week: 'ddd d/M',
                            day: 'dddd d/M'
                        },
                        header: {
                            left: "prev,next today",
                            center: "title",
                            right: "month,agendaWeek,agendaDay"
                        },

                        selectable: true,
                        selectHelper: true,
                        editable: true,

                        // ✅ Two event sources (Reminders + Holidays)
                        eventSources: [
                            {
                                url: '{{ secure_url("/kalender/geteventss") }}',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    company_id: '{{ $fetchCompany->id }}'
                                },
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                contentType: "application/x-www-form-urlencoded;charset=UTF-8",
                                error: function (xhr) {
                                    console.log('Error fetching reminders:', xhr);
                                },
                                textColor: 'black'
                            },
                            {
                                url: '{{ secure_url("/kalender/geteventsHoliday") }}',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    company_id: '{{ $fetchCompany->id }}'
                                },
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                contentType: "application/x-www-form-urlencoded;charset=UTF-8",
                                error: function (xhr) {
                                    console.log('Error fetching holidays:', xhr);
                                },
                                className: 'holiday'
                            }
                        ]
                    });
                });
            </script>




                {{-- @endif --}}





            </div>
        </div>


    </div>

@endsection
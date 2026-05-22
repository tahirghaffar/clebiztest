@extends('layouts.oldtemplate')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class='current'><a href="{{ secure_url('/indstillinger') }}"> Se indstillinger</a></li>
        <li><a href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></li>
        <li><a href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></li>
        <li><a href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></li>
        <li><a href="{{ secure_url('/indstillinger/medarbejder') }}"> Ret medarbejder</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Indstillinger</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-4 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Virksomhedsinformation</h3>
                </div>
                @php
                    $userPermissions = auth()->user()->permissions;  
                    $loggedInUserIsAdmin = empty($userPermissions) || strpos($userPermissions, 'admin') !== false; 
                @endphp
                <div class="widget-content">
                    <b>{{ $fetchCompany->c_name }}</b><br>
                    <i>CVR: {{ $fetchCompany->c_cvr }}</i><br>
                    {{ $fetchCompany->c_adress }}<br>
                    {{ $fetchCompany->c_zip }} {{ $fetchCompany->c_city }}<br><br>
                    <b>Telefon: </b>{{ $fetchCompany->c_phone }}<br>
                    <b>E-mail: {{ $fetchCompany->c_email }}</b>    
                @if($loggedInUserIsAdmin)
                    <div><br><center><b><a href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></b></center></div>
                @endif
                </div>
            </div>
            
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Medarbejdere</h3>
                </div>
                <div class="widget-content" style="overflow-x:auto;">
                    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                        <thead>
                        <tr>
                            <th>Navn (e-mail)</th>
                            <th>Status</th>
                            <th>Aktiver Deaktiver</th>
                            <th>Edit</th>
                            <th>Slet</th>
                        </tr>
                        </thead>
                        <tbody>
                            <div id="msg"></div>
                            @if(strlen($besked) >= 2)
                            <div class="alert alert-info alert-dismissable">
                                <i class="icon-lightbulb"></i> <strong>{{ $besked }}</strong> 
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            </div>
                            @endif
                            <!-- Luqman code  -->
                             
                            @foreach($medarbejder as $m) 
                            <tr>
                                <td>
                                    {{ $m->first_name }} {{ $m->last_name }} ({{ $m->email }})
                                </td>

                                @php
                                    $userPermissions = auth()->user()->permissions;
                                    $rowPermissions = $m->permissions;

                                    $loggedInUserIsAdmin = empty($userPermissions) || strpos($userPermissions, 'admin') !== false;
                                    $rowUserIsEmployee = strpos($rowPermissions, 'ansat') !== false;
                                    $rowUserIsAdmin = empty($rowPermissions) || strpos($rowPermissions, 'admin') !== false;
                                @endphp

                             
                                    <td>{{$m->role ?? 'employee'}}  </td>
                                    
                                    @if($loggedInUserIsAdmin)
                                        {{-- TOGGLE BUTTON --}}
                                    @if($m->role === 'chief')
                                    <td> </td>
                             
                                    @elseif(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                                        <td> </td>
                                    @elseif($m->role  === 'clebizadmin')
                                        <td> </td>
                                    @else
                                        <td>
                                            <a href="javascript:void(0);" onclick="toggleKunde(this)" data-id="{{ $m->id }}">
                                                <i id="toggle_icon_{{ $m->id }}" class="fas {{ (string) $m->status === '1' ? 'fa-toggle-on text-success' : 'fa-toggle-off text-danger' }}"></i>
                                            </a>
                                        </td>
                                    @endif

                                    {{-- EDIT BUTTON --}}
                                    @if( auth()->user()->role === 'admin' || auth()->user()->role === 'employee') 
                                        <!-- <td><i class="fas fa-edit text-muted"></i></td> -->
                                         <td></td>
                                     @elseif($m->role  === 'clebizadmin' || $m->role === 'chief'  )
                                        <td> </td>
                                    @else
                                        <td>
                                            <a href="{{ secure_url('indstillinger/medarbejderEdit/' . $m->id) }}" class="ml-2" title="Edit">
                                                <i class="fas fa-edit text-primary"></i>
                                            </a>
                                        </td>
                                    @endif

                                    {{-- DELETE BUTTON --}}
                                    @if( auth()->user()->role === 'admin' || $m->role === 'chief' || $m->role  === 'clebizadmin' || auth()->user()->role === 'employee')
                                        <td> </td>
                                    
                                    @else
                                        <td>
                                            <a href="{{ secure_url('indstillinger/sletmedarbejder?id=' . $m->id . '&kontrol=' . $m->password) }}"
                                            onclick="return confirm('Are you sure you want to delete this employee?');">
                                                Slet
                                            </a>
                                        </td>
                                    @endif

                                        
                                        
                                    @else
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    @endif

                                
                            </tr>

                            
                            @endforeach  
                        </tbody>
                    </table>
                    <!-- <div><br><center><b><a href="{{ secure_url('/indstillinger/medarbejder') }}"> Tilføj medarbejder</a></b></center></div> -->
                    

                    @if($loggedInUserIsAdmin)
                        <div><br><center><b><a href="{{ secure_url('/indstillinger/medarbejder') }}">Tilføj medarbejder</a></b></center></div>
                    @endif
                </div>
            </div>
            
        </div> 
        <div class="col-md-4 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Stamdata</h3>
                </div>
                <div class="widget-content">
                    <b>Timeløn: </b>{{ (isset($tilbud->timeloen) ? $tilbud->timeloen : 0) }} kr.<br>
                    <b>Materiale procent: </b>{{ (isset($tilbud->materiale) ? $tilbud->materiale : 0) }} %<br>
                    <b>Løntillæg: </b>{{ (isset($tilbud->loentillaeg) ? $tilbud->loentillaeg : 0) }} %<br>
                    <b>Medarbejder timeløn.: </b>{{ (isset($tilbud->medarbjeder) ? $tilbud->medarbjeder : 0) }} kr./time<br>
                    <b>Aftentillæg: </b>{{ (isset($tilbud->aften) ? $tilbud->aften : 0) }} kr./time<br>
                    <b>Nattillæg: </b>{{ (isset($tilbud->nat) ? $tilbud->nat : 0) }} kr./time<br>
                    <b>Weekend tillæg: </b>{{ (isset($tilbud->weekend) ? $tilbud->weekend : 0) }} kr./time<br>
                    <b>Helligdagstillæg: </b>{{ (isset($tilbud->helligdagstillaeg) ? $tilbud->helligdagstillaeg : 0) }} kr./time<br>  
                    @if($fetchCompany->member_ship == 'pro')
                    <b>Lokaletype: </b>Tilret n&#248;gletal procenter<br>
                    <b>Programkode: </b>Tilret programkode<br>
                    @endif
                    @if($loggedInUserIsAdmin)
                        <div><br><center><b><a href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></b></center></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4 overblik">
            <div class="widget widget-orange">
                <div class="widget-title">
                    <h3><i class="icon-gear"></i> Logo</h3>
                </div>
                <div class="widget-content">
        @if($is_file)
            <img src="{{ $img }} " style="max-height: 100%; max-width: 100%" id="upload_logo">
        @else
            Der er ikke uploaded et logo endnu
        @endif
        @if($loggedInUserIsAdmin)
            <div><br><center><b><a href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></b></center></div>
        @endif
                  </div>
                </div>	
            </div>
        
    </div>

        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function readURL(input) 
{
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            if(e.target.result.substring(15,11) == "jpeg" || e.target.result.substring(15,11) == "pjpe")
            {
                $('#upload_logo').attr('src', e.target.result);
            }
            else
            {
                alert('Filtypen passer ikke. Muligvis er filen ikke dannet korrekt.');
            }
            
        }
        reader.readAsDataURL(input.files[0]);
    }
}
$(document).ready(function() {
	$("#passwordForm").validate({
		rules: {
			
			password: {
				required: true,
				minlength: 5
			},
			confirm_password: {
				required: true,
				minlength: 5,
				equalTo: "#password"
			},
			
		},
	});
	$("#emailForm").validate({
		rules: {

			email: {
				required: true,
				email: true
			},
		},
	});	
		
	$("#priForm").validate({
		rules: {

			adresse: "required",
			telefon: "required",
			by: "required",
			postnummer: {
				required: true,
				minlength: 4,
				maxlength: 4
			},
			email: {
				required: true,
				email: true
			},
		},
	});
	
	$("#secForm").validate({
		rules: {

			 timeloen: {
			      required: true,
			      number: true
			   },
			 koersel: {
			      required: true,
			      number: true
			   },
			 frikoersel: {
			      required: true,
			      number: true
			   },
			 loentillaeg: {
			      required: true,
			      number: true
			   },
			 materiale: {
			      required: true,
			      number: true
			   },
			 medarbjeder: {
			      required: true,
			      number: true
			   },
			 aften: {
			      required: true,
			      number: true
			   },
			 nat: {
			      required: true,
			      number: true
			   },
			 weekend: {
			      required: true,
			      number: true
			   },		  
		},
	});
});

$(document).ready(function() {
	if (!$("input[name='default']:checked").val()) {
       $('#default_1').prop('checked', true);
    }
});
//Luqman Code 
function toggleKunde(elem) {
    let id = $(elem).data('id');
    let url = '{{ secure_url("indstillinger/sletmedarbejder/deaktiver") }}' + '/' + id;
    console.log(url); 
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json', // Make sure it's treated as JSON
        success: function(response) {
            console.log("Response:", response); // ← Enhanced Debugging

            if (response && response.success) { // Check if the response is not null and has 'success'
                let icon = $('#toggle_icon_' + id);
                if (response.status === '1') { 
                    icon.removeClass('fa-toggle-off text-danger').addClass('fa-toggle-on text-success');
                } else if (response.status === '0') {
                    // User is now deactivated
                    icon.removeClass('fa-toggle-on text-success').addClass('fa-toggle-off text-danger');
                } else {
                    console.log('Unexpected status:', response.status);
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert(response.message || 'Something went wrong.');
            }
        },
        error: function(xhr) {
            console.log("AJAX Error:", xhr); // Enhanced Error Debugging
            alert("Error: " + xhr.responseText);
        }
    });
}


</script>
 
@endsection
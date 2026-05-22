@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/indstillinger') }}"> Se indstillinger</a></li>
        <li><a href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></li>
        <li ><a href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></li>
        <li><a href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></li>
        <li class='current'><a class='current' href="{{ secure_url('/indstillinger/medarbejder') }}"> Tilføj medarbejder</a></li> 
    </ul>
</div>
</div>
<div class="main-content">
<h2>Tilføj medarbejder</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/indstillinger/medarbejder/opret') }}" id="priForm">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Fornavn</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="fornavn">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Efternavn</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="efternavn">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">e-mailadresse</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="email">
                        </div>
                    </div>
                    @php
                        $userRole = auth()->user()->role;   
                        $userPermissions = auth()->user()->permissions;  
                        $loggedInUserIsAdmin = empty($userPermissions) || strpos($userPermissions, 'admin') !== false; 
                    @endphp
                    @if($userRole == 'chief' || $userRole == 'admin' || $userRole == 'clebizadmin')
                        <div class="form-group">
                            <label class="col-md-4 control-label">rolle</label>
                            <div class="col-md-8">
                                <select name="role" class="form-control" required>
                                    <option value="">Vælg rolle</option>
                                    

                                    @if($userRole == 'chief' || $userRole == 'clebizadmin')
                                        <option value="admin">administrator</option>
                                    @elseif($userRole == 'admin')
                                        <option value="salg">salg</option>
                                    @endif
                                    <option value="employee">medarbejder</option>
                                    <option value="salg">salg</option>

                                </select>
                            </div>
                        </div>
                    @endif


                    <input type="submit" value="Tilføj medarbejder" name="submit" class="col-md-12 btn btn-primary btn-lg" />    
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<style>
.error{
    color:red;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>

	$(document).ready(function() {

        $("#priForm").validate({
            rules: {

                fornavn: "required",
                efternavn: "required",
                email: {
                    required: true,
                    email: true
                },
            },
        });

        $('#priForm').dumbFormState({ 
            persistPasswords : false, // default is false, recommended to NOT do this
            persistLocal : false, // default is false, persists in sessionStorage or to localStorage
            skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
            autoPersist : true, // true by default, false will only persist on form submit
        });

        $('#priForm').submit(function(e) {
            $('#priForm').dumbFormState('remove');
            remove_all = window.setTimeout(function () { $('#priForm').dumbFormState('remove'); }, 250);
        });

    });
</script>
@endsection
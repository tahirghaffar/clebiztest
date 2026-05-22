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
        <li class='current'><a class='current' href="{{ secure_url('/indstillinger/medarbejder') }}"> Ret Medarbejder</a></li> 
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret Medarbejder</h2>
@include('layouts.oldtemplate.alert')
@if($userMetaData)   
    <div class="row"> 
        <div class="col-md-8">
            <div class="widget">  
                <form method="post" class="widget-content" action="{{ secure_url('/indstillinger/medarbejder/edit/' . $userMetaData->id) }}" id="priForm">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label class="col-md-4 control-label">Fornavn</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="fornavn" value="{{$userMetaData->first_name}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4 control-label">Efternavn</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="efternavn" value="{{$userMetaData->last_name}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4 control-label">e-mailadresse</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="email" value="{{$userMetaData->email}}">
                        </div>
                    </div>
                    @php
                        $userRole = auth()->user()->role;   
                        $userPermissions = auth()->user()->permissions;  
                        $loggedInUserIsAdmin = empty($userPermissions) || strpos($userPermissions, 'admin') !== false; 
                    @endphp
               
                    @if($userRole == 'chief' || $userRole == 'admin' || $userRole == 'clebizadmin')
                    <div class="form-group row">  
                        <label class="col-md-4 control-label">rolle</label>
                        <div class="col-md-8">
                            <select name="role" class="form-control" required>
                                <option value="">Vælg rolle</option>

                                @php
                                    $selectedRole = $userMetaData->role ?? 'employee';
                                @endphp

                                @if($userRole == 'chief' || $userRole == 'clebizadmin')
                                    <option value="admin" {{ $selectedRole == 'admin' ? 'selected' : '' }}>administrator</option>
                                @endif

                                <option value="employee" {{ $selectedRole == 'employee' ? 'selected' : '' }}>medarbejdeddr</option>

                                <option value="salg" {{ $selectedRole == 'salg' ? 'selected' : '' }}>salg</option>
                            </select>
                        </div>
                    </div>
                @endif

                    @if($userMetaData->status != 0)
                    <div class="form-group row">
                        <label class="col-md-4 control-label">Til Medarbejder</label>
                        <div class="col-md-8">
                            <input type="hidden" name="oldemailfetch" value="{{$userMetaData->email}}">
                            <input type="submit" name="action" value="Send nyt kodeord til medarbejder  {{$userMetaData->email}}"  class="btn btn-warning btn-lg btn-block" onclick="return confirm('Er du sikker på, at du vil sende et nyt kodeord til medarbejderen?');" />
                        </div>
                         
                        
                    </div>
                    @endif
 
                    <input type="submit" name="action" value="Ret Medarbejder" class="btn btn-primary btn-lg btn-block" />

                    <!-- <input type="submit" value="Ret Medarbejder" name="submit" class="col-md-12 btn btn-primary btn-lg" />     -->
                </form>
            </div>	    
        </div>    
    </div>

@endif
        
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

        // $('#priForm').dumbFormState({ 
        //     persistPasswords : false, // default is false, recommended to NOT do this
        //     persistLocal : false, // default is false, persists in sessionStorage or to localStorage
        //     skipSelector : null, // takes jQuery selector of items you DO NOT want to persist 
        //     autoPersist : true, // true by default, false will only persist on form submit
        // });

        $('#priForm').submit(function(e) {
            $('#priForm').dumbFormState('remove');
            remove_all = window.setTimeout(function () { $('#priForm').dumbFormState('remove'); }, 250);
        });

    });
</script>
@endsection
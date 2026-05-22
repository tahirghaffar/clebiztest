@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/admin/lokaler') }}"> Se lokaler</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('/admin/lokaler/opret') }}"> Opret lokale</a></li>
        <li><br><br><a href="{{ secure_url('/admin/indstillinger') }}"> Se indstillinger</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Clebiz dashboard</h2>
@include('layouts.oldtemplate.alert')
Her kan senere laves et dashboard 
<br/><br/>

</div>
@endsection
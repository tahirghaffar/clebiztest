@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/admin/opdatering') }}"> Se opdateringer</a></li>
        <li><a href="{{ secure_url('/admin/opdatering/opret') }}"> Opret opdatering</a></li>
        <li><a href="{{ secure_url('admin/dagenspamindelser') }}"> Se dagens påmindelser</a></li>
        <li><a href="{{ secure_url('admin/dagenspamindelser/opret') }}"> Opret dagens påmindelser</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Admin forside</h2>
@include('layouts.oldtemplate.alert')
Her kan laves et dashboard når vi har samlet produkterne.. <a href="{{ secure_url('admin/member') }}"> Se medlemsliste</a>
<br/><br/>
</div>
@endsection
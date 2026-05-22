@extends('layouts.oldtemplate')
@section('content')
<div class="side">
    <div class="sidebar-wrapper">
        @include('layouts.oldtemplate.sidebar')
    </div>
</div>
<div class="main-content">
<h2>Din konto er deaktiveret</h2>
@include('layouts.oldtemplate.alert')
<div class="row">
    <div class="col-md-12">
        Beklager din konto kan ikke benyttes grundet den er deaktiveret. Kontakt Clebiz for mere information.
    </div>
</div>
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
@endsection
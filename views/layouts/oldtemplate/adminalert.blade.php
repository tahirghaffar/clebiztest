
@php
$besked = Session::get('message');
@endphp

@if(strlen($besked) >= 2)
<div class="alert alert-info alert-dismissable">
  <i class="icon-lightbulb"></i> <strong>{{ $besked }}</strong> 
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
</div>
@endif

@php 
$advarsel = Session::get('warning'); 
@endphp

@if(strlen($advarsel) >= 2)
<div class="alert alert-danger alert-dismissable">
  <i class="icon-warning-sign"></i> <strong>{{ $advarsel }}</strong> 
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
</div>
@endif

@if($errors->any())
@php
$GLOBALS['error'] =  $errors->first();
@endphp
<div class="alert alert-danger alert-dismissable">
  <i class="icon-warning-sign"></i> <strong>E-mail fejl</strong> 
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
</div>
@endif

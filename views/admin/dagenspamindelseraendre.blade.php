@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/admin/opdatering') }}"> Se opdateringer</a></li>
        <li><a href="{{ secure_url('admin/opdatering/opret') }}"> Opret opdatering</a></li>
        <li><a href="{{ secure_url('admin/dagenspamindelser') }}"> Se dagens påmindelser</a></li>
        <li><a href="{{ secure_url('admin/dagenspamindelser/opret') }}"> Opret dagens påmindelser</a></li>
        <li class="current"><a class="current" href="#"> Ændre dagens påmindelser</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Dagens påmindelser</h2>
@include('layouts.oldtemplate.alert')
    <div class="row ">
        <div class="col-md-8  ">
            <div class="widget" >
                <form method="post"  class="widget-content"  id="priForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $id }}">
                    <div class="form-group">
                        <label class="col-md-4 control-label">Titel</label>
                        <div class="col-md-8">
                            <input type="text" name="titel" class="form-control" value="<?php echo $opdateringer->titel; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Besked</label>
                        <div class="col-md-8">
                            <textarea class="col-md-12"  name="besked" rows="10"><?php echo $opdateringer->besked; ?></textarea>
                        </div>
                    </div>
                    <br>
                    <input type="submit" value="Dagens påmindelser" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                </form>
            </div>
        </div>
    </div>
</div>
<style>.error{ color:red; }</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {
    $("#priForm").validate({
		rules: {
            titel: "required",
            besked: "required",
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
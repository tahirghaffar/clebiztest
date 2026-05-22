@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('admin/lokaler') }}"> Se lokaler</a></li>
        <li class="current" style="margin-left: 20px"><a class="current" href="{{ secure_url('admin/lokaler/opret') }}"> Opret lokale</a></li>
        <li><br><br><a href="{{ secure_url('admin/indstillinger') }}"> Se indstillinger</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Opret lokaletype</h2>
@include('layouts.oldtemplate.alert')
<div class="row ">
	<div class="col-md-8  ">
		<div class="widget" >
		<form method="post"  class="widget-content" id="priForm">
            @csrf
              	<div class="form-group">
	                <label class="col-md-4 control-label">Lokalenavn</label>
	                <div class="col-md-8">
						<input type="text" name="titel" class="form-control">
	                </div>
              	</div>
              	<div class="form-group">
	                <label class="col-md-4 control-label">Areal</label>
	                <div class="col-md-8">
						<input type="text" name="areal" class="form-control">
	                </div>
              	</div>
              	<div class="form-group">
	                <label class="col-md-4 control-label">Hurtig valg?</label>
	                <div class="col-md-8">
	                	<select name="hurtig"  class="form-control">
                            <option value="0">Nej</option>
                            <option value="1">Ja</option>
                        </select>
						
	                </div>
              	</div>
            	
            	
            	
				<h4>Nøgletal (indtast i sekunder)</h4>
				@foreach($koder as $i=>$k)
				@if($i != 176)
				<div class="form-group">
	                <label class="col-md-4 control-label">{{ $k }}:</label>
	                <div class="col-md-8">
						<input type="text" name="keynumber_{{ $i }}" class="form-control">
	                </div>
              	</div>
				@endif
				<?php $i++; ?>
				@endforeach
            	
              	
              	
              	<input type="submit" value="Opret lokaletype" name="submit" class="col-md-12 btn btn-primary btn-lg" />

</form>
		</div>
		
	</div>
</div>
</div>
<style>.error{ color: red; }</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
$(document).ready(function() {
	$("#priForm").validate({
		rules: {

			titel: "required",
			areal: {
      required: true,
      digits: true
    },
			@foreach($koder as $k)
			keynumber_{{ $i }}: {
      required: true,
      digits: true
    },

			
			<?php $i++; ?>
			@endforeach
			
			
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
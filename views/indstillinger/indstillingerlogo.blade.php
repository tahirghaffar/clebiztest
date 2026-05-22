@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/indstillinger') }}"> Se indstillinger</a></li>
        <li class='current'><a class='current' href="{{ secure_url('/indstillinger/logo') }}"> Ret logo</a></li>
        <li ><a href="{{ secure_url('/indstillinger/stamdata') }}"> Ret virksomhedsinformation</a></li>
        <li><a href="{{ secure_url('/indstillinger/prisertilbud') }}"> Ret stamdata</a></li>
        <li><a href="{{ secure_url('/indstillinger/medarbejder') }}"> Tilføj medarbejder</a></li>    
    </ul>
</div>
</div>
<div class="main-content">
<h2>Ret Logo</h2>
@include('layouts.oldtemplate.alert')
    <div class="row">
        <div class="col-md-8">
            <div class="widget">
                <form method="post" class="widget-content" action="{{ secure_url('/indstillinger/logo') }}" id="logoForm" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-4 control-label">Vælg logo</label>
                        <div class="col-md-8">
                            <input type="file" name="fileupload" id="file" onchange="readURL(this);"  class="form-control" >
                            <span class="help-block">Bemærk venligst at logo skal være i JPEG (JPG), PNG eller GIF format</span>
                        </div>
                    </div> 
                    <div class="form-group">
                        <center>
                            <img src="{{ $img }}" style="max-height: 250px; max-width: 250px" id="upload_logo">
                        </center>
                    </div>
                    <input type="submit" value="Opdater logo" name="submit" class="col-md-12 btn btn-primary btn-lg" />    
                </form>
            </div>	    
        </div>    
    </div>


        
</div>
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
<META HTTP-EQUIV="EXPIRES" CONTENT="Mon, 22 Jul 2002 11:12:01 GMT">
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
	function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
				//var _validFileExtensions = [".jpg", ".jpeg", ".bmp", ".gif", ".png"];
				reader.onload = function (e) {
				//alert(e.target.result.substring(14,11)); exit;

				if(e.target.result.substring(14,11) == "bmp" || e.target.result.substring(14,11) == "gif" || e.target.result.substring(15,11) == "jpeg" || e.target.result.substring(15,11) == "pjpe" || e.target.result.substring(14,11) == "png")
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
</script>
@endsection
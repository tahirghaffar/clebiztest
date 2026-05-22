@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('/dokumenter') }}"> Se dokumenter</a></li>
        <li class='current'><a href="{{ secure_url('/dokumenter/upload') }}"> Upload dokument</a></li>
        <li><a href="{{ secure_url('/dokumenter/skabelon') }}"> Opret skabelon</a></li> 
    </ul>
</div>
</div>
<div class="main-content">
<h2>Upload dokument</h2>
@include('layouts.oldtemplate.alert')
<div class="row ">
    <div class="col-md-8">
        <div class="widget" >
            <form method="post" action="{{ secure_url('dokumenter/uploaded') }}" id="priForm" class="widget-content"  enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="col-md-4 control-label">Dokument navn</label>
                    <div class="col-md-8">
                        <input type="text" name="navn" class="form-control">
                        @if ($errors->has('navn'))
                            <span class="text-danger">{{ $errors->first('navn') }}</span>
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">Din fil</label>
                    <div class="col-md-8">
                        <input type="file" name="fileupload" id="file" class="form-control" >
                        @if ($errors->has('fileupload'))
                            <span class="text-danger">{{ $errors->first('fileupload') }}</span>
                        @endif
                        <span class="help-block">Bemærk vi kun acceptere .pdf filer<br><a href="http://www.freepdfconvert.com/" target="_blank">Tryk her for at koveretere dine dokumenter til PDF</a></span>
                    </div>
                </div>
                <input type="submit" value="Upload dokument" name="submit" class="col-md-12 btn btn-primary btn-lg" />
            </form>
        </div>
    </div>
</div>


        
</div>
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
<META HTTP-EQUIV="EXPIRES" CONTENT="Mon, 22 Jul 2002 11:12:01 GMT">
<style>
.error
{
    color: red;
}
.text-danger{
    color: red !important;
}
</style>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script>
// $(document).ready(function() {
// 	$("#priForm").validate({
// 		rules: {
// 			navn: "required",
// 			fileupload: "required|mimes:pdf|max:5120",
// 		},
// 	});
// });
</script>
@endsection
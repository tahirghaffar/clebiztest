@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li><a href="{{ secure_url('admin/opdatering') }}"> Se opdateringer</a></li>
        <li><a href="{{ secure_url('admin/opdatering/opret') }}"> Opret opdatering</a></li>
        <li class="current"><a class="current" href="{{ secure_url('admin/dagenspamindelser') }}"> Se dagens påmindelser</a></li>
        <li><a href="{{ secure_url('admin/dagenspamindelser/opret') }}"> Opret dagens påmindelser</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Dagens påmindelser</h2>
@include('layouts.oldtemplate.alert')
<div class="row">
        <div class="col-md-12">
            <div class="widget widget-orange">
              <div class="widget-title">
    
                <h3><i class="icon-gear"></i> Dagens påmindelser</h3>
              </div>
              <div class="widget-content">
                  
    <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
        <thead>
            <tr>
                <th>Titel</th>
                <th>Dato</th>
                <th>Ændre Dagens påmindelser</th>
                <th>Slet</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dagenspamindelser as $o)
            <tr>
                <td>{{ $o->titel }}</td>
                <td>{{ date("d/m - Y H:i:s",$o->dato) }}</td>
            <td><a href="{{ secure_url('admin/dagenspamindelser/aendre/'.$o->id) }}"> Ændre</a></td>
            <td><a onclick="deleteit({{$o->id}}); return false;" href="#" > Slet</a></td>
            </tr>
            @endforeach
        </tbody>
    
    </table>
                  
                  <div><br><center><b><a   href="{{ secure_url('admin/dagenspamindelser/opret') }}">Opret dagens påmindelser</a></b></center></div>
              </div>
            </div>	
        </div>
        
    </div>
</div>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
<script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
<script>
$(document).ready(function() {
                                $('#kunderTable').dataTable();
                            });
function deleteit(id)
{
    if(confirm('Are you sure you want to delete it?') == true)
    {
        window.location = '<?=secure_url("admin/dagenspamindelser/slet/'+id+'") ?>';
    }
} 
</script>
@endsection
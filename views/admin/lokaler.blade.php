@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.adminsidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class="current"><a class="current" href="{{ secure_url('admin/lokaler') }}"> Se lokaler</a></li>
        <li style="margin-left: 20px"><a href="{{ secure_url('admin/lokaler/opret') }}"> Opret lokale</a></li>
        <li><br><br><a href="{{ secure_url('admin/indstillinger') }}"> Se indstillinger</a></li>
    </ul>
</div>
</div>
<div class="main-content" style="height:100% !important;">
<h2>Lokaler</h2>
@include('layouts.oldtemplate.alert')
<div class="row">
        <div class="col-md-12">
            <div class="widget widget-orange">
              <div class="widget-title">
    
                <h3><i class="icon-gear"></i> Lokale typer</h3>
              </div>
              <div class="widget-content">
                  
            <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
                    <thead>
                        <tr>
                            <th>Titel</th>
                            <th>Rediger</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lokaler as $l)
                        <tr>
                            <td>{{ $l->lokale_navn }}</td>
                            <td><a href="{{ secure_url('admin/lokaler/ret/'.$l->id) }}"> Rediger</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                
                </table>
                  
                  <div><br><center><b><a   href="{{ secure_url('admin/lokaler/opret') }}">Opret lokaletype</a></b></center></div>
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
</script>
@endsection
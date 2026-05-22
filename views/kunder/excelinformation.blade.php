@extends('layouts.oldtemplate')
@section('content')
<div class="side">
<div class="sidebar-wrapper">
    @include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
    <ul>
        <li class='current'><a href="{{ secure_url('/kunder') }}"> Se kunder</a></li>
        <li><a href="{{ secure_url('/kunder/opret') }}"> Opret kunde</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Kunder</h2>
<div class="alert alert-warning">
	<a class="close" data-dismiss="alert" href="#">×</a>
	<h4 align="center"><i class="icon-warning-sign"></i><strong>Bemærk:</strong> Ugyldige formater fremhæves med lyserødt, de uploades ikke.</h4>
</div>   
 <div class="row">
        <div class="col-md-12">
            <div class="widget widget-orange">
                <div class="widget-title">
                    @if(count($data) > 0)
                    <h3><i class="icon-gear"></i> UPLOADED KUNDE</h3>
                    @else
                    <h3><i class="icon-gear"></i>  KUNDER</h3>
                    @endif
                </div>
                <div class="widget-content">
                    @if(count($data) > 0)
                    <form method="post" action="{{ secure_url('/kunder/approve_kunders') }}" id="priForm" enctype="multipart/form-data">
                        @csrf
                        <div class="widget-content" style="overflow-x:auto;">
                            <table cellpadding="0" cellspacing="0" border="0" class="table table-responsive" width="100%">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Firmanavn</th>
                                        <th>CVR</th>
                                        <th>Adresse</th>
                                        <th>Postnummer</th>
                                        <th>By</th>
                                        <th>Telefon</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Fejl</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i= 1 ?>
                                    @foreach($data as $key => $info)
                                    <tr style="font-size: 14px">
                                            <td width="1%">
                                                {{ $i++ }}
                                            </td>
                                            <td width="15%" {{ (isset($info['exist']) || isset($info['name_empty'])) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['kundenavn']) AND !empty($info['kundenavn']) ) ? $info['kundenavn'] : '' }}
                                            </td>
                                            <td>
                                                {{ ( isset($info['cvr']) AND !empty($info['cvr']) ) ? $info['cvr'] : '' }}
                                            </td>
                                            <td {{ isset($info['adr_empty']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['adresse']) AND !empty($info['adresse']) ) ? $info['adresse'] : '' }}
                                            </td>
                                            <td {{ isset($info['post_empty']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['postnummer']) AND !empty($info['postnummer']) ) ? $info['postnummer'] : '' }}
                                            </td>
                                            <td {{ isset($info['city_empty']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['by']) AND !empty($info['by']) ) ? $info['by'] : '' }}
                                            </td>
                                            <td {{ isset($info['telefn_invalid']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['telefon']) AND !empty($info['telefon']) ) ? $info['telefon'] : '' }}
                                            </td>
                                            <td {{ isset($info['mobile_invalid']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['mobil']) AND !empty($info['mobil']) ) ? $info['mobil'] : '' }}
                                            </td>
                                            <td {{ isset($info['email_invalid']) ? "bgcolor=pink" : '' }}>
                                                {{ ( isset($info['email']) AND !empty($info['email']) ) ? $info['email'] : '' }}
                                            </td>
                                            <td {{ !empty($info['description']) ? "bgcolor=#ff6f1a" : '' }}>
                                                {{ ( isset($info['description']) AND !empty($info['description']) ) ? $info['description'] : '' }} 
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="row">
                            @if(isset($verify_count) AND ($verify_count == 1))
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                    <a href="{{ secure_url('/kunder/uploadedkunde') }}" class="btn btn-default btn-lg pull-left" >
                                        <i class=" icon-circle-arrow-left"></i> Tilbage
                                    </a>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <center>
                                        <input type="submit" class="btn btn-primary btn-lg" value="Gem">
                                    </center>
                                </div>
                            @else 
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <a href="{{ secure_url('kunder/tilbagekunder') }}" class="btn btn-default btn-lg pull-left" >
                                        <i class=" icon-circle-arrow-left"></i> Tilbage
                                    </a>
                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-12">
                                        <div class="alert alert-warning">
                                            <a class="close" data-dismiss="alert" href="#">×</a>
                                            <h4 align="center"><i class="icon-warning-sign"></i> Intet at overføre </h4>
                                        </div>
                                </div>
                            @endif
                        </div>
                    </form>
                    @else 
                    <div class="widget-content">
                            <center>
                                <p> <b> Ingen data fundet </b></p>
                            </center>
                        </div>
                        <br/>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <a href="{{ secure_url('kunder') }}" class="btn btn-default btn-lg pull-left" >
                                    <i class=" icon-circle-arrow-left"></i> Tilbage 
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>	    
        </div>    
    </div>

    
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
        <script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script>
        
        
</div>
@endsection
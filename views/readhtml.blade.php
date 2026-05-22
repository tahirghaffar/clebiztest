<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
    <title>Read Html</title>
    <style>
        td{ border: 2px solid black; }
        .greentd{ border: 2px solid #AAFF00 !important; }
        .redtd{ border: 2px solid red !important; }
        h3, label{ display: inline-block; margin: 8px; }
    </style>
</head>
<body>
<h3>Total Counter : </h3><label>{{ $totalcounter }}</label>
<table style="width: 100%;">
    @foreach($records as $i=>$record)
    <tr>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['sr']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['id']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['titel']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['company_id']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['tilbudOprettet']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['tilbudRettet']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;">{{$record['contentService1']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2">{{$record['contentEservice']}}</td>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;" rowspan="2"><input type="button" value="Submit" sr_val="{{$record['sr']}}" class="btnSubmit" docId="{{$record['id']}}" /></td>
    </tr>
    <tr>
        <td class="td{{$record['sr']}}" style="border: 2px solid black;">{{$record['contentService2']}}</td>
    </tr>
    
    @endforeach
</table>
<!--@if($limit > 50)
    @if($previous == 0)
        <a href="{{secure_url('readHtmlLimited/')}}">Previous</a>
    @else
        <a href="{{secure_url('readHtmlLimited/'.$previous)}}">Previous</a>
    @endif

@endif
&nbsp; &nbsp;
@if($limit < $totalcounter)
<a href="{{secure_url('readHtmlLimited/'.$limit)}}">Next</a>
@endif-->
<div>
@if($limit > 50)
    <div style="display:inline-block; float:left; margin-right: 8px;">
    @if($previous == 0)
        <a href="{{secure_url('readHtmlLimited')}}">Previous</a>
    @else
        <a href="{{secure_url('readHtmlLimited/'.$previous.'/'.$previouspage)}}">Previous</a>
    @endif
    </div>
@endif
@foreach($paginations as $pagination)
    <div style="display:inline-block; float:left; margin-right: 8px;">
    @if($pagination['page_no'] == 0)
        @if($pageno != $pagination['page_no'])
            <a href="{{secure_url('readHtmlLimited')}}">
        @endif
            {{($pagination['page_no']+1)}}
        @if($pageno != $pagination['page_no'])
            </a>
        @endif
    @else
        @if($pageno != $pagination['page_no'])
            <a href="{{secure_url('readHtmlLimited/'.$pagination['previous'].'/'.$pagination['page_no'])}}">
        @endif
                {{($pagination['page_no']+1)}}
        @if($pageno != $pagination['page_no'])
            </a>
        @endif
    @endif
    </div>
@endforeach
@if($limit < $totalcounter)
    <div style="display:inline-block; float:left;">
    <a href="{{secure_url('readHtmlLimited/'.$limit.'/'.$nextpage)}}">Next</a>
    </div>
@endif
</div>
<script type="text/javascript">
    $(document).on('click', '.btnSubmit', function() {
        var sr_val = $(this).attr("sr_val");
        $.ajax({
                type:"POST",
                url: "{{secure_url('readedHtml')}}",
                data: { 
                        _token : '{{ csrf_token() }}',
                        offerId: $(this).attr('docId')  
                    },
                success:function(data){
                    if(data == 1)
                    {
                        $(".td"+sr_val).addClass("greentd");
                    }
                    else
                    {
                       $(".td"+sr_val).addClass("redtd"); 
                    }
                }
            });
    });
    /*$.post("{{URL::to('/')}}/tilbud/retLokalerLine",
    {
            _token : "{{ csrf_token() }}",
            data_type: "C",
            tilbud_id: tilbudId,
            data: json_lokaler_line
    },
    function(data){
    }).fail(function(){
        alert('5. Internal Server Error');
    });*/
</script>
</body>
</html>
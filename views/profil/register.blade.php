<html>
<body>
<form method="POST" action="{{ secure_url('/regnewuser') }}" id="myregform">
<input type="text" name="_token" id="_token" value="{{ csrf_token() }}">
</form>
<script>
    //window.parent.$("#myformtoken").val("ddddddddddddddd");
    // setTimeout(function(){
    //     window.onmessage = function(e) {
    //         //if (e.data == 'hello') {
    //         console.log(e.data);
    //         document.getElementById("_token").value = e.data;
    //         //}
    //     };
    // },5000);
    setTimeout(function(){
        var tok = document.getElementById("_token").value;
        console.log(tok);
        window.top.postMessage(tok+"____TGH", '*');

    },2000);

</script>
</body>
</html>
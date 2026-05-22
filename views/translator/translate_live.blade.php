@php
$txt = str_replace('Æ', '&#198;', $txt);
$txt = str_replace('Ø', '&#216;', $txt);
$txt = str_replace('Å', '&#197;', $txt);
$txt = str_replace('æ', '&#230;', $txt);
$txt = str_replace('Æ', '&#198;', $txt);
$txt = str_replace('ø', '&#248;', $txt);
$txt = str_replace('å', '&#229;', $txt);

if(isset($ln) && !empty($ln))
{
    if($ln == 'da'){
        $default_ln = 'en';
    }
    else
    {
        $default_ln = 'da';
    }
}
else
{
    $ln = 'da';
    $default_ln = 'en';
}
@endphp
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head>
    <meta http-equiv="Content-Language" content="da" />
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <style>
a.gflag {
    vertical-align: middle;
    font-size: 16px;
    padding: 1px 0;
    background-repeat: no-repeat;
    background-image: url(//gtranslate.net/flags/16.png);
}

a.gflag img {
    border: 0;
}

a.gflag:hover {
    background-image: url(//gtranslate.net/flags/16a.png);
}

#goog-gt-tt {
    display: none !important;
}

.goog-te-banner-frame {
    display: none !important;
}

.goog-te-menu-value:hover {
    text-decoration: none !important;
}

body {
    top: 0 !important;
    /*color:#fff !important;*/
}
.sls
{
    top:-13px !important;
}
</style>
<script>
    window.onload = function() {
        doGTranslate('{{ $default_ln }}|{{ $ln }}');
    };
  function googleTranslateElementInit2() {new google.translate.TranslateElement({pageLanguage: '{{ $default_ln }}',autoDisplay: true}, 'google_translate_element2');}


		    /* <![CDATA[ */
		    eval(function(p, a, c, k, e, r) {
		        e = function(c) {
		            return (c < a ? '' : e(parseInt(c / a))) + ((c = c % a) > 35 ? String.fromCharCode(c + 29) : c.toString(36))
		        };
		        if (!''.replace(/^/, String)) {
		            while (c--) r[e(c)] = k[c] || e(c);
		            k = [function(e) {
		                return r[e]
		            }];
		            e = function() {
		                return '\\w+'
		            };
		            c = 1
		        };
		        while (c--)
		            if (k[c]) p = p.replace(new RegExp('\\b' + e(c) + '\\b', 'g'), k[c]);
		        return p
		    }('6 7(a,b){n{4(2.9){3 c=2.9("o");c.p(b,f,f);a.q(c)}g{3 c=2.r();a.s(\'t\'+b,c)}}u(e){}}6 h(a){4(a.8)a=a.8;4(a==\'\')v;3 b=a.w(\'|\')[1];3 c;3 d=2.x(\'y\');z(3 i=0;i<d.5;i++)4(d[i].A==\'B-C-D\')c=d[i];4(2.j(\'k\')==E||2.j(\'k\').l.5==0||c.5==0||c.l.5==0){F(6(){h(a)},G)}g{c.8=b;7(c,\'m\');7(c,\'m\')}}', 43, 43, '||document|var|if|length|function|GTranslateFireEvent|value|createEvent||||||true|else|doGTranslate||getElementById|google_translate_element2|innerHTML|change|try|HTMLEvents|initEvent|dispatchEvent|createEventObject|fireEvent|on|catch|return|split|getElementsByTagName|select|for|className|goog|te|combo|null|setTimeout|500'.split('|'), 0, {}))
</script>

{{-- <script src="{{ public_path('translate/js/element.js') }}"></script> --}}
<script src="{{ secure_url('translate/js/element.js') }}"></script>
</head>
<body class="sls">
@php
    $txt = iconv('iso-8859-1','utf-8',$txt);    
    echo "<span style='font: 400 13.3333px Arial;'>$txt</span>";
@endphp
<div style="display: none;">
<form>
  <div id="google_translate_element2" ></div>
</form>
</div>
</body>
</html>
@extends('layouts.oldtemplate')
@section('content')

    @php
        $randomDate = new DateTime();
        function num_to_word($val)
        {
        $array  = array(
                0                   => 'nul',
                1                   => 'en',
                2                   => 'to',
                3                   => 'tre',
                4                   => 'fire',
                5                   => 'fem',
                6                   => 'seks',
                7                   => 'syv',
                8                   => 'otte',
          );
        echo $array[$val];
          # code...
        }
            function convert_number_to_words($number)
            {
            $number = str_replace(",",".",$number);

            $hyphen      = '';
                $conjunction = 'og';
                $separator   = '';
                $negative    = 'negativ ';
                $decimal     = ' komma ';
                $dictionary  = array(
                    0                   => 'nul',
                    1                   => 'en',
                    2                   => 'to',
                    3                   => 'tre',
                    4                   => 'fire',
                    5                   => 'fem',
                    6                   => 'seks',
                    7                   => 'syv',
                    8                   => 'otte',
                    9                   => 'ni',
                    10                  => 'ti',
                    11                  => 'elleve',
                    12                  => 'tolv',
                    13                  => 'tretten',
                    14                  => 'fjorten',
                    15                  => 'femten',
                    16                  => 'seksten',
                    17                  => 'sytten',
                    18                  => 'atten',
                    19                  => 'nitten',
                    20                  => 'tyve',
                    30                  => 'tredive',
                    40                  => 'fyrre',
                    50                  => 'halvtres',
                    60                  => 'tres',
                    70                  => 'halvfjerds',
                    80                  => 'firs',
                    90                  => 'halvfems',
                    100                 => 'hundred',
                    1000                => 'tusind',
                    1000000             => 'million',
                    1000000000          => 'milliard',
                    1000000000000       => 'billion',
                    1000000000000000    => 'billiard',
                    1000000000000000000 => 'trillion'
                );

                if (!is_numeric($number)) {
                    return false;
                }

                if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
                    // overflow
                    trigger_error(
                        'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                        E_USER_WARNING
                    );
                    return false;
                }

                if ($number < 0) {
                    return $negative . convert_number_to_words(abs($number));
                }

                $string = $fraction = null;

                if (strpos($number, '.') !== false) {
                    list($number, $fraction) = explode('.', $number);
                }

                switch (true) {
                    case $number < 21:
                        $string = $dictionary[$number];
                        break;
                    case $number < 100:
                        $tens   = ((int) ($number / 10)) * 10;
                        $units  = $number % 10;
                if ($units) {
                            $string = $hyphen . $dictionary[$units].'og';
                        }
                        $string .= $dictionary[$tens];

                        break;
                    case $number < 1000:
                        $hundreds  = $number / 100;
                        $remainder = $number % 100;
                        $string = $dictionary[$hundreds] . '' . $dictionary[100];
                        if ($remainder) {
                            $string .= $conjunction . convert_number_to_words($remainder);
                        }
                        break;
                    default:
                        $baseUnit = pow(1000, floor(log($number, 1000)));
                        $numBaseUnits = (int) ($number / $baseUnit);
                        $remainder = $number % $baseUnit;
                        $string = convert_number_to_words($numBaseUnits) . '' . $dictionary[$baseUnit];
                        if ($remainder) {
                            $string .= $remainder < 100 ? $conjunction : $separator;
                            $string .= convert_number_to_words($remainder);
                        }
                        break;
                }

                if (null !== $fraction && is_numeric($fraction)) {
                    $string .= $decimal;
                    $words = array();
                    foreach (str_split((string) $fraction) as $number) {
                        $words[] = $dictionary[$number];
                    }
                    $string .= implode(' ', $words);
                }

                return $string;
            }

            function extention($value)
            {
                $allowedExts = array(".jpeg", ".jpg", ".png", ".bmp",".gif");
                for($i=0; $i < count($allowedExts); $i++)
                {
                    if (is_file(public_path('virksomhedLogo/'.$value.$allowedExts[$i])))
                    {

                        return $allowedExts[$i];
                    }
                }
            }


            $fetchCompany = DB::table('companies')
                                ->join('users_companies', 'users_companies.company_id', '=', 'companies.id')
                                ->where('users_companies.user_id', '=', Auth::user()->id)
                                ->first(array('companies.id', 'companies.c_name', 'companies.c_cvr', 'companies.c_email', 'companies.c_phone', 'companies.member_ship', 'companies.c_city', 'companies.c_zip', 'companies.c_adress','companies.setting_payment','companies.c_modul_translate','companies.tilbud_number','companies.c_modul_basisydelse'));

            if($id == null)
            {
                $ex = explode("/",$_SERVER["REQUEST_URI"]);
                if($ex[2] == "tekst")
                {
                    $id = (int) $ex[3];
                }
                elseif($ex[3] == "tekst")
                {
                    $id = (int) $ex[4];
                }
                elseif($ex[4] == "tekst")
                {
                    $id = (int) $ex[5];
                }
                elseif($ex[5] == "tekst")
                {
                    $id = (int) $ex[6];
                }
                elseif($ex[6] == "tekst")
                {
                    $id = (int) $ex[7];
                }
                elseif($ex[7] == "tekst")
                {
                    $id = (int) $ex[8];
                }
            }
            $tilbud = DB::table('tilbud')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$id)
                            ->first();

            $data_count = DB::table('tilbud_details')
                            ->where('tilbud_id','=', $tilbud->id)
                            ->orderBy('row_index', 'ASC')
                            ->orderBy('id', 'ASC')
                            ->count();
            if($data_count > 0)
            {            
                $data = DB::table('tilbud_details')
                            ->where('tilbud_id','=', $tilbud->id)
                            ->orderBy('row_index', 'ASC')
                            ->orderBy('id', 'ASC')
                            ->get();
                $data = $tilbud;
            }
            else
            {
                if(isset($tilbud->tilbudsData))
                {
                    $data = json_decode($tilbud->tilbudsData);
                    // $data = $tilbud;
                }
                else
                {
                    $data = [];    
                }
            } 
            
            $kunde = $kundeAtts= array();
            $kunde = DB::table('kunder')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('id','=',$tilbud->kundeid)
                        ->first();
            if(isset($kunde))
            {
                $kundeAtts = DB::table('kunder_kontaktperson')
                                ->where('kunde_id','=',$kunde->id)
                                ->orderby('id','ASC')
                                ->get();
            }


            $default=0;

            if(isset($kundeAtts) && count((array)$kundeAtts)>0)
            {
                foreach ($kundeAtts as $key => $value)
                {
                    if($value->default==1)
                    {
                        $default=1;
                        $value->id;

                        $kundeAtt= DB::table('kunder_kontaktperson')
                                        ->where('id','=',$value->id)
                                        ->orderby('id','ASC')
                                        ->first();
                        break;
                    }
                }
            }

            if($default==0 && count((array)$kundeAtts)>0)
        {
                $kundeAtt = DB::table('kunder_kontaktperson')
                                ->where('kunde_id','=',$kunde->id)
                                ->orderby('id','ASC')
                                ->first();
            }

            $koder = array(0 => '110',1 => '111',2 => '210',3 => '211',4 => '220',5 => '221',6 => '222',7 => '310',8 => '311',9 => '320',10 => '321',11 => '322',12 => '330',13 => '331',14 => '332',15 => '333',16 => '410',17 => '411',18 => '420',19 => '421',20 => '422',21 => '430',22 => '431',23 => '432',24 => '433',25 => '440',26 => '441',27 => '442',28 => '443',29 => '444',30 => '510',31 => '511',32 => '520',33 => '521',34 => '522',35 => '530',36 => '531',37 => '532',38 => '533',39 => '540',40 => '541',41 => '542',42 => '543',43 => '544',44 => '550',45 => '551',46 => '552',47 => '553',48 => '554',49 => '555',50 => '610',51 => '611',52 => '620',53 => '621',54 => '622',55 => '630',56 => '631',57 => '632',58 => '633',59 => '640',60 => '641',61 => '642',62 => '643',63 => '644',64 => '650',65 => '651',66 => '652',67 => '653',68 => '654',69 => '655',70 => '660',71 => '661',72 => '662',73 => '663',74 => '664',75 => '665',76 => '666',77 => '710',78 => '711',79 => '720',80 => '721',81 => '722',82 => '730',83 => '731',84 => '732',85 => '733',86 => '740',87 => '741',88 => '742',89 => '743',90 => '744',91 => '750',92 => '751',93 => '752',94 => '753',95 => '754',96 => '755',97 => '760',98 => '761',99 => '762',100 => '763',101 => '764',102 => '765',103 => '766',104 => '770',105 => '771',106 => '772',107 => '773',108 => '774',109 => '775',110 => '776',111 => '777',);

            $maaneder = array("januar","februar","marts","april","maj","juni","juli","august","september","oktober","november","december",);

            $dato = date("d",$tilbud->tilbudOprettet).'. '.$maaneder[date("n",$tilbud->tilbudOprettet)-1].' '.date("Y",$tilbud->tilbudOprettet);

            $date_formate=explode('-', $dato);
            $new_dated   =   $date_formate[0];

            if(date("n") >= 3)
            {
                $thisYear = date("Y");
            }
            else
            {
                $thisYear = date("Y")-1;
            }
            $nextYear = $thisYear+1;

            $skabelon = DB::table('skabeloner')
                            ->where('titel','=',$tilbud->id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->orderby('id','ASC')
                            ->first();

            $custom_template=$skabelon->relation==1? true: false;

            $clnt_template  = $skabelon->type;

            $medarbejder = DB::table('users')
                                ->join('users_metadata','users_metadata.user_id','=','users.id')
                                ->join('users_companies','users_companies.user_id','=','users.id')
                                ->where('users_companies.company_id','=',$fetchCompany->id)
                                ->get(array('users_metadata.first_name','users_metadata.last_name'));

            $user = Auth::user()->get();
            $user_metadata = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first(array('users_metadata.first_name','users_metadata.last_name'));

            if($custom_template)
            {
                $search[] = '[[Virksomhed]]';
                $replace[] = isset($kunde->navn)?$kunde->navn:'';

                $search[] = '[[Telefon]]';
                $replace[] = isset($kunde->telefon)?$kunde->telefon:'';
                $search[] = '[[Email]]';
                $replace[] = isset($kunde->email)?$kunde->email:'';

                $search[] = '[[Navn]]';
                $replace[] = isset($kundeAtt->navn)?$kundeAtt->navn:'';

                $search[] = '[[Kontaktperson]]';
                $replace[] = isset($kundeAtt->navn)?$kundeAtt->navn:'';

                $search[] = '[[CVR]]';
                $replace[] = isset($kunde->cvr)?$kunde->cvr:'';
                $search[] = '[[Adresse]]';
                $replace[] = isset($kunde->adresse)?$kunde->adresse:'';


                $search[] = '[[Zip]]';
                $replace[] = isset($kunde->postnummer)?$kunde->postnummer:'';

                $search[] = '[[By]]';
                $replace[] = isset($kunde->by)?$kunde->by:'';

                $search[] = '[[Post]]';
                $replace[] = isset($kunde->postnummer)?$kunde->postnummer:'';

                $search[] = '[[Dato]]';
                $replace[] = isset($new_dated)?$new_dated:'';

                $search[] = '[[dato]]';
                $replace[] = isset($dato)?$dato:'';

                $search[] = '[[KundeNaven]]';
                $replace[] = isset($kunde->navn)?$kunde->navn:'';

            }
            else
            {

                $search[] = '[[Virksomhed]]';
                $replace[] = isset($fetchCompany->c_name)?$fetchCompany->c_name:'';

                $search[] = '[[Telefon]]';
                $replace[] = isset($fetchCompany->c_phone)?$fetchCompany->c_phone:'';


                $search[] = '[[Email]]';
                $replace[] = isset($user["email"])?$user["email"]:'';


                $search[] = '[[Navn]]';
                $replace[] = (isset($user_metadata->first_name)?$user_metadata->first_name:'') . ' ' . (isset($user_metadata->last_name)?$user_metadata->last_name:'');

                $search[] = '[[Kontaktperson]]';
                $replace[] = isset($kundeAtt->navn)?$kundeAtt->navn:'';

                $search[] = '[[CVR]]';
                $replace[] = isset($fetchCompany->c_cvr)?$fetchCompany->c_cvr:'';
                $search[] = '[[Adresse]]';
                $replace[] = isset($fetchCompany->c_adress)?$fetchCompany->c_adress:'';

                $search[] = '[[Zip]]';
                $replace[] = isset($fetchCompany->c_zip)?$fetchCompany->c_zip:'';

                $search[] = '[[By]]';
                $replace[] = isset($fetchCompany->c_city)?$fetchCompany->c_city:'';

                $search[] = '[[Post]]';
                $replace[] = isset($kunde->postnummer)?$kunde->postnummer:'';

                $search[] = '[[Dato]]';
                $replace[] = isset($new_dated)?$new_dated:'';

                $search[] = '[[dato]]';
                $replace[] = isset($dato)?$dato:'';

                $search[] = '[[KundeNaven]]';
                $replace[] =  isset($kunde->navn)?$kunde->navn:'';

            }
            $search_url = $replace_url = array();
            $search_url[] = '..\/..\/..\/..\/';
            $replace_url[] = 'http:\/\/app.clebiz.dk\/';

            $search_url[] = 'test.clebiz.dk\/app\/public\/';
            $replace_url[] = 'app.clebiz.dk\/';

            $breakdown = str_replace($search,$replace,$skabelon->indhold);
            $breakdown = str_replace($search_url,$replace_url,$breakdown);
            $breakdown=json_decode($breakdown);

            if($breakdown == null)
            {
                json_decode( $skabelon->indhold, true, 9 );
                $json_errors = array(
                                        JSON_ERROR_NONE => 'No error has occurred',
                                        JSON_ERROR_DEPTH => 'The maximum stack depth has been exceeded',
                                        JSON_ERROR_CTRL_CHAR => 'Control character error, possibly incorrectly encoded',
                                        JSON_ERROR_SYNTAX => 'Syntax error',
                                    );
                echo 'Last error : ', $json_errors[json_last_error()], PHP_EOL, PHP_EOL;
            }

            $ext=extention(md5($fetchCompany->id));

            if(is_file(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext)))
            {
                list($Headerwidth, $Headerheight) = getimagesize(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext));
                //.'?datetime='.$randomDate->getTimestamp()
                $split = 250/120;
                $localSplit = $Headerwidth/$Headerheight;
                if($localSplit >= $split)
                {
                    if($Headerwidth > 250)
                    {
                        $Headerwidth = 250;
                    }
                    $Headerheight = $Headerwidth/$localSplit;
                }
                else
                {
                    if($Headerheight > 120)
                    {
                        $Headerheight = 120;
                    }
                    $Headerwidth = $Headerheight*$localSplit;
                }

                // $breakdown->contentHeader = str_replace('[[ LogoStor]]','<img src="'.URL::base().'/virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp().'" width="'.$Headerwidth.'" height="'.$Headerheight.'" style="max-height: 120px; max-width: 250px" id="upload_logoHeader">',$breakdown->contentHeader);
                $breakdown->contentHeader = str_replace('[[LogoStor]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Headerwidth.'" height="'.$Headerheight.'" style="max-height: 120px; max-width: 250px" id="upload_logoHeader">',$breakdown->contentHeader);
                $breakdown->contentHeader = str_replace('[[ LogoStor]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Headerwidth.'" height="'.$Headerheight.'" style="max-height: 120px; max-width: 250px" id="upload_logoHeader">',$breakdown->contentHeader);


            }
            else
            {
                $breakdown->contentHeader = str_replace('[[ LogoStor]]','',$breakdown->contentHeader);
                $breakdown->contentHeader = str_replace('[[LogoStor]]','',$breakdown->contentHeader);
            }

            if(is_file(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext)))
            {
                // list($Forsidewidth, $Forsideheight) = getimagesize(URL::base().'/virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp());
                list($Forsidewidth, $Forsideheight) = getimagesize(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext));
                //.'?datetime='.$randomDate->getTimestamp()
                $split = 650/290;
                $localSplit = $Forsidewidth/$Forsideheight;
                if($localSplit >= $split)
                {
                    if($Forsidewidth > 650)
                    {
                    $Forsidewidth = 650;
                    }

                    $Forsideheight = $Forsidewidth/$localSplit;
                }
                else
                {
                    if($Forsideheight > 290)
                    {
                        $Forsideheight = 290;
                    }
                    $Forsidewidth = $Forsideheight*$localSplit;
                }

                $breakdown->contentForside = str_replace('[[LogoLille]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Forsidewidth.'" height="'.$Forsideheight.'" style="max-height: 290px; max-width: 650px">',$breakdown->contentForside);
                $breakdown->contentForside = str_replace('[[ LogoLille]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Forsidewidth.'" height="'.$Forsideheight.'" style="max-height: 290px; max-width: 650px">',$breakdown->contentForside);

            }
            else
            {
                $breakdown->contentForside = str_replace('[[ LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",$breakdown->contentForside);
                $breakdown->contentForside = str_replace('[[LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",$breakdown->contentForside);
            }

            $sider = array();
            $tjeckSider = array();


            if($custom_template)
            {
            // print_r($data->dokumenterSorted_cus); exit;
                foreach(explode(",",$data->dokumenterSorted_cus) as $d)
                {


                    if($d[0] == "s")
                    {
                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Introduktionsbrev'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                        if(substr($d, 5) == 'nservice' || substr($d, 5) == 'NService') { $n = 'Service'; }
                        if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest' ) { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo' ) { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal' ) { $n = 'Personale'; }

                        $sider[] = array(
                                'id' => substr($d, 5),
                                'callid' => 'content'.ucfirst(substr($d, 5)),
                                'type' => $d[0],
                                'navn' => $n
                        );

                        $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

                        if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
                        {
                            $aftaleSET = 1;
                            if($data->priceVindueIndvendige > 0
                                    || $data->priceVindueUdvendige > 0
                                    || $data->priceVindueInterne > 0
                                    || $data->priceVindueAfrensning > 0
                                    || $data->priceVindueAndet > 0
                            )
                            {
                                $sider[] = array(
                                        'id' => 'vindue',
                                        'callid' => 'contentVindue',
                                        'type' => $d[0],
                                        'navn' => 'Vinduespolering'
                                );
                                $tjeckSider[] = 'contentVindue';
                            }

                            if($data->priceGulv > 0)
                            {
                                $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                );
                                $tjeckSider[] = 'contentGulv';
                            }

                            if($data->extraHoved > 0)
                            {
                                $sider[] = array(
                                        'id' => 'hoved',
                                        'callid' => 'contentHoved',
                                        'type' => $d[0],
                                        'navn' => 'Hovedrengøring'
                                );
                                $tjeckSider[] = 'contentHoved';
                            }
                        }
                    }
                    else {

                        $dok = DB::table('dokumenter')
                                    ->where('id','=',substr($d, 4))
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if($dok != null)
                        {
                            $sider[] = array(
                                    'id' => substr($d, 4),
                                    'callid' => $dok->titel, //NaVN
                                    'type' => $d[0],
                                    'ref' => $dok->filnavn, //Pdf
                                    'navn' => $dok->titel
                            );
                        }

                    }
                }

                if(!isset($aftaleSET)){
                    if($data->priceVindueIndvendige > 0
                            || $data->priceVindueUdvendige > 0
                            || $data->priceVindueInterne > 0
                            || $data->priceVindueAfrensning > 0
                            || $data->priceVindueAndet > 0
                    )
                    {
                        $sider[] = array(
                                'id' => 'vindue',
                                'callid' => 'contentVindue',
                                'type' => 's',
                                'navn' => 'Vinduespolering'
                        );
                        $tjeckSider[] = 'contentVindue';
                    }

                    if($data->priceGulv > 0)
                    {
                        $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if($data->extraHoved > 0)
                    {
                        $sider[] = array(
                                'id' => 'hoved',
                                'callid' => 'contentHoved',
                                'type' =>'s',
                                'navn' => 'Hovedrengøring'
                        );
                        $tjeckSider[] = 'contentHoved';
                    }
                }

            }
            else
            {
                foreach(explode(",",$data->dokumenterSorted) as $d)
                {

                    if($d[0] == "s")
                    {
                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Introduktionsbrev (dette bilag)'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Tilbudsspecifikation'; }
                        if(substr($d, 5) == 'service') { $n = 'Servicebeskrivelse'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Rengøringsinstruktion'; }
                        if(substr($d, 5) == 'aftale') { $n = 'Udkast til Serviceaftale'; }


                        $sider[] = array(
                                'id' => substr($d, 5),
                                'callid' => 'content'.ucfirst(substr($d, 5)),
                                'type' => $d[0],
                                'navn' => $n
                        );
                        $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

                        if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
                        {
                            $aftaleSET = 1;
                            if($data->priceVindueIndvendige > 0
                                    || $data->priceVindueUdvendige > 0
                                    || $data->priceVindueInterne > 0
                                    || $data->priceVindueAfrensning > 0
                                    || $data->priceVindueAndet > 0
                            )
                            {
                                $sider[] = array(
                                        'id' => 'vindue',
                                        'callid' => 'contentVindue',
                                        'type' => $d[0],
                                        'navn' => 'Vinduespolering'
                                );
                                $tjeckSider[] = 'contentVindue';
                            }

                            if($data->priceGulv > 0)
                            {
                                $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                );
                                $tjeckSider[] = 'contentGulv';
                            }

                            if($data->extraHoved > 0)
                            {
                                $sider[] = array(
                                        'id' => 'hoved',
                                        'callid' => 'contentHoved',
                                        'type' => $d[0],
                                        'navn' => 'Hovedrengøring'
                                );
                                $tjeckSider[] = 'contentHoved';
                            }

                        }
                    }
                    else {

                        $dok = DB::table('dokumenter')
                                    ->where('id','=',substr($d, 4))
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if($dok != null)
                        {
                            $sider[] = array(
                                    'id' => substr($d, 4),
                                    'callid' => $dok->titel, //NaVN
                                    'type' => $d[0],
                                    'ref' => $dok->filnavn, //Pdf
                                    'navn' => $dok->titel
                            );
                        }

                    }
                }

                if(!isset($aftaleSET))
                {
                    if($data->priceVindueIndvendige > 0
                            || $data->priceVindueUdvendige > 0
                            || $data->priceVindueInterne > 0
                            || $data->priceVindueAfrensning > 0
                            || $data->priceVindueAndet > 0
                    )
                    {
                        $sider[] = array(
                                'id' => 'vindue',
                                'callid' => 'contentVindue',
                                'type' => 's',
                                'navn' => 'Vinduespolering'
                        );
                        $tjeckSider[] = 'contentVindue';
                    }

                    if($data->priceGulv > 0)
                    {
                        $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if($data->extraHoved > 0)
                    {
                      $sider[] = array(
                              'id' => 'hoved',
                              'callid' => 'contentHoved',
                              'type' =>'s',
                              'navn' => 'Hovedrengøring'
                      );
                      $tjeckSider[] = 'contentHoved';
                  }
              }
            }

            $lokalerTotal = array();
            $start = 0;
            if(isset($data->lokalebetegnelse))
            {
                foreach(@$data->lokalebetegnelse as $l)
                {
                    $lokalerTotal[$start]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l));
                    $start++;
                }
            }

            $start = 0;
            if(isset($data->kvm))
            {
                foreach(@$data->kvm as $l)
                {
                    $lokalerTotal[$start]["kvm"] = $l;
                    $start++;
                }
            }
            $start = 0;
            if(isset($data->hverdag))
            {
                foreach(@$data->hverdag as $l)
                {
                    $lokalerTotal[$start]["hverdag"] = $l;
                    $start++;
                }
            }
            $start = 0;
            if(isset($data->floortype)){
                foreach($data->floortype as $fRowIndex => $l)
                {
                    $lokalerTotal[$start]["floortypecode"] = $l . (isset($data->floorcode->$fRowIndex) ? ('.'.$data->floorcode->$fRowIndex) : '');
                    $start++;
                }
            }
            $start = 0;
            if(isset($data->bemaerkning))
            {
                foreach($data->bemaerkning as $l)
                {
                    $lokalerTotal[$start]["bemaerkning"] = $l;
                    $start++;
                }
            }

            $start = 0;
            if(isset($data->sideskift_val))
            {
                foreach($data->sideskift_val as $l)
                {
                    $lokalerTotal[$start]["sideskift_val"] = $l;
                    $start++;
                }
            }

            $first = 0;

            $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';


            $first = 0;
            $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';

            if($custom_template)
            {
                $bg_right  = secure_url('/pdf_images/bg_right.png');

                if (file_exists($bg_right))
                {
                    $bg_right  = secure_url('/pdf_images/bg_right.png');
                }

                $roomsList='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
        $roomsList.='<tr>';

        $roomsList.='<td style="width:190px; border-right:1px solid #99cc33; vertical-align"  >';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:130px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align: top; height: 80px; ">&nbsp</td>';
        $roomsList.='</tr>  ';
        $roomsList.='<tr>';
        $roomsList.='<td>';
        $roomsList.='<span style="font-family: calibri; font-size:26pt; color:#7F7F7F;">5<span>|SERVICE</span>';
        $roomsList.='</td>';
        $roomsList.='</table>';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:500px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td>';


        $roomsList.='<b style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">LOKALEFORTEGNELSE</b><br>';

        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">PÅ DENNE SIDE KAN DU SE, </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">HVILKE RENGØRINGSPROFILER </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">HVER ENKELT LOKALEKATE-</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">GORI ER BLEVET FORSYNET </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">MED.</span><br><br>';

        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">ENDVIDERE FREMGÅR AREAL</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">FOR HVER LOKALEKATEGORI </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">SAMT BEMÆRKNINGER, HVIS </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">DET ER RELEVANT FOR VUR-</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">DERINGEN AF TILBUDDET.</span><br>';
        $roomsList.='</td>';
        $roomsList.='</tr>';

        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align: top; height: 338px; ">&nbsp</td>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:165px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align:bottom;"> ';
        $roomsList.='<img src="'.$bg_right.'" style="width:175px;">';
        $roomsList.='</td>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='</td>';

        $roomsList.='<td width="490" style="vertical-align:top" >';
        $roomsList.='<table cellpadding="0" cellspacing="0" border="0" width="490px" >';
        $roomsList.='<tr><td style="vertical-align: top; height: 150px; ">&nbsp</td></tr>';



          $roomsList.='<tr>';

          $roomsList .= '<td style="border-bottom: 1px solid #99cc33;border-top: 1px solid #99cc33; width:100px; height:150px; font-family: calibri; font-size: 8pt; border-right: 1px solid #99cc33;text-align: center" ><b>Lokaleart</b></td>';

            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 30px; top: 50px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-right:1px solid #99cc33; border-bottom:1px solid #99cc33; font-family: calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 30px; top: 50px;"  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';


            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 30px; top: 50px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';

            $roomsList .= '<td style="border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 20px; "  ><b>Lokalekode</b></div></td>';

        $roomsList .= '<td style="border-bottom: 1px solid #99cc33;  border-top: 1px solid #99cc33; border-right: 1px solid #99cc33;width:150px; font-family: calibri; font-size: 8pt; text-align: center"><b>Bemærkning</b></td>';
          $roomsList.='</tr>';

        $roomListTest = 0;
        $term_loop=1;
        $total_no_of_rows = 0;
        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {
            $total_no_of_rows++;
            $roomsList .= '<tr>';
            $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 8pt; border-right: 1px solid #99cc33;border-left: 1px solid #99cc33; line-height:15px; padding-left:10px">' . $lokalerTotal[$i]["lokalebetegnelse"] . '</td>';

            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {

                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background:#F0F0F0"><b>1</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background: #F0F0F0"><b>1</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background: #F0F0F0"><b>0</b></td>';

            } else {
                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background: #F0F0F0"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background: #F0F0F0"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 11pt; border-right: 1px solid #99cc33;text-align: center;background: #F0F0F0"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</b></td>';
            }
         $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 8pt; border-right: 1px solid #99cc33; text-align:center">' . strtoupper(@$lokalerTotal[$i]["floortypecode"]) . '</td>';


            $roomsList .= '<td style="border-bottom: 1px solid #99cc33;font-family: calibri; font-size: 8pt; border-right: 1px solid #99cc33;padding-left:7px ">' . $lokalerTotal[$i]["bemaerkning"] . '</td>';
            $roomsList .= '</tr>';
         $roomListTest++;
            // if ($roomListTest >= 19 && count($lokalerTotal)-1 != $roomListTest) {
            if (@$lokalerTotal[$i]["sideskift_val"] == 1) {
               $term_loop++;
                $roomsList.='</table>';
                $roomsList.='</td>';
                $roomsList.='</tr>';
                $roomsList.='</table>';
              if($total_no_of_rows != count($lokalerTotal) - 1)
              {
                  $roomsList .= '<div class="pagebreak"><!-- pagebreak --></div>';
                  $roomsList .='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
                  $roomsList.='<tr>';


                  $roomsList.='<td style="width:190px; border-right:1px solid #99cc33; vertical-align"  >';
                  $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:130px; ">';
                  $roomsList.='<tr>';
                  $roomsList.='<td style="vertical-align: top; height: 98px; ">&nbsp</td>';
                  $roomsList.='</tr>  ';
                  $roomsList.='<tr>';
                  $roomsList.='<td>';
                  $roomsList.='<span style="font-family: calibri; font-size:26pt; color:#7F7F7F;">5<span>|SERVICE</span>';
                  $roomsList.='</td>';
                  $roomsList.='</tr>';
                  $roomsList.='</table>';
                  $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:500px; ">';
                  $roomsList.='<tr>';
                  $roomsList.='<td>';


                  $roomsList.='<b style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">LOKALEFORTEGNELSE</b><br>';

                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">PÅ DENNE SIDE KAN DU SE, </span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">HVILKE RENGØRINGSPROFILER </span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">HVER ENKELT LOKALEKATE-</span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">GORI ER BLEVET FORSYNET </span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">MED.</span><br><br>';

                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">ENDVIDERE FREMGÅR AREAL</span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">FOR HVER LOKALEKATEGORI </span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">SAMT BEMÆRKNINGER, HVIS </span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">DET ER RELEVANT FOR VUR-</span><br>';
                  $roomsList.='<span style="padding-left:0;font-family: calibri; font-size:13.2px; color:#7F7F7F;">DERINGEN AF TILBUDDET.</span><br>';
                  $roomsList.='</td>';
                  $roomsList.='</tr>';

                  $roomsList.='<tr>';
                  $roomsList.='<td style="vertical-align: top; height: 338px; ">&nbsp</td>';
                  $roomsList.='</tr>';
                  $roomsList.='</table>';
                  $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:165px; ">';
                  $roomsList.='<tr>';
                  $roomsList.='<td style="vertical-align:bottom;"> ';
                  $roomsList.='<img src="'.$bg_right.'" style="width:175px;">';
                  $roomsList.='</td>';
                  $roomsList.='</tr>';
                  $roomsList.='</table>';
                  $roomsList.='</td>';

                  $roomsList.='<td width="490" style="vertical-align:top" >';
                  $roomsList.='<table cellpadding="0" cellspacing="0" border="0" width="490px" >';
                  $roomsList.='<tr><td style="vertical-align: top; height: 168px; ">&nbsp</td></tr>';

                  $roomsList.='<tr>';

                  $roomsList .= '<td style="border-bottom: 1px solid #99cc33;border-top: 1px solid #99cc33; width:100px; height:150px; font-family: calibri; font-size: 8pt; border-right: 1px solid #99cc33;text-align: center" ><b>Lokaleart</b></td>';

                  $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 30px; top: 50px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

                  $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-right:1px solid #99cc33; border-bottom:1px solid #99cc33; font-family: calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 30px; top: 50px;"  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';


                  $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 30px; top: 50px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';

                  $roomsList .= '<td style="border-top:1px solid #99cc33; border-bottom:1px solid #99cc33; border-right:1px solid #99cc33; font-family: calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 20px; "  ><b>Lokalekode</b></div></td>';

                  $roomsList .= '<td style="border-bottom: 1px solid #99cc33;  border-top: 1px solid #99cc33; border-right: 1px solid #99cc33;width:150px; font-family: calibri; font-size: 8pt; text-align: center"><b>Bemærkning</b></td>';
                  $roomsList.='</tr>';
                }
                $roomListTest = 0;
            }
        }

        $total_rows=$term_loop*19;

        $rows_print=count($lokalerTotal)-1;

        $empty_rows=$total_rows-$rows_print;

        $roomsList.='</table>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='</table>';


        $roomsList.='</tr>';
        $roomsList.='</table>';



        $clientList='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
        $clientList.='<tr>';
        $clientList.='<td style="vertical-align:top" >';
        $clientList.='<table cellpadding="0" cellspacing="0" border="0" width="660px" >';
        $clientList.='<tr><td style="vertical-align: top; height: 76px; ">&nbsp</td></tr>';

        $clientList.='<tr><td colspan="7"><span style="font-family:verdana;font-size:12pt; line-height:45pt;"><b>Rengøringsinstruktion 1:3</b></span></td></tr>';
        $clientList.='<tr>';

        $clientList .='<td style="border-bottom: 1px solid #FF0000;border-top: 1px solid #FF0000;border-left: 1px solid #FF0000; width:150px; height:150px; font-family: verdana; font-size: 8pt; border-right: 1px solid #FF0000;text-align: center" ><b>Lokaleart</b></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 50px; top: 70px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 70px; "  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 70px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Lokakekode</b></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Areal</b></div></td>';

        $clientList .='<td style="border-top: 1px solid #FF0000;  border-bottom: 1px solid #FF0000; border-right:1px solid #FF0000; width:150px; max-width:150px; font-family: verdana; font-size: 8pt; text-align:center"><b>Bemærkninger</b></td>';

        $clientList.='</tr>';
        $term=1;
        $roomListTst = 0;
        $total_no_of_rows = 0;
        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {
            $total_no_of_rows++;
            $clientList .= '<tr>';
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: calibri; font-size: 9pt; border-right: 1px solid #FF0000;border-left: 1px solid #FF0000; padding-left:7px">' . $lokalerTotal[$i]["lokalebetegnelse"] . '</td>';

            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>1</b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>1</b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>0</b></td>';
            } else {
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</b></td>';

            }
            /* $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000; text-align:center">' . $lokalerTotal[$i]["kvm"] . '</td>';*/
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b>' . (isset($lokalerTotal[$i]["floortypecode"]) ? strtoupper($lokalerTotal[$i]["floortypecode"]) : '') . '</b></td>';
            /*$roomList .= '<td style="border-bottom: 1px solid #666666;width:69px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</td>';*/


            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px ">' . $lokalerTotal[$i]["kvm"] . '</td>';

            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: verdana; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px ">' . $lokalerTotal[$i]["bemaerkning"] . '</td>';
            $clientList .= '</tr>';
            $roomListTst++;
            // if ($roomListTst >= 19 && count($lokalerTotal) - 1 != $roomListTst) {
            if (isset($lokalerTotal[$i]["sideskift_val"]) && $lokalerTotal[$i]["sideskift_val"] == 1)
            {
                $clientList.='</table>';
                $clientList.='</td>';
                $clientList.='</tr>';
                $clientList.='</table>';
                if($total_no_of_rows != count($lokalerTotal) - 1)
                {
                  $clientList .= '<div class="pagebreak"><!-- pagebreak --></div>';

                  $clientList.='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
                  $clientList.='<tr>';
                  $clientList.='<td style="vertical-align:top" >';
                  $clientList.='<table cellpadding="0" cellspacing="0" border="0" width="660px" >';

                  $clientList.='<tr><td style="vertical-align: top; height: 94px; ">&nbsp</td></tr>';
                  $clientList.='<tr>';

                  $clientList.='<tr><td colspan="7"><span style="font-family:verdana;font-size:12pt; line-height:45pt;"><b>Rengøringsinstruktion 1:3</b></span></td></tr>';
                  $clientList.='<tr>';

                  $clientList .='<td style="border-bottom: 1px solid #FF0000;border-top: 1px solid #FF0000;border-left: 1px solid #FF0000; width:150px; height:150px; font-family: verdana; font-size: 8pt; border-right: 1px solid #FF0000;text-align: center" ><b>Lokaleart</b></td>';

                  $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt; width:88px !important"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 50px; top: 70px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

                  $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 70px; "  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';
                  $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 70px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';
                  $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Lokalekode</b></div></td>';

                  $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Areal</b></div></td>';


                  $clientList .='<td style="border-top: 1px solid #FF0000;  border-bottom: 1px solid #FF0000; border-right:1px solid #FF0000; width:150px;  max-width:150px; font-family: verdana; font-size: 8pt; text-align:center"><b>Bemærkninger</b></td>';
                  $clientList.='</tr>';
                }

              $roomListTst = 0;
            }
        }
        $total_rows=$term_loop*19;
        $rows_print=count($lokalerTotal)-1;
        $empty_rows=$total_rows-$rows_print;

        $clientList.='</table>';
        $clientList.='</td>';
        $clientList.='</tr>';
        $clientList.='</table>';
            }
            else
            {


        $roomList = '<table style="border-top: 1px solid #666666; width:714px !important; border-left: 1px solid #666666;color:#000000 border-right: 1px solid #666666" border="0" contenteditable="false" cellpadding="0" cellspacing="0" >';

        $roomList.='<tr>';

        $roomList .='<td style="border-bottom: 1px solid #666666;border-top: 1px solid #666666;border-left: 1px solid #666666; width:150px; height:150px; font-family: Arial; font-size: 8pt; border-right: 1px solid #666666;text-align: center; color:#000000" ><b>Lokaleart</b></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 20px; top: 70px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';

        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Lokalekode</b></div></td>';

        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Areal</b></div></td>';

        $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px; font-family: Arial; font-size: 8pt; text-align:center; color:#000000"><b>Bemærkning</b></td>';

        $roomList.='</tr>';
        $roomListTest = 0;
        $term_loop=1;
        $total_no_of_rows = 0;

        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {
            $total_no_of_rows++;
            $roomList .= '<tr>';
            $roomList .= '<td style="border-bottom: 1px solid #666666;width:180px; font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; color:#000000">' . $lokalerTotal[$i]["lokalebetegnelse"] . '</td>';
            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>1</b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>1</b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>0</b></td>';
            } else {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b>' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</b></td>';
            }

            /*$roomList .= '<td style="border-bottom: 1px solid #666666;width:69px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000">' . $lokalerTotal[$i]["kvm"] . '</td>';*/

            $roomList .= '<td style="border-bottom: 1px solid #666666;width:69px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</td>';

            $roomList .= '<td style="border-bottom: 1px solid #666666;width:60px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000">' . $lokalerTotal[$i]["kvm"] . '</td>';

            $roomList .= '<td style="border-bottom: 1px solid #666666;width:120px; font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; color:#000000">' . $lokalerTotal[$i]["bemaerkning"] . '</td>';
            $roomList .= '</tr>';
            $roomListTest++;
        //echo count($lokalerTotal) - 1 != $roomListTest;
        // if (($roomListTest % 15==0) && (count($lokalerTotal) - 1 != $roomListTest)) {
          if (isset($lokalerTotal[$i]["sideskift_val"]) && $lokalerTotal[$i]["sideskift_val"] == 1)
          {
              $roomList .= '</table>';
              $term_loop++;
              $roomListTest=0;
              if( $total_no_of_rows != count($lokalerTotal) - 1 )
              {
                $roomList .= '<div class="pagebreak"><!-- pagebreak --></div>';

                $roomList .= '<table style="border-top: 1px solid #666666; width:714px !important; border-left: 1px solid #666666;color:#000000 border-right: 1px solid #666666" border="0" contenteditable="false" cellpadding="0" cellspacing="0" >';

                $roomList.='<tr>';

                $roomList .='<td style="border-bottom: 1px solid #666666;border-top: 1px solid #666666;border-left: 1px solid #666666; width:150px; height:150px; font-family: Arial; font-size: 8pt; border-right: 1px solid #666666;text-align: center; color:#000000" ><b>Lokaleart</b></td>';

                $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 20px; top: 70px; "  ><b>Standard rengøring<br> per uge </b></div></td>';

                $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b>Grundig gulv <br>rengøring per uge </b></div></td>';

                $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b>Grundig inventar<br>rengøring per uge</b></div></td>';

                $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Lokalekode</b></div></td>';

                $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 30px;"  ><b>Areal</b></div></td>';

                $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px; font-family: Arial; font-size: 8pt; text-align:center; color:#000000"><b>Bemærkning</b></td>';

                $roomList.='</tr>';
              }

            }
        }


        $total_rows=$term_loop*15;
        $rows_print=count($lokalerTotal)-1;
        $empty_rows=$total_rows-$rows_print;

        $roomList .= '</table>';
            }

            $total_price    =   ($data->priceNormal);


        $index_sidebar='<td style="width:190px; border-right:1px solid #99cc33; vertical-align"  >';
        $index_sidebar.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; ">';
        $index_sidebar.='<tr>';
        $index_sidebar.='<td style="vertical-align: top; height: 118px; ">&nbsp</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr>';
        $index_sidebar.='<td>';
        $index_sidebar.='<span style="font-family: calibri; font-size:26pt; color:#7F7F7F;"><span class="index_page" >0<span>|Indhold</span>';
        $index_sidebar.='</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr style="margin-top:28px">';
        $index_sidebar.='<td>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; font-size:10pt; color:#7F7F7F;line-height:10pt">VELKOMMEN TIL GENNEM-</span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; font-size:10pt; color:#7F7F7F; line-height:10pt">ARBEJDET OG UDFØRLIGT</span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt;  font-size:10pt; color:#7F7F7F">BESKREVET TILBUD PÅ EN </span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt; font-size:10pt; color:#7F7F7F">PROFESSIONEL FACILITY </span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt; font-size:10pt; color:#7F7F7F; padding-bottom:10px">SERVICE LØSNING FRA <b>SMP.</b></span>';
        $index_sidebar.='<br><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt; font-size:10pt; color:#7F7F7F">VI TILLADER OS AT HÅBE PÅ </span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt; font-size:10pt; color:#7F7F7F">ET GODT OG VARIGT SAMAR-</span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt;  font-size:10pt; color:#7F7F7F">BEJDE OG SER VORT TILBUD</span><br>';
        $index_sidebar.='<span style="padding-left:0; font-family: calibri; line-height:10pt; font-size:10pt; color:#7F7F7F">SOM ET OPLÆG HERTIL.</span><br><br><br><br><br>';
        $index_sidebar.='</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr>';
        $index_sidebar.='<td style="vertical-align: top; height: 98px; ">&nbsp</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr >';
        $index_sidebar.='<td>';
        $index_sidebar.='<span style="padding-left:0;font-family: calibri; font-size:10pt; line-height:16px; color:#7F7F7F">&copy; SMP FACILITY SERVICE</span><br><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">SMP FACILITY SERVICE</b><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">ODENSEVEJ 95</b><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">5290 MARSLEV</b><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">TELEFON +45 65904077</b><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">MAIL INFO@SMPSERVICE.DK</b><br>';
        $index_sidebar.='<b style="padding-left:0;font-family: calibri; font-size:10pt; line-height:10pt; color:#7F7F7F">WWW.SMPSERVICE.DK</b><br>';
        $index_sidebar.='</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr>';
        $index_sidebar.='<td style="vertical-align: top; height: 76px; ">&nbsp</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='<tr>';
        $index_sidebar.='<td style="vertical-align:bottom;">';
        if(isset($bg_right))
        {
            $index_sidebar.='<img src="'.$bg_right.'" style="width:175px;">';
        }
        $index_sidebar.='</td>';
        $index_sidebar.='</tr>';
        $index_sidebar.='</table>';
        $index_sidebar.='</td>';


        $stack=array('Forside','Index','Introduktionsbrev','Profilbrochure','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');

        $contentArr=array('Vinduespolering','Gulv','Hovedrengøring');
        if(isset($sider))
        {
            if(!isset($adding_menu))
            {
                $adding_menu = '';
            }
            if(!isset($adding_menus))
            {
                $adding_menus = '';
            }
            foreach ($sider as $key => $value) {
              if(!in_array($value['navn'], $stack)){
                if(in_array($value['navn'], $contentArr)){
                  $adding_menu .='<br><span style="font-family: calibri; font-size:11pt; line-height:20px;  ">•&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span>';
                  $adding_menus .='<br><span style="font-family:verdana; font-size:10pt; line-height:25px; ">•&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span>';
                  array_push($stack,$value['navn']);
               }

              }
            }
        }

        unset($stack[0]);
        unset($stack[1]);

        $indexList='';
        $indexList.='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
        $indexList.='<tr>'.$index_sidebar;
        $indexList.='<td width="490" style="vertical-align:top" id = "main-body-table">';
        $indexList.='<table cellpadding="0" cellspacing="0" border="0" width="490px" style="padding-left:33px" >';
        $indexList.='<tr><td width="310px">&nbsp;</td><td width="60px">&nbsp;</td></tr>';
        $indexList.='<tr><td style="vertical-align: top; height: 160px; ">&nbsp</td></tr>';
          $indexListTest=0;
          foreach ($stack as $key => $value) {
            $indexList.='<tr>';
            $indixing = $key-1;

              if($value=='Introduktionsbrev'){
                  $value='Intro';
              }

            $indexList.='<td style="padding:0px;  border-top: 1px solid #99cc33; border-right: 1px solid #99cc33; font-size: 25px;font-family:verdana; color:#060606">'.$value.'</td ><td style="border-top: 1px solid #99cc33; text-align:right; align:right;"><span style="font-size:31pt;font-family:verdana; color:#060606;  text_align:right; float:right; line-height:33pt">'.$indixing.'</span></td>';
              $indexList.='</tr>';
          }

        $indexList.='<tr>';
        $indexList.='<td style="padding:0px;  border-top: 1px solid #99cc33;">&nbsp;</td ><td style="border-top: 1px solid #99cc33;">&nbsp;</td>';
        $indexList.='</tr>';
        $indexList.='</td>';
        $indexList.='</tr>';
        $indexList.='</table>';

        if((strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== FALSE) || (strpos($_SERVER['HTTP_USER_AGENT'], 'Trident') !== FALSE)){
          //echo 'Internet explorer';
          $main_width='500px';
          $row_width='420px';
          $inde_width='70px';
        } else{
          $main_width='680px';
          $row_width='560px';
          $inde_width='80px';
        }
        if(!isset($indexLists))
        {
            $indexLists = '';
        }
        $indexLists.='<table width="'.$main_width.'" cellpadding="0" cellspacing="0" border="0" >';
        $indexLists .='<tr><td width="'.$row_width.'">&nbsp;</td><td width="'.$inde_width.'">&nbsp;</td></tr>';
        $indexLists.='<tr><td style="vertical-align: top; height: 120px; ">&nbsp</td></tr>';
        $indexListTests=0;
        $i=1;
        foreach ($stack as $key => $value) {

          if($value=='Resumé'){
            $value='Servicebeskrivelse';
          }

          if($value=='Service'){
            $value='Rengøringsinstruktion';
          }

          if($value=='Service Aftale'){
            $value='Serviceaftale';
          }

            $indexLists .='<tr>';
            $indexLists .='<td style="width:400px;padding:0px; border-top: 1px solid #FF0000; border-right: 1px solid #FF0000; font-size: 25px;font-family:verdana; color:#060606">'.$value.'</td ><td style="border-top: 1px solid #FF0000; width:'.$inde_width.'"><span style="font-size:30pt;font-family:verdana; color:#7F7F7F;  line-height:34pt; padding-left:35px; text-align:right; float:right;">'.$i++.'</span></td>';
           $indexLists .='</tr>';

          $indexListTests++;
              if($indexListTests % 13 == 0 && count($stack) != $indexListTests ){
                $indexLists .= '</table>';
                $indexLists .= '<div class="pagebreak"><!-- pagebreak --></div>';
                $indexLists .='<table cellpadding="0" cellspacing="0" border="0"  style="padding-left:0px" >';
                $indexLists .='<tr><td width="580px">&nbsp;</td><td width="100px">&nbsp;</td></tr>';
                $indexLists .='<tr><td style="vertical-align: top; height: 120px; ">&nbsp</td></tr>';
          $indexListTests=0;
          }
        }
        $indexLists.='<tr><td style="border-top: 1px solid #FF0000">&nbsp</td><td style="border-top: 1px solid #FF0000">&nbsp</td></tr>';
        $indexLists.='</table>';
        //echo $indexLists; exit;
        $allDoc = array('contentAftale','contentRengoring','contentService','contentHoved','contentVindue','contentGulv','contentTilbud','contentIntro','contentForside');

        // echo   secure_url('/pdf_images/bg_right.png');
        // die();
    @endphp
    <div class="side">
        <div class="sidebar-wrapper">
            @include('layouts.oldtemplate.sidebar')
        </div>

        <div class="sub-sidebar-wrapper">
            <ul>
                <li class='current'><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
                <li><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li>
                <li class='current' style="margin-left: 20px"><a  class='current' style="padding: 5px" href="{{ secure_url('/tilbud/tekst/?kunde='.(isset($kunde->id)?$kunde->id:NULL)) }}"> Tilbudsdokument</a></li>
            </ul>
        </div>
    </div>
    <div class="main-content">
        <h2>Tilbudsdokument</h2>
        @include('layouts.oldtemplate.alert')
        <div id="msg"></div>

        @if(count($sider) > 0)
            <div class="btn btn-warning testpreview classPreview">
                Se udskrifteksempel
            </div>
            <div class="row ">
                <div class="col-md-12  ">
                    <div class="widget"  style="width: 872px !important">
                        <form method="post"  class="widget-content" action="{{ secure_url('/tilbud/tekst/'.$id) }}" id="priForm">
                            @csrf
                            <div class="form-group">
                                <input type="hidden" id="custom_template" value="{{$custom_template}}">
                                <input type="hidden" name="tempe_type" id="clnt_template" value="{{$clnt_template}}">
                                <br><br>
                                <div id="skabelon">
                                    @foreach($sider as $s)
                                        @php
                                            $fixedName = $s['navn'];
                                            if($fixedName == "Introduktionsbrev (dette bilag)")
                                            {
                                                $fixedName = "Introduktionsbrev";
                                            }
                                            elseif($fixedName == "Udkast til Serviceaftale")
                                            {
                                                $fixedName = "Serviceaftale";
                                            }
                                        @endphp

                                        @if($first == 0)
                                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-info" data-toggle="{{ $s['id'] }}">{{ $fixedName }}</button></div>
                                        @else
                                            <div style="display:inline-block; width: 31%; margin-left: 1%; margin-bottom:1%"><button style="width:100%" type="button" class="tapBtn  btn btn-danger" data-toggle="{{ $s['id'] }}">{{ $fixedName }}</button></div>
                                        @endif
                                        @php
                                            $first++;
                                            $content_list=array('forside','vindue','gulv','hoved');
                                            if($s["id"] !== 'forside')
                                            {
                                                $docList .= '<li style="padding-bottom: 5px"><span style="font-family: arial, helvetica, sans-serif; font-size: small;" >'.$s["navn"].'</span></li>';
                                            }
                                        @endphp
                                    @endforeach
                                    @php
                                        $docList .= '</ul></span>';

                                    @endphp
                                    <div class="tab-content">
                                        <div id="header">
                                        <textarea name="contentHeader" style="width:100%;height: 200px" class="contentHeader">
                                            {{ $breakdown->contentHeader }}
                                        </textarea>
                                        </div>
                                    </div>
                                    @php
                                        $first = 0;
                                    @endphp
                                    <div class="tab-content">
                                        @foreach($sider as $s)
                                            @php
                                                $callid = '';
                                                $callid = $s['callid'];
                                            @endphp
                                            <div class="tab-pane {{ ($first == 0) ? 'active' : '' }}" id="{{ $s["id"] }}">
                                                @php
                                                    $first++;
                                                @endphp
                                                @if($s["type"] == "s")
                                                    <div  id="Start_{{ $s["callid"] }}">
                                                        {{ $breakdown->$callid }}
                                                    </div>
                                                @else
                                                    <iframe src="https://docs.google.com/gview?url={{ secure_url('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"].'&embedded=true') }}" style="width:100%; height:700px;" frameborder="0"></iframe>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="tab-content">
                                        <div  id="footer_custom_desing">
                                        <textarea name="contentCFooter" style="width:793px;height: 290px; padding:0px; margin:0px" class="contentCFooter">
                                            {{ isset($breakdown->contentCFooter)?$breakdown->contentCFooter:'' }}
                                        </textarea>
                                        </div>
                                    </div>

                                    <div class="tab-content">
                                        <div  id="footer">
                                        <textarea name="contentFooter" style="width:100%;height: 140px" class="contentFooter">
                                            {{ isset($breakdown->contentFooter)?$breakdown->contentFooter:'' }}
                                         </textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            @php
                                $info=json_decode($fetchCompany->setting_payment);
                                $trail=0;

                                if($info->prove > ""){
                                $trail=1;
                                }
                            @endphp
                            <input type="hidden" id="is_trial" value='{{ $trail }}'>
                            <input type="hidden" id="user_type" value='{{ $fetchCompany->member_ship }}'>
                            @foreach($allDoc as $a)
                                @if(in_array($a,$tjeckSider) == false)
                                    <input type="hidden" name="{{ $a }}" value='{{ $breakdown->$a }}'>
                                @endif
                            @endforeach
                            <input type="submit" id="submit" value="Gem tilbudsdokument" name="submit" class="col-md-12 btn btn-primary btn-lg" />
                        </form>
                    </div>
                </div>
            </div>
        @else
            Du har ikke valgt nogle dokumenter.<br>
            <a href="{{ secure_url('/tilbud/ret/'.$tilbud->id) }}">Gå tilbage til beregningen</a>
        @endif



    </div>
    <META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
    <META HTTP-EQUIV="EXPIRES" CONTENT="Mon, 22 Jul 2002 11:12:01 GMT">

    <style>


        .rotate .container {
            position: relative;
            overflow: visible;
        }
        .rotate .content:after {
            width: 150px; height: 150px;
            overflow: visible;
            content: "Overall Satisfaction";
            transform: rotate(-90deg);
            transform-origin: center center;
            position: absolute; left: -150px; top: -200px;
        }
        #skabelon
        {
            min-width: 695px !important;
        }


        .tab-content
        {
            background: #FFFFFF;

            width:809px;
            color: #000000 !important;
        }
        .tab-pane
        {
            margin-left:5px;
            width: 797px;
            background: #FFFFFF;
        }

        #forside
        {


            overflow: hidden
        }
        #header
        {


            background: #FFFFFF;
        }
        #footer
        {

            background: #FFFFFF;
        }
        .comment
        {
            margin: 15px; font-size: 13px; border-radius: 4px; background-color: #B8B8B8; border: 1px solid #8C8C8C; padding: 8px; color: #000000
        }
        .autotext
        {
            font-size: 11px; background-color: #B8B8B8; padding: 2px; color: #000000
        }
        .pagebreak
        {
            color: #FFFFFF !important;
            height: 70px;
        }
        span.defaultSkin table.mceLayout tbody tr.mceLast td.mceStatusbar {
            display: none !important;
        }
        .classPreview
        {
            position: fixed;
            left: 985px;
            top: 50%;
            z-index: 1;
            width: 350px;
            font-weight: bold;
            color: #000000;
            -webkit-transform: rotate(-90deg);


            -moz-transform: rotate(-90deg);

            -ms-transform: rotate(-90deg);

            -o-transform: rotate(-90deg);

            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);

        }
    </style>
    <script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>
    <script type="text/javascript" src=" {{ asset('/_assets/js/tiny_mce/tiny_mce.js')}}"></script>
    <!--<script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script> -->
    <script>
        function dtextchng(abc)
        {
            alert('Text content changed!');
            alert(abc);
        }

        $("#footer_custom_desing").hide();

        function disableCopy(editor)
        {
            $(editor.contentDocument.body).on('cut copy paste', function(event){
                event.preventDefault();
            });
        }
        $(document).ready(function(){
            tinyMCE.init({
                init_instance_callback : "disableCopy",
                theme : "advanced",
                mode : "textareas",
                editor_selector : "contentCFooter",
                theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,,fontselect,|,fontsizeselect,|,charmap",
                theme_advanced_buttons2 : "",
                theme_advanced_buttons3 : "",
                theme_advanced_toolbar_align : "left",
                theme_advanced_toolbar_location : "top",
                plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                theme_advanced_statusbar_location : "none",
                // Theme options
                theme_advanced_toolbar_location : "top",
                theme_advanced_toolbar_align : "left",
                theme_advanced_statusbar_location : "bottom",
                theme_advanced_resizing : true,
                theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                statusbar: false,
                content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                noneditable_regexp: /\[\[[^\]]+\]\]/g
            });
            if($('#user_type').val()=='pro' &&  $('#is_trial').val()=='1')
            {
                tinyMCE.init({
                    init_instance_callback : "disableCopy",
                    theme : "advanced",
                    mode : "textareas",
                    readonly : true,
                    editor_selector : "contentHeader",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,,fontselect,|,fontsizeselect,|,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });

                tinyMCE.init({
                    init_instance_callback : "disableCopy",
                    theme : "advanced",
                    mode : "textareas",
                    readonly : true,
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    editor_selector : "contentFooter",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,,fontselect,|,fontsizeselect,|,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });

                $('.tapBtn').click(function (e) {
                    e.preventDefault();
                    $(this).removeClass('btn-danger');
                    $(this).addClass('btn-info');
                    $('.testpreview').show();
                    $('.tab-pane').removeClass('active');
                    $('#' + $(this).attr('data-toggle')).addClass('active');

                    if ($(this).attr('data-toggle') == "intro" ||
                        $(this).attr('data-toggle') == "tilbud" ||
                        $(this).attr('data-toggle') == "service" ||
                        $(this).attr('data-toggle') == "rengoring" ||
                        $(this).attr('data-toggle') == "aftale" ||
                        $(this).attr('data-toggle') == "hoved" ||
                        $(this).attr('data-toggle') == "gulv" ||
                        $(this).attr('data-toggle') == "vindue")
                    {
                        $("#footer").show();
                        $("#header").show();
                    }
                    else
                    {
                        $("#footer").hide();
                        $("#header").hide();
                        if (parseInt($(this).attr('data-toggle')) >= 1)
                        {
                            $('.testpreview').hide();
                        }
                    }
                });

                $('.testpreview').click(function (e) {
                    var header = null;
                    var footer = null;
                    var body = null;
                    if ($("#header").is(":visible"))
                    {
                        header = tinyMCE.get("contentHeader").getContent();
                    }
                    else
                    {
                        header = null;
                    }
                    if ($("#footer").is(":visible"))
                    {
                        footer = tinyMCE.get("contentFooter").getContent();
                    }
                    else
                    {
                        footer = null;
                    }

                    if ($("#footer_custom_desing").is(":visible"))
                    {
                        CFooter = tinyMCE.get("contentCFooter").getContent();
                    }
                    else
                    {
                        CFooter = null;
                    }

                    tempe_type =document.getElementById('clnt_template').value;

                    $("textarea").each(function() {
                        if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
                        {
                            console.log($(this).attr('id'));
                            body = tinyMCE.get($(this).attr('id')).getContent();
                        }
                    });

                    $.post("{{ secure_url('/pdf-gen/dompdf/Preview.php') }}", {body: body, header:header, footer:footer, CFooter:CFooter, tempe_type:tempe_type }, function (data) {
                        var win = window.open('about:blank');
                        with (win.document)
                        {
                            open();
                            write(data);
                            close();
                        }
                    });
                });

                        @if ($sider[0]["id"] == "forside")
                var new_temp =document.getElementById('custom_template').value;
                if(new_temp=='1')
                {
                    $("#footer_custom_desing").show();
                }

                $("#footer").hide();
                $("#header").hide();
                @endif

                if ($(".comment").length >= 1)
                {
                    $(".comment").each(function() {
                        $(this).removeClass("comment").removeClass('mceNonEditable');
                    });


                    $(".autotext").each(function() {
                        $(this).removeClass("autotext").removeClass('mceNonEditable');
                    });
                }
                var new_temp =document.getElementById('custom_template').value;
                if(new_temp=='1')
                {
                    if ($("#upload_logoForside").attr('width') == null)
                    {
                        $("#upload_logoForside").attr('width', '630px');
                        $("#upload_logoForside").attr('height', '229px');
                    }
                }
                else
                {
                    if ($("#upload_logoForside").attr('width') == null)
                    {
                        $("#upload_logoForside").attr('width', '{{ (isset($Forsidewidth))?$Forsidewidth:0 }}');
                        $("#upload_logoForside").attr('height', '{{ (isset($Forsideheight))?$Forsideheight:0 }}');
                    }

                }

                $(".kundeinfoT").html('{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}<br>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}'); //3 linje med kunde info

                $("#replaceKundeBases").replaceWith('<span id="replaceKundeBases" style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //3 linje med kunde info
                $("#kundeinfoForside").html('<span style="font-size: large; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#vird").html('<span style="font-size: 48px; font-family: calibri; text-align:center;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $(".vir").html('<span>{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#repleaceKundeNavnBottom").html('<span style="font-size: 14px; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#99cc33;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
                $(".replaceKundeNavn").replaceWith('<span style="font-family: calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');

                $("#replaceKundeNavn").replaceWith('<span style="font-size: small; font-family: arial, helvetica, sans-serif;" id="replaceKundeNavn">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#replaceKundeAdresse").replaceWith('<span style="font-size: small; font-family: arial, helvetica, sans-serif;" id="replaceKundeAdresse">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //Virksomhedens adresse
                $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: large;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
                $(".datoT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: small;" >{{ $dato }}</span>'); //Dato
                $("#replaceStartTidspunkt").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;" id="replaceStartTidspunkt">{{ $dato }}</span>'); //dato
                $("#replaceDato").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replaceDato">{{ $dato }}</span>'); //dato

                @php
                    $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
                    if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                    {
                        $basisydelse = '(';
                        $basisydelse = $basisydelse . 'Basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                           $basisydelse = $basisydelse . ' + Basisydelse 2'; 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' + Basisydelse 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse.')';
                    }
                    else
                    {
                        $basisydelse = '';   
                    }
                @endphp
                $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
                $('#basisydelse').html('{{$basisydelse}}');
                $(".totalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}');
                $("#skriver").html('DKK {{ strtoupper(convert_number_to_words($data->priceNormal)) }}');
                // $("#globalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}'); //Total pris
                $(".globalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}'); //Total pris
                $("#replacePris").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replacePris">DKK {{ number_format($data->priceNormal,2,",",".") }}</span>'); //Total pris
                $("#replacePrisTekst").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replacePrisTekst">{{ strtoupper(convert_number_to_words($data->priceNormal)) }}</span>'); //Pris som tekst
                $("#replaceKontaktPersonBases").replaceWith('<span id="replaceKontaktPersonBases" style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ (isset($user_metadata->first_name)?$user_metadata->first_name:'').' '.(isset($user_metadata->last_name)?$user_metadata->last_name:'') }}</span>'); //Brugerens info
                @php
                    $kvm = 0;
                    $antal = -1;
                    if(isset($data->kvm))
                    {
                        foreach ($data->kvm as $k) {
                            $kvm = $kvm + (int) $k;
                            $antal++;
                        }
                    }
                    $firstDig = 0;
                    $workingDays = 0;
                    if ((int) $data->ren_hverdag == 1) {
                        $firstDig = 1;
                        $workingDays = 52;
                    } elseif ((int) $data->ren_hverdag == 6) {
                        $firstDig = 2;
                        $workingDays = 104;
                    } elseif ((int) $data->ren_hverdag == 15) {
                        $firstDig = 3;
                        $workingDays = 152;
                    } elseif ((int) $data->ren_hverdag == 29) {
                        $firstDig = 4;
                        $workingDays = 207;
                    } elseif ((int) $data->ren_hverdag == 49) {
                        $firstDig = 5;
                        $workingDays = 252;
                    } elseif ((int) $data->ren_hverdag == 76) {
                        $firstDig = 6;
                        $workingDays = 303;
                    } elseif ((int) $data->ren_hverdag == 111) {
                        $firstDig = 7;
                        $workingDays = 354;
                    } elseif ($data->ren_hverdag == "I") {
                        $firstDig = 5;
                        $workingDays = 200;
                    }
                @endphp

                $("#replaceKvm").html(' {{ number_format($kvm,0,",",".") }}'); //KVM
                $("#replaceWorkPlaces").html(' {{ $antal }}'); //Rum
                $(".cleanPrWeek").text(' {{ $firstDig }}'); //FÃ¸rste ciffer LAV til class
                $("#cleanPrWeek").attr("src", "{{ secure_url('/_assets/img/skabelon/'.$firstDig.'.jpg') }}");
                $("#replaceLokaleLists").replaceWith('<div id="replaceLokaleLists">{{ isset($roomList)?$roomList:'' }}</div>').addClass('mceNonEditable');
                $("#replaceLokaleList").replaceWith('<div id="replaceLokaleList">{{ isset($roomList)?$roomList:'' }}</div>').addClass('mceNonEditable');
                $("#dig_formate").replaceWith('<span id="dig_formate">{{ num_to_word($firstDig) }}</span>').addClass('mceNonEditable');//1844
                $("#adding_menu_c").html('{{ isset($adding_menu)?$adding_menu:'' }}');
                $("#adding_menu_v").html('{{ isset($adding_menus)?$adding_menus:'' }}');
                $("#teble_index").replaceWith('<div id="teble_index">{{ isset($indexList)?$indexList:'' }}</div>').addClass('mceNonEditable');
                $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ isset($indexLists)?$indexLists:'' }}</div>').addClass('mceNonEditable');
                $("#replaceClientList").replaceWith('<div id="replaceClientList">{{ isset($clientList)?$clientList:'' }}</div>').addClass('mceNonEditable');

                $("#replaceServiceList").html('<span style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ $docList }}</span>');
                $(".nextYear").text('{{ $nextYear }}');
                $(".currentYear").text('{{ $thisYear }}');
                $("#workingdays").text(' {{ $workingDays }}');
                $("#datoD").html(' {{ $new_dated }}');

                //Vindue polering
                $("#globalPriceVindueIndvendig").text('DKK {{ number_format($data->priceVindueIndvendige,2,",",".") }}');
                $("#globalPriceVindueUdvendig").text('DKK {{ number_format($data->priceVindueUdvendige,2,",",".") }}');
                $("#globalPriceVindueIntern").text('DKK {{ number_format($data->priceVindueInterne,2,",",".") }}');
                $("#globalPriceVindueAfrensning").text('DKK {{ number_format($data->priceVindueAfrensning,2,",",".") }}');
                $("#globalPriceVindueAndre").text('DKK {{ number_format($data->priceVindueAndet,2,",",".") }}');
                $(".globalPriceGulv").text('DKK {{ number_format($data->priceGulv,2,",",".") }}');
                // console.log('{{ $data->extraHoved }}');
                // number_format($data->extraHoved,2,",",".")
                $("#globalPriceHoved").text('DKK {{ ($data->extraHoved > 0)?number_format($data->extraHoved,2,",","."):'' }}');
                $("ul").css('margin', '0px');
                var LocalContent = '';
                @foreach($sider as $s)
                        @if ($s["type"] == "s")
                    LocalContent = $('#Start_{{ $s["callid"] }}').html();
                @php
                    if ($s["callid"] == "contentForside")
                    {
                        $localHeight = 850;
                    }
                    else
                    {
                        $localHeight = 510;
                    }
                @endphp
                $('#Start_{{ $s["callid"] }}').replaceWith('<textarea name="{{ $s["callid"] }}" style="width:100%;height: {{ $localHeight }}px" class="{{ $s["callid"] }}">');
                $('.{{ $s["callid"] }}').html(LocalContent);
                tinyMCE.init({
                    init_instance_callback : "disableCopy",
                    theme : "advanced",
                    readonly : true,
                    mode : "textareas",
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    editor_selector : "{{ $s['callid'] }}",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,|,bullist,numlist,|,fontselect,|,fontsizeselect,|,pagebreak,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });
                @endif
                        @endforeach

                if ($(window).width() <= 1024)
                {
                    $('.all-wrapper').toggleClass('hide-sub-menu');
                }
            }
            else
            {
                tinyMCE.init({
                    // init_instance_callback : "disableCopy",
                    theme : "advanced",
                    mode : "textareas",
                    editor_selector : "contentHeader",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,,fontselect,|,fontsizeselect,|,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });

                tinyMCE.init({
                    // init_instance_callback : "disableCopy",
                    theme : "advanced",
                    mode : "textareas",
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    editor_selector : "contentFooter",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,,fontselect,|,fontsizeselect,|,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });

                $('.tapBtn').click(function (e) {
                    e.preventDefault();
                    $(this).removeClass('btn-danger');
                    $(this).addClass('btn-info');
                    $('.testpreview').show();
                    $('.tab-pane').removeClass('active');
                    $('#' + $(this).attr('data-toggle')).addClass('active');
                    if ($(this).attr('data-toggle') == "intro" ||
                        $(this).attr('data-toggle') == "tilbud" ||
                        $(this).attr('data-toggle') == "service" ||
                        $(this).attr('data-toggle') == "rengoring" ||
                        $(this).attr('data-toggle') == "aftale" ||
                        $(this).attr('data-toggle') == "hoved" ||
                        $(this).attr('data-toggle') == "gulv" ||
                        $(this).attr('data-toggle') == "vindue")
                    {

                        $("#footer").show();
                        $("#header").show();
                    }
                    else
                    {
                        $("#footer").hide();
                        $("#header").hide();
                        if (parseInt($(this).attr('data-toggle')) >= 1)
                        {
                            $('.testpreview').hide();
                        }
                    }
                    //console.log(parseInt($(this).attr('data-toggle')));
                });

                $('.testpreview').click(function (e) {

                    var header = null;
                    var footer = null;
                    var body = null;
                    if ($("#header").is(":visible"))
                    {
                        header = tinyMCE.get("contentHeader").getContent();
                    }
                    else
                    {
                        header = null;
                    }

                    if ($("#footer").is(":visible"))
                    {
                        footer = tinyMCE.get("contentFooter").getContent();
                    }
                    else
                    {
                        footer = null;
                    }

                    if ($("#footer_custom_desing").is(":visible"))
                    {
                        CFooter = tinyMCE.get("contentCFooter").getContent();
                    }
                    else
                    {
                        CFooter = null;
                    }

                    tempe_type =document.getElementById('clnt_template').value;
                    //2000

                    $("textarea").each(function()
                    {
                        if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
                        {
                            console.log($(this).attr('id'));
                            body = tinyMCE.get($(this).attr('id')).getContent();

                        }

                    });

                    $.post("{{ secure_url('/pdf-gen/dompdf/Preview.php') }}", {body: body, header:header, footer:footer, CFooter:CFooter,tempe_type:tempe_type }, function (data) {
                        var win = window.open('about:blank');
                        with (win.document)
                        {
                            open();
                            write(data);
                            close();
                        }
                    });

                });

                        @if ($sider[0]["id"] == "forside")
                var new_temp =document.getElementById('custom_template').value;
                if(new_temp=='1')
                {
                    $("#footer_custom_desing").show();
                }


                $("#footer").hide();
                $("#header").hide();
                @endif

                if ($(".comment").length >= 1)
                {
                    $(".comment").each(function() {
                        $(this).removeClass("comment").removeClass('mceNonEditable');
                    });

                    $(".autotext").each(function() {
                        $(this).removeClass("autotext").removeClass('mceNonEditable');
                    });
                }

                var new_temp =document.getElementById('custom_template').value;
                if(new_temp=='1')
                {
                    if ($("#upload_logoForside").attr('width') == null)
                    {
                        $("#upload_logoForside").attr('width', '630px');
                        $("#upload_logoForside").attr('height', '229px');
                    }
                }
                else
                {
                    if ($("#upload_logoForside").attr('width') == null)
                    {
                        $("#upload_logoForside").attr('width', '630px');
                        $("#upload_logoForside").attr('height', '229px');
                    }
                }


                $(".kundeinfoT").html('{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}<br>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}'); //3 linje med kunde info
                $("#replaceKundeBases").replaceWith('<span id="replaceKundeBases" style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //3 linje med kunde info
                $("#kundeinfoForside").html('<span style="font-size: large; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#vird").html('<span style="font-size: 48px; font-family: calibri; text-align:center;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $(".vir").html('<span>{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');

                $("#repleaceKundeNavnBottom").html('<span style="font-size: 14px; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn

                $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#99cc33;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
                $(".replaceKundeNavn").replaceWith('<span style="font-family: calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
                $("#replaceKundeNavn").replaceWith('<span style="font-size: small; font-family: arial, helvetica, sans-serif;" id="replaceKundeNavn">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
                $("#replaceKundeAdresse").replaceWith('<span style="font-size: small; font-family: arial, helvetica, sans-serif;" id="replaceKundeAdresse">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //Virksomhedens adresse
                $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: large;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
                $(".datoT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: small;" >{{ isset($dato)?$dato:'' }}</span>'); //Dato
                $("#replaceStartTidspunkt").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;" id="replaceStartTidspunkt">{{ isset($dato)?$dato:'' }}</span>'); //dato
                $("#replaceDato").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replaceDato">{{ isset($dato)?$dato:'' }}</span>'); //dato

                    @php
                    $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
                    if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                    {
                        $basisydelse = '(';
                        $basisydelse = $basisydelse . 'Basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                           $basisydelse = $basisydelse . ' + Basisydelse 2'; 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' + Basisydelse 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse.')';
                    }
                    else
                    {
                        $basisydelse = '';   
                    }
                @endphp
                $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
                $('#basisydelse').html('{{$basisydelse}}');
                $(".totalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}');
                $("#skriver").html('DKK {{ strtoupper(convert_number_to_words($data->priceNormal)) }}');


                $("#globalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}'); //Total pris
                $(".globalPrice").html('DKK {{ number_format($data->priceNormal,2,",",".") }}'); //Total pris
                $("#replacePris").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replacePris">DKK {{ number_format($data->priceNormal,2,",",".") }}</span>'); //Total pris
                $("#replacePrisTekst").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: small;"  id="replacePrisTekst">{{ strtoupper(convert_number_to_words($data->priceNormal)) }}</span>'); //Pris som tekst



                $("#replaceKontaktPersonBases").replaceWith('<span id="replaceKontaktPersonBases" style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ (isset($user_metadata->first_name)?$user_metadata->first_name:'').' '.(isset($user_metadata->last_name)?$user_metadata->last_name:'') }}</span>'); //Brugerens info
                @php
                    $kvm = 0;
                    $antal = -1;
                    if(isset($data->kvm))
                    {
                        foreach ($data->kvm as $k) {
                            $kvm = $kvm + (int) $k;
                            $antal++;
                        }
                    }
                    $firstDig = 0;
                    $workingDays = 0;
                    if ((int) $data->ren_hverdag == 1) {
                        $firstDig = 1;
                        $workingDays = 52;
                    } elseif ((int) $data->ren_hverdag == 6) {
                        $firstDig = 2;
                        $workingDays = 104;
                    } elseif ((int) $data->ren_hverdag == 15) {
                        $firstDig = 3;
                        $workingDays = 152;
                    } elseif ((int) $data->ren_hverdag == 29) {
                        $firstDig = 4;
                        $workingDays = 207;
                    } elseif ((int) $data->ren_hverdag == 49) {
                        $firstDig = 5;
                        $workingDays = 252;
                    } elseif ((int) $data->ren_hverdag == 76) {
                        $firstDig = 6;
                        $workingDays = 303;
                    } elseif ((int) $data->ren_hverdag == 111) {
                        $firstDig = 7;
                        $workingDays = 354;
                    } elseif ($data->ren_hverdag == "I") {
                        $firstDig = 5;
                        $workingDays = 200;
                    }

                    $pav = 1;
                    $pavs=11;
                    if($firstDig==0)
                    {
                        $pav = 0;
                        $pavs=00;
                    }
                @endphp

                $("#package_1").html('<span> <u style="color:#0ca452">'+{{ $firstDig }}+'</u>'+{{ $pavs }}+' </span>');
                $("#package_2").html('<span> '+{{ $firstDig }}+'<u style="color:#0ca452">'+{{ $pav }}+'</u>'+{{ $pav }}+' </span>');
                $("#package_3").html('<span> '+{{ $firstDig }}{{ $pav }}+'<u style="color:#0ca452">'+{{ $pav }}+'</u> </span>');

                $("#packages_1").html('<span> <u style="color:red">'+{{ $firstDig }}+'</u>'+{{ $pavs }}+' </span>');
                $("#packages_2").html('<span> '+{{ $firstDig }}+'<u style="color:red">'+{{ $pav }}+'</u>'+{{ $pav }}+' </span>');
                $("#packages_3").html('<span> '+{{ $firstDig }}{{ $pav }}+'<u style="color:red">'+{{ $pav }}+'</u> </span>');
                $("#replaceKvm").html(' {{ number_format($kvm,0,",",".") }}'); //KVM
                $("#replaceWorkPlaces").html(' {{ $antal }}'); //Rum
                $(".cleanPrWeek").text(' {{ $firstDig }}'); //FÃ¸rste ciffer LAV til class
                $("#cleanPrWeek").attr("src", "{{ secure_url('/_assets/img/skabelon/'.$firstDig.'.jpg') }}"); ;
                $("#replaceLokaleList").replaceWith('<div id="replaceLokaleList">{{ isset($roomsList)?$roomsList:'' }}</div>').addClass('mceNonEditable'); //Liste med lokaler :)
                $("#replaceLokaleLists").replaceWith('<div id="replaceLokaleLists">{{ isset($roomsList)?$roomsList:'' }}</div>').addClass('mceNonEditable');
                $("#adding_menu_c").html('{{ isset($adding_menu)?$adding_menu:'' }}');
                $("#adding_menu_v").html('{{ isset($adding_menus)?$adding_menus:'' }}');
                $("#dig_formate").replaceWith('<span id="dig_formate">{{ num_to_word($firstDig) }}</span>').addClass('mceNonEditable');
                $("#teble_index").replaceWith('<div id="teble_index">{{ $indexList }}</div>').addClass('mceNonEditable');
                $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ $indexLists }}</div>').addClass('mceNonEditable');
                $("#replaceClientList").replaceWith('<div id="replaceClientList">{{ isset($clientList)?$clientList:'' }}</div>').addClass('mceNonEditable');
                $("#replaceServiceList").html('<span style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ $docList }}</span>');
                $(".nextYear").text('{{ $nextYear }}');
                $(".currentYear").text('{{ $thisYear }}');
                $("#workingdays").text(' {{ $workingDays }}');
                $("#datoD").html(' {{ $new_dated }}');
                //$("#datoD").text(' {{ $new_dated }}');
                //Vindue polering
                $("#globalPriceVindueIndvendig").text('DKK {{ number_format($data->priceVindueIndvendige,2,",",".") }}');
                $("#globalPriceVindueUdvendig").text('DKK {{ number_format($data->priceVindueUdvendige,2,",",".") }}');
                $("#globalPriceVindueIntern").text('DKK {{ number_format($data->priceVindueInterne,2,",",".") }}');
                $("#globalPriceVindueAfrensning").text('DKK {{ number_format($data->priceVindueAfrensning,2,",",".") }}');
                $("#globalPriceVindueAndre").text('DKK {{ number_format($data->priceVindueAndet,2,",",".") }}');
                $(".globalPriceGulv").text('DKK {{ number_format($data->priceGulv,2,",",".") }}');

                $("#globalPriceHoved").text('DKK {{ ($data->extraHoved > 0)?number_format($data->extraHoved,2,",","."):'' }}');
                // console.log('AAAAA === {{ $data->extraHoved }}');
                $("ul").css('margin', '0px');
                var LocalContent = '';
                @foreach($sider as $s)
                        @if ($s["type"] == "s")
                    LocalContent = $('#Start_{{ $s["callid"] }}').html();
                @php
                    if ($s["callid"] == "contentForside")
                    {
                        $localHeight = 850;
                    }
                    else
                    {
                        $localHeight = 510;
                    }
                @endphp

                $('#Start_{{ $s["callid"] }}').replaceWith('<textarea name="{{ $s["callid"] }}" style="width:100%;height: {{ $localHeight }}px" class="{{ $s["callid"] }}">');
                $('.{{ $s["callid"] }}').html(LocalContent);
                tinyMCE.init({
                    //init_instance_callback : "disableCopy",
                    theme : "advanced",
                    mode : "textareas",
                    theme_advanced_fonts : "Arial=arial,helvetica,sans-serif;Book Antiqua=book antiqua,palatino;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;Verdana=verdana,geneva",
                    editor_selector : "{{ $s["callid"] }}",
                    theme_advanced_buttons1 : "undo,redo,|,cut,copy,paste,pastetext,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,|,bullist,numlist,|,fontselect,|,fontsizeselect,|,pagebreak,charmap",
                    theme_advanced_buttons2 : "",
                    theme_advanced_buttons3 : "",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_toolbar_location : "top",
                    plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",
                    theme_advanced_statusbar_location : "none",
                    // Theme options
                    theme_advanced_toolbar_location : "top",
                    theme_advanced_toolbar_align : "left",
                    theme_advanced_statusbar_location : "bottom",
                    theme_advanced_resizing : true,
                    statusbar: false,
                    content_css : "{{ secure_url('/_assets/js/tiny_mce/content.css') }}",
                    noneditable_regexp: /\[\[[^\]]+\]\]/g
                });
                @endif
                        @endforeach
                if ($(window).width() <= 1024) {
                    $('.all-wrapper').toggleClass('hide-sub-menu');
                }
            }
        });

        $('.tapBtn').click(function (e) {
            e.preventDefault();
            if($(this).attr('data-toggle') == "forside")
            {

                $("#footer_custom_desing").hide();
                var new_temp =document.getElementById('custom_template').value;
                if(new_temp=='1'){
                    $("#footer_custom_desing").show();
                }

            }
            else
            {
                $("#footer_custom_desing").hide();
            }



            $(window.parent.tinyMCE.get('contentHeader').contentDocument).find('#zip').html('{{ isset($kunde->postnummer)?$kunde->postnummer:'' }}&nbsp{{ isset($kunde->by)?$kunde->by:'' }}');
            $(window.parent.tinyMCE.get('contentHeader').contentDocument).find('#adrese').html('{{ isset($kunde->adresse)?$kunde->adresse:'' }}');
            $(window.parent.tinyMCE.get('contentHeader').contentDocument).find('#contact_p').html('Att.: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}');
            $(window.parent.tinyMCE.get('contentHeader').contentDocument).find('#virk').html('{{ isset($kunde->navn)?$kunde->navn:'' }}');
            $(window.parent.tinyMCE.get('contentHeader').contentDocument).find('#date_olx').html('{{ isset($new_dated)?$new_dated:'' }}');

        });

        $('#submit').click(function() {
            $('#submit_loader').show();
        });
    </script>
    <style type="text/css">
        #submit_loader{
            height: 100%;
            width: 100%;
            background-color: rgba(204, 204, 204, 0.6);
            position: fixed;
            top: 0px;
            z-index: 1032;
            text-align: center;
            padding-top: 160px;
            display: none;
            font-weight: bold;
            font-size: 15px;
        }

    </style>
    <div id="submit_loader">
        <div>PDF Generer</div>
        <div><img src="{{ secure_url('/assets_old/images/ajax-loader2.gif') }}" style="background: transparent;"></div>
    </div>
@endsection
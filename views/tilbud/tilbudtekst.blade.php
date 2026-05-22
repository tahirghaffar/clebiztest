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
echo @$array[@$val];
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
    $tilbud_number = $fetchCompany->tilbud_number;
    //exit;
    $trans_check = $fetchCompany->c_modul_translate;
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
if(isset($tilbud->tilbudsData))
    $data = json_decode($tilbud->tilbudsData);
else
{
    $data = [];    
}
// echo "<pre>";
// print_r($data);
// echo "</pre>";
// die();
$new_tilbud_number = @$tilbud->tilbud_number;

$kunde = $kundeAtts= array();
    

$kunde = DB::table('kunder')
            ->where('company_id','=',$fetchCompany->id)
            ->where('id','=',@$tilbud->kundeid)
            ->first();
if(isset($kunde))
{
    $kundeAtts = DB::table('kunder_kontaktperson')
                    ->where('kunde_id','=',@$kunde->id)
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

$dato = date("d",@$tilbud->tilbudOprettet).'. '.@$maaneder[date("n",@$tilbud->tilbudOprettet)-1].' '.date("Y",@$tilbud->tilbudOprettet);

$date_formate=explode('-', @$dato);
$new_dated   =   @$date_formate[0];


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
                ->where('titel','=',@$tilbud->id)
                ->where('company_id','=',@$fetchCompany->id)
                ->orderby('id','ASC')
                ->first();

$custom_template= (!empty($skabelon->relation) && ($skabelon->relation==1))? true: false;

$clnt_template  = @$skabelon->type;


$medarbejder = DB::table('users')
                    ->join('users_metadata','users_metadata.user_id','=','users.id')
                    ->join('users_companies','users_companies.user_id','=','users.id')
                    ->where('users_companies.company_id','=',$fetchCompany->id)
                    ->get(array('users_metadata.first_name','users_metadata.last_name'));

$user = Auth::user()->get();
$user_metadata = DB::table('users_metadata')
                    ->where('user_id','=',Auth::user()->id)
                    ->first(array('users_metadata.first_name','users_metadata.last_name'));

if(@$skabelon->relation!=3)
{
    if(@$custom_template)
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
}
else 
{
    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';

    $search[] = '[[Telefon]]';
    $replace[] = isset($kunde->telefon)?$kunde->telefon:'';
    $search[] = '[[Email]]';
    $replace[] = isset($kunde->email)?$kunde->email:'';

    $search[] = '[[Navn]]';
    $replace[] = isset($kundeAtt->navn)?$kundeAtt->navn:'';

    $search[] = '[[Kontaktperson]]';
    $replace[] = isset($kundeAtt->navn)?$kundeAtt->navn:'';
    $kontaktpersonHeader = isset($kundeAtt->navn)?$kundeAtt->navn:'';

    $search[] = '[[CVR]]';
    $replace[] = isset($kunde->cvr)?$kunde->cvr:'';
    $cvrHeader = isset($kunde->cvr)?$kunde->cvr:'';
    $search[] = '[[Adresse]]';
    $replace[] = isset($kunde->adresse)?$kunde->adresse:'';
    $adresseHeader = isset($kunde->adresse)?$kunde->adresse:'';


    $search[] = '[[Zip]]';
    $replace[] = isset($kunde->postnummer)?$kunde->postnummer:'';
    $zipHeader = isset($kunde->postnummer)?$kunde->postnummer:'';

    $search[] = '[[By]]';
    $replace[] = isset($kunde->by)?$kunde->by:'';
    $byHeader = isset($kunde->by)?$kunde->by:'';

    $search[] = '[[Post]]';
    $replace[] = isset($kunde->postnummer)?$kunde->postnummer:'';

    $search[] = '[[Dato]]';
    $replace[] = isset($new_dated)?$new_dated:'';

    $search[] = '[[dato]]';
    $replace[] = isset($dato)?$dato:'';
    $datoHeader = isset($dato)?$dato:'';

    $search[] = '[[KundeNaven]]';
    $replace[] =  isset($kunde->navn)?trim($kunde->navn):'';
    $search[] = '[[tilbud_number]]';
    $replace[] =  isset($new_tilbud_number)?$new_tilbud_number:'';

    // $search[] = '../../../../';
    // $replace[] = secure_url('/');
    $tilbud_number_smp_new =  isset($new_tilbud_number)?$new_tilbud_number:'';
}
// $search[] = 'http://';
// $replace[] =  'https://';

$search[] = 'app.test.clebiz.dk';
$replace[] =  'app.clebiz.dk';

$search[] = '../../../../../';
$replace[] =  'http://app.clebiz.dk/';

$search[] = '..\/..\/..\/..\/..\/';
$replace[] =  'http:\/\/app.clebiz.dk\/';

$search[] = "http:\/\/test.clebiz.dk\/app\/public\/pdf_images\/";
$replace[] = "http:\/\/app.clebiz.dk\/pdf_images\/";

$search[] = "http://test.clebiz.dk/app/public/pdf_images/";
$replace[] = "http://app.clebiz.dk/pdf_images/";

$search[] = "http://app.test.clebiz.dk/virksomhedLogo/";
$replace[] = "http://app.clebiz.dk/virksomhedLogo/";

$search[] = "http:\/\/app.test.clebiz.dk\/virksomhedLogo\/";
$replace[] = "http:\/\/app.clebiz.dk\/virksomhedLogo\/";

$breakdown = str_replace(@$search,@$replace,@$skabelon->indhold);
if(isset($breakdown))
{
    $breakdown=json_decode($breakdown);
}
else {
    
}

if($breakdown == null)
{
    if(isset($skabelon->indhold))
    {
        json_decode( $skabelon->indhold, true, 9 );
    }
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
    $breakdown->contentHeader = str_replace('[[ LogoStor]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Headerwidth.'" height="'.$Headerheight.'" style="max-height: 120px; max-width: 250px" id="upload_logoHeader">',$breakdown->contentHeader);
    $breakdown->contentHeader = str_replace('[[LogoStor]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Headerwidth.'" height="'.$Headerheight.'" style="max-height: 120px; max-width: 250px" id="upload_logoHeader">',$breakdown->contentHeader);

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

    $breakdown->contentForside = str_replace('[[ LogoLille]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Forsidewidth.'" height="'.$Forsideheight.'" style="max-height: 290px; max-width: 650px">',@$breakdown->contentForside);
    $breakdown->contentForside = str_replace('[[LogoLille]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'"  width="'.$Forsidewidth.'" height="'.$Forsideheight.'" style="max-height: 290px; max-width: 650px">',@$breakdown->contentForside);

}
else 
{
    $breakdown->contentForside = str_replace('[[ LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",@$breakdown->contentForside);
    $breakdown->contentForside = str_replace('[[LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",@$breakdown->contentForside);
}

$sider = array();
$tjeckSider = array();

$tilbud_number = @str_replace('[[tilbud_number]]',$tilbud_number);

if($skabelon->type!='3')
{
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
}
else 
{
    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
          if($d[0] == "s")
          {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Service'; }
                    if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
                    if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                    if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                    if(substr($d, 5) == 'personal') { $n = 'Personale'; }
                    if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
                    if(substr($d, 5) == 'vinduespolering') { $n = 'Vinduespolering'; }
                    if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
                    if(substr($d, 5) == 'hovedrengøring') { $n = 'Hovedrengøring'; }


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


    $lokalerTotal = array();
    $start = 0;
    foreach($data->lokalebetegnelse as $l)
    {
        $lokalerTotal[$start]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l));
        $start++;
    }

    $start = 0;
    foreach($data->kvm as $l)
    {
        $lokalerTotal[$start]["kvm"] = $l;
        $start++;
    }
    
    $start = 0;
    foreach($data->hverdag as $l)
    {
        $lokalerTotal[$start]["hverdag"] = $l;
        $start++;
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
    foreach($data->bemaerkning as $l)
    {
        $lokalerTotal[$start]["bemaerkning"] = $l;
        $start++;
    }

    $start = 0;
    if(isset($data->bemaerkning_trans))
    {
        foreach($data->bemaerkning_trans as $l)
        {
            $lokalerTotal[$start]["bemaerkning_trans"] = '';
            $lokalerTotal[$start]["bemaerkning_trans"] = str_replace("'", "`", $l);
            $start++;
        }
    }

    $start = 0;
    if(isset($data->lokalebetegnelse_trans))
    {
        foreach($data->lokalebetegnelse_trans as $l)
        {
            $lokalerTotal[$start]["lokalebetegnelse_trans"] = '';
            $lokalerTotal[$start]["lokalebetegnelse_trans"] = str_replace("'", "`", $l);
            $start++;
        }
    }

    $start = 0;
    if(isset($data->sideskift_val))
    {
        foreach($data->sideskift_val as $l)
        {
            $lokalerTotal[$start]["sideskift_val"] = '';
            $lokalerTotal[$start]["sideskift_val"] = $l;
            $start++;
        }
    }

    $first = 0;
    $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';


    $first = 0;
    $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';
if($skabelon->relation!=3)
{
    if($custom_template)
    {
        // $bg_right  = secure_url('/pdf_images/bg_right.png');
        $bg_right  = 'https://app.clebiz.dk/pdf_images/bg_right.png';

        if (file_exists($bg_right))
        {
            $bg_right  = 'https://app.clebiz.dk/pdf_images/bg_right.png';
        }
        if($trans_check==1)
        {
            $one_page_row = 12;
        }
        else
        {
            $one_page_row = 15;
        }
        $roomsList='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
        $roomsList.='<tr>';

        $roomsList.='<td style="width:190px; border-right:.5px solid #9cc007; vertical-align"  >';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:130px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align: top; height: 80px; ">&nbsp</td>';
        $roomsList.='</tr>  ';
        $roomsList.='<tr>';
        $roomsList.='<td>';
        $roomsList.='<span style="font-family: Calibri; font-size:26pt; color:#7F7F7F;">5<span>|SERVICE</span>';
        $roomsList.='</td>';
        $roomsList.='</table>';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:500px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td>';


        $roomsList.='<b style="padding-left:0;font-family: Calibri; "><span style="font-family: Calibri;font-size:13.2px; color:#7F7F7F;">LOKALEFORTEGNELSE</span></b><br>';

        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">PÅ DENNE SIDE KAN DU SE, </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">HVILKE RENGØRINGSPROFILER </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">HVER ENKELT LOKALEKATE-</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">GORI ER BLEVET FORSYNET </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">MED.</span><br><div style="height:5px">';

        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">ENDVIDERE FREMGÅR AREAL</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">FOR HVER LOKALEKATEGORI </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">SAMT BEMÆRKNINGER, HVIS </span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">DET ER RELEVANT FOR VUR-</span><br>';
        $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:12px; color:#7F7F7F;">DERINGEN AF TILBUDDET.</span><br>';
        $roomsList.='</td>';
        $roomsList.='</tr>';
                
        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align: top; height: 550px; ">&nbsp</td>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:165px; ">';
        $roomsList.='<tr>';
        $roomsList.='<td style="vertical-align:bottom;"> ';
        $roomsList.='<img src="'.$bg_right.'" width="175px">';
        $roomsList.='</td>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='</td>';

        $roomsList.='<td width="490" style="vertical-align:top" >';
        $roomsList.='<table cellpadding="5" cellspacing="0" border="0" width="490px" >';
        $roomsList.='<tr><td style="vertical-align: top; height: 140px; ">&nbsp</td></tr>';



        $roomsList.='<tr>';

        $roomsList .= '<td style="border-bottom: 1px solid #9cc007;border-top: 1px solid #9cc007; width:100px; height:150px;  border-right: 1px solid #9cc007;text-align: center" ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokaleart</span></b></td>';
            
            // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 50px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </b></div></td>';

            // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 20px; top: 50px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


            // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 50px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
            
            // $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 20px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';

            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </b></div></td>';

            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';

            $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';


        $roomsList .= '<td style="border-bottom: 1px solid #9cc007;  border-top: 1px solid #9cc007; border-right: 1px solid #9cc007;width:150px; text-align: center"><b><span style="font-family: Calibri; font-size: 11px; ">Bemærkning</span></b></td>';
        $roomsList.='</tr>';

        $roomListTest = 0;
        $term_loop=1;
        $total_no_of_rows = 0;
        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {
            $total_no_of_rows++;
            $roomsList .= '<tr>';
            $roomsList .= '<td style="border-bottom: 1px solid #9cc007;border-right: 1px solid #9cc007;border-left: 1px solid #9cc007; line-height:15px; padding-left:10px"><span style="font-family: Calibri; font-size: 12px; ">&nbsp;' . $lokalerTotal[$i]["lokalebetegnelse"] . '</span><br>&nbsp;<span style="color:#7c7b7e;font-size:12px;font-family:Calibri;">'.(isset($lokalerTotal[$i]["lokalebetegnelse_trans"])?$lokalerTotal[$i]["lokalebetegnelse_trans"]:'') . '</span></span></td>';

            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {
            
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background:#F0F0F0"><b>1</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background: #F0F0F0"><b>1</b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background: #F0F0F0"><b>0</b></td>';

            } else {
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background: #F0F0F0"><b><span style="font-family: Calibri; font-size: 12px; ">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</span></b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background: #F0F0F0"><b><span style="font-family: Calibri; font-size: 12px; ">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</span></b></td>';
                $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 11pt; border-right: 1px solid #9cc007;text-align: center;background: #F0F0F0"><b><span style="font-family: Calibri; font-size: 12px; ">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</span></b></td>';
            }
        $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 8pt; border-right: 1px solid #9cc007; text-align:center"><span style="font-family: Calibri; font-size: 12px; ">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</span></td>';


            $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 8pt; border-right: 1px solid #9cc007;padding-left:7px "><span style="font-family: Calibri; font-size: 12px; ">' . $lokalerTotal[$i]["bemaerkning"] . '</span><br><span style="color:#7c7b7e;font-size:12px;font-family:Calibri;">'.(isset($lokalerTotal[$i]["bemaerkning_trans"])?$lokalerTotal[$i]["bemaerkning_trans"]:'') . '</span></span></td>';
            $roomsList .= '</tr>';
        $roomListTest++;
            
            if (isset($lokalerTotal[$i]["sideskift_val"]) && $lokalerTotal[$i]["sideskift_val"] == 1) 
            {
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

                    
                    $roomsList.='<td style="width:190px; border-right:.5px solid #9cc007; vertical-align"  >';
                    $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:130px; ">';
                    $roomsList.='<tr>';
                    $roomsList.='<td style="vertical-align: top; height: 98px; ">&nbsp</td>';
                    $roomsList.='</tr>  ';
                    $roomsList.='<tr>';
                    $roomsList.='<td>';
                    $roomsList.='<span style="font-family: Calibri; font-size:26pt; color:#7F7F7F;">5<span>|SERVICE</span>';
                    $roomsList.='</td>';
                    $roomsList.='</tr>';
                    $roomsList.='</table>';
                    $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:500px; ">';
                    $roomsList.='<tr>';
                    $roomsList.='<td>';


                    $roomsList.='<b style="padding-left:0; color:#7F7F7F;"><span style="font-family: Calibri; font-size:13.2px; color:#7F7F7F;">LOKALEFORTEGNELSE</b><br>';

                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">PÅ DENNE SIDE KAN DU SE, </span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">HVILKE RENGØRINGSPROFILER </span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">HVER ENKELT LOKALEKATE-</span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">GORI ER BLEVET FORSYNET </span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">MED.</span><br><br>';

                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">ENDVIDERE FREMGÅR AREAL</span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">FOR HVER LOKALEKATEGORI </span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">SAMT BEMÆRKNINGER, HVIS </span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">DET ER RELEVANT FOR VUR-</span><br>';
                    $roomsList.='<span style="padding-left:0;font-family: Calibri; font-size:13.2px; color:#7F7F7F;">DERINGEN AF TILBUDDET.</span><br>';
                    $roomsList.='</td>';
                    $roomsList.='</tr>';
                            
                    $roomsList.='<tr>';
                    $roomsList.='<td style="vertical-align: top; height: 400px; ">&nbsp</td>';
                    $roomsList.='</tr>';
                    $roomsList.='</table>';
                    $roomsList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; height:165px; ">';
                    $roomsList.='<tr>';
                    $roomsList.='<td style="vertical-align:bottom;"> ';
                    $roomsList.='<img src="'.$bg_right.'" width="175px">';
                    $roomsList.='</td>';
                    $roomsList.='</tr>';
                    $roomsList.='</table>';
                    $roomsList.='</td>';

                    $roomsList.='<td width="490" style="vertical-align:top" >';
                    $roomsList.='<table cellpadding="5" cellspacing="0" border="0" width="490px" >';
                    $roomsList.='<tr><td style="vertical-align: top; height: 120px; ">&nbsp</td></tr>';

                    $roomsList.='<tr>';

                    $roomsList .= '<td style="border-bottom: 1px solid #9cc007;border-top: 1px solid #9cc007; width:100px; height:150px; font-family: Calibri; font-size: 8pt; border-right: 1px solid #9cc007;text-align: center" ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokaleart</b></td>';

                    // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 50px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </span></b></div></td>';

                    // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 20px; top: 50px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


                    // $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 50px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';

                    // $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 20px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';

                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </span></b></div></td>';

                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';

                    $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';


                    $roomsList .= '<td style="border-bottom: 1px solid #9cc007;  border-top: 1px solid #9cc007; border-right: 1px solid #9cc007;width:150px;  text-align: center"><b><span style="font-family: Calibri; font-size: 11px;">Bemærkning</span></b></td>';
                    $roomsList.='</tr>';
                }

                $roomListTest = 0;
            }
        }


        $total_rows=$term_loop*$one_page_row;

        $rows_print=count($lokalerTotal)-1;

        $empty_rows=$total_rows-$rows_print;


        $roomsList.='</table>';
        $roomsList.='</tr>';
        $roomsList.='</table>';
        $roomsList.='</table>';


        $roomsList.='</tr>';
        $roomsList.='</table>';

        $clientList = '';

        $clientList.='<table width="730px" cellpadding="0" cellspacing="0" border="0" >';
        $clientList.='<tr>';
        $clientList.='<td style="vertical-align:top" >';
        $clientList.='<table cellpadding="3" cellspacing="0" border="0" width="660px" >';
        $clientList.='<tr><td style="vertical-align: top; height: 165px; ">&nbsp</td></tr>';

        $clientList.='<tr><td colspan="7"><span style="font-family:verdana;font-size:12pt; line-height:45pt;"><b>Rengøringsinstruktion 1:3</b></span><div style="height:3px"></div></td></tr>';
        $clientList.='<tr>';

        $clientList .='<td style="border-bottom: 1px solid #FF0000;border-top: 1px solid #FF0000;border-left: 1px solid #FF0000; width:150px; height:150px; font-family: Calibri; font-size: 8pt; border-right: 1px solid #FF0000;text-align: center" ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Lokaleart</span></b></td>';

        // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Standard rengøring<br> per uge </b></span></div></td>';

        // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Grundig gulv <br>rengøring per uge </b></span></div></td>';

        // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Grundig inventar<br>rengøring per uge</b></span></div></td>';

        // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 45px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Lokakekode</b></span></div></td>';

        // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 45px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Areal</b></span></div></td>';
        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Standard rengøring<br> per uge </b></span></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Grundig gulv <br>rengøring per uge </b></span></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Grundig inventar<br>rengøring per uge</b></span></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Lokakekode</b></span></div></td>';

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Areal</b></span></div></td>';


        $clientList .='<td style="border-top: 1px solid #FF0000;  border-bottom: 1px solid #FF0000; border-right:1px solid #FF0000; width:150px; max-width:150px; font-family:Verdana,Geneva,sans-serif; font-size: 8pt; text-align:center"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;">Bemærkninger</span></b></td>';

        $clientList.='</tr>';
        $term=1;
        $roomListTst = 0;
        $total_no_of_rows = 0;
        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {

            $total_no_of_rows++;
            $clientList .= '<tr>';
            if($trans_check==1)
            {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000; border-right: 1px solid #FF0000;border-left: 1px solid #FF0000; padding-left:7px;"><span style="font-family:Calibri; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["lokalebetegnelse"] . '</span><br>&nbsp;<span style="color:#7c7b7e;font-size:12px;font-family:Calibri;">'.(isset($lokalerTotal[$i]["lokalebetegnelse_trans"])?$lokalerTotal[$i]["lokalebetegnelse_trans"]:'') . '</span></td>';
            }
            else
            {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000; border-right: 1px solid #FF0000;border-left: 1px solid #FF0000; padding-left:7px;"><span style="font-family: Calibri; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["lokalebetegnelse"] . '</span></td>';
            }

            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) 
            {
            
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">1</span></b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">1</span></b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">0</span></b></td>';

            } 
            else 
            {
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</span></b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</span></b></td>';
                $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</span></b></td>';

            }

            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family:Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</b></span></td>';
        

        $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px "><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["kvm"] . '</span></td>';
            if($trans_check==1)
            {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px "><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["bemaerkning"] . '</span><br><span style="color:#7c7b7e;font-size:12px;font-family:Verdana,Geneva,sans-serif;">&nbsp;'. (isset($lokalerTotal[$i]["bemaerkning_trans"])?$lokalerTotal[$i]["bemaerkning_trans"]:'') . '</span></td>';
            }
            else
            {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px "><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["bemaerkning"] . '</span></td>';
            }
            
            $clientList .= '</tr>';
        $roomListTst++;
            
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
                    
                    $clientList.='<table cellpadding="3" cellspacing="0" border="0" width="660px" >';
                    $clientList.='<tr><td style="vertical-align: top; height: 175px; ">&nbsp</td></tr>';

                    $clientList.='<tr><td colspan="7"><span style="font-family:verdana;font-size:12pt; line-height:45pt;"><b>Rengøringsinstruktion 1:3</b></span><div style="height:3px"></div></td></tr>';

                    $clientList.='<tr>';

                    $clientList .='<td style="border-bottom: 1px solid #FF0000;border-top: 1px solid #FF0000;border-left: 1px solid #FF0000; width:150px; height:150px; font-family: Verdana,Geneva,sans-serif; font-size: 8pt; border-right: 1px solid #FF0000;text-align: center" ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center;">Lokaleart</span></b></td>';

                    // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt; width:70px !important"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center">Standard rengøring<br> per uge </span></b></div></td>';

                    // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 70px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 45px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center">Lokalekode</span></b></div></td>';

                    // $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 40px; top: 45px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center">Areal</span></b></div></td>';

                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt; width:70px !important"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Standard rengøring<br> per uge </span></b></div></td>';

                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Lokalekode</span></b></div></td>';

                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Areal</span></b></div></td>';

                    $clientList .='<td style="border-top: 1px solid #FF0000;  border-bottom: 1px solid #FF0000; border-right:1px solid #FF0000; width:150px;  max-width:150px; text-align:center"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px; ">Bemærkninger</span></b></td>';
                    $clientList.='</tr>';

                }

                $roomListTst = 0;
            }
        }

        $total_rows=$term_loop*$one_page_row;
        $rows_print=count($lokalerTotal)-1;
        $empty_rows=$total_rows-$rows_print;


        $clientList.='</table>';
        $clientList.='</td>';
        $clientList.='</tr>';
        $clientList.='</table>';


    }
    else
    {
        $roomList = '<table style="border-top: 1px solid #666666; width:714px !important;line-height:10px; border-left: 1px solid #666666;color:#000000 border-right: 1px solid #666666" border="0"  cellpadding="5" cellspacing="0" >';

        $roomList.='<tr>';

        $roomList .='<td style="border-bottom: 1px solid #666666;border-top: 1px solid #666666;border-left: 1px solid #666666; width:150px; height:150px; font-family: Arial; font-size: 8pt; border-right: 1px solid #666666;text-align: center; color:#000000" ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Lokaleart</span></b></td>';

        // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Standard rengøring<br> per uge </span></b></div></td>';

        // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig gulv <br>rengøring per uge </span></b></div></td>';

        // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig inventar<br>rengøring per uge</span></b></div></td>';

        // $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 45px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Lokalekode</span></b></div></td>';

        // $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 45px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Areal</span></b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Standard rengøring<br> per uge </span></b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig gulv <br>rengøring per uge </span></b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig inventar<br>rengøring per uge</span></b></div></td>';

        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Lokalekode</span></b></div></td>';

        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Areal</span></b></div></td>';


        $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px; font-family: Arial; font-size: 12px; text-align:center; text-align:center;"><b><span style="color:#000000;font-family: Arial; font-size: 12px; ">Bemærkning</span></b></td>';

        $roomList.='</tr>';
        $roomListTest = 0;
        $term_loop=1;
        $total_no_of_rows = 0;

        for ($i = 0; $i < count($lokalerTotal) - 1; $i++) {

            $total_no_of_rows++;
            $roomList .= '<tr>';
            $roomList .= '<td style="border-bottom: 1px solid #666666;width:180px; height: 30px; font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . $lokalerTotal[$i]["lokalebetegnelse"] . '</span><br><span style="color:#7c7b7e;font-size:12px;font-family:Calibri;">'.(isset($lokalerTotal[$i]["lokalebetegnelse_trans"])?$lokalerTotal[$i]["lokalebetegnelse_trans"]:'') . '</span></span></td>';
            if ($lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;color:#000000">1</span></b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;">1</span></b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;">0</span></b></td>';
            } else {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;color:#000000">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '</span></b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;color:#000000">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '</span></b></td>';
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:38px;font-family: Arial; font-size: 18px; border-right: 1px solid #666666;text-align: center; padding: 8px;background: #f2f2f2; color:#000000"><b><span style="font-family: Arial; font-size: 16px;color:#000000">' . (($lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</span></b></td>';
            }

            $roomList .= '<td style="border-bottom: 1px solid #666666;width:69px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . (isset($lokalerTotal[$i]["floortypecode"])?strtoupper($lokalerTotal[$i]["floortypecode"]):'') . '</span></td>';
            
            $roomList .= '<td style="border-bottom: 1px solid #666666;width:60px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . $lokalerTotal[$i]["kvm"] . '</span></td>';

            $roomList .= '<td style="border-bottom: 1px solid #666666;width:120px; font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . $lokalerTotal[$i]["bemaerkning"] . '</span><br><span style="color:#7c7b7e;font-size:12px;font-family:Calibri;">'.(isset($lokalerTotal[$i]["bemaerkning_trans"])?$lokalerTotal[$i]["bemaerkning_trans"]:'') . '</span></span></td>';
            $roomList .= '</tr>';
            $roomListTest++;

            if($trans_check==1)
        {
            $one_page_row = 15;
        }
        else
        {
        $one_page_row = 15;
        }
            if (isset($lokalerTotal[$i]["sideskift_val"]) && $lokalerTotal[$i]["sideskift_val"] == 1) 
            {
        
                $roomList .= '</table>';
                $term_loop++;
                $roomListTest=0;
                if( $total_no_of_rows != count($lokalerTotal) - 1 )
                {
                    $roomList .= '<div class="pagebreak"><!-- pagebreak --></div>';
                    
                    $roomList .= '<table style="border-top: 1px solid #666666; width:714px !important; border-left: 1px solid #666666;color:#000000 border-right: 1px solid #666666;line-height:10px;" border="0"  cellpadding="5" cellspacing="0" >';
                    
                    $roomList.='<tr>';
                    
                    $roomList .='<td style="border-bottom: 1px solid #666666;border-top: 1px solid #666666;border-left: 1px solid #666666; width:150px; height:150px; font-family: Arial; font-size: 8pt; border-right: 1px solid #666666;text-align: center; " ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;color:#000000">Lokaleart</span></b></td>';
                    
                    // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;">Standard rengøring<br> per uge </span></b></div></td>';
                    
                    // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    
                    // $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 20px; top: 70px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    
                    // $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 45px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;">Lokalekode</span></b></div></td>';

                    // $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 50px; top: 45px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center;">Areal</span></b></div></td>';
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Standard rengøring<br> per uge </span></b></div></td>';
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    
                    $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Lokalekode</span></b></div></td>';

                    $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Areal</span></b></div></td>';
                    
                    
                    $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px;text-align:center; "><b><span style="font-family: Arial; font-size: 8pt;  color:#000000">Bemærkning</span></b></td>';
                    
                    $roomList.='</tr>';
                }
        
            }
        }

        $total_rows=$term_loop*$one_page_row;
        $rows_print=count($lokalerTotal)-1;
        $empty_rows=$total_rows-$rows_print;


        $roomList .= '</table>';  
    }
}
else 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';

    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:14px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
    $roomList.='<div style="padding-top:15px; height:800px">';
    $roomList.='<span style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">5<span><span style="color:#9cc007"> |</span>&nbsp;Service</span><div style="height:9px"></div>';




    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:6px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';

    $roomList.='</div>';
    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';

    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:65px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;font-size:14px">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';

    $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';

    $roomList .= '<td style="background-color:#9cc007; width:43%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokaleart</span ><br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Facilities type</span></div></td>';

    $roomList .= '<td style="background-color:#9cc007; text-align:center; width:25%;border-left:0px solid #c5e29f;border-right:0px solid #c5e29f"><div style="font-family:Gothambold;font-size:14.5px;color:#ffffff">SR&nbsp;&nbsp;GG&nbsp;&nbsp;GI</div></td>';

    $roomList .= '<td style="background-color:#9cc007; width:25%;"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff">Bem&aelig;rkninger</span ><br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Comments</span ></div></td>';

    $roomList.='</tr>';

    $roomListTest = 0;
    $term_loop=1;
    $total_no_of_rows = 0;

    for ($i = 0; $i < count($lokalerTotal) - 1; $i++) 
    {
    $total_no_of_rows++;
        $roomList .= '<tr>';
        $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        $roomList .= '<td style="border-bottom:1px solid #9cc007;vertical-align:top;"><div style="line-height:12px; padding:5px 0px 0px 5px"><span style="font-size:10px;font-family:Gothambook;">' . $lokalerTotal[$i]["lokalebetegnelse"].'</span></div><div style="line-height:12px; padding:0px 0px 5px 5px"><span style="color:#7c7b7e;font-size:10px;font-family:Gothambook;">'.(isset($lokalerTotal[$i]["lokalebetegnelse_trans"])?$lokalerTotal[$i]["lokalebetegnelse_trans"]:'') . '</span></div></td>';
        if (isset($lokalerTotal[$i]["hverdag"]) && $lokalerTotal[$i]["hverdag"] != "xxx" && $lokalerTotal[$i]["hverdag"] < 1) {
            $roomList .= '<td style="background-color:#E0EECB; border-bottom:1px solid #9cc007; text-align:center;"><div style="padding:8px 0px 0px 0px"><span style="font-size:27px;font-family:Gothambold;color:#9cc007;">1&nbsp;&nbsp;';
            $roomList .= '1&nbsp;&nbsp;';
            $roomList .= '0</span></div></td>';
        } else {
            $roomList .= '<td style="background-color:#E0EECB; border-bottom:1px solid #9cc007; text-align:center;"><div style="padding:8px 0px 0px 0px"><span style="font-size:27px;font-family:Gothambold;color:#9cc007;">' . ((isset($lokalerTotal[$i]["hverdag"]) && $lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][0] : "0") . '&nbsp;&nbsp;';
            $roomList .= '' . ((isset($lokalerTotal[$i]["hverdag"]) && $lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][1] : "0") . '&nbsp;&nbsp;';
            $roomList .= '' . ((isset($lokalerTotal[$i]["hverdag"]) && $lokalerTotal[$i]["hverdag"] != "xxx") ? $koder[$lokalerTotal[$i]["hverdag"]][2] : "0") . '</span></div></td>';
        }

        $roomList .= '<td style="border-bottom:1px solid #9cc007;"><div style="line-height:12px;padding:2px 0px 0px 5px"><span style="font-size:10px;font-family:Gothambook;">' . $lokalerTotal[$i]["bemaerkning"].'</span></div><div style="line-height:12px;padding:0px 0px 2px 5px"><span style="color:#7c7b7e;font-size:10px;font-family:Gothambook;">'.(isset($lokalerTotal[$i]["bemaerkning_trans"])?$lokalerTotal[$i]["bemaerkning_trans"]:'') . '</span></div></td>';
        $roomList .= '</tr>';
        $roomListTest++;
    
    if ($lokalerTotal[$i]["sideskift_val"] == 1) 
    {
        $roomListTest = 0;
    
        $roomList .= '</table>';
        $roomList .= '</td>';
        $roomList .= '</tr>';
        $roomList .= '</table>';
        $roomList .= '</table>';
        $term_loop++;
        if( $total_no_of_rows != count($lokalerTotal) - 1 )
        {
            $roomList .= '<div class="pagebreak"><!-- pagebreak --></div>';
            $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:700px;">';
            $roomList .=        '<tbody>';
            $roomList .=         '<tr>';
            $roomList .=            '<td style="border-right:.5px solid #9cc007; vertical-align:top;line-height:14px; width:150px;width:160px">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px; height:800px;"><span style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">5<span><span style="color:#9cc007"> |</span>&nbsp;Service</span><div style="height:9px"></div>';




            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


            $roomList.='<div style="height:6px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
            $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';

            $roomList .=                        '</div></td>';
            $roomList .=                     '</tr>';
            $roomList .=                  '</tbody>';
            $roomList .=               '</table>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';

            $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';

            $roomList .= '<td style="background-color:#9cc007; width:43%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokaleart</span ><br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Facilities type</span></div></td>';

            $roomList .= '<td style="background-color:#9cc007; text-align:center; width:25%;border-left:0px solid #c5e29f;border-right:0px solid #c5e29f"><div style="font-family:Gothambold;font-size:14.5px;color:#ffffff">SR&nbsp;&nbsp;GG&nbsp;&nbsp;GI</div></td>';

            $roomList .= '<td style="background-color:#9cc007; width:25%;"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff">Bem&aelig;rkninger</span ><br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Comments</span ></div></td>';

            
            $roomList.='</tr>';
        }
    
        }
    }
   

    $total_rows=$term_loop*19;
    $rows_print=count($lokalerTotal)-1;
    $empty_rows=$total_rows-$rows_print;

    $roomList .= '</table></td></tr>';
    $roomList .= '</table>';
}

    $total_price    =   ($data->priceNormal);

    
    $index_sidebar='<td style="width:190px; border-right:.5px solid #9cc007; vertical-align"  >';
$index_sidebar.='<table  cellpadding="0" cellspacing="0" border="0" style="width:190px; ">';
$index_sidebar.='<tr>';
$index_sidebar.='<td style="vertical-align: top; height: 118px; ">&nbsp</td>';
$index_sidebar.='</tr>'; 
$index_sidebar.='<tr>';
$index_sidebar.='<td>';
$index_sidebar.='<span style="font-family:Calibri;"><span style=" font-size:34px; color:#7F7F7F;"><span class="index_page" >0<span>|Indhold</span></span>';
$index_sidebar.='</td>';
$index_sidebar.='</tr>';
$index_sidebar.='<tr style="margin-top:28px">';
$index_sidebar.='<td>';
$index_sidebar.='<span style="font-family:Calibri;"><span style="color: rgb(127, 127, 127); font-size: 14px;">VELKOMMEN TIL GENNEM-</span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">ARBEJDET OG UDFØRLIGT</span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">BESKREVET TILBUD PÅ EN </span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">PROFESSIONEL FACILITY </span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">SERVICE LØSNING FRA <strong>SMP.</strong></span><br><br><span style="color: rgb(127, 127, 127); font-size: 14px;">VI TILLADER OS AT HÅBE PÅ </span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">ET GODT OG VARIGT SAMAR-</span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">BEJDE OG SER VORT TILBUD</span><br><span style="color: rgb(127, 127, 127); font-size: 14px;">SOM ET OPLÆG HERTIL.</span></span>';
$index_sidebar.='</td>';
$index_sidebar.='</tr>';
$index_sidebar.='<tr>';
$index_sidebar.='<td style="vertical-align: top; height: 165px; ">&nbsp</td>';
$index_sidebar.='</tr>';
$index_sidebar.='<tr >';
$index_sidebar.='<td>';
$index_sidebar.='<span style="padding-left:0;font-family: Calibri; font-size:14px; line-height:14px; color:#7F7F7F">&copy; SMP FACILITY SERVICE</span><br><br>';
$index_sidebar.='<span style="font-family:Calibri;color:#7F7F7F;font-size:14px;"><strong>SMP FACILITY SERVICE</strong><br><strong>ODENSEVEJ 95</strong><br><strong>5290 MARSLEV</strong><br><strong>TELEFON +45 65904077</strong><br><strong>MAIL INFO@SMPSERVICE.DK</strong><br><strong>WWW.SMPSERVICE.DK</strong></span>';
$index_sidebar.='</td>';
$index_sidebar.='</tr>';
$index_sidebar.='<tr>';
$index_sidebar.='<td style="vertical-align: top; height: 100px; ">&nbsp</td>';
$index_sidebar.='</tr>';
$index_sidebar.='<tr>';
$index_sidebar.='<td style="vertical-align:bottom;">'; 
// $index_sidebar.='<img src="'.$bg_right.'" width="175px">';\
if(isset($bg_right))
{
    $index_sidebar.='<img src="'.$bg_right.'" style="width:175px;">';
}
$index_sidebar.='</td>';
$index_sidebar.='</tr>';
$index_sidebar.='</table>';
$index_sidebar.='</td>';


if($skabelon->relation==1)
{
    $stack=array('Forside','Index','Introduktionsbrev','Profilbrochure','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');
}
elseif($skabelon->relation!=3)
{
    $stack=array('Forside','Index','Introduktionsbrev','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');
}
else
{
    $stack=array('Forside','Index','Introduktionsbrev','Profilbrochure','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');
}

$contentArr=array('Vinduespolering','Gulv','Hovedrengøring');

$adding_menu = $adding_menu2 = $adding_menus = '';
if($skabelon->relation!=3){

    foreach ($sider as $key => $value) 
    {
        if(!in_array($value['navn'], $stack))
        {
            if(in_array($value['navn'], $contentArr))
            {
                $adding_menu .='<span style="font-family: Calibri; font-size:11pt; line-height:20px;  ">•&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                $adding_menu2 .='<span style="font-family:verdana; font-size:10pt; line-height:25px; ">•&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                $adding_menus .='<span style="font-family:verdana; font-size:10pt; line-height:25px; ">•&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                array_push($stack,$value['navn']);
            }
        }
    }
}
else 
{
    // For smp new
    $smp_v=11; 

    foreach ($sider as $key => $value) 
    {
        if(!in_array($value['navn'], $stack))
        {
            if(in_array($value['navn'], $contentArr))
            {
                $value_navn = '';
                $value_navn = trim($value['navn']);
                if(!empty($value_navn) && isset($value_navn) && $value_navn != '')
                {
                    if($value['navn'] == 'Vinduespolering')
                    {
                        $pg_vinduespolering = $smp_v;
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        $pg_hovedrengoring = $smp_v;
                    }

                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<span style="font-size:12px;font-family:Gothambook;">&bull; &nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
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
$indexList.='<table cellpadding="5" cellspacing="0" border="0" width="490px" style="padding-left:20px" >';
$indexList.='<tr><td width="310px">&nbsp;</td><td width="60px">&nbsp;</td></tr>';
$indexList.='<tr><td style="vertical-align: top; height: 100px; ">&nbsp</td></tr>';
$indexListTest=0;
foreach ($stack as $key => $value) 
{
    $indexList.='<tr>';
    $indixing = $key-1;

    if($value=='Introduktionsbrev')
    {
        $value='Intro';
    }

    $indexList.='<td style="padding:0px;  border-top: 1px solid #9cc007; border-right: 1px solid #9cc007; "><span style="font-size: 25px;font-family:verdana; color:#060606">'.$value.'</span></td ><td style="border-top: 1px solid #9cc007; text-align:right; align:right;"><span style="font-size:25px;font-family:verdana; color:#060606;  text_align:right; float:right; line-height:33pt">'.$indixing.'</span></td>';
    $indexList.='</tr>';
}

$indexList.='<tr>';
$indexList.='<td style="padding:0px;  border-top: 1px solid #9cc007;">&nbsp;</td ><td style="border-top: 1px solid #9cc007;">&nbsp;</td>';
$indexList.='</tr>';
$indexList.='</td>';
$indexList.='</tr>';
$indexList.='</table>'; 

if((strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== FALSE) || (strpos($_SERVER['HTTP_USER_AGENT'], 'Trident') !== FALSE))
{
    //echo 'Internet explorer';
    $main_width='500px';
    $row_width='420px';
    $inde_width='70px';
} 
else
{
    $main_width='680px';
    $row_width='560px';
    $inde_width='80px';
}
if(!isset($indexLists))
{
    $indexLists = '';
}
$indexLists.='<table width="'.$main_width.'" cellpadding="0" cellspacing="0" border="0" style="line-height:45px;" >';
$indexLists .='<tr><td width="'.$row_width.'">&nbsp;</td><td width="'.$inde_width.'">&nbsp;</td></tr>';
$indexLists.='<tr><td style="vertical-align: top; height: 150px; ">&nbsp</td></tr>';

$indexListTests=0;
$i=1;
foreach ($stack as $key => $value) 
{
  
    if($value=='Resumé')
    {
        $value='Servicebeskrivelse';
    }

    if($value=='Service')
    {
        $value='Rengøringsinstruktion';
    }

    if($value=='Service Aftale')
    {
        $value='Serviceaftale';
    }

    $indexLists .='<tr>';
    $indexLists .='<td style="width:400px;padding:0px; border-top: 1px solid #FF0000; border-right: 1px solid #FF0000; font-size: 25px;font-family:verdana; color:#060606">'.$value.'</td ><td style="border-top: 1px solid #FF0000; width:'.$inde_width.'"><span style="font-size:30pt;font-family:verdana; color:#7F7F7F;  line-height:34pt; padding-left:35px; text-align:right; float:right;">'.$i++.'</span></td>';
    $indexLists .='</tr>';

    $indexListTests++;
    if($indexListTests % 13 == 0 && count($stack) != $indexListTests )
    {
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
        <li style="margin-left: 20px; margin-right: 20px;"><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
        <li style="margin-left: 20px; margin-right: 20px;"><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li>
        <li class='current' style="margin-left: 30px; margin-right: 20px;"><a  class='current'  href="{{ secure_url('/tilbud/tekst/?kunde='.(isset($kunde->id)?$kunde->id:NULL)) }}"> Tilbudsdokument</a></li>
    </ul>
</div>
</div>
<div class="main-content">
<h2>Tilbudsdokument</h2>
@include('layouts.oldtemplate.alert')
<div id="msg"></div>

@if(count($sider) > 0)
    <div onclick="singlePDFGen()" class="btn btn-warning testpreview classPreview">
        Se udskrifteksempel
        <img id="genloading" style="padding-left:10px; display:none;" src="{{ asset("_assets/img/loading.gif") }}">
    </div>
    <div class="row ">
        <div class="col-md-12  ">
            <div class="widget"  style="width: 872px !important">
                    <form method="post" class="widget-content" action="{{ secure_url('/tilbud/tekst/'.$id) }}" id="priForm">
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
                          elseif($s['id'] == "NService")
                          {
                            $fixedName = "Service";
                          }
                          elseif($s['id'] == "NService")
                          {
                            $fixedName = "Service";
                          }
                          elseif($s['id'] == "EService")
                          {
                            $fixedName = "Service Aftale";
                          }
                          elseif($s['id'] == "Kviltest")
                          {
                            $fixedName = "Kviltest";
                          }
                          elseif($s['id'] == "Miljo")
                          {
                            $fixedName = "Miljø";
                          }
                          elseif($s['id'] == "Personal")
                          {
                            $fixedName = "Personal";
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
        
        //if(!in_array($s["id"], $content_list)){
          if($s["id"] !== 'forside'){
                    $docList .= '<li style="padding-bottom: 5px"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;" >'.$s["navn"].'</span></li>';
                  }
                          
                            @endphp
                          @endforeach
                          @php 
                          $docList .= '</ul></span>';
                          @endphp
         <div class="tab-content">
         <div id="header">
            <textarea name="contentHeader" id="contentHeader" style="width:100%;height: 200px" class="contentHeader"></textarea>
             <div style="display: none;" id="div_contentHeader"><?= isset($breakdown->contentHeader)?$breakdown->contentHeader:''; ?></div>
             <div style="display: none;" id="div_contentFooter"><?= isset($breakdown->contentFooter)?$breakdown->contentFooter:''; ?></div>
          </div>              
        </div>
        <?php $first = 0; ?>
        <div class="tab-content">
          @foreach($sider as $s)
            <div class="tab-pane {{ ($first == 0) ? 'active' : '' }}" id="{{ $s["id"] }}" >
            <?php $first++; ?>
            @if($s["type"] == "s")
              <div  id="Start_{{ $s["callid"] }}">
                    @php
                        $callid = $s["callid"]; 
                        if(isset($callid))
                        {
                            if(isset($breakdown->$callid))
                            {
                                echo $breakdown->$callid;
                            } 
                        }
                    @endphp
          </div>
        
            @else
              <iframe src="https://docs.google.com/gview?url={{ secure_url('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"].'&embedded=true') }}" style="width:100%; height:700px;" frameborder="0"></iframe>
            @endif
            </div>
          @endforeach
        </div>
        
        
        <div class="tab-content">
           <div  id="footer_custom_desing">
            <textarea name="contentCFooter" id="contentCFooter" style="width:793px;height: 290px; padding:0px; margin:0px" class="contentCFooter">
         <?= isset($breakdown->contentCFooter)?str_replace("../../../../","http://app.clebiz.dk/",$breakdown->contentCFooter):'' ?>
            </textarea>
          </div>        
          
        </div>
        
        
        <div class="tab-content">
           <div  id="footer">
            <textarea name="contentFooter" id="contentFooter"  style="width:100%;height: 140px" class="contentFooter">
         <?= isset($breakdown->contentFooter)?$breakdown->contentFooter:'' ?>
            </textarea>
          </div>        
          
        </div>
          
         </div>
         </div>
                            
          @php 
            
            $info=json_decode($fetchCompany->setting_payment);
            $trail=0;
            
            if(isset($info->prove) && $info->prove > ""){
              $trail=1;
            }
            @endphp
            <input type="hidden" id="is_trial" value='{{ $trail }}'>
            <input type="hidden" id="user_type" value='{{ $fetchCompany->member_ship }}'>
                          
         <br> 
         @foreach($allDoc as $a)
          @if(in_array($a,$tjeckSider) == false)
          <input type="hidden" name="{{ isset($a)?$a:'' }}" value='{{ isset($breakdown->$a)?$breakdown->$a:'' }}'>
          @endif
         @endforeach
         
                        <input type="submit" id="submit" value="Gem tilbudsdokumendddddddddt" name="submit" class="col-md-12 btn btn-primary btn-lg" />
        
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
    <script src="{{ asset('/_assets/js/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('/_assets/js/ckeditor/tekst.js') }}"></script>
    <!--<script type="text/javascript" src=" {{ asset('/assets_old/page/js/datatable.js')}}"></script> -->
<script type="text/javascript">
        
    function dtextchng(abc) 
    { 
        alert('Text content changed!'); 
        alert(abc); 
    };

    $("#footer_custom_desing").hide();

    function disableCopy(editor)
    {
        $(editor.contentDocument.body).on('cut copy paste', function(event){
            event.preventDefault();
        });
    }

    $(document).ready(function(){
        $('#pg_vinduespolering').html("<?php echo @$pg_vinduespolering; ?>");
        $('#pg_gulv').html("<?php echo @$pg_gulv; ?>");
        $('#pg_hovedrengoring').html("<?php echo @$pg_hovedrengoring; ?>");

        if($('#user_type').val()=='pro' &&  $('#is_trial').val()=='1')
        {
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

                // $('.testpreview').click(function (e) {
                //     var header = null;
                //     var footer = null;
                //     var body = null;
                //     if ($("#header").is(":visible"))
                //     {
                //         header = CKEDITOR.instances['contentHeader'].getData();
                //     }
                //     else
                //     {
                //         header = null;
                //     }

                //     if ($("#footer").is(":visible"))
                //     {
                //         footer = CKEDITOR.instances['contentFooter'].getData();
                //     }
                //     else
                //     {
                //         footer = null;
                //     }

                //     if ($("#footer_custom_desing").is(":visible"))
                //     {
                //         CFooter = CKEDITOR.instances['contentCFooter'].getData();
                //     }
                //     else
                //     {
                //         CFooter = null;
                //     }

                //     tempe_type =document.getElementById('clnt_template').value;

                //     $("textarea").each(function() {
                //         if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
                //         {
                //             body = CKEDITOR.instances[$(this).attr('id')].getData();
                //         }
                //     });

                //     $.post("{{ secure_url('/pdf-gen/dompdf/Preview.php') }}", {body: body, header:header, footer:footer, CFooter:CFooter, tempe_type:tempe_type }, function (data) {
                //         var win = window.open('about:blank');
                //         with (win.document)
                //         {
                //             open();
                //             write(data);
                //             close();
                //         }
                //     });

                // });
            @if (isset($sider[0]["id"]) && $sider[0]["id"] == "forside")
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
                    $("#upload_logoForside").attr('width', '{{ isset($Forsidewidth)?$Forsidewidth:'' }}');
                    $("#upload_logoForside").attr('height', '{{ isset($Forsideheight)?$Forsideheight:'' }}');
                }

            }

            $(".kundeinfoT").html('<span style="font-size: 12px;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}<br>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</span>'); //3 linje med kunde info

            $("#replaceKundeBases").replaceWith('<div id="replaceKundeBases"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span></div>'); //3 linje med kunde info
            $("#kundeinfoForside").html('<span style="font-size: large; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#vird").html('<span style="font-size: 48px; font-family: Calibri; text-align:center;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".vir").html('<span>{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#repleaceKundeNavnBottom").html('<span style="font-size: 14px; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#9cc007;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $(".replaceKundeNavn").replaceWith('<span style="font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');

            $("#replaceKundeNavn").replaceWith('<span style="font-size: 12px; font-family: arial, helvetica, sans-serif;" id="replaceKundeNavn">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#replaceKundeAdresse").replaceWith('<span style="font-size: 12px; font-family: arial, helvetica, sans-serif;" id="replaceKundeAdresse">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //Virksomhedens adresse
            $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 16px;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
            $(".datoT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px" >{{ $dato }}</span>'); //Dato
            $(".datoTT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes&nbsp;{{ $dato }}</span>'); //Dato
            $("#replaceStartTidspunkt").replaceWith('<div id="replaceStartTidspunkt"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ $dato }}</span></div>'); //dato
            $("#replaceDato").replaceWith('<div id="replaceDato"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ $dato }}</span></div>'); //dato


            @php
                $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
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
            @endphp
            $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
            $('#basisydelse').html('{{$basisydelse}}');
            $(".totalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):"0,00" }}');
            $("#skriver").html('DKK {{ strtoupper(convert_number_to_words($data->priceNormal)) }}');
            $(".virksomhedsmpold").text('{{ isset($kunde->navn)?$kunde->navn:'' }}');
            $("#virk,#virk01,#virk02,#virk03,#virk04,#virk05,#virk06,#virk07,#virk08,#virk09,#virk10,#virk11").text('{{ isset($kunde->navn)?$kunde->navn:'' }}');
            $("#adrese,#addr01,#addr02,#addr03,#addr04,#addr05").text('{{ isset($kunde->adresse)?$kunde->adresse:'' }}'); //Virksomhedens adresse
            $("#zip01,#zip02,#zip03,#zip04,#zip05").text('{{ isset($kunde->postnummer)?$kunde->postnummer:'' }}'); //Virksomhedens adresse
            $("#by01,#by02,#by03,#by04,#by05").text('{{ isset($kunde->by)?$kunde->by:'' }}'); //Virksomhedens adresse
            $("#dato01,#dato02,#dato03,#dato04,#dato05").text('{{ $dato }}'); //Dato
            $("#zip").text('{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}');
            $("#contact_p").text('Att.: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}');
            $("#date_olx").text('{{ $dato }}');



           
            $(".globalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."): "0,00" }}'); //Total pris
            $("#replacePris").replaceWith('<div id="replacePris"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."): 0 }}</span></div>'); //Total pris
            $("#replacePrisTekst").replaceWith('<div id="replacePrisTekst"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ strtoupper(convert_number_to_words($data->priceNormal)) }}</span></div>'); //Pris som tekst
            $("#replaceKontaktPersonBases").replaceWith('<div style="position:relative;" id="replaceKontaktPersonBases"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ (isset($user_metadata->first_name)?$user_metadata->first_name:'').' '.(isset($user_metadata->last_name)?$user_metadata->last_name:'') }}</span></div>'); //Brugerens info

            @php
            $kvm = 0;
            $antal = -1;
            foreach ($data->kvm as $k) 
            {
                $k = str_replace('.','',$k);
                $k = str_replace(',','.',$k);
                $kvm = $kvm + $k;
                $antal++;
            }
            $firstDig = 0;
            $workingDays = 0;
            if ((int) $data->ren_hverdag == 1) 
            {
                $firstDig = 1;
                $workingDays = 52;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/1_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/1_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 6) 
            {
                $firstDig = 2;
                $workingDays = 104;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/2_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/2_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 15) 
            {
                $firstDig = 3;
                $workingDays = 152;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/3_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/3_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 29) 
            {
                $firstDig = 4;
                $workingDays = 207;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/4_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/4_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 49) 
            {
                $firstDig = 5;
                $workingDays = 252;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/5_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/5_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 76) 
            {
                $firstDig = 6;
                $workingDays = 303;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/6_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/6_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 111) 
            {
                $firstDig = 7;
                $workingDays = 354;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/7_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/7_b.png').'" width="13">';
            } 
            elseif ($data->ren_hverdag == "I") 
            {
                $firstDig = 5;
                $workingDays = 200;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/5_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/5_b.png').'" width="13">';
            }
            @endphp
            $("#smp_new_1").html('{{ isset($smp_img_f)?$smp_img_f:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13" class="t1">'+'');
            $("#smp_new_2").html('{{ isset($smp_img_b)?$smp_img_b:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_f.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13" class="t1">'+'');
            $("#smp_new_3").html('{{ isset($smp_img_b)?$smp_img_b:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_f.png') <table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody><table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td><table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>
<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3 </span><span style="color:#9cc007">|</span><span style="color:#bfc0c2"> &Oslash;konomi </span></span></span>
                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Abonnementsbetingelser<br />
                        for samarbejdet er<br />
                        beskrevet i vores udkast<br />
                        til en serviceaftale, som<br />
                        er vedlagt tilbuddet.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Ved din accept heraf,<br />
                        fremsendes to eksemplarer<br />
                        til underskrift.</span></span></span></div>

                        <div style="height:6px">&nbsp;</div>

                        <div style="line-height:14px"><span style="color:#7f7f7f; font-family:calibri; font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">N&aelig;rv&aelig;rende tilbud er<br />
                        g&aelig;ldende p&aring; basis af nu-<br />
                        v&aelig;rende l&oslash;n &amp; materiale-<br />
                        omkostninger per<br />
                        den 1. marts 2018, hvorfor der<br />
                        ikke p&aring;regnes vederlagsfor-</span></span><br />
                        <span style="font-size:9px"><span style="font-family:Gothambook">h&oslash;jelse f&oslash;r den&nbsp;1. marts 2019</span></span></span>&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:560px; vertical-align:top">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; basisydelser</span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 1:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;line-height: 26px;"> <span style="font-family:Gothambook;line-height: 26px;">Reng&oslash;ring <span id="dig_formate_smp_new2" style="background-color: #cccccc;">[x]</span> gange ugentligt af lokaler i overensstemmelse med</span></span>

                        <div style="font-family:Gothambook; font-size:12px"><span style="font-size:12px"><span style="font-family:Gothambook"><span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">vedlagte tekniske beskrivelser, udg&oslash;r per m&aring;ned excl. moms&nbsp; &nbsp; </span><span id="smp_okonomi" style="background-color: #cccccc; padding-bottom: 1px; border-bottom: 0.5px solid; display:inline-block;">DKK 000,00</span></span></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 2:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px;"> <span style="font-family:Gothambook">Vinduespolering fire gange &aring;rligt ud- og indvendigt<br />
                        samt internt glas p&aring; begge sider, udg&oslash;r per gang<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">excl. moms (separat aftale)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;</td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td><br />
                        <span style="font-size:12px"><span style="font-family:Gothambold">Basisydelse 3:</span></span>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook;line-height: 18px;">Washroom Services, der omfatter levering af forbrugsartikler til toiletrum<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">mv., udg&oslash;r per m&aring;ned excl. moms (ikke med i aftalen)&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 00.000,00</span></span></span><span style="font-size:12px">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook">Til grund herfor ligger et estimeret forbrug per m&aring;ned, som udg&oslash;r:</span></span>

                        <div style="height:5px">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambook"> XX ruller toiletpapir, hvide, standard 2 lags, genbrug<br />
                        XX ark h&aring;ndark, hvide, standard 2 lags, genbrug<br />
                        XX flasker h&aring;nds&aelig;be, 500 ml. pumpeflaske.</span></span></td>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

<div class="pagebreak"><!-- pagebreak --></div>

<table border="0" cellpadding="0" cellspacing="0" style="width:700px">
    <tbody>
        <tr>
            <td style="border-right:.5px solid #9cc007; width:160px">
            <table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px">
                <tbody>
                    <tr>
                        <td style="height:225px"><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">3</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">&Oslash;konomi</span></span></span>

                        <div style="height:9px">&nbsp;</div>

                        <div style="line-height:14px"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">De angivne vederlag inkluderer<br />
                        samtlige omkostninger, som<br />
                        er forbundet med arbejdets<br />
                        udf&oslash;relse, herunder:</span></span></span></div>

                        <div style="height:10px">&nbsp;</div>

                        <table border="0" cellpadding="0" cellspacing="0" style="line-height:14px; width:160px">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Arbejdsl&oslash;n efter<br />
                                    g&aelig;ldende satser</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Omkostninger ved<br />
                                    afl&oslash;sning ifm. ferie<br />
                                    og sygdom</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Kvalitetssikring samt udarbejdelse af tilstandsrapporter for<br />
                                    arbejdets udf&oslash;relse</span></span></span></td>
                                </tr>
                                <tr>
                                    <td>
                                    <div style="height:10px">&nbsp;</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7c7b7e"><span style="font-family:Gothambook">&bull;</span></span></span></td>
                                    <td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7f7f7f">Milj&oslash;sk&aring;nsomme reng&oslash;rings-midler og -remedier i over-ensstemmelse med vores overordnede milj&oslash;politik</span></span></span></td>
                                </tr>
                            </tbody>
                        </table>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>

                        <p>&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:325px; vertical-align:top">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="vertical-align:bottom">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            </td>
            <td style="vertical-align:top">
            <table border="0" cellpadding="0" cellspacing="0" style="color:#333333; padding-left:20px; padding-top:65px; width:100%">
                <tbody>
                    <tr>
                        <td style="width:100%"><span style="font-size:15px"><span style="font-family:Gothambold">Tilbud p&aring; tilk&oslash;bsydelser</span></span></td>
                        <td style="text-align:right">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 6px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 1:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Toiletpapir Pristine Classic 2 lags hvid, 34&nbsp;meter<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">8pk x 8rl/krt, udg&oslash;r per karton excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 115,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 2:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Madampose neutral 24,5 x 35cm, 35my hvid,<br />
                        25% genbrugsplast med hul til krog 5pk x 100stk/krt,<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">udg&oslash;r per karton excl. moms.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 100,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 3:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for ekstra reng&oslash;ring (mandag-l&oslash;rdag)<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">i tidsrummet kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;DKK 241,00</span></span></span></td>
                    </tr>
                    <tr>
                        <td>
                        <div style="height: 38px;">&nbsp;</div>
                        <span style="font-size:12px"><span style="font-family:Gothambold">Tilk&oslash;bsydelse 4:</span></span>

                        <div style="height: 5px;"><span style="font-size:12px">&nbsp;</span></div>
                        <span style="font-size:12px"> <span style="font-family:Gothambook">Timepris for hovedreng&oslash;ring/specialopgaver<br />
                        s&oslash;n-helligdage (mandag-s&oslash;ndag) i tidsrummet<br />
                        <span style="padding-bottom: 1px; border-bottom:0.5px solid; display:inline-block;">kl. 05:00 - 18:00, udg&oslash;r per time excl. moms&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; DKK 292,00</span></span></span></td>
                    </tr>
                </tbody>
            </table>
            </td>
        </tr>
    </tbody>
</table>

        </tr>
    </tbody>
</table>

</table>
}}" width="13" class="t1">'+'');

            $("#smp_okonomi").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}');
            @if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                $("#smp_okonomi2").html('DKK {{ (!empty($data->basisydelse2_txt) && $data->basisydelse2_txt > 0)?number_format($data-> basisydelse2_txt,2,",","."):"00.000,00" }}');
                $("#smp_okonomi3").html('DKK {{ (!empty($data->basisydelse3_txt) && $data->basisydelse3_txt > 0)?number_format($data->basisydelse3_txt,2,",","."):"00.000,00" }}');
            @endif

            $("#replaceKvm").html(' <span style="font-family:arial;font-size:12px">Samlet rengøringsareal udgør ca. {{ number_format($kvm,2,",",".") }} kvadratmeter'); //KVM
                    $("#replaceWorkPlaces").html(' <span style="font-family:arial;font-size:12px">Der er {{ $antal }} lokaler'); //KVM
                    $(".cleanPrWeek").text(' {{ $firstDig }}'); //FÃ¸rste ciffer LAV til class
                    $("#cleanPrWeek").html('<img alt="" src="{{ secure_url('/_assets/img/skabelon/'.$firstDig.'.jpg') }}" width="167px">');
                    $("#replaceLokaleLists").replaceWith('<div id="replaceLokaleLists"><?= isset($roomList)?$roomList:'' ?></div>').addClass('mceNonEditable');
                    $("#replaceLokaleList").replaceWith('<div id="replaceLokaleList"><?= isset($roomsList)?$roomsList:'' ?></div>').addClass('mceNonEditable');

                $("#dig_formate").replaceWith('<span  id="dig_formate" style="font-family:Verdana,Geneva,sans-serif"><span style="font-size:10pt"> {{ num_to_word($firstDig) }} </span></span></span>').addClass('mceNonEditable');
            $("#dig_formate_smp_new").replaceWith('<span id="dig_formate_smp_new" style="font-family:Gothambook; font-size:12px"> {{ $firstDig }} </span>');
            $("#dig_formate_smp_new_trans").replaceWith('<span id="dig_formate_smp_new_trans" style="font-family:Gothambook; font-size:11px;color:#a6a6a6"> {{ $firstDig }} </span>');
            $("#dig_formate_smp_new2").replaceWith('<span id="dig_formate_smp_new2"> {{ $firstDig }} </span>');
            $("#adding_menu_c").html('{{ isset($adding_menu)?$adding_menu:'' }}');
            $("#adding_menu_smp").replaceWith('<div id="adding_menu_smp"><table border="0" cellpadding="0" cellspacing="0" class="mceItemTable" style="line-height:28px; width:100%">{{ isset($adding_menu)?$adding_menu:'' }}</table></div>');
            $("#adding_menu_v").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#adding_menu_smp_new").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#teble_index").replaceWith('<div id="teble_index">{{ $indexList }}</div>').addClass('mceNonEditable');

            $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ $indexLists }}</div>').addClass('mceNonEditable'); 

            $("#replaceClientList").replaceWith('<div id="replaceClientList"><?= isset($clientList)?$clientList:'' ?></div>').addClass('mceNonEditable'); //Liste med lokaler :)

                    $("#replaceServiceList").html('<div style="line-height:19px"><span style="font-size: 12px;"><span style="font-family: arial, helvetica, sans-serif;">{{ $docList }}</span></span></div>');
                    $(".nextYear").text('{{ $nextYear }}');
                    $(".currentYear").text('{{ $thisYear }}');
            

            $("#workingdays").text(' {{ $workingDays }} ');
            $("#workingdays_smp_new").replaceWith('<span id ="workingdays_smp_new" style="font-family:Gothambook; font-size:12px"> {{ $workingDays }} </span>');
            $("#workingdays_smp_new_trans").replaceWith('<span id ="workingdays_smp_new_trans" style="font-family:Gothambook; font-size:11px;color:#a6a6a6"> {{ $workingDays }} </span>');

            $("#virksomhedHeader").replaceWith('<span id="virksomhedHeader"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader1").replaceWith('<span id="virksomhedHeader1"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader2").replaceWith('<span id="virksomhedHeader2"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader3").replaceWith('<span id="virksomhedHeader3"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader4").replaceWith('<span id="virksomhedHeader4"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader5").replaceWith('<span id="virksomhedHeader5"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader6").replaceWith('<span id="virksomhedHeader6"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader7").replaceWith('<span id="virksomhedHeader7"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader8").replaceWith('<span id="virksomhedHeader8">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader9").replaceWith('<span id="virksomhedHeader9">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader10").replaceWith('<span id="virksomhedHeader10">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}s</span>');
            $("#virksomhedHeader11").replaceWith('<span id="virksomhedHeader11">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}&acute;s</span>');
            $("#virksomhedHeader12").replaceWith('<span id="virksomhedHeader12"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader13").replaceWith('<span id="virksomhedHeader13"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader14").replaceWith('<span id="virksomhedHeader14"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader15").replaceWith('<span id="virksomhedHeader15"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');

            $("#adresseHeader").replaceWith('<span id="adresseHeader"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader1").replaceWith('<span id="adresseHeader1"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader2").replaceWith('<span id="adresseHeader2"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#zipHeader").replaceWith('<span id="zipHeader">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader1").replaceWith('<span id="zipHeader1">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader2").replaceWith('<span id="zipHeader2"> {{ isset($zipHeader)?$zipHeader:'' }} </span>');

            $("#byHeader").replaceWith('<span id="byHeader">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader1").replaceWith('<span id="byHeader1">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader2").replaceWith('<span id="byHeader2"> {{ isset($byHeader)?$byHeader:'' }} </span>');
        
            $("#kontaktpersonHeader").replaceWith('<span id="kontaktpersonHeader"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader1").replaceWith('<span id="kontaktpersonHeader1"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader2").replaceWith('<span id="kontaktpersonHeader2"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeaderSAftale3").replaceWith('<span id="kontaktpersonHeaderSAftale3" style="font-family:Gothambold !important;"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');

            $("#datoHeader").replaceWith('<span id="datoHeader"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader1").replaceWith('<span id="datoHeader1"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader2").replaceWith('<span id="datoHeader2"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader3").replaceWith('<span id="datoHeader3"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader4").replaceWith('<span id="datoHeader4"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader5").replaceWith('<span id="datoHeader5"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader6").replaceWith('<span id="datoHeader6"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader8").replaceWith('<span id="datoHeader8"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader9").replaceWith('<span id="datoHeader9"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');


            $("#tilbud_number_smp_new").replaceWith('<span id="tilbud_number_smp_new">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            $("#tilbud_number_smp_new2").replaceWith('<span id="tilbud_number_smp_new2">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            setTimeout(function() {
                let content_contentHeader = $("#div_contentHeader").html();
                content_contentHeader = content_contentHeader.replace("&amp;#039;", "`");
                CKEDITOR.instances['contentHeader'].setData(content_contentHeader);
                CKEDITOR.instances['contentFooter'].setData($("#div_contentFooter").html());
            }, 2000);

            $("#datoD").html(' {{ $new_dated }}');
            $("#tilbud_date").html(' {{ $new_dated }}');
            $("#tilbud_date_header").html(' {{ $new_dated }}');
            //Vindue polering
            $("#globalPriceVindueIndvendig").text('<span style="font-family:arial,helvetica,sans-serif; font-size:12px"><strong>DKK {{ number_format($data->priceVindueIndvendige,2,",",".") }}</strong></span>');
            $("#globalPriceVindueUdvendig").text('<span style="font-family:arial,helvetica,sans-serif; font-size:12px"><strong>DKK {{ number_format($data->priceVindueUdvendige,2,",",".") }}</strong></span>');
            $("#globalPriceVindueIntern").text('<span style="font-family:arial,helvetica,sans-serif; font-size:12px"><strong>DKK {{ number_format($data->priceVindueInterne,2,",",".") }}</strong></span>');
            $("#globalPriceVindueAfrensning").text('<span style="font-family:arial,helvetica,sans-serif; font-size:12px"><strong>DKK {{ number_format($data->priceVindueAfrensning,2,",",".") }}</strong></span>');
            $("#globalPriceVindueAndre").text('<span style="font-family:arial,helvetica,sans-serif; font-size:12px"><strong>DKK {{ number_format($data->priceVindueAndet,2,",",".") }}</strong></span>');
            //Gulv
            $(".globalPriceGulv").text('DKK {{ number_format($data->priceGulv,2,",",".") }}');
            //HovedrengÃ¸ring
            $("#globalPriceHoved").text('DKK {{ ($data->extraHoved > 0)?number_format($data->extraHoved,2,",","."):'' }}');
            $("ul").css('margin', '0px');
        
            //ERSTAT LATERLIGE TING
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
                    $('#Start_{{ $s["callid"] }}').replaceWith('<textarea data-id="Test" id="{{ $s["callid"] }}" name="{{ $s["callid"] }}" style="width:100%;height: {{ $localHeight }}px" class="{{ $s["callid"] }}">');
                    $('.{{ $s["callid"] }}').html(LocalContent);
                    //console.log($('.{{ $s["callid"] }}'));
                    var initSample{{ $s["callid"] }} = ( function() {
                            var wysiwygareaAvailable = isWysiwygareaAvailable(),
                                isBBCodeBuiltIn = !!CKEDITOR.plugins.get( 'bbcode' );

                            return function() {
                                var editorElement = CKEDITOR.document.getById( 'editor' );
                                if ( wysiwygareaAvailable ) {
                                    //CKEDITOR.replace( '{{ $s["callid"] }}' );
                                    CKEDITOR.replace( '{{ $s["callid"] }}',
                                    {
                                    
                                    toolbar: [
                                        { name: 'document', groups: [ 'mode', 'document', 'doctools' ], items: [ 'Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates' ] },
                                        { name: 'clipboard', groups: [ 'clipboard', 'undo' ], items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
                                        { name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ], items: [ 'Find', 'Replace', '-', 'SelectAll', '-', 'Scayt' ] },
                                        
                                        '/',
                                        { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat' ] },
                                        { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl' ] },
                                        { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
                                        { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'PageBreak'] },
                                        '/',
                                        { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
                                        { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
                                        { name: 'tools', items: [  'ShowBlocks' ] },
                                        { name: 'others', items: [ '-' ] },
                                        { name: 'about', items: [ 'About' ] }
                                    ]
                                    }
                                );
                                }
                                

                            };

                            function isWysiwygareaAvailable() {
                                // If in development mode, then the wysiwygarea must be available.
                                // Split REV into two strings so builder does not replace it :D.
                                if ( CKEDITOR.revision == ( '%RE' + 'V%' ) ) {
                                    return true;
                                }

                                return !!CKEDITOR.plugins.get( 'wysiwygarea' );
                            }
                        } )();
                    initSample{{ $s["callid"] }}();     
                @endif
            @endforeach
            if ($(window).width() <= 1024) 
            {
                $('.all-wrapper').toggleClass('hide-sub-menu');
            }
        }
        else //2521
        {
            $('.tapBtn').click(function (e) {
                            e.preventDefault();

                            $(this).removeClass('btn-danger');
                            $(this).addClass('btn-info');
                            $('.testpreview').show();
                            $('.tab-pane').removeClass('active');
                            $('#' + $(this).attr('data-toggle')).addClass('active');
                            if ($(this).attr('data-toggle') == "intro" ||
                                    $(this).attr('data-toggle') == "profil" ||
                                    $(this).attr('data-toggle') == "tilbud" ||
                                    $(this).attr('data-toggle') == "service" ||
                                    $(this).attr('data-toggle') == "rengoring" ||
                                    $(this).attr('data-toggle') == "aftale" ||
                                    $(this).attr('data-toggle') == "hoved" ||
                                    $(this).attr('data-toggle') == "gulv" ||
                                    $(this).attr('data-toggle') == "nservice" ||
                                    $(this).attr('data-toggle') == "eservice" ||
                                    $(this).attr('data-toggle') == "kviltest" ||
                                    $(this).attr('data-toggle') == "miljo" ||
                                    $(this).attr('data-toggle') == "personal" ||
                                    $(this).attr('data-toggle') == "ydelser" ||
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

            // $('.testpreview').click(function (e) {
            //         var header = null;
            //         var footer = null;
            //         var body = null;

            //         if ($("#header").is(":visible"))
            //         {
            //             header = CKEDITOR.instances['contentHeader'].getData();
            //         }
            //         else
            //         {
            //             header = null;
            //         }

            //         if ($("#footer").is(":visible"))
            //         {
            //             footer = CKEDITOR.instances['contentFooter'].getData()
            //         }
            //         else
            //         {
            //             footer = null;
            //         }

            //         if ($("#footer_custom_desing").is(":visible"))
            //         {
            //             CFooter = CKEDITOR.instances['contentCFooter'].getData()
            //         }
            //         else
            //         {
            //             CFooter = null;
            //         }

            //         tempe_type =document.getElementById('clnt_template').value;




            //         $("textarea").each(function() {
                    
            //                 if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
            //                 {
            //                     body = CKEDITOR.instances[$(this).attr('id')].getData()
            //                 }

            //             });
            //         $.post('{{ secure_url("/pdf-gen/dompdf/Preview.php") }}', {body: body, header:header, footer:footer, CFooter:CFooter,tempe_type:tempe_type }, function (data) {
            //                 var win = window.open('about:blank');
            //                 with (win.document)
            //                 {
            //                     open();
            //                     write(data);
            //                     close();
            //                 }
            //             });
            // });
            
            @if (isset($sider[0]["id"]) && $sider[0]["id"] == "forside")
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
            //2678
            //console.log($("#upload_logoForside").width());
 

            $(".kundeinfoT").html('<span style="font-size: 12px;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}<br>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</span>'); //3 linje med kunde info
            $("#replaceKundeBases").replaceWith('<div id="replaceKundeBases"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}<br>{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span></div>'); //3 linje med kunde info
            $("#kundeinfoForside").html('<span style="font-size: 16px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#vird").html('<span style="font-size: 48px; font-family: Calibri; text-align:center;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".vir").html('<span>{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn

            $("#repleaceKundeNavnBottom").html('<span style="font-size: 14px; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn

            $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#9cc007;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $(".replaceKundeNavn").replaceWith('<span style="font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $("#replaceKundeNavn").replaceWith('<div id="replaceKundeNavn"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span></div>'); //Virksomhedens navn
            $("#replaceKundeAdresse").replaceWith('<div id="replaceKundeAdresse"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{  isset($kunde->postnummer)?$kunde->postnummer:''  }} {{ isset($kunde->by)?$kunde->by:'' }}</span></div>'); //Virksomhedens adresse
            $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: large;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
            $(".datoT").html('<div style="font-family: arial, helvetica, sans-serif; font-size: 12px" >{{ $dato }}</div>'); //Dato
            $(".datoTT").html('<div style="font-family: arial, helvetica, sans-serif; font-size: 12px" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes {{ $dato }}</div>'); //Dato
            $("#replaceStartTidspunkt").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px;" id="replaceStartTidspunkt">{{ $dato }}</span>'); //dato
            $("#replaceDato").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px;"  id="replaceDato">{{ $dato }}</span>'); //dato

            @php
                $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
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
            @endphp
            $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
            $('#basisydelse').html('{{$basisydelse}}');
            $(".totalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}');
            $("#skriver").html('DKK {{ strtoupper(convert_number_to_words($data->priceNormal)) }}');
            $(".virksomhedsmpold").text('{{ isset($kunde->navn)?$kunde->navn:'' }}');

            $("#virk,#virk01,#virk02,#virk03,#virk04,#virk05,#virk06,#virk07,#virk08,#virk09,#virk10,#virk11").text('{{ isset($kunde->navn)?$kunde->navn:'' }}');
            $("#adrese,#addr01,#addr02,#addr03,#addr04,#addr05").text('{{ isset($kunde->adresse)?$kunde->adresse:'' }}'); //Virksomhedens adresse
            $("#zip01,#zip02,#zip03,#zip04,#zip05").text('{{  isset($kunde->postnummer)?$kunde->postnummer:''  }}'); //Virksomhedens adresse
            $("#by01,#by02,#by03,#by04,#by05").text('{{ isset($kunde->by)?$kunde->by:'' }}'); //Virksomhedens adresse
            $("#dato01,#dato02,#dato03,#dato04,#dato05").text('{{ $dato }}'); //Dato
            $("#zip").text('{{  isset($kunde->postnummer)?$kunde->postnummer:''  }} {{ isset($kunde->by)?$kunde->by:'' }}');
            $("#contact_p").text('Att.: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}');
            $("#date_olx").text('{{ $dato }}');

            $("#globalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}'); //Total pris
            $(".globalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}'); //Total pris
            $("#replacePris").replaceWith('<div id="replacePris"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}</span></div>'); //Total pris
            $("#replacePrisTekst").replaceWith('<div id="replacePrisTekst"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ strtoupper(convert_number_to_words($data->priceNormal)) }}</span></div>'); //Pris som tekst



            $("#replaceKontaktPersonBases").replaceWith('<div style="position:relative;" id="replaceKontaktPersonBases"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ (isset($user_metadata->first_name)?$user_metadata->first_name:'').' '.(isset($user_metadata->last_name)?$user_metadata->last_name:'') }}</span></div>'); //Brugerens info

            @php
            $kvm = 0;
            $antal = -1;
            foreach ($data->kvm as $k) 
            {
                $k = str_replace('.','',$k);
                $k = str_replace(',','.',$k);
                $kvm = $kvm + $k;
                $antal++;
            }
            $firstDig = 0;
            $workingDays = 0;
            if ((int) $data->ren_hverdag == 1) 
            {
                $firstDig = 1;
                $workingDays = 52;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/1_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/1_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 6) 
            {
                $firstDig = 2;
                $workingDays = 104;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/2_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/2_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 15) 
            {
                $firstDig = 3;
                $workingDays = 152;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/3_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/3_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 29) 
            {
                $firstDig = 4;
                $workingDays = 207;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/4_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/4_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 49) 
            {
                $firstDig = 5;
                $workingDays = 252;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/5_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/5_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 76) 
            {
                $firstDig = 6;
                $workingDays = 303;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/6_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/6_b.png').'" width="13">';
            } 
            elseif ((int) $data->ren_hverdag == 111) 
            {
                $firstDig = 7;
                $workingDays = 354;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/7_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/7_b.png').'" width="13">';
            } 
            elseif ($data->ren_hverdag == "I") 
            {
                $firstDig = 5;
                $workingDays = 200;
                $smp_img_f = '<img src="'.secure_url('/pdf_images/numbers/5_f.png').'" width="13">';
                $smp_img_b = '<img src="'.secure_url('/pdf_images/numbers/5_b.png').'" width="13">';
            }

            $pav = 1;
            $pavs=11;
            if($firstDig==0)
            {
                $pav = 0;
                $pavs=00;
            }
            @endphp

            $("#package_1").html('<span > <span ><span style="color:#0ca452;font-family:Calibri;text-decoration-color: #0ca452;"><u style="color:#0ca452">'+{{ $firstDig }}+'</u></span>'+{{ $pavs }}+' </span>');
            $("#package_2").html('<span> '+{{ $firstDig }}+'<span style="color:#0ca452;font-family:Calibri;text-decoration-color: #0ca452;"><u style="color:#0ca452">'+{{ $pav }}+'</u></span>'+{{ $pav }}+' </span>');
            $("#package_3").html('<span> '+{{ $firstDig }}{{ $pav }}+'<span style="color:#0ca452;font-family:Calibri;text-decoration-color: #0ca452;"><u style="color:#0ca452">'+{{ $pav }}+'</u></span> </span>');

            $("#packages_1").html('<span> <span style="color:red;font-family:Verdana,Geneva,sans-serif;text-decoration-color: red;"><u style="color:red;">'+{{ $firstDig }}+'</u></span><span style="font-family:Verdana,Geneva,sans-serif;">'+{{ $pavs }}+'</span> </span>');
            $("#packages_2").html('<span> <span style="font-family:Verdana,Geneva,sans-serif;">'+{{ $firstDig }}+'</span><span style="color:red;font-family:Verdana,Geneva,sans-serif;"><u style="text-decoration-color: red;">'+{{ $pav }}+'</u></span><span style="font-family:Verdana,Geneva,sans-serif;">'+{{ $pav }}+'</span> </span>');
            $("#packages_3").html('<span> <span style="font-family:Verdana,Geneva,sans-serif;">'+{{ $firstDig }}{{ $pav }}+'</span><span style="font-family:Verdana,Geneva,sans-serif;color:red"><u style="text-decoration-color: red;">'+{{ $pav }}+'</u></span> </span>');


            $("#smp_new_1").html('{{ isset($smp_img_f)?$smp_img_f:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13" class="t1">'+'');
            $("#smp_new_2").html('{{ isset($smp_img_b)?$smp_img_b:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_f.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13" class="t1">'+'');
            $("#smp_new_3").html('{{ isset($smp_img_b)?$smp_img_b:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_f.png') }}" width="13" class="t1">'+'');

            
            $("#smp_okonomi").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}');
            @if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                $("#smp_okonomi2").html('DKK {{ (!empty($data->basisydelse2_txt) && $data->basisydelse2_txt > 0)?number_format($data-> basisydelse2_txt,2,",","."):"00.000,00" }}');
                $("#smp_okonomi3").html('DKK {{ (!empty($data->basisydelse3_txt) && $data->basisydelse3_txt > 0)?number_format($data->basisydelse3_txt,2,",","."):"00.000,00" }}');
            @endif
            
            $("#replaceKvm").html(' <span style="font-family:arial;font-size:12px">Samlet rengøringsareal udgør ca. {{ number_format($kvm,2,",",".") }} kvadratmeter'); //KVM

            $("#replaceWorkPlaces").html(' <span style="font-family:arial;font-size:12px">Der er {{ $antal }} lokaler'); //Rum
            $(".cleanPrWeek").text(' {{ $firstDig }}'); 
            $("#cleanPrWeek").html('<img alt="" src="{{ secure_url('_assets/img/skabelon/'.$firstDig.'.jpg') }}" width="167px">');
            $("#replaceLokaleList").replaceWith('<div id="replaceLokaleList"><?= isset($roomsList)?$roomsList:'' ?></div>').addClass('mceNonEditable'); //Liste med lokaler :)
            $("#replaceLokaleLists").replaceWith('<div id="replaceLokaleLists"><?= isset($roomList)?$roomList:'' ?></div>').addClass('mceNonEditable');
            $("#adding_menu_c").html('{{ isset($adding_menu)?$adding_menu:'' }}');
            //{{ isset($adding_menu)?$adding_menu:'' }}
            <?php
                $index_adding_menu = '';
                if(isset($adding_menu))
                {
                    $index_adding_menu = '<table border="0" cellpadding="0" cellspacing="0" class="mceItemTable" style="line-height:28px; width:100%">';
                    $index_adding_menu .= $adding_menu;
                    $index_adding_menu .= '</table>'; 
                }
            ?>
            $("#adding_menu_smp").replaceWith('<div id="adding_menu_smp">{{ $index_adding_menu }}</div>');
            $("#adding_menu_v").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#adding_menu_smp_new").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#dig_formate").replaceWith('<span  id="dig_formate" style="font-family:Verdana,Geneva,sans-serif"><span style="font-size:10pt"> {{ num_to_word($firstDig) }} </span></span></span>').addClass('mceNonEditable');
            $("#dig_formate_smp_new").replaceWith('<span id="dig_formate_smp_new" style="font-family:Gothambook; font-size:12px"> {{ $firstDig }} </span>');
            $("#dig_formate_smp_new_trans").replaceWith('<span id="dig_formate_smp_new_trans" style="font-family:Gothambook; font-size:11px;color:#a6a6a6"> {{ $firstDig }} </span>');
            $("#dig_formate_smp_new2").replaceWith('<span id="dig_formate_smp_new2"> {{ $firstDig }} </span>');
            $("#teble_index").replaceWith('<div id="teble_index">{{ $indexList }}</div>').addClass('mceNonEditable'); 
            $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ $indexLists }}</div>').addClass('mceNonEditable'); 
            $("#replaceClientList").replaceWith('<div id="replaceClientList"><?= isset($clientList)?$clientList:'' ?></div>').addClass('mceNonEditable');
            $("#replaceServiceList").html('<div style="line-height:19px"><span style="font-size: 12px;"><span style="font-family: arial, helvetica, sans-serif;">{{ $docList }}</span></span></div>');
            $(".nextYear").text('{{ $nextYear }}');
            $(".currentYear").text('{{ $thisYear }}');
            $("#workingdays").text(' {{ $workingDays }} ');
            $("#workingdays_smp_new").replaceWith('<span id ="workingdays_smp_new" style="font-family:Gothambook; font-size:12px"> {{ $workingDays }} </span>');
            $("#workingdays_smp_new_trans").replaceWith('<span id ="workingdays_smp_new_trans" style="font-family:Gothambook; font-size:11px;color:#a6a6a6"> {{ $workingDays }} </span>');
            // console.log($('#contentHeader').text());
            // console.log($('#contentHeader').html());

            $("#virksomhedHeader").replaceWith('<span id="virksomhedHeader"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader1").replaceWith('<span id="virksomhedHeader1"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader2").replaceWith('<span id="virksomhedHeader2"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader3").replaceWith('<span id="virksomhedHeader3"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader4").replaceWith('<span id="virksomhedHeader4"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader5").replaceWith('<span id="virksomhedHeader5"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader6").replaceWith('<span id="virksomhedHeader6"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader7").replaceWith('<span id="virksomhedHeader7"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader8").replaceWith('<span id="virksomhedHeader8">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader9").replaceWith('<span id="virksomhedHeader9">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader10").replaceWith('<span id="virksomhedHeader10">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}s</span>');
            $("#virksomhedHeader11").replaceWith('<span id="virksomhedHeader11">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}&acute;s</span>');
            $("#virksomhedHeader12").replaceWith('<span id="virksomhedHeader12"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader13").replaceWith('<span id="virksomhedHeader13"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader14").replaceWith('<span id="virksomhedHeader14"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader15").replaceWith('<span id="virksomhedHeader15"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');


            $("#adresseHeader").replaceWith('<span id="adresseHeader"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader1").replaceWith('<span id="adresseHeader1"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader2").replaceWith('<span id="adresseHeader2"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#zipHeader").replaceWith('<span id="zipHeader">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader1").replaceWith('<span id="zipHeader1">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader2").replaceWith('<span id="zipHeader2"> {{ isset($zipHeader)?$zipHeader:'' }} </span>');
            
            $("#byHeader").replaceWith('<span id="byHeader">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader1").replaceWith('<span id="byHeader1">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader2").replaceWith('<span id="byHeader2"> {{ isset($byHeader)?$byHeader:'' }} </span>');
            
            $("#kontaktpersonHeader").replaceWith('<span id="kontaktpersonHeader"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader1").replaceWith('<span id="kontaktpersonHeader1"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader2").replaceWith('<span id="kontaktpersonHeader2"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeaderSAftale3").replaceWith('<span id="kontaktpersonHeaderSAftale3" style="font-family:Gothambold !important;"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');

            $("#datoHeader").replaceWith('<span id="datoHeader"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader1").replaceWith('<span id="datoHeader1"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader2").replaceWith('<span id="datoHeader2"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader3").replaceWith('<span id="datoHeader3"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader4").replaceWith('<span id="datoHeader4"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader5").replaceWith('<span id="datoHeader5"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader6").replaceWith('<span id="datoHeader6"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader8").replaceWith('<span id="datoHeader8"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader9").replaceWith('<span id="datoHeader9"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            
            $("#tilbud_number_smp_new").replaceWith('<span id="tilbud_number_smp_new">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            $("#tilbud_number_smp_new2").replaceWith('<span id="tilbud_number_smp_new2">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            setTimeout(function() {
                let content_contentHeader = $("#div_contentHeader").html();
                content_contentHeader = content_contentHeader.replace("&amp;#039;", "`");
                CKEDITOR.instances['contentHeader'].setData(content_contentHeader);
                CKEDITOR.instances['contentFooter'].setData($("#div_contentFooter").html());
            }, 2000);
            $("#datoD").html(' {{ $new_dated }}');
            $("#tilbud_date").html(' {{ $new_dated }}');
            $("#tilbud_date_header").html(' {{ $new_dated }}');

            var replace_width_new = '<div style="overflow: hidden;">'+
            '<img data-cke-saved-src="http://app.clebiz.dk/pdf_images/losning.jpg"'+
            'src="http://app.clebiz.dk/pdf_images/losning.jpg" width="230">'+
            '</div>';


            var losning_img = $('img[src="http://app.clebiz.dk/pdf_images/losning.jpg"]');
            if(losning_img.parent()[0]) {
                if (losning_img.parent()[0].nodeName.toLowerCase().trim() != "div") {
                    losning_img.replaceWith(replace_width_new);
                }
            }

            var v1 = 'http://app.clebiz.dk/';
            var logo_img = $('img[src="../../../../virksomhedLogo/bd4c9ab730f5513206b999ec0d90d1fb.jpg?datetime=1544966677"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));
            
            var logo_img = $('img[src="../../../../virksomhedLogo/bd4c9ab730f5513206b999ec0d90d1fb.jpg"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));

            var logo_img = $('img[src="../../../../_assets/img/skabelon/5.jpg"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));

            var logo_img = $('img[src="../../../../_assets/img/skabelon/1.jpg"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));

            var logo_img = $('img[src="../../../../virksomhedLogo/d3d9446802a44259755d38e6d163e820.jpg?datetime=1493982025"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));

            var logo_img = $('img[src="../../../../virksomhedLogo/d3d9446802a44259755d38e6d163e820.jpg"]');
            if(logo_img.length > 0)
            logo_img.attr('src',logo_img.attr('src').replace('../../../../', v1));
            
            var logo_img = $('img[src="http://test.clebiz.dk/app/public/pdf_images/ka.png"]');
            if(logo_img.length > 0)
                logo_img.attr('src',logo_img.attr('src').replace('http://test.clebiz.dk/app/public/pdf_images/ka.png', 'http://app.clebiz.dk/pdf_images/ka.png'));
           
            // console.log(logo_img.attr('src'));
            $("#globalPriceVindueIndvendig").text('DKK {{ number_format($data->priceVindueIndvendige,2,",",".") }}');
            $("#globalPriceVindueUdvendig").text('DKK {{ number_format($data->priceVindueUdvendige,2,",",".") }}');
            $("#globalPriceVindueIntern").text('DKK {{ number_format($data->priceVindueInterne,2,",",".") }}');
            $("#globalPriceVindueAfrensning").text('DKK {{ number_format($data->priceVindueAfrensning,2,",",".") }}');
            $("#globalPriceVindueAndre").text('DKK {{ number_format($data->priceVindueAndet,2,",",".") }}');
            //Gulv
            $(".globalPriceGulv").text('DKK {{ number_format($data->priceGulv,2,",",".") }}');
            //Hovedrengoring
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
                    $('#Start_{{ $s["callid"] }}').replaceWith('<textarea data-id="Test" id="{{ $s["callid"] }}" name="{{ $s["callid"] }}" style="width:100%;height: {{ $localHeight }}px" class="{{ $s["callid"] }}">');
                    $('.{{ $s["callid"] }}').html(LocalContent);
                    var initSample{{ $s["callid"] }} = ( function() {
                        var wysiwygareaAvailable = isWysiwygareaAvailable(),
                        isBBCodeBuiltIn = !!CKEDITOR.plugins.get( 'bbcode' );
                        return function() {
                                var editorElement = CKEDITOR.document.getById( 'editor' );
                                if ( wysiwygareaAvailable ) 
                                {
                                    CKEDITOR.replace( '{{ $s["callid"] }}',  
                                    {
                                        toolbar: [
                                            { name: 'document', groups: [ 'mode', 'document', 'doctools' ], items: [ 'Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates' ] },
                                            { name: 'clipboard', groups: [ 'clipboard', 'undo' ], items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
                                            { name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ], items: [ 'Find', 'Replace', '-', 'SelectAll', '-', 'Scayt' ] },
                                            
                                            '/',
                                            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat' ] },
                                            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl' ] },
                                            { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
                                            { name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'PageBreak'] },
                                            '/',
                                            { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
                                            { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
                                            { name: 'tools', items: [  'ShowBlocks' ] },
                                            { name: 'others', items: [ '-' ] },
                                            { name: 'about', items: [ 'About' ] }
                                        ]
                                    });
                                }
                        };

                        function isWysiwygareaAvailable() 
                        {
                            // If in development mode, then the wysiwygarea must be available.
                            // Split REV into two strings so builder does not replace it :D.
                            if ( CKEDITOR.revision == ( '%RE' + 'V%' ) ) 
                            {
                                return true;
                            }

                            return !!CKEDITOR.plugins.get( 'wysiwygarea' );
                        }

                    } )();
                    initSample{{ $s["callid"] }}();
                @endif
            @endforeach
            if ($(window).width() <= 1024) 
            {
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
            if(new_temp=='1')
            {
                $("#footer_custom_desing").show();
            }
        }
        else
        {
            $("#footer_custom_desing").hide();
        }
    });
    initSample();

    $('#submit').click(function() 
    {
        $('#submit_loader').show();
    });

    $(document).ready(function () {  
        //Find all image input inside 'ContainerToolbar' class     
        $('#skabelon img').each(function () 
        {  
            var src = $(this).attr('src'); 
            var tarr = src.split('/');      
            var file = tarr[tarr.length-1]; 
            if(file=='bg_right.png')
            {
                $(this).attr('width','160');
            }
            else if(file=='kaviltet.png')
            {
                $(this).attr('width','160');
            }
            else if(file=='bg_right.png')
            {
                $(this).attr('width','160');
            }
            else if(file=='miljo.png')
            {
                $(this).attr('width','160');
            }
            else if(file=='persoanl.png')
            { 
                $(this).attr('width','160');
            }
            else if(file=='bg_right.png')
            {
                $(this).attr('width','160');
            }
            else
            {


            }               
                         
        });  
        // span replace with div
        // $('#skabelon span').each(function () {
        //     var span_id = $(this).attr('id');
        //     var span_style = '';
        //     var span_html = '';
        //
        //      if($(this).attr('id'))
        //      {
        //
        //         if($(this).attr('style'))
        //         {
        //             span_style = $(this).attr('style');
        //
        //         }
        //         span_html = $(this).html();
        //         var $span = $(this);
        //         $span.replaceWith(function () {
        //             return $('<span/>', {
        //                 id: span_id,
        //                 css: span_style,
        //                 html: span_html
        //             });
        //         });
        //      }
        //
        //
        // });
        // Strong tag to div
        $('#skabelon strong').each(function () 
            {
                var strong_id = $(this).attr('id');
                var strong_style = '';
                var strong_html = '';
            
                if($(this).attr('id'))
                {
                    if($(this).attr('style'))
                    {
                        strong_style = $(this).attr('style');

                    }      
                    strong_html = $(this).html();
                    var $strong = $(this);
                    $strong.replaceWith(function () 
                        {
                            return $('<span/>', {
                                                    id: strong_id,
                                                    style: strong_style+'; font-weight:bold;',
                                                    html: strong_html
                                                });
                        });
                }
                else
                {
            
                    if($(this).attr('style'))
                    {
                        strong_style = $(this).attr('style');
                    }
                    strong_html = $(this).html();
                    var $strong = $(this);
                    $strong.replaceWith(function () 
                        {
                            return $('<span/>', {
                                id: strong_id,
                                style: strong_style+'; font-weight:bold;',
                                html: strong_html
                            });
                        });
                }

            
            });
        // P to div
        $('#skabelon p').each(function () 
            {
                var para_id = $(this).attr('id');
                var para_style = '';
                var para_html = '';
            
                if($(this).attr('id'))
                {
            
                    if($(this).attr('style'))
                    {
                        para_style = $(this).attr('style');
                    }
                    para_html = $(this).html();
                    var $para = $(this);
                    $para.replaceWith(function () 
                        {
                            return $('<div/>', {
                                id: para_id,
                                style: para_style,
                                html: para_html
                            });
                        });
                }
            });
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

       <script type="text/javascript">

    function singlePDFGen(){
        var header = CKEDITOR.instances['contentHeader'].getData();
         var footer = CKEDITOR.instances['contentFooter'].getData();
         $("#genloading").show();
         var body = "";
         var check = true;

        $("textarea").each(function() {
        if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
         {
         body = CKEDITOR.instances[$(this).attr('id')].getData();
        }
       });
                   var sendContent = "";
                   if ($("#header").is(":visible"))
                    {
                       sendContent += header;
                       check = false;
                    }
                    sendContent += body;

                    if ($("#footer").is(":visible"))
                    {
                       sendContent += footer;
                       check = false;
                    }
                   
        // $("#singleContent").val(body);
        // $("#contentType").val((check) ? 1 : 0);
        // $("#singlePDFForm").submit();

          $.post("{{ secure_url('/pdfsigview') }}",
          {
            singleContent: body,
            tilbutID: "{{ $tilbud->id }}",
            cmpID: "{{ $fetchCompany->id }}",
            _token: "{{ csrf_token() }}",
          },
          function(data, status){
            var js = JSON.parse(data);
            if(js.status == '1'){
              var strWindowFeatures = "menubar=yes,location=yes,resizable=yes,scrollbars=yes,status=yes";
            windowObjectReference = window.open("{{ secure_url('/') }}/"+js.url, "PDF Preview", strWindowFeatures, "_blank"); 
              $("#genloading").hide(); 
            }
          });

}

  </script>   
  
@endsection
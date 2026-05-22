@extends('layouts.oldtemplatetilbudpopup')
@section('content')

@php
$randomDate = new DateTime();
$sliderBreak = 0;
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
    
    $hyphen      = ' ';
        $conjunction = 'og';
        $separator   = ' ';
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
                $string = $dictionary[$number].' ';
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
        if ($units) {
                    $string = $hyphen . $dictionary[$units].' og ';
                }
                $string .= $dictionary[$tens].' ';
                
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100].' ';
                if ($remainder) {
                    $string .= $conjunction .''. convert_number_to_words($remainder);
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
        
        if (null !== $fraction && is_numeric($fraction) && $fraction > 0 ) {
            $string .= $decimal;
            $words = array();
            foreach (str_split(rtrim((string) $fraction, '0')) as $number) {
                $words[] = $dictionary[$number];
            }
   //          echo "<pre>";
   //          echo $string;
   //          print_r($words);
            // echo "</pre>";            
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
if(isset($ptype) && $ptype == 'C')
{
    $tilbud = DB::table('tilbud_temp')
                ->where('company_id','=',$fetchCompany->id)
                ->where('id','=',$id)
                ->first();
    // echo "<pre>";

    // print_r($tilbud);
    // echo "</pre>";
    // die();
    $lokalerTotal_db = DB::table('tilbud_details')
                ->where('tilbud_temp_id','=', $tilbud->id)
                ->orderBy('row_index', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();
                // ->where('row_key','<>', 'lokaltid')
}   
else 
{
    $tilbud = DB::table('tilbud_foredit')
                ->where('company_id','=',$fetchCompany->id)
                ->where('foredit_id','=', @$foredit_id)
                ->where('id','=',$id)
                ->first();
    $lokalerTotal_db = DB::table('tilbud_details_foredit')
                ->where('foredit_id','=', @$foredit_id)
                ->where('tilbud_id','=', $tilbud->id)
                ->orderBy('row_index', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();
                // ->where('row_key','<>', 'lokaltid')
} 

// if(isset($tilbud->tilbudsData))
// {
    // $data = json_decode($tilbud->tilbudsData);
    $data = $tilbud;
// }
// else
// {
//     $data = [];    
// }

// echo "<pre>";
// print_r($data);
// echo "</pre>";
// die();
$new_tilbud_number = @$tilbud->tilbud_number;

$kunde = $kundeAtts= array();
    
if(isset($ptype) && $ptype == 'C')
{
//     echo "<pre>";

// print_r(@$tilbud->kundeid);
// echo "</pre>";
// die();
    $kunde_count = DB::table('kunder_temp')
                ->where('company_id','=',$fetchCompany->id)
                ->where('id','=',@$tilbud->kundeid)
                ->count();
    if($kunde_count > 0)
    {
        $kunde = DB::table('kunder_temp')
                    ->where('company_id','=',$fetchCompany->id)
                    ->where('id','=',@$tilbud->kundeid)
                    ->first();
        if(isset($kunde))
        {
            $kundeAtts = DB::table('kunder_kontaktperson_temp')
                            ->where('kunde_id','=',@$kunde->id)
                            ->orderby('id','ASC')
                            ->get();
        }
    }
    else 
    {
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
    }
}
else 
{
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
            if(isset($ptype) && $ptype == 'C')
            {
                $kundeAtt_counter= DB::table('kunder_kontaktperson_temp')
                                ->where('id','=',$value->id)
                                ->orderby('id','ASC')
                                ->count();
                if($kundeAtt_counter <= 0)
                {
                    $kundeAtt = DB::table('kunder_kontaktperson')
                                ->where('id','=',$value->id)
                                ->orderby('id','ASC')
                                ->first();
                }
                else
                {
                    $kundeAtt = DB::table('kunder_kontaktperson_temp')
                                    ->where('id','=',$value->id)
                                    ->orderby('id','ASC')
                                    ->first();
                }
            }
            else 
            {
                $kundeAtt = DB::table('kunder_kontaktperson')
                                ->where('id','=',$value->id)
                                ->orderby('id','ASC')
                                ->first();
            }
            break;
        }
    }
}

if($default==0 && count((array)$kundeAtts)>0)
{
    if(isset($ptype) && $ptype == 'C')
    {
        $kundeAtt_counter = DB::table('kunder_kontaktperson_temp')
                    ->where('kunde_id','=',$kunde->id)
                    ->orderby('id','ASC')
                    ->count();
        if($kundeAtt_counter <= 0)
        {
            $kundeAtt = DB::table('kunder_kontaktperson')
                    ->where('kunde_id','=',$kunde->id)
                    ->orderby('id','ASC')
                    ->first();
        }
        else
        {
            $kundeAtt = DB::table('kunder_kontaktperson_temp')
                        ->where('kunde_id','=',$kunde->id)
                        ->orderby('id','ASC')
                        ->first();
        }
    }
    else 
    {
        $kundeAtt = DB::table('kunder_kontaktperson')
                    ->where('kunde_id','=',$kunde->id)
                    ->orderby('id','ASC')
                    ->first();   
    }
}
    
$koder = array(175 => '0xx',
                112 => '001',
                113 => '002',
                114 => '003',
                115 => '004',
                116 => '005',
                117 => '006',
                118 => '007',
                119 => '010',
                120 => '011',
                121 => '012',
                122 => '013',
                123 => '014',
                124 => '015',
                125 => '016',
                126 => '017',
                127 => '020',
                128 => '021',
                129 => '022',
                130 => '023',
                131 => '024',
                132 => '025',
                133 => '026',
                134 => '027',
                135 => '030',
                136 => '031',
                137 => '032',
                138 => '033',
                139 => '034',
                140 => '035',
                141 => '036',
                142 => '037',
                143 => '040',
                144 => '041',
                145 => '042',
                146 => '043',
                147 => '044',
                148 => '045',
                149 => '046',
                150 => '047',
                151 => '050',
                152 => '051',
                153 => '052',
                154 => '053',
                155 => '054',
                156 => '055',
                157 => '056',
                158 => '057',
                159 => '060',
                160 => '061',
                161 => '062',
                162 => '063',
                163 => '064',
                164 => '065',
                165 => '066',
                166 => '067',
                167 => '070',
                168 => '071',
                169 => '072',
                170 => '073',
                171 => '074',
                172 => '075',
                173 => '076',
                174 => '077',
                0 => '110',
                1 => '111',
                2 => '210',
                3 => '211',
                4 => '220',
                5 => '221',
                6 => '222',
                7 => '310',
                8 => '311',
                9 => '320',
                10 => '321',
                11 => '322',
                12 => '330',
                13 => '331',
                14 => '332',
                15 => '333',
                16 => '410',
                17 => '411',
                18 => '420',
                19 => '421',
                20 => '422',
                21 => '430',
                22 => '431',
                23 => '432',
                24 => '433',
                25 => '440',
                26 => '441',
                27 => '442',
                28 => '443',
                29 => '444',
                30 => '510',
                31 => '511',
                32 => '520',
                33 => '521',
                34 => '522',
                35 => '530',
                36 => '531',
                37 => '532',
                38 => '533',
                39 => '540',
                40 => '541',
                41 => '542',
                42 => '543',
                43 => '544',
                44 => '550',
                45 => '551',
                46 => '552',
                47 => '553',
                48 => '554',
                49 => '555',
                50 => '610',
                51 => '611',
                52 => '620',
                53 => '621',
                54 => '622',
                55 => '630',
                56 => '631',
                57 => '632',
                58 => '633',
                59 => '640',
                60 => '641',
                61 => '642',
                62 => '643',
                63 => '644',
                64 => '650',
                65 => '651',
                66 => '652',
                67 => '653',
                68 => '654',
                69 => '655',
                70 => '660',
                71 => '661',
                72 => '662',
                73 => '663',
                74 => '664',
                75 => '665',
                76 => '666',
                77 => '710',
                78 => '711',
                79 => '720',
                80 => '721',
                81 => '722',
                82 => '730',
                83 => '731',
                84 => '732',
                85 => '733',
                86 => '740',
                87 => '741',
                88 => '742',
                89 => '743',
                90 => '744',
                91 => '750',
                92 => '751',
                93 => '752',
                94 => '753',
                95 => '754',
                96 => '755',
                97 => '760',
                98 => '761',
                99 => '762',
                100 => '763',
                101 => '764',
                102 => '765',
                103 => '766',
                104 => '770',
                105 => '771',
                106 => '772',
                107 => '773',
                108 => '774',
                109 => '775',
                110 => '776',
                111 => '777');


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
if(isset($ptype) && $ptype == 'C')
{
    $skabelon = DB::table('skabeloner_temp')
                ->where('titel','=',@$tilbud->id)
                ->where('company_id','=',@$fetchCompany->id)
                ->orderby('id','ASC')
                ->first();
                // echo 'if <br>';
}
else 
{
    //echo $tilbud->id.' ==== '.@$fetchCompany->id.' ====== '.@$foredit_id;
    //die();
    // echo 'Else <br>';
    $skabelon = DB::table('skabeloner_foredit')
                ->where('titel','=',@$tilbud->id)
                ->where('company_id','=',@$fetchCompany->id)
                ->where('foredit_id','=',@$foredit_id)
                ->orderby('id','DESC')
                ->first();
}
//echo "<pre>";
//print_r($skabelon->indhold);
//echo "</pre>";
//die();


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

if(@$skabelon->relation!=3 && @$skabelon->relation!=4 && @$skabelon->relation!=5 && @$skabelon->relation!=6 && @$skabelon->relation!=7 && @$skabelon->relation!=8 && @$skabelon->relation!=9 && @$skabelon->relation!=10)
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==4)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';

    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    if (strlen($kontaktcompany) > 31)
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '<br>&nbsp;';
        $replace[] = $kontaktcompanyspace;    
    }
    else
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '&nbsp;';
        $replace[] = $kontaktcompanyspace;
    }
    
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==5)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';

    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    if (strlen($kontaktcompany) > 31)
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '<br>&nbsp;';
        $replace[] = $kontaktcompanyspace;    
    }
    else
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '&nbsp;';
        $replace[] = $kontaktcompanyspace;
    }
    
    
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==6)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';

    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    if (strlen($kontaktcompany) > 31)
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '<br>&nbsp;';
        $replace[] = $kontaktcompanyspace;    
    }
    else
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '&nbsp;';
        $replace[] = $kontaktcompanyspace;
    }
    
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==7)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';
    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    // if (strlen($kontaktcompany) > 31)
    // {
        // $search[] = '[[Kontaktcompanyspace]]';

        // $kontaktcompanyspace = '<span id="kontaktcompanyspace"><br>&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;    
    // }
    // else
    // {  
        // $search[] = '[[Kontaktcompanyspace]]';
        // $kontaktcompanyspace = '<span id="kontaktcompanyspace">&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;
    // }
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==8)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';
    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    // if (strlen($kontaktcompany) > 31)
    // {
        // $search[] = '[[Kontaktcompanyspace]]';

        // $kontaktcompanyspace = '<span id="kontaktcompanyspace"><br>&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;    
    // }
    // else
    // {  
        // $search[] = '[[Kontaktcompanyspace]]';
        // $kontaktcompanyspace = '<span id="kontaktcompanyspace">&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;
    // }
    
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==9)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';
    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    // if (strlen($kontaktcompany) > 31)
    // {
        // $search[] = '[[Kontaktcompanyspace]]';

        // $kontaktcompanyspace = '<span id="kontaktcompanyspace"><br>&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;    
    // }
    // else
    // {  
        // $search[] = '[[Kontaktcompanyspace]]';
        // $kontaktcompanyspace = '<span id="kontaktcompanyspace">&nbsp;</span>';
        // $replace[] = $kontaktcompanyspace;
    // }
    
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
else if(@$skabelon->relation!=3 && @$skabelon->relation==10)
{

    $search[] = '[[Virksomhed]]';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $virksomhedHeader = isset($kunde->navn)?$kunde->navn:'';

    $search[] = '{KUNDE}';
    $replace[] = isset($kunde->navn)?trim($kunde->navn):'';
    $kundeName = isset($kunde->navn)?$kunde->navn:'';

    // $search[] = '[[Kontaktcompany]]';
    $kontaktcompany = isset($kunde->navn)?trim($kunde->navn):'';
    $kontaktcompany = htmlentities($kontaktcompany);
    // $replace[] = $kontaktcompany;
    if (strlen($kontaktcompany) > 31)
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '<br>&nbsp;';
        $replace[] = $kontaktcompanyspace;    
    }
    else
    {
        $search[] = '[[Kontaktcompanyspace]]';
        $kontaktcompanyspace = '&nbsp;';
        $replace[] = $kontaktcompanyspace;
    }
    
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

$skabelon_inhold = DB::table('skabeloner')
                ->where('skabeloner.id','=',@$tilbud->skabelon)
                ->first();  
$breakdown = str_replace(@$search,@$replace,@$skabelon->indhold);  
$breakdown_remove_dropdown = str_replace(@$search,@$replace,@$skabelon_inhold->indhold);
 
if(isset($breakdown))
{
    $breakdown=json_decode($breakdown);
}
else {

}
if(isset($breakdown_remove_dropdown))
{
    $breakdown_remove_dropdown=json_decode($breakdown_remove_dropdown);   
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
if($breakdown_remove_dropdown == null)
{
    if(isset($skabelon_inhold->indhold))
    {
        json_decode( $skabelon_inhold->indhold, true, 9 );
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

if($skabelon->type!='3' && $skabelon->type!='4' && $skabelon->type!='5' && $skabelon->type!='6' && $skabelon->type!='7' && $skabelon->type!='8' && $skabelon->type!='9' && $skabelon->type!='10')
{
    if($custom_template) 
    {
    // print_r($data->dokumenterSorted_cus); exit;
        foreach(explode(",",$data->dokumenterSorted_cus) as $d)
        {


            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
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

                    if(!empty($data->extraHoved))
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

            if(!empty($data->extraHoved))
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

            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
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

                    if(!empty($data->extraHoved))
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

            if(!empty($data->extraHoved))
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
else if($skabelon->type=='4')
{
 
    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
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

                  if(!empty($data->extraHoved))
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

          if(!empty($data->extraHoved))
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
else if($skabelon->type=='5')
{

    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    // echo 'dokumenterSorted_cus_smp_new'
    // echo "<pre>";
    // print_r($data->dokumenterSorted_cus_smp_new);
    // echo "</pre>";
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
                    if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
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

                  if(!empty($data->extraHoved))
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

          if(!empty($data->extraHoved))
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
    //echo "<pre>";
    //print_r($sider);
    //echo "</pre>";
    //die();

}
else if($skabelon->type=='6')
{

    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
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

                  if(!empty($data->extraHoved))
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

          if(!empty($data->extraHoved))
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
else if($skabelon->type=='7')
{

    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
                    if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
                    if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                    if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                    if(substr($d, 5) == 'personal') { $n = 'Personale'; }
                    if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
                    if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }
                    if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
                    if(substr($d, 5) == 'hovedrengøring') { $n = 'Hovedrengøring'; }


              $sider[] = array(
                      'id' => substr($d, 5),
                      'callid' => 'content'.ucfirst(substr($d, 5)),
                      'type' => $d[0],
                      'navn' => $n
              );

              $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

             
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
     
}
else if($skabelon->type=='8')
{    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
                    if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
                    if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                    if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                    if(substr($d, 5) == 'personal') { $n = 'Personale'; }
                    if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
                    if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }
                    if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
                    if(substr($d, 5) == 'hoved') { $n = 'Hovedrengøring'; }


              $sider[] = array(
                      'id' => substr($d, 5),
                      'callid' => 'content'.ucfirst(substr($d, 5)),
                      'type' => $d[0],
                      'navn' => $n
              );

              $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

             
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
} 
else if($skabelon->type=='9')
{    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            {

                    if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                    if(substr($d, 5) == 'index') { $n = 'Index'; }
                    if(substr($d, 5) == 'intro') { $n = 'Intro'; }
                    if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                    if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                    if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                    if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
                    if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
                    if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                    if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                    if(substr($d, 5) == 'personal') { $n = 'Personale'; }
                    if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
                    if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }
                    if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
                    if(substr($d, 5) == 'hoved') { $n = 'Hovedrengøring'; }


              $sider[] = array(
                      'id' => substr($d, 5),
                      'callid' => 'content'.ucfirst(substr($d, 5)),
                      'type' => $d[0],
                      'navn' => $n
              );

              $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

             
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
}
else if($skabelon->type=='10')
{
    $lokalerTotal = $lokalerTotal2 = array();
            foreach($lokalerTotal_db as $i=>$l2)
            {
                $lokalerTotal[$i]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse));
                $lokalerTotal[$i]["lokalebetegnelse_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse_trans));
                $lokalerTotal[$i]["kvm"] = number_format($l2->kvm,2,",",".");
                $lokalerTotal[$i]["hverdag"] = $l2->hverdag;
                $lokalerTotal[$i]["floortypecode"] = $l2->floortype.'.'.$l2->floorcode;
                $lokalerTotal[$i]["bemaerkning"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning));
                $lokalerTotal[$i]["bemaerkning_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning_trans));
                $lokalerTotal[$i]["sideskift_val"] = $l2->sideskift_val;
            }
            
        
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
        // Check if the document type is 's'
        if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
        {
            $doc_id = substr($d, 5); // Store the document ID for cleaner code
            $n = ''; // Initialize $n

            // --- Document Name Mappings ---
            if($doc_id == 'forside') { $n = 'Forside'; }
            if($doc_id == 'index') { $n = 'Index'; }
            if($doc_id == 'intro') { $n = 'Intro'; }
            if($doc_id == 'profil') { $n = 'Profil'; }
            if($doc_id == 'hotline2') { $n = 'Økonomi'; }
            
            if($doc_id == 'rengoring') { $n = 'Kundecenter'; }
            if($doc_id == 'servicecenter') { $n = 'Servicecenter'; }
            
            // --- Document to insert after: Hotline ---
            if($doc_id == 'hotline') { $n = 'Hotline'; }
            if($doc_id == 'nservice') { $n = 'Serviceplan'; }

            
            if($doc_id == 'hotline3') { $n = 'Serviceplan, Haveservice'; }
            if($doc_id == 'serviceplanejendomsservice') { $n = 'Serviceplan, Ejendomsservice'; }
            if($doc_id == 'serviceplanvintertjeneste') { $n = 'Serviceplan, Vintertjeneste'; }
            if($doc_id == 'serviceaftalefacility') { $n = 'Service Aftale'; }
            if($doc_id == 'kviltest') { $n = 'Kvalitet'; }
            if($doc_id == 'miljo') { $n = 'Miljø'; }
            if($doc_id == 'personal') { $n = 'Personale'; }
            if($doc_id == 'ydelser') { $n = 'Ydelser'; }
           
            if($doc_id == 'vinduespolering') { $n = 'Vinduespolering'; }
            if($doc_id == 'gulv') { $n = 'Gulv'; }
            if($doc_id == 'hovedrengøring') { $n = 'Hovedrengøring'; }


            // --- 1. Push the current document entry (e.g., Hotline) ---
            $sider[] = array(
                'id' => $doc_id,
                'callid' => 'content'.ucfirst($doc_id),
                'type' => $d[0],
                'navn' => $n
            );

            $tjeckSider[] = 'content'.ucfirst($doc_id);


         
  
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

                if(!empty($data->extraHoved))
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

          if(!empty($data->extraHoved))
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
    // For New Template Rengo
    //  echo $data->dokumenterSorted_cus_smp_new;
    foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
            if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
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

                  if(!empty($data->extraHoved))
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

          if(!empty($data->extraHoved))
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

    $lokalerTotal = $lokalerTotal2 = array();
    foreach($lokalerTotal_db as $i=>$l2)
    {
        $lokalerTotal[$i]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse));
        $lokalerTotal[$i]["lokalebetegnelse_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse_trans));
        $lokalerTotal[$i]["kvm"] = number_format($l2->kvm,2,",",".");
        $lokalerTotal[$i]["hverdag"] = $l2->hverdag;
        $lokalerTotal[$i]["floortypecode"] = $l2->floortype.'.'.$l2->floorcode;
        $lokalerTotal[$i]["bemaerkning"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning));
        $lokalerTotal[$i]["bemaerkning_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning_trans));
        $lokalerTotal[$i]["sideskift_val"] = $l2->sideskift_val;
    }
    // die();
    $start = 0;
    // foreach($data->lokalebetegnelse as $l)
    // {
    //     $lokalerTotal[$start]["lokalebetegnelse"] = $l;
    //     $start++;
    // }

    // $start = 0;
    // foreach($data->kvm as $l)
    // {
    //     $lokalerTotal[$start]["kvm"] = $l;
    //     $start++;
    // }
    
    // $start = 0;
    // foreach($data->hverdag as $l)
    // {
    //     $lokalerTotal[$start]["hverdag"] = $l;
    //     $start++;
    // }
    
    // $start = 0;
    // if(isset($data->floortype)){
    //     foreach($data->floortype as $fRowIndex => $l)
    //     {
    //         $lokalerTotal[$start]["floortypecode"] = $l . (isset($data->floorcode->$fRowIndex) ? ('.'.$data->floorcode->$fRowIndex) : '');
    //         $start++;
    //     }
    // }
    
    // $start = 0;
    // foreach($data->bemaerkning as $l)
    // {
    //     $lokalerTotal[$start]["bemaerkning"] = $l;
    //     $start++;
    // }

    // $start = 0;
    // if(isset($data->bemaerkning_trans))
    // {
    //     foreach($data->bemaerkning_trans as $l)
    //     {
    //         $lokalerTotal[$start]["bemaerkning_trans"] = '';
    //         $lokalerTotal[$start]["bemaerkning_trans"] = str_replace("'", "`", $l);
    //         $start++;
    //     }
    // }

    // $start = 0;
    // if(isset($data->lokalebetegnelse_trans))
    // {
    //     foreach($data->lokalebetegnelse_trans as $l)
    //     {
    //         $lokalerTotal[$start]["lokalebetegnelse_trans"] = '';
    //         $lokalerTotal[$start]["lokalebetegnelse_trans"] = str_replace("'", "`", $l);
    //         $start++;
    //     }
    // }

    // $start = 0;
    // if(isset($data->sideskift_val))
    // {
    //     foreach($data->sideskift_val as $l)
    //     {
    //         $lokalerTotal[$start]["sideskift_val"] = '';
    //         $lokalerTotal[$start]["sideskift_val"] = $l;
    //         $start++;
    //     }
    // }
    // echo "<pre>";
    // print_r($lokalerTotal);
    // echo "/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////";
    // print_r($lokalerTotal2);
    // echo "</pre>";
    // die();
  
    $first = 0;
    $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';


    $first = 0;
    $docList = '<span style="font-family: arial, helvetica, sans-serif; font-size: small;" ><ul style="font-family: Arial; font-size: 14px; line-height: 16px; margin-left: 110px">';
if($skabelon->relation!=3 && $skabelon->relation!=4 && $skabelon->relation!=5 && $skabelon->relation!=6 && $skabelon->relation!=7 && $skabelon->relation!=8 && $skabelon->relation!=9 && $skabelon->relation!=10)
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
         
            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </b></div></td>';

            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


            $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
        // if($data->need_lokalekode_val == 0)
        // {
            $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';
        // }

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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomsList .= '<td style="border-bottom: 1px solid #9cc007;font-family: Calibri; font-size: 8pt; border-right: 1px solid #9cc007; text-align:center"><span style="font-family: Calibri; font-size: 12px; ">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</span></td>';
        // }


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

                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Standard rengøring<br> per uge </span></b></div></td>';

                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-right:.5px solid #9cc007; border-bottom:1px solid #9cc007; font-family: Calibri;font-size: 8pt "><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative;  margin: 0 -27px; left: 0px; top: 0px;"  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig gulv <br>rengøring per uge </span></b></div></td>';


                    $roomsList .= '<td style=" background: #F0F0F0; border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    
                    // if($data->need_lokalekode_val == 0)
                    // {
                        $roomsList .= '<td style="border-top:1px solid #9cc007; border-bottom:1px solid #9cc007; border-right:.5px solid #9cc007; font-family: Calibri; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px; "  ><b><span style="font-family: Calibri; font-size: 11px;text-align: center;">Lokalekode</span></b></div></td>';
                    // }

                    $roomsList .= '<td style="border-bottom: 1px solid #9cc007;  border-top: 1px solid #9cc007; border-right: 1px solid #9cc007;width:150px;  text-align: center"><b><span style="font-family: Calibri; font-size: 11px;">Bemærkning</span></b></td>';
                    $roomsList.='</tr>';
                }

                $roomListTest = 0;
            }
        }


        $total_rows=$term_loop*@$one_page_row;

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

        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: verdana; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align: center; color: #000000;">Areal</b></span></div></td>';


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
        // if($data->need_lokalekode_val == 0)
        // {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family:Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;text-align: center;background: #FFFFFF"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">' . strtoupper($lokalerTotal[$i]["floortypecode"]) . '</b></span></td>';
        // }
        
        if($data->need_lokalekode_val == 0)
        {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px "><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">&nbsp;' . $lokalerTotal[$i]["kvm"] . '</span></td>';
        }
        else 
        {
            $clientList .= '<td style="border-bottom: 1px solid #FF0000;font-family: Verdana,Geneva,sans-serif; font-size: 9pt; border-right: 1px solid #FF0000;padding-left:7px "><span style="font-family: Verdana,Geneva,sans-serif; font-size: 9pt;">&nbsp;</span></td>';    
        }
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

                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt; width:70px !important"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Standard rengøring<br> per uge </span></b></div></td>';

                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    // if($data->need_lokalekode_val == 0)
                    // {
                        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Lokalekode</span></b></div></td>';
                    // }
                    // 26-04-2022
                    // if($data->need_lokalekode_val == 0)
                    // {
                        $clientList .= '<td style="border-top:1px solid #FF0000; border-bottom:1px solid #FF0000; border-right:1px solid #FF0000; font-family: Verdana,Geneva,sans-serif; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px;text-align:center; color: #000000;">Areal</span></b></div></td>';
                    // }

                    $clientList .='<td style="border-top: 1px solid #FF0000;  border-bottom: 1px solid #FF0000; border-right:1px solid #FF0000; width:150px;  max-width:150px; text-align:center"><b><span style="font-family: Verdana,Geneva,sans-serif; font-size: 10px; ">Bemærkninger</span></b></td>';
                    $clientList.='</tr>';

                }

                $roomListTst = 0;
            }
        }

        $total_rows=$term_loop*@$one_page_row;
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

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Standard rengøring<br> per uge </span></b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig gulv <br>rengøring per uge </span></b></div></td>';

        $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Grundig inventar<br>rengøring per uge</span></b></div></td>';
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Lokalekode</span></b></div></td>';
        // }
        // 26-04-2022
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align:center;color:#000000">Areal</span></b></div></td>';
        // }


        $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px; font-family: Arial; font-size: 12px; text-align:center; text-align:center;"><b><span style="color:#000000;font-family: Calibri; font-size: 12px; ">Bemærkning</span></b></td>';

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
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:69px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . (isset($lokalerTotal[$i]["floortypecode"])?strtoupper($lokalerTotal[$i]["floortypecode"]):'') . '</span></td>';
            // }
            if($data->need_lokalekode_val == 0)
            {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:60px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">' . $lokalerTotal[$i]["kvm"] . '</span></td>';
            }
            else 
            {
                $roomList .= '<td style="border-bottom: 1px solid #666666;width:60px;font-family: Arial; font-size: 11px; border-right: 1px solid #666666; padding: 8px; text-align:center; color:#000000"><span style="font-family: Arial; font-size: 12px;color:#000000">&nbsp;</span></td>';    
            }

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
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px;left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Standard rengøring<br> per uge </span></b></div></td>';
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Grundig gulv <br>rengøring per uge </span></b></div></td>';
                    
                    $roomList .= '<td style="background: #f2f2f2;border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial;font-size: 8pt"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: 0px; "  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Grundig inventar<br>rengøring per uge</span></b></div></td>';
                    // if($data->need_lokalekode_val == 0)
                    // { 
                        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Lokalekode</span></b></div></td>';
                    // }
                    // 26-04-2022
                    // if($data->need_lokalekode_val == 0)
                    // {
                        $roomList .= '<td style="border-top:1px solid #666666; border-bottom:1px solid #666666; border-right:1px solid #666666; font-family: Arial; font-size: 8pt;"><div style="-webkit-transform: rotate(-90deg);-moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);position:relative; margin: 0 -27px; left: 0px; top: -14px;"  ><b><span style="font-family: Calibri; font-size: 12px;text-align: center; color:#000000;">Areal</span></b></div></td>';
                    // }
                    
                    
                    $roomList .='<td style="border-top: 1px solid #666666;  border-bottom: 1px solid #666666; border-right:1px solid #666666; width:150px;text-align:center; "><b><span style="font-family: Calibri; font-size: 8pt;  color:#000000">Bemærkning</span></b></td>';
                    
                    $roomList.='</tr>';
                }
        
            }
        }
        // echo "Imran ======== ".$one_page_row."<br>";
        $total_rows=$term_loop*@$one_page_row;
        $rows_print=count($lokalerTotal)-1;
        $empty_rows=$total_rows-$rows_print;


        $roomList .= '</table>';  
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==4) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';

    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
    
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';


    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';

    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';

 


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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==5) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';
    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';

 



    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';


    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';
    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px;"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
 

            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';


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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==6) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';
    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
  
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';

   
    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';
    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px;"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==7) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';
    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
  
 
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';



    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';

   
    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';
    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px;"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==8) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';
    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
  
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';

   
    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';
    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px;"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==9) 
{
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';
    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
  
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';
    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';
    $roomList.='</td>';
    $roomList.='</tr>';
    $roomList.='</table>';
    $roomList.='</div>';
    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px;"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';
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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else if($skabelon->relation!=3 && $skabelon->relation==10) 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';

    $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:16px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
    
    $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';




    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">På denne side kan du se, </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hvilke rengøringsprofiler </span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver enkelt lokalekategori</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">er blevet forsynet med.</span><br>';


    $roomList.='<div style="height:8px"></div><span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">Endvidere fremgår areal for</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">hver lokalekategori samt</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">bemærkninger, hvis det er</span><br>';
    $roomList.='<span style="padding-left:0;font-family: Gothambook; font-size:9px; color:#7b7c7e;">relevant for vurderingen af<br>tilbuddet.</span><br>';


    $roomList.='</td>';
    $roomList.='</tr>';
            

    $roomList.='</table>';
    $roomList.='</div>';

    $roomList.='</td>';

    $roomList.='<td  style="vertical-align:top" >';
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:60px;color: #000000;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook; font-size:16px"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="margin: 0px; padding: 0px; display: inline-block; width: 100%; height: 890px;">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" style="width:150px;line-height:14px;">';
            $roomList .=                  '<tbody>';
            $roomList .=                     '<tr>';
            $roomList .=                        '<td>';
            $roomList.='<div style="padding-top:77px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Serviceplan</span><div style="height:9px"></div>';

 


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
            $roomList .=            '</div>';
            $roomList .=            '</td>';
            $roomList .=            '<td style="vertical-align:top">';
            $roomList .=               '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; padding-top:85px; width:100%"><tbody>';
            $roomList .=            '<tr>';
            $roomList .=            '<td style="height:250px; vertical-align:top">';
            $roomList .=            '<table border="0" class="loka" cellpadding="0" cellspacing="0" style="width:90%;line-height:12px;">';  
            $roomList .='<tbody>';

            $roomList.='<tr>';
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
else 
{
    
    $roomList='<table width="700px" cellpadding="0" cellspacing="0" border="0" >';
    $roomList.='<tr>';

    $roomList.='<td style="width:160px; border-right:.5px solid #9cc007; vertical-align:top;"  >';

    $roomList.='<table  cellpadding="0" cellspacing="0" border="0" style="width:160px; line-height:14px;padding-top:65px;">';
    $roomList.='<tr>';
    $roomList.='<td>';
    $roomList.='<div style="padding-top:15px; height:800px">';
     $roomList .= '<span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Service</span><div style="height:9px"></div>';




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
    
    $roomList .= '<table border="0" cellpadding="0" cellspacing="0" class="loka" style="padding-left:20px; width:100%;padding-top:63px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    $roomList.='<td style="height:250px; vertical-align:top">';
    $roomList.='<span><span style="font-family:Gothambook"><span style="font-family:Gothambold">Lokalefortegnelse</span>&nbsp;<span style="font-family:Gothambold;color:#7c7b7e;font-size:14px">Room listing</span></span><br><br>';

    $roomList.='<table border="0" cellpadding="0" cellspacing="0" class="loka" style="width:90%;line-height:12px;">';
    $roomList .='<tbody>';
    $roomList.='<tr>';
    // 26-04-2022
    // if($data->need_lokalekode_val == 0)
    // {
        $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
    // }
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
        // if($data->need_lokalekode_val == 0)
        // {
            $roomList .= '<td style="border-bottom:1px solid #9cc007;height:00px; vertical-align:top;"><div style="padding:5px 0px 2px 5px"><span style="font-family:Gothambook"><span style="font-size:10px;font-family:Gothambook;">#' . ltrim(strtoupper($lokalerTotal[$i]["floortypecode"]), ".") . '</span></div></td>';
        // }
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
            $roomList.='<div style="padding-top:77px;height:800px;"><span id="serviceplan-counter" style="font-family: Gothambold; font-size:16px; color:#bfc0c2;">{{COUNTER}}<span><span style="color:#9cc007"> |</span>&nbsp;Service</span><div style="height:9px"></div>';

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
            // if($data->need_lokalekode_val == 0)
            // {
                $roomList .='<td style="background-color:#9cc007; width:7%"><div style="padding:5px 0px 5px 5px"><span style="font-family:Gothambold;font-size:11px;color:#ffffff;">Lokale&nbsp;</span > <br><span style="color:#c5e29f;font-family:Gothambook;font-size:11px;">Area</span ></div></td>';
            // }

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
elseif($skabelon->relation==4)
{
    $stack=array('Forside','Index','Intro','Profil','Kundecenter','Økonomi','Serviceplan','Service Aftale','Kvalitet', 'Miljø','Personale','Ydelser');
}
elseif($skabelon->relation==5)
{
    $stack=array('Forside','Index','Intro','Profil','Kundecenter','Økonomi','Serviceplan','Service Aftale','Ydelser');
}
elseif($skabelon->relation==6)
{
    $stack=array('Forside','Index','Intro','Profil','Kundecenter','Økonomi','Serviceplan','Service Aftale','Kvalitet', 'Miljø','Personale','Ydelser');
}
elseif($skabelon->relation==7)
{
    $stack=array('Forside','Vinduespolering');
}
elseif($skabelon->relation==8)
{
    $stack=array('Forside','Hovedrengøring');
}
elseif($skabelon->relation==9)
{
    $stack=array('Forside','Gulv');
}
elseif($skabelon->relation==10)
{
    $stack=array('Forside','Index','Intro','Profil','Økonomi','Kundecenter','Servicecenter','Hotline','Serviceplan, Haveservice','Serviceplan, Ejendomsservice','Serviceplan, Vintertjeneste','Service Aftale','Kvalitet', 'Miljø','Personale');
}
elseif($skabelon->relation!=3 && $skabelon->relation!=4 && $skabelon->relation!=5 && $skabelon->relation!=6 && $skabelon->relation!=7 && $skabelon->relation!=8 && $skabelon->relation!=9 && $skabelon->relation!=10)
{
    $stack=array('Forside','Index','Introduktionsbrev','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');
}
else
{
    $stack=array('Forside','Index','Introduktionsbrev','Profilbrochure','Økonomi','Resumé','Service','Bilag','Service Aftale','Kvalitet', 'Miljø','Personale');
}

$contentArr=array('Vinduespolering','Gulv','Hovedrengøring');

$adding_menu = $adding_menu2 = $adding_menus = '';
if($skabelon->relation!=3 && $skabelon->relation!=4 && $skabelon->relation!=5 && $skabelon->relation!=6 && $skabelon->relation!=7 && $skabelon->relation!=8 && $skabelon->relation!=9 && $skabelon->relation!=10){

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
else if($skabelon->relation!=3 && $skabelon->relation==4)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                        
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==5)
{
    // For smp new
    $smp_v=8; 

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
                        if(strlen($pg_vinduespolering) <= 1)
                        {
                            $pg_vinduespolering_head = "<span style='padding-right:22px;'>&nbsp;</span>polering";
                        }
                        else
                        {
                            $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering"; 
                        }
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        $pg_hovedrengoring = $smp_v;
                        if(strlen($pg_hovedrengoring) <= 1)
                        {
                            $pg_hovedrengoring_head = "<span style='padding-right:21px;'>&nbsp;</span>rengøring";
                        }
                        else
                        {
                           $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring"; 
                        }
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==6)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==7)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==8)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==9)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
            }
    
        }
    
    }
}
else if($skabelon->relation!=3 && $skabelon->relation==10)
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
                        
                    }
                    
                    $adding_menu .='<tr><td style="vertical-align:top; width:11.5%;"><span style="font-family: Gothambook; font-size:13px;">'.$smp_v.'</span></td><td style="vertical-align:top"><span  style="position:relative;left:15px;font-family: Gothambook; font-size:13px;">&nbsp;'.$value['navn'].'</span></td></tr>';
                    $adding_menu2 .='<span style="font-size:12px;font-family:Gothambook;"><span style="font-size:13px;">'.$smp_v.'</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$value['navn'].'</span><br>';
                    $adding_menus .='<div><span style="font-size:12px;font-family:Gothambook;">&bull; '.$value['navn'].'</span></div>';
                    array_push($stack,$value['navn']);
                    $smp_v++;
                }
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
                        $pg_vinduespolering_head = "&nbsp; &nbsp; &nbsp;&nbsp;polering";
                    }
                    elseif($value['navn'] == 'Gulv') 
                    {
                        $pg_gulv = $smp_v;
                    }
                    elseif ($value['navn'] == 'Hovedrengøring') 
                    {
                        
                        $pg_hovedrengoring = $smp_v;
                        if($smp_v == 13 || $smp_v == 12)
                        {
                        $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp; rengøring";    
                        }
                        else
                        {
                            $pg_hovedrengoring_head = "&nbsp; &nbsp;&nbsp; &nbsp;rengøring";
                        }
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
<h2>Tilbudsdokument</h2>
@include('layouts.oldtemplate.alert')
<div id="msg"></div>

@if(count($sider) > 0)

 <!-- onclick="singlePDFGen()" -->
    
    <div class="row ">
        <div class="col-md-12  ">
            <div class="widget" style="width: 872px !important">
@php  
$firefox = strpos($_SERVER["HTTP_USER_AGENT"], 'Firefox') ? true : false;
@endphp
                    <form method="post" style="border-radius: 6px 6px 6px 6px !important; border-top: 1px solid #c6c6c6 !important;
                    @if($firefox == true)
                        -moz-transform: scale(0.8);
                        -moz-transform-origin: 0% 0;
                        margin-bottom: 0px !important;
                    @else 
                        margin-bottom: 100px !important;
                    @endif" class="widget-content" action="@php if(isset($ptype) && $ptype == 'E'){ echo secure_url('/tilbud/tekstforedit/'.$id); } else { echo secure_url('/tilbud/tekstPopup/'.$id); }@endphp" id="priForm" target="_self">
                        @csrf
                        <button id="psubmit" class="btn btn-warning testpreview classPreview" style="border: 0px !important; background-color: transparent !important;
                        @if($firefox == true)
                            left: 700px;
                        @endif">
                            Se udskrifteksempel
                            <img id="genloading" style="padding-left:10px; display:none;" src="{{ asset("_assets/img/loading.gif") }}">
                        </button>
                         
                        <div class="form-group">
                        <input type="hidden" id="custom_template" value="{{$custom_template}}">
                        <input type="hidden" name="tempe_type" id="clnt_template" value="{{$clnt_template}}">
                        <input type="hidden" name="selected_tab" id="selected_tab" value="forside">
                        <input type="hidden" name="ptype" id="ptype" value="{{@$ptype}}" />
                        <input type="hidden" name="foredit_id" id="foredit_id" value="{{@$foredit_id}}" />
                 
                        <input type="hidden" name="offer_name" id="offer_name" value="{{ url()->previous() }}" />
                        
                        <input type="hidden" name="opretcommentNote" id="opretcommentNote" value="{{@$tilbud->opretcommentNote}}" />

                         
                          
                        
                        <br><br>
                        <div id="skabelon">  
                          @foreach($sider as $s) 
                            @if($skabelon->relation!=3 && $skabelon->relation==10)
                                @if(
                                    strtolower($s['id']) === 'nservice' &&
                                    (
                                        !is_array($lokalerTotal) ||
                                        count($lokalerTotal) <= 1 ||
                                        empty(trim($s['navn']))
                                    )
                                )
                                    @continue
                                @endif
                            @endif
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

            if($s["navn"] == 'Vinduespolering' || $s["navn"] == 'Gulv' || $s["navn"] == 'Hovedrengøring')
            {
                $sliderBreak =  $sliderBreak + 1;
            }

                    $docList .= '<li style="padding-bottom: 5px"><span style="font-family: arial, helvetica, sans-serif; font-size: small;" >'.$s["navn"].'</span></li>';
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

            {{-- 🔹 BUILD COUNTER MAP ONCE (same logic as Index) --}}
            @php
                $pageCounters = [];
                $tmpCounter = 0;

                foreach ($sider as $idx => $item) {

                    // include all pages for counting (s + document)
                    if ($idx <= 1) { // skip Forside + Index
                        continue;
                    }

                    // Skip specific nservice cases for s pages
                    if (($item['type'] ?? null) === 's') {
                        if (
                            $skabelon->relation != 3 &&
                            $skabelon->relation == 10 &&
                            strtolower($item['id']) === 'nservice' &&
                            (
                                !is_array($lokalerTotal) ||
                                count($lokalerTotal) <= 1 ||
                                empty(trim($item['navn']))
                            )
                        ) {
                            continue;
                        }
                    }

                    $tmpCounter++;
                    $pageCounters[$item['callid'] ?? $item['id']] = $tmpCounter;
                }

                $serviceplanCounter = null;
            @endphp

            @php $first = 0; @endphp

            

            @foreach($sider as $index => $s)
                <div class="tab-pane {{ ($first == 0) ? 'active' : '' }}" id="{{ $s['id'] }}">
                    @php $first++; @endphp
                    @php $callid = $s['callid'] ?? null; @endphp

                    @if($s['type'] == 's')
                        <div id="Start_{{ $callid }}">
                            @if($callid)

                                {{-- ================= INDEX PAGE ================= --}}
                                @if($callid === 'contentIndex')
                                    @php
                                        $content = $breakdown->{$callid} ?? '';

                                        $dynamicRight  = '<table border="0" cellpadding="0" cellspacing="0" class="mceItemTable"';
                                        $dynamicRight .= ' style="color:#000000; line-height:28px; margin-top:5px; padding-left:120px; width:100%"><tbody>';

                                        $counter = 1;
                                        foreach ($sider as $idx => $item) {
                                            if ($idx <= 1) continue; // skip Forside + Index

                                            if (($item['type'] ?? null) === 's') {
                                                if (
                                                    $skabelon->relation != 3 &&
                                                    $skabelon->relation == 10 &&
                                                    strtolower($item['id']) === 'nservice' &&
                                                    (
                                                        !is_array($lokalerTotal) ||
                                                        count($lokalerTotal) <= 1 ||
                                                        empty(trim($item['navn']))
                                                    )
                                                ) {
                                                    continue;
                                                }
                                            }

                                            $label = $item['name'] ?? $item['navn'] ?? ($item['callid'] ?? $item['id']);

                                            $dynamicRight .= '<tr>
                                                <td style="vertical-align:top; width:12%">
                                                    <span style="color:#000000; font-size:14px">
                                                        <span style="font-family:Gothambook">'.$counter.'</span>
                                                    </span>
                                                </td>
                                                <td style="vertical-align:top">
                                                    <span style="color:#000000; font-size:14px">
                                                        <span style="font-family:Gothambook">'.e($label).'</span>
                                                    </span>
                                                </td>
                                            </tr>';

                                            $counter++;
                                        }

                                        $dynamicRight .= '</tbody></table>';

                                        $pattern = '/<table\b[^>]*style="[^"]*(?:line-height:\s*28px)[^"]*(?:padding-left:\s*120px)[^"]*"[^>]*>.*?<\/table>/is';
                                        $replaced = preg_replace($pattern, $dynamicRight, $content, 1);

                                        echo $replaced ?: $content;
                                    @endphp

                                {{-- ================= OTHER TAB CONTENT ================= --}}
                                @else
                                    @php
                                        // 1️⃣ Try breakdown first
                                        $content = data_get($breakdown, $callid);

                                        // 2️⃣ Fallback to breakdown_remove_dropdown if empty
                                        if (empty(trim($content ?? ''))) {
                                            $content = data_get($breakdown_remove_dropdown, $callid) ?? '';
                                        }

                                        $counter = $pageCounters[$callid] ?? null;

                                        if ($counter !== null && !empty(trim($content))) {

                                            $title = strtolower($s['title'] ?? ($s['name'] ?? ($s['navn'] ?? '')));
                                            if ($title === 'serviceplan' || $title === 'service') {
                                                $serviceplanCounter = $counter;
                                            }

                                            // Case A: number wrapped in its own <span>
                                            $content = preg_replace_callback(
                                                '/(<span[^>]*color:#bfc0c2[^>]*>\s*)(\d+)(\s*<\/span>)/i',
                                                function ($m) use ($counter) {
                                                    return $m[1] . $counter . $m[3];
                                                },
                                                $content
                                            );

                                            // Case B: number directly inside grey span before green bar
                                            $content = preg_replace_callback(
                                                '/(<span[^>]*color:#bfc0c2[^>]*>)(\d+)(?=<span[^>]*color:#9cc007[^>]*>\s*\|)/i',
                                                function ($m) use ($counter) {
                                                    return $m[1] . $counter;
                                                },
                                                $content
                                            );
                                        }
                                    @endphp

                                    {!! $content !!}
                                @endif
                            @endif
                        </div>

                    @else
                        {{-- Non-"s" types (Documents) --}}
                        @php
                            $docCounter = $pageCounters[$s['callid'] ?? $s['id']] ?? null;
                        @endphp
                        <iframe
                            src="https://docs.google.com/gview?url={{ secure_url('dokumenters/'.md5($fetchCompany->id).'/'.$s['ref'].'&embedded=true') }}"
                            style="width:100%; height:700px;"
                            frameborder="0">
                        </iframe>

                        @if($docCounter)
                            <div style="margin-top:10px; font-size:14px; color:#333;">
                                Page Number: {{ $docCounter }}
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>



        {{-- 🔹 After loop: inject Serviceplan counter into roomList --}}
        @php
            if (isset($roomList) && $serviceplanCounter !== null) {
                $roomList = str_replace('{{COUNTER}}', $serviceplanCounter, $roomList);
            }
        @endphp
        
        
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
         {{-- @if(isset($ptype) && $ptype == 'E') --}}
         <div class="form-group">
            <input type="submit" id="submit" style="display: none;"  value="Gem tilbudsdokument" name="submit" class="col-md-12 btn btn-primary btn-lg" />
         </div>
        {{-- @endif --}}
        </form>
            </div>
        </div>
    </div>
@else
    Du har ikke valgt nogle dokumenter.<br>
    <a href="{{ secure_url('/tilbud/ret/'.$tilbud->id) }}">Gå tilbage til beregningen</a>
@endif

    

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
   .all-wrapper{
        background-color: #eaeaeb !important;
        margin-left: 15px !important;
        margin-right: 15px !important;
        zoom: 82% !important;
   }
   .classPreview
   {
    position: fixed; 
    left: 710px; 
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
    <script src="{{ asset('/_assets/js/ckeditor_popup/ckeditor.js') }}"></script>
    <script src="{{ asset('/_assets/js/ckeditor_popup/tekst.js') }}"></script>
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
        $('#pg_vinduespolering_head').html("<?php echo @$pg_vinduespolering_head; ?>");
        $('#pg_gulv').html("<?php echo @$pg_gulv; ?>");
        $('#pg_hovedrengoring').html("<?php echo @$pg_hovedrengoring; ?>");
        $('#pg_hovedrengoring_head').html("<?php echo @$pg_hovedrengoring_head; ?>");
        
        if($('#user_type').val()=='pro' &&  $('#is_trial').val()=='1')
        {
            $('.tapBtn').click(function (e) {
                        e.preventDefault();
                        $(this).removeClass('btn-danger');
                        $(this).addClass('btn-info');
                        $('.testpreview').show();
                        $('.tab-pane').removeClass('active');
                        $('#' + $(this).attr('data-toggle')).addClass('active');
                        var data_toggle = $(this).attr('data-toggle');
                        $('#selected_tab').val(data_toggle);
                        // alert('Pro');                    
                        if ($(this).attr('data-toggle') == "intro" ||
                                $(this).attr('data-toggle') == "tilbud" ||
                                 
                                 
                                $(this).attr('data-toggle') == "service" ||
                                $(this).attr('data-toggle') == "hotline2" ||
                                $(this).attr('data-toggle') == "rengoring" ||
                                $(this).attr('data-toggle') == "aftale" ||
                                $(this).attr('data-toggle') == "servicecenter" ||
                                $(this).attr('data-toggle') == "hotline" ||
                                $(this).attr('data-toggle') == "nservice" ||
                                $(this).attr('data-toggle') == "hotline3" ||

                                $(this).attr('data-toggle') == "serviceplanejendomsservice" ||
                                $(this).attr('data-toggle') == "serviceplanvintertjeneste" ||
                                $(this).attr('data-toggle') == "serviceaftalefacility" ||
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
            // 18-04-2023
            $("#repleaceKundeNavnBottom").html('<span style="font-size:medium; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#9cc007;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $(".replaceKundeNavn").replaceWith('<span style="font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');

            $("#replaceKundeNavn").replaceWith('<span style="font-size: 12px; font-family: arial, helvetica, sans-serif;" id="replaceKundeNavn">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $("#replaceKundeAdresse").replaceWith('<span style="font-size: 12px; font-family: arial, helvetica, sans-serif;" id="replaceKundeAdresse">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{ isset($kunde->postnummer)?$kunde->postnummer:'' }} {{ isset($kunde->by)?$kunde->by:'' }}</span>'); //Virksomhedens adresse
            $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 16px;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
            $(".datoT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px" >{{ $dato }}</span>'); //Dato
            $(".datoTT").html('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes&nbsp;{{ $dato }}</span>'); //Dato
            $(".datoTTBasis").html('<span style="font-family: arial, helvetica, sans-serif; font-size: small" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes&nbsp;{{ $dato }}</span>'); //Dato
            $("#replaceStartTidspunkt").replaceWith('<div id="replaceStartTidspunkt"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ $dato }}</span></div>'); //dato
            $("#replaceDato").replaceWith('<div id="replaceDato"><span style="font-family: arial, helvetica, sans-serif; font-size: 12px;">{{ $dato }}</span></div>'); //dato
            @php
                $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
                if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                {
                    if($skabelon->relation==4)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    else if($skabelon->relation==5)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    else if($skabelon->relation==6)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    if($skabelon->relation==10)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    else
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
                }
                else
                {
                    $basisydelse = '';
                }
            @endphp
            // Show/hide Elektriker table
            @if($data->elektriker_cb == 0 && $data->vvs_cb == 0)
                $('#remove_elektriker, #remove_elektriker_break').hide();
            @else
                // Page break
                var properHtmlelektriker_break = '<div id="remove_elektriker_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_elektriker_break').replaceWith(properHtmlelektriker_break);

                // Inject your table HTML directly into #remove_elektriker
                var properHtmlelektriker_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_elektriker" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td style="vertical-align:top"><table cellpadding="5" cellspacing="0" id="elektriker" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Elektriker (1000)</span></td><td style="background-color:#9cc007; width:45%;"><br></td><td style="background-color:#9cc007; width:10%; text-align:center;"><span style="font-size:9px;font-family:Gothambold;color:#ffffff;margin-left: -5px;">Akut responstid</span></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 – 15:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:19%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">650 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 15:30 - 07:00 hverdage<br>Vagttillæg pr. opkald på 1.450 kr. pr. lokation.</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Lærling</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 15:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 1.850 kr. pr. lokation.</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:.5px solid #9cc007; */"><br><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName"> {KUNDE} </span> lokationer. </span></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="vvs" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">VVS (1001)</span></td><td style="background-color:#9cc007; width:45%;"><br></td><td style="background-color:#9cc007; width:10%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="font-size:9px;font-family: Gothambold;
            /*! line-height: 10.5px; */color: black;">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%;"><span style="font-size:9px; font-family:Gothambook;">kl. 06:30 – 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">650 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 14:30 - 06:30 hverdage<br>Vagttillæg pr. opkald på 1.650 kr. pr. lokation.</span></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Lærling</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 06:30 - 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 2.200 kr. pr. lokation.</span></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:.5px solid #9cc007; *//*! font-family: Gothambook; *//*! font-size: 7pt; *//*! color: #7c7b7e; */"><br><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName2"> {KUNDE} </span> lokationer. </span></td></tr></tbody></table></td></tr></tbody></table>
                `;

                // Inject table HTML into DOM
                $('#remove_elektriker').html(properHtmlelektriker_tables).show();

                // Show/hide Elektriker
                @if($data->elektriker_cb == 1)
                    $('#elektriker').show();
                @else
                    $('#elektriker').hide();
                @endif

                // Show/hide VVS
                @if($data->vvs_cb == 1)
                    $('#vvs').show();
                @else
                    $('#vvs').hide();
                @endif
            @endif
        
            @if($data->kloak_service_cb == 0)
                $('#remove_kloak, #remove_kloak_break').hide();
            @else
                // Page break
                var properHtmlkloak_break = '<div id="remove_kloak_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_kloak_break').replaceWith(properHtmlkloak_break);

                // Inject your table HTML directly into #remove_elektriker
                var properHtmlkloak_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_kloak" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td style="vertical-align:top"><table cellpadding="5" cellspacing="0" id="kloak" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff">Kloak-service (1002)</span></td><td style="background-color:#9cc007; width:50%"><br></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">DTVK TV-Vogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:50%; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500 kr. og overtidstillæg 300 kr.<br>ADR tillæg pr. time 125 kr.</span></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.475 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kombivogn (slamsuger/spuler)</span> <br<br></br<br></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 14:30 - 06:30 hverdage<br>Vagttillæg pr. opkald på 1.650 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kombivogn (slamsuger/ højtryksspuler 1000 bar)</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr. Tillæg for 15 m3 kærre.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Spuler med vandgenbrug</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.380 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Spuler med vandgenbrug og højtryk 1000 bar</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.380 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">El slamsuger/spulevogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.275 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Minispuler kassevogn el-drevet</span></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">950 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Tørstofsuger / mammutsuger</span></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.500 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kassevogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">950 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Ultra Højtryk 3000 bar</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.450 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Gravesuger</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">2.150 kr.</span><br><br></td></tr><tr><td colspan="3" style="/*! border-bottom:.5px solid #9cc007 */"><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;"> 4.000 kr. for suge-/spulevogn med 1 mand inkl. 2 timer, og 5.000 kr. for suge/spulevogn med 2 mand inkl. 2 timer.<br><br>Lovpligtigt KM-tillæg er pålagt biler over 12 tons fra d. 01-01-2025.<br>Det er en kr. pr. km samt administration af denne ekstra skat pålagt grundet den grønne omstilling.<br><br>Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName3">{KUNDE}</span> lokationer. </span></td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_kloak').html(properHtmlkloak_tables).show();

                // Show/hide Elektriker
                @if($data->kloak_service_cb == 1)
                    $('#kloak').show();
                @else
                    $('#kloak').hide();
                @endif

              
            @endif
            
          
         
            @if($data->tomrer_cb == 0 && $data->ventilation_cb == 0 && $data->maler_cb == 0 && $data->murer_cb == 0)
                $('#remove_tomrer, #remove_tomrer_break').hide();
            @else
                // Page break
                var properHtmltromer_break = '<div id="remove_tomrer_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_tomrer_break').replaceWith(properHtmltromer_break);

                // Inject your table HTML directly into #remove_tomrer
                var properHtmltromer_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_tomrer" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td id="tomrer_margin" style="vertical-align:top;  padding-top: 65px;/*! padding-bottom: 30px; */"><table cellpadding="5" cellspacing="0" id="tomrer" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:65px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */line-height: 11.5px;"><td style="width: 30%;font-size: 10px;font-family: Gothambold;color: #ffffff;/*! line-height: 11.5px; */">Tømrer (1003)</td><td style="width: 45%;/*! line-height: 11.5px; */"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%201%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;/*! padding: ; *//*! margin-top: 3px; */">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">525 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%202%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%203%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">400 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%204%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 800 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName4"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="ventilation" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */width: 30%;/*! width: 30%; */"><td style="width: ;width: 30%;line-height: 11.5px;font-size: 10px;font-family: Gothambold;">Ventilation (1004)</td><td style="width: 45%;line-height: 11.5px;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%201%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">575 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%202%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">750 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%203%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-size: 9px;font-family: Gothambook;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;">450 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%204%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 1.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">1.200 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName5"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="maler" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */"><td style="width: 30%;line-height: 11.5px;font-size: 10px;font-family: Gothambold;">Maler (1006)</td><td style="width: 45%;line-height: 11.5px;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 575 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 4.500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">990 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;font-family: Gothambook;font-size: 9px;line-height: 10.5px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">475 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 4.500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">1.100 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName6"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="murer" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;padding-bottom: 30px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */"><td style="width: 30%;line-height: 11.5px;font-family: Gothambold;font-size: 10px;">Murer (1006)</td><td style="width: 45%;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 575 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">550 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 1.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">850 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;">450 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 2.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">850 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName7"> {KUNDE} </span> lokationer.</td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_tomrer').html(properHtmltromer_tables).show();

                // Show/hide Elektriker
                @if($data->tomrer_cb == 1)
                    $('#tomrer').show();
                @else
                    $('#tomrer').hide();
                @endif

                // Show/hide VVS
                @if($data->ventilation_cb == 1)
                    $('#ventilation').show();
                @else
                    $('#ventilation').hide();
                @endif
                @if($data->maler_cb == 1)
                    $('#maler').show();
                @else
                    $('#maler').hide();
                @endif

                // Show/hide VVS
                @if($data->murer_cb == 1)
                    $('#murer').show();
                @else
                    $('#murer').hide();
                @endif
            @endif
            
            @if($data->facaderensFliserens_cb == 0 && $data->glarmester_cb == 0 && $data->Porte_cb == 0 && $data->gulve_cb == 0)
                $('#remove_facaderensFliserens, #remove_facaderensFliserens_break').hide();
            @else
                // Page break
                var properHtmlfacaderens_break = '<div id="remove_facaderensFliserens_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_facaderensFliserens_break').replaceWith(properHtmlfacaderens_break);

                // Inject your table HTML directly into #remove_facaderensFliserens
                var properHtmlfacaderens_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_facaderensFliserens" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td id="facaders_margin" style="vertical-align:top ; padding-top: 65px;"><table cellpadding="5" cellspacing="0" id="facaderensFliserens" style="color:#333333; line-height:9px; padding-left:20px; /*! padding-top:65px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;/*! width: 70%; */width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Facaderens &amp; Fliserens (1008)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;width: 10%;">Responstid</span></td><td style="background-color:#9cc007;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;margin-left: 16px;"><span style="font-size:9px; font-family:Gothambook;/*! margin-right: 37px; *//*! padding: ; *//*! position: absolute; *//*! right: 155px; */">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20note%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName8"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="glarmester" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Glarmester (1009)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td colspan="1" style="background-color:#9cc007;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20note%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName9"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="Porte" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75px;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Porte/Døre &amp; Læsseramper (Montør) (1010)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td style="background-color:#9cc007; text-align:right;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName10"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="gulve" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;padding-bottom: 30px;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Gulve Epoxy og Industri (1011)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;width: 10%;">Responstid</span></td><td style="background-color:#9cc007; text-align:right;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;width: 47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 k. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName11"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_facaderensFliserens').html(properHtmlfacaderens_tables).show();
   
                // Show/hide Elektriker
                @if($data->facaderensFliserens_cb == 1)
                    $('#facaderensFliserens').show();
                @else
                    $('#facaderensFliserens').hide();
                @endif

                // Show/hide VVS
                @if($data->glarmester_cb == 1)
                    $('#glarmester').show();
                @else
                    $('#glarmester').hide();
                @endif
                @if($data->Porte_cb == 1)
                    $('#Porte').show();
                @else
                    $('#Porte').hide();
                @endif

                // Show/hide VVS
                @if($data->gulve_cb == 1)
                    $('#gulve').show();
                @else
                    $('#gulve').hide();
                @endif
            @endif
          
            $('#rengoringcheck').toggle({{ $data->rengoring_cb == 1 ? 'true' : 'false' }});
            $('#Vicevrt').toggle({{ $data->Vicevrt_cb == 1 ? 'true' : 'false' }});
            $('#remove_materialer').toggle({{ $data->materialer_cb == 1 ? 'true' : 'false' }}); 
            @if($total_no_of_rows > 0)
            var properHtml1 = '<div id="lokaler_remove_section1" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';            var properHtml4 = '<div id="lokaler_remove_section4" style="page-break-after: always" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';
            var properHtml4 = '<div id="lokaler_remove_section4" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';    
            $('#lokaler_remove_section').show();
            $('#lokaler_remove_section1').replaceWith(properHtml1);
            $('#lokaler_remove_section1').attr('style', 'page-break-after: always').show();

            $('#lokaler_remove_section2').show();
            $('#lokaler_remove_section3').show();
            $('#lokaler_remove_section4').replaceWith(properHtml4);
            $('#lokaler_remove_section4').attr('style', 'page-break-after: always').show();

            @else
            $('#lokaler_remove_section').hide();
            $('#lokaler_remove_section1').hide();
            $('#lokaler_remove_section2').hide();
            $('#lokaler_remove_section3').hide();
            $('#lokaler_remove_section4').hide();
            @endif
            $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
            $('#basisydelse').html('{{$basisydelse}}');
            $(".totalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):"0,00" }}');
            $("#skriver").html('DKK {{ str_replace(' ', '', strtoupper(convert_number_to_words($totalPrice))) }}');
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
            // foreach ($data->kvm as $k) 
            // {
            //     $k = str_replace('.','',$k);
            //     $k = str_replace(',','.',$k);
            //     $kvm = $kvm + $k;
            //     $antal++;
            // }
            foreach($lokalerTotal_db as $k)
            {
                $kvm = $kvm + $k->kvm;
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
            $("#smp_new_3").html('{{ isset($smp_img_b)?$smp_img_b:'' }}&nbsp;<img src="{{ secure_url('/pdf_images/numbers/1_b.png') }}" width="13">'+'&nbsp;'+'<img src="{{ secure_url('/pdf_images/numbers/1_f.png') }}" width="13" class="t1">'+'');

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
            $("#dig_formate_smp_new2").replaceWith('<span id="dig_formate_smp_new2">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new3").replaceWith('<span id="dig_formate_smp_new3">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new4").replaceWith('<span id="dig_formate_smp_new4">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new5").replaceWith('<span id="dig_formate_smp_new5">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new6").replaceWith('<span id="dig_formate_smp_new6">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new7").replaceWith('<span id="dig_formate_smp_new7">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new8").replaceWith('<span id="dig_formate_smp_new8">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new9").replaceWith('<span id="dig_formate_smp_new9">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new10").replaceWith('<span id="dig_formate_smp_new10">{{ $firstDig }}</span>');
            $("#adding_menu_c").html('{{ isset($adding_menu)?$adding_menu:'' }}');
            $("#adding_menu_smp").replaceWith('<div id="adding_menu_smp"><table border="0" cellpadding="0" cellspacing="0" class="mceItemTable" style="line-height:27px; width:100%">{{ isset($adding_menu)?$adding_menu:'' }}</table></div>');
            $("#adding_menu_v").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#adding_menu_smp_new").html('{{ isset($adding_menus)?$adding_menus:'' }}');
            $("#teble_index").replaceWith('<div id="teble_index">{{ $indexList }}</div>').addClass('mceNonEditable');

            $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ $indexLists }}</div>').addClass('mceNonEditable'); 

            $("#replaceClientList").replaceWith('<div id="replaceClientList"><?= isset($clientList)?$clientList:'' ?></div>').addClass('mceNonEditable'); //Liste med lokaler :)

                    $("#replaceServiceList").html('<div style="line-height:19px"><span style="font-size: small;"><span style="font-family: arial, helvetica, sans-serif;">{{ $docList }}</span></span></div>');
            <?php
            if($sliderBreak == 3)
            {
            ?>
                $("#sliderBreak").replaceWith('<div id="sliderBreak"><div style="page-break-after: always" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div></div>'); 
            <?php 
            }
            else
            {
            ?>
                $("#sliderBreak").replaceWith('<div id="sliderBreak" style="line-height:0;"></div>');
            <?php 
            }
            ?>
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
            $("#virksomhedHeader5").replaceWith('<span id="virksomhedHeader5">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader6").replaceWith('<span id="virksomhedHeader6">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader7").replaceWith('<span id="virksomhedHeader7">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader8").replaceWith('<span id="virksomhedHeader8">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader9").replaceWith('<span id="virksomhedHeader9">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader10").replaceWith('<span id="virksomhedHeader10">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}s</span>');
            $("#virksomhedHeader11").replaceWith('<span id="virksomhedHeader11">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}&acute;s</span>');
            $("#virksomhedHeader12").replaceWith('<span id="virksomhedHeader12"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader13").replaceWith('<span id="virksomhedHeader13"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader14").replaceWith('<span id="virksomhedHeader14"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader15").replaceWith('<span id="virksomhedHeader15"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader16").replaceWith('<span id="virksomhedHeader16"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');

            $("#adresseHeader").replaceWith('<span id="adresseHeader"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader1").replaceWith('<span id="adresseHeader1"> {{ isset($adresseHeader)?$adresseHeader:'' }} </span>');
            $("#adresseHeader2").replaceWith('<span id="adresseHeader2">{{ isset($adresseHeader)?$adresseHeader:'' }}</span>');
            $("#zipHeader").replaceWith('<span id="zipHeader">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader1").replaceWith('<span id="zipHeader1">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader2").replaceWith('<span id="zipHeader2">{{ isset($zipHeader)?$zipHeader:'' }}</span>');

            $("#byHeader").replaceWith('<span id="byHeader">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader1").replaceWith('<span id="byHeader1">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader2").replaceWith('<span id="byHeader2"> {{ isset($byHeader)?$byHeader:'' }} </span>');
        
            $("#kontaktpersonHeader").replaceWith('<span id="kontaktpersonHeader"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader1").replaceWith('<span id="kontaktpersonHeader1"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader2").replaceWith('<span id="kontaktpersonHeader2"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');

            $("#kontaktcompanyspace1").replaceWith('<span id="kontaktcompanyspace1">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');
            $("#kontaktcompanyspace2").replaceWith('<span id="kontaktcompanyspace2">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');
            $("#kontaktcompanyspace3").replaceWith('<span id="kontaktcompanyspace3">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');

			$("#kontaktcompany").replaceWith('<span id="kontaktcompany">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
			$("#kontaktcompany1").replaceWith('<span id="kontaktcompany1">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
			console.log('2. tried to change kontaktcompany1');
            $("#kontaktcompany2").replaceWith('<span id="kontaktcompany2">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
            $("#kontaktcompany3").replaceWith('<span id="kontaktcompany3">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
            $("#kontaktcompany4").replaceWith('<span id="kontaktcompany4">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');

            $("#kontaktpersonHeaderSAftale3").replaceWith('<span id="kontaktpersonHeaderSAftale3">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale4").replaceWith('<span id="kontaktpersonHeaderSAftale4">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale5").replaceWith('<span id="kontaktpersonHeaderSAftale5">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale6").replaceWith('<span id="kontaktpersonHeaderSAftale6">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');

            $("#datoHeader").replaceWith('<span id="datoHeader"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader1").replaceWith('<span id="datoHeader1"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader2").replaceWith('<span id="datoHeader2"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader3").replaceWith('<span id="datoHeader3"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader4").replaceWith('<span id="datoHeader4"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader5").replaceWith('<span id="datoHeader5"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader6").replaceWith('<span id="datoHeader6"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader8").replaceWith('<span id="datoHeader8"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader9").replaceWith('<span id="datoHeader9"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');

            $("#kundeName").replaceWith('<span id="kundeName"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName2").replaceWith('<span id="kundeName2"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName3").replaceWith('<span id="kundeName3"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName4").replaceWith('<span id="kundeName4"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName5").replaceWith('<span id="kundeName5"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName6").replaceWith('<span id="kundeName6"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName7").replaceWith('<span id="kundeName7"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName8").replaceWith('<span id="kundeName8"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName9").replaceWith('<span id="kundeName9"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName10").replaceWith('<span id="kundeName10"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName11").replaceWith('<span id="kundeName11"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName12").replaceWith('<span id="kundeName12"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName13").replaceWith('<span id="kundeName13"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#tilbud_number_smp_new").replaceWith('<span id="tilbud_number_smp_new">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            $("#tilbud_number_smp_new2").replaceWith('<span id="tilbud_number_smp_new2">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            setTimeout(function() {
                let content_contentHeader = $("#div_contentHeader").html();
                content_contentHeader = content_contentHeader.replace("&amp;#039;", "`");
                CKEDITOR.instances['contentHeader'].setData(content_contentHeader);
                CKEDITOR.instances['contentFooter'].setData($("#div_contentFooter").html());
            }, 3500);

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
            // $("#globalPriceHoved").text('DKK {{ ($data->extraHoved > 0)?number_format((float)$data->extraHoved,2,",","."):'' }}');
            $("#globalPriceHoved").text('DKK {{ !empty($data->extraHoved)?$data->extraHoved:'' }}');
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
                            var data_toggle = $(this).attr('data-toggle');
                            $('#selected_tab').val(data_toggle);
                            // alert('basis');
                            if ($(this).attr('data-toggle') == "intro" ||
                                    $(this).attr('data-toggle') == "profil" ||
                                    $(this).attr('data-toggle') == "tilbud" ||
                                    $(this).attr('data-toggle') == "service" ||
                                    $(this).attr('data-toggle') == "hotline2" ||
                                    $(this).attr('data-toggle') == "rengoring" ||
                                     $(this).attr('data-toggle') == "servicecenter" ||
                                    $(this).attr('data-toggle') == "hotline" ||
                                    $(this).attr('data-toggle') == "nservice" ||
                                    $(this).attr('data-toggle') == "hotline3" ||
                            
                                    $(this).attr('data-toggle') == "serviceplanejendomsservice" ||
                                    $(this).attr('data-toggle') == "serviceplanvintertjeneste" ||
                                    $(this).attr('data-toggle') == "serviceaftalefacility" ||
                                    $(this).attr('data-toggle') == "aftale" ||
                                    $(this).attr('data-toggle') == "hoved" ||
                                    $(this).attr('data-toggle') == "gulv" ||
                                    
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
                    });

            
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
            // 18-04-2023
            $("#repleaceKundeNavnBottom").html('<span style="font-size:medium; font-weight: bold;font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn

            $("#replaceKundeNavnF").replaceWith('<span style="font-size: 48px; font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>'); //Virksomhedens navn
            $(".replaceKundeNavnG").replaceWith('<span style="font-family: Candara,Segoe,Segoe UI,Optima,Arial,sans-serif; font-style:italic; font-size:10pt; line-height:20pt; font-weight:bold; color:#9cc007;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $(".replaceKundeNavn").replaceWith('<span style="font-family: Calibri;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span>');
            $("#replaceKundeNavn").replaceWith('<div id="replaceKundeNavn"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->navn)?$kunde->navn:'' }}</span></div>'); //Virksomhedens navn
            $("#replaceKundeAdresse").replaceWith('<div id="replaceKundeAdresse"><span style="font-size: 12px; font-family: arial, helvetica, sans-serif;">{{ isset($kunde->adresse)?$kunde->adresse:'' }}<br>{{  isset($kunde->postnummer)?$kunde->postnummer:''  }} {{ isset($kunde->by)?$kunde->by:'' }}</span></div>'); //Virksomhedens adresse
            $("#attinfoForside").html('<span style="font-family: arial, helvetica, sans-serif; font-size: large;" ><strong>Att: {{ isset($kundeAtt->navn)?$kundeAtt->navn:'' }}</strong></span>');
            $(".datoT").html('<div style="font-family: arial, helvetica, sans-serif; font-size: 12px" >{{ $dato }}</div>'); //Dato
            $(".datoTT").html('<div style="font-family: arial, helvetica, sans-serif; font-size: 12px" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes {{ $dato }}</div>'); //Dato
            $(".datoTTBasis").html('<div style="font-family: arial, helvetica, sans-serif; font-size: small" >Reng&oslash;ring af lokaler i overensstemmelse med tilbudsmateriale af den&nbsp;Inds&aelig;ttes {{ $dato }}</div>'); //Dato
            $("#replaceStartTidspunkt").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px;" id="replaceStartTidspunkt">{{ $dato }}</span>'); //dato
            $("#replaceDato").replaceWith('<span style="font-family: arial, helvetica, sans-serif; font-size: 12px;"  id="replaceDato">{{ $dato }}</span>'); //dato

            @php
                $totalPrice = (!empty($data->priceNormal) && $data->priceNormal > 0)?$data->priceNormal:0;
                if($fetchCompany->member_ship == 'pro' && $fetchCompany->c_modul_basisydelse == 1)
                {
                    if($skabelon->relation==4)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    else if($skabelon->relation==5)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    else if($skabelon->relation==6)
                    {
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                    }
                    if($skabelon->relation==10)
                    {
                        
                        $basisydelse = ' - <div style="display: inline-block; float: initial; margin: 0px; padding: 0px; text-decoration: underline; margin-left: 10px;">';
                        $basisydelse = $basisydelse . 'basisydelse 1';
                        if($data->basisydelse2_cb == 1)
                        {
                            if($data->basisydelse3_cb == 1)
                            {
                                $basisydelse = $basisydelse . ', 2';
                            }
                            else
                            {
                                $basisydelse = $basisydelse . ' & 2';   
                            } 
                           $totalPrice = $totalPrice + @$data->basisydelse2_txt;
                        }
                        if($data->basisydelse3_cb == 1)
                        {
                            $basisydelse = $basisydelse . ' & 3';   
                            $totalPrice = $totalPrice + @$data->basisydelse3_txt;
                        }
                        $basisydelse = $basisydelse . '</div>';
                      
                    }
                    else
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
                }
                else
                {
                    $basisydelse = '';   
                    $elektriker = '';
                }
            @endphp
            // Show/hide Elektriker table
            @if($data->elektriker_cb == 0 && $data->vvs_cb == 0)
                $('#remove_elektriker, #remove_elektriker_break').hide();
            @else
                // Page break
                var properHtmlelektriker_break = '<div id="remove_elektriker_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_elektriker_break').replaceWith(properHtmlelektriker_break);

                // Inject your table HTML directly into #remove_elektriker
                var properHtmlelektriker_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_elektriker" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td style="vertical-align:top"><table cellpadding="5" cellspacing="0" id="elektriker" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Elektriker (1000)</span></td><td style="background-color:#9cc007; width:45%;"><br></td><td style="background-color:#9cc007; width:10%; text-align:center;"><span style="font-size:9px;font-family:Gothambold;color:#ffffff;margin-left: -5px;">Akut responstid</span></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 – 15:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:19%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">650 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 15:30 - 07:00 hverdage<br>Vagttillæg pr. opkald på 1.450 kr. pr. lokation.</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Lærling</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 15:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 1.850 kr. pr. lokation.</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:.5px solid #9cc007; */"><br><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName"> {KUNDE} </span> lokationer. </span></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="vvs" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">VVS (1001)</span></td><td style="background-color:#9cc007; width:45%;"><br></td><td style="background-color:#9cc007; width:10%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="font-size:9px;font-family: Gothambold;
            /*! line-height: 10.5px; */color: black;">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%;"><span style="font-size:9px; font-family:Gothambook;">kl. 06:30 – 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">650 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 14:30 - 06:30 hverdage<br>Vagttillæg pr. opkald på 1.650 kr. pr. lokation.</span></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Lærling</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 06:30 - 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
            font-size:9px;
            font-family: Gothambold;
            color: black;
            ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:45%; padding:4px;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 2.200 kr. pr. lokation.</span></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">3 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:.5px solid #9cc007; *//*! font-family: Gothambook; *//*! font-size: 7pt; *//*! color: #7c7b7e; */"><br><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName2"> {KUNDE} </span> lokationer. </span></td></tr></tbody></table></td></tr></tbody></table>
                `;

                // Inject table HTML into DOM
                $('#remove_elektriker').html(properHtmlelektriker_tables).show();

                // Show/hide Elektriker
                @if($data->elektriker_cb == 1)
                    $('#elektriker').show();
                @else
                    $('#elektriker').hide();
                @endif

                // Show/hide VVS
                @if($data->vvs_cb == 1)
                    $('#vvs').show();
                @else
                    $('#vvs').hide();
                @endif
            @endif
        
            @if($data->kloak_service_cb == 0)
                $('#remove_kloak, #remove_kloak_break').hide();
            @else
                // Page break
                var properHtmlkloak_break = '<div id="remove_kloak_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_kloak_break').replaceWith(properHtmlkloak_break);

                // Inject your table HTML directly into #remove_elektriker
                var properHtmlkloak_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_kloak" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td style="vertical-align:top"><table cellpadding="5" cellspacing="0" id="kloak" style="color:#333333; line-height:9.5px; padding-left:20px; padding-top:65px; width:92%;" class=" cke_show_border"><tbody><tr><td style="background-color:#9cc007; width:30%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff">Kloak-service (1002)</span></td><td style="background-color:#9cc007; width:50%"><br></td><td style="background-color:#9cc007; width:20%; text-align:right;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">DTVK TV-Vogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:50%; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500 kr. og overtidstillæg 300 kr.<br>ADR tillæg pr. time 125 kr.</span></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.475 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kombivogn (slamsuger/spuler)</span> <br<br></br<br></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 14:30 - 06:30 hverdage<br>Vagttillæg pr. opkald på 1.650 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.050 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kombivogn (slamsuger/ højtryksspuler 1000 bar)</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Akuttillæg pr. opkald på 575 kr. Tillæg for 15 m3 kærre.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Spuler med vandgenbrug</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.380 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Spuler med vandgenbrug og højtryk 1000 bar</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.380 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">El slamsuger/spulevogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.275 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Minispuler kassevogn el-drevet</span></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">950 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Tørstofsuger / mammutsuger</span></div></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.500 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Kassevogn</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">950 kr.</span><br><br></td></tr><tr style="background-color:#eef3da;"><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Ultra Højtryk 3000 bar</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">1.450 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                font-size:9px;
                font-family: Gothambold;
                color: black;
                ">Gravesuger</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; font-family:Gothambook;"><span style="font-size:9px;">kl. 06:30 - 14:30 hverdage<br>Ekstra mand 500,00 kr. overtidstillæg 300 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">2.150 kr.</span><br><br></td></tr><tr><td colspan="3" style="/*! border-bottom:.5px solid #9cc007 */"><span style="/*! font-family:Gothambook; *//*! font-size:7pt; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;"> 4.000 kr. for suge-/spulevogn med 1 mand inkl. 2 timer, og 5.000 kr. for suge/spulevogn med 2 mand inkl. 2 timer.<br><br>Lovpligtigt KM-tillæg er pålagt biler over 12 tons fra d. 01-01-2025.<br>Det er en kr. pr. km samt administration af denne ekstra skat pålagt grundet den grønne omstilling.<br><br>Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName3">{KUNDE}</span> lokationer. </span></td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_kloak').html(properHtmlkloak_tables).show();

                // Show/hide Elektriker
                @if($data->kloak_service_cb == 1)
                    $('#kloak').show();
                @else
                    $('#kloak').hide();
                @endif

              
            @endif
            
          
         
            @if($data->tomrer_cb == 0 && $data->ventilation_cb == 0 && $data->maler_cb == 0 && $data->murer_cb == 0)
                $('#remove_tomrer, #remove_tomrer_break').hide();
            @else
                // Page break
                var properHtmltromer_break = '<div id="remove_tomrer_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_tomrer_break').replaceWith(properHtmltromer_break);

                // Inject your table HTML directly into #remove_tomrer
                var properHtmltromer_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_tomrer" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td id="tomrer_margin" style="vertical-align:top;  padding-top: 65px;/*! padding-bottom: 30px; */"><table cellpadding="5" cellspacing="0" id="tomrer" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:65px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */line-height: 11.5px;"><td style="width: 30%;font-size: 10px;font-family: Gothambold;color: #ffffff;/*! line-height: 11.5px; */">Tømrer (1003)</td><td style="width: 45%;/*! line-height: 11.5px; */"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%201%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;/*! padding: ; *//*! margin-top: 3px; */">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">525 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%202%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%203%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">400 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%204%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 800 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName4"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="ventilation" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */width: 30%;/*! width: 30%; */"><td style="width: ;width: 30%;line-height: 11.5px;font-size: 10px;font-family: Gothambold;">Ventilation (1004)</td><td style="width: 45%;line-height: 11.5px;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%201%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">575 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%202%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">750 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%203%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-size: 9px;font-family: Gothambook;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;">450 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Row%204%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 1.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">1.200 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName5"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="maler" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */"><td style="width: 30%;line-height: 11.5px;font-size: 10px;font-family: Gothambold;">Maler (1006)</td><td style="width: 45%;line-height: 11.5px;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 575 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">700 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 4.500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">990 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;font-family: Gothambook;font-size: 9px;line-height: 10.5px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">475 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 4.500 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">1.100 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName6"> {KUNDE} </span> lokationer.</td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="murer" style="color:#333333; /*! line-height:11.5px; */ padding-left:20px; /*! padding-top:20px; */ width:92%;font-size: 9px;line-height: 9.5px;padding-bottom: 30px;" class=" cke_show_border"><tbody><!--{cke_protected}{C}%3C!%2D%2D%20Header%20%2D%2D%3E--><tr style="background:#9cc007; color:#fff; /*! font-weight:bold; */"><td style="width: 30%;line-height: 11.5px;font-family: Gothambold;font-size: 10px;">Murer (1006)</td><td style="width: 45%;"><br></td><td style="text-align:center;width: 10%;font-family: Gothambold;" width="15%">Responstid</td><td style="text-align:right;width: 20%;font-family: Gothambold;" width="15%">Timesats</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 575 kr.<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">550 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 1.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">5 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">850 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:1px solid #9cc007;"><div style="
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</div></td><td style="border-bottom:1px solid #9cc007;line-height: 10.5px;font-family: Gothambook;font-size: 9px;">kl. 07:00 - 16:00 hverdage</td><td style="border-bottom:1px solid #9cc007; text-align:center;">-</td><td style="border-bottom:1px solid #9cc007; text-align:right;">450 kr.</td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div></td><td style="border-bottom:1px solid #9cc007;font-family: Gothambook;font-size: 9px;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på 2.200 kr. pr. lokation.</td><td style="border-bottom:1px solid #9cc007; text-align:center;font-family: Gothambook;font-size: 9px;">4 timer<br><br></td><td style="border-bottom:1px solid #9cc007; text-align:right;font-family: Gothambook;font-size: 9px;">850 kr.<br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName7"> {KUNDE} </span> lokationer.</td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_tomrer').html(properHtmltromer_tables).show();

                // Show/hide Elektriker
                @if($data->tomrer_cb == 1)
                    $('#tomrer').show();
                @else
                    $('#tomrer').hide();
                @endif

                // Show/hide VVS
                @if($data->ventilation_cb == 1)
                    $('#ventilation').show();
                @else
                    $('#ventilation').hide();
                @endif
                @if($data->maler_cb == 1)
                    $('#maler').show();
                @else
                    $('#maler').hide();
                @endif

                // Show/hide VVS
                @if($data->murer_cb == 1)
                    $('#murer').show();
                @else
                    $('#murer').hide();
                @endif
            @endif
            
            @if($data->facaderensFliserens_cb == 0 && $data->glarmester_cb == 0 && $data->Porte_cb == 0 && $data->gulve_cb == 0)
                $('#remove_facaderensFliserens, #remove_facaderensFliserens_break').hide();
            @else
                // Page break
                var properHtmlfacaderens_break = '<div id="remove_facaderensFliserens_break" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break" style="page-break-after: always;"></div>';
                $('#remove_facaderensFliserens_break').replaceWith(properHtmlfacaderens_break);

                // Inject your table HTML directly into #remove_facaderensFliserens
                var properHtmlfacaderens_tables = `
                    <table border="0" cellpadding="0" cellspacing="0" id="remove_facaderensFliserens" style="width:700px" class=" cke_show_border"><tbody><tr><td style="border-right:.5px solid #9cc007; vertical-align:top; width:160px"><div style="display:inline-block; height:890px; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:0px; width:100%"><table border="0" cellpadding="0" cellspacing="0" style="padding-top:65px; width:160px" class=" cke_show_border"><tbody><tr><td><span style="font-size:16px"><span style="font-family:Gothambold"><span style="color:#bfc0c2">{{ $pageCounters['contentHotline2'] ?? '' }}</span><span style="color:#7f7f7f"> </span><span style="color:#9cc007;">|</span><span style="color:#7f7f7f"> </span><span style="color:#bfc0c2">Økonomi</span></span></span><div style="height:9px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Abonnementsbetingelser<br>for samarbejdet er<br>beskrevet i vores udkast<br>til en serviceaftale, som<br>er vedlagt tilbuddet.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Ved din accept heraf,<br>fremsendes to eksemplarer<br>til underskrift.</span></span></span></div><div style="height:6px"><br></div><div style="line-height: 16px;"><span style="color: #7b7c7e;font-family:calibri;font-size:10pt"><span style="font-size:9px"><span style="font-family:Gothambook">Nærværende tilbud er<br>gældende på basis af:</span></span></span><table border="0" cellpadding="0" cellspacing="0" style="line-height: 16px;width:160px" class=" cke_show_border"><tbody><tr><td style="vertical-align:top; width:13px"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Arbejdsløn JF.<br>tværfaglig overenskomst<br>mellem KA og KRIFA</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Omkostninger ved afløsning<br>ifm. ferie og sygdom</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Kvalitetssikring efter aftale</span></span></span></td></tr><tr><td><div style="height:10px"><br></div></td></tr><tr><td style="vertical-align:top"><span style="font-size:9px"><span style="color:#7b7c7e"><span style="font-family:Gothambook">•</span></span></span></td><td style="vertical-align:top"><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Miljøskånsomme rengørings-midler og -remedier i overenstemmelse med vores overordnede miljø politik</span></span></span></td></tr></tbody></table><br><span style="font-size:9px"><span style="font-family:Gothambook"><span style="color:#7b7c7e">Nærværende tilbud er gældende til den 1. marts 2026.&nbsp;</span></span></span></div></td></tr></tbody></table></div></td><td id="facaders_margin" style="vertical-align:top ; padding-top: 65px;"><table cellpadding="5" cellspacing="0" id="facaderensFliserens" style="color:#333333; line-height:9px; padding-left:20px; /*! padding-top:65px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;/*! width: 70%; */width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Facaderens &amp; Fliserens (1008)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;width: 10%;">Responstid</span></td><td style="background-color:#9cc007;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;margin-left: 16px;"><span style="font-size:9px; font-family:Gothambook;/*! margin-right: 37px; *//*! padding: ; *//*! position: absolute; *//*! right: 155px; */">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20note%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName8"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="glarmester" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Glarmester (1009)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td colspan="1" style="background-color:#9cc007;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Normal%20arbejdstid%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Overtid%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20L%C3%A6rling%20%2D%2D%3E--><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Weekend%20%2D%2D%3E--><tr style="background-color:#eef3da;"><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><!--{cke_protected}{C}%3C!%2D%2D%20Footer%20note%20%2D%2D%3E--><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName9"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="Porte" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75px;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Porte/Døre &amp; Læsseramper (Montør) (1010)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Responstid</span></td><td style="background-color:#9cc007; text-align:right;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:15%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 kr. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName10"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table><table cellpadding="5" cellspacing="0" id="gulve" style="color:#333333; line-height:9.5px; padding-left:20px; /*! padding-top:20px; */ width:92%;padding-bottom: 30px;" class=" cke_show_border"><tbody><tr><td colspan="2" style="background-color:#9cc007;width: 75%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Gulve Epoxy og Industri (1011)</span></td><td style="background-color:#9cc007;width: 10%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;width: 10%;">Responstid</span></td><td style="background-color:#9cc007; text-align:right;width: 20%;"><span style="font-size:10px; font-family:Gothambold; color:#ffffff;">Timesats</span></td></tr><tr><td style="border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Normal arbejdstid</span></div><br><br></td><td style="border-bottom:.5px solid #9cc007; width:47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage<br>Akuttillæg pr. opkald på 375 kr.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:10%; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="border-bottom:.5px solid #9cc007; width:20%; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">500 kr.</span><br><br></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Overtid</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;width: 47%;"><span style="font-size:9px; font-family:Gothambook;">kl. 16:00 - 07:00 hverdage<br>Vagttillæg pr. opkald på 750 kr. pr. lokation.</span><br><br></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">5 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">700 kr.</span><br><br></td></tr><tr><td style="border-bottom:.5px solid #9cc007;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Lærling</span></div></td><td style="border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 07:00 - 16:00 hverdage</span></td><td style="border-bottom:.5px solid #9cc007; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">-</span></td><td style="border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">450 kr.</span></td></tr><tr><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; width:30%;"><div><span style="
                    font-size:9px;
                    font-family: Gothambold;
                    color: black;
                    ">Arbejdstid i weekend</span></div><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007;"><span style="font-size:9px; font-family:Gothambook;">kl. 00:00 - 00:00 weekend<br>Vagttillæg pr. opkald på DKK1.200 k. pr. lokation.</span></td><td style="border-bottom:.5px solid #9cc007; background-color:#eef3da; text-align:center;"><span style="font-size:9px; font-family:Gothambook;">4 timer</span><br><br></td><td style="background-color:#eef3da; border-bottom:.5px solid #9cc007; text-align:right;"><span style="font-size:9px; font-family:Gothambook;">800 kr.</span><br><br></td></tr><tr><td colspan="4" style="/*! border-bottom:1px solid #9cc007; *//*! font-size:7.5px; *//*! color: black; */font-family: Gothambook;font-size: 7pt;color: #333333;">Der afregnes per påbegyndt time fra ankomst til afgang fra <span id="kundeName11"> {KUNDE} </span> lokationer.<br><br></td></tr></tbody></table></td></tr></tbody></table>`;

                // Inject table HTML into DOM
                $('#remove_facaderensFliserens').html(properHtmlfacaderens_tables).show();
   
                // Show/hide Elektriker
                @if($data->facaderensFliserens_cb == 1)
                    $('#facaderensFliserens').show();
                @else
                    $('#facaderensFliserens').hide();
                @endif

                // Show/hide VVS
                @if($data->glarmester_cb == 1)
                    $('#glarmester').show();
                @else
                    $('#glarmester').hide();
                @endif
                @if($data->Porte_cb == 1)
                    $('#Porte').show();
                @else
                    $('#Porte').hide();
                @endif

                // Show/hide VVS
                @if($data->gulve_cb == 1)
                    $('#gulve').show();
                @else
                    $('#gulve').hide();
                @endif
            @endif
          
            $('#rengoringcheck').toggle({{ $data->rengoring_cb == 1 ? 'true' : 'false' }});
            $('#Vicevrt').toggle({{ $data->Vicevrt_cb == 1 ? 'true' : 'false' }});
            $('#remove_materialer').toggle({{ $data->materialer_cb == 1 ? 'true' : 'false' }}); 
            @if($total_no_of_rows > 0)
            var properHtml1 = '<div id="lokaler_remove_section1" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';            var properHtml4 = '<div id="lokaler_remove_section4" style="page-break-after: always" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';
            var properHtml4 = '<div id="lokaler_remove_section4" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div>';    
            $('#lokaler_remove_section').show();
            $('#lokaler_remove_section1').replaceWith(properHtml1);
            $('#lokaler_remove_section1').attr('style', 'page-break-after: always').show();

            $('#lokaler_remove_section2').show();
            $('#lokaler_remove_section3').show();
            $('#lokaler_remove_section4').replaceWith(properHtml4);
            $('#lokaler_remove_section4').attr('style', 'page-break-after: always').show();

            @else
            $('#lokaler_remove_section').hide();
            $('#lokaler_remove_section1').hide();
            $('#lokaler_remove_section2').hide();
            $('#lokaler_remove_section3').hide();
            $('#lokaler_remove_section4').hide();
            @endif
            $("#totalPrice").html('DKK {{ (!empty($totalPrice) && $totalPrice > 0)?number_format($totalPrice,2,",","."):"0,00" }}');
            $('#basisydelse').html('{{$basisydelse}}');
            $(".totalPrice").html('DKK {{ (!empty($data->priceNormal) && $data->priceNormal > 0)?number_format($data->priceNormal,2,",","."):0 }}');
            $("#skriver").html('DKK {{ str_replace(' ', '', strtoupper(convert_number_to_words($totalPrice))) }}');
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

 

            $("#replaceKontaktPersonBases").replaceWith('<div style="position:relative; top:-15px;" id="replaceKontaktPersonBases"><span style="font-size: small; font-family: arial, helvetica, sans-serif;">{{ (isset($user_metadata->first_name)?$user_metadata->first_name:'').' '.(isset($user_metadata->last_name)?$user_metadata->last_name:'') }}</span></div>'); //Brugerens info

            @php
            $kvm = 0;
            $antal = -1;
            // foreach ($data->kvm as $k) 
            // {
            //     $k = str_replace('.','',$k);
            //     $k = str_replace(',','.',$k);
            //     $kvm = $kvm + $k;
            //     $antal++;
            // }
          
            foreach($lokalerTotal_db as $k)
            {
                $kvm = $kvm + $k->kvm;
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
            $("#dig_formate_smp_new2").replaceWith('<span id="dig_formate_smp_new2">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new3").replaceWith('<span id="dig_formate_smp_new3">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new4").replaceWith('<span id="dig_formate_smp_new4">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new5").replaceWith('<span id="dig_formate_smp_new5">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new6").replaceWith('<span id="dig_formate_smp_new6">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new7").replaceWith('<span id="dig_formate_smp_new7">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new8").replaceWith('<span id="dig_formate_smp_new8">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new9").replaceWith('<span id="dig_formate_smp_new9">{{ $firstDig }}</span>');
            $("#dig_formate_smp_new10").replaceWith('<span id="dig_formate_smp_new10">{{ $firstDig }}</span>');
            $("#teble_index").replaceWith('<div id="teble_index">{{ $indexList }}</div>').addClass('mceNonEditable'); 
            $("#replaceIndexLists").replaceWith('<div id="replaceIndexLists">{{ $indexLists }}</div>').addClass('mceNonEditable'); 
            $("#replaceClientList").replaceWith('<div id="replaceClientList"><?= isset($clientList)?$clientList:'' ?></div>').addClass('mceNonEditable');
            $("#replaceServiceList").html('<div style="line-height:19px"><span style="font-size: 12px;"><span style="font-family: arial, helvetica, sans-serif;">{{ $docList }}</span></span></div>');

            <?php
            if($sliderBreak == 3)
            {
            ?>
                $("#sliderBreak").replaceWith('<div id="sliderBreak"><div style="page-break-after: always" aria-label="Page Break" class="cke_pagebreak" contenteditable="false" data-cke-display-name="pagebreak" data-cke-pagebreak="1" title="Page Break"></div></div>'); 
            <?php 
            }
            else
            {
            ?>
           
                $("#sliderBreak").replaceWith('<div id="sliderBreak" style="line-height:0;"></div>');
            <?php 
            }
            ?>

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
            $("#virksomhedHeader5").replaceWith('<span id="virksomhedHeader5">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader6").replaceWith('<span id="virksomhedHeader6">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader7").replaceWith('<span id="virksomhedHeader7">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader8").replaceWith('<span id="virksomhedHeader8">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader9").replaceWith('<span id="virksomhedHeader9">{{ isset($virksomhedHeader)?$virksomhedHeader:'' }}</span>');
            $("#virksomhedHeader10").replaceWith('<span id="virksomhedHeader10">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}s</span>');
            $("#virksomhedHeader11").replaceWith('<span id="virksomhedHeader11">{{ isset($virksomhedHeader)?$virksomhedHeader:''}}&acute;s</span>');
            $("#virksomhedHeader12").replaceWith('<span id="virksomhedHeader12"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader13").replaceWith('<span id="virksomhedHeader13"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader14").replaceWith('<span id="virksomhedHeader14"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader15").replaceWith('<span id="virksomhedHeader15"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');
            $("#virksomhedHeader16").replaceWith('<span id="virksomhedHeader16"> {{ isset($virksomhedHeader)?$virksomhedHeader:'' }} </span>');


            $("#adresseHeader").replaceWith('<span id="adresseHeader">{{ isset($adresseHeader)?$adresseHeader:'' }}</span>');
            $("#adresseHeader1").replaceWith('<span id="adresseHeader1">{{ isset($adresseHeader)?$adresseHeader:'' }}</span>');
            $("#adresseHeader2").replaceWith('<span id="adresseHeader2">{{ isset($adresseHeader)?$adresseHeader:'' }}</span>');
            $("#zipHeader").replaceWith('<span id="zipHeader">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader1").replaceWith('<span id="zipHeader1">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            $("#zipHeader2").replaceWith('<span id="zipHeader2">{{ isset($zipHeader)?$zipHeader:'' }}</span>');
            
            $("#byHeader").replaceWith('<span id="byHeader">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader1").replaceWith('<span id="byHeader1">{{ isset($byHeader)?$byHeader:'' }}</span>');
            $("#byHeader2").replaceWith('<span id="byHeader2"> {{ isset($byHeader)?$byHeader:'' }} </span>');
            
            $("#kontaktpersonHeader").replaceWith('<span id="kontaktpersonHeader"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader1").replaceWith('<span id="kontaktpersonHeader1"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');
            $("#kontaktpersonHeader2").replaceWith('<span id="kontaktpersonHeader2"> {{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'' }} </span>');

            $("#kontaktcompanyspace1").replaceWith('<span id="kontaktcompanyspace1">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');
            $("#kontaktcompanyspace2").replaceWith('<span id="kontaktcompanyspace2">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');
            $("#kontaktcompanyspace3").replaceWith('<span id="kontaktcompanyspace3">{{ isset($kontaktcompanyspace)?$kontaktcompanyspace:'' }}</span>');


			$("#kontaktcompany").replaceWith('<span id="kontaktcompany">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
			$("#kontaktcompany1").replaceWith('<span id="kontaktcompany1">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
			console.log('2. tried to change kontaktcompany1');
            $("#kontaktcompany2").replaceWith('<span id="kontaktcompany2">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
            $("#kontaktcompany3").replaceWith('<span id="kontaktcompany3">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');
            $("#kontaktcompany4").replaceWith('<span id="kontaktcompany4">{{ isset($kontaktcompany)?$kontaktcompany:'' }}</span>');

            $("#kontaktpersonHeaderSAftale3").replaceWith('<span id="kontaktpersonHeaderSAftale3">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale4").replaceWith('<span id="kontaktpersonHeaderSAftale4">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale5").replaceWith('<span id="kontaktpersonHeaderSAftale5">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');
			$("#kontaktpersonHeaderSAftale6").replaceWith('<span id="kontaktpersonHeaderSAftale6">{{ isset($kontaktpersonHeader)?$kontaktpersonHeader:'&nbsp;' }}</span>');

            $("#datoHeader").replaceWith('<span id="datoHeader"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader1").replaceWith('<span id="datoHeader1"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader2").replaceWith('<span id="datoHeader2"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader3").replaceWith('<span id="datoHeader3"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader4").replaceWith('<span id="datoHeader4"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader5").replaceWith('<span id="datoHeader5"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader6").replaceWith('<span id="datoHeader6"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader8").replaceWith('<span id="datoHeader8"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#datoHeader9").replaceWith('<span id="datoHeader9"> {{ isset($datoHeader)?$datoHeader:'' }} </span>');
            $("#kundeName").replaceWith('<span id="kundeName"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName2").replaceWith('<span id="kundeName2"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName3").replaceWith('<span id="kundeName3"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName4").replaceWith('<span id="kundeName4"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName5").replaceWith('<span id="kundeName5"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName6").replaceWith('<span id="kundeName6"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName7").replaceWith('<span id="kundeName7"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName8").replaceWith('<span id="kundeName8"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName9").replaceWith('<span id="kundeName9"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName10").replaceWith('<span id="kundeName10"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName11").replaceWith('<span id="kundeName11"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName12").replaceWith('<span id="kundeName12"> {{ isset($kundeName)?$kundeName:'' }} </span>');
            $("#kundeName13").replaceWith('<span id="kundeName13"> {{ isset($kundeName)?$kundeName:'' }} </span>');

            $("#tilbud_number_smp_new").replaceWith('<span id="tilbud_number_smp_new">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            $("#tilbud_number_smp_new2").replaceWith('<span id="tilbud_number_smp_new2">{{ isset($tilbud_number_smp_new)?$tilbud_number_smp_new:'' }}</span>');
            setTimeout(function() {
                let content_contentHeader = $("#div_contentHeader").html();
                content_contentHeader = content_contentHeader.replace("&amp;#039;", "`");
                CKEDITOR.instances['contentHeader'].setData(content_contentHeader);
                CKEDITOR.instances['contentFooter'].setData($("#div_contentFooter").html());
            }, 3500);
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
            // $("#globalPriceHoved").text('DKK {{ ($data->extraHoved > 0)?number_format((float)$data->extraHoved,2,",","."):'' }}');
            $("#globalPriceHoved").text('DKK {{ !empty($data->extraHoved)?$data->extraHoved:'' }}');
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
        $('#submit').click(function(){  
           $('#priForm').attr('action', "@php if(isset($ptype) && $ptype == 'E'){ echo secure_url('/tilbud/tekstforedit/'.$id); } else { echo secure_url('/tilbud/tekstPopup/'.$id); }@endphp");
           $('#priForm').attr('target', '_self');
           // alert('111111111111111111111111111');
           window.parent.document.getElementById('openPopup').value = 2;
           openPopup = window.parent.document.getElementById('openPopup').value; 
           // alert('11111 ===== '+openPopup);
           // document.getElementById('openPopup').value = 2;
           // $('#openPopup').parent().val(2);
        });
        $('#psubmit').click(function(){
            $('#priForm').attr('action', "{{ secure_url('/tilbud/previewtekstforedit/'.$id.'/'.$ptype.'/'.@$foredit_id) }}");
            $('#priForm').attr('target', '_blank');
            window.parent.document.getElementById('openPopup').value = 2;
            openPopup = window.parent.document.getElementById('openPopup').value; 
           // alert('22222 ===== '+openPopup);
            // document.getElementById('openPopup').value = 2;
            // alert('2222222222222222222222222222');
            // $('#openPopup').parent().val(2);
        });
        $(window).on('load', function(){
            // setTimeout(function() {
                window.parent.document.getElementById('changeEditor').value = 0;
                $('#submit').show("slow");
            // }, 1000);
        });
//     function singlePDFGen(){
//         var header = CKEDITOR.instances['contentHeader'].getData();
//          var footer = CKEDITOR.instances['contentFooter'].getData();
//          $("#genloading").show();
//          var body = "";
//          var check = true;

//         $("textarea").each(function() {
//         if ($("#" + $(this).attr('id').substr(7).toLowerCase()).hasClass("active"))
//          {
//          body = CKEDITOR.instances[$(this).attr('id')].getData();
//         }
//        });
//                    var sendContent = "";
//                    if ($("#header").is(":visible"))
//                     {
//                        sendContent += header;
//                        check = false;
//                     }
//                     sendContent += body;

//                     if ($("#footer").is(":visible"))
//                     {
//                        sendContent += footer;
//                        check = false;
//                     }
                   
//         // $("#singleContent").val(body);
//         // $("#contentType").val((check) ? 1 : 0);
//         // $("#singlePDFForm").submit();

//           $.post("{{ secure_url('/pdfsigview') }}",
//           {
//             singleContent: body,
//             tilbutID: "{{ $tilbud->id }}",
//             cmpID: "{{ $fetchCompany->id }}",
//             _token: "{{ csrf_token() }}",
//           },
//           function(data, status){
//             var js = JSON.parse(data);
//             if(js.status == '1'){
//               var strWindowFeatures = "menubar=yes,location=yes,resizable=yes,scrollbars=yes,status=yes";
//             windowObjectReference = window.open("{{ secure_url('/') }}/"+js.url, "PDF Preview", strWindowFeatures, "_blank"); 
//               $("#genloading").hide(); 
//             }
//           });

// }

  </script>   
  
@endsection
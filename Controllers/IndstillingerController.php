<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Str;

use Config;
use Redirect;
use Session;
use DateTime;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use App\Mailchimpcustom\MyMailChimp;
use Illuminate\Support\Facades\Validator;


class IndstillingerController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->isActive();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $randomDate = new DateTime();
            
            $mainheading = 'Indstillinger';
            $fetchCompany = array();
            
            $fetchCompany = DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
            
            


            $medarbejder = DB::table('users')
            ->join('users_metadata','users_metadata.user_id','=','users.id')
            ->join('users_companies','users_companies.user_id','=','users.id')
            ->where('users_companies.company_id','=',$fetchCompany->id)
            ->get(array('users.default','users.email','users.password','users.permissions','users.status','users.id','users_metadata.first_name','users_metadata.last_name','role'));
            
            $besked = Session::get('message');

            $tilbud = json_decode($fetchCompany->setting_offers);

            $extention = $this->extention(md5($fetchCompany->id));
            $is_file = public_path('virksomhedLogo/'.md5($fetchCompany->id).$extention);
            $img =  secure_url('virksomhedLogo/'.md5($fetchCompany->id).$extention);
            
            $has_admin = $this->has_access('is_admin');
            $menu = 'home';  
            return view('/indstillinger/indstillinger', [
                                                            'mainheading' => $mainheading, 
                                                            'fetchCompany' => $fetchCompany,
                                                            'medarbejder'  => $medarbejder,
                                                            'besked'       => $besked,
                                                            'tilbud'       => $tilbud,
                                                            'is_file'      => $is_file,
                                                            'img'          => $img,
                                                            'has_admin'    => $has_admin,
                                                            'menu'         => $menu
                                                        ]);
        }
    }
    
    public function stamdata()
    {
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Indstillinger';
            $fetchCompany = array();
            $randomDate = new DateTime();
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
            $tilbud = json_decode($fetchCompany->setting_offers);
            if (auth()->user()->role === 'salg' || auth()->user()->role === 'employee') {
                abort(403, 'Unauthorized access.');
            }
            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/indstillinger/indstillingerstamdata', [
                                                                    'mainheading' => $mainheading,
                                                                    'fetchCompany' => $fetchCompany,
                                                                    'tilbud'      => $tilbud,
                                                                    'randomDate'  => $randomDate,
                                                                    'has_admin'   => $has_admin,
                                                                    'menu' => $menu
                                                                ]);
        }
    }

    public function logo()
    {
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Indstillinger';
            $fetchCompany = array();
            $randomDate = new DateTime();
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
            
            $tilbud = json_decode($fetchCompany->setting_offers);

            $extention = $this->extention(md5($fetchCompany->id));
            $is_file = public_path('virksomhedLogo/'.md5($fetchCompany->id).$extention);
            if(is_file($is_file))
            {
                $img = secure_url('virksomhedLogo/'.md5($fetchCompany->id).$extention);
            }
            else
            {
                $img = secure_url('_assets/img/FF4D00-0.2.png');
            }

            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/indstillinger/indstillingerlogo', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany, 
                                                'is_file' => $is_file,
                                                'img' => $img,
                                                'randomDate'  => $randomDate,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu
                                            ]);
        }
    }

    public function prisertilbud()
    {
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Indstillinger';
            $fetchCompany = array();
            $randomDate = new DateTime();
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
            $tilbud = json_decode($fetchCompany->setting_offers);
            if (auth()->user()->role === 'salg' || auth()->user()->role === 'employee') {
                abort(403, 'Unauthorized access.');
            }
            if($fetchCompany->member_ship == 'pro')
            {
                $lokaletypes = array();
                $setting_lokaletypes = array();
                $setting_lokaletypes = json_decode($fetchCompany->setting_lokaletypes);
                if(isset($setting_lokaletypes))
                {
                    foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                    {
                        $lokaletypes[$index] = $setting_lokaletype;
                    }
                }

                $lokaletypes2 = array();
                $setting_lokaletypes_programcodes = array();
                $setting_lokaletypes_programcodes = json_decode($fetchCompany->setting_lokaletypes_programcode);
                if(isset($setting_lokaletypes_programcodes))
                {
                    foreach($setting_lokaletypes_programcodes as $index_program=>$setting_lokaletypes_programcode)
                    {
                        $lokaletypes2[$index_program] = $setting_lokaletypes_programcode;
                    }
                }
            }

            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/indstillinger/indstillingerprisertilbud', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany, 
                                                'tilbud' => $tilbud,
                                                'randomDate'  => $randomDate,
                                                'lokaletypes' => (isset($lokaletypes) && !empty($lokaletypes) && count($lokaletypes) > 0)?$lokaletypes:[],
                                                'lokaletypes2' => (isset($lokaletypes2) && !empty($lokaletypes2) && count($lokaletypes2) > 0)?$lokaletypes2:[],
                                                'has_admin' => $has_admin,
                                                'menu' => $menu
                                            ]);
        }
    }

    public function medarbejder()
    {  
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Indstillinger';
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
            if (auth()->user()->role === 'salg' || auth()->user()->role === 'employee') {
                abort(403, 'Unauthorized access.');
            }
            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/indstillinger/indstillingermedarbejder', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu
                                            ]);
        }
    }

    public function getLokaleTypeVal(Request $request)
    {
        $input = array();
        $input = $request->input();
        
        $fetchCompany = array();
        $fetchCompany = DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first();
        $setting_lokaletypes = json_decode($fetchCompany->setting_lokaletypes);
        
        $lokaletype_data = array();
		$match = 0;
        $val = 100;
        if(isset($setting_lokaletypes) && !empty($setting_lokaletypes))
        {             
            foreach($setting_lokaletypes AS $k=>$setting_lokaletype)
            {
                $lokaletype_data[$k] = $setting_lokaletype;
                if($k == $input['lokaletypeId'])
                {
                    $val = $setting_lokaletype;
                    $match++;
                    break;
                }
            }
        }
        return "Y__".$val;
    }

    public function lokaletype_data(Request $request)
    {
        $input = array();

        $for = $request->input('for');
        $help = $request->input('help');
        $term = @$request->input('term');
        $page = $request->input('page');
        if($for == 'getLokalType')
        {
            if($page == '' || empty($page) || !isset($page))
            {
                $page = 1;
            }
            $resultCount = 25;

            $offset = ($page - 1) * $resultCount;
            if($offset == '' || empty($offset) || !isset($offset))
            {
                $offset = 0;
            }
            $company_id = $help;
            $result_company = DB::table('companies')->where('id','=',$company_id)->get();
            $lokaletypes = array();
            foreach($result_company as $row_company)
            {
                if($row_company->setting_lokaletypes != '')
                {
                    foreach(json_decode($row_company->setting_lokaletypes) as $index=>$setting_lokaletype)
                    {
                        $lokaletypes[$index] = $setting_lokaletype;
                    }
                    
                }
            }

            if($term != '')
            {
                $result = DB::table('setting_lokaler')
                            ->where('lokale_navn','LIKE','%'.$term.'%')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->where('lokale_navn','LIKE','%'.$term.'%')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            else
            {
                $result = DB::table('setting_lokaler')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            
            $records = array();
            
            
            foreach($result as $i=>$row)
            {
                if(!empty($lokaletypes[$row->id]))
                {
                    $lokaletypeVal = $lokaletypes[$row->id];
                }
                else 
                {
                    $lokaletypeVal = 100;    
                }

                $records[$i]['id'] = $row->id;
                $records[$i]['text'] = $row->lokale_navn.' ('.$lokaletypeVal.'%)';
                $records[$i]['selected'] = false;
            }

            $count = $result_count;
            $endCount = $offset + $resultCount;
            $morePages = false;

            $arr = array();
            $arr['results'] = $records;
            $arr['pagination'] = array("more"=> $morePages);
            
            return json_encode($arr);
        }
        elseif($for == 'tilbud')
        {
            $txtLokalerValue = $request->input('txtLokalerValue');
            $frmLokalerValue = array();
            if($txtLokalerValue != '')
            {
                $frmLokalerValue_arr = array();
                $frmLokalerValue_sub_arr = array();
                $frmLokalerValue = array();
                $frmLokalerValue_arr = explode('|', $txtLokalerValue);
                foreach($frmLokalerValue_arr AS $k=>$frmLokalerValue_array)
                {
                    $frmLokalerValue_sub_arr = explode(':', $frmLokalerValue_array); 
                    $frmLokalerValue[$frmLokalerValue_sub_arr[0]] = $frmLokalerValue_sub_arr[1];
                }
            }
            if($page == '' || empty($page) || !isset($page))
            {
                $page = 1;
            }
            $resultCount = 25;

            $offset = ($page - 1) * $resultCount;

            if($offset == '' || empty($offset) || !isset($offset))
            {
                $offset = 0;
            }

            if($term != '')
            {
                $result = DB::table('setting_lokaler')
                            ->where('lokale_navn','LIKE','%'.$term.'%')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->where('lokale_navn','LIKE','%'.$term.'%')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            else 
            {
                $result = DB::table('setting_lokaler')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }

            $records = array();
            $lokaletypes = array();
            $lokaletypes = $frmLokalerValue;
            foreach($result as $i=>$row)
            {
                if(!empty($lokaletypes[$row->id]))
                {
                    $lokaletypeVal = $lokaletypes[$row->id];
                }
                else 
                {
                    $lokaletypeVal = 100;    
                }
                
                $records[$i]['id'] = $row->id;
                $records[$i]['text'] = $row->lokale_navn.' ('.$lokaletypeVal.'%)';
                $records[$i]['selected'] = false;
            }

            $count = $result_count;
            $endCount = $offset + $resultCount;
            $morePages = false;

            $arr = array();
            $arr['results'] = $records;
            $arr['pagination'] = array("more"=> $morePages);
            
            return json_encode($arr);
        }
    }
    
    public function lokaletype_data2(Request $request)
    {
        $input = array();

        $for = $request->input('for');
        $help = $request->input('help');
        $term = @$request->input('term');
        $page = $request->input('page');

        $koder = array( 176 => 'FF1',    
                        175 => '0xx',            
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
                        111 => '777'
                    );

        if($for == 'getLokalType')
        {
            if($page == '' || empty($page) || !isset($page))
            {
                $page = 1;
            }
            $resultCount = 25;

            $offset = ($page - 1) * $resultCount;
            if($offset == '' || empty($offset) || !isset($offset))
            {
                $offset = 0;
            }
            $company_id = $help;
            $result_company = DB::table('companies')->where('id','=',$company_id)->get();
            // echo "<pre>";
            // print_r($result_company);
            // echo "</pre>";
            // die();
            $lokaletypes = array();
            $programCodes = array();
            foreach($result_company as $row_company)
            {
                if($row_company->setting_lokaletypes != '')
                {
                    foreach(json_decode($row_company->setting_lokaletypes) as $index=>$setting_lokaletype)
                    {
                        $lokaletypes[$index] = $setting_lokaletype;
                    }  
                }
    
                if($row_company->setting_lokaletypes_programcode != '')
                {
                    foreach(json_decode($row_company->setting_lokaletypes_programcode) as $index_pc=>$setting_lokaletypes_programcode)
                    {
                        if($setting_lokaletypes_programcode != null)
                        {
                            $programCodes[$index_pc] = $setting_lokaletypes_programcode;
                        }
                    }

                }
            }

           
            if($term != '')
            {
                $result = DB::table('setting_lokaler')
                            ->where('lokale_navn','LIKE','%'.$term.'%')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->where('lokale_navn','LIKE','%'.$term.'%')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            else
            {
                $result = DB::table('setting_lokaler')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            
            $records = array();
            
            
            foreach($result as $i=>$row)
            {
                if(!empty($lokaletypes[$row->id]))
                {
                    $lokaletypeVal = $lokaletypes[$row->id];
                }
                else 
                {
                    $lokaletypeVal = 100;    
                }

                $records[$i]['id'] = $row->id;
                // $records[$i]['text'] = $row->lokale_navn.'('.$row->id.')';
                $mystrpc1 = !empty($programCodes[$row->id])?' ('.$koder[$programCodes[$row->id]].')' : '';
                $records[$i]['text'] = $row->lokale_navn.$mystrpc1;
                $records[$i]['selected'] = false;
            }

            $count = $result_count;
            $endCount = $offset + $resultCount;
            $morePages = false;

            $arr = array();
            $arr['results'] = $records;
            $arr['pagination'] = array("more"=> $morePages);
            
            return json_encode($arr);
        }
        elseif($for == 'tilbud')
        {
            $txtLokalerValue = $request->input('txtLokalerValue');
            $frmLokalerValue = array();
            if($txtLokalerValue != '')
            {
                $frmLokalerValue_arr = array();
                $frmLokalerValue_sub_arr = array();
                $frmLokalerValue = array();
                $frmLokalerValue_arr = explode('|', $txtLokalerValue);
                foreach($frmLokalerValue_arr AS $k=>$frmLokalerValue_array)
                {
                    $frmLokalerValue_sub_arr = explode(':', $frmLokalerValue_array); 
                    $frmLokalerValue[$frmLokalerValue_sub_arr[0]] = $frmLokalerValue_sub_arr[1];
                }
            }
            // echo "<pre>";
            // print_r($frmLokalerValue);
            // echo "</pre>";
            // die();
            if($page == '' || empty($page) || !isset($page))
            {
                $page = 1;
            }
            $resultCount = 25;

            $offset = ($page - 1) * $resultCount;

            if($offset == '' || empty($offset) || !isset($offset))
            {
                $offset = 0;
            }

            if($term != '')
            {
                $result = DB::table('setting_lokaler')
                            ->where('lokale_navn','LIKE','%'.$term.'%')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->where('lokale_navn','LIKE','%'.$term.'%')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }
            else 
            {
                $result = DB::table('setting_lokaler')
                            ->orderby('lokale_navn','ASC')
                            ->get(array('setting_lokaler.id', 'setting_lokaler.lokale_navn'));

                $result_count = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->count();
            }



            $records = array();
            $lokaletypes = array();
            $lokaletypes = $frmLokalerValue;
            
            foreach($result as $i=>$row)
            {
                $records[$i]['id'] = $row->id;
                $mystrpc2 = !empty($lokaletypes[$row->id])?' ('.$koder[$lokaletypes[$row->id]].')' : '';
                $records[$i]['text'] = $row->lokale_navn.$mystrpc2;
                $records[$i]['selected'] = false;
            }

            $count = $result_count;
            $endCount = $offset + $resultCount;
            $morePages = false;

            $arr = array();
            $arr['results'] = $records;
            $arr['pagination'] = array("more"=> $morePages);
            
            return json_encode($arr);
        }
    }

    public function getProgramCodeData(Request $request)
    {
        $input = array();
        $input = $request->input();

        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        
        $records = array();
        $koder = array( 176=> 'FF1',
                        175 => '0xx',            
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
                        111 => '777'
                    );
        $records = array();

        $for = $request->input('for');
        $help = $request->input('help');
        $term = @$request->input('term');
        $page = $request->input('page');
        $pcId = @$request->input('pcId');
        if($for == 'getProgramCode')
        {
            if($page == '' || empty($page) || !isset($page))
            {
                $page = 1;
            }
            $resultCount = 25;

            $offset = ($page - 1) * $resultCount;
            if($offset == '' || empty($offset) || !isset($offset))
            {
                $offset = 0;
            }
            $company_id = $help;
            
            if($term != '')
            {
                $koder_arr = array();
                $a = 0;
                foreach($koder as $i=>$row)
                {
                    if($term == $row)
                    {
                        $koder_arr[$i] = $row;
                    }
                }
                foreach($koder_arr as $i_arr=>$row_arr)
                {
                    $records[$a]['id'] = $i_arr;
                    $records[$a]['text'] = $row_arr;

                    $records[$a]['selected'] = false;
                    $a++;
                }
                
            }
            else 
            {
                $a = 0;
                foreach($koder as $i=>$row)
                {
                    $records[$a]['id'] = $i;
                    $records[$a]['text'] = $row;

                    $records[$a]['selected'] = false;
                    $a++;
                }
            }
            $morePages = false;
            $arr = array();
            $arr['results'] = $records;
            $arr['pagination'] = array("more"=> $morePages);
            
            return json_encode($arr);
        }


       
    }

    public function opretLokaleTypeProgramCodes(Request $request)
    {
        $input = array();
        $input = $request->input();

        $fetchCompany = array();
        $fetchCompany = DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));
        $setting_lokaletypes_programcodes =  json_decode($fetchCompany->setting_lokaletypes_programcode);

        $lokaletype_data = array();
        $match = 0;
        // echo "<pre>";
        //     print_r($setting_lokaletypes_programcodes);
        //     echo "</pre>";
        //     die();
        if(!empty($setting_lokaletypes_programcodes))
        {
            
            foreach($setting_lokaletypes_programcodes AS $k=>$setting_lokaletypes_programcode)
            {
                $lokaletype_data[$k] = $setting_lokaletypes_programcode;
                if($k == $input['lokaletype'])
                {
                    $match++;
                    // break;
                }
            }
        }
        
        if ($match > 0)
		{
            $lokaletype_data[$input['lokaletype']] = $input['programCode'];
            $json_lokaletype_data = json_encode($lokaletype_data);
            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(array('setting_lokaletypes_programcode' => $json_lokaletype_data));
            return 'C__'.$input['programCode'];
        }
        else 
        {
            $lokaletype_data[$input['lokaletype']] = $input['programCode'];
            $json_lokaletype_data = json_encode($lokaletype_data);
            
            
            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(array('setting_lokaletypes_programcode' => $json_lokaletype_data));

            return 'Y__<input type="hidden" name="txtLokalerId2['.$input['lokaletype'].']" id="txtLokalerId2_'.$input['lokaletype'].'" value="'.$input['lokaletype'].'"/>
					<input type="hidden" name="txtProgramCode['.$input['lokaletype'].']" id="txtProgramCode_'.$input['lokaletype'].'" class="form-control"  value="'.$input['programCode'].'">';
            
        }
     
    }


    public function opretLokaleType(Request $request)
    {
        $input = array();
        $input = $request->input();
   
        $fetchCompany = array();
        $fetchCompany = DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));

        $setting_lokaletypes =  json_decode($fetchCompany->setting_lokaletypes);

		$lokaletype_data = array();
        $match = 0;
        if(isset($setting_lokaletypes) && !empty($setting_lokaletypes))
        {
            foreach($setting_lokaletypes AS $k=>$setting_lokaletype)
            {
                $lokaletype_data[$k] = $setting_lokaletype;
                if($k == $input['lokaletype'])
                {
                    $match++;
                    // break;
                }
            }
        }
        
        if ($match > 0)
		{
            $lokaletype_data[$input['lokaletype']] = $input['lokaletypeValue'];
			$json_lokaletype_data = json_encode($lokaletype_data);
            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(array('setting_lokaletypes' => $json_lokaletype_data));
			return 'C__'.$input['lokaletypeValue'];
        }
        else
        {
            $lokaletype_data[$input['lokaletype']] = $input['lokaletypeValue'];
			$json_lokaletype_data = json_encode($lokaletype_data);

            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(array('setting_lokaletypes' => $json_lokaletype_data));

            return 'Y__<input type="hidden" name="txtLokalerId['.$input['lokaletype'].']" id="txtLokalerId_'.$input['lokaletype'].'" value="'.$input['lokaletype'].'"/>
					<input type="hidden" name="txtLokalerValue['.$input['lokaletype'].']" id="txtLokalerValue_'.$input['lokaletype'].'" class="form-control"  value="'.$input['lokaletypeValue'].'">';
			

        }
    }  


    public function savestamdata(Request $request)
    { 
        $input = array();
        $input = $request->post();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));

        $company_email_exist =DB::table('companies')
                                    ->where('c_email', '=', $input['email'])
                                    ->where('id', '!=', $fetchCompany->id)
                                    ->first();
        
        
        if($company_email_exist)
        {
            return Redirect::to('indstillinger/stamdata')->with('warning','E-mail allerede findes');
        }

            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(array(
                                'c_name' => isset($input["firma"])?$input["firma"]:'',
                                'c_email' => $input["email"],
                                'c_cvr' => isset($input["cvr"])?$input["cvr"]:'',
                                'c_adress' => $input["adresse"],
                                'c_zip' => $input["postnummer"],
                                'c_city' => $input["by"],
                                'c_phone' => $input["telefon"],
                            ));
        return Redirect::to('indstillinger/stamdata')->with('message','Virksomhedsinformation er nu opdateret');
    }
    public function savelogo(Request $request)
    {
        $input = array();
        $input = $request->post();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));


        if($request->hasfile('fileupload'))
        {
            $toDate = strtotime(date('Y-m-d H:i:s'));
            
            $filename = $request->fileupload->getClientOriginalName();
            $name = explode(".",$filename);
            if(strtolower(in_array(strtolower($name[count($name)-1]),array('jpeg','jpg','png','bmp','gif',))))
			{
                if(is_file(public_path('virksomhedLogo/', md5($fetchCompany->id).'.jpg')))
                {
                    unlink(public_path('virksomhedLogo/', md5($fetchCompany->id).'.jpg'));
                }
                $request->fileupload->storeAs('virksomhedLogo', md5($fetchCompany->id).'.jpg', 'logo');
                return Redirect::to('indstillinger/logo')->with('message','Logo uploadet');
            }
            else
            {
                return Redirect::to('indstillinger/logo')->with('message','Logo ikke ændret da filtypen ikke passer');
            }
        }
        else
        {
            return Redirect::to('indstillinger/logo')->with('message','Logo ikke ændret da filtypen ikke passer');
        }     
    }

    public function savemedarbejder(Request $request)
    { 
        $input = array();
        $input = $request->post();
 
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));

        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < 12; $i++) 
        {
		    $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
                
        $existinguser = DB::table('users')->where('email','=',$input["email"])->count();

        $emailfilter = filter_var($input["email"], FILTER_VALIDATE_EMAIL);
        if($existinguser == 1 || $emailfilter == false)
		{
            return Redirect::to('/indstillinger/medarbejder')->with('message','Din medarbejder er ikke oprettet - E-mail findes i systemet i forvejen.');
        }
        else
        {
            if($input['role'] == 'admin'){
                $permission_value = '';
            }else{
                $permission_value = '{"is_ansat":1}';
            } 
            $registerId = User::create([
                                        'name' => $input['fornavn'].' '.$input['efternavn'],
                                        'username' => $input['fornavn'].' '.$input['efternavn'],
                                        'email' => $input['email'],
                                        'password' => Hash::make($randomString),
                                        'old_password' => '',
                                        'status' => 1,
                                        'activated' => '',
                                        'permissions' => $permission_value,
                                        'role' => $input['role'],
                                        'melodi' => '',
                                        'youtubelink' => '',
                                        'type_sang' => '',
                                        'type_fest' => '',
                                        'kategorier' => '',
                                        'remember_token' => '',
                                        'default' => 0
                                    ])->id;
 
            DB::table('users_metadata')->insert(array('user_id' => $registerId,'first_name'=>$input['fornavn'],'last_name'=>$input['efternavn']));
            if($registerId > 0)
            {
                DB::table('users_companies')->insert(array('user_id'=>$registerId,'company_id'=>$fetchCompany->id));
                // $details=[
                //     'tomail' => $input['email'],
                //     'tocompany' => $fetchCompany->c_name,
                //     'toname' => $input['fornavn'].' '.$input['efternavn'],
                //     'fromname' => $input['fornavn'].' '.$input['efternavn'],
                //     'topassword' => $randomString,
                //     'subject' => 'Oprettelse af ny medarbejder på clebiz.dk',
                //     'title' => 'Velkommen til clebiz',
                //     'body' => 'This is form testing email using smtp.',
                //     'emailTemplate' => 'emails/createNewEmployee'
                // ];
                // \Mail::to($input['email'])->send(new \App\Mail\SendMail($details));

                $activation_link = "http://app.clebiz.dk/login";
                $license = $fetchCompany->member_ship;

                $frmfname = $input['fornavn'];
                $frmlname = $input['efternavn'];
                $frmEmail = $input['email'];

                $userSubject = 'Oprettelse af ny medarbejder på clebiz.dk';
                $adminSubject = 'Oprettelse af ny medarbejder på clebiz.dk'; 
                $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
                $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
                $contact_persons = $frmfname . ' ' . $frmlname;
                $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
                $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
                $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
                $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
                $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
                $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
                $userSubject_ = str_replace($to_find, $to_replace_with, $userSubject);
                $trial = true;

                $support_name = 'Clebiz';
                $sender_email = 'no-reply@clebiz.dk';
                $admain_email = 'tgh@clecoconsult.com';

                $message = array(
                    'subject' => $userSubject_,
                    'from_email' => $sender_email,
                    'to' => array(array('email' => $frmEmail, 'name' => $frmfname . ' ' . $frmlname)),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' =>
                            array(
                                array(
                                    'name' => 'EMAIL',
                                    'content' => $frmEmail),
                                array(
                                    'name' => 'user_template',
                                    'content' => true),
                                array(
                                    'name' => 'active',
                                    'content' => $activation_link),
                                array(
                                    'name' => 'username',
                                    'content' => $contact_persons_),
                                array(
                                    'name' => 'companyName',
                                    'content' => @$fetchCompany->c_name),
                                array(
                                    'name' => 'contact_person',
                                    'content' => $contact_persons_),
                                array(
                                    'name' => 'cvr',
                                    'content' => @$fetchCompany->c_cvr),
                                array(
                                    'name' => 'fromaddress',
                                    'content' => @$fetchCompany->c_adress),
                                array(
                                    'name' => 'frompost',
                                    'content' => @$fetchCompany->c_zip),
                                array(
                                    'name' => 'formby',
                                    'content' => @$fetchCompany->c_city),
                                array(
                                    'name' => 'formtlp',
                                    'content' => @$fetchCompany->c_phone),
                                array(
                                    'name' => 'package_type',
                                    'content' => @$license),
                                array(
                                    'name' => 'formemail',
                                    'content' => @$frmEmail),
    
                            ))));
    
    
                $template_content = array(
                    array(
                        'name' => 'main',
                        'content' => 'Oprettelse af ny medarbejder på clebiz.dk'),
                    array(
                        'name' => 'userpass',
                        'content' => $randomString),
                    array(
                        'name' => 'username',
                        'content' => $contact_persons_),
                    array(
                        'name' => 'contact_person',
                        'content' => $contact_persons_),
                    array(
                        'name' => 'active',
                        'content' => $activation_link),
                    array(
                        'name' => 'useremail',
                        'content' => $frmEmail),
                    array(
                        'name' => 'account_type',
                        'content' => $license),
                    array(
                        'name' => 'price',
                        'content' => ''),
                );

                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("clebiz_subscription", $template_content, $message);

                // echo "Email has been sent!";
                return Redirect::to('indstillinger')->with('message','Din medarbejder er nu oprettet.');
            }
            else
            {
                return Redirect::to('/indstillinger/medarbejder')->with('message','Din medarbejder er ikke oprettet - Dette skyldes en ukendt fejl, prøv igen.');
            }
        }
    }

    
    public function saveprisertilbud(Request $request)
    {
        $input = $setting_lokaletypes = $setting_lokaletypes_programcode = array();
        $setting_offers = array();
        $input = $request->post();

        $fetchCompany = array();
        $fetchCompany = DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.*'));
        if(!empty($fetchCompany->member_ship) && $fetchCompany->member_ship == 'pro')
        {
            $setting_offers['timeloen'] = @$input['timeloen'];
            $setting_offers['materiale'] = @$input['materiale'];
            $setting_offers['loentillaeg'] = @$input['loentillaeg'];
            $setting_offers['medarbjeder'] = @$input['medarbjeder'];
            $setting_offers['aften'] = @$input['aften'];
            $setting_offers['nat'] = @$input['nat'];
            $setting_offers['weekend'] = @$input['weekend'];
            $setting_offers['helligdagstillaeg'] = @$input['helligdagstillaeg'];
            $setting_offers['submit'] = @$input['submit'];
            $txtLokalerId = $txtLokalerValue = array();
            $txtLokalerId = @$input['txtLokalerId'];
            $txtLokalerValue = @$input['txtLokalerValue'];
            if(!empty($txtLokalerId))
            {
                foreach($txtLokalerId as $k=>$lokalerId)
                {
                    $setting_lokaletypes[$lokalerId] = isset($txtLokalerValue[$k])?$txtLokalerValue[$k]:'';
                }
            }

            $txtLokalerId2 = @$input['txtLokalerId2'];
            $txtProgramCode = @$input['txtProgramCode'];

            if(!empty($txtLokalerId2))
            {
                foreach($txtLokalerId2 as $k2=>$lokalerId2)
                {
                    $setting_lokaletypes_programcode[$lokalerId2] = isset($txtProgramCode[$k2])?$txtProgramCode[$k2]:'';
                }
            }

            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(
                            array(
                                    'setting_offers' => json_encode($setting_offers),
                                    'setting_lokaletypes' => json_encode($setting_lokaletypes),
                                    'setting_lokaletypes_programcode' => json_encode($setting_lokaletypes_programcode)		
                            )
                        );
            return Redirect::to('/indstillinger/prisertilbud')->with('message','Indstillinger til udarbejdelse af tilbud er nu opdateret');
        }
        else 
        {
            DB::table('companies')
                ->where('id','=',$fetchCompany->id)
                ->update(
                            array(
                                    'setting_offers' => json_encode(@$input)
                                )
                        );
            
            return Redirect::to('/indstillinger/prisertilbud')->with('message','Indstillinger til udarbejdelse af tilbud er nu opdateret');    
        }
    }

    public function sletmedarbejder(Request $request)
    { 
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $input = [];
            $input = $request->input();
            if(isset($input["id"]) && isset($input["kontrol"]))
            {
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.*'));
                $usersCompanies = DB::table('users_companies')->where('user_id','=',$input["id"])->where('company_id','=',$fetchCompany->id)->first(); 
                if(count((array)$usersCompanies) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }

                $brugerID = DB::table('users')
                                ->where('id','=',$input["id"])
                                ->where('password','=',$input["kontrol"])
                                ->first();  
                if(strlen($brugerID->password) >= 10)
                {
                    DB::table('users')->where('id','=',$brugerID->id)->delete();
                    DB::table('users_metadata')->where('user_id','=',$brugerID->id)->delete();
                    DB::table('users_companies')->where('user_id','=',$brugerID->id)->delete();
                    return Redirect::to('indstillinger/')->with('message','Du har hermed en mindre medarbejder.');
                }
                else 
                {
                    return Redirect::to('indstillinger/')->with('warning','Der skete en fejl så din medarbejder kunne ikke slettes.');
                }
            }
            else 
            {
                return Redirect::to('indstillinger/')->with('warning','Der skete en fejl så din medarbejder kunne ikke slettes.');
            }
        }
    }
    //Luqman code
    public function indstillingerDeaktiverKunder($id)
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        $newStatus = $user->status === '1' ? '0' : '1';

        $updateData = ['status' => $newStatus];
    
        if ($newStatus === '0') {
            // Deactivating: save password to old_password, reset password
            $updateData['old_password'] = $user->password;
            $updateData['password'] = Str::random(6);
        } else {
            // Activating: restore password from old_password
            $updateData['password'] = $user->old_password;
            $updateData['old_password'] = '';
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => $newStatus === '1' ? 'Brugeren er nu aktiv.' : 'Brugeren er nu deaktiveret.',
            'status' => $newStatus
        ]);
    }
    //Luqmna code
    public function savemedarbejderEdit($id){
 
        if($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',$id)->leftjoin('users','user_id','id')
                                ->first();    
   
            $mainheading = 'Edit Indstillinger';
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',$id)->first(array('companies.*'));
            if (auth()->user()->role === 'salg' || auth()->user()->role === 'employee') {
                 abort(403, 'Unauthorized access.');
            }
            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/indstillinger/indstillingermedarbejderedit', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'userMetaData'=>$userMetaData
                                            ]);
        }
    } 
    //Luqmanarshad469@gmail.com
    public function updatemedarbejder(Request $request, $id)
    {  
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
        ], [
            'email.unique' => 'This email already exists.',
        ]);
        $input = $request->all();
         if ($request->input('action') === 'Send nyt kodeord til medarbejder  '.$input['oldemailfetch']) {  
            // Resend new password
            // $newPassword = Str::random(10);
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $randomString = '';
            for ($i = 0; $i < 12; $i++) 
            {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
 
            // Update user password
            User::where('id', $id)->update([
                'password' => Hash::make($randomString),
            ]);

            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',$id)
                                ->first(array('companies.*'));
            // Get user email (after update)
            $user = User::findOrFail($id);  
            if($user)
            {
                $activation_link = "http://app.clebiz.dk/login";
                $license = $fetchCompany->member_ship;

                $frmfname = $input['fornavn'];
                $frmlname = $input['efternavn'];
                $frmEmail = $input['oldemailfetch'];

                $userSubject = 'Oprettelse af ny medarbejder på clebiz.dk';
                $adminSubject = 'Oprettelse af ny medarbejder på clebiz.dk'; 
                $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
                $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
                $contact_persons = $frmfname . ' ' . $frmlname;
                $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
                $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
                $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
                $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
                $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
                $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
                $userSubject_ = str_replace($to_find, $to_replace_with, $userSubject);
                $trial = true;

                $support_name = 'Clebiz';
                $sender_email = 'no-reply@clebiz.dk';
                $admain_email = 'tgh@clecoconsult.com';

                $message = array(
                    'subject' => $userSubject_,
                    'from_email' => $sender_email,
                    'to' => array(array('email' => $frmEmail, 'name' => $frmfname . ' ' . $frmlname)),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' =>
                            array(
                                array(
                                    'name' => 'EMAIL',
                                    'content' => $frmEmail),
                                array(
                                    'name' => 'user_template',
                                    'content' => true),
                                array(
                                    'name' => 'active',
                                    'content' => $activation_link),
                                array(
                                    'name' => 'username',
                                    'content' => $contact_persons_),
                                array(
                                    'name' => 'companyName',
                                    'content' => @$fetchCompany->c_name),
                                array(
                                    'name' => 'contact_person',
                                    'content' => $contact_persons_),
                                array(
                                    'name' => 'cvr',
                                    'content' => @$fetchCompany->c_cvr),
                                array(
                                    'name' => 'fromaddress',
                                    'content' => @$fetchCompany->c_adress),
                                array(
                                    'name' => 'frompost',
                                    'content' => @$fetchCompany->c_zip),
                                array(
                                    'name' => 'formby',
                                    'content' => @$fetchCompany->c_city),
                                array(
                                    'name' => 'formtlp',
                                    'content' => @$fetchCompany->c_phone),
                                array(
                                    'name' => 'package_type',
                                    'content' => @$license),
                                array(
                                    'name' => 'formemail',
                                    'content' => @$frmEmail),
    
                            ))));
    
    
                $template_content = array(
                    array(
                        'name' => 'main',
                        'content' => 'Oprettelse af ny medarbejder på clebiz.dk'),
                    array(
                        'name' => 'userpass',
                        'content' => $randomString),
                    array(
                        'name' => 'username',
                        'content' => $contact_persons_),
                    array(
                        'name' => 'contact_person',
                        'content' => $contact_persons_),
                    array(
                        'name' => 'active',
                        'content' => $activation_link),
                    array(
                        'name' => 'useremail',
                        'content' => $frmEmail),
                    array(
                        'name' => 'account_type',
                        'content' => $license),
                    array(
                        'name' => 'price',
                        'content' => ''),
                );

                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("clebiz_subscription", $template_content, $message);

                // echo "Email has been sent!";
                return Redirect::to('indstillinger')->with('message', 'Nyt kodeord er sendt til medarbejderens e-mail.');
            }
            else
            {
                return Redirect::to('/indstillinger/medarbejder')->with('message','Din medarbejder er ikke oprettet - Dette skyldes en ukendt fejl, prøv igen.');
            }
            // Send email
            // Mail::to($user->email)->send(new SendNewPassword($user, $newPassword));

            // return Redirect::to('indstillinger')->with('message', 'Nyt kodeord er sendt til medarbejderens e-mail.');
        }

        // Default action: update medarbejder info
        User::where('id', $id)->update([
            'name' => $input['fornavn'] . ' ' . $input['efternavn'],
            'username' => $input['fornavn'] . ' ' . $input['efternavn'],
            'email' => $input['email'],
            'role'  => $input['role'],
        ]);

        DB::table('users_metadata')
            ->where('user_id', $id)
            ->update([
                'first_name' => $input['fornavn'],
                'last_name' => $input['efternavn'],
            ]);

        return Redirect::to('indstillinger')->with('message', 'Din medarbejder er nu opdateret.');
    }

    
}
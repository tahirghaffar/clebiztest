<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;


use Config;
use Redirect;
use Session;
use DateTime;
use stdClass;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mailchimpcustom\MyMailChimp;

class AdminController extends Controller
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

    public function dashboard()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
     
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Global administration';
        $menu = 'admin';
        return view('/admin/dashboard', [
                                'mainheading' => $mainheading, 
                                'fetchCompany' => @$fetchCompany,
                                'has_admin' => $has_admin,
                                'menu' => $menu
                            ]);
    }

    public function opdatering()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
        $fetchCompany =$this->fetchCompany();
     
        $has_admin = $this->has_access('is_admin');
        $opdateringer = DB::table('admin_opdateringer')->orderby('id','DESC')->get();
        $mainheading = 'administration: opdateringer';
        $menu = 'admin';
        return view('/admin/opdatering', [
                                'mainheading' => $mainheading, 
                                'opdateringer' => @$opdateringer,
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany
                            ]);
    }

    public function opret()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: opdateringer';
        $menu = 'admin';
        return view('/admin/opdateringopret', [
                                'mainheading' => $mainheading, 
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany
                            ]);
    }

    public function saveOpdatering(Request $request)
    {
        $input = array();
        $input = $request->post();
        DB::table('admin_opdateringer')->insert(array('titel'=>$input["titel"],'besked'=>(isset($input["besked"]))?$input["besked"]:'','dato'=>time()));
        // return Redirect::to('admin/opdatering')->with('message','Opdatering er tilføjet');	
        return Redirect::to('admin/opdatering')->with('message','Dokumentet er nu oprettet.');
    }

    public function aendre(Request $request, $id)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: opdateringer';
        $menu = 'admin';
        $opdateringer = DB::table('admin_opdateringer')->where('id','=',$id)->first();
        return view('/admin/opdateringaendre', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu,
                                                    'id' => $id,
                                                    'opdateringer' => $opdateringer,
                                                    'fetchCompany' => $fetchCompany
                                                ]);
    }

    public function editOpdatering(Request $request, $id)
    {
        $input = array();
        $input = $request->post();
        DB::table('admin_opdateringer')
            ->where('id','=',$id)
            ->update(array('titel'=>$input["titel"],'besked'=>$input['besked'],'dato'=>time()));
			
        return Redirect::to('admin/opdatering')->with('message','opdateret!');
    }

    public function slet($id)
    {
        DB::table('admin_opdateringer')->where('id','=',$id)->delete();
        return Redirect::to('admin/opdatering')->with('message','slettet!');
    }

    public function clecoplan()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';
        return view('/admin/clecodashboard', [
                                'mainheading' => $mainheading, 
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany
                            ]);
    }


    public function clebizstats()
    {
        $userMetaData = DB::table('users_metadata')
            ->where('user_id','=',Auth::user()->id)
            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
        $companies = DB::table('companies')->orderBy("id","DESC")->get();

        //echo '<pre>';
        $companies_data = [];
        foreach($companies as $company) {

            $info = isset($company->setting_payment) ? json_decode($company->setting_payment) : json_decode('{}');
            if($company->member_ship == "pro" && $info->prove == "") {
                $membership = "Pro abbonnement";
            } elseif($company->member_ship == "pro" && $info->prove > "") {
                $membership = "Prøveperiode";
            } elseif($company->member_ship == "proX" && $info->prove > "") {
                $membership = "Prøveperiode (Deaktiveret)";
            } elseif($company->member_ship == "basis") {
                $membership = "Basis abonnement";
            } elseif($company->member_ship == "proX") {
                $membership = "Pro abonnement (Deaktiveret)";
            } elseif($company->member_ship == "basisX") {
                $membership = "Basis abonnement (Deaktiveret)";
            }

            //$kunder = DB::table('kunder')->where('company_id','=',$company->id)->groupBy(DB::raw("EXTRACT(YEAR_MONTH FROM FROM_UNIXTIME(opretet_tid))"))->select(DB::raw("count(id) antal, MONTH(FROM_UNIXTIME(opretet_tid)) mon, YEAR(FROM_UNIXTIME(opretet_tid)) yr"))->get();
            // $q = "SELECT count(*) antal, MONTH(FROM_UNIXTIME(opretet_tid)) mon, YEAR(FROM_UNIXTIME(opretet_tid)) yr FROM kunder WHERE company_id = '".$company->id."' GROUP BY EXTRACT(YEAR_MONTH FROM FROM_UNIXTIME(opretet_tid)) ";
            $kunder = DB::table('kunder')
                ->where('company_id','=',$company->id)
                ->groupByRaw("MONTH(FROM_UNIXTIME(opretet_tid))")
                ->groupByRaw("YEAR(FROM_UNIXTIME(opretet_tid))")
                ->orderByRaw("YEAR(FROM_UNIXTIME(opretet_tid))")
                ->selectRaw("count(id) antal, MONTH(FROM_UNIXTIME(opretet_tid)) mon, YEAR(FROM_UNIXTIME(opretet_tid)) yr")
                ->get();

            //$q = "SELECT count(*) antal, MONTH(FROM_UNIXTIME(tilbudOprettet)) mon, YEAR(FROM_UNIXTIME(tilbudOprettet)) yr FROM tilbud WHERE company_id = '".$row['id']."' GROUP BY EXTRACT(YEAR_MONTH FROM FROM_UNIXTIME(tilbudOprettet)) ";
            $tilbud = DB::table('tilbud')
                        ->where('company_id','=',$company->id)
                        ->groupByRaw("MONTH(FROM_UNIXTIME(tilbudOprettet))")
                        ->groupByRaw("YEAR(FROM_UNIXTIME(tilbudOprettet))")
                        ->orderByRaw("YEAR(FROM_UNIXTIME(tilbudOprettet))")
                        ->selectRaw("count(id) antal, MONTH(FROM_UNIXTIME(tilbudOprettet)) mon, YEAR(FROM_UNIXTIME(tilbudOprettet)) yr")
                        ->get();
            $count_success = 0;
            // $count_fail = 0;

            $cSuccess = DB::table('log_detail')
                            ->where('company_id','=',$company->id)
                            ->where('status','=','success')
                            ->count();
            $cLastLogin = DB::table('log_detail')
                            ->where('company_id','=',$company->id)
                            ->where('status','=','success')
                            ->orderBy('id','desc')->first();


            // $cFail = DB::table('log_detail')
            //             ->where('company_id','=',$company->id)
            //             ->where('status','=','fail')
            //             ->count();
            

            $count_success = $count_success + $cSuccess;
            // $count_fail = $count_fail + $cFail;


            $this_arr['id'] = $company->id;
            $this_arr['c_name'] = $company->c_name;
            $this_arr['c_email'] = $company->c_email;
            $this_arr['member_ship'] = $membership;
            $this_arr['kunder'] = $kunder;
            $this_arr['tilbud'] = $tilbud;
            $this_arr['success'] = $cSuccess;
            $this_arr['last_login'] = (isset($cLastLogin->log_date) ? date('d/m-Y H:i:s', strtotime($cLastLogin->log_date)) : '');
            // $this_arr['fail'] = $count_fail;
            $companies_data[] = $this_arr;
        }
        //print_r($companies_data);

        //$fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';

        //exit('ffffffffffffffffffffff');
        return view('/admin/clebizstats', [
                                'mainheading' => $mainheading,
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany,
                                'companies_data' => $companies_data
                            ]);
    }


    public function lokaler()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';
        $lokaler = DB::table('setting_lokaler')->orderby('lokale_navn','ASC')->get();
        return view('/admin/lokaler', [
                                                'mainheading' => $mainheading, 
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'lokaler' => $lokaler,
                                                'fetchCompany' => $fetchCompany
                                            ]);
    }

    public function opretLokaler()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';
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
                        111 => '777',);
        return view('/admin/lokaleropret', [
                                'mainheading' => $mainheading, 
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'koder' => $koder,
                                'fetchCompany' => $fetchCompany
                            ]);
    }

    public function saveLokaler(Request $request)
    {
        $input = array();
        $input = $request->post();
        DB::table('setting_lokaler')->insert(array('lokale_navn'=>$input["titel"],'regler_json'=>json_encode($input)));
        return Redirect::to('admin/lokaler')->with('message','Lokalet '.$input["titel"].' er nu oprettet!');
    }

    public function retLokaler(Request $request, $id)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';
        $values = array();
        $old = array();
        $values = DB::table('setting_lokaler')->where('id','=',$id)->first();
        $old = json_decode($values->regler_json);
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
                        111 => '777',);
        return view('/admin/lokalerret', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu,
                                                    'id' => $id,
                                                    'values' => $values,
                                                    'old' => $old,
                                                    'koder' => $koder,
                                                    'fetchCompany' => $fetchCompany
                                                ]);
    }

    
    public function editLokaler(Request $request, $id)
    {
        $input = array();
        $input = $request->post();
        DB::table('setting_lokaler')
            ->where('id','=',$id)
            ->update(array('lokale_navn'=>$input["titel"],'regler_json'=>json_encode($input)));
				
        return Redirect::to('admin/lokaler')->with('message','Lokalet '.$input["titel"].' er nu opdateret!');
    }

    public function sletLokaler($id)
    {
        return Redirect::to('admin/lokaler');
        // ->with('message','Lokalet '.$input["titel"].' er nu opdateret!');
    }

    
    public function indstillinger()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'clebiz';
        return view('/admin/clecoindstillinger', [
                                                'mainheading' => $mainheading, 
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'fetchCompany' => $fetchCompany
                                            ]);
    }

    public function kunder()
    { 
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'kunder';
        $companies = DB::table('companies')->get();
        foreach($companies as $k=>$c){
            $subs_data = new stdClass();
     
            $getOwner = DB::table('users')
                            ->join('users_companies','users_companies.user_id','=','users.id')
                            ->where('users_companies.company_id','=',$c->id)
                            ->where('users.permissions','NOT LIKE','%ansat%')
                            ->orderBy('users.id','ASC')
                            ->first(array('users.created_at'));

   
            $lastUsers = DB::table('users')
                            ->join('users_companies','users_companies.user_id','=','users.id')
                            ->join('users_metadata','users_metadata.user_id','=','users.id')
                            ->where('users_companies.company_id','=',$c->id)
                            ->orderBy('users.last_login','DESC')
                            ->first(array('users.last_login','users_metadata.first_name','users_metadata.last_name'));

            $subscription_query = DB::table('users_subscription')
                                    ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                                    ->where('users_subscription.usubs_company_id', '=', $c->id)
                                    ->where('users_payments.upay_company_id', '=', $c->id)
                                    ->where('users_payments.upay_status', '=', "succeeded")
                                    ->whereIn( 'usubs_status', array('paid', 'succeeded') ) //	IF WEBHOOK OF INOVICE CAME FIRST
                                    ->where( 'usubs_active', '=', 1 );

            if($c->member_ship == 'pro'){
                $subscription_query = $subscription_query->wherenotnull( 'usubs_customer_subsid' );
                $subs_data =	$subscription_query->first(
                                                            array( "users_subscription.id", "usubs_user_id", "usubs_user_email", "usubs_company_id", "usubs_customer", "usubs_customer_subsid", "usubs_status", "usubs_kunde_create", "usubs_tilbud_create", "usubs_start_date", "usubs_end_date", "usubs_active", 'usubs_cancel_status', 'usubs_cancel_reason', 'request_email')
                                                        );
            }
            else if($c->member_ship == 'basis'){
                $subscription_query = $subscription_query->wherenull( 'usubs_customer_subsid' );
                $single_subs =	$subscription_query->get(
                                                            array( "users_subscription.id", "usubs_user_id", "usubs_user_email", "usubs_company_id", "usubs_customer", "usubs_customer_subsid", "usubs_status", "usubs_kunde_create", "usubs_tilbud_create", "usubs_dokument_create", "usubs_skabelon_create", "usubs_start_date", "usubs_end_date", "usubs_active", 'usubs_cancel_status', 'usubs_cancel_reason', 'request_email')
                                                        );
                if($single_subs){
                    $subs_data->usubs_kunde_create = 0;
                    $subs_data->usubs_tilbud_create = 0;
                    $subs_data->usubs_dokument_create = 0;
                    $subs_data->usubs_skabelon_create = 0;
                    foreach ($single_subs as $index => $single) {
                        if($single->usubs_kunde_create > 0)
                            $subs_data->usubs_kunde_create = $single->usubs_kunde_create + $subs_data->usubs_kunde_create;

                        if($single->usubs_tilbud_create > 0)
                            $subs_data->usubs_tilbud_create = $single->usubs_tilbud_create + $subs_data->usubs_tilbud_create;

                        if($single->usubs_dokument_create > 0)
                            $subs_data->usubs_dokument_create = $single->usubs_dokument_create + $subs_data->usubs_dokument_create;

                        if($single->usubs_skabelon_create > 0)
                            $subs_data->usubs_skabelon_create = $single->usubs_skabelon_create + $subs_data->usubs_skabelon_create;

                        $subs_data->usubs_active = $single->usubs_active;
                        $subs_data->usubs_customer_subsid = $single->usubs_customer_subsid;
                        $subs_data->usubs_cancel_reason = $single->usubs_cancel_reason;
                        $subs_data->request_email = $single->request_email;
                    }
                }
            }

           
            if(!isset($getOwner->created_at))
            {
                continue;
            }
            if(!isset($lastUsers->last_login))
            {

            }
            if(isset($getOwner->created_at))
            {
                $c->created_at = $getOwner->created_at;
            }
            if(isset($lastUsers->last_login))
            {
                $c->last_login = $lastUsers->last_login;
            }

            if($subs_data != new stdClass())
            {
                $c->subscription = $subs_data;
            }
            
            if(isset($c->subscription->usubs_end_date) && !empty($c->subscription->usubs_end_date)){
                $c->subs_end= new DateTime($c->subscription->usubs_end_date);

                if($c->subscription->usubs_active == 1 && $c->subscription->usubs_cancel_status == 1){
                    if(date('Y-m-d H:i:s') <= date('Y-m-d H:i:s', strtotime('-3 hours', strtotime($c->subscription->usubs_end_date)) ) ){
                        $c->subs_description = 'Dette abonnement er berettiget til at annullere.';
                    }
                    elseif(date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime('-3 hours', strtotime($c->subscription->usubs_end_date)) ) ){
                        $c->subs_description = '<span style="color:red"><i class="icon-warning-sign"></i> Annuller ikke endnu, annullér det efter fornyelse af abonnementet</span>';
                    }
                }
            }

            if(isset($c->created_at))
                $c->created_at = new DateTime($c->created_at);
            if(isset($c->last_login))
                $c->last_login = new DateTime($c->last_login);

        }

        // $getRecords = new stdClass();
        /*$getRecords_arr = array();

        foreach($companies as $k=>$c)
        {
            $subs_data = new stdClass();
           
            //	GETTING COMPANY INFO
            
            $getOwner = DB::table('users')
                            ->join('users_companies','users_companies.user_id','=','users.id')
                            ->where('users_companies.company_id','=',$c->id)
                            ->where('users.permissions','NOT LIKE','%ansat%')
                            ->orderby('users.id','ASC')
                            ->first(array('users.created_at'));
            
           
            //	GETTING USERINFO FOR LAST LOGIN
            $lastUsers = DB::table('users')
                            ->join('users_companies','users_companies.user_id','=','users.id')
                            ->join('users_metadata','users_metadata.user_id','=','users.id')
                            ->where('users_companies.company_id','=',$c->id)
                            ->orderby('users.last_login','DESC')
                            ->first(array('users.last_login','users_metadata.first_name','users_metadata.last_name'));
            

            //	GETTING SUBSCRIPTION INFO THAT ARE SUCCEEDED
            $subscription_data = new stdClass();
			$subscription_query = DB::table('users_subscription')
                                    ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                                    ->where('users_subscription.usubs_company_id', '=', $c->id)
                                    ->where('users_payments.upay_company_id', '=', $c->id)
                                    ->where('users_payments.upay_status', '=', "succeeded")
                                    ->wherein( 'usubs_status', array('paid', 'succeeded') ) //	IF WEBHOOK OF INOVICE CAME FIRST
                                    ->where( 'usubs_active', '=', 1 );
            
            if($c->member_ship == 'pro'){
                $subscription_query = $subscription_query->wherenotnull( 'usubs_customer_subsid' );
                $subscription_data =	$subscription_query->first(
                                                            array( "users_subscription.id", "usubs_user_id", "usubs_user_email", "usubs_company_id", "usubs_customer", "usubs_customer_subsid", "usubs_status", "usubs_kunde_create", "usubs_tilbud_create", "usubs_start_date", "usubs_end_date", "usubs_active", 'usubs_cancel_status', 'usubs_cancel_reason', 'request_email')
                                                        );
            }
            else if($c->member_ship == 'basis')
            {
                $subscription_query = $subscription_query->wherenull( 'usubs_customer_subsid' );
				$single_subs =	$subscription_query->get(
															array( "users_subscription.id", "usubs_user_id", "usubs_user_email", "usubs_company_id", "usubs_customer", "usubs_customer_subsid", "usubs_status", "usubs_kunde_create", "usubs_tilbud_create", "usubs_dokument_create", "usubs_skabelon_create", "usubs_start_date", "usubs_end_date", "usubs_active", 'usubs_cancel_status', 'usubs_cancel_reason', 'request_email')
                                                        );
                // IF QUOTA LEFT FOR SINGLE SUBSCRIPTIONS AND ADD THEM UP
                if($single_subs)
                {
                    $subscription_data->usubs_kunde_create = 0;
					$subscription_data->usubs_tilbud_create = 0;
					$subscription_data->usubs_dokument_create = 0;
                    $subscription_data->usubs_skabelon_create = 0;
                    foreach ($single_subs as $index => $single) 
                    {
                        if($single->usubs_kunde_create > 0)
                            $subscription_data->usubs_kunde_create = $single->usubs_kunde_create + $subscription_data->usubs_kunde_create;

                        if($single->usubs_tilbud_create > 0)
                            $subscription_data->usubs_tilbud_create = $single->usubs_tilbud_create + $subscription_data->usubs_tilbud_create;

                        if($single->usubs_dokument_create > 0)
                            $subscription_data->usubs_dokument_create = $single->usubs_dokument_create + $subscription_data->usubs_dokument_create;

                        if($single->usubs_skabelon_create > 0)
                            $subscription_data->usubs_skabelon_create = $single->usubs_skabelon_create + $subscription_data->usubs_skabelon_create;

                        $subscription_data->usubs_active = $single->usubs_active;
                        $subscription_data->usubs_customer_subsid = $single->usubs_customer_subsid;
                        $subscription_data->usubs_cancel_reason = $single->usubs_cancel_reason;
                        $subscription_data->request_email = $single->request_email;
                    }
                }

            }
            $subs_data = $c;
            $subs_data->getOwner = $getOwner;
            $subs_data->lastUsers = $lastUsers;
            $info = '';
            $info = json_decode(trim(trim($c->setting_payment, '"'), "'"));
            $getRecords_arr[$k] = json_decode(json_encode($subs_data), true);
            $getRecords_arr[$k]['setting_payment'] = $info; 
            $getRecords_arr[$k]['setting_offers'] = json_decode(trim(trim($c->setting_offers, '"'), "'"));
            $getRecords_arr[$k]['setting_lokaletypes'] = json_decode(trim(trim($c->setting_lokaletypes, '"'), "'"));
            if (isset($getOwner->created_at) && ($getOwner->created_at != '0000-00-00' || $getOwner->created_at != '' || $getOwner->created_at != NULL)) 
            {
                $getRecords_arr[$k]['continue'] = '';
            }
            else 
            {
                $getRecords_arr[$k]['continue'] = 'continue';                
            }

            if($c->member_ship == "pro" && $info->prove == "")
                $getRecords_arr[$k]['abonnement'] = 'Pro abbonnement';
            elseif($c->member_ship == "pro" && $info->prove > "")
                $getRecords_arr[$k]['abonnement'] = 'Prøveperiode';
            elseif($c->member_ship == "proX" && $info->prove > "")
                $getRecords_arr[$k]['abonnement'] = 'Prøveperiode (Deaktiveret)';
            elseif($c->member_ship == "basis")
                $getRecords_arr[$k]['abonnement'] = 'Gratis abonnement';
            elseif($c->member_ship == "proX")
                $getRecords_arr[$k]['abonnement'] = 'Pro abonnement (Deaktiveret)';
            elseif($c->member_ship == "basisX")
                $getRecords_arr[$k]['abonnement'] = 'Gratis abonnement (Deaktiveret)';
            

            // $getRecords_arr[$k] = json_decode(json_encode($subs_data), true);

        }
        
        echo "<pre>";
        print_r($getRecords_arr);
        echo "</pre>";
        die();*/
        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        return view('/admin/kunder', [
                                                'mainheading' => $mainheading, 
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'companies_details' => $companies,
                                                'fetchCompany' => $fetchCompany
                                            ]);
    }

    public function opretKunder(Request $request)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'Administration: Clebiz';
        $menu = 'kunder';
        $firma = $cvr = $adresse = $postnummer = $by = $fornavn = $efternavn = $telefon = $email = $pakke = $pakke_updated_feature = '';
        if ($request->has('firma')) 
        {
            $firma = $request->input('firma');
        }
        if ($request->has('cvr')) 
        {
            $cvr = $request->input('cvr');
        }
        if ($request->has('adresse')) 
        {
            $adresse = $request->input('adresse');
        }
        if ($request->has('postnummer')) 
        {
            $postnummer = $request->input('postnummer');
        }
        if ($request->has('by')) 
        {
            $by = $request->input('by');
        }
        if ($request->has('fornavn')) 
        {
            $fornavn = $request->input('fornavn');
        }
        if ($request->has('efternavn')) 
        {
            $efternavn = $request->input('efternavn');
        }
        if ($request->has('telefon')) 
        {
            $telefon = $request->input('telefon');
        }
        if ($request->has('email')) 
        {
            $email = $request->input('email');
        }
        if ($request->has('pakke')) 
        {
            $pakke = $request->input('pakke');
        }
        if ($request->has('pakke_updated_feature')) 
        {
            $pakke = $request->input('pakke_updated_feature');
        }

        return view('/admin/kundeopret', [
                                        'mainheading' => $mainheading, 
                                        'has_admin' => $has_admin,
                                        'menu' => $menu,
                                        'firma' => $firma,
                                        'cvr' => $cvr,
                                        'adresse' => $adresse,
                                        'postnummer' => $postnummer,
                                        'by' => $by,
                                        'fornavn' => $fornavn,
                                        'efternavn' => $efternavn,
                                        'telefon' => $telefon,
                                        'email' => $email,
                                        'pakke' => $pakke,
                                        'pakke_updated_feature' => $pakke_updated_feature,
                                        'fetchCompany' => $fetchCompany
                                    ]);
    } 

    public function saveKunder(Request $request)
    {
        $input = array();
        $input = $request->post();
        // companies table
        $query =DB::table('companies')->where('c_email', '=', $input['email']);
        $company_info = $query->count(); 
        
        //	EMAIL DUPLICATION
		if($company_info > 0 ){
            
            return Redirect::back()->withErrors(['msg'=>'Kunde med denne e-mail findes allerede']);
			
		}
        // users table
        $query_user =DB::table('users')->where('email', '=', $input['email']);

        $user_info = $query_user->count(); 
        
        //  EMAIL DUPLICATION
        if($user_info > 0 )
        {            
            return Redirect::back()->withErrors(['msg'=>'Kunde med denne e-mail findes allerede']);            
        }

        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < 12; $i++) 
        {
		    $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        $registerId = User::create([
                                    'name' => $input['fornavn'].' '.$input['efternavn'],
                                    'username' => $input['fornavn'].' '.$input['efternavn'],
                                    'email' => $input['email'],
                                    'password' => Hash::make($randomString),
                                    'status' => 1,
                                    'activated' => '',
                                    'permissions' => '',
                                    'melodi' => '',
                                    'youtubelink' => '',
                                    'type_sang' => '',
                                    'type_fest' => '',
                                    'kategorier' => '',
                                    'role' => 'chief',
                                    'remember_token' => '',
                                    'default' => 0
                                ])->id;

        DB::table('users_metadata')->insert(array('user_id' => $registerId,'first_name'=>$input['fornavn'],'last_name'=>$input['efternavn']));
        
        if($registerId > 0)
        {
            $pakke = $input["pakke"];
            if ($pakke == "prove") 
            {
                $pakke_member_ship = "pro";
            } 
            else 
            {
                $pakke_member_ship = $input["pakke"];
                if($pakke_member_ship=='pro')
                {
                    $unit_cost          =   595;
                } 
                else 
                {
                    $unit_cost          =   395;
                }
                
                $billing_cost       =   $unit_cost*3;                    
            }

            $created_date = date('Y-m-d');
            $paid_up_to = strtotime(date("Y-m-d", strtotime($created_date)) . " +3 month");
            $paid_up_to = date("Y-m-d",$paid_up_to);

            $c_id = DB::table('companies')
                        ->insertgetid(array(
                                            'member_ship' => $pakke_member_ship,
                                            'c_name' => $input["firma"],
                                            'c_cvr' => $input["cvr"],
                                            'c_adress' => $input["adresse"],
                                            'c_zip' => $input["postnummer"] ,
                                            'c_city' => $input["by"],
                                            'c_phone' => $input["telefon"],
                                            'c_email' => $input["email"],
                                            'c_modul_translate' => isset($input["moduler"])?$input["moduler"]:0,
                                            'c_modul_new_feature' => isset($input["moduler_updated_feature"])?$input["moduler_updated_feature"]:0,
                                            'c_modul_basisydelse' => isset($input["moduler_basisydelse"])?$input["moduler_basisydelse"]:0,
                                            'expairy_date' => $paid_up_to,
                                            'setting_payment' => json_encode(array('fakturering' => '','prove' => '')),
                                            'setting_offers' => '',
                                            'setting_lokaletypes' => '',
                                            'tilbud_number' => 0
                                        ));
            if($input['pakke']!='prove')
            {
                DB::table('tbl_invoice')->insert(array(
                                                        'company_id'        =>  $c_id,
                                                        'created_date'      =>  $created_date,
                                                        'paid_up_to'        =>  $paid_up_to,
                                                        'billing_type'      =>  '1',
                                                        'unit_cost'         =>  $unit_cost,
                                                        'total_cost'        =>  $billing_cost,
                                                        'status'            =>  '1'
                                                    ));
            }

            DB::table('users_companies')->insert(array('user_id'=>$registerId,'company_id'=>$c_id));
            $name = $input['fornavn'] . ' ' . $input['efternavn'];
            $package = "";
            if($input['pakke'] == 'prove' || $input['pakke'] == 'basis')
                $package = 'Gratis';
            else
                $package = 'Pro';

            // $details=[
            //     'firma' => $input["firma"],
            //     'cvr' => $input["cvr"],
            //     'email' => $input['email'],
            //     'topassword' => $randomString,
            //     'telefon' => $input["telefon"],
            //     'adresse' => $input["adresse"],
            //     'postnummer' => $input["postnummer"],
            //     'by' => $input["by"],
            //     'package' => $package,
            //     'name' => $name,
            //     'subject' => 'Oprettelse på clebiz.dk',
            //     'emailTemplate' => 'emails/kundeAddTemplate'
            // ];
            // \Mail::to($input['email'])->send(new \App\Mail\SendMail($details));

            $activation_link = "http://app.clebiz.dk/login";
            $license = @$package;


            $frmfname = $input['fornavn'];
            $frmlname = $input['efternavn'];
            $frmEmail = $input['email'];

            $userSubject = 'Oprettelse på clebiz.dk';
            $adminSubject = 'Oprettelse på clebiz.dk';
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
                                'content' => @$input["firma"]),
                            array(
                                'name' => 'contact_person',
                                'content' => $contact_persons_),
                            array(
                                'name' => 'cvr',
                                'content' => @$input["cvr"]),
                            array(
                                'name' => 'fromaddress',
                                'content' => @$input["adresse"]),
                            array(
                                'name' => 'frompost',
                                'content' => @$input["postnummer"]),
                            array(
                                'name' => 'formby',
                                'content' => @$input["by"]),
                            array(
                                'name' => 'formtlp',
                                'content' => @$input["telefon"]),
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
                    'content' => 'Tak for oprettet på clebiz.dk'),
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
                

            return Redirect::to('admin/kunder/')->with('message','Kunden er hermed oprettet');	
        }
        else 
        {
            return Redirect::to('admin/kunder/')->with('message','Kunden kunne desværre ikke oprettes. Prøv igen');   
        }
    }

    public function retKunder(Request $request, $id)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'kunder';
        $c = DB::table('companies')->where('id','=',$id)->first();
        $userCdata = DB::table('users_companies')->where('company_id','=',$c->id)->first();
        // echo "<pre>";
        // print_r($c->id);
        // print_r($userCdata);
        // echo "</pre>";
        // die();
        if(isset($userCdata->user_id))
        {
            $data=DB::table('users_metadata')->where('user_id','=',$userCdata->user_id)->first();
            $data_u=DB::table('users')->where('id','=',$userCdata->user_id)->first();
        }
        else 
        {
            $data = array();
            $data_u = array();
        }
        $info = json_decode($c->setting_payment);
        $now = time(); // or your date as well

        if(isset($info->prove))
        {
            $your_date = strtotime($info->prove);
        }
        else 
        {
            $your_date = '';
        }
            
        $datediff = $your_date - $now;
        $dage = floor(($datediff/(60*60*24))+1);

        $fetchUsers =DB::table('users')
                        ->join('users_companies','users_companies.user_id','=','users.id')
                        ->leftJoin('users_metadata', 'users_metadata.user_id', '=', 'users.id')
                        ->where('users_companies.company_id','=',$id)
                        ->get(array("users.id", 
                                    "users.email", 
                                    "users_metadata.first_name", 
                                    "users_metadata.last_name"));
                        // ->toSql();
        // echo "Id === ".$id."<br><pre>";
        // print_r($fetchUsers);
        // echo "</pre>";
        // die();

        return view('/admin/kunderet', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu,
                                                    'id' => $id,
                                                    'c' => $c,
                                                    'userCdata' => $userCdata,
                                                    'data' => $data,
                                                    'data_u' => $data_u,
                                                    'info' => $info,
                                                    'now' => $now,
                                                    'your_date' => $your_date,
                                                    'datediff' => $datediff,
                                                    'dage' => $dage,
                                                    'fetchCompany' => $fetchCompany,
                                                    'fetchUsers' => $fetchUsers
                                                ]);
    }

    public function regfinish(Request $request)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();

        $c_phone = filter_var(trim(strip_tags($request->Input('frmTlf'))), FILTER_SANITIZE_STRING);
        $c_city = filter_var(trim(strip_tags($request->Input('frmBy'))), FILTER_SANITIZE_STRING);
        $c_zip = filter_var(trim(strip_tags($request->Input('frmPostnr'))), FILTER_SANITIZE_STRING);
        $c_adress = filter_var(trim(strip_tags($request->Input('frmAdresse'))), FILTER_SANITIZE_STRING);
        $c_cvr = filter_var(trim(strip_tags($request->Input('frmCVR'))), FILTER_SANITIZE_STRING);
        $c_name = filter_var(trim(strip_tags($request->Input('frmVirknavn'))), FILTER_SANITIZE_STRING);

        DB::table('companies')->where('id','=',$fetchCompany->id)
            ->update([
                'c_phone' => $c_phone,
                'c_city' => $c_city,
                'c_zip' => $c_zip,
                'c_adress' => $c_adress,
                'c_cvr' => $c_cvr,
                'c_name' => $c_name
            ]);
        return back();

    }

    public function editKunder(Request $request, $id)
    {
        $input = array();
        $input = $request->post();

        $query =DB::table('companies')
                    ->where('c_email', '=', $input['email'])
                    ->where('id', '<>', $id);
        $company_info = $query->count();
        $error = 0;
        $msg = [];
        if($company_info > 0 ){
            
            $msg[$error]['user_id'] = 'Firma';
            $msg[$error]['user_email'] = $input['email'];
            $msg[$error]['msg'] = 'Firma med denne e-mail findes allerede';
            $error++;
            
        }

        /*echo "<pre>";
        print_r($input);
        echo "</pre>";*/
        if(count($input['email_u']) > 0)
        {
            foreach($input['email_u'] as $index=>$inputval)
            {
                $user_id = $input['email_ids'][$index];
                $users_query =DB::table('users')
                        ->where('email', '=', $inputval)
                        ->where('id', '<>', $user_id);
                $users_info = $users_query->count();
                if($users_info > 0 ){ 
                    $msg[$error]['user_id'] = $user_id;
                    $msg[$error]['user_email'] = $inputval;
                    $msg[$error]['msg'] = 'Bruger med denne e-mail eksisterer allerede';
                    $error++;  
                }
                // echo 'AAAA ==== '.$input['email_ids'][$index].' :::: '.$inputval."<br>";
            }
        }
        // die();
        if($error > 0)
        {
            return Redirect::back()
            ->withErrors(['msg'=>json_encode($msg)]);
        }

        $user = array();
        $user_info = array();

        $prove = '';
        $prove = @$input["prove"];
        if ($prove != "") {
            $prove_dato = date("Y-m-d", strtotime("today + $prove day"));
        } else {
            $prove_dato = "";
        }

        if (isset($pakke) && $pakke == "prove") {
            $pakke_member_ship = "pro";
        } else {
            $pakke_member_ship = $input["pakke"];
        }
        $pakke = $input["pakke"];
        
        // $pakke_member_ship = $input["pakke"];
        
        $user_info = DB::table('users')
                        ->join('users_companies','users_companies.user_id','=','users.id')
                        ->where('users_companies.company_id','=',$id)
                        ->first(array('users.id'));
//        if($user_info)
//        {
//            $user = DB::table('users')
//                        ->where('email', '=', $input['email_u'])
//                        ->where('id', '!=', $user_info->id)
//                        ->first();
//        }
//        if($user)
//        {
//            return Redirect::back()->with('warning','Kunde med denne e-mail findes allerede')->with_input('');
//        }
        // commented by TGH on 17.08.22 bcz we are not updating email of user

        $pakke_member_ship = isset($input["pakke"])?$input["pakke"]:'';

        $userCdata = DB::table('companies')->where('id','=',$id)->first();
        // echo $userCdata->member_ship ;
        // die('AAAAAAAAAAAAAAAAA');
        $c_update = array();
        if(isset($userCdata->member_ship) && $userCdata->member_ship == 'proX')
        {
            $c_update = DB::table('companies')
                            ->where('id','=',$id)
                            ->update(array('c_name' => $input["firma"],
                                           'c_cvr' => $input["cvr"],
                                           'c_adress' => $input["adresse"],
                                           'c_zip' =>$input["postnummer"] ,
                                           'c_city' => $input["by"],
                                           'c_phone' => $input["telefon"],
                                           'c_email' => $input["email"],
                                           'c_modul_translate' => isset($input["moduler"])?$input["moduler"]:0,
                                           'c_modul_new_feature' => isset($input["moduler_updated_feature"])?$input["moduler_updated_feature"]:0,
                                           'c_modul_forcefully_pro' => isset($input["moduler_forcefully_pro"])?$input["moduler_forcefully_pro"]:0,
                                           'c_modul_basisydelse' => isset($input["moduler_basisydelse"])?$input["moduler_basisydelse"]:0,
                                           'setting_payment' => json_encode(array('fakturering' => '', 'prove' => ''))
                                           //	NOT FOR PAYMENT
                                           // 'setting_payment' => json_encode(array('fakturering' => $input["fakturering"],'prove' => $prove_dato))
                                    ));
        }
        elseif(isset($userCdata->member_ship) && $userCdata->member_ship == 'basisX')
        {
            $c_update = DB::table('companies')
                            ->where('id','=',$id)
                            ->update(array('c_name' => $input["firma"],
                                           'c_cvr' => $input["cvr"],
                                           'c_adress' => $input["adresse"],
                                           'c_zip' =>$input["postnummer"] ,
                                           'c_city' => $input["by"],
                                           'c_phone' => $input["telefon"],
                                           'c_email' => $input["email"],
                                           'c_modul_translate' => isset($input["moduler"])?$input["moduler"]:0,
                                           'c_modul_new_feature' => isset($input["moduler_updated_feature"])?$input["moduler_updated_feature"]:0,
                                           'c_modul_forcefully_pro' => isset($input["moduler_forcefully_pro"])?$input["moduler_forcefully_pro"]:0,
                                           'c_modul_basisydelse' => isset($input["moduler_basisydelse"])?$input["moduler_basisydelse"]:0,
                                           'setting_payment' => json_encode(array('fakturering' => '', 'prove' => ''))
                                           //	NOT FOR PAYMENT
                                           // 'setting_payment' => json_encode(array('fakturering' => $input["fakturering"],'prove' => $prove_dato))
                                        ));
        }
        else 
        {
            $c_update = DB::table('companies')
                            ->where('id','=',$id)
                            ->update(array('member_ship' => $pakke_member_ship,
                                           'c_name' => $input["firma"],
                                           'c_cvr' => $input["cvr"],
                                           'c_adress' => $input["adresse"],
                                           'c_zip' =>$input["postnummer"] ,
                                           'c_city' => $input["by"],
                                           'c_phone' => $input["telefon"],
                                           'c_email' => $input["email"],
                                           'c_modul_translate' => isset($input["moduler"])?$input["moduler"]:0,
                                           'c_modul_new_feature' => isset($input["moduler_updated_feature"])?$input["moduler_updated_feature"]:0,
                                           'c_modul_forcefully_pro' => isset($input["moduler_forcefully_pro"])?$input["moduler_forcefully_pro"]:0,
                                           'c_modul_basisydelse' => isset($input["moduler_basisydelse"])?$input["moduler_basisydelse"]:0,
                                           'setting_payment' => json_encode(array('fakturering' => '', 'prove' => ''))
                                           //	NOT FOR PAYMENT
                                           // 'setting_payment' => json_encode(array('fakturering' => $input["fakturering"],'prove' => $prove_dato))
                                        ));
        }

        if(count($input['email_u']) > 0)
        {
            foreach($input['email_u'] as $index=>$inputval)
            {
                $user_id = $input['email_ids'][$index];
                DB::table('users')
                       ->where('id', '=', $user_id)
                       ->update(array('email' => $inputval));
            }
        }
            
        if($c_update)
        {
            if(isset($user_info->id))
            {
//                DB::table('users')
//                    ->where('id', '=', $user_info->id)
//                    ->update(array('email' => $input["email_u"]));
                // commented by TGH on 17.08.22 bcz there could be more than one worker on this company
            }
        }
				
        return Redirect::to('admin/kunder/')->with('message','Kunden er hermed rettet');
    }

    public function sletKunder($id)
    {
        $company_id=$id;
        $users = DB::table('users')
                    ->join('users_companies','users_companies.user_id','=','users.id')
                    ->where('users_companies.company_id','=',$company_id)
                    ->first(array('users.id'));

        $user_id=isset($users->id)?$users->id:'';

        $remove_path = public_path('dokumenters/'.md5($company_id));
        if (is_dir($remove_path)) 
        {
            $objects = scandir($remove_path);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") 
                {
                    if (filetype($remove_path."/".$object) == "dir")
                        rmdir($remove_path."/".$object);
                    else 
                        unlink   ($remove_path."/".$object);
                }
            }
            reset($objects);
            rmdir($remove_path);
        }
        if(!empty($user_id))
        {
            DB::table('users')->where('id','=',$user_id)->delete();
		    DB::table('users_metadata')->where('user_id','=',$user_id)->delete();
            DB::table('users_companies')->where('id','=',$user_id)->delete();
        }
        if(!empty($company_id))
        {
            DB::table('companies')->where('id','=',$company_id)->delete();
			DB::table('kunder')->where('company_id','=',$company_id)->delete();
			DB::table('paamindelser')->where('company_id','=',$company_id)->delete();
			DB::table('skabeloner')->where('company_id','=',$company_id)->delete();
			DB::table('tbl_invoice')->where('company_id','=',$company_id)->delete();
			DB::table('tilbud')->where('company_id','=',$company_id)->delete();
			DB::table('dokumenter')->where('company_id','=',$company_id)->delete();
        }
        return Redirect::to('admin/kunder')->with('message','Kunden er nu slettede');
    }

    public function aktiverKunder($id)
    {
        $getKunde = DB::table('companies')
                        ->where('id','=',$id)
                        ->first(array('member_ship', 'c_name','c_email'));
        $ch_member_ship = '';
        if($getKunde->member_ship == "proX")
        {
            DB::table('companies')
                ->where('id','=',$id)
                ->update(array('member_ship'=>'pro'));
            $ch_member_ship = 'premium';
        }
        elseif($getKunde->member_ship == "basisX")
		{
            DB::table('companies')
                ->where('id','=',$id)
                ->update(array('member_ship'=>'basis'));
            $ch_member_ship = 'Gratis';
        }
        $getUsers = DB::table('users')
                        ->join('users_companies','users_companies.user_id','=','users.id')
                        ->where('users_companies.company_id','=',$id)
                        ->first(array('users.id', 'users.email','users.password'));

        // echo "<pre>";
        // print_r($getUsers);
        // echo "</pre>";
        // die();
        
        if($getUsers)
        { 
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$randomString = '';
            for ($i = 0; $i < 12; $i++) 
            {
				$randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            $int_id = (int)$getUsers->id; 
            // update Luqman code
            
            
             

            // next: Update password and email
            DB::table('users')
                ->where('id', $int_id)
                ->update([
                    'password' => Hash::make($randomString),
                    'email' => $getKunde->c_email,
                    'status'=> 1
            ]);
                        
            
            $meta = DB::table('users_metadata')
                        ->where('user_id','=',$getUsers->id)
                        ->first();
            
            $frmfname = $meta->first_name;
            $frmlname = $meta->last_name;
            $frmEmail = $getUsers->email;
            $activation_link = "http://app.clebiz.dk/login";
            $license =  $ch_member_ship;

            $userSubject = 'Genopret nyt kodeord';
            $adminSubject = 'Aktiver kunde';
            $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
            $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons = $frmfname . ' ' . $frmlname;
            $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
            $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
            $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
            $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
            $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);

            $admin_info_email = config('mail.ADMIN_INFO_EMAIL');
            $admin_info_name = config('mail.ADMIN_INFO_NAME');
            
            $admin_support_email = config('mail.ADMIN_SUPPORT_EMAIL');
            $admin_support_name = config('mail.ADMIN_SUPPORT_NAME');
            $sender_email = 'no-reply@clebiz.dk';

            // User Message

            $message = array(
                'subject' => $userSubject,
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
                                'content' => "$activation_link"),
                            array(
                                'name' => 'username',
                                'content' => ''),
                            array(
                                'name' => 'companyName',
                                'content' => ''),
                            array(
                                'name' => 'contact_person',
                                'content' => $contact_persons_),
                            array(
                                'name' => 'cvr',
                                'content' => ''),
                            array(
                                'name' => 'fromaddress',
                                'content' => ''),
                            array(
                                'name' => 'frompost',
                                'content' => ''),
                            array(
                                'name' => 'formby',
                                'content' => ''),
                            array(
                                'name' => 'formtlp',
                                'content' => ''),
                            array(
                                'name' => 'package_type',
                                'content' => $license),
                            array(
                                'name' => 'formemail',
                                'content' => $frmEmail),

                        ))));


            $template_content = array(
                array(
                    'name' => 'main',
                    'content' => 'thanks for signing up.'),
                array(
                    'name' => 'userpass',
                    'content' => $randomString),
                array(
                    'name' => 'username',
                    'content' => $contact_persons_),
                array(
                    'name' => 'contact_person',
                    'content' => ''),
                array(
                    'name' => 'active',
                    'content' => "$activation_link"),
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


        // Admin info message
        $admin_info_message = array(
            'subject' => $adminSubject,
            'from_email' => $sender_email,
            'to' => array(array('email' => $admin_info_email, 'name' => $admin_info_name)),
            "merge_language" => "handlebars",
            'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
            'merge_vars' => array(array(
                'rcpt' => $admin_info_email,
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
                            'content' => "$activation_link"),
                        array(
                            'name' => 'username',
                            'content' => ''),
                        array(
                            'name' => 'companyName',
                            'content' => ''),
                        array(
                            'name' => 'contact_person',
                            'content' => $contact_persons_),
                        array(
                            'name' => 'cvr',
                            'content' => ''),
                        array(
                            'name' => 'fromaddress',
                            'content' => ''),
                        array(
                            'name' => 'frompost',
                            'content' => ''),
                        array(
                            'name' => 'formby',
                            'content' => ''),
                        array(
                            'name' => 'formtlp',
                            'content' => ''),
                        array(
                            'name' => 'package_type',
                            'content' => $license),
                        array(
                            'name' => 'formemail',
                            'content' => $frmEmail),

                    ))));


        $template_content = array(
            array(
                'name' => 'main',
                'content' => 'thanks for signing up.'),
            array(
                'name' => 'userpass',
                'content' => $randomString),
            array(
                'name' => 'username',
                'content' => $contact_persons_),
            array(
                'name' => 'contact_person',
                'content' => ''),
            array(
                'name' => 'active',
                'content' => "$activation_link"),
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
        // stop email its a requirment  when user is activate than temporarily email no need to send . 

        // $response_info = $mailchimp->sendTemplate("clebiz_subscription", $template_content, $admin_info_message);
        
        
        // Admin support message
        $admin_support_message = array(
            'subject' => $adminSubject,
            'from_email' => $sender_email,
            'to' => array(array('email' => $admin_support_email, 'name' => $admin_support_name)),
            "merge_language" => "handlebars",
            'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
            'merge_vars' => array(array(
                'rcpt' => $admin_support_email,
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
                            'content' => "$activation_link"),
                        array(
                            'name' => 'username',
                            'content' => ''),
                        array(
                            'name' => 'companyName',
                            'content' => ''),
                        array(
                            'name' => 'contact_person',
                            'content' => $contact_persons_),
                        array(
                            'name' => 'cvr',
                            'content' => ''),
                        array(
                            'name' => 'fromaddress',
                            'content' => ''),
                        array(
                            'name' => 'frompost',
                            'content' => ''),
                        array(
                            'name' => 'formby',
                            'content' => ''),
                        array(
                            'name' => 'formtlp',
                            'content' => ''),
                        array(
                            'name' => 'package_type',
                            'content' => $license),
                        array(
                            'name' => 'formemail',
                            'content' => $frmEmail),

                    ))));


        $template_content = array(
            array(
                'name' => 'main',
                'content' => 'thanks for signing up.'),
            array(
                'name' => 'userpass',
                'content' => $randomString),
            array(
                'name' => 'username',
                'content' => $contact_persons_),
            array(
                'name' => 'contact_person',
                'content' => ''),
            array(
                'name' => 'active',
                'content' => "$activation_link"),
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

        // stop email its a requirment  when user is activate than temporarily email no need to send . 

        $mailchimp = new MyMailChimp();
        // $response_support = $mailchimp->sendTemplate("clebiz_subscription", $template_content, $admin_support_message);

        // echo "<pre>";
        // print_r($response);
        // print_r($response_info);
        // print_r($response_support);
        // echo "<pre>";
        // die();
            /*$details=[
                'email' => $getUsers->email,
                'topassword' => $randomString,
                'subject' => 'Genopret nyt kodeord',
                'emailTemplate' => 'emails/kunderResetPassword'
            ];
            \Mail::to($getUsers->email)->send(new \App\Mail\SendMail($details));

            $admin_details=[
                'email' => $getUsers->email,
                'firma' => $getKunde->c_name,
                'subject' => 'Aktiver kunde',
                'emailTemplate' => 'emails/supportReactiveKunde'
            ];
            \Mail::to(config('mail.from.address'))->send(new \App\Mail\SendMail($admin_details));*/
            
        }
        return response()->json([
            'success' => true,
            'message' => 'Kunden er hermed aktiveret',
        ]);
        // return Redirect::to('admin/kunder')->with('message','Kunden er hermed aktiveret');
    } 

    
    // public function deaktiverKunder($id) 
    // { 
        // $getKunde = DB::table('companies')->where('id','=',$id)->first(array('member_ship'));

        // if(isset($getKunde->member_ship) && ($getKunde->member_ship == "pro" || $getKunde->member_ship == "basis"))
        // { 
        //     DB::table('companies')->where('id','=',$id)->update(array('member_ship'=>$getKunde->member_ship.'X'));
        // }
    //     return Redirect::to('admin/kunder')->with('message','Kunden er hermed deaktiveret');
    // }

    // Luqman arshad code 
    public function deaktiverKunder($id)
    {
        $getKunde = DB::table('companies')->where('id','=',$id)->first(array('member_ship'));

        if(isset($getKunde->member_ship) && ($getKunde->member_ship == "pro" || $getKunde->member_ship == "basis"))
        { 
            $getUsers = DB::table('users')
                        ->join('users_companies','users_companies.user_id','=','users.id')
                        ->where('users_companies.company_id','=',$id)
                        ->first(array('users.id', 'users.email','password'));
            DB::table('companies')->where('id','=',$id)->update(array('member_ship'=>$getKunde->member_ship.'X'));
            $int_id = (int)$getUsers->id;
            DB::table('users')
                ->where('id', $int_id)
                ->update([
                    'email' => $getUsers->email . '_' . $int_id,'old_password' => $getUsers->password,'password' => '','status' => 0]);
                     
        }
         
 

        return response()->json([
            'success' => true,
            'message' => 'Kunden er hermed deaktiveret',
        ]);
    }

    public function acceptterms(Request $request){

        DB::table('users')->where('id','=',Auth::user()->id)
            ->limit(1)
            ->update([
            'istermaccepted' => '1'
        ]);
        return back();
    }

    public function payment($c_id)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'kunder';
        $usubs_data = DB::table('users_subscription')
							->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
							->where("users_subscription.usubs_company_id", "=", $c_id)
							->orderby('users_subscription.usubs_active', 'desc')
                            ->orderby('users_subscription.date_created', 'desc')
                            // ->orderby('users_subscription.date_updated', 'desc')
                            ->orderby('users_subscription.id', 'desc')
                            ->groupBy('users_subscription.id')
                            ->get(array("users_subscription.id", 
                                        "users_subscription.usubs_mode_type", 
                                        "users_payments.id AS pay_id", 
                                        "users_subscription.id",
                                        "users_subscription.usubs_cancel_date",
                                        "usubs_user_id", 
                                        "usubs_user_email", 
                                        "charge_id", 
                                        "usubs_customer_subsid", 
                                        "usubs_status", 
                                        "usubs_kunde_create", 
                                        "usubs_tilbud_create", 
                                        "usubs_dokument_create", 
                                        "usubs_skabelon_create", 
                                        "usubs_start_date", 
                                        "usubs_end_date", 
                                        "usubs_active", 
                                        "amount", 
                                        "currency", 
                                        'date_created', 
                                        "usubs_customer", 
                                        "usubs_pay_id", 
                                        "usubs_response", 
                                        "upay_response"));

        $company =DB::table('companies')
                        ->where('id','=',$c_id)
                        ->first(array('companies.id',
                                    'companies.c_name',
                                    'companies.member_ship', 
                                    'c_cvr', 
                                    'c_email', 
                                    'c_phone', 
                                    'c_adress', 
                                    'c_zip'));

        $kota = array();
        $kota['company_startup_kunde_limit'] = Config::get('stripe.company_startup_kunde_limit');
        $kota['company_monthly_tilbud_limit'] = Config::get('stripe.company_monthly_tilbud_limit');
        $kota['single_pay_kunde'] = Config::get('stripe.single_pay_kunde');
        $kota['single_pay_tilbud'] = Config::get('stripe.single_pay_tilbud');
        $kota['single_pay_dokument'] = Config::get('stripe.single_pay_dokument');
        $kota['single_pay_skabelon'] = Config::get('stripe.single_pay_skabelon');

        $kota['dual_pay_kunde'] = Config::get('stripe.dual_pay_kunde');
        $kota['dual_pay_tilbud'] = Config::get('stripe.dual_pay_tilbud');
        $kota['dual_pay_dokument'] = Config::get('stripe.dual_pay_dokument');
        $kota['dual_pay_skabelon'] = Config::get('stripe.dual_pay_skabelon');

        return view('/admin/payment', [
                                                'mainheading' => $mainheading, 
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'usubs_data' => $usubs_data,
                                                'fetchCompany' => $fetchCompany,
                                                'kota' => $kota,
                                                'c_id' => $c_id,
                                                'company' => $company
                                            ]);
    }

    public function allUserPayment()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        // echo "<pre>";
        // print_r($fetchCompany->id);
        // echo "</pre>";
        // die();
        // $c_id = $fetchCompany->id;
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: Clebiz';
        $menu = 'kunder';
        $usubs_data = DB::table('users_subscription')
                            ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                            ->join('companies', 'companies.id', '=', 'users_subscription.usubs_company_id')
							// ->where("users_subscription.usubs_company_id", "=", $c_id)
							->orderby('users_subscription.usubs_active', 'desc')
                            ->orderby('users_subscription.date_created', 'desc')
                            // ->orderby('users_subscription.date_updated', 'desc')
                            ->orderby('users_subscription.id', 'desc')
                            ->groupBy('users_subscription.id')
                            ->get(array("users_subscription.id", 
                                        "users_subscription.usubs_mode_type", 
                                        "users_payments.id AS pay_id", 
                                        "users_subscription.id",
                                        "users_subscription.usubs_cancel_date",
                                        "usubs_user_id", 
                                        "usubs_user_email", 
                                        "charge_id", 
                                        "usubs_customer_subsid", 
                                        "usubs_status", 
                                        "usubs_kunde_create", 
                                        "usubs_tilbud_create", 
                                        "usubs_dokument_create", 
                                        "usubs_skabelon_create", 
                                        "usubs_start_date", 
                                        "usubs_end_date", 
                                        "usubs_active", 
                                        "amount", 
                                        "currency", 
                                        'date_created', 
                                        "usubs_customer", 
                                        "usubs_pay_id", 
                                        "usubs_response", 
                                        "upay_response",
                                        "companies.member_ship",
                                        "companies.c_name",
                                        "companies.c_email",
                                        "companies.c_cvr",
                                        "companies.c_adress",
                                        "companies.c_zip",
                                        "companies.c_city",
                                        "companies.c_phone",
                                        "companies.c_modul_translate",
                                        "companies.tilbud_number",
                                        "companies.setting_payment",
                                        "companies.setting_offers",
                                        "companies.setting_lokaletypes",
                                        "companies.expairy_date"
                                    ));
        // $company =DB::table('companies')
        //                 // ->where('id','=',$c_id)
        //                 ->first(array('companies.id',
        //                             'companies.c_name',
        //                             'companies.member_ship', 
        //                             'c_cvr', 
        //                             'c_email', 
        //                             'c_phone', 
        //                             'c_adress', 
        //                             'c_zip'));

        $kota = array();
        $kota['company_startup_kunde_limit'] = Config::get('stripe.company_startup_kunde_limit');
        $kota['company_monthly_tilbud_limit'] = Config::get('stripe.company_monthly_tilbud_limit');
        $kota['single_pay_kunde'] = Config::get('stripe.single_pay_kunde');
        $kota['single_pay_tilbud'] = Config::get('stripe.single_pay_tilbud');
        $kota['single_pay_dokument'] = Config::get('stripe.single_pay_dokument');
        $kota['single_pay_skabelon'] = Config::get('stripe.single_pay_skabelon');

        $kota['dual_pay_kunde'] = Config::get('stripe.dual_pay_kunde');
        $kota['dual_pay_tilbud'] = Config::get('stripe.dual_pay_tilbud');
        $kota['dual_pay_dokument'] = Config::get('stripe.dual_pay_dokument');
        $kota['dual_pay_skabelon'] = Config::get('stripe.dual_pay_skabelon');

        return view('/admin/payments', [
                                                'mainheading' => $mainheading, 
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'usubs_data' => $usubs_data,
                                                'fetchCompany' => $fetchCompany,
                                                'kota' => $kota,
                                                //'c_id' => $c_id,
                                                // 'company' => $company
                                            ]);
    }

    public function dagenspamindelser()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
        $fetchCompany =$this->fetchCompany();
     
        $has_admin = $this->has_access('is_admin');
        $dagenspamindelser = DB::table('admin_dagenspamindelser')->orderby('id','DESC')->get();
        $mainheading = 'administration: DAGENS PÅMINDELSER';
        $menu = 'admin';
        return view('/admin/dagenspamindelser', [
                                'mainheading' => $mainheading, 
                                'dagenspamindelser' => @$dagenspamindelser,
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany
                            ]);
    }

    public function opret_dagenspamindelser()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: DAGENS PÅMINDELSER';
        $menu = 'admin';
        return view('/admin/dagenspamindelseropret', [
                                'mainheading' => $mainheading, 
                                'has_admin' => $has_admin,
                                'menu' => $menu,
                                'fetchCompany' => $fetchCompany
                            ]);
    }

    public function save_dagenspamindelser(Request $request)
    {
        $input = array();
        $input = $request->post();
        DB::table('admin_dagenspamindelser')->insert(array('titel'=>$input["titel"],'besked'=>(isset($input["besked"]))?$input["besked"]:'','dato'=>time()));
        // return Redirect::to('admin/opdatering')->with('message','Opdatering er tilføjet');	
        return Redirect::to('admin/dagenspamindelser')->with('message','Dokumentet er nu oprettet.');
    }

    public function aendre_dagenspamindelser(Request $request, $id)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = array();
        // $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
        $fetchCompany =$this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $mainheading = 'administration: DAGENS PÅMINDELSER';
        $menu = 'admin';
        $opdateringer = DB::table('admin_dagenspamindelser')->where('id','=',$id)->first();
        return view('/admin/dagenspamindelseraendre', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu,
                                                    'id' => $id,
                                                    'opdateringer' => $opdateringer,
                                                    'fetchCompany' => $fetchCompany
                                                ]);
    }

    public function edit_dagenspamindelser(Request $request, $id)
    {
        $input = array();
        $input = $request->post();
        DB::table('admin_dagenspamindelser')
            ->where('id','=',$id)
            ->update(array('titel'=>$input["titel"],'besked'=>$input['besked'],'dato'=>time()));
			
        return Redirect::to('admin/dagenspamindelser')->with('message','opdateret!');
    }

    public function slet_dagenspamindelser($id)
    {
        DB::table('admin_dagenspamindelser')->where('id','=',$id)->delete();
        return Redirect::to('admin/dagenspamindelser')->with('message','slettet!');
    }
  
}

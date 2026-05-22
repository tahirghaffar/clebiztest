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
use Validator;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;

class DokumenterController extends Controller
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
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
            $mainheading = 'Dokumenter';
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();
            $has_admin = $this->has_access('is_admin');
            $menu = 'dokumenter';
            // if($fetchCompany->member_ship == 'basis')
			// {
			// 	return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
			// 												->with( 'user_email', Auth::user()->email )
			// 												->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
			// }
			// else
            // {
                $subs_paid = $dok_paid = $skab_paid = 0;
                //	IF ADMIN, LET IT BE
                if( $this->has_access('is_admin'))
                {
                    $subs_paid = 1;
                }
                else
                {
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');

                        if(!empty($subs))
                            $subs_paid = 1;
                    }

                    if($fetchCompany->member_ship == "basis")
					{
                        $subs_paid = 1;
                        // $basis_doc = $this->verifyKunderSubscription($fetchCompany->id, 'basis', 'dokument');
                        // $basis_skab = $this->verifyKunderSubscription($fetchCompany->id, 'basis', 'skabelon');
                        // if(!empty($basis_doc))
                        // {
                        //     foreach ($basis_doc as $key => $info) 
                        //     {
                        //         if(isset($info->usubs_dokument_create))
                        //         {
                        //             $dok_paid += $info->usubs_dokument_create;
                        //         }
                        //     }
                        // }

                        // if(!empty($basis_skab))
                        // {
                        //     foreach ($basis_skab as $key => $info) 
                        //     {
                        //         if(isset($info->usubs_skabelon_create))
                        //         {
                        //             $skab_paid += $info->usubs_skabelon_create;
                        //         }
                        //     }
                        // }

                    }
                }
    
                    $randomDate = new DateTime();
                    $dokumenter = DB::table('dokumenter')
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('dato','!=',0)
                                        ->get();
                    
                    $skabeloner = DB::table('skabeloner')
                                        ->wherein('company_id',array($fetchCompany->id))
                                        ->where('dato','!=',0)
                                        ->orderby('titel','ASC')
                                        ->get();
                    $disable_delete	=	true;

                    $skabeloners = DB::table('skabeloner')
                                        ->where('company_id','=',0)
                                        ->where('titel','=','test')
                                        ->where('dato','=',0)
                                        ->first(array('id','titel','assign'));
                
                    $clnt_skabeloners = DB::table('skabeloner')
                                            ->where('company_id','=',0)
                                            ->where('titel','=','client')
                                            ->where('dato','=',0)
                                            ->first(array('id','titel','assign'));
                    
                    $clnt_used[]=$fetchCompany->id;
                    $template_used[]=$fetchCompany->id;
                    
                    if(strlen(@$skabeloners->assign)>0){
                        $template_use = explode(',', $skabeloners->assign);
                        $template_used = array_merge($template_use,$template_used);
                    }
                    
                    if(strlen(@$clnt_skabeloners->assign)>0){
                        $clnt_use = explode(',', $clnt_skabeloners->assign);
                        $clnt_used = array_merge($clnt_use,$clnt_used);
                    }

                    $fetchCompanies =DB::table('companies')
                                        ->select(array('id' , 'c_name'))
                                        ->get();
                    
                    $template_used2 = array();
                    $clnt_used2 = array();

                    foreach($template_used as $k=>$t_used)
                    {
                        $template_used2[$k]['id'] = $t_used;
                        $template_used2[$k]['c_name'] = $this->Company($t_used);
                    }

                    foreach($clnt_used as $ck=>$c_used)
                    {
                        $clnt_used2[$ck]['id'] = $c_used;
                        $clnt_used2[$ck]['c_name'] = $this->Company($c_used);
                    }
                                    
                    
                    return view('/dokumenter/dokumenter', [
                                                                'mainheading' => $mainheading, 
                                                                'fetchCompany' => $fetchCompany,
                                                                'dokumenter' => $dokumenter,
                                                                'skabeloner' => $skabeloner,
                                                                'disable_delete' => $disable_delete,
                                                                'skabeloners' => $skabeloners,
                                                                'clnt_skabeloners' => $clnt_skabeloners,
                                                                'clnt_used' => $clnt_used2,
                                                                'template_used' => $template_used2,
                                                                'clnt_use' => @$clnt_use,
                                                                'template_use' => @$template_use,
                                                                'fetchCompanies' => @$fetchCompanies,
                                                                'has_admin' => @$has_admin,
                                                                'menu' => @$menu
                                                            ]);
                
            // }
        }
    }

    

    public function fjern($id)
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            if(isset($id))
            {
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.*'));
                if($fetchCompany->member_ship == 'basis')
                {
                    return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                                                                ->with( 'user_email', Auth::user()->email )
                                                                ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
                }
                else
                {
                    $getdokumenter = DB::table('dokumenter')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                    if(count((array)$getdokumenter) <= 0)
                    {
                        // return response('<h1>Unauthorized Access</h1>', 402);
                        abort(403, 'Unauthorized access.');
                    }

                    DB::table('dokumenter')
                        ->where('id','=',$id)
                        ->where('company_id','=',$fetchCompany->id)
                        ->update(array('dato'=>0));
                    
                    return Redirect::to('dokumenter/')->with('message','Dokumentet er nu deaktiveret. Du kan stadig tilgå dokumentet fra tidligere tilbud.');    
                }
            }
            else
            {
                return Redirect::to('dokumenter/');
            }
        }
    }

    public function slet($id)
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            $fetchCompany = $this->fetchCompany();
            $getskabeloner = DB::table('skabeloner')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
            if(count((array)$getskabeloner) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }

            if($this->isSkabelon($id,'strict') && isset($id))
            { 
               
                // if($fetchCompany->member_ship == 'basis')
                // {
                //     return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                //                                                 ->with( 'user_email', Auth::user()->email )
                //                                                 ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
                // }
                // else
                // {
                    DB::table('skabeloner')
                        ->where('id','=',$id)
                        ->update(array('dato' => 0));
                    
                    return Redirect::to('dokumenter/')->with('message','Din skabelon er nu slettet.');    
                // }
            }
            else 
            {
                return Redirect::to('dokumenter/')->with('warning','Dokumentet er nu deaktiveret. Du kan stadig tilgå dokumentet fra tidligere tilbud.');        
            }
        }
    }

    public function deselect($id)
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            if(isset($id))
            {
                $fetchCompany = $this->fetchCompany();
                if($fetchCompany->member_ship == 'basis')
                {
                    return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                                                                ->with( 'user_email', Auth::user()->email )
                                                                ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
                }
                else
                {   
                    $arr = explode('_', $id);
                    if($arr[0]=='cus')
                    {
                        $template_name ='test';
                    }
                    if($arr[0]=='cln')
                    {
                        $template_name ='client';
                    }

                    $skabeloner = DB::table('skabeloner')
                                        ->where('company_id','=',0)
                                        ->where('titel','=',$template_name)
                                        ->where('dato','=',0)
                                        ->first(array('id','titel','assign'));
                    
                    if(strlen($skabeloner->assign)>0)
                    {
                        $data=explode(',', $skabeloner->assign);

                        if (($key = array_search($arr[1], $data)) !== false) 
                        {
                            unset($data[$key]);
                        }
                        
                        $users= implode(',', $data);
                            
                        DB::table('skabeloner')
                            ->where('id','=',$skabeloner->id)
                            ->update(array('assign'=>$users));	
                    }
                    return Redirect::to('dokumenter/')->with('message','user de selected from template');	
                }
            }
        }				
    }

    public function upload()
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Dokumenter';
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.*'));
            
            // if($fetchCompany->member_ship == 'basis')
            // {
            //     return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
            //                                                 ->with( 'user_email', Auth::user()->email )
            //                                                 ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
            // }
            // else
            // {

                $verify_upload = 0;
                //	IF ADMIN, LET IT BE
                if($this->has_access('is_admin'))
                {
                    $verify_upload = 1;
                }
                else
                {
                        //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                        if($fetchCompany->member_ship == "pro")
                        {
                            $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');

                            if(!empty($subs))
                            {
                                $verify_upload = 1;	
                            }
                        }
                        else 
                        {
                            //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                            $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'dokument');

                            // if(!empty($verify))
                            // {
                                $verify_upload = 1;
                            // }    
                        }

                }

                if($verify_upload == 1)
                {
                    $has_admin = $this->has_access('is_admin');
                    $menu = 'dokumenter';
                    return view('dokumenter/dokumenterupload', [
                                                    'mainheading' => $mainheading, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
                }

                return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                                                                    ->with( 'user_email', Auth::user()->email )
                                                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
            // }
        }
    }

    public function assign($id)
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            if(isset($id))
            { 
                $fetchCompany = $this->fetchCompany();
                if($fetchCompany->member_ship == 'basis')
                {
                    return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                                                                ->with( 'user_email', Auth::user()->email )
                                                                ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
                }
                else
                {
                    $data = explode('_', $id);
                    $template_id = $data[0];
                    $company_id	= $data[1];
                    $template =	DB::table('skabeloner')
                                    ->where('id','=',$template_id)
                                    ->first();
                    if(strlen($template->assign)==0)
                    {
                        $c_users = $company_id;
                    }
                    else 
                    {
                        $users_companies = explode(',', $template->assign);
                        if(in_array($company_id, $users_companies))
                        {
                            return Redirect::to('dokumenter/')->with('message',"company already use custome template");
                        }
                        else
                        {
                            $c_users=$template->assign.','.$company_id;
                            
                        }
                    }
                    
                    DB::table('skabeloner')
                        ->where('id','=',$template_id)
                        ->update(array('assign' => $c_users));

                    $template2 =    DB::table('skabeloner')
                                        ->where('id','=',$template_id)
                                        ->first();
                    return Redirect::to('dokumenter/')->with('message',"New template are assign to company");    
                }
            }
        }    
    }

    public function skabelon($id = '')
    {  
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{ 
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Dokumenter';
            $fetchCompany = array();
            $randomDate = new DateTime();
            $fetchCompany = $this->fetchCompany();
            // if($fetchCompany->member_ship == 'basis')
            // {
            //     return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
            //                                                 ->with( 'user_email', Auth::user()->email )
            //                                                 ->with( 'warning', 'I basisabonnement er dokumentet ikke tilladt.' );
            // }
            // else
            // {
                $has_admin = $this->has_access('is_admin');
                $menu = 'dokumenter';
                $verify_skabelon = 0;
                $verify = '';
                if($this->has_access('is_admin'))
                {
                    $verify_skabelon = 1;
                }
                else 
                {
                    //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
        
                        if(!empty($subs))
                        {
                            $verify_skabelon = 1;
                        }
                    }
                    else
                    {
                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'skabelon'); // CHANGE FOR DOC 

                        // if(!empty($verify))
                        // {
                            $verify_skabelon = 1;
                        // }
                    }
                }      
                if($verify_skabelon == 1)
                {
                    $info=json_decode($fetchCompany->setting_payment);
                    $trail=0;
                    
                    if($info->prove > ""){
                        $trail=1;
                    }

                    if(!isset($id) || ($id != "basis" && $id != "premium" && $id != "test" && $id != "client" && $id != "smp_new" && $id != "landsdaekkende_aftaler" && $id != "simpel" && $id != "udvidet" && $id != "vindues" && $id != 'hoved' && $id != 'gulv' && $id != 'facility_service'  ))
                    {
                        $id = "basis";
                    }
 
                    $tilbud = DB::table('tilbud')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->orderby('id','DESC')
                                    ->first(); 
                    if(isset($tilbud->tilbudsData))
                    {
                        $data = json_decode($tilbud->tilbudsData); 
                    }
                    else 
                    { 
                        $data = [];
                        $tilbud = new stdClass();
                        $tilbud->company_id = isset($tilbud->company_id)?$tilbud->company_id:0;
                        $tilbud->kundeid = isset($tilbud->kundeid)?$tilbud->kundeid:0;
                        $tilbud->tilbudOprettet = isset($tilbud->tilbudOprettet)?$tilbud->tilbudOprettet:0;
                        $tilbud->tilbudRettet = isset($tilbud->tilbudRettet)?$tilbud->tilbudRettet:0;
                        $tilbud->titel = isset($tilbud->titel)?$tilbud->titel:'';
                        $tilbud->tilbud_number = isset($tilbud->tilbud_number)?$tilbud->tilbud_number:0;
                        $tilbud->status = isset($tilbud->status)?$tilbud->status:'Igangværende';
                    }
 
                    if($tilbud->kundeid != 0)
                    {
                        $kunde = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('id','=',$tilbud->kundeid)
                                    ->first();
                    
                        //Att:
                        $kundeAtt = DB::table('kunder_kontaktperson')
                                        ->where('kunde_id','=',$kunde->id)
                                        ->orderby('id','ASC')
                                        ->first(); 
                    }
                    else 
                    {
                        $kunde = array();
                        $kundeAtt = array();    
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
                                
                    
                    $maaneder = array(  "januar",
                                        "februar",
                                        "marts",
                                        "april",
                                        "maj",
                                        "juni",
                                        "juli",
                                        "august",
                                        "september",
                                        "oktober",
                                        "november",
                                        "december",
                                    );
                    
                    $dato = date('d',$tilbud->tilbudOprettet).'. '.$maaneder[date('n',$tilbud->tilbudOprettet)-1].' '.date('Y',$tilbud->tilbudOprettet);
                    $date_formate=explode('-', $dato);
                    $new_dated   =   $date_formate[0];

                    $thisYear = '';
                    $nextYear = '';
                    $get = array();
                    if(date("n") >= 3)
                    {
                        $thisYear = date("Y");
                    }
                    else
                    {
                        $thisYear = date("Y")-1;
                    }
                    $nextYear = $thisYear+1;
                    
                    
                    $get = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',0)
                                ->where('dato','=',0)
                                ->orderby('id','ASC')
                                ->first(array('id','indhold'));     
                    $user = Auth::user()->get();

 
                    $search[] ='[[current_date]]';
                    $replace[]=  date('l jS \of F Y h:i:s A');

                    $ext = $this->extention(md5($fetchCompany->id));
                    $breakdown = json_decode(str_replace($search,$replace,@$get->indhold));
  
                    $breakdown->contentCFooter = str_replace('[[logoBack]]','<img src="'.secure_url('virksomhedLogo/bg_pdf.png').'" 
                        height= "290px"; id="background" style="padding:0px !important; width:100% !important">',isset($breakdown->contentCFooter)?$breakdown->contentCFooter:'');
                     
                    if(is_file(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext)))
                    {
                        
                        list($width, $height) = getimagesize(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext));
                        
                        $split = 250/120;
                        
                        $localSplit = $width/$height;
                        
                        if($localSplit >= $split)
                        {
                            if($width > 250)
                            {
                                $width = 250;
                            }
                            $height = $width/$localSplit;
                        }
                        else 
                        {
                            if($height > 120)
                            {
                                $height = 120;
                            }
                            $width = $height*$localSplit;
                        }
                
                        
                        // Header area
                        $header = str_replace('[[LogoStor]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext).'"  width="'.$width.'" height="'.$height.'"  style="max-height: 120px; max-width: 250px"  id="upload_logoHeader">',$breakdown->contentHeader);  
                        
                    }
                    else
                    {
                        $header = str_replace('[[LogoStor]]','',$breakdown->contentHeader);
                    }

                    if(is_file(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext)))
                    {
                        // list($width, $height) = getimagesize(secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()));
                        list($width, $height) = getimagesize(public_path('virksomhedLogo/'.md5($fetchCompany->id).$ext));
                        $split =650/290;
                        $localSplit = $width/$height;
                    
                        if($localSplit >= $split)
                        {
                            if($width > 650)
                            {
                                $width = 650;
                            }
                            $height = $width/$localSplit;
                        }
                        else 
                        {
                            if($height > 290)
                            {
                                $height = 290;
                            }
                            $width = $height*$localSplit;
                        }
                    
                    //$array = array('' => , );
                    
                        $forside = str_replace('[[LogoLille]]','<img src="'.secure_url('virksomhedLogo/'.md5($fetchCompany->id).$ext.'?datetime='.$randomDate->getTimestamp()).'" width="'.$width.'" height="'.$height.'"  style="max-height: 290px; max-width: 650px" >',$breakdown->contentForside);
                        '<br>';
                        
                        $forside = str_replace('[[logoBack]]','<img src="'.secure_url('virksomhedLogo/bg_pdf.png').'" 
                            height= "290px"; id="background" style="padding:0px !important; width:100% !important">',$forside);
                        $breakdown->contentForside=$forside;
                    }
                    else
                    {
                        $forside = str_replace('[[LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",$breakdown->contentForside);
                    }

                    $forside = str_replace('[[LogoLille]]',"<div contenteditable='true'><div style='text-align: center'><p style='font-family: Arial; font-size: 30px; font-weight: bold;margin-bottom: 0px; padding-bottom: 0px;font-style: italic'> $fetchCompany->c_name </p></div></div>",$breakdown->contentForside);
            
                    $forside = str_replace('[[ClientLille]]','<img src="'.secure_url('virksomhedLogo/logo.png').'" width= "650px"; id="background" >',$forside);
            
                    $has_access= false;

                    $fetchTemplate  =   DB::table('skabeloner')
                                            ->where('company_id','=',0)
                                            ->where('dato','=',0)
                                            ->where('titel','=','test')
                                            ->first();
 
                    $clnTemplate    =   DB::table('skabeloner')
                                            ->where('company_id','=',0)
                                            ->where('dato','=',0)
                                            ->where('titel','=','client')
                                            ->first();
                    
                    $client_template = json_decode($clnTemplate->indhold);
                    $has_access= false;
                    $clnt_access= false;
                                            
                    if(strlen($fetchTemplate->assign)>0){
                        $assign_companies   =   explode(',', $fetchTemplate->assign);
                        if(in_array($fetchCompany->id, $assign_companies)){
                            $has_access= true;  
                        }
                    }
                                            
                                            
                    if(strlen($clnTemplate->assign)>0){
                        $assigns_companies   =   explode(',', $clnTemplate->assign);
                        
                        if(in_array($fetchCompany->id, $assigns_companies)){
                            $clnt_access= true; 
                        }
                    }
                                            
                    // if current user is admin then show him custom templatet
                    if($this->has_access('is_admin')){
                        $has_access= true;
                        $clnt_access= true;
                    }
                    
                    return view('dokumenter/dokumenteropret', [
                                                                'mainheading' => $mainheading, 
                                                                'fetchCompany' => $fetchCompany,
                                                                'id' => $id,
                                                                'randomDate' => $randomDate,
                                                                'info' => $info,
                                                                'trail' => $trail,
                                                                'tilbud' => $tilbud,
                                                                'data' => $data,
                                                                'kunde' => $kunde,
                                                                'kundeAtt' => $kundeAtt,
                                                                'koder' => $koder,
                                                                'maaneder' => $maaneder,
                                                                'dato' => $dato,
                                                                'date_formate' => $date_formate,
                                                                'new_dated' => $new_dated,
                                                                'thisYear' => $thisYear,
                                                                'nextYear' => $nextYear,
                                                                'get' => $get,
                                                                'user' => $user,
                                                                'search' => $search,
                                                                'replace' => $replace,
                                                                'ext' => $ext,
                                                                'breakdown' => $breakdown,
                                                                'header'  => $header,
                                                                'forside'  => $forside,
                                                                'has_access' => $has_access,
                                                                'fetchTemplate' => $fetchTemplate,
                                                                'clnTemplate' => $clnTemplate,
                                                                'client_template' => $client_template,
                                                                'clnt_access' => $clnt_access,
                                                                'assign_companies' => $assign_companies,
                                                                'has_admin' => $has_admin,
                                                                'menu' => $menu
                                                            ]
                                );
                }
                //	IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
                return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
                                ->with( 'user_email', Auth::user()->email )
                                ->with( 'warning', 'You do not have any Subscription or Quota' );
            // }
        }
    }

    public function uploaded(Request $request)
    {
        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        // if($fetchCompany->member_ship == 'basis')
		// {
		// 	return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
		// 													->with( 'user_email', Auth::user()->email )
		// 													->with( 'warning', 'You do not have any Subscription or Quota' );
		// }
		// else
		// {
            Validator::make($request->all(), [
                    'navn' => 'required',
                    'fileupload' => 'required|mimes:pdf|max:5120'
                ], [
                    'navn.required' => 'Dokument navn er påkrævet',
                    'fileupload.required' => 'Din fil er påkrævet',
                    'fileupload.mimes' => 'Kun tilladt at uploade pdf fil',
                    'fileupload.max' => 'Fil upload en må ikke være større end 5MB.'
                ])->validate();
            $input = array();
            $input = $request->post();
            // die('Stop');
            

            $verify_dokument = 0;
            $verify = '';
            
            if($this->has_access('is_admin'))
            {
                $verify_dokument = 1;
            }
            else 
            {
                //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');

                    if(!empty($subs))
                    {
                        $verify_dokument = 1;
                    }
                }
                else
                {
                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'dokument');

                    //	IF PAYMENT EXIST
                    // if(!empty($verify))
                    // {
                        // $verify = current($verify);
                        $verify_dokument = 1;
                    // }
                }
            }

            if($verify_dokument == 0)
            {
                return Redirect::to('dokumenter/')->with('warning','Cannot do it.');
            }

            if($request->hasfile('fileupload'))
            {
                // echo "Uploaded";
                $toDate = strtotime(date('Y-m-d H:i:s'));

                
                
                $filename = $request->fileupload->getClientOriginalName();
                // echo $filename;
                $name = explode(".",$filename);
                $filename = substr($filename,0,-(strlen($name[count($name)-1])+1)).'_'.substr(md5(time()),0,4).'.'.$name[count($name)-1];
            
                if(strtolower(in_array(strtolower($name[count($name)-1]),array('pdf',))))
                {
                    if(is_file(public_path('dokumenters/', md5($fetchCompany->id).'.pdf')))
                    {
                        unlink(public_path('dokumenters/', md5($fetchCompany->id).'.pdf'));
                    }
                    // $request->fileupload->storeAs('dokumenters/'.md5($fetchCompany->id).'/', $filename.'.pdf', 'logo');
                    $request->fileupload->storeAs('dokumenters/'.md5($fetchCompany->id).'/', $filename, 'logo');

                    DB::table('dokumenter')->insert(array(
                                                            'company_id' =>$fetchCompany->id,
                                                            'dato' => time(),
                                                            'titel' => $input["navn"],
                                                            'filnavn' => $filename
                                                        )
                                                    );
                    
                    //	DECREMENT in the counter
                    if($verify)
                    {
                        $counter = $verify->usubs_dokument_create - 1;
                        $filter = array( "usubs_dokument_create" => $counter );

                        if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_kunde_create == 0 && $verify->usubs_skabelon_create == 0)
                            $filter['usubs_active'] = 0;

                        $update = DB::table('users_subscription')
                                        ->where('users_subscription.id', '=', $verify->id)
                                        ->update($filter);
                    }
                    return Redirect::to('dokumenter/')->with('message','Dokumentet er nu oprettet.');
                    // return Redirect::to('indstillinger/logo')->with('message','Logo uploadet');
                }
                else
                {
                    // return View::make('member.dokumenterupload')->with('message','Filtypen ikke godkendt!');
                    return Redirect::to('dokumenter/upload')->with('message','Filtypen ikke godkendt!');
                    
                    // return Redirect::to('indstillinger/logo')->with('message','Logo ikke ændret da filtypen ikke passer');
                }
            }
            else
            {
                return Redirect::to('dokumenter/upload')->with('warning','Filen er ikke tilgængelig');
                // echo "Not Uploaded";
            }
            return Redirect::to('dokumenter/upload')->with('warning','Fejl');
        // }        
    }  

    public function saveSkabelon(Request $request)
    {
        $input = array();
        $input = $request->post();
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        // if($fetchCompany->member_ship == 'basis')
        // {
        //     return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
        //                                                     ->with( 'user_email', Auth::user()->email )
        //                                                     ->with( 'warning', 'You do not have any Subscription or Quota' );
        // }
        // else
        // {
            $verify_skabelon = 0;
            //	IF ADMIN, LET IT BE
            $verify = '';
            if($this->has_access('is_admin'))
            {
                $verify_skabelon = 1;
            }
            else 
            {
                //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
    
                    if(!empty($subs))
                    {
                        $verify_skabelon = 1;
                    }
                }
                else
                {
                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
            		$verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'skabelon'); // CHANGE FOR DOC 
                    //	IF PAYMENT EXIST
            		// if(!empty($verify))
            		// {
                        // $verify = current($verify);
            			$verify_skabelon = 1;
            		// }
                }

            }
            
            if($verify_skabelon == 0)
            {
                return Redirect::to('dokumenter/')->with('warning','Cannot do it');
            }

            $name 		 =	$input['navn'];
            $custom_temp =	$input['custom_template'];
            $type 		 =	$input['custom_template'];

            if($custom_temp==2)
            {
                $custom_temp=1;
            }

            // Get this code from test version
            if($custom_temp==3)
            {
                $custom_temp=3;
            }

            unset($input['navn']);
            unset($input['custom_template']);
            if(!isset($name))
            {
                $name = '';
            }
            DB::table('skabeloner')
                ->insert(array(
                                'titel' => $name,
                                'dato' => time(),
                                'company_id' => $fetchCompany->id,
                                'custom_template' => $custom_temp,
                                'type' => $type,
                                'relation'=>$custom_temp,
                                'template'=>'',
                                'assign'=>'',
                                'indhold' => json_encode(str_replace("\\\"", "\"", $input))));

            //	DECREMENT in the counter
            if($verify)
            {
                $counter = $verify->usubs_skabelon_create - 1;
                $filter = array( "usubs_skabelon_create" => $counter );

                if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_kunde_create == 0 && $verify->usubs_dokument_create == 0)
                    $filter['usubs_active'] = 0;

                $update = DB::table('users_subscription')
                                ->where('users_subscription.id', '=', $verify->id)
                                ->update($filter);
            }
            return Redirect::to('dokumenter/')->with('message','Din skabelon er nu oprettet.');
        // }
    }

    public function ret($id)
    {
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment'));

            $get = DB::table('skabeloner')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->orderby('id','DESC')->first(array('indhold','titel','custom_template', 'type'));
            if(count((array)$get) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            } 
            if($this->isSkabelon($id) && isset($id))
            {  
                $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
                Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;          
                
                $mainheading = 'Dokumenter';
               
                $has_admin = $this->has_access('is_admin');
                $menu = 'dokumenter';
                return view('dokumenter/dokumentervis', [
                                                                'mainheading' => $mainheading, 
                                                                'fetchCompany' => $fetchCompany,
                                                                'id' => $id,
                                                                'has_admin' => $has_admin,
                                                                'menu' => $menu
                                                            ]
                            );
            }
            else 
            {
                return Redirect::to('dokumenter/')->with('warning','Skabelonen er ikke tilgængelig.');        
            }
        }
    }

    public function editSkabelon(Request $request, $id)
    {
        $fetchCompany = $this->fetchCompany();
        // if($fetchCompany->member_ship == 'basis')
        // {
        //     return Redirect::to('kunder/subscribe')->with( 'company', $fetchCompany )
        //                                                     ->with( 'user_email', Auth::user()->email )
        //                                                     ->with( 'warning', 'You do not have any Subscription or Quota' );
        // }
        // else
        // {
            if($this->isSkabelon($id)  && isset($id))
            {
                $input = array();
                $input = $request->post();

                DB::table('skabeloner')
                    ->where('id','=',$id)
                    ->update(array(
                                    'titel' => $input["navn"],
                                    'dato' => time(),
                                    'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                                ));
                return Redirect::to('dokumenter/')->with('message','Din skabelon er nu ændret.');
            }
            else 
            {
                return Redirect::to('dokumenter/')->with('warning','Skabelonen er ikke tilgængelig.'); 
            }
        // }
    }

}